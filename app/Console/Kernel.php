<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        // 'App\Console\Commands\Migration\ResidentMigration',
        // 'App\Console\Commands\Migration\EstablishmentMigration',
        // 'App\Console\Commands\Migration\BuildingMigration',
        // 'App\Console\Commands\Hotfix\UpdateResidentCode',
        // 'App\Console\Commands\Hotfix\UpdateBarangayProfileNames',
        // 'App\Console\Commands\Updates\CreateAccountPermissions',
        // 'App\Console\Commands\Updates\CreateBarangayInvoiceSetting',
        // 'App\Console\Commands\Updates\CreateBarangaySmsSetting',
        // 'App\Console\Commands\Updates\UpdateBarangayCaseProceedings',
        // 'App\Console\Commands\Updates\CreateBarangayCaseSetting',
        // 'App\Console\Commands\Updates\CreateBarangayCaseTemplates',
        'App\Console\Commands\Updates\UpdateinvoiceStartEndDates',
        'App\Console\Commands\Updates\CreateBarangayLoginSetting',
        'App\Console\Commands\Updates\UpdateResidentBarangayRecordCount',
        'App\Console\Commands\Updates\UpdateResidentCaseCount',
        'App\Console\Commands\Updates\UpdateResidentLatestDocument',
        'App\Console\Commands\Updates\UpdateBarangayCaseNo',

        'App\Console\Commands\Cronjob\CreateResidentCases',
        'App\Console\Commands\Cronjob\UpdateBarangayConsumptions',
        'App\Console\Commands\Cronjob\CheckResidentAge',
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
