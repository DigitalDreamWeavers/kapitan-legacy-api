<?php

namespace App\Console\Commands\Updates;

use Illuminate\Console\Command;

use App\Models\Resident;

class UpdateResidentLatestDocument extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:resident-latest-document {barangayId}';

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

            $document = $resident->documents()->latest()->first();

            if ($document):

                $content = json_decode($document->content);
    
                $resident->update([
                    'latest_document_template_name' => $document->template->name,
                    'latest_document_issuance_date' => $content->issuance_date,
                    'updated_by' => 1,
                ]);

            endif;

            $this->info($count . ' / '. $totalCount .': '. $resident->last_name . ' has been updated.');

            $count++;
        endforeach;

        $this->info('DONE!');
    }
}
