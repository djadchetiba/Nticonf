<?php
namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use PDF; 

class CertificateController extends Controller
{
    // Generate certificate for user
    public function generate(Request $request): JsonResponse  // ✅ Added return type
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'type' => 'required|in:participant,communicant,committee,organizer'
        ]);

        $event = Event::findOrFail($validated['event_id']);
        $user = $request->user();

        // Check if certificate already exists
        $existing = Certificate::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->where('type', $validated['type'])
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'Certificate already generated',
                'certificate' => $existing
            ]);
        }

        // Generate PDF certificate
        $pdf = $this->generatePDF($user, $event, $validated['type']);
        
        $fileName = "certificate_{$user->id}_{$event->id}_{$validated['type']}.pdf";
        $filePath = "certificates/{$fileName}";
        
        // Save PDF
        Storage::disk('public')->put($filePath, $pdf->output());

        // Create certificate record
        $certificate = Certificate::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'type' => $validated['type'],
            'file_path' => $filePath,
            'issued_at' => now()
        ]);

        return response()->json([
            'message' => 'Certificate generated successfully',
            'certificate' => $certificate,
            'download_url' => Storage::url($filePath) // ✅ Added URL
        ], 201);
    }

    // Get my certificates
    public function myCertificates(Request $request): JsonResponse
    {
        $certificates = Certificate::where('user_id', $request->user()->id)
            ->with('event')
            ->orderBy('issued_at', 'desc')
            ->get();

        return response()->json($certificates);
    }

    // Download certificate
    public function download($id): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $certificate = Certificate::findOrFail($id);

        // Check authorization
        if ($certificate->user_id != auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $filePath = storage_path('app/public/' . $certificate->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'Certificate file not found');
        }

        return response()->download($filePath);
    }

    // Generate certificates for all participants (Organizer only)
    public function generateForEvent(Request $request, $eventId): JsonResponse
    {
        $event = Event::findOrFail($eventId);

        // Check authorization
        if (!$request->user()->isOrganizerOf($eventId) && !$request->user()->isSuperAdmin()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $registrations = Registration::where('event_id', $eventId)->get();
        $generated = 0;

        foreach ($registrations as $registration) {
            // Skip if already generated
            $exists = Certificate::where('user_id', $registration->user_id)
                ->where('event_id', $eventId)
                ->where('type', $registration->profile_type)
                ->exists();

            if ($exists) continue;

            // Generate certificate
            $pdf = $this->generatePDF($registration->user, $event, $registration->profile_type);
            
            $fileName = "certificate_{$registration->user_id}_{$eventId}_{$registration->profile_type}.pdf";
            $filePath = "certificates/{$fileName}";
            
            Storage::disk('public')->put($filePath, $pdf->output());

            Certificate::create([
                'user_id' => $registration->user_id,
                'event_id' => $eventId,
                'type' => $registration->profile_type,
                'file_path' => $filePath,
                'issued_at' => now()
            ]);

            $generated++;
        }

        return response()->json([
            'message' => "Generated {$generated} certificates",
            'count' => $generated
        ]);
    }

    // Helper: Generate PDF - ✅ FIXED IMPLEMENTATION
  private function generatePDF($user, $event, $type)
{
   
    $html = "
        <html>
        <body style='font-family: Arial; text-align: center;'>
            <h1>Certificate of Participation</h1>
            <p>This certifies that</p>
            <h2>{$user->name}</h2>
            <p>has successfully participated in</p>
            <h3>{$event->title}</h3>
            <p>Role: " . ucfirst($type) . "</p>
            <p>Issued on: " . now()->format('F j, Y') . "</p>
        </body>
        </html>
    ";
    
    $pdf = \PDF::loadHTML($html);
    $pdf->setPaper('A4', 'landscape');
    
    return $pdf;
}
}