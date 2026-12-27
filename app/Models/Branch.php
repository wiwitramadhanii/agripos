<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $table = 'branches';

    protected $fillable = [
        'branch_code',
        'branch_name',
        'address',
        'phone',
        'status',
    ];

    public function karyawans() {
        return $this->hasMany(AppUser::class, 'branch_id', 'id');
    }
}
