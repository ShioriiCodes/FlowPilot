<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public const OWNER = 'owner';
    public const ADMIN = 'admin';
    public const STAFF = 'staff';

    protected $fillable = ['name'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function isOwner(): bool
    {
        return $this->name === self::OWNER;
    }

    public function isAdmin(): bool
    {
        return $this->name === self::ADMIN;
    }

    public function isStaff(): bool
    {
        return $this->name === self::STAFF;
    }
}
