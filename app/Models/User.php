<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

use App\Enums\UserRole;
use App\Enums\Department;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'extension',
        'office',
        'role',
        'department',
        'status',
        'sms_credits',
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
        'role' => UserRole::class,
        'department' => Department::class,
        'sms_credits' => 'decimal:2',
    ];

    // JWT Methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'office' => $this->office,
            'role' => $this->role->value ?? $this->role,
            'department' => $this->department->value ?? $this->department,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'middle_name' => $this->middle_name,
            'extension' => $this->extension,
            'email' => $this->email,
            'employee_id' => $this->employee_id,
            'position' => $this->position,
            'status' => $this->status,
            'sms_credits' => $this->sms_credits,
        ];
    }

    // Helper method to get redirect URL based on office
    public function getRedirectUrl(?string $preferredUrl = null): string
    {
        if ($preferredUrl) {
            return $preferredUrl;
        }

        return match($this->office) {
            'pgo' => env('PGO_FRONTEND_URL', 'http://localhost:3000'),
            'ppdo' => env('PPDO_FRONTEND_URL', 'http://localhost:3001'),
            'psoc' => env('PSOC_FRONTEND_URL', 'http://localhost:3002'),
            default => env('PGO_FRONTEND_URL', 'http://localhost:3000'),
        };
    }
}
