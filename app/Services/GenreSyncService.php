<?php

namespace App\Services;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GenreSyncService
{
    public function sync(Model $media, string|array|null $input): void
    {
        $names = is_array($input) ? $input : explode(',', $input ?? '');
        $normalized = collect($names)->map(fn ($name) => trim((string) $name))
            ->filter()->map(function (string $name) {
                $slug = Str::slug($name);
                if ($slug === '') return null;
                return ['slug' => $slug, 'name' => Str::title(mb_strtolower($name))];
            })->filter()->keyBy('slug');

        if ($normalized->isNotEmpty()) {
            $now = now();
            Genre::insertOrIgnore($normalized->map(fn ($genre) => [
                'slug' => $genre['slug'],
                'name' => $genre['name'],
                'created_at' => $now,
                'updated_at' => $now,
            ])->values()->all());
            $ids = Genre::whereIn('slug', $normalized->keys())->pluck('id');
        } else {
            $ids = collect();
        }

        $media->genres()->sync($ids);
    }
}
