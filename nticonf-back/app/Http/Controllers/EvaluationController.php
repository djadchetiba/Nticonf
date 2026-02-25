<?php
namespace App\Http\Controllers; // Fixed namespace

use App\Models\Evaluation;
use App\Models\Submission;
use App\Models\User;
use App\Models\Event;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EvaluationController extends Controller
{
   
    public function myEvaluations()
    {
        $evaluations = Evaluation::with(['submission.event:id,title', 'submission.author:id,name'])
                                 ->where('evaluator_id', auth()->id())
                                 ->latest()
                                 ->paginate(15);

        return response()->json($evaluations);
    }

    /**
     * Evaluate a submission
     */
    public function evaluate(Request $request, Submission $submission): JsonResponse
    {
        $user = auth()->user();

        // Check if user is a committee member of this event
        if (!$user->isCommitteeMemberOf($submission->event_id)) {
            return response()->json([
                'message' => 'You are not a committee member of this event'
            ], 403);
        }

        // Check if already evaluated
        if ($submission->evaluations()->where('evaluator_id', $user->id)->exists()) {
            return response()->json([
                'message' => 'You have already evaluated this submission'
            ], 422);
        }

        $request->validate([
            'score' => 'required|numeric|min:0|max:10',
            'relevance_score' => 'nullable|integer|min:1|max:5',
            'quality_score' => 'nullable|integer|min:1|max:5',
            'originality_score' => 'nullable|integer|min:1|max:5',
            'comments' => 'nullable|string|max:2000',
            'recommendation' => 'required|in:accept,reject,revision',
        ]);

        $evaluation = Evaluation::create([
            'submission_id' => $submission->id,
            'evaluator_id' => $user->id,
            'score' => $request->score,
            'relevance_score' => $request->relevance_score,
            'quality_score' => $request->quality_score,
            'originality_score' => $request->originality_score,
            'comments' => $request->comments,
            'recommendation' => $request->recommendation,
        ]);

        // Update submission status
        if ($submission->status === 'pending') {
            $submission->update(['status' => 'under_review']);
        }

        // Notify organizer (using your notification system)
        Notification::create([
            'user_id' => $submission->event->created_by,
            'event_id' => $submission->event_id,
            'type' => 'new_evaluation',
            'title' => 'New Evaluation',
            'message' => "New evaluation for submission: {$submission->title}",
            'data' => json_encode([
                'submission_id' => $submission->id, 
                'evaluation_id' => $evaluation->id
            ]),
            'is_read' => false
        ]);

        return response()->json([
            'message' => 'Evaluation submitted successfully',
            'evaluation' => $evaluation
        ], 201);
    }

    // ... rest of the methods with similar fixes
}