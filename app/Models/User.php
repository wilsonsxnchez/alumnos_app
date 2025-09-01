<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable; // Eliminamos HasApiTokens

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'profile_url',
        'profile_photo',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin' => 'boolean',
    ];

    /**
     * URL pública de la foto de perfil
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->profile_photo) {
            return asset("storage/{$this->profile_photo}");
        }
        return asset('images/default-profile.png'); // opcional imagen por defecto
    }
}