<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Settlement extends Model
{
    protected $fillable = ['code', 'driver_id', 'amount', 'method', 'reference', 'status', 'confirmed_at'];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'confirmed_at' => 'datetime',
        ];
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
