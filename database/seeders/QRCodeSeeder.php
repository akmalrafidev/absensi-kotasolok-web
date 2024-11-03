<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class QRCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define the valid times for tonight
        $validBy = now()->setTime(21, 35); // 9:20 PM
        $validUntil = now()->setTime(21, 45); // 9:25 PM

        // Create valid QR codes
        DB::table('qr_codes')->insert([
            [
                'qr_code_session_unique_code' => $this->generateUniqueCode(),
                'qr_code_valid_by' => $validBy,
                'qr_code_valid_until' => $validUntil,
                'qr_code_valid_check' => true,
            ],
            [
                'qr_code_session_unique_code' => $this->generateUniqueCode(),
                'qr_code_valid_by' => $validBy,
                'qr_code_valid_until' => $validUntil,
                'qr_code_valid_check' => true,
            ],
            // Create an invalid QR code
            [
                'qr_code_session_unique_code' => $this->generateUniqueCode(),
                'qr_code_valid_by' => now()->subMinutes(10), // Invalid time
                'qr_code_valid_until' => now()->subMinutes(5), // Invalid time
                'qr_code_valid_check' => false,
            ]
        ]);
    }

    /**
     * Generate a unique random string for the QR code.
     *
     * @return string
     */
    private function generateUniqueCode()
    {
        do {
            // Generate a random string of length 5 to 8
            $length = rand(5, 8); // Random length between 5 and 8
            $code = Str::random($length); 
        } while (DB::table('qr_codes')->where('qr_code_session_unique_code', $code)->exists());

        return $code;
    }
}
