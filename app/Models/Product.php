<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'branch_id',
        'category_id',
        'sku',
        'product_name',
        'unit',
        'capital_price',
        'wholesale_price',
        'retail_price',
        'initial_stock',
        'current_stock',
        'minimum_stock',
    ];

    protected function casts(): array
    {
        return [
            'capital_price' => 'decimal:2',
            'wholesale_price' => 'decimal:2',
            'retail_price' => 'decimal:2',
            'initial_stock' => 'integer',
            'current_stock' => 'integer',
            'minimum_stock' => 'integer',
        ];
    }

    /**
     * Relasi ke kategori.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Relasi ke cabang.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /**
     * Relasi ke riwayat transaksi stok.
     */
    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class, 'product_id');
    }

    /**
     * Relasi ke pembelian.
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class, 'product_id');
    }
}
