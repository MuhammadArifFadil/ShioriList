<?php

namespace Tests\Feature;

use App\Models\Anime;
use App\Models\Comic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ShioriListTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_monitor_online_users_and_user_is_blocked(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        DB::table('sessions')->insert([
            'id' => 'sess_1',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'payload' => 'test',
            'last_activity' => now()->timestamp,
        ]);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('User Activity Monitor')
            ->assertDontSee($user->email)
            ->assertDontSee('127.0.0.1')
            ->assertSee('sha256:')
            ->assertSee('Online');
    }

    public function test_user_can_add_manual_import_search_and_view_list_for_animes(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        // Manual add
        $this->actingAs($user)
            ->post('/my-animes/manual', [
                'title' => 'Custom Indie Anime',
                'studio' => 'Studio Custom',
                'total_episodes' => 12,
                'status' => 'watching',
                'current_episode' => 3,
                'personal_rating' => 9,
                'review_notes' => 'Great animation',
            ])
            ->assertRedirect('/my-animes');

        // Import from API payload with modal fields
        $this->actingAs($user)
            ->post('/my-animes/import', [
                'mal_id' => 11757,
                'title' => 'Sword Art Online',
                'total_episodes' => 25,
                'studio' => 'A-1 Pictures',
                'status' => 'watching',
                'current_episode' => 12,
                'personal_rating' => 8,
                'review_notes' => 'Aincrad arc is iconic',
            ])
            ->assertRedirect('/my-animes');

        $this->assertDatabaseHas('anime_logs', [
            'user_id' => $user->id,
            'current_episode' => 12,
            'personal_rating' => 8,
            'review_notes' => 'Aincrad arc is iconic',
        ]);

        // Search in grid view
        $this->actingAs($user)
            ->get('/my-animes?q=Sword')
            ->assertOk()
            ->assertSee('Sword Art Online')
            ->assertDontSee('Custom Indie Anime');

        // List view
        $this->actingAs($user)
            ->get('/my-animes?view=list')
            ->assertOk()
            ->assertSee('Sword Art Online')
            ->assertSee('Custom Indie Anime');
    }

    public function test_user_can_add_manual_import_search_and_view_list_for_comics(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        // Manual add
        $this->actingAs($user)
            ->post('/my-comics/manual', [
                'type' => 'Manhwa',
                'title' => 'My Custom Manhwa',
                'author' => 'Artist X',
                'total_chapters' => 50,
                'status' => 'reading',
                'current_chapter' => 10,
                'current_volume' => 1,
            ])
            ->assertRedirect('/my-comics');

        // Import from API payload
        $this->actingAs($user)
            ->post('/my-comics/import', [
                'mal_id' => 11,
                'type' => 'Manga',
                'title' => 'NARUTO',
                'total_chapters' => 700,
                'total_volumes' => 72,
                'author' => 'Masashi Kishimoto',
                'status' => 'completed',
            ])
            ->assertRedirect('/my-comics');

        // Search + list view
        $this->actingAs($user)
            ->get('/my-comics?q=NARUTO&view=list')
            ->assertOk()
            ->assertSee('NARUTO')
            ->assertDontSee('My Custom Manhwa');

        $this->assertDatabaseHas('comics', ['title' => 'My Custom Manhwa']);
        $this->assertEquals(1, Comic::where('mal_id', 11)->count());
    }

    public function test_home_page_shows_anime_and_comic_boxes_with_login_and_signup_for_guests(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Anime Watchlist')
            ->assertSee('Comic Reading List')
            ->assertSee('Create an Account First')
            ->assertSee('Login')
            ->assertSee('Sign Up');
    }

    public function test_login_distinguishes_wrong_email_and_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'kurone@gmail.com',
            'password' => bcrypt('secret123'),
        ]);

        // Wrong email
        $this->post('/login', [
            'email' => 'notfound@gmail.com',
            'password' => 'secret123',
        ])->assertSessionHasErrors('email');

        // Wrong password
        $this->post('/login', [
            'email' => 'kurone@gmail.com',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('password');
    }

    public function test_home_page_displays_users_latest_added_anime_and_comic_images(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->post('/my-animes/import', [
            'mal_id' => 52991,
            'title' => 'Sousou no Frieren',
            'image_url' => 'https://example.com/frieren.jpg',
            'status' => 'watching',
        ]);

        $this->actingAs($user)->post('/my-comics/import', [
            'mal_id' => 13,
            'type' => 'Manga',
            'title' => 'One Piece',
            'image_url' => 'https://example.com/onepiece.jpg',
            'status' => 'reading',
        ]);

        $this->actingAs($user)->get('/')
            ->assertOk()
            ->assertSee('https://example.com/frieren.jpg')
            ->assertSee('Latest: Sousou no Frieren')
            ->assertSee('https://example.com/onepiece.jpg')
            ->assertSee('Latest: One Piece');
    }

    public function test_user_can_request_and_reset_forgotten_password(): void
    {
        $user = User::factory()->create([
            'email' => 'resetme@example.com',
            'password' => bcrypt('OldPassword123!'),
        ]);

        $this->get('/forgot-password')->assertOk()->assertSee('Forgot Password');

        $this->post('/forgot-password', ['email' => 'resetme@example.com'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => $user->email_hash,
        ]);

        // Set known token and test password reset
        $plainToken = 'test-reset-token-123';
        DB::table('password_reset_tokens')
            ->where('email', $user->email_hash)
            ->update(['token' => bcrypt($plainToken)]);

        $this->post('/reset-password', [
            'token' => $plainToken,
            'email' => 'resetme@example.com',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ])->assertRedirect('/login');

        $this->post('/login', [
            'email' => 'resetme@example.com',
            'password' => 'NewPassword123!',
        ])->assertRedirect('/');
    }
}
