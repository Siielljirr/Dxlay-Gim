<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $table = 'games';
    protected $primaryKey = 'id_game';
    public $timestamps = false;

    protected $fillable = [
        'id_category', 'id_user', 'nama_game', 'deskripsi', 'cover',
        'link_itch_io', 'harga', 'pengembang', 'tanggal_rilis',
        'syarat_minimum',
    ];

    protected $casts = [
        'tanggal_rilis' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'id_category', 'id_category');
    }

    public function screenshots()
    {
        return $this->hasMany(GameScreenshot::class, 'game_id', 'id_game');
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover ? asset('storage/' . $this->cover) : null;
    }

    public function getHargaLabelAttribute(): string
    {
        return $this->harga > 0
            ? 'Rp ' . number_format($this->harga, 0, ',', '.')
            : 'Gratis';
    }
}