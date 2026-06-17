<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([

            AdminSeeder::class,

            AuditFindingSeeder::class,

            ComplianceControlSeeder::class,

            EvidenceSeeder::class,

            CorrectiveActionSeeder::class,

        ]);
    }
}