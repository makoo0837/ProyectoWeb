<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'user_id', 'booking_code', 'total_amount', 'status', 'payment_method',
    'payment_status', 'visitor_name', 'visitor_email', 'visitor_phone',
    'notes', 'booked_at', 'completed_at'
])]
class Booking extends Model
{
    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'booked_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    // 🔗 Relaciones
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    // 🎯 Helpers
    public function getVisitorDisplayNameAttribute(): string
    {
        return $this->visitor_name ?? $this->user?->name ?? 'Invitado';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed' || $this->status === 'completed';
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }
}