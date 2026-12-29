<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'branch_code',
        'branch_name',
        'address',
        'phone',
        'status',
    ];

    public function appUsers()
    {
        return $this->hasMany(AppUser::class, 'branch_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'branch_id');
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
