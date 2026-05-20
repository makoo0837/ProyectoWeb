<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'user_id', 'exhibition_id', 'rating', 'comment', 'is_approved'
])]
class Review extends Model
{
    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
            'rating' => 'integer',
        ];
    }

    // 🔗 Relaciones
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exhibition(): BelongsTo
    {
        return $this->belongsTo(Exhibition::class);
    }

    // 🎯 Helpers
    public function getStarsAttribute(): string
    {
        return str_repeat('⭐', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    public static function getAverageRatingForExhibition(int $exhibitionId): float
    {
        return static::where('exhibition_id', $exhibitionId)
            ->where('is_approved', true)
            ->avg('rating') ?? 0;
    }
}