<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Component extends Model
{
    protected $fillable = ['category_id', 'manufacturer', 'name', 'price', 'socket', 'memory_type', 'watts'];

    public function category(): BelongsTo
    {
        return $this->belongsTo('App\Models\Category');
    }
}
