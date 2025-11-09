<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Genre extends Model
{
    use HasFactory;
    protected $table = 'genres';
    public $timestamps = false;

    protected $fillable = ['name', 'slug'];

    public function animes()
    {
        return $this->belongsToMany(Anime::class, 'anime_genre');
    }
}
