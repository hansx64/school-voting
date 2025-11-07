<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $primaryKey = 'vote_id';

    protected $fillable = [
        'election_id',
        'position_id',
        'candidate_id',
        'voter_id',
        'timestamp',
        'ip_address',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id');
    }

    public function voter()
    {
        return $this->belongsTo(Student::class, 'voter_id');
    }
}
