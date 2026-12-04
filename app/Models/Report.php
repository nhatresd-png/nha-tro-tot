<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = [
        'room_post_id',
        'reporter_id',
        'ip_address',
        'reason',
        'description',
        'proof_image',
        'reporter_reputation',
        'is_verified_interaction',
        'is_competitor',
        'weight_applied',
        'status',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'is_verified_interaction' => 'boolean',
            'is_competitor' => 'boolean',
        ];
    }

    public static array $reasonLabels = [
        'fake_price' => 'Giá ảo, thực tế đắt hơn nhiều so với giá đăng',
        'non_existent' => 'Phòng ảo, địa chỉ không có thật hoặc đã hết lâu rồi',
        'misleading_photos' => 'Hình ảnh giả mạo, phòng thực tế khác hoàn toàn',
        'scam_deposit' => 'Dấu hiệu lừa đảo bắt chuyển cọc trước khi xem',
        'unreachable_phone' => 'Số điện thoại không liên lạc được / spam',
        'other' => 'Lý do vi phạm khác',
    ];

    public function roomPost(): BelongsTo
    {
        return $this->belongsTo(RoomPost::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }
}