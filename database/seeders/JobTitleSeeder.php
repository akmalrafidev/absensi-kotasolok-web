<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobTitleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Admin Sistem
        DB::table("job_titles")->insert([
            "job_title_id" => 1,
            "work_unit_id" => 4,
            "job_title_role" => "Admin",
            "job_title_name" => "Admin Kedinasan",
            "job_title_level" => 1
        ]);

        // Kepala Dinas
        DB::table("job_titles")->insert([
            "job_title_id" => 2,
            "work_unit_id" => 4,
            "job_title_role" => "Head of Department",
            "job_title_name" => "Kepala Dinas",
            "job_title_level" => 1
        ]);

        // Kepala Bidang
        DB::table("job_titles")->insert([
            "job_title_id" => 3,
            "work_unit_id" => 1,
            "job_title_role" => "Head of Unit",
            "job_title_name" => "Kepala Bidang",
            "job_title_level" => 4
        ]);

        DB::table("job_titles")->insert([
            "job_title_id" => 4,
            "work_unit_id" => 2,
            "job_title_role" => "Head of Unit",
            "job_title_name" => "Kepala Bidang",
            "job_title_level" => 4
        ]);

        DB::table("job_titles")->insert([
            "job_title_id" => 5,
            "work_unit_id" => 3,
            "job_title_role" => "Head of Unit",
            "job_title_name" => "Kepala Bidang",
            "job_title_level" => 4
        ]);

        // Pegawai

        DB::table("job_titles")->insert([
            "job_title_id" => 6,
            "work_unit_id" => 1,
            "job_title_role" => "Employee",
            "job_title_name" => "Pengelola Statistik",
            "job_title_level" => 5
        ]);

        DB::table("job_titles")->insert([
            "job_title_id" => 7,
            "work_unit_id" => 2,
            "job_title_role" => "Employee",
            "job_title_name" => "Programmer",
            "job_title_level" => 5
        ]);

        DB::table("job_titles")->insert([
            "job_title_id" => 8,
            "work_unit_id" => 3,
            "job_title_role" => "Employee",
            "job_title_name" => "Analisis Pelayanan",
            "job_title_level" => 5
        ]);

        // Sekretaris
        DB::table("job_titles")->insert([
            "job_title_id" => 9,
            "work_unit_id" => 4,
            "job_title_role" => "Secretary",
            "job_title_name" => "Sekretaris Kedinasan",
            "job_title_level" => 2
        ]);

        // Kasubag
        DB::table("job_titles")->insert([
            "job_title_id" => 10,
            "work_unit_id" => 4,
            "job_title_role" => "Head of Sub Unit",
            "job_title_name" => "Kasubag Kedinasan",
            "job_title_level" => 3
        ]);
    }
}
