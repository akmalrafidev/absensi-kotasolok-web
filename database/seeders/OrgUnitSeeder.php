<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrgUnit;
use App\Models\Office;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OrgUnitSeeder extends Seeder
{
    public function run()
    {
        DB::table('org_units')->delete();
        DB::table('users')->whereIn('office_id', [2, 3, 4])->delete();

        $orgUnits = [
            // Office ID 1 - Dinas Komunikasi dan Informatika Kota Solok
            ['org_unit_name' => 'Admin', 'office_id' => 1, 'parent_id' => null, 'is_head_role' => true, 'role_level' => 1],
            ['org_unit_name' => 'Kepala Dinas', 'office_id' => 1, 'parent_id' => null, 'is_head_role' => true, 'role_level' => 2],
            ['org_unit_name' => 'Kepala Dinas A', 'office_id' => 1, 'parent_id' => 2, 'is_head_role' => true, 'role_level' => 3],
            ['org_unit_name' => 'Kepala Dinas B', 'office_id' => 1, 'parent_id' => 2, 'is_head_role' => true, 'role_level' => 3],
            ['org_unit_name' => 'Sekretaris', 'office_id' => 1, 'parent_id' => 5, 'is_head_role' => true, 'role_level' => 4],
            ['org_unit_name' => 'Kasubag', 'office_id' => 1, 'parent_id' => 5, 'is_head_role' => true, 'role_level' => 5],

            ['org_unit_name' => 'Kepala Bidang Tata Kelola', 'office_id' => 1, 'parent_id' => null, 'is_head_role' => true, 'role_level' => 6],
            ['org_unit_name' => 'Penata Layanan (Tata Kelola)', 'office_id' => 1, 'parent_id' => 7, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Analis Humas (Tata Kelola)', 'office_id' => 1, 'parent_id' => 7, 'is_head_role' => false, 'role_level' => 7],

            ['org_unit_name' => 'Kepala Bidang Informatika', 'office_id' => 1, 'parent_id' => null, 'is_head_role' => true, 'role_level' => 6],
            ['org_unit_name' => 'Prakom Ahli', 'office_id' => 1, 'parent_id' => 10, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Programmer', 'office_id' => 1, 'parent_id' => 10, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Pelaksana', 'office_id' => 1, 'parent_id' => 10, 'is_head_role' => false, 'role_level' => 7],

            ['org_unit_name' => 'Kepala Bidang Informasi Komunikasi Publik', 'office_id' => 1, 'parent_id' => null, 'is_head_role' => true, 'role_level' => 6],
            ['org_unit_name' => 'Penata Layanan (IKP)', 'office_id' => 1, 'parent_id' => 14, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Analis Humas (IKP)', 'office_id' => 1, 'parent_id' => 14, 'is_head_role' => false, 'role_level' => 7],

            // Office ID 2 - LDKOM DSI Unand (Art Department)
            ['org_unit_name' => 'Kepala Departemen Seni', 'office_id' => 2, 'parent_id' => null, 'is_head_role' => true, 'role_level' => 6], // id:17
            ['org_unit_name' => 'Koordinator Ilustrasi', 'office_id' => 2, 'parent_id' => 17, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Koordinator Desain Grafis', 'office_id' => 2, 'parent_id' => 17, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Animator', 'office_id' => 2, 'parent_id' => 17, 'is_head_role' => false, 'role_level' => 7],

            // Office ID 3 - Masjid Nurul Ilmi (Mosque Hierarchy)
            ['org_unit_name' => 'Ketua DKM', 'office_id' => 3, 'parent_id' => null, 'is_head_role' => true, 'role_level' => 6], // id:21
            ['org_unit_name' => 'Sekretaris DKM', 'office_id' => 3, 'parent_id' => 21, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Bendahara DKM', 'office_id' => 3, 'parent_id' => 21, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Koordinator Keagamaan', 'office_id' => 3, 'parent_id' => 21, 'is_head_role' => false, 'role_level' => 7],

            // Office ID 4 - Gedung E (College Student Organization)
            ['org_unit_name' => 'Ketua Organisasi Mahasiswa', 'office_id' => 4, 'parent_id' => null, 'is_head_role' => true, 'role_level' => 6], // id:25
            ['org_unit_name' => 'Wakil Ketua', 'office_id' => 4, 'parent_id' => 25, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Koordinator Acara', 'office_id' => 4, 'parent_id' => 25, 'is_head_role' => false, 'role_level' => 7],
            ['org_unit_name' => 'Koordinator Media', 'office_id' => 4, 'parent_id' => 25, 'is_head_role' => false, 'role_level' => 7],
        ];

        foreach ($orgUnits as $unit) {
            DB::table('org_units')->insert(array_merge($unit, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
