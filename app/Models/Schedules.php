<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Schedule extends Model
{
    use HasFactory;
    protected $table = 'schedules';
    protected $fillable = [
        'anime_id', 'day_of_week', 'release_time', 'note'
    ];

    public function anime()
    {
        return $this->belongsTo(Anime::class);
    }
}
