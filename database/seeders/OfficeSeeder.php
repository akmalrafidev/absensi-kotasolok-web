<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OfficeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table("offices")->insert([
            "office_id" => 1,
            "office_manager" => 2, // Arah ke kadin di userseeder
            "office_name" => "Dinas Komunikasi dan Informatika Kota Solok",
            "office_address" => "Jl. Lubuk Sikarah No.89, Ix Korong, Kec. Lubuk Sikarah, Kota Solok, Sumatera Barat 27317",
            "office_lat" => "−0.7986536209810815",
            "office_long" => "100.65299127698545",
            "office_geofence_radius" => "10"
        ]);
    }
}
