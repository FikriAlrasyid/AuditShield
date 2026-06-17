<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AuditFinding;

class AuditFindingSeeder extends Seeder
{
    public function run(): void
    {
        $findings = [

            [
                'finding_code'=>'AF001',
                'title'=>'Weak Password Policy',
                'description'=>'Minimum password complexity not enforced.',
                'severity'=>'High',
                'status'=>'Open',
                'auditor'=>'Internal Auditor',
                'audit_date'=>'2026-01-10'
            ],

            [
                'finding_code'=>'AF002',
                'title'=>'Inactive User Accounts',
                'description'=>'Former employee accounts remain active.',
                'severity'=>'Critical',
                'status'=>'In Progress',
                'auditor'=>'Internal Auditor',
                'audit_date'=>'2026-01-12'
            ],

            [
                'finding_code'=>'AF003',
                'title'=>'Firewall Rule Review Missing',
                'description'=>'Firewall rules not reviewed periodically.',
                'severity'=>'Medium',
                'status'=>'Open',
                'auditor'=>'External Auditor',
                'audit_date'=>'2026-01-15'
            ],

            [
                'finding_code'=>'AF004',
                'title'=>'Missing Backup Verification',
                'description'=>'Backup restore testing not documented.',
                'severity'=>'High',
                'status'=>'Open',
                'auditor'=>'Internal Auditor',
                'audit_date'=>'2026-02-01'
            ],

            [
                'finding_code'=>'AF005',
                'title'=>'USB Usage Not Restricted',
                'description'=>'Removable media control not implemented.',
                'severity'=>'Medium',
                'status'=>'Closed',
                'auditor'=>'Security Team',
                'audit_date'=>'2026-02-05'
            ],

        ];

        foreach($findings as $finding){
            AuditFinding::create($finding);
        }
    }
}