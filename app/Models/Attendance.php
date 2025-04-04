<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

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

    // Format attendance_exit_time for JSON serialization
    protected function attendanceExitTime(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value ? \Carbon\Carbon::parse($value)->format('Y-m-d H:i:s') : null
        );
    }

    public static function statusOptions()
    {
        return [
            'On Time' => 'Tepat Waktu',
            'Late' => 'Terlambat',
            'On Hold' => 'Ditahan',
            'Invalid' => 'Tidak Sah',
            'Leave' => 'Cuti'
        ];
    }

    // Static method for translating attendance status
    public static function translateStatus(string $status): string
    {
        $translations = [
            'On Time' => 'Tepat Waktu',
            'Late' => 'Terlambat',
            'On Hold' => 'Ditahan',
            'Leave' => 'Cuti',
            'Invalid' => 'Tidak Valid',
        ];

        return $translations[$status] ?? $status; // Default to original if not found
    }

    // Accessor to get the translated status
    public function getTranslatedStatusAttribute()
    {
        return self::translateStatus($this->attendance_entry_status);
    }

    // Static method for translating attendance status
    public static function translateExitStatus(?string $status): string
    {
        if (empty($status)) {
            return 'Belum ada data'; // Default fallback for null or empty values
        }

        $translations = [
            'On Time' => 'Tepat Waktu',
            'Early Exit' => 'Pulang Lebih Awal',
            'Leave' => 'Cuti',
            'Invalid' => 'Tidak Valid',
        ];

        return $translations[$status] ?? $status; // Return translated status or original if not found
    }


    // Accessor to get the translated status
    public function getTranslatedExitStatusAttribute()
    {
        return self::translateExitStatus($this->attendance_exit_status);
    }

    public function getFormattedDateAttendance($column)
    {
        if (!$this->$column) {
            return null;
        }

        return Carbon::parse($this->$column)
            ->locale('id') // Set locale to Indonesian
            ->translatedFormat('j F Y H:i');
    }
}
