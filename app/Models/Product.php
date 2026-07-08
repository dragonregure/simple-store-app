<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['product_code', 'product_name', 'status', 'quantity', 'price'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @return BelongsToMany<Order, $this>
     */
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_products')
            ->withPivot(['applied_price', 'quantity'])
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany<SaleSchedule, $this>
     */
    public function saleSchedules(): BelongsToMany
    {
        return $this->belongsToMany(SaleSchedule::class, 'sale_schedule_products');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'price' => 'integer',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Cast the status attribute to an integer when retrieving and to a string when setting.
     * @return Attribute<int, int|string>
     */
    protected function status(): Attribute
    {
        return Attribute::make(
            get: fn (string $value): int => (int) $value,
            set: fn (int|string $value): string => (string) $value,
        );
    }
}
