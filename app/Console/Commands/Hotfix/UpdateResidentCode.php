<?php

namespace App\Console\Commands\Hotfix;

use Illuminate\Console\Command;

class UpdateResidentCode extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:resident-code';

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
        $barangayId = 8406;
        
        $residents = \App\Models\Resident::where('barangay_id', $barangayId)->get();
        $barangay = \App\Models\Barangay::where('id', $barangayId)->first();

        $count = 0;

        foreach($residents as $key => $resident):
            $resident->update([
                'code' => 'RES-' . $barangay->psgc_code . '-' . leadingZeros($key+1),
                'updated_by' => 1
            ]);

            $this->info($resident->last_name . ' code is updated to ' . $resident->code);

            $count++;
        endforeach;

        $this->info($count . ' has been updated');
    }
}
