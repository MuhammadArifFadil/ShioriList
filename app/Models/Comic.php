<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Comic extends Model
{
    protected $fillable = [
        'mal_id',
        'type',
        'title',
        'image_url',
        'total_chapters',
        'total_volumes',
        'author',
        'score_mal',
        'synopsis',
    ];

    protected function casts(): array
    {
        return [
            'mal_id' => 'integer',
            'total_chapters' => 'integer',
            'total_volumes' => 'integer',
            'score_mal' => 'decimal:2',
        ];
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ComicLog::class);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'comic_genre');
    }
}
