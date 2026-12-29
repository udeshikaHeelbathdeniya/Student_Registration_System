<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@institute.edu.lk'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Admin@2026'),
                'is_admin' => true,
            ]
        );
    }
}