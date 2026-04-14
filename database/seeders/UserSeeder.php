<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@inventaris.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin'],
        );

        User::updateOrCreate(
            ['email' => 'staff@inventaris.com'],
            [
                'name' => 'Staff',
                'password' => Hash::make('staff123'),
                'role' => 'staff'],
        );
    }
}
