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
        $days = $startDate->diffInDays($now) % 30; // Approximate remaining days

        // Format the result dynamically
        $result = [];
        if ($years > 0) {
            $result[] = "$years Tahun";
        }
        if ($months > 0) {
            $result[] = "$months Bulan";
        }
        if ($days > 0) {
            $result[] = "$days Hari";
        }

        return !empty($result) ? implode(' ', $result) : '0 Hari';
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
