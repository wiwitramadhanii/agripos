<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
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

    /**
     * Relasi pengguna dengan cabang.
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    /**
     * Memeriksa apakah pengguna adalah owner.
     */
    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    /**
     * Memeriksa apakah pengguna adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Memeriksa apakah pengguna adalah kasir.
     */
    public function isKasir(): bool
    {
        return in_array($this->role, ['cashier', 'kasir'], true);
    }

    /**
     * Memeriksa apakah pengguna memiliki cabang.
     */
    public function hasBranch(): bool
    {
        return !is_null($this->branch_id);
    }
}
