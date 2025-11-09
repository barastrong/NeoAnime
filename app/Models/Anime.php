<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Anime extends Model
{
    use HasFactory;
    protected $table = 'animes';
    protected $fillable = [
        'title', 'slug', 'description', 'status', 'rating', 'release_year', 'cover_image'
    ];

    // Relasi ke Episode
    public function episodes()
    {
        return $this->hasMany(Episode::class);
    }

    // Relasi ke Genre (Many to Many)
    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'anime_genre');
    }

    // Relasi ke Comment
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Relasi ke Watchlist
    public function Subscribe()
    {
        return $this->hasMany(Watchlist::class);
    }

    public function schedule()
    {
        return $this->hasOne(Schedule::class);
    }

}
