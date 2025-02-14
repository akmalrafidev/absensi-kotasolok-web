<?php

namespace App\Models;

use Carbon\Carbon;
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

    public function getIndonesianFormattedDate($date)
    {
        $months = [
            'January' => 'Januari',
            'February' => 'Februari',
            'March' => 'Maret',
            'April' => 'April',
            'May' => 'Mei',
            'June' => 'Juni',
            'July' => 'Juli',
            'August' => 'Agustus',
            'September' => 'September',
            'October' => 'Oktober',
            'November' => 'November',
            'December' => 'Desember'
        ];

        $carbonDate = Carbon::parse($date);
        $day = $carbonDate->format('d'); // Extract day
        $month = $months[$carbonDate->format('F')]; // Convert month to Indonesian
        $year = $carbonDate->format('Y'); // Extract year

        return "{$day} {$month} {$year}";
    }

    public function getLeaveDurationType()
    {
        $start = Carbon::parse($this->leave_history_from);
        $end = Carbon::parse($this->leave_history_to);

        $diffDays = $start->diffInDays($end);
        $diffMonths = $start->diffInMonths($end);
        $diffYears = $start->diffInYears($end);

        if ($diffYears >= 1) {
            return 'year'; // If the difference is more than 1 year
        } elseif ($diffMonths >= 1) {
            return 'month'; // If the difference is more than 1 month
        } else {
            return 'day'; // Default to days
        }
    }
}
