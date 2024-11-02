<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorkUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table("work_units")->insert([
            "work_unit_id" => 1,
            "office_id" => 1,
            "work_unit_name" => "Bidang Tata Kelola, E-government, dan Statistika"
        ]);

        DB::table("work_units")->insert([
            "work_unit_id" => 2,
            "office_id" => 1,
            "work_unit_name" => "Bidang Informatika dan Persandian"
        ]);

        DB::table("work_units")->insert([
            "work_unit_id" => 3,
            "office_id" => 1,
            "work_unit_name" => "Bidang Informasi dan Komunikasi Publik"
        ]);


        DB::table("work_units")->insert([
            "work_unit_id" => 4,
            "office_id" => 1,
            "work_unit_name" => "Intix"
        ]);
    }
}
