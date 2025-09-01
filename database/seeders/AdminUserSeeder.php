<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear carpeta de perfiles si no existe
        if (!Storage::disk('public')->exists('profiles')) {
            Storage::disk('public')->makeDirectory('profiles');
        }

        // Crear usuario administrador
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('12345'), // ¡cambiar luego si se desea!
                'is_admin' => true,
                'profile_photo' => 'profiles/admin-default.png', // opcional imagen por defecto
                'phone' => null,
                'profile_url' => null,
            ]
        );
    }
}