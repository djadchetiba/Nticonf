<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    protected $fillable = ['event_id', 'title', 'description', 'responsible_id', 'date', 'max_places'];
    
    // Workshop → Event (Many-to-One)
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    // Workshop → User (Many-to-One: The workshop responsible person)
    public function responsible()
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    // Workshop → WorkshopRegistrations (One-to-Many)
    public function registrations()
    {
        return $this->hasMany(WorkshopRegistration::class, 'workshop_id');
    }

    // Workshop → Users (Many-to-Many through WorkshopRegistrations)
    public function participants()
    {
        return $this->belongsToMany(User::class, 'workshop_registrations');
    }
}