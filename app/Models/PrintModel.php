<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'name', 'category', 'description', 'estimated_print_minutes', 'is_featured'])]
class PrintModel extends Model
{
    public function quotes(): HasMany
    {
        return $this->hasMany(PrintQuote::class);
    }

    protected function casts(): array
    {
        return [
            'estimated_print_minutes' => 'integer',
            'is_featured' => 'boolean',
        ];
    }
}
