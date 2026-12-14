<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coche extends Model
{
    protected $table = 'coches';

    protected $fillable = [
        'marca',
        'modelo',
        'anio',
        'precio',
        'kilometros',
    ];

    protected function casts(): array
    {
        return [
            'anio' => 'integer',
            'precio' => 'decimal:2',
            'kilometros' => 'integer',
        ];
    }
}
