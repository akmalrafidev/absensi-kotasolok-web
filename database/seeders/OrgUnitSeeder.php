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
        DB::table('org_units')->insert([
            // Level 1
            ['org_unit_id' => 1, 'org_unit_name' => 'Admin', 'parent_id' => null, 'office_id' => 1, 'is_head_role' => true, 'role_level' => 0],

            // Level 2
            ['org_unit_id' => 2, 'org_unit_name' => 'Kepala Dinas', 'parent_id' => null, 'office_id' => 1, 'is_head_role' => true, 'role_level' => 1],
            ['org_unit_id' => 3, 'org_unit_name' => 'Kepala Dinas A', 'parent_id' => 2, 'office_id' => 1, 'is_head_role' => true, 'role_level' => 2],
            ['org_unit_id' => 4, 'org_unit_name' => 'Kepala Dinas B', 'parent_id' => 2, 'office_id' => 1, 'is_head_role' => true, 'role_level' => 2],

            ['org_unit_id' => 5, 'org_unit_name' => 'Sekretaris', 'parent_id' => null, 'office_id' => 1, 'is_head_role' => true, 'role_level' => 1],
            ['org_unit_id' => 6, 'org_unit_name' => 'Kasubag', 'parent_id' => null, 'office_id' => 1, 'is_head_role' => true, 'role_level' => 1],

            // Kepala Bidang (Main Heads)
            ['org_unit_id' => 7, 'org_unit_name' => 'Kepala Bidang Tata Kelola', 'parent_id' => 2, 'office_id' => 1, 'is_head_role' => true, 'role_level' => 2],
            ['org_unit_id' => 8, 'org_unit_name' => 'Kepala Bidang Informatika', 'parent_id' => 2, 'office_id' => 1, 'is_head_role' => true, 'role_level' => 2],
            ['org_unit_id' => 9, 'org_unit_name' => 'Kepala Bidang Informasi Komunikasi Publik', 'parent_id' => 2, 'office_id' => 1, 'is_head_role' => true, 'role_level' => 2],

            // Subordinates under each Kabid
            // 7 -> Tata Kelola
            ['org_unit_id' => 10, 'org_unit_name' => 'Penata Layanan', 'parent_id' => 7, 'office_id' => 1, 'is_head_role' => false, 'role_level' => 3],
            ['org_unit_id' => 11, 'org_unit_name' => 'Analis Humas', 'parent_id' => 7, 'office_id' => 1, 'is_head_role' => false, 'role_level' => 3],

            // 8 -> Informatika
            ['org_unit_id' => 12, 'org_unit_name' => 'Prakom Ahli', 'parent_id' => 8, 'office_id' => 1, 'is_head_role' => false, 'role_level' => 3],
            ['org_unit_id' => 13, 'org_unit_name' => 'Programmer', 'parent_id' => 8, 'office_id' => 1, 'is_head_role' => false, 'role_level' => 3],
            ['org_unit_id' => 14, 'org_unit_name' => 'Pelaksana', 'parent_id' => 8, 'office_id' => 1, 'is_head_role' => false, 'role_level' => 3],

            // 9 -> IKP
            ['org_unit_id' => 15, 'org_unit_name' => 'Penata Layanan', 'parent_id' => 9, 'office_id' => 1, 'is_head_role' => false, 'role_level' => 3],
            ['org_unit_id' => 16, 'org_unit_name' => 'Analis Humas', 'parent_id' => 9, 'office_id' => 1, 'is_head_role' => false, 'role_level' => 3],
        ]);
    }
}

