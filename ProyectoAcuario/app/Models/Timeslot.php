<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'exhibition_id', 'date', 'time_start', 'time_end', 'tickets_sold', 'status'
])]
class TimeSlot extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'time_start' => 'datetime:H:i',
            'time_end' => 'datetime:H:i',
        ];
    }

    // 🔗 Relaciones
    public function exhibition(): BelongsTo
    {
        return $this->belongsTo(Exhibition::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    // 🎯 Helpers
    public function getRemainingCapacity(): int
    {
        return $this->exhibition->capacity_max - $this->tickets_sold;
    }

    public function hasAvailability(): bool
    {
        return $this->getRemainingCapacity() > 0 && $this->status === 'available';
    }

    public function getFormattedTimeAttribute(): string
    {
        return date('H:i', strtotime($this->time_start)) . ' - ' . date('H:i', strtotime($this->time_end));
    }
}