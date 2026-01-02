<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
    'title',
    'description',
    'location',
    'start_date',
    'end_date',
    'theme',
    'contact',
    'created_by',
    'status'
    ];

    
    // Event → User (Many-to-One: Event belongs to creator)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Event → Submissions (One-to-Many: Event has submissions)
    public function submissions()
    {
        return $this->hasMany(Submission::class, 'event_id');
    }

    // Event → Sessions (One-to-Many: Event has sessions)
    public function sessions()
    {
        return $this->hasMany(Session::class, 'event_id');
    }

    // Event → Workshops (One-to-Many: Event has workshops)
    public function workshops()
    {
        return $this->hasMany(Workshop::class, 'event_id');
    }

    // Event → Committees (One-to-Many: Event has committee members)
    public function committees()
    {
        return $this->hasMany(Committee::class, 'event_id');
    }

    // Event → InvitedSpeakers (One-to-Many: Event has speakers)
    public function invitedSpeakers()
    {
        return $this->hasMany(InvitedSpeaker::class, 'event_id');
    }

    // Event → Registrations (One-to-Many: Event has registrations)
    public function registrations()
    {
        return $this->hasMany(Registration::class, 'event_id');
    }

    public function polls()
{
    return $this->hasMany(Poll::class, 'event_id');
}


}
