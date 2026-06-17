<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditFinding extends Model
{
    protected $fillable = [
        'finding_code',
        'title',
        'description',
        'severity',
        'status',
        'auditor',
        'audit_date',
    ];

    protected $casts = [
        'audit_date' => 'date',
    ];
}