<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnimeLog extends Model
{
    protected $fillable = [
        'user_id',
        'anime_id',
        'status',
        'current_episode',
        'personal_rating',
        'review_notes',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'current_episode' => 'integer',
            'personal_rating' => 'integer',
            'completed_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function anime(): BelongsTo
    {
        return $this->belongsTo(Anime::class);
    }
}
