<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** ----- Role constants ----- */
    public const ROLE_ADMIN  = 'admin';
    public const ROLE_EDITOR = 'editor';
    public const ROLE_USER   = 'user';

    /** ----- Mass assignable ----- */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /** ----- Hidden ----- */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /** ----- Casts & defaults ----- */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'role' => 'string',
    ];

    // Default attributes (in case DB default is missing)
    protected $attributes = [
        'role' => self::ROLE_USER,
    ];

    /** 
     * Auto-hash password on set.
     * Avoids double hashing if value already looks hashed.
     */
    protected function password(): Attribute
    {
        return Attribute::make(
            set: fn ($value) =>
                blank($value) ? null
                : (str_starts_with((string) $value, '$2y$') ? $value : bcrypt($value))
        );
    }

    /**
     * Normalize role (trim + lowercase) on set.
     */
    protected function role(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => strtolower(trim((string) $value ?: self::ROLE_USER)),
        );
    }

    /** ----- Helpers ----- */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isEditor(): bool
    {
        return $this->role === self::ROLE_EDITOR;
    }

    public function isUser(): bool
    {
        return $this->role === self::ROLE_USER;
    }

    /** ----- Relationships ----- */
    public function posts()
    {
        return $this->hasMany(\App\Models\Post::class);
    }

    /** ----- Query scopes ----- */
    public function scopeRole($query, string $role)
    {
        return $query->where('role', strtolower(trim($role)));
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', self::ROLE_ADMIN);
    }

    public function scopeEditors($query)
    {
        return $query->where('role', self::ROLE_EDITOR);
    }

    public function scopeUsers($query)
    {
        return $query->where('role', self::ROLE_USER);
    }
}