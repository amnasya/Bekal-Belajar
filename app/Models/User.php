<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_PARENT = 'parent';

    public const ROLE_TEACHER = 'teacher';

    public const ROLE_ADMIN = 'admin';

    /** Roles a visitor may choose when registering. */
    public const SELF_REGISTER_ROLES = [self::ROLE_PARENT, self::ROLE_TEACHER];

    public const ROLES = [self::ROLE_PARENT, self::ROLE_TEACHER, self::ROLE_ADMIN];

    public const ROLE_LABELS = [
        self::ROLE_PARENT => 'Orang tua',
        self::ROLE_TEACHER => 'Guru',
        self::ROLE_ADMIN => 'Admin',
    ];

    /** Mirrors the column default so a freshly created model knows its role before it is reloaded. */
    protected $attributes = ['role' => self::ROLE_PARENT];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    public function children(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Child::class)->orderBy('name');
    }

    public function bookmarks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function hasBookmarked(Module $module): bool
    {
        return $this->bookmarks()->where('module_id', $module->id)->exists();
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isParent(): bool
    {
        return $this->role === self::ROLE_PARENT;
    }

    public function isTeacher(): bool
    {
        return $this->role === self::ROLE_TEACHER;
    }

    public function roleLabel(): string
    {
        return self::ROLE_LABELS[$this->role] ?? $this->role;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
