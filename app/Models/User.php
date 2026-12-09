<?php

namespace App\Models;

use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'foto_profil',
    ];

    public function getNameAttribute()
    {
        return $this->username;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin'], true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function assignableRoles(?self $target = null): array
    {
        $roles = ['karyawan'];

        if ($this->isSuperAdmin() || $target?->role === 'admin') {
            $roles[] = 'admin';
        }

        if ($this->isSuperAdmin() && $target?->role === 'super_admin') {
            $roles[] = 'super_admin';
        }

        return $roles;
    }

    /**
     * Return the URL for the profile photo, or null if not set.
     */
    public function profilPhotoUrl(): ?string
    {
        return $this->foto_profil ? asset('uploads/' . $this->foto_profil) : null;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_user', 'id_user');
    }
}
