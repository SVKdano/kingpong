<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CPlayer extends Model
{
    protected $table = 'c_players';
    protected $primaryKey = 'player_id';
    protected $fillable = ['player_name', 'main_team'];
}
