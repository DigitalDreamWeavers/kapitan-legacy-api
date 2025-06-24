<?php

namespace App\Console\Commands\Updates;

use Illuminate\Console\Command;

use App\Models\CaseType;
use App\Models\BarangayProfile;

use App\Http\Repositories\Base\BarangayCaseTemplateRepository;
use App\Http\Repositories\Base\SlugRepository;

class CreateBarangayCaseTemplates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:barangay-case-templates';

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

        $this->caseTemplateRepository = new BarangayCaseTemplateRepository;

        $this->slugRepository = new SlugRepository;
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

        $caseTypes = CaseType::get();

        foreach($barangays as $barangay):

            foreach($caseTypes as $caseType):

                $checking = $barangay->caseTemplates()
                            ->where('case_level', $caseType->case_level)
                            ->where('name', $caseType->name)
                            ->first();
                
                if (!$checking):

                    $newTemplate = $barangay->caseTemplates()->save(
                        $this->caseTemplateRepository->new([
                            'case_level' => $caseType->case_level,
                            'name' => $caseType->name,
                            'description' => $caseType->description,
                            'view' => json_decode($caseType->view),
                            'options' => json_decode($caseType->options),
                            'content' => json_decode($caseType->content),
                            'inputs' => json_decode($caseType->inputs),
                            'tables' => json_decode($caseType->tables),
                        ], $barangay)
                    );

                    $newTemplate->slug()->save(
                        $this->slugRepository->new(
                            $newTemplate->code . ' Barangay Case Template'
                        )
                    );
    
                    $this->info($barangay->barangay_name . ' - ' .$caseType->name . ' (' . $caseType->case_level . ')');
    
                    $count++;
                endif;

            endforeach;

        endforeach;

        $this->info($count . ' case templates have been assigned.');
    }
}
