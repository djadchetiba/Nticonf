<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    protected $fillable = ['event_id', 'user_id', 'title', 'abstract', 'keywords', 'type', 'status', 'file_path'];

    
    // Submission → Event (Many-to-One: Submission belongs to event)
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    // Submission → User (Many-to-One: Submission has main author)
    public function mainAuthor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Submission ↔ Users (Many-to-Many: Submission has co-authors)
    public function coAuthors()
    {
        return $this->belongsToMany(User::class, 'submission_authors');
    }

    // Submission → ReviewAssignments (One-to-Many: Submission has reviews)
    public function reviewAssignments()
    {
        return $this->hasMany(ReviewAssignment::class, 'submission_id');
    }


    public function submissionAuthors()
    {
        return $this->hasMany(SubmissionAuthor::class, 'submission_id');
    }
    // Submission ↔ Sessions (Many-to-Many: Submission appears in sessions)
    public function sessions()
    {
        return $this->belongsToMany(Session::class, 'session_papers');
    }

    // Submission → SessionPapers (One-to-Many: Submission appears in sessions)
    public function sessionPapers()
    {
         return $this->hasMany(SessionPaper::class, 'submission_id');
    }
}