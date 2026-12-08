<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComicLog extends Model
{
    protected $fillable = [
        'user_id',
        'comic_id',
        'status',
        'current_chapter',
        'current_volume',
        'personal_rating',
        'review_notes',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'current_chapter' => 'integer',
            'current_volume' => 'integer',
            'personal_rating' => 'integer',
            'completed_at' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comic(): BelongsTo
    {
        return $this->belongsTo(Comic::class);
    }
}
