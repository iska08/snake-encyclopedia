<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public $timestamps = false; // Menggunakan custom created_at tanpa updated_at

    protected $fillable = [
        'username',
        'email',
        'password_hash',
        'role',
    ];

    protected $hidden = [
        'password_hash',
    ];

    // Memberitahu Laravel untuk memakai password_hash untuk autentikasi
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // Helper pengecekan role
    public function hasRole(array|string $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }
        return $this->role === $roles;
    }
}