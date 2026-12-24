<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    
    ];

    protected $hidden = [
        'password',
        'remember_token',

    ];

    protected function casts(): array
    { 
        return [
            'email_verified_at' =>  'datetime',
            'password' => 'hashed',

        ];

    } 

    public function memberships(): HasMany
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
}
