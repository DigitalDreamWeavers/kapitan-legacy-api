<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModulesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('modules')->insert([
            [
                'name' => 'Admin / Prerequisites',
                'route_name' => 'admin-prerequisites',
                'is_admin' => 1,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Admin / User Accounts',
                'route_name' => 'admin-accounts',
                'is_admin' => 1,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Admin / Document Templates',
                'route_name' => 'admin-document-templates',
                'is_admin' => 1,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Admin / Barangays',
                'route_name' => 'admin-barangays',
                'is_admin' => 1,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Admin / Barangay Document Templates',
                'route_name' => 'admin-barangay-document-templates',
                'is_admin' => 1,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Admin / Barangy ID Templates',
                'route_name' => 'admin-barangay-id-templates',
                'is_admin' => 1,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Residents',
                'route_name' => 'app-residents',
                'is_admin' => 0,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Establishments',
                'route_name' => 'app-establishments',
                'is_admin' => 0,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Buildings',
                'route_name' => 'app-buildings',
                'is_admin' => 0,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Documents',
                'route_name' => 'app-documents',
                'is_admin' => 0,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Barangay / Profile',
                'route_name' => 'my-barangay-profile',
                'is_admin' => 0,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Barangay / Accounts',
                'route_name' => 'my-barangay-accounts',
                'is_admin' => 0,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Barangay / Officials',
                'route_name' => 'my-barangay-officials',
                'is_admin' => 0,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Barangay / Document Templates',
                'route_name' => 'my-barangay-document-templates',
                'is_admin' => 0,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Barangay / Puroks/Sitios',
                'route_name' => 'my-barangay-puroks',
                'is_admin' => 0,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Barangay / Streets',
                'route_name' => 'my-barangay-streets',
                'is_admin' => 0,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Barangay / Business Types',
                'route_name' => 'my-barangay-business-types',
                'is_admin' => 0,
                'created_at' => now(),
                'created_by' => 1,
            ],
        ]);
    }
}
