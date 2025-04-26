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
        DB::table("offices")->insert(
            [
                [
                    "office_name" => "Dinas Komunikasi dan Informatika Kota Solok",
                    "office_address" => "Jl. Lubuk Sikarah No.89, Ix Korong, Kec. Lubuk Sikarah, Kota Solok, Sumatera Barat 27317",
                    "office_lat" => "−0.7986536209810815",
                    "office_long" => "100.65299127698545",
                    "office_geofence_radius" => "25"
                ],
                [

                    "office_name" => "LDKOM DSI Unand",
                    "office_address" => "Universitas Andalas, Padang",
                    "office_lat" => "−0.9154050326617444",
                    "office_long" => "100.4608590957992",
                    "office_geofence_radius" => "15"
                ],
                [

                    "office_name" => "Masjid Nurul Ilmi Universitas Andalas",
                    "office_address" => "Kampus Unand Limau Manis, Padang",
                    "office_lat" => "−0.913934", // Replace with accurate value
                    "office_long" => "100.461138", // Replace with accurate value
                    "office_geofence_radius" => "15"
                ],
                [

                    "office_name" => "Gedung E Perkuliahan Universitas Andalas",
                    "office_address" => "Kampus Unand Limau Manis, Padang",
                    "office_lat" => "−0.9156145315528901", // Replace with accurate value
                    "office_long" => "100.46058996253805", // Replace with accurate value
                    "office_geofence_radius" => "15"
                ]

            ]
        );
    }
}
