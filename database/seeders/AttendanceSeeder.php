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
    public function run(): void
    {
        // Define possible statuses for regular attendance
        $entryStatuses = ['On Time', 'On Hold', 'Invalid']; // Exclude 'Late' from random pool for better control
        $exitStatuses = ['On Time', 'Early Exit', 'Invalid'];
        $ratingOptions = [1, 2, 3, 4, 5];

        // --- CHANGE 1: Exclude Admin (user_id 1) from seeding attendance ---
        // Fetch all user IDs EXCLUDING the user with user_id = 1 (Admin)
        $userIds = DB::table('users')->where('user_id', '!=', 1)->pluck('user_id')->toArray();

        // --- CHANGE 3: Define the date range for seeding up to D-2 of today ---
        $currentYear = Carbon::now()->year;
        $startDate = Carbon::create($currentYear, 1, 1); // Start from January 1st of current year
        $endDate = Carbon::now()->subDays(2)->endOfDay(); // Set end date to D-2 of today, end of the day

        // --- CHANGE 2: Control 'Late' attendance count ---
        $maxLateAttendances = 75; // Target around 75 'Late' records
        $lateCount = 0; // Initialize counter for 'Late' attendances
        $lateChancePercentage = 10; // % chance for an attendance to be 'Late' if max not reached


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

                $entryTime = $currentDate->copy()->setTime(rand(7, 9), rand(0, 59)); // Random entry time between 7-9 AM
                $exitTime = $currentDate->copy()->setTime(rand(16, 18), rand(0, 59)); // Random exit time between 4-6 PM

                // Determine entry status
                $attendanceEntryStatus = $entryStatuses[array_rand($entryStatuses)]; // Default to non-late status

                // --- Logic to assign 'Late' status conditionally ---
                // Assign 'Late' if random chance hits AND we haven't exceeded the max count
                if ($lateCount < $maxLateAttendances && rand(1, 100) <= $lateChancePercentage) {
                    $attendanceEntryStatus = 'Late';
                    $lateCount++; // Increment late count
                }

                $attendanceData = [
                    'user_id' => $userId,
                    'qr_code_id' => null, // Assuming no QR code linkage in seed data
                    'leave_history_id' => null, // No direct link to leave_histories as leave data is removed
                    'attendance_entry_status' => $attendanceEntryStatus, // Use determined status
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

        // Optional: Log the final count of late attendances
        $finalLateCount = DB::table('attendances')->where('attendance_entry_status', 'Late')->count();
        $this->command->info("Seeding complete. Total 'Late' attendances seeded: $finalLateCount");
    }
}
