<?php

namespace App\Console\Commands\Updates;

use Illuminate\Console\Command;

use App\Models\BarangayProfile;

use App\Http\Repositories\Base\BarangayDataSettingRepository;

class CreateBarangayDataSetting extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:barangay-data-setting';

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

        $this->repository = new BarangayDataSettingRepository;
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

            $checking = $barangay->dataSetting;

            if(!$checking):

                $barangay->dataSetting()->save(
                    $this->repository->new(
                        $this->repository->defaultData
                    )
                );
                

                $this->info($barangay->barangay_name . ' has been set.');
                $count++;
            endif;

        endforeach;

        $this->info($count . ' settings has been set.');
    }
}
