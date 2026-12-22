<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Loan extends Model
{
    protected $fillable = [
        'chama_id',
        'user_id',
        'principal_amount',
        'interest_rate',
        'total_repayable',
        'due_date',
        'status',

    ];

    protected $casts = [
        'due_date'   => 'date',

    ];

    public function chama(): BelongTo
    {
        return $this->belongsTo(Chama::class);

    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
