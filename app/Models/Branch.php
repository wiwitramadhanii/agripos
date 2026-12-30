<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    protected $fillable = [
        'branch_code',
        'branch_name',
        'address',
        'phone',
        'status',
    ];

    /**
     * Semua pengguna yang terdaftar pada cabang.
     */
    public function appUsers(): HasMany
    {
        return $this->hasMany(AppUser::class, 'branch_id');
    }

    /**
     * Admin yang bertanggung jawab pada cabang.
     */
    public function admins(): HasMany
    {
        return $this->hasMany(AppUser::class, 'branch_id')
            ->where('role', 'admin');
    }

    /**
     * Produk milik cabang.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'branch_id');
    }

    /**
     * Pembelian milik cabang.
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class, 'branch_id');
    }
}
