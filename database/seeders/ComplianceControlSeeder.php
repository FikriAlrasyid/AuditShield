<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ComplianceControl;

class ComplianceControlSeeder extends Seeder
{
    public function run(): void
    {
        $controls = [

            [
                'control_code'=>'A.5.1',
                'control_name'=>'Information Security Policies',
                'owner'=>'Information Security',
                'status'=>'Compliant',
                'review_date'=>'2026-12-31'
            ],

            [
                'control_code'=>'A.5.2',
                'control_name'=>'Information Security Roles',
                'owner'=>'HR Department',
                'status'=>'Compliant',
                'review_date'=>'2026-12-31'
            ],

            [
                'control_code'=>'A.6.1',
                'control_name'=>'Screening',
                'owner'=>'Human Resource',
                'status'=>'Partial',
                'review_date'=>'2026-12-31'
            ],

            [
                'control_code'=>'A.8.1',
                'control_name'=>'Asset Inventory',
                'owner'=>'IT Operations',
                'status'=>'Compliant',
                'review_date'=>'2026-12-31'
            ],

            [
                'control_code'=>'A.9.4',
                'control_name'=>'Access Control',
                'owner'=>'IT Infrastructure',
                'status'=>'Non-Compliant',
                'review_date'=>'2026-12-31'
            ],

            [
                'control_code'=>'A.12.4',
                'control_name'=>'Logging and Monitoring',
                'owner'=>'SOC Team',
                'status'=>'Partial',
                'review_date'=>'2026-12-31'
            ],

            [
                'control_code'=>'A.17.1',
                'control_name'=>'Business Continuity',
                'owner'=>'IT Management',
                'status'=>'Compliant',
                'review_date'=>'2026-12-31'
            ],

        ];

        foreach($controls as $control){
            ComplianceControl::create($control);
        }
    }
}