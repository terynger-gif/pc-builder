<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'position'];

    // 1:N
    public function components(): HasMany
    {
        return $this->hasMany('App\Models\Component');
    }
}
