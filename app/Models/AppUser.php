<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AppUser extends Authenticatable
{
    protected $table = 'app_users';

    protected $fillable = [
        'employee_id',
        'name',
        'username',
        'password',
        'role',
        'branch_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relasi cabang
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // Relasi produk jika diperlukan
    public function isOwner()
    {
        return $this->role === 'owner';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isKasir()
    {
        return $this->role === 'kasir';
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'branch_id', 'branch_id');
    }
}
