<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Pastikan kolom role bisa diisi
    ];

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

    // LOGIKA HAK AKSES PANEL
    public function canAccessPanel(Panel $panel): bool
    {
        // Jika mau masuk panel ADMIN, role harus 'admin'
        if ($panel->getId() === 'admin') {
            return $this->role === 'admin';
        }

        // Jika mau masuk panel PORTAL, role harus 'tenant'
        if ($panel->getId() === 'portal') {
            return $this->role === 'tenant';
        }

        // Default: tolak akses
        return false;
    }
}