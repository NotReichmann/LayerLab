<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'name',
    'technology',
    'description',
    'build_volume',
    'material_code',
    'estimated_print_minutes',
    'rating',
    'sort_order',
    'is_active',
])]
class PrintPrinter extends Model
{
    protected function casts(): array
    {
        return [
            'estimated_print_minutes' => 'integer',
            'rating' => 'decimal:1',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
