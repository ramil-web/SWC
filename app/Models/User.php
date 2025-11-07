<?php

namespace App\Models;

use App\Attributes\Fillable;
use App\Traits\LoadsAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

#[Fillable('name')]
#[Fillable('email')]
#[Fillable('password', cast: 'hashed')]
class User extends Authenticatable implements JWTSubject
{
    use HasFactory, LoadsAttributes;

    protected $hidden = [
        'password'
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
