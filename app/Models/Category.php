<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id_category';
    public $timestamps = false;

    protected $fillable = ['nama_category', 'deskripsi'];

    public function games()
    {
        return $this->hasMany(Game::class, 'id_category', 'id_category');
    }
}