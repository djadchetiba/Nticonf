<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
 
{
     use HasApiTokens, HasFactory, Notifiable;
   protected $fillable = [
        'name',
        'email',
        'password',
        'institution',
        'bio',
        'photo',
        'research_domain',
        'country'
    ];
    
    protected $hidden = ['password'];
    public function roles(){
      return $this->belongsToMany(Role::class, 'user_roles');
    }

    public function hasRole(string $roleName): bool
    {
        return $this->roles()->where('name', $roleName)->exists();
    }
    public function createdEvents()
    {
        return $this->hasMany(Event::class, 'created_by');
    }
    
    public function submissions()
    {
        return $this->hasMany(Submission::class, 'user_id');
    }

    public function coAuthoredSubmissions()
    {
        return $this->belongsToMany(Submission::class, 'submission_authors');
    }


     public function reviewAssignments()
    {
        return $this->hasMany(ReviewAssignment::class, 'reviewer_id');
    }

    public function workshopRegistrations()
    {
        return $this->hasMany(WorkshopRegistration::class, 'user_id');
    }


    public function eventRegistrations()
    {
        return $this->hasMany(Registration::class, 'user_id');
    }
   


    // User → Sessions (One-to-Many: As session chair)
     public function chairedSessions()
    {
        return $this->hasMany(Session::class, 'session_chair_id');
    }

    public function pollResponses()
{
    return $this->hasMany(PollResponse::class, 'user_id');
}

// User → Committees (One-to-Many: User is committee member)
public function committees()
{
    return $this->hasMany(Committee::class, 'user_id');
}

public function registrations()
{
    return $this->hasMany(Registration::class, 'user_id');
}

// User → Questions (One-to-Many: User asks questions)
public function questions()
{
    return $this->hasMany(Question::class, 'user_id');
}
    public function isCommitteeMemberOf($eventId): bool
    {
        return $this->committees()->where('event_id', $eventId)->exists();
    }
       public function isOrganizerOf($eventId): bool
    {
        return Event::where('id', $eventId)->where('created_by', $this->id)->exists();
    }
      public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin');
    }
       public function notifySimple($type, $title, $message, $data = []): void
    {
        \App\Models\Notification::create([
            'user_id' => $this->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => json_encode($data),
            'is_read' => false
        ]);
    }

}
