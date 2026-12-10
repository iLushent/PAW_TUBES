<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'address', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_OWNER = 'owner';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_STAFF = 'staff';
    public const ROLE_KASIR = 'kasir';
    public const ROLE_PEMBELI = 'pembeli';

    public const ROLES = [
        self::ROLE_OWNER => 'Owner',
        self::ROLE_STAFF => 'Staf',
        self::ROLE_PEMBELI => 'Pembeli',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function handledOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'staff_id');
    }

    public function isOwner(): bool
    {
        return in_array($this->role, [self::ROLE_OWNER, self::ROLE_ADMIN], true);
    }

    public function isAdmin(): bool
    {
        return $this->isOwner();
    }

    public function isStaffMember(): bool
    {
        return in_array($this->role, [self::ROLE_STAFF, self::ROLE_KASIR], true);
    }

    public function isKasir(): bool
    {
        return $this->isStaffMember();
    }

    public function isPembeli(): bool
    {
        return $this->role === self::ROLE_PEMBELI;
    }

    public function isStaff(): bool
    {
        return $this->isOwner() || $this->isStaffMember();
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_OWNER, self::ROLE_ADMIN => 'Owner',
            self::ROLE_STAFF, self::ROLE_KASIR => 'Staf',
            self::ROLE_PEMBELI => 'Pembeli',
            default => ucfirst((string) $this->role),
        };
    }

    public function initial(): string
    {
        return mb_strtoupper(mb_substr(trim($this->name), 0, 1));
    }
}
