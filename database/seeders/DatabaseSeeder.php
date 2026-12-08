<?php

namespace Database\Seeders;

use App\Models\Anime;
use App\Models\AnimeLog;
use App\Models\Comic;
use App\Models\ComicLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@shiorilist.test'],
            [
                'name' => 'Demo Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'user@shiorilist.test'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $animes = [
            [
                'mal_id' => 52991,
                'title' => 'Sousou no Frieren',
                'image_url' => 'https://cdn.myanimelist.net/images/anime/1015/138006l.jpg',
                'total_episodes' => 28,
                'studio' => 'Madhouse',
                'score_mal' => 9.32,
                'synopsis' => 'After a ten-year quest to defeat the Demon King, the elf mage Frieren embarks on a new journey to understand humanity.',
            ],
            [
                'mal_id' => 5114,
                'title' => 'Fullmetal Alchemist: Brotherhood',
                'image_url' => 'https://cdn.myanimelist.net/images/anime/1208/94745l.jpg',
                'total_episodes' => 64,
                'studio' => 'Bones',
                'score_mal' => 9.09,
                'synopsis' => 'Two brothers search for the Philosopher\'s Stone after an attempt to revive their deceased mother goes wrong.',
            ],
            [
                'mal_id' => 9253,
                'title' => 'Steins;Gate',
                'image_url' => 'https://cdn.myanimelist.net/images/anime/1935/127974l.jpg',
                'total_episodes' => 24,
                'studio' => 'White Fox',
                'score_mal' => 9.07,
                'synopsis' => 'A self-proclaimed mad scientist discovers a way to send messages to the past using a modified microwave.',
            ],
            [
                'mal_id' => 16498,
                'title' => 'Shingeki no Kyojin',
                'image_url' => 'https://cdn.myanimelist.net/images/anime/10/47347l.jpg',
                'total_episodes' => 25,
                'studio' => 'Wit Studio',
                'score_mal' => 8.55,
                'synopsis' => 'Humanity fights for survival behind giant walls against man-eating Titans.',
            ],
            [
                'mal_id' => 40748,
                'title' => 'Jujutsu Kaisen',
                'image_url' => 'https://cdn.myanimelist.net/images/anime/1171/109222l.jpg',
                'total_episodes' => 24,
                'studio' => 'MAPPA',
                'score_mal' => 8.58,
                'synopsis' => 'A high school student swallows a cursed talisman and joins a secret organization of Jujutsu Sorcerers.',
            ],
        ];

        foreach ($animes as $animeData) {
            Anime::updateOrCreate(['mal_id' => $animeData['mal_id']], $animeData);
        }

        $comics = [
            [
                'mal_id' => 2,
                'type' => 'Manga',
                'title' => 'Berserk',
                'image_url' => 'https://cdn.myanimelist.net/images/manga/1/157897l.jpg',
                'total_chapters' => null,
                'total_volumes' => null,
                'author' => 'Miura, Kentarou',
                'score_mal' => 9.47,
                'synopsis' => 'Guts, a lone mercenary, battles his way through a dark medieval world filled with demons and fate.',
            ],
            [
                'mal_id' => 121496,
                'type' => 'Manhwa',
                'title' => 'Solo Leveling',
                'image_url' => 'https://cdn.myanimelist.net/images/manga/3/222295l.jpg',
                'total_chapters' => 201,
                'total_volumes' => 14,
                'author' => 'Chugong',
                'score_mal' => 8.66,
                'synopsis' => 'The weakest hunter of all mankind gains a mysterious system that allows him to level up without limits.',
            ],
            [
                'mal_id' => 13,
                'type' => 'Manga',
                'title' => 'One Piece',
                'image_url' => 'https://cdn.myanimelist.net/images/manga/2/253146l.jpg',
                'total_chapters' => null,
                'total_volumes' => null,
                'author' => 'Oda, Eiichiro',
                'score_mal' => 9.22,
                'synopsis' => 'Monkey D. Luffy sets sail with his crew to find the legendary treasure One Piece and become King of the Pirates.',
            ],
            [
                'mal_id' => 132214,
                'type' => 'Manhwa',
                'title' => 'Omniscient Reader\'s Viewpoint',
                'image_url' => 'https://cdn.myanimelist.net/images/manga/2/247824l.jpg',
                'total_chapters' => null,
                'total_volumes' => null,
                'author' => 'Sing-Shong',
                'score_mal' => 8.75,
                'synopsis' => 'An ordinary office worker\'s favorite web novel suddenly becomes reality, and only he knows how the world ends.',
            ],
            [
                'mal_id' => 1706,
                'type' => 'Manga',
                'title' => 'JoJo no Kimyou na Bouken Part 7: Steel Ball Run',
                'image_url' => 'https://cdn.myanimelist.net/images/manga/3/179882l.jpg',
                'total_chapters' => 95,
                'total_volumes' => 24,
                'author' => 'Araki, Hirohiko',
                'score_mal' => 9.31,
                'synopsis' => 'A cross-country horse race across 1890 America hides a conspiracy involving the Spin and the Saint\'s Corpse.',
            ],
        ];

        foreach ($comics as $comicData) {
            Comic::updateOrCreate(['mal_id' => $comicData['mal_id']], $comicData);
        }

        // Seed initial logs for Demo User
        $frieren = Anime::where('mal_id', 52991)->first();
        $steinsGate = Anime::where('mal_id', 9253)->first();
        $jjk = Anime::where('mal_id', 40748)->first();

        if ($frieren) {
            AnimeLog::updateOrCreate(
                ['user_id' => $user->id, 'anime_id' => $frieren->id],
                ['status' => 'watching', 'current_episode' => 14, 'personal_rating' => 10, 'review_notes' => 'Masterpiece fantasy pacing and soundtrack.']
            );
        }
        if ($steinsGate) {
            AnimeLog::updateOrCreate(
                ['user_id' => $user->id, 'anime_id' => $steinsGate->id],
                ['status' => 'completed', 'current_episode' => 24, 'personal_rating' => 9, 'review_notes' => 'El Psy Kongroo.', 'completed_at' => now()->subDays(10)]
            );
        }
        if ($jjk) {
            AnimeLog::updateOrCreate(
                ['user_id' => $user->id, 'anime_id' => $jjk->id],
                ['status' => 'plan_to_watch', 'current_episode' => 0]
            );
        }

        $soloLeveling = Comic::where('mal_id', 121496)->first();
        $orv = Comic::where('mal_id', 132214)->first();

        if ($soloLeveling) {
            ComicLog::updateOrCreate(
                ['user_id' => $user->id, 'comic_id' => $soloLeveling->id],
                ['status' => 'completed', 'current_chapter' => 201, 'current_volume' => 14, 'personal_rating' => 9, 'review_notes' => 'Incredible art and hype moments.', 'completed_at' => now()->subDays(5)]
            );
        }
        if ($orv) {
            ComicLog::updateOrCreate(
                ['user_id' => $user->id, 'comic_id' => $orv->id],
                ['status' => 'reading', 'current_chapter' => 185, 'current_volume' => 0, 'personal_rating' => 10, 'review_notes' => 'Best meta-narrative manhwa.']
            );
        }
    }
}
