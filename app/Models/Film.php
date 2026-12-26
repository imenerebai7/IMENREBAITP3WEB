<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Film extends Model
{
    use HasFactory;

    protected $fillable =
    [
        'title', 
        'release_year',
        'length',
        'description',
        'rating',
        'language_id',
        'special_features',
        'image'
    ];

    public function language() 
    {
        return $this->belongsTo('App\Models\Language');
    }


    public function critics() 
    {
        return $this->hasMany('App\Models\Critic');
    }
    
    public function actors() 
    {
        return $this->belongsToMany('App\Models\Actor');
    }

    public function scopeKeyword($query, $keyword)
    {
        if (!$keyword) {
            return $query;
        }

        return $query->where(function ($q) use ($keyword) {
            $q->where('title', 'like', '%' . $keyword . '%')
            ->orWhere('description', 'like', '%' . $keyword . '%');
        });
    }
}
