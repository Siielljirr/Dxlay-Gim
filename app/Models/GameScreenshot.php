<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameScreenshot extends Model
{
    protected $fillable = ['game_id', 'path'];

    public function game()
    {
        return $this->belongsTo(Game::class, 'game_id', 'id_game');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}