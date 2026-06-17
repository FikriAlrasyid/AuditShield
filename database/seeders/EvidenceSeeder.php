<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Evidence;

class EvidenceSeeder extends Seeder
{
    public function run(): void
    {
        $evidences = [

            [
                'audit_finding_id'=>1,
                'evidence_name'=>'Password Policy Document',
                'file_path'=>'evidence/password-policy.pdf'
            ],

            [
                'audit_finding_id'=>1,
                'evidence_name'=>'Password Settings Screenshot',
                'file_path'=>'evidence/password-setting.png'
            ],

            [
                'audit_finding_id'=>2,
                'evidence_name'=>'User Access Review Report',
                'file_path'=>'evidence/access-review.xlsx'
            ],

            [
                'audit_finding_id'=>3,
                'evidence_name'=>'Firewall Configuration',
                'file_path'=>'evidence/firewall-config.pdf'
            ],

            [
                'audit_finding_id'=>4,
                'evidence_name'=>'Backup Procedure',
                'file_path'=>'evidence/backup-procedure.pdf'
            ],

            [
                'audit_finding_id'=>5,
                'evidence_name'=>'USB Restriction Policy',
                'file_path'=>'evidence/usb-policy.pdf'
            ],

        ];

        foreach($evidences as $evidence){
            Evidence::create($evidence);
        }
    }
}