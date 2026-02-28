<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name',
        'description',
        'team_id',
        'created_by',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
