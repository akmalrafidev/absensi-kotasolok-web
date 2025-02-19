<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = [
            // Admin
            [
                "office_id" => 1,
                "user_nip" => 12345,
                "user_password" => Hash::make("adminkominfo123"),
                "user_first_name" => "Admin",
                "user_last_name" => "Pertama Diskominfo",
                "email" => "akmalrafi.yourdev@gmail.com",
                "user_phone_number" => "081219401290",
                "user_work_unit" => 4,
                "user_job_title" => 1,
                "user_work_period" => "27/01/2022",
            ],
            // Kadin
            [
                "office_id" => 1,
                "user_nip" => 141101,
                "user_password" => Hash::make("kadin123"),
                "user_first_name" => "Heppy",
                "user_last_name" => "Dharmawan",
                "email" => "heppydharmawan@gmail.com",
                "user_phone_number" => "08495101290",
                "user_work_unit" => 4,
                "user_job_title" => 2,
                "user_work_period" => "11/01/2016",
            ],
            // Sekretaris
            [
                "office_id" => 1,
                "user_nip" => 123456789,
                "user_password" => Hash::make("sekre123"),
                "user_first_name" => "Andre",
                "user_last_name" => "Reshiop",
                "email" => "andre@gmail.com",
                "user_phone_number" => "0898121389",
                "user_work_unit" => 4,
                "user_job_title" => 9,
                "user_work_period" => "11/01/2016",
            ],
            // Kabid Bidang Tata Kelola, E-government, dan Statistika
            [
                "office_id" => 1,
                "user_nip" => 2011521025,
                "user_password" => Hash::make("kabid123"),
                "user_first_name" => "Hanifah",
                "user_last_name" => "Aniasta",
                "email" => "hanifahanista@gmail.com",
                "user_phone_number" => "0897485478133",
                "user_work_unit" => 1,
                "user_job_title" => 3,
                "user_work_period" => "18/05/2021",
            ],
            // Kabid Bidang Informatika dan Persandian
            [
                "office_id" => 1,
                "user_nip" => 2011521026,
                "user_password" => Hash::make("kabid123"),
                "user_first_name" => "Akmal",
                "user_last_name" => "Rafi Nursya'bani",
                "email" => "akmalrafi81@gmail.com",
                "user_phone_number" => "089635478133",
                "user_work_unit" => 2,
                "user_job_title" => 4,
                "user_work_period" => "18/05/2023",
            ],
            // Kabid Bidang Informasi dan Komunikasi Publik
            [
                "office_id" => 1,
                "user_nip" => 2011521024,
                "user_password" => Hash::make("kabid123"),
                "user_first_name" => "Tiara",
                "user_last_name" => "Andini",
                "email" => "tiaraandini@gmail.com",
                "user_phone_number" => "08128578433",
                "user_work_unit" => 3,
                "user_job_title" => 5,
                "user_work_period" => "29/09/2020",
            ],
        ];

        foreach ($users as $userData) {
            $workStartDate = Carbon::createFromFormat('d/m/Y', $userData['user_work_period']);
            $currentYear = now()->year;
            $yearsWorked = $currentYear - $workStartDate->year;

            // Default quota per year
            $yearlyQuota = 12;
            $maxQuota = 24;

            // New employees: No quota if they haven't worked for at least 1 year
            if ($yearsWorked < 1) {
                $userData['user_n2_leave_quota'] = 0;
                $userData['user_n1_leave_quota'] = 0;
                $userData['user_n0_leave_quota'] = 0;
            } else {
                // Determine leave quota based on years worked
                $n2Quota = $yearsWorked >= 3 ? $yearlyQuota : 0;
                $n1Quota = $yearsWorked >= 2 ? $yearlyQuota : 0;
                $n0Quota = $yearlyQuota; // Current year always gets quota

                // Adjust if total exceeds 24 days
                $totalQuota = $n2Quota + $n1Quota + $n0Quota;
                if ($totalQuota > $maxQuota) {
                    $n2Quota = 0; // Invalidate N-2 first
                    if (($n1Quota + $n0Quota) > $maxQuota) {
                        $n1Quota = $maxQuota - $n0Quota;
                    }
                }

                $userData['user_n2_leave_quota'] = $n2Quota;
                $userData['user_n1_leave_quota'] = $n1Quota;
                $userData['user_n0_leave_quota'] = $n0Quota;
            }

            // Insert user with calculated leave quotas
            DB::table('users')->insert($userData);
        }
    }
}
