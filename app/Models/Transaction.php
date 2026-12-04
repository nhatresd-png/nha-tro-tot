<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_post_id',
        'type',
        'amount',
        'balance_after',
        'description',
        'payment_method',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'balance_after' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function roomPost(): BelongsTo
    {
        return $this->belongsTo(RoomPost::class);
    }

    /**
     * Get badge HTML for transaction type
     */
    public function getTypeBadgeAttribute(): string
    {
        return match ($this->type) {
            'deposit' => '<span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-arrow-down-left me-1"></i>Nạp tiền</span>',
            'buy_vip' => '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><i class="bi bi-stars me-1"></i>Mua VIP</span>',
            'push_post' => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle"><i class="bi bi-rocket-takeoff me-1"></i>Đẩy tin TOP</span>',
            default => '<span class="badge bg-secondary-subtle text-secondary">Giao dịch</span>',
        };
    }
}
