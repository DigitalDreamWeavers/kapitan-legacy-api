<?php

namespace App\Console\Commands\CronJob;

use Illuminate\Console\Command;

class CheckResidentAge extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cron:check-resident-age';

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
        $now = now()->format('Y-m-d');

        $residents = \App\Models\Resident::where('registered_domain', 2)->whereRaw("FLOOR(DATEDIFF('{$now}', date_of_birth) / 365.25) > 30")->get();

        foreach($residents as $key => $resident):
            $resident->update([
                'registered_domain' => 1,
                'updated_by' => 1,
            ]);

            $age = \Carbon\Carbon::parse($resident->date_of_birth)->age;

            $this->info($key+1 . ' - ' . $resident->last_name . ' ' . $age . ' has been updated.');
        endforeach;

        $this->info('DONE!');
    }
}
