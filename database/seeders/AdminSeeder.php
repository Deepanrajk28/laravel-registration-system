<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');


        // Avoid duplicate admin
        if (!User::where('email', $adminEmail)->exists()) {
            User::create([
                'name' => 'System Admin',
                'email' => $adminEmail,
                'password' =>$adminPassword, // hashed automatically via cast
                'role' => 'admin',
            ]);
        }
    }
}
