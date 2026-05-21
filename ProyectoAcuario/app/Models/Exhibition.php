<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exhibition extends Model
{
    /**
     * Los atributos que son asignables en masa.
     * Esto permite que Exhibition::create($validated) funcione sin bloquearse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'long_description',
        'capacity_max',
        'price_adult',
        'price_child',
        'price_senior',
        'duration_minutes',
        'image_main',
        'display_order',
        'is_active',
    ];

    /**
     * Los atributos que deben ser casteados a tipos nativos.
     * Laravel 11/12/13 maneja los casts de manera segura mediante este método.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'capacity_max' => 'integer',
            'duration_minutes' => 'integer',
            'display_order' => 'integer',
            'price_adult' => 'decimal:2',
            'price_child' => 'decimal:2',
            'price_senior' => 'decimal:2',
        ];
    }

    // 🔗 Relaciones (Plurales porque una exhibición tiene MUCHOS elementos)

    /**
     * Relación con los Horarios (Time Slots)
     */
    public function timeSlots(): HasMany
    {
        // Recuerda la S mayúscula que corregimos en el nombre del archivo TimeSlot.php
        return $this->hasMany(TimeSlot::class);
    }

    /**
     * Relación con las Especies marinas de esta exhibición
     */
    public function species(): HasMany
    {
        return $this->hasMany(Species::class);
    }

    /**
     * Relación con las Reseñas/Comentarios
     */
    public function reviews(): HasMany
    {
        // En singular, apuntando al modelo Review que corregimos antes
        return $this->hasMany(Review::class);
    }
}