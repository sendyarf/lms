<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@lms.id',
            'password' => Hash::make('password'), // Password default
            'role' => 'admin', // Role admin
        ]);

        $this->command->info('Admin user created successfully!');
    }
}