<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */


    protected $primaryKey = 'user_id';

    protected $fillable = [
        'user_nip',
        'office_id',
        'user_password',
        'user_first_name',
        'user_last_name',
        'email',
        'user_phone_number',
        'user_job_title',
        'user_work_unit',
        'user_work_period',
        'user_photo_url',
        'user_is_on_leave',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'user_password',
        'remember_token',
    ];

    // Customize the password field to match your table’s column name
    public function getAuthPassword()
    {
        return $this->user_password;
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function username()
    {
        return 'user_nip';
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'user_id', 'user_id');
    }

    public function leaves()
    {
        return $this->hasMany(LeaveHistory::class, 'user_id', 'user_id');
    }

    public function jobTitle()
    {
        return $this->belongsTo(JobTitle::class, 'user_job_title', 'job_title_id');
    }

    public function workUnits()
    {
        return $this->belongsTo(WorkUnit::class, 'user_work_unit', 'work_unit_id');
    }

    public function workPeriod()
    {
        if (!$this->user_work_period) {
            return 'N/A'; // Handle cases where the start date is not set
        }

        try {
            // Parse the date using the specified format
            $startDate = Carbon::createFromFormat('d/m/Y', $this->user_work_period);
        } catch (\Exception $e) {
            return 'Invalid Date Format'; // Handle parsing errors
        }

        $now = Carbon::now();

        // Calculate the difference
        $years = $startDate->diffInYears($now);
        $months = $startDate->diffInMonths($now) % 12;

        // Format the result
        if ($years > 0) {
            return $years . ' Tahun ' . ($months > 0 ? $months . ' Bulan' : '');
        }

        return $months . ' Bulan';
    }

    public function getAuthIdentifierName()
    {
        return 'email'; // Tell Laravel to use `user_email` for authentication
    }

    public function getLeaveQuota()
    {
        $currentYear = now()->year;
        $years = [$currentYear - 2, $currentYear - 1, $currentYear];

        // Leave quota settings
        $yearlyQuota = 12;
        $maxQuota = 24; // Max accumulated leave

        // Fetch leave history for the last 3 years
        $leaveQuery = $this->leaves()
            ->whereIn(DB::raw('YEAR(leave_history_from)'), $years)
            ->whereIn('leave_history_status', ['Approved', 'In Review']) // Only count approved or pending leave
            ->selectRaw('YEAR(leave_history_from) as leave_year, SUM(DATEDIFF(leave_history_to, leave_history_from) + 1) as used_leave')
            ->groupBy('leave_year')
            ->get();

        // Organize leave usage by year
        $leaveUsage = $leaveQuery->pluck('used_leave', 'leave_year')->toArray();

        // Initialize quota calculations
        $remainingQuota = [];
        $totalRemaining = $maxQuota;

        foreach ($years as $year) {
            $used = $leaveUsage[$year] ?? 0;
            $yearlyRemaining = max(0, min($yearlyQuota, $totalRemaining) - $used);
            $remainingQuota[$year] = $yearlyRemaining;
            $totalRemaining -= ($yearlyQuota - $yearlyRemaining);
        }

        return $remainingQuota;
    }
}
