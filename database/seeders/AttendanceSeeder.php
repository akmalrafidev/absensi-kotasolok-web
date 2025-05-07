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
        $statuses = ['On Time', 'Late', 'On Hold', 'Invalid', 'Leave'];
        $exitStatuses = ['On Time', 'Early Exit', 'Invalid', 'Leave'];
        $ratingOptions = [1, 2, 3, 4, 5];

        $users = DB::table('users')->pluck('user_id')->toArray();

        foreach ($users as $userId) {
            $entryTime = Carbon::now()->subDays(rand(0, 7))->setTime(rand(7, 9), rand(0, 59));
            $exitTime = (clone $entryTime)->addHours(rand(7, 9));

            DB::table('attendances')->insert([
                'user_id' => $userId,
                'qr_code_id' => null,
                'leave_history_id' => null,
                'attendance_entry_status' => $statuses[array_rand($statuses)],
                'attendance_exit_status' => $exitStatuses[array_rand($exitStatuses)],
                'attendance_entry_description' => 'Masuk kerja',
                'attendance_exit_description' => 'Pulang kerja',
                'attendance_is_work_outside' => rand(0, 1),
                'attendance_entry_time' => $entryTime,
                'attendance_exit_time' => $exitTime,
                'attendance_entry_lat_record' => '-6.2' . rand(1000, 9999),
                'attendance_exit_lat_record' => '-6.2' . rand(1000, 9999),
                'attendance_entry_long_record' => '106.8' . rand(1000, 9999),
                'attendance_exit_long_record' => '106.8' . rand(1000, 9999),
                'attendance_file_evidence' => null,
                'attendance_approved_by' => null,
                'attendance_logbook_rating' => $ratingOptions[array_rand($ratingOptions)],
                'attendance_logbook_description' => fake()->sentence(),
                'attendance_encrypted_device_id' => Str::random(16),
                'created_at' => $entryTime,
                'updated_at' => $exitTime,
            ]);
        }
    }
}
