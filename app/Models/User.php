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
        'org_unit_id',
        'user_work_period',
        'user_photo_url',
        'user_is_on_leave',
        'user_n2_leave_quota',
        'user_n1_leave_quota',
        'user_n0_leave_quota'
    ];

    protected $dates = ['deleted_at'];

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
        'user_work_period' => 'datetime'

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

    public function orgUnit()
    {
        return $this->belongsTo(OrgUnit::class, 'org_unit_id', 'org_unit_id');
    }

    // In model User.php
    public function workPeriod()
    {
        // If user_work_period is nullable in DB and null in model, return N/A
        if (!$this->user_work_period instanceof Carbon) { // Check if it's a Carbon instance
            return 'N/A';
        }

        $startDate = $this->user_work_period; // <<-- DIRECTLY USE IT, IT'S ALREADY CARBON

        $now = Carbon::now();

        // Calculate the difference
        $years = $startDate->diffInYears($now);
        $months = $startDate->diffInMonths($now); // Total months difference
        $remainingMonths = $months % 12; // Months within the last year
        $days = $startDate->diffInDays($now); // Total days difference
        $remainingDays = $days % 30; // Approximate remaining days after full months

        // Format the result dynamically
        $result = [];
        if ($years > 0) {
            $result[] = "$years Tahun";
        }
        if ($remainingMonths > 0) { // Use remainingMonths for display
            $result[] = "$remainingMonths Bulan";
        }
        // Only show days if there are no years or months, or if you want it always granular
        // For 'X Tahun Y Bulan Z Hari', adjust logic. For 'X Tahun Y Bulan', simplify.
        // I'll stick to closest full units for simplicity, only showing days if no years/months
        if ($years == 0 && $remainingMonths == 0 && $days > 0) {
            $result[] = "$days Hari";
        } elseif ($days > 0 && ($years > 0 || $remainingMonths > 0)) {
            // Optional: if you want to show days even with years/months,
            // calculate days remaining AFTER full years and months
            $tempStartDate = $startDate->copy()->addYears($years)->addMonths($remainingMonths);
            $remainingDaysExact = $tempStartDate->diffInDays($now);
            if ($remainingDaysExact > 0) {
                $result[] = "$remainingDaysExact Hari";
            }
        }


        // Let's refine the days calculation for better precision for the remaining part
        // Example: 1 year, 3 months, 5 days
        $diff = $startDate->diff($now);
        $years = $diff->y;
        $months = $diff->m;
        $days = $diff->d;

        $readableResult = [];
        if ($years > 0) {
            $readableResult[] = "$years Tahun";
        }
        if ($months > 0) {
            $readableResult[] = "$months Bulan";
        }
        if ($days > 0) {
            $readableResult[] = "$days Hari";
        }


        return !empty($readableResult) ? implode(' ', $readableResult) : '0 Hari';
    }

    public function getAuthIdentifierName()
    {
        return 'email'; // Tell Laravel to use `user_email` for authentication
    }


    public function getHeadofDepartment(): ?User
    {
        return User::whereHas('orgUnitAssignments', function ($query) {
            $query->whereHas('orgUnit', function ($q) {
                $q->where('role_level', 2)
                    ->where('is_head_role', true);
            })->whereNull('unassigned_at');
        })->latest()->first();
    }


    public function initializeLeaveQuota()
    {
        if (!$this->user_work_period) {
            return; // Exit if no work period is set
        }

        try {
            $workStartDate = Carbon::createFromFormat('d/m/Y', $this->user_work_period);
        } catch (\Exception $e) {
            return; // Invalid format, don't set quota
        }

        $currentYear = now()->year;
        $workStartYear = $workStartDate->year;

        // Employee is not eligible if they have worked for <1 year
        if ($workStartYear >= $currentYear) {
            $this->update([
                'user_n2_leave_quota' => 0,
                'user_n1_leave_quota' => 0,
                'user_n0_leave_quota' => 0,
            ]);
            return;
        }

        // **Calculate the available quota for n-2, n-1, current year**
        $quotaN2 = 12;
        $quotaN1 = 12;
        $quotaN0 = 12;

        // If only worked 1 year, they only get current year quota
        if ($workStartYear == $currentYear - 1) {
            $quotaN2 = 0;
            $quotaN1 = 0;
        }

        // If worked 2 years, they get n-1 and current, but not n-2
        if ($workStartYear == $currentYear - 2) {
            $quotaN2 = 0;
        }

        // If leave quota sum exceeds 24 days, make adjustments
        if (($quotaN2 + $quotaN1 + $quotaN0) > 24) {
            $quotaN2 = 0; // Reduce the oldest year first
        }

        // Save updated leave quota
        $this->update([
            'user_n2_leave_quota' => $quotaN2,
            'user_n1_leave_quota' => $quotaN1,
            'user_n0_leave_quota' => $quotaN0,
        ]);
    }


    public function getLeaveQuota()
    {
        return [
            now()->year - 2 => $this->user_n2_leave_quota,
            now()->year - 1 => $this->user_n1_leave_quota,
            now()->year => $this->user_n0_leave_quota,
        ];
    }

    public function orgUnitAssignments()
    {
        return $this->hasMany(UserOrgUnitAssignment::class, 'user_id', 'user_id');
    }

    public function currentOrgUnit()
    {
        return $this->hasOne(UserOrgUnitAssignment::class, 'user_id', 'user_id')
            ->where('is_active', true)
            ->whereNull('unassigned_at')
            ->latestOfMany(); // Use latestOfMany to get the most recent active assignment
    }
}
