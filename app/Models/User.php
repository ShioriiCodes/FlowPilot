<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use \Database\Factories\UserFactory */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'business_id',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function ownedBusiness(): HasOne
    {
        return $this->hasOne(Business::class, 'owner_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isOwner(): bool
    {
        return $this->getRoleName() === Role::OWNER;
    }

    public function isAdmin(): bool
    {
        return $this->getRoleName() === Role::ADMIN;
    }

    public function isStaff(): bool
    {
        return $this->getRoleName() === Role::STAFF;
    }

    /** Resolve role name from relationship or by role_id so it works when role isn't loaded. */
    protected function getRoleName(): ?string
    {
        if ($this->relationLoaded('role') && $this->role) {
            return $this->role->name;
        }
        if (!$this->role_id) {
            return null;
        }
        return Role::find($this->role_id)?->name;
    }

    /** Owner: full access. Admin: manage bookings + customers. Staff: view bookings only. */
    public function canManageBookings(): bool
    {
        return $this->isOwner() || $this->isAdmin() || $this->isStaff();
    }

    public function canManageCustomers(): bool
    {
        return $this->isOwner() || $this->isAdmin();
    }

    public function canManageServices(): bool
    {
        return $this->isOwner() || $this->isAdmin();
    }

    public function canManagePayments(): bool
    {
        return $this->isOwner() || $this->isAdmin();
    }

    public function canViewBookings(): bool
    {
        return $this->isOwner() || $this->isAdmin() || $this->isStaff();
    }

    /** Only owner and admin can create/edit/delete bookings; staff can only view. */
    public function canModifyBookings(): bool
    {
        return $this->isOwner() || $this->isAdmin();
    }

    /** Public role name for Blade (e.g. sidebar). Resolves from role_id if role not loaded. */
    public function roleName(): ?string
    {
        return $this->getRoleName();
    }

    /** Check if user has any of the given roles (case-insensitive). */
    public function hasRole(string ...$roles): bool
    {
        $name = $this->getRoleName();
        if ($name === null) {
            return false;
        }
        $normalized = strtolower(trim($name));
        foreach ($roles as $role) {
            if ($normalized === strtolower(trim($role))) {
                return true;
            }
        }
        return false;
    }

    /**
     * Business context for this user: the business they belong to, or the business they own.
     * Use this instead of business_id so owners without business_id set still see their data.
     */
    public function getBusinessId(): ?int
    {
        if ($this->business_id !== null) {
            return (int) $this->business_id;
        }
        $owned = $this->ownedBusiness()->first();
        return $owned ? (int) $owned->id : null;
    }
}
