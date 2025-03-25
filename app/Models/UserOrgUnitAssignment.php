<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserOrgUnitAssignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'org_unit_id',
        'assigned_at',
        'unassigned_at',
        'is_active',
        'assignment_notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function orgUnit()
    {
        return $this->belongsTo(OrgUnit::class, 'org_unit_id', 'org_unit_id');
    }
}
