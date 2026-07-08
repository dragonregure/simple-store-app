<?php

namespace App\Models;

use Database\Factories\SaleScheduleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['sale_schedule_name', 'discount_in_percent', 'start_at', 'end_at'])]
class SaleSchedule extends Model
{
    /** @use HasFactory<SaleScheduleFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @return BelongsToMany<Product, $this>
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'sale_schedule_products');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'discount_in_percent' => 'integer',
            'start_at' => 'datetime',
            'end_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }
}
