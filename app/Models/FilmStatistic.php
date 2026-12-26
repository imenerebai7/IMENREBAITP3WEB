<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FilmStatistic extends Model
{
    protected $fillable = ['film_id', 'average_score', 'votes'];

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }
}