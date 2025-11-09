<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Episode extends Model
{
    use HasFactory;
    protected $table = 'episodes';
    protected $fillable = [
        'anime_id', 'title', 'episode_no', 'video_url', 'thumbnail', 'release_date'
    ];

    public function anime()
    {
        return $this->belongsTo(Anime::class);
    }

    public function downloadLinks()
    {
        return $this->hasMany(DownloadLink::class);
    }

    public function histories()
    {
        return $this->hasMany(History::class);
    }
}
