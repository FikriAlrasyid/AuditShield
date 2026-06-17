<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CorrectiveAction;

class CorrectiveActionSeeder extends Seeder
{
    public function run(): void
    {
        $actions = [

            [
                'audit_finding_id'=>1,
                'action'=>'Implement Password Complexity Policy',
                'assigned_to'=>'IT Security Team',
                'target_date'=>'2026-03-31',
                'status'=>'In Progress'
            ],

            [
                'audit_finding_id'=>2,
                'action'=>'Disable Inactive Accounts',
                'assigned_to'=>'Identity Management Team',
                'target_date'=>'2026-03-15',
                'status'=>'Open'
            ],

            [
                'audit_finding_id'=>3,
                'action'=>'Perform Firewall Rule Review',
                'assigned_to'=>'Network Team',
                'target_date'=>'2026-04-01',
                'status'=>'Open'
            ],

            [
                'audit_finding_id'=>4,
                'action'=>'Conduct Backup Restore Testing',
                'assigned_to'=>'Infrastructure Team',
                'target_date'=>'2026-04-15',
                'status'=>'In Progress'
            ],

            [
                'audit_finding_id'=>5,
                'action'=>'Enforce USB Restriction',
                'assigned_to'=>'Endpoint Security Team',
                'target_date'=>'2026-02-28',
                'status'=>'Completed'
            ],

        ];

        foreach($actions as $action){
            CorrectiveAction::create($action);
        }
    }
}