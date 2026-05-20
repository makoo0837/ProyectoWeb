<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'exhibition_id', 'common_name', 'scientific_name', 'description',
    'image', 'danger_level', 'conservation_status'
])]
class Species extends Model
{
    // 🔗 Relaciones
    public function exhibition(): BelongsTo
    {
        return $this->belongsTo(Exhibition::class);
    }

    // 🎯 Helpers
    public function getDangerBadgeAttribute(): string
    {
        return match($this->danger_level) {
            'low' => '<span class="badge bg-success">Bajo</span>',
            'medium' => '<span class="badge bg-warning text-dark">Medio</span>',
            'high' => '<span class="badge bg-danger">Alto</span>',
            default => '<span class="badge bg-secondary">N/A</span>',
        };
    }
}