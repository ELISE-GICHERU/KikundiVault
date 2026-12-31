<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chama extends Model
{
    protected $fillable = [
        'name',
        'description',
        'contribution_amount',
        'frequency',
        'created_by',

    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');

    }

    public function members(): HasMany
    {
        return $this->hasMany(ChamaMember::class);

    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class);

    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function payouts():HasMany
    {
    return $this->hasMany(Payout::class);
    }

}
