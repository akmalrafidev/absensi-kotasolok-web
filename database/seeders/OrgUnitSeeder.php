<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrgUnit;
use App\Models\Office;
use Illuminate\Support\Facades\DB;

class OrgUnitSeeder extends Seeder
{
    public function run()
    {
        DB::table('org_units')->delete();

        $orgUnits = [
            ['org_unit_name' => 'Admin', 'office_id' => 1 ,'parent_id' => null, 'is_head_role' => true, 'role_level' => 1],
            ['org_unit_name' => 'Kepala Dinas', 'office_id' => 1 ,'parent_id' => null, 'is_head_role' => true, 'role_level' => 2],
            ['org_unit_name' => 'Kepala Dinas A', 'office_id' => 1 ,'parent_id' => 2, 'is_head_role' => true, 'role_level' => 3],
            ['org_unit_name' => 'Kepala Dinas B', 'office_id' => 1 ,'parent_id' => 2, 'is_head_role' => true, 'role_level' => 3],
            ['org_unit_name' => 'Sekretaris', 'office_id' => 1 ,'parent_id' => null, 'is_head_role' => true, 'role_level' => 4],
            ['org_unit_name' => 'Kasubag', 'office_id' => 1 ,'parent_id' => 5, 'is_head_role' => true, 'role_level' => 5],

            ['org_unit_name' => 'Kepala Bidang Tata Kelola', 'office_id' => 1 ,'parent_id' => null, 'is_head_role' => true, 'role_level' => 6],
            ['org_unit_name' => 'Penata Layanan (Tata Kelola)', 'office_id' => 1 ,'parent_id' => 7, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Analis Humas (Tata Kelola)', 'office_id' => 1 ,'parent_id' => 7, 'is_head_role' => false, 'role_level' => 7],

            ['org_unit_name' => 'Kepala Bidang Informatika', 'office_id' => 1 ,'parent_id' => null, 'is_head_role' => true, 'role_level' => 6],
            ['org_unit_name' => 'Prakom Ahli', 'office_id' => 1 ,'parent_id' => 10, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Programmer', 'office_id' => 1 ,'parent_id' => 10, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Pelaksana', 'office_id' => 1 ,'parent_id' => 10, 'is_head_role' => false, 'role_level' => 7],

            ['org_unit_name' => 'Kepala Bidang Informasi Komunikasi Publik', 'office_id' => 1 ,'parent_id' => null, 'is_head_role' => true, 'role_level' => 6],
            ['org_unit_name' => 'Penata Layanan (IKP)', 'office_id' => 1 ,'parent_id' => 14, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Analis Humas (IKP)', 'office_id' => 1 ,'parent_id' => 14, 'is_head_role' => false, 'role_level' => 7]
        ];

        foreach ($orgUnits as $unit) {
            DB::table('org_units')->insert(array_merge($unit, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
