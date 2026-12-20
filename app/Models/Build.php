<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Build extends Model
{
    protected $fillable = ['user_id', 'name'];

    public function user(): BelongsTo
    {
        return $this->belongsTo('App\Models\User');
    }

    public function items(): HasMany
    {
        return $this->hasMany('App\Models\BuildItem');
    }

    // cena se neuklada, pocita se z dilu
    public function totalPrice(): int
    {
        $total = 0;

        foreach ($this->items as $item) {
            $total += $item->component->price;
        }

        return $total;
    }
}
