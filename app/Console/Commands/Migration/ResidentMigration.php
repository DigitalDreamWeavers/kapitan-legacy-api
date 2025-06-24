<?php

namespace App\Console\Commands\Migration;

use Illuminate\Console\Command;

use App\Models\Resident;

use App\Http\Repositories\Base\ResidentRepository as Repository;

class ResidentMigration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'do-migrate:residents';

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

        $constituents = $model->where('type', 'Constituent')->get();

        foreach($constituents as $constituent):

            $checking = Resident::where('barangay_id', $barangayId)
                                    ->where('first_name', strtolower($constituent->fName))
                                    ->where('last_name', strtolower($constituent->lName))
                                    ->where('date_of_birth', $constituent->dob)
                                    ->first();
            
            if (!$checking && $constituent->dob != '0000-00-00'):
                $newResident = $this->repository->store([
                    'date_registered' => $constituent->register,
                    'province_id' => $provinceId,
                    'city_id' => $cityId,
                    'barangay_id' => $barangayId,
                    'barangay_purok_id' => null,
                    'barangay_street_id' => null,
                    'first_name' => strtoupper($constituent->fName),
                    'middle_name' => $constituent->mName
                        ? strtoupper($constituent->mName)
                        : null,
                    'last_name' => strtoupper($constituent->lName),
                    'suffix' => null,
                    'gender' => $constituent->gender == 'male' || $constituent->gender == 'MALE'
                        ? 1
                        : 2,
                    'contact_no' => $constituent->mobile,
                    'email' => $constituent->email,
                    'address' => $constituent->house . ' ' . $constituent->street . ' ' . $constituent->barangay . ', ' . $constituent->city,
                    'place_of_birth' => $constituent->pob
                        ? strtoupper($constituent->pob)
                        : null,
                    'date_of_birth' => $constituent->dob,
                    'civil_status' => null,
                    'citizenship' => null,
                    'religion' => null,
                    'eligibility' => null,
                    'blood_type' => null,
                    'health_history' => null,
                    'skills' => null,
                    'pending' => null,
                    'emergency_contact_name' => $constituent->eName
                        ? strtoupper($constituent->eName)
                        : null,
                    'emergency_contact_address' => $constituent->eHouse
                        ? strtoupper($constituent->eHouse)
                        : null,
                    'emergency_contact_no' => $constituent->eMobile
                        ? strtoupper($constituent->eMobile)
                        : null,
                ]);

                $newResident->update([
                    'photo' => $constituent->image_name
                        ? 'resident/photo/2020/west-tapinac/' . $constituent->image_name
                        : null,
                    'updated_by' => 1
                ]);

                $uniqueCount++;

                $this->info($constituent->fName . ' ' . $constituent->lName . ' has been stored.');
            else:
                $duplicateCount++;

                $this->info($constituent->fName . ' ' . $constituent->lName . ' is a duplicate.');
            endif;

        endforeach;

        $this->info($uniqueCount . ' unique resident.');
        $this->info($duplicateCount . ' duplicate resident.');
    }
}
