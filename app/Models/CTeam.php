<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CTeam extends Model
{
    protected $table = 'c_teams';

    public $timestamps = false;

    protected $fillable = [
        'team',
        'league',
        'position',
        'points',
        'wins',
        'draws',
        'losts'
    ];
}
