<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['region_code', 'material_code', 'unit_price'])]
class PrintRegionRate extends Model
{
    public function region(): BelongsTo
    {
        return $this->belongsTo(PrintRegion::class, 'region_code', 'code');
    }

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
        ];
    }
}
