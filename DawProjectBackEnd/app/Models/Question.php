<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['session_id', 'user_id', 'question'];

    
    // Question → Session (Many-to-One)
    public function session()
    {
        return $this->belongsTo(Session::class, 'session_id');
    }

    // Question → User (Many-to-One: The person who asked)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}