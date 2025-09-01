<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llamar al seeder del administrador
        $this->call([
            AdminUserSeeder::class,
        ]);

        // Aquí se pueden agregar más seeders en el futuro, por ejemplo:
        // $this->call(StudentsSeeder::class);
    }
}