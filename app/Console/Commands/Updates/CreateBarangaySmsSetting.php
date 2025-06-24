<?php

namespace App\Console\Commands\Updates;

use Illuminate\Console\Command;

use App\Models\BarangayProfile;

use App\Http\Repositories\Base\BarangaySmsSettingRepository;

class CreateBarangaySmsSetting extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:barangay-sms-setting';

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

        $this->repository = new BarangaySmsSettingRepository;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $count = 0;
        $barangays = BarangayProfile::get();

        foreach($barangays as $barangay):

            $checking = $barangay->smsSetting;

            if(!$checking):

                $barangay->smsSetting()->save(
                    $this->repository->new([
                        'sms_status' => 0,
                        'header_name' => 'BRGY ' . $barangay->barangay_name . ':',
                        'footer_name' => null,
                        'branding_api_url' => null,
                        'branding_api_code' => null,
                        'branding_api_priority' => null,
                        'branding_api_password' => null,
                        'max_char_per_sms' => 159,
                        'credit_per_branding_sms' => 0.50,
                        'credit_per_regular_sms' => 0.30,
                        'credit_threshold' => 0
                    ])
                );
                

                $this->info($barangay->barangay_name . ' has been set.');
                $count++;
            endif;

        endforeach;

        $this->info($count . ' settings has been set.');
    }
}
