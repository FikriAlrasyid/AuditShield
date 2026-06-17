<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@auditshield.test'
            ],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('Password123!')
            ]
        );

        User::updateOrCreate(
            [
                'email' => 'auditor@auditshield.test'
            ],
            [
                'name' => 'Internal Auditor',
                'password' => Hash::make('Password123!')
            ]
        );

        User::updateOrCreate(
            [
                'email' => 'compliance@auditshield.test'
            ],
            [
                'name' => 'Compliance Officer',
                'password' => Hash::make('Password123!')
            ]
        );
    }
}