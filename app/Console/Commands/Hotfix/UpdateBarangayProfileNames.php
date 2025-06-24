<?php

namespace App\Console\Commands\Hotfix;

use Illuminate\Console\Command;

class UpdateBarangayProfileNames extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:profile-names';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $count = 0;

        $profiles = \App\Models\BarangayProfile::get();

        foreach($profiles as $profile):

            $barangay = $profile->barangay;
            $city = $profile->city;
            $province = $profile->province;

            $profile->update([
                'barangay_name' => strtoupper($barangay->name),
                'city_name' => strtoupper($city->name),
                'province_name' => strtoupper($province->name),
                'updated_by' => 1
            ]);

            $this->info($barangay->name . ' has been updated.');

            $count++;

        endforeach;

        $this->info($count . ' profiles have been updated.');
    }
}
