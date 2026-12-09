<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'email_hash',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'email',
        'email_hash',
    ];

    protected function casts(): array
    {
        return [
            'email' => 'encrypted',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            if ($user->isDirty('email') && filled($user->email)) {
                $user->email_hash = self::hashEmail($user->email);
            }
        });
    }

    public static function hashEmail(string $email): string
    {
        return hash_hmac('sha256', mb_strtolower(trim($email)), (string) config('app.key'));
    }

    public static function findByEmail(string $email): ?self
    {
        return self::where('email_hash', self::hashEmail($email))->first();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function animeLogs(): HasMany
    {
        return $this->hasMany(AnimeLog::class);
    }

    public function comicLogs(): HasMany
    {
        return $this->hasMany(ComicLog::class);
    }
}
