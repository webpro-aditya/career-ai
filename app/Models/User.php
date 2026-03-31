<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'review_credits',
        'target_role',
        'experience_level',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────
    public function resumes(): HasMany
    {
        return $this->hasMany(Resume::class);
    }

    public function analyses(): HasMany
    {
        return $this->hasMany(Analysis::class);
    }

    // ─── Business Logic ───────────────────────────────────────────
    public function hasCredits(): bool
    {
        return $this->review_credits > 0;
    }

    public function deductCredit(): bool
    {
        if (! $this->hasCredits()) {
            return false;
        }
        $this->decrement('review_credits');
        return true;
    }
}
