<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'team1_id',
        'team2_id',
        'team1_player_id',
        'team2_player_id',
        'result',
        'team1_score',
        'team2_score',
        'match_date',
        'notes',
    ];

    protected $casts = [
        'match_date' => 'datetime',
    ];

    public function team1()
    {
        return $this->belongsTo(Team::class, 'team1_id');
    }

    public function team2()
    {
        return $this->belongsTo(Team::class, 'team2_id');
    }

    public function team1Player()
    {
        return $this->belongsTo(User::class, 'team1_player_id');
    }

    public function team2Player()
    {
        return $this->belongsTo(User::class, 'team2_player_id');
    }
}
