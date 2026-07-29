<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta los seeders de la base de datos.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Joaquin Admin',
            'email' => 'joaquin@taller.com',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Mecanico Uno',
            'email' => 'mecanico@taller.com',
            'password' => Hash::make('password123'),
        ]);
    }
}
