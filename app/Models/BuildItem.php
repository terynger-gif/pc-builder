<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuildItem extends Model
{
    protected $fillable = ['build_id', 'component_id'];

    public function build(): BelongsTo
    {
        return $this->belongsTo('App\Models\Build');
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo('App\Models\Component');
    }
}
