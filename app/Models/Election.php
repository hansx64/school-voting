<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    protected $primaryKey = 'election_id';
    public $incrementing = true;
    protected $fillable = ['title','description','start_date','end_date','status','election_type','created_by'];

    public function positions()
    {
        return $this->hasMany(Position::class, 'election_id', 'election_id');
    }
}
