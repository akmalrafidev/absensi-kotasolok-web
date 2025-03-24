<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\OrgUnit;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            // JobTitleSeeder::class,
            // WorkUnitSeeder::class,
            OfficeSeeder::class,
            OrgUnitSeeder::class,
            UserSeeder::class,
            QRCodeSeeder::class,
            AttendanceSeeder::class,
        ]);
    }
}
