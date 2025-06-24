<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccessControlModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('account_types')->insert([
            [
                'name' => 'System Administrator',
                'description' => null,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Administrator',
                'description' => null,
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Staff',
                'description' => null,
                'created_at' => now(),
                'created_by' => 1,
            ],
        ]);

        DB::table('modules')->insert([
            [
                'name' => 'Prerequisites',
                'route_name' => 'prerequisites',
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'name' => 'Accounts',
                'route_name' => 'app-accounts',
                'created_at' => now(),
                'created_by' => 1,
            ],
        ]);
    }
}
