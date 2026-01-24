<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'firstname',
        'lastname',
        'department',
        'role',
        'email',
        'password',
        'employee_id',
        'position',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // JWT Methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'department' => $this->department,
            'role' => $this->role,
        ];
    }

    // Helper method to get redirect URL based on department
    public function getRedirectUrl(): string
    {
        return match($this->department) {
            'pgo' => 'http://localhost:3000',
            'ppdo' => 'http://localhost:3001',
            default => 'http://localhost:3000',
        };
    }
}
