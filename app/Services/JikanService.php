<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class JikanService
{
    private const BASE_URL = 'https://api.jikan.moe/v4';
    private const ANILIST_URL = 'https://graphql.anilist.co';
    private const ALLOWED_COMIC_TYPES = ['Manga', 'Manhwa', 'Manhua', 'One-shot', 'Novel'];

    public function searchAnime(string $query, int $limit = 8): array
    {
        $cacheKey = 'shiori_search_anime_v2_' . md5(mb_strtolower(trim($query)) . '_' . $limit);

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($query, $limit) {
            $anilistResults = $this->searchAniListAnime($query, $limit);
            if (! empty($anilistResults)) {
                return $anilistResults;
            }

            return $this->fetchFromJikan('/anime', $query, $limit, fn (array $item) => $this->mapAnime($item));
        });
    }

    public function searchComic(string $query, int $limit = 8): array
    {
        $cacheKey = 'shiori_search_comic_v2_' . md5(mb_strtolower(trim($query)) . '_' . $limit);

        return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($query, $limit) {
            $anilistResults = $this->searchAniListComic($query, $limit);
            if (! empty($anilistResults)) {
                return $anilistResults;
            }

            return $this->fetchFromJikan('/manga', $query, $limit, fn (array $item) => $this->mapComic($item));
        });
    }

    private function fetchFromJikan(string $endpoint, string $query, int $limit, callable $mapper): array
    {
        $client = Http::timeout(3)
            ->connectTimeout(1);

        if (app()->isLocal()) {
            $client = $client->withoutVerifying();
        }

        try {
            $response = $client->get(self::BASE_URL . $endpoint, [
                'q' => $query,
                'limit' => $limit,
            ]);

            if (! $response->successful()) {
                return [];
            }

            return collect($response->json('data', []))
                ->map($mapper)
                ->values()
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function searchAniListAnime(string $query, int $limit): array
    {
        $graphql = <<<'GQL'
        query ($search: String, $perPage: Int) {
            Page(perPage: $perPage) {
                media(search: $search, type: ANIME, sort: SEARCH_MATCH) {
                    id
                    idMal
                    title { romaji english }
                    coverImage { large }
                    episodes
                    averageScore
                    genres
                    description(asHtml: false)
                    studios(isMain: true) { nodes { name } }
                }
            }
        }
        GQL;

        $items = $this->queryAniList($graphql, $query, $limit);

        return collect($items)->map(function (array $item): array {
            $score = isset($item['averageScore']) ? round($item['averageScore'] / 10, 2) : null;

            return [
                'mal_id' => $item['idMal'] ?? $item['id'],
                'title' => $item['title']['romaji'] ?? $item['title']['english'] ?? 'Unknown Title',
                'image_url' => $item['coverImage']['large'] ?? null,
                'total_episodes' => $item['episodes'] ?? null,
                'studio' => $item['studios']['nodes'][0]['name'] ?? null,
                'score_mal' => $score,
                'genres' => $this->normalizeGenres($item['genres'] ?? []),
                'synopsis' => isset($item['description']) ? strip_tags($item['description']) : null,
            ];
        })->values()->all();
    }

    private function searchAniListComic(string $query, int $limit): array
    {
        $graphql = <<<'GQL'
        query ($search: String, $perPage: Int) {
            Page(perPage: $perPage) {
                media(search: $search, type: MANGA, sort: SEARCH_MATCH) {
                    id
                    idMal
                    format
                    countryOfOrigin
                    title { romaji english }
                    coverImage { large }
                    chapters
                    volumes
                    averageScore
                    genres
                    description(asHtml: false)
                    staff(perPage: 1) { nodes { name { full } } }
                }
            }
        }
        GQL;

        $items = $this->queryAniList($graphql, $query, $limit);

        return collect($items)->map(function (array $item): array {
            $score = isset($item['averageScore']) ? round($item['averageScore'] / 10, 2) : null;
            $type = match (true) {
                ($item['format'] ?? null) === 'ONE_SHOT' => 'One-shot',
                ($item['format'] ?? null) === 'NOVEL' => 'Novel',
                ($item['countryOfOrigin'] ?? null) === 'KR' => 'Manhwa',
                ($item['countryOfOrigin'] ?? null) === 'CN' => 'Manhua',
                default => 'Manga',
            };

            return [
                'mal_id' => $item['idMal'] ?? $item['id'],
                'type' => $type,
                'title' => $item['title']['romaji'] ?? $item['title']['english'] ?? 'Unknown Title',
                'image_url' => $item['coverImage']['large'] ?? null,
                'total_chapters' => $item['chapters'] ?? null,
                'total_volumes' => $item['volumes'] ?? null,
                'author' => $item['staff']['nodes'][0]['name']['full'] ?? null,
                'score_mal' => $score,
                'genres' => $this->normalizeGenres($item['genres'] ?? []),
                'synopsis' => isset($item['description']) ? strip_tags($item['description']) : null,
            ];
        })->values()->all();
    }

    private function queryAniList(string $graphql, string $search, int $perPage): array
    {
        $client = Http::timeout(4)->connectTimeout(2);
        if (app()->isLocal()) {
            $client = $client->withoutVerifying();
        }

        try {
            $response = $client->post(self::ANILIST_URL, [
                'query' => $graphql,
                'variables' => [
                    'search' => $search,
                    'perPage' => $perPage,
                ],
            ]);

            if (! $response->successful()) {
                return [];
            }

            return $response->json('data.Page.media', []);
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function normalizeGenres(array $genres): array
    {
        return collect($genres)->map(fn ($genre) => is_array($genre) ? ($genre['name'] ?? null) : $genre)
            ->filter(fn ($genre) => is_string($genre) && trim($genre) !== '')
            ->map(fn ($genre) => trim($genre))->unique()->values()->all();
    }

    public function mapAnime(array $data): array
    {
        return [
            'mal_id' => $data['mal_id'] ?? null,
            'title' => $data['title'] ?? 'Unknown Title',
            'image_url' => $data['images']['jpg']['large_image_url']
                ?? $data['images']['jpg']['image_url']
                ?? null,
            'total_episodes' => $data['episodes'] ?? null,
            'studio' => $data['studios'][0]['name'] ?? null,
            'score_mal' => $data['score'] ?? null,
            'genres' => $this->normalizeGenres($data['genres'] ?? []),
            'synopsis' => $data['synopsis'] ?? null,
        ];
    }

    public function mapComic(array $data): array
    {
        $rawType = $data['type'] ?? 'Manga';
        $type = in_array($rawType, self::ALLOWED_COMIC_TYPES, true) ? $rawType : 'Manga';

        return [
            'mal_id' => $data['mal_id'] ?? null,
            'type' => $type,
            'title' => $data['title'] ?? 'Unknown Title',
            'image_url' => $data['images']['jpg']['large_image_url']
                ?? $data['images']['jpg']['image_url']
                ?? null,
            'total_chapters' => $data['chapters'] ?? null,
            'total_volumes' => $data['volumes'] ?? null,
            'author' => $data['authors'][0]['name'] ?? null,
            'score_mal' => $data['score'] ?? null,
            'genres' => $this->normalizeGenres($data['genres'] ?? []),
            'synopsis' => $data['synopsis'] ?? null,
        ];
    }
}
