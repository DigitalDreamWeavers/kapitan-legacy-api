<?php

namespace App\Console\Commands\Updates;

use Illuminate\Console\Command;

use App\Models\Resident;

class UpdateResidentCaseCount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:resident-case-count {barangayId}';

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
        $barangayId = $this->argument('barangayId');

        $residents = Resident::where('barangay_id', $barangayId)->get();

        $totalCount = $residents->count();

        $this->info($totalCount . ' residents.');

        $count = 0;

        foreach($residents as $resident):

            $checkingCount = $resident->cases->count();

            if ($checkingCount):
                $resident->update([
                    'cases_count' => $checkingCount,
                    'updated_by' => 1,
                ]);
    
                
            endif;

            $this->info($count . ' / '. $totalCount .': '. $resident->last_name . '(' . $checkingCount . ') has been updated.');
            
            $count++;
        endforeach;

        $this->info('DONE!');
    }
}
