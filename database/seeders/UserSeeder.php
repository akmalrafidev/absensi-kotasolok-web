<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        // Disable foreign key checks and truncate tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('user_org_unit_assignments')->truncate();
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $predefined = [
            ['Admin', 'Diskominfo', 'admin@kominfo.go.id', 'admin123', '10001', 1],
            ['Heppy', 'Dharmawan', 'kadin@kominfo.go.id', 'kadin123', '10002', 2],
            ['Feri', 'Agriadi', 'sekretaris@kominfo.go.id', 'sekre123', '10003', 5],
            ['Adel', 'Wiratama', 'kb-tatakelola@kominfo.go.id', 'kabid123', '10004', 7],
            ['Dedy', 'Masry', 'kb-informatika@kominfo.go.id', 'kabid123', '10005', 10],
            ['Alwa', 'Dudi', 'kb-ikp@kominfo.go.id', 'kabid123', '10006', 14],
        ];

        foreach ($predefined as [$first, $last, $email, $pass, $nip, $orgUnitId]) {
            $userId = DB::table('users')->insertGetId([
                'office_id' => 1,
                'org_unit_id' => $orgUnitId,
                'user_nip' => $nip,
                'user_password' => Hash::make($pass),
                'user_first_name' => $first,
                'user_last_name' => $last,
                'email' => $email,
                'user_phone_number' => $faker->phoneNumber,
                'user_work_period' => '11/01/2016',
                'user_n2_leave_quota' => 12,
                'user_n1_leave_quota' => 12,
                'user_n0_leave_quota' => 12,
                'user_photo_url' => null,
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('user_org_unit_assignments')->insert([
                'user_id' => $userId,
                'org_unit_id' => $orgUnitId,
                'assigned_at' => now()->subYears(2),
                'unassigned_at' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $subUnits = [10, 11, 12];
        $index = 201000;

        foreach ($subUnits as $unitId) {
            for ($i = 0; $i < 5; $i++) {
                $first = $faker->firstName;
                $last = $faker->lastName;
                $start = $faker->dateTimeBetween('-5 years', '-1 year');
                $nip = $index++;

                $workStartDate = Carbon::createFromFormat('Y-m-d', $start->format('Y-m-d'));
                $yearsWorked = now()->year - $workStartDate->year;
                $n2 = $yearsWorked >= 3 ? 12 : 0;
                $n1 = $yearsWorked >= 2 ? 12 : 0;
                $n0 = 12;
                if (($n2 + $n1 + $n0) > 24) {
                    $n2 = 0;
                    $n1 = max(0, 24 - $n0);
                }

                $userId = DB::table('users')->insertGetId([
                    'office_id' => 1,
                    'org_unit_id' => $unitId,
                    'user_nip' => $nip,
                    'user_password' => Hash::make('password123'),
                    'user_first_name' => $first,
                    'user_last_name' => $last,
                    'email' => strtolower($first . '.' . $last . '@example.com'),
                    'user_phone_number' => $faker->phoneNumber,
                    'user_work_period' => $workStartDate->format('d/m/Y'),
                    'user_n2_leave_quota' => $n2,
                    'user_n1_leave_quota' => $n1,
                    'user_n0_leave_quota' => $n0,
                    'user_photo_url' => null,
                    'remember_token' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('user_org_unit_assignments')->insert([
                    'user_id' => $userId,
                    'org_unit_id' => $unitId,
                    'assigned_at' => now()->subYears(1),
                    'unassigned_at' => null,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
