<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ward extends Model
{
    protected $fillable = ['name', 'code'];

    public function houses(): HasMany
    {
        return $this->hasMany(House::class);
    }

    public function readers(): HasMany
    {
        return $this->hasMany(User::class, 'ward_id')->where('role', 'reader');
    }
}