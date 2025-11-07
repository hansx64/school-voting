<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoterEligibility extends Model
{
    use HasFactory;

    protected $primaryKey = 'eligibility_id';

    protected $fillable = [
        'election_id',
        'student_id',
        'has_voted',
        'is_eligible',
        'last_updated',
    ];

    protected $casts = [
        'has_voted' => 'boolean',
        'is_eligible' => 'boolean',
        'last_updated' => 'datetime',
    ];

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
