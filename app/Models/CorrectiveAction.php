<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorrectiveAction extends Model
{
    protected $fillable = [
        'audit_finding_id',
        'action',
        'assigned_to',
        'target_date',
        'status',
    ];

    protected $casts = [
        'target_date' => 'date',
    ];

    public function auditFinding()
    {
        return $this->belongsTo(AuditFinding::class);
    }
}