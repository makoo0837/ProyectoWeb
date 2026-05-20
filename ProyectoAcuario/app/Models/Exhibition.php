<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

#[Fillable([
    'name', 'slug', 'description', 'long_description', 'capacity_max',
    'price_adult', 'price_child', 'price_senior', 'duration_minutes',
    'image_main', 'image_gallery', 'is_active', 'display_order'
])]
#[Hidden([])]
class Exhibition extends Model
{
    /**
     * Casts de atributos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'image_gallery' => 'array',
            'is_active' => 'boolean',
            'price_adult' => 'decimal:2',
            'price_child' => 'decimal:2',
            'price_senior' => 'decimal:2',
            'display_order' => 'integer',
        ];
    }

    // 🔗 Relaciones
    public function timeSlots(): HasMany
    {
        return $this->hasMany(TimeSlot::class);
    }

    public function species(): HasMany
    {
        return $this->hasMany(Species::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // 🎯 Helpers útiles
    public function getAvailableSlotsForDate(string $date)
    {
        return $this->timeSlots()
            ->where('date', $date)
            ->where('status', 'available')
            ->whereColumn('tickets_sold', '<', 'capacity_max')
            ->get();
    }

    public function isFullyBookedForDate(string $date): bool
    {
        return $this->timeSlots()
            ->where('date', $date)
            ->where('status', 'full')
            ->exists();
    }
}