<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'booking_id', 'time_slot_id', 'ticket_type', 'price_paid',
    'qr_code', 'is_used', 'used_at'
])]
class Ticket extends Model
{
    protected function casts(): array
    {
        return [
            'is_used' => 'boolean',
            'used_at' => 'datetime',
            'price_paid' => 'decimal:2',
        ];
    }

    // 🔗 Relaciones
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    // 🎯 Helpers
    public function getExhibitionAttribute()
    {
        return $this->timeSlot->exhibition;
    }

    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price_paid, 2);
    }

    public function markAsUsed(): void
    {
        $this->update([
            'is_used' => true,
            'used_at' => now(),
        ]);
    }
}