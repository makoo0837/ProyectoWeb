<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Species extends Model
{
    use HasFactory;

    // Campos permitidos para guardarse en masa
    protected $fillable = [
        'exhibition_id',
        'common_name',
        'scientific_name',
        'description',
        'image', // Cambiado a 'image' para coincidir con tu migración
        'danger_level',
        'conservation_status'
    ];

    // Relación con la exhibición
    public function exhibition()
    {
        return $this->belongsTo(Exhibition::class);
    }
}