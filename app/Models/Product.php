<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'stock',
        'tipo_unidad',
        'precio',
    ];

    protected $casts = [
        // Mantener decimales (p.ej. metros de malla) con 2 dígitos.
        'stock' => 'decimal:2',
        'precio' => 'decimal:2',
    ];
}

