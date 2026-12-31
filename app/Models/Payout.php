<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Iluminate\Database\Eloquent\Relations\BelongsTo;


class Payout extends Model
{
    protected $fillable = [
        'chama_id',
        'user_id',
        'amount',
        'cycle_number',
        'paid_at',
    ];

    protected function casts(): array
    {
        return[
            'paid_at' => 'datetime',

        ];
    }
    
    public function chama(): BelongsTo
    {
        return $this->belongsTo(Chama::class);

    }

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}