<?php

namespace App\Console\Commands\CronJob;

use Illuminate\Console\Command;

use App\Models\BarangayProfile;

use App\Http\Repositories\Base\BarangayProfileRepository;

class UpdateBarangayConsumptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:barangay-consumptions';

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

        $this->repository = new BarangayProfileRepository;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $barangays = BarangayProfile::where('status', 1)->get();

        foreach($barangays as $barangay):

            $consumptions = $this->repository->serverCapacityTotal(NULL, $barangay);

            $barangay->update([
                'photo_consumption' => $consumptions['photos']['size'],
                'record_consumption' => $consumptions['records']['size'],
                'document_consumption' => $consumptions['documents']['size'],
                'external_document_consumption' => $consumptions['externalDocs']['size'],
                'last_consumption_updated_at' => now()->format('Y-m-d')
            ]);

            $this->info($barangay->barangay_name . ' has been updated.');

        endforeach;

        $this->info('All active barangay have been updated.');
    }
}
