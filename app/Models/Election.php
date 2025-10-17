<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    use HasFactory;

    protected $primaryKey = 'election_id';

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'status',
        'election_type',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function positions()
    {
        return $this->hasMany(Position::class, 'election_id');
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'election_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'election_id');
    }

    public function voterEligibilities()
    {
        return $this->hasMany(VoterEligibility::class, 'election_id');
    }
}
