<?php

namespace App\Imports\Resident;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

use Illuminate\Support\Facades\Auth;

use App\Models\Resident;

use App\Http\Repositories\Base\ResidentRepository;

class MambogResidentsImport implements ToCollection, WithHeadingRow
{
    public function __construct()
    {
        $this->residentRepository = new ResidentRepository;
    }

    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        $totalCount = 0;
        $savedCount = 0;
        $notSavedCount = 0;
        $notSavedList = [];
        foreach($collection as $row):
            if($row['first_name'] && $row['last_name']):

                $firstName = $row['first_name']
                    ? strtoupper($row['first_name'])
                    : null;
                $middleName = $row['middle_name']
                    ? strtoupper($row['middle_name'])
                    : null;
                $lastName = $row['last_name']
                    ? strtoupper($row['last_name'])
                    : null;
                $dateOfBirth = $row['date_of_birth']
                    ? (\Carbon\Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['date_of_birth'])))->format('Y-m-d')
                    : '1950-01-01';
                $gender = $row['gender']
                    ? $row['gender'] == 'F' ? 2 : 1
                    : 1;

                $newResident = $this->residentRepository->store([
                    'date_registered' => now()->format('Y-m-d'),
                    'province_id' => $row['province'],
                    'city_id' => $row['city'],
                    'barangay_id' => $row['barangay'],
                    'barangay_purok_id' => $row['purok'],
                    'barangay_street_id' => null,
                    'first_name' => $firstName,
                    'middle_name' => $middleName,
                    'last_name' => $lastName,
                    'gender' => $gender,
                    'date_of_birth' => $dateOfBirth,
                    'suffix' => null,
                    'contact_no' => null,
                    'email' => null,
                    'house_number' => null,
                    'address' => null,
                    'place_of_birth' => null,
                    'civil_status' => null,
                    'is_household' => 0,
                    'resident_type' => null,
                    'precinct_no' => null,
                    'citizenship' => null,
                    'religion' => null,
                    'eligibility' => null,
                    'blood_type' => null,
                    'health_history' => null,
                    'skills' => null,
                    'pending' => null,
                    'gsis_sss_no' => null,
                    'philhealth_no' => null,
                    'pagibig_no' => null,
                    'tin_no' => null,
                    'voters_no' => null,
                    'organ_donor' => 'NO',
                    'primary_school' => null,
                    'primary_year_graduated' => null,
                    'secondary_school' => null,
                    'secondary_course' => null,
                    'secondary_year_graduated' => null,
                    'tertiary_school' => null,
                    'tertiary_course' => null,
                    'tertiary_year_graduated' => null,
                    'other_school' => null,
                    'other_course' => null,
                    'other_year_graduated' => null,
                    'work_experiences' => [],
                    'barangay_position' => null,
                    'barangay_start_date' => null,
                    'barangay_end_date' => null,
                    'emergency_contact_name' => null,
                    'emergency_contact_address' => null,
                    'emergency_contact_no' => null,
                ]);

                $this->residentRepository->updateAddress($newResident);

                $savedCount++;
            else:
                $notSavedList[] = [
                    'first_name' => $row['first_name'],
                    'middle_name' => $row['middle_name'],
                    'last_name' => $row['last_name'],
                    'date_of_birth' => $row['date_of_birth'],
                    'gender' => $row['gender'],
                ];

                $notSavedCount++;
            endif;
            
            $totalCount++;
        endforeach;

        $log = new Logger('mambog_residents_import');
        $log->pushHandler(new StreamHandler(storage_path('logs/mambog_residents_import.log')), Logger::INFO);

        $dataInfo = 'DATE INITIATED: ' . now()->format('Y-m-d H:iA') . ' | ';
        $dataInfo .= 'TOTAL: ' . $totalCount . ' | ';
        $dataInfo .= 'SAVED: ' . $savedCount . ' | ';
        $dataInfo .= 'NOT SAVED: ' . $notSavedCount . ' | ';
        $dataInfo .= 'NOT SAVED LIST: ' . json_encode($notSavedList);

        $log->info('mambog_residents_import', [
            'dataInfo' => $dataInfo
        ]);
    }


    public function headingRow(): int
    {
        return 1;
    }
}
