<?php

namespace App\Console\Commands\Migration;

use Illuminate\Console\Command;

use App\Models\Building;

use App\Http\Repositories\Base\BuildingRepository as Repository;

class BuildingMigration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'do-migrate:buildings';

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

        $constituents = $model->where('type', 'Construction')->get();

        foreach($constituents as $constituent):

            $checking = Building::where('barangay_id', $barangayId)
                                    ->where('north', strtolower($constituent->north))
                                    ->where('south', strtolower($constituent->south))
                                    ->where('east', strtolower($constituent->east))
                                    ->where('west', strtolower($constituent->west))
                                    ->where('south', strtolower($constituent->south))
                                    ->first();
            
            if (!$checking):
                $new = $this->repository->store([
                    'date_registered' => $constituent->register,
                    'province_id' => $provinceId,
                    'city_id' => $cityId,
                    'barangay_id' => $barangayId,
                    'barangay_purok_id' => null,
                    'barangay_street_id' => null,
                    'classification' => 3,
                    'address' => $constituent->house . ' ' . $constituent->street . ' ' . $constituent->barangay . ', ' . $constituent->city,
                    'north' => $constituent->north
                        ? strtoupper($constituent->north)
                        : null,
                    'south' => $constituent->south
                        ? strtoupper($constituent->south)
                        : null,
                    'east' => $constituent->east
                        ? strtoupper($constituent->east)
                        : null,
                    'west' => $constituent->west
                        ? strtoupper($constituent->west)
                        : null,
                    'size' => null,
                    'owner_name' => strtoupper($constituent->fName . ' ' . $constituent->mName . ' ' . $constituent->lName),
                    'owner_address' => $constituent->house . ' ' . $constituent->street . ' ' . $constituent->barangay . ', ' . $constituent->city,
                    'owner_contact_no' => $constituent->mobile ?: null,
                    'owner_email' => $constituent->email ?: null,
                ]);

                $uniqueCount++;

                $this->info($constituent->lName . ' has been stored.');
            else:
                $duplicateCount++;

                $this->info($constituent->lName . ' is a duplicate.');
            endif;

        endforeach;

        $this->info($uniqueCount . ' unique lot/building.');
        $this->info($duplicateCount . ' duplicate lot/building.');
    }
}
