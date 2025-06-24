<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrerequisitesModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('barangay_positions')->insert([
            [
                'name' => 'Chairman',
                'description' => null,
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
            [
                'name' => 'Secretary',
                'description' => null,
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
            [
                'name' => 'Treasurer',
                'description' => null,
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
            [
                'name' => 'Staff',
                'description' => null,
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
        ]);
    }
}
