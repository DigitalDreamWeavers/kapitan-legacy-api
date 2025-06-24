<?php

namespace App\Console\Commands\Migration;

use Illuminate\Console\Command;

use App\Models\Establishment;

use App\Http\Repositories\Base\EstablishmentRepository as Repository;

class EstablishmentMigration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'do-migrate:establishments';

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

        $this->repository = new Repository;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $model = new \App\Models\Migration\Database;

        $model->setConnection('MigrationMysql');

        $uniqueCount = 0;
        $duplicateCount = 0;

        $provinceId = '0371';
        $cityId = '037107';
        $barangayId = 8406;

        $constituents = $model->where('type', 'Business')->get();

        foreach($constituents as $constituent):

            $checking = Establishment::where('barangay_id', $barangayId)
                                    ->where('name', strtolower($constituent->bName))
                                    ->where('type', strtolower($constituent->bType))
                                    ->where('owner_name', strtolower($constituent->cName))
                                    ->first();
            
            if (!$checking):
                $new = $this->repository->store([
                    'date_registered' => $constituent->register,
                    'province_id' => $provinceId,
                    'city_id' => $cityId,
                    'barangay_id' => $barangayId,
                    'barangay_purok_id' => null,
                    'barangay_street_id' => null,
                    'name' => strtoupper($constituent->bName),
                    'type' => strtoupper($constituent->btype),
                    'contact_no' => $constituent->mobile ?: null,
                    'email' => $constituent->email ?: null,
                    'address' => $constituent->house . ' ' . $constituent->street . ' ' . $constituent->barangay . ', ' . $constituent->city,
                    'owner_name' => $constituent->cName
                        ? strtoupper($constituent->cName)
                        : 'NOT INDICATED',
                    'owner_address' => $constituent->ownerAdd
                        ? strtoupper($constituent->ownerAdd)
                        : null,
                    'owner_contact_no' => $constituent->mobile ?: null,
                    'owner_email' => $constituent->email ?: null,
                ]);

                $uniqueCount++;

                $this->info($constituent->bName . ' has been stored.');
            else:
                $duplicateCount++;

                $this->info($constituent->bName . ' is a duplicate.');
            endif;

        endforeach;

        $this->info($uniqueCount . ' unique establishment.');
        $this->info($duplicateCount . ' duplicate establishment.');
    }
}
