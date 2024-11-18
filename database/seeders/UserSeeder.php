<?php

namespace Database\Seeders;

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
        // Admin
        DB::table('users')->insert([
            "office_id" => 1,
            // "user_nip" => rand(10000000, 999999999),
            "user_nip" => 12345,
            "user_password" => Hash::make("adminkominfo123"),
            "user_first_name" => "Admin",
            "user_last_name" => "Pertama Diskominfo",
            "user_email" => "akmalrafi.yourdev@gmail.com",
            "user_phone_number" => "081219401290",
            "user_work_unit" => 4,
            "user_job_title" => 1,
            "user_work_period" => "27/01/2022",
            "user_photo_url" => "https://picsum.photos/200/300",
            "user_is_on_leave" => false
        ]);

        // Kadin
        DB::table('users')->insert([
            "office_id" => 1,
            "user_nip" => rand(10000000, 999999999),
            "user_password" => Hash::make("kadin123"),
            "user_first_name" => "Heppy",
            "user_last_name" => "Dharmawan",
            "user_email" => "heppydharmawan@gmail.com",
            "user_phone_number" => "08495101290",
            "user_work_unit" => 4,
            "user_job_title" => 2,
            "user_work_period" => "11/01/2016",
            "user_photo_url" => "https://picsum.photos/200/300",
            "user_is_on_leave" => false
        ]);

        // Sekretaris
        DB::table('users')->insert([
            "office_id" => 1,
            "user_nip" => rand(10000000, 999999999),
            "user_password" => Hash::make("sekreataris123"),
            "user_first_name" => "Andre",
            "user_last_name" => "Reshiop",
            "user_email" => "andre@gmail.com",
            "user_phone_number" => "0898121389",
            "user_work_unit" => 4,
            "user_job_title" => 9,
            "user_work_period" => "11/01/2016",
            "user_photo_url" => "https://picsum.photos/200/300",
            "user_is_on_leave" => false
        ]);

        // Kabid 1
        DB::table('users')->insert([
            "office_id" => 1,
            "user_nip" => rand(10000000, 999999999),
            "user_password" => Hash::make("hanifah123"),
            "user_first_name" => "Hanifah",
            "user_last_name" => "Aniasta",
            "user_email" => "hanifahanista@gmail.com",
            "user_phone_number" => "0897485478133",
            "user_work_unit" => 1,
            "user_job_title" => 3,
            "user_work_period" => "18/05/2021",
            "user_photo_url" => "https://picsum.photos/200/300",
            "user_is_on_leave" => false
        ]);

        // Kabid 2
        DB::table('users')->insert([
            "office_id" => 1,
            "user_nip" => 2011521026,
            "user_password" => Hash::make("kabid123"),
            "user_first_name" => "Akmal",
            "user_last_name" => "Rafi Nursya'bani",
            "user_email" => "akmalrafi81@gmail.com",
            "user_phone_number" => "089635478133",
            "user_work_unit" => 2,
            "user_job_title" => 3,
            "user_work_period" => "18/05/2023",
            "user_photo_url" => "https://picsum.photos/200/300",
            "user_is_on_leave" => false
        ]);

        // Kabid 3
        DB::table('users')->insert([
            "office_id" => 1,
            "user_nip" => rand(10000000, 999999999),
            "user_password" => Hash::make("kabid123"),
            "user_first_name" => "Tiara",
            "user_last_name" => "Andini",
            "user_email" => "tiaraandini@gmail.com",
            "user_phone_number" => "08128578433",
            "user_work_unit" => 3,
            "user_job_title" => 3,
            "user_work_period" => "29/09/2020",
            "user_photo_url" => "https://picsum.photos/200/300",
            "user_is_on_leave" => false
        ]);
    }
}
