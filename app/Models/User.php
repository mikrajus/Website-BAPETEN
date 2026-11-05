<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use Notifiable;
    protected $table = "user";
    protected $primaryKey = "id";
    public $timestamps = false;
    protected $guarded = [];
    protected $hidden = [
        "password_hash",
        "auth_key",
        "password_reset_token",
    ];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function getRememberToken()
    {
        return null;
    }

    public function setRememberToken($value)
    {
    }

    public function getRememberTokenName()
    {
        return null;
    }

    public function hasRole(string $role): bool
    {
        return DB::table("auth_assignment")
            ->where("user_id", (string) $this->id)
            ->where("item_name", $role)
            ->exists();
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole("superadmin");
    }

    public function getRoles(): array
    {
        return DB::table("auth_assignment")
            ->where("user_id", (string) $this->id)
            ->pluck("item_name")
            ->toArray();
    }

    public function getPrimaryRoleAttribute(): ?string
    {
        $roles = $this->getRoles();
        return $roles[0] ?? null;
    }
}
