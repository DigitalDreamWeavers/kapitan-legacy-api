<?php

namespace App\Console\Commands\Updates;

use Illuminate\Console\Command;

use App\Models\BarangayCase;

use App\Http\Repositories\Base\BarangayCaseRepository;

class UpdateBarangayCaseProceedings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:case-proceedings';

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

        $this->caseRepository = new BarangayCaseRepository;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $count = 0;

        $cases = BarangayCase::get();

        foreach($cases as $case):

            $this->caseRepository->refreshSummaryOfProceedings($case);

            $count++;

            $this->info($case->case_no . ' has been updated.');

        endforeach;

        $this->info($count . ' has been updated.');
    }
}
