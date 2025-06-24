<?php

namespace App\Console\Commands\Cronjob;

use Illuminate\Console\Command;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

use App\Models\Resident;
use App\Models\BarangayCase;

use App\Http\Repositories\Base\ResidentCaseRepository;

class CreateResidentCases extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:resident-cases {fromDate?} {toDate?} ';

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

        $this->residentCaseRepository = new ResidentCaseRepository;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $complainantCount = 0;
        $respondentCount = 0;
        
        $now = now()->format('Y-m-d');
        $fromDate = $this->argument('fromDate');
        $toDate = $this->argument('toDate');
        $setDate = $now;
        
        if ($fromDate && $toDate):
            $this->info('DATE: ' . $fromDate .' ~ '. $toDate);

            $cases = BarangayCase::where(function($q) use ($fromDate, $toDate)
            {
                $q->where('case_filed_date', $fromDate)
                    ->orWhere('case_filed_date', $toDate)
                    ->orWhereBetween('case_filed_date', [$fromDate, $toDate]);
            })
            ->get();

            $setDate = $fromDate . '~' . $toDate;
        else:
            $this->info('DATE: ' . $now);
            
            $cases = BarangayCase::where('case_filed_date', $now)->get();
        endif;

        foreach($cases as $case):

            $barangayId = $case->profile->barangay_id;

            if ($case->respondent_type == 1):
                $respondentFirstName = $case->respondent_first_name;
                $respondentMiddleName = $case->respondent_middle_name;
                $respondentLastName = $case->respondent_last_name;

                $respondents = Resident::where(function($q) use ($respondentFirstName, $respondentMiddleName, $respondentLastName, $barangayId)
                {
                    $q->where('barangay_id', $barangayId)
                        ->where('first_name', $respondentFirstName)
                        ->where('last_name', $respondentLastName);
                    
                    if($respondentMiddleName):
                        $q->where('middle_name', $respondentMiddleName);
                    endif;
                })
                ->get();

                foreach($respondents as $respondent):

                    $checkingRespondent = $respondent->cases()->where('barangay_case_id', $case->id)->where('role', 2)->first();

                    if(!$checkingRespondent):
                        $respondent->cases()->save(
                            $this->residentCaseRepository->new([
                                'barangay_case_id' => $case->id,
                                'role' => 2
                            ])
                        );
        
                        $this->info($case->case_no . ' has been added to ' . $respondent->fullName());
                        $respondentCount++;
                    endif;

                endforeach;
            endif;

            if ($case->complainant_type == 1):
                $complainantFirstName = $case->complainant_first_name;
                $complainantMiddleName = $case->complainant_middle_name;
                $complainantLastName = $case->complainant_last_name;

                $complainants = Resident::where(function($q) use ($complainantFirstName, $complainantMiddleName, $complainantLastName, $barangayId)
                {
                    $q->where('barangay_id', $barangayId)
                        ->where('first_name', $complainantFirstName)
                        ->where('last_name', $complainantLastName);
                    
                    if($complainantMiddleName):
                        $q->where('middle_name', $complainantMiddleName);
                    endif;
                })
                ->get();

                foreach($complainants as $complainant):

                    $checkComplainant = $complainant->cases()->where('barangay_case_id', $case->id)->where('role', 1)->first();

                    if(!$checkComplainant):
                        $complainant->cases()->save(
                            $this->residentCaseRepository->new([
                                'barangay_case_id' => $case->id,
                                'role' => 1
                            ])
                        );
        
                        $this->info($case->case_no . ' has been added to ' . $complainant->fullName());
                        $complainantCount++;
                    endif;

                endforeach;
            endif;

        endforeach;

        $log = new Logger('resident_cases');
        $log->pushHandler(new StreamHandler(storage_path('logs/resident_cases.log')), Logger::INFO);

        $data = 'DATE: ' . $setDate . ' | ';
        $data .= 'TOTAL CASES: ' . $cases->count() . ' | ';
        $data .= 'COMPLAINANT: ' . $complainantCount . ' | ';
        $data .= 'RESPONDENT: ' . $respondentCount . ' | ';

        $log->info('resident_cases', [
            'data' => $data
        ]);
    }
}
