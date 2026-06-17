<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evidence extends Model
{
    protected $table = 'evidences';

    protected $fillable = [
        'audit_finding_id',
        'evidence_name',
        'file_path',
    ];

    public function auditFinding()
    {
        return $this->belongsTo(AuditFinding::class);
    }
}