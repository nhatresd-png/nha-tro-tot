<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'role', 'password', 'is_admin', 'is_active', 'reputation_score', 'violation_count', 'email_verified_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'password',
        'is_admin',
        'is_active',
        'reputation_score',
        'violation_count',
        'wallet_balance',
        'email_verified_at',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'reputation_score' => 'integer',
            'violation_count' => 'integer',
            'wallet_balance' => 'decimal:2',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin' || (bool) $this->is_admin;
    }

    public function isLandlord(): bool
    {
        return $this->role === 'landlord';
    }

    public function isTenant(): bool
    {
        return $this->role === 'tenant' || empty($this->role);
    }

    public function getRoleBadgeAttribute(): string
    {
        return match ($this->role) {
            'admin' => '<span class="badge bg-danger">Quản trị viên</span>',
            'landlord' => '<span class="badge bg-warning text-dark">Chủ trọ</span>',
            default => '<span class="badge bg-info text-dark">Khách thuê</span>',
        };
    }

    public function roomPosts(): HasMany
    {
        return $this->hasMany(RoomPost::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function messageAudits(): HasMany
    {
        return $this->hasMany(MessageAudit::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoriteRooms(): BelongsToMany
    {
        return $this->belongsToMany(RoomPost::class, 'favorites', 'user_id', 'room_post_id')->withTimestamps();
    }
}