<?php

namespace App\Console\Commands\Updates;

use Illuminate\Console\Command;

class UpdateBarangayCaseNo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:barangay-case-no {brgyId} {startDate} {endDate}';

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
        $brgyId = $this->argument('brgyId');
        $barangay = \App\Models\BarangayProfile::where('id', $brgyId)->first();

        $this->info('BARANGAY: ' . $barangay->name);

        $startDate = $this->argument('startDate');
        $this->info('START DATE: ' . $startDate);

        $endDate = $this->argument('endDate');
        $this->info('END DATE: ' . $endDate);

        $brgyCaseRepository = new \App\Http\Repositories\Base\BarangayCaseRepository;

        


        $brgyCases = \App\Models\BarangayCase::where('barangay_profile_id', $brgyId)
                                                ->where(function($q) use ($startDate, $endDate)
                                                {
                                                    $q->whereDate('case_filed_date', $startDate)
                                                        ->orWhereDate('case_filed_date', $endDate)
                                                        ->orWhereBetween('case_filed_date', [$startDate, $endDate]);
                                                })
                                                ->orderBy('case_filed_date', 'asc')
                                                ->orderBy('created_at', 'asc')
                                                ->get();

        $caseSetting = $barangay->caseSetting;

        $psgcCode = $barangay->barangay->psgc_code;

        $caseCount = 1;
        
        foreach($brgyCases as $brgyCase):

            $currentCaseNo = $brgyCase->case_no;

            $newCaseNo = $caseSetting->case_prefix . '-';
            $newCaseNo .= $psgcCode . '-';
            $newCaseNo .= customDateFormat($brgyCase->case_filed_date) . '-';
            $newCaseNo .= leadingZeros($caseCount, $strType = 's', $padChar = 0, $padLength = 3);

            $brgyCase->update([
                'case_no' => $newCaseNo,
                'updated_by' => 1
            ]);

            $caseCount++;

            $this->info($currentCaseNo . ' -> ' .$newCaseNo);

        endforeach;

        $this->info('DONE!');
    }
}
