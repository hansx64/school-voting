<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'student_id';

    protected $fillable = [
        'username',
        'password_hash',
        'first_name',
        'last_name',
        'year_level',
        'department',
        'last_login',
    ];

    protected $dates = [
        'last_login',
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'student_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'student_id');
    }

    public function voterEligibilities()
    {
        return $this->hasMany(VoterEligibility::class, 'student_id');
    }
}
