<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['petani', 'pembeli', 'distributor', 'pendamping', 'admin'];

        foreach ($roles as $role) {
            User::updateOrCreate(
                ['email' => $role . '@gmail.com'],
                [
                    'name'     => 'Akun ' . ucfirst($role),
                    'password' => Hash::make('123'),
                    'role'     => $role,
                ]
            );
        }
    }
}