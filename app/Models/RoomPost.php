<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomPost extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'description', 'address',
        'city', 'district', 'ward', 'street_address', 'landmark_note', 'location_privacy',
        'latitude', 'longitude', 'price', 'area', 'image_path',
        'status', 'availability', 'rejection_reason',
        'risk_score', 'risk_level', 'risk_factors', 'is_flagged',
        'vip_level', 'vip_expires_at', 'pushed_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'area' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'risk_score' => 'integer',
            'risk_factors' => 'array',
            'is_flagged' => 'boolean',
            'vip_level' => 'integer',
            'vip_expires_at' => 'datetime',
            'pushed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(RoomPostImage::class, 'room_post_id')->orderByDesc('is_primary')->orderBy('id');
    }

    /**
     * Check if post is currently active VIP
     */
    public function isVip(): bool
    {
        return $this->vip_level > 0 && ($this->vip_expires_at === null || $this->vip_expires_at->isFuture());
    }

    /**
     * Get effective VIP level (0 if expired)
     */
    public function getEffectiveVipLevelAttribute(): int
    {
        return $this->isVip() ? (int) $this->vip_level : 0;
    }

    /**
     * Get VIP badge HTML (Option 1: Glassmorphism Luxury)
     */
    public function getVipBadgeAttribute(): string
    {
        if (!$this->isVip()) {
            return '';
        }

        return match ((int) $this->vip_level) {
            3 => '<span class="glass-badge glass-diamond"><i class="bi bi-stars me-1"></i>Phòng Tuyển Chọn</span>',
            2 => '<span class="glass-badge glass-gold"><i class="bi bi-fire me-1"></i>Đang Được Quan Tâm</span>',
            1 => '<span class="glass-badge glass-silver"><i class="bi bi-shield-check me-1"></i>Đã Thẩm Định</span>',
            default => '',
        };
    }

    /**
     * Get VIP label text
     */
    public function getVipLabelAttribute(): string
    {
        if (!$this->isVip()) {
            return '';
        }

        return match ((int) $this->vip_level) {
            3 => 'Phòng Tuyển Chọn',
            2 => 'Đang Được Quan Tâm',
            1 => 'Đã Thẩm Định',
            default => '',
        };
    }

    /**
     * Scope query ordered by VIP priority, then pushed_at, then latest
     */
    public function scopePrioritized($query)
    {
        return $query->orderByRaw('CASE WHEN vip_level > 0 AND (vip_expires_at IS NULL OR vip_expires_at > NOW()) THEN vip_level ELSE 0 END DESC')
            ->orderByRaw('COALESCE(pushed_at, created_at) DESC');
    }

    /**
     * Scope query with Haversine distance in KM.
     */
    public function scopeWithDistance($query, float $lat, float $lng)
    {
        $haversine = "(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude))))";

        return $query->select('*')
            ->selectRaw("{$haversine} AS distance", [$lat, $lng, $lat]);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites', 'room_post_id', 'user_id')->withTimestamps();
    }

    /**
     * Kiểm tra xem bài đăng có bật chế độ ẩn vị trí chính xác không
     */
    public function getIsApproximateLocationAttribute(): bool
    {
        return $this->location_privacy === 'approximate';
    }

    /**
     * Tự động tính khoảng cách tới các tiện ích / trường đại học lân cận (km)
     */
    public function getNearbyLandmarksAttribute(): array
    {
        if (!$this->latitude || !$this->longitude) {
            return [];
        }

        $landmarks = \App\Http\Controllers\TimPhongController::$landmarks;
        $nearby = [];
        $lat1 = (float) $this->latitude;
        $lng1 = (float) $this->longitude;

        foreach ($landmarks as $key => $lm) {
            $lat2 = (float) $lm['lat'];
            $lng2 = (float) $lm['lng'];

            $theta = $lng1 - $lng2;
            $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +
                    cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
            $dist = acos(min(1.0, max(-1.0, $dist)));
            $km = round(rad2deg($dist) * 60 * 1.1515 * 1.609344, 2);

            if ($km <= 6.0) { // Trong bán kính 6km
                $nearby[] = [
                    'name' => $lm['name'],
                    'distance' => $km,
                    'distance_label' => $km < 1 ? round($km * 1000) . 'm' : $km . ' km',
                ];
            }
        }

        usort($nearby, fn($a, $b) => $a['distance'] <=> $b['distance']);

        return array_slice($nearby, 0, 4); // Lấy tối đa 4 địa điểm gần nhất
    }
}