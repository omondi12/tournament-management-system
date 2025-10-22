<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'points',
        'wins',
        'draws',
        'losses',
    ];

    public function members()
    {
        return $this->hasMany(User::class);
    }

    public function leader()
    {
        return $this->hasOne(User::class)->where('is_team_leader', true);
    }

    public function matchesAsTeam1()
    {
        return $this->hasMany(GameMatch::class, 'team1_id');
    }

    public function matchesAsTeam2()
    {
        return $this->hasMany(GameMatch::class, 'team2_id');
    }

    public function isFull()
    {
        return $this->members()->count() >= 5;
    }

    public function hasLeader()
    {
        return $this->leader()->exists();
    }
}
