<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'region_code',
    'print_model_id',
    'model_name',
    'material_code',
    'quantity',
    'currency',
    'unit_price',
    'total_price',
    'status',
])]
class PrintQuote extends Model
{
    public function region(): BelongsTo
    {
        return $this->belongsTo(PrintRegion::class, 'region_code', 'code');
    }

    public function printModel(): BelongsTo
    {
        return $this->belongsTo(PrintModel::class);
    }

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }
}
