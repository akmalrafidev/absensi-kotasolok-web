<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveHistory extends Model
{
    use HasFactory;

    protected $table = 'leave_histories';


    protected $primaryKey = 'leave_history_id';

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, "user_id", "user_id");
    }

    // Relationship to get the approver's data
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'leave_history_approved_by', 'user_id');
    }

    public function getTranslatedLeaveTypeAttribute()
    {
        $translations = [
            'Sick' => 'Sakit',
            'Maternity' => 'Melahirkan',
            'Yearly' => 'Tahunan',
            'Important Reasons' => 'Kepentingan',
            'Major' => 'Besar',
            'Other' => 'Lainnya',
        ];

        return $translations[$this->leave_history_type] ?? $this->leave_history_type;
    }

    public function getTranslatedLeaveStatusAttribute()
    {
        $translations = [
            'In Review' => 'Sedang Diproses', //
            'Approved' => 'Diterima',
            'Rejected' => 'Ditolak'
        ];

        return $translations[$this->leave_history_status] ?? $this->leave_history_status;
    }

    public function getTranslatedLeaveHeadOfDepartmentStatusAttribute()
    {
        $translations = [
            'In Review' => 'Sedang Diproses', //
            'Approved' => 'Diterima',
            'Rejected' => 'Ditolak'
        ];

        return $translations[$this->leave_history_head_of_department_approval] ?? $this->leave_history_head_of_department_approval;
    }
}
