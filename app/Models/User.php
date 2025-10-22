<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'team_id',
        'is_team_leader',
        'points',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_team_leader' => 'boolean',
        ];
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function matchesAsTeam1Player()
    {
        return $this->hasMany(GameMatch::class, 'team1_player_id');
    }

    public function matchesAsTeam2Player()
    {
        return $this->hasMany(GameMatch::class, 'team2_player_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isTeamLeader()
    {
        return $this->is_team_leader;
    }
}
