<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Message extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender_id',
        'original_content',
        'filtered_content',
        'has_violation',
        'violation_types',
        'is_system_warning',
    ];

    protected function casts(): array
    {
        return [
            'has_violation' => 'boolean',
            'violation_types' => 'array',
            'is_system_warning' => 'boolean',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function audits(): HasMany
    {
        return $this->hasMany(MessageAudit::class);
    }
}