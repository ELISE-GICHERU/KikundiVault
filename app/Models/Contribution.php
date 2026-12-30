<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contribution extends Model
{
    protected $fillable = [
        'chama_id',
        'user_id',
        'amount',
        'fine_amount',
        'mpesa_code',
        'status',
        'paid_at',

    ];
    
    protected $casts = [
        'paid_at' => 'datetime',

    ];
    
    public function chama(): BelongsTo
    {
        return $this->belongsTo(Chama::class);

    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);

    }
}
