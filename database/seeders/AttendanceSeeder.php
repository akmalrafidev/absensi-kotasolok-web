<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define possible statuses for regular attendance
        $entryStatuses = ['On Time', 'Late', 'On Hold', 'Invalid'];
        $exitStatuses = ['On Time', 'Early Exit', 'Invalid'];
        $ratingOptions = [1, 2, 3, 4, 5];

        // Fetch all user IDs from the 'users' table to ensure valid user_id foreign keys
        $userIds = DB::table('users')->pluck('user_id')->toArray();

        // Define the date range for seeding (January 1st to June 30th of the current year)
        $currentYear = Carbon::now()->year;
        $startDate = Carbon::create($currentYear, 1, 1);
        $endDate = Carbon::create($currentYear, 6, 30);

        // Loop through each user
        foreach ($userIds as $userId) {
            // Create a copy of the start date to iterate for each user
            $currentDate = $startDate->copy();

            // Iterate through each day within the defined range
            while ($currentDate->lte($endDate)) {
                // Skip weekends (Saturday and Sunday) for attendance records
                if ($currentDate->isWeekend()) {
                    $currentDate->addDay();
                    continue; // Move to the next day
                }

                // Generate attendance data for a regular work day (no more leave days)
                $entryTime = $currentDate->copy()->setTime(rand(7, 9), rand(0, 59)); // Random entry time between 7-9 AM
                $exitTime = $currentDate->copy()->setTime(rand(16, 18), rand(0, 59)); // Random exit time between 4-6 PM

                $attendanceData = [
                    'user_id' => $userId,
                    'qr_code_id' => null, // Assuming no QR code linkage in seed data
                    'leave_history_id' => null, // No direct link to leave_histories as leave data is removed
                    'attendance_entry_status' => $entryStatuses[array_rand($entryStatuses)],
                    'attendance_exit_status' => $exitStatuses[array_rand($exitStatuses)],
                    'attendance_entry_description' => 'Masuk kerja', // Default description for entry
                    'attendance_exit_description' => 'Pulang kerja', // Default description for exit
                    'attendance_is_work_outside' => rand(0, 1),
                    'attendance_entry_time' => $entryTime->toDateTimeString(),
                    'attendance_exit_time' => $exitTime->toDateTimeString(),
                    'attendance_entry_lat_record' => '-6.2' . rand(1000, 9999),
                    'attendance_exit_lat_record' => '-6.2' . rand(1000, 9999),
                    'attendance_entry_long_record' => '106.8' . rand(1000, 9999),
                    'attendance_exit_long_record' => '106.8' . rand(1000, 9999),
                    'attendance_file_evidence' => null,
                    'attendance_approved_by' => null, // Assuming no approval in seed data
                    'attendance_logbook_rating' => $ratingOptions[array_rand($ratingOptions)],
                    'attendance_logbook_description' => fake()->sentence(), // Use fake data for description
                    'attendance_encrypted_device_id' => Str::random(16),
                    'created_at' => $currentDate->toDateTimeString(),
                    'updated_at' => $currentDate->toDateTimeString(),
                ];

                // Insert the generated attendance record into the 'attendances' table
                DB::table('attendances')->insert($attendanceData);

                // Move to the next day
                $currentDate->addDay();
            }
        }
    }
}
