<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bookmark extends Model
{
    protected $fillable = ['user_id', 'module_id'];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class);
    }
}
