<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Anime extends Model
{
    protected $fillable = [
        'mal_id',
        'title',
        'image_url',
        'total_episodes',
        'studio',
        'score_mal',
        'synopsis',
    ];

    protected function casts(): array
    {
        return [
            'mal_id' => 'integer',
            'total_episodes' => 'integer',
            'score_mal' => 'decimal:2',
        ];
    }

    public function logs(): HasMany
    {
        return $this->hasMany(AnimeLog::class);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }
}
