<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $primaryKey = "attendance_id";

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    // Relationship with User who approved the attendance
    public function approver()
    {
        return $this->belongsTo(User::class, 'attendance_approved_by', 'user_id');
    }


    public function formatToHour($datetime): string
    {
        if ($datetime === null) {
            return 'N/A';
        }

        return Carbon::parse($datetime)->format('H:i'); // Format as hour:minute (24-hour format)
    }
}
