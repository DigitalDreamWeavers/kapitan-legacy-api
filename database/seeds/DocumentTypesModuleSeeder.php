<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DocumentTypesModuleSeeder extends Seeder
{
    public function run()
    {
        $view = [
            'header' => 'default.header',
            'sidebar' => 'default.sidebar',
            'content' => 'default.content',
            'footer' => 'default.footer',
            'sidebar_background_color' => ''
        ];

        $clearanceOptions = [
            'with_barangay_id' => 1,
            'with_control_no' => 1,
            'with_or_no' => 1,
            'with_ctc_no' => 1,
            'with_ctc_date' => 1,
            'with_res_cert_no' => 1,
            'with_issuance_date' => 1,
            'with_expiration_date' => 1,
            'with_applicant_photo' => 1,
            'with_applicant_signature' => 1,
            'with_left_thumbmark' => 1,
            'with_right_thumbmark' => 1,
            'with_left_approval' => 1,
            'with_right_approval' => 1,
            'expiration_date' => [
                'default' => 'months',
                'months' => 1,
                'specific' => ''
            ]
        ];

        $otherOptions = [
            'with_barangay_id' => 1,
            'with_control_no' => 1,
            'with_or_no' => 1,
            'with_issuance_date' => 1,
            'with_expiration_date' => 1,
            'with_res_cert_no' => 0,
            'with_ctc_no' => 0,
            'with_ctc_date' => 0,
            'with_applicant_photo' => 0,
            'with_applicant_signature' => 0,
            'with_left_thumbmark' => 0,
            'with_right_thumbmark' => 0,
            'with_left_approval' => 0,
            'with_right_approval' => 1,
            'expiration_date' => [
                'default' => 'months',
                'months' => 1,
                'specific' => ''
            ]
        ];

        $clearanceContent = [
            'title' => 'BARANGAY CLEARANCE',
            'salutation' => 'TO WHOM MAY IT CONCERN:',
            'body' => '<p>This is to certify that the person whose name, picture and signature print appear hereon has requested a BARANGAY CERTIFICATION from this office and result are listed below.</p>',
            'barangay_id' => '',
            'control_no' => '',
            'or_no' => '',
            'issuance_date' => '',
            'expiration_date' => '',
            'res_cert_no' => '',
            'ctc_no' => '',
            'ctc_date' => '',
        ];

        $otherContent = [
            'title' => 'BARANGAY CERTIFICATE',
            'salutation' => 'TO WHOM MAY IT CONCERN:',
            'body' => '<p>This is to certify that the person whose name, picture and signature print appear hereon has requested a BARANGAY CERTIFICATION from this office and result are listed below.</p>',
            'barangay_id' => '',
            'control_no' => '',
            'or_no' => '',
            'issuance_date' => '',
            'expiration_date' => '',
            'res_cert_no' => '',
            'ctc_no' => '',
            'ctc_date' => '',
        ];

        $clearanceInputs = [
            [
                'label' => 'PURPOSE',
                'key' => 'input_purpose',
                'value' => '',
            ],
            [
                'label' => 'REMARKS',
                'key' => 'input_remarks',
                'value' => '',
            ],
        ];

        $indigencyInputs = [
            [
                'label' => 'PURPOSE',
                'key' => 'input_purpose',
                'value' => '',
            ],
            [
                'label' => 'REQUESTED BY',
                'key' => 'input_requested_by',
                'value' => '',
            ],
            [
                'label' => 'RELATIONSHIP',
                'key' => 'input_requested_by_relationsip',
                'value' => '',
            ]
        ];

        $residencyInputs = [
            [
                'label' => 'PURPOSE',
                'key' => 'input_purpose',
                'value' => '',
            ],
        ];

        $transientInputs = [
            [
                'label' => 'PURPOSE',
                'key' => 'input_purpose',
                'value' => '',
            ],
        ];

        $calamityInputs = [
            [
                'label' => 'TYPE OF CALAMITY',
                'key' => 'input_type_of_calamity'
                ,
                'value' => '',
            ],
            [
                'label' => 'CAUSE OF CALAMITY',
                'key' => 'input_cause_of_calamity',
                'value' => '',
            ],
            [
                'label' => 'DATE OF CALAMITY',
                'key' => 'input_date_of_calamity',
                'value' => '',
            ],
            [
                'label' => 'PURPOSE',
                'key' => 'input_purpose',
                'value' => '',
            ],
        ];

        $partnerInputs = [
            [
                'label' => 'NAME OF PARTNER',
                'key' => 'input_name_of_partner',
                'value' => '',
            ],
            [
                'label' => 'MONTH STARTED',
                'key' => 'input_month_started',
                'value' => '',
            ],
            [
                'label' => 'YEAR STARTED',
                'key' => 'input_year_started',
                'value' => '',
            ],
        ];

        $electricWaterInputs = [
            [
                'label' => 'PURPOSE',
                'key' => 'input_purpose',
                'value' => '',
            ],
        ];

        DB::table('document_types')->insert([
            [
                'code' => 'DOC-0001',
                'constituent_type_id' => 2,
                'name' => 'CLEARANCE',
                'description' => null,
                'view' => json_encode($view),
                'options' => json_encode($clearanceOptions),
                'content' => json_encode($clearanceContent),
                'inputs' => json_encode($clearanceInputs),
                'tables' => json_encode([]),
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
            [
                'code' => 'DOC-0002',
                'constituent_type_id' => 2,
                'name' => 'INDIGENCY',
                'description' => null,
                'view' => json_encode($view),
                'options' => json_encode($otherOptions),
                'content' => json_encode($otherContent),
                'inputs' => json_encode($indigencyInputs),
                'tables' => json_encode([]),
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
            [
                'code' => 'DOC-0003',
                'constituent_type_id' => 2,
                'name' => 'RESIDENCY',
                'description' => null,
                'view' => json_encode($view),
                'options' => json_encode($otherOptions),
                'content' => json_encode($otherContent),
                'inputs' => json_encode($residencyInputs),
                'tables' => json_encode([]),
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
            [
                'code' => 'DOC-0004',
                'constituent_type_id' => 2,
                'name' => 'CALAMITY',
                'description' => null,
                'view' => json_encode($view),
                'options' => json_encode($otherOptions),
                'content' => json_encode($otherContent),
                'inputs' => json_encode($calamityInputs),
                'tables' => json_encode([]),
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
            [
                'code' => 'DOC-0005',
                'constituent_type_id' => 2,
                'name' => 'LIVE-IN PARTNER',
                'description' => null,
                'view' => json_encode($view),
                'options' => json_encode($otherOptions),
                'content' => json_encode($otherContent),
                'inputs' => json_encode($partnerInputs),
                'tables' => json_encode([]),
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
            [
                'code' => 'DOC-0006',
                'constituent_type_id' => 2,
                'name' => 'ELECTRIC',
                'description' => null,
                'view' => json_encode($view),
                'options' => json_encode($otherOptions),
                'content' => json_encode($otherContent),
                'inputs' => json_encode($electricWaterInputs),
                'tables' => json_encode([]),
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
            [
                'code' => 'DOC-0007',
                'constituent_type_id' => 2,
                'name' => 'WATER',
                'description' => null,
                'view' => json_encode($view),
                'options' => json_encode($otherOptions),
                'content' => json_encode($otherContent),
                'inputs' => json_encode($electricWaterInputs),
                'tables' => json_encode([]),
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
            [
                'code' => 'DOC-0008',
                'constituent_type_id' => 2,
                'name' => 'VEHICLE',
                'description' => null,
                'view' => json_encode($view),
                'options' => json_encode($otherOptions),
                'content' => json_encode($otherContent),
                'inputs' => json_encode($clearanceInputs),
                'tables' => json_encode([]),
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
            [
                'code' => 'DOC-0009',
                'constituent_type_id' => 2,
                'name' => 'BOAT',
                'description' => null,
                'view' => json_encode($view),
                'options' => json_encode($otherOptions),
                'content' => json_encode($otherContent),
                'inputs' => json_encode($clearanceInputs),
                'tables' => json_encode([]),
                'enabled' => 1,
                'created_at' => now(),
                'created_by' => 1
            ],
        ]);

        $codes = [];

        for($i = 1; $i<=9; $i++):
            $codes[$i] = Str::random(12);
        endfor;

        DB::table('slugs')->insert([
            [
                'slug_type' => 'App\\Models\\DocumentType',
                'slug_id' => 1,
                'full' => $codes[1] . '-clearance-document-type',
                'name' => 'clearance-document-type',
                'code' => $codes[1],
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'slug_type' => 'App\\Models\\DocumentType',
                'slug_id' => 2,
                'full' => $codes[2] . '-indigency-document-type',
                'name' => 'indigency-document-type',
                'code' => $codes[2],
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'slug_type' => 'App\\Models\\DocumentType',
                'slug_id' => 3,
                'full' => $codes[3] . '-residency-document-type',
                'name' => 'residency-document-type',
                'code' => $codes[3],
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'slug_type' => 'App\\Models\\DocumentType',
                'slug_id' => 4,
                'full' => $codes[4] . '-calamity-document-type',
                'name' => 'calamity-document-type',
                'code' => $codes[4],
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'slug_type' => 'App\\Models\\DocumentType',
                'slug_id' => 5,
                'full' => $codes[5] . '-live-in-partner-document-type',
                'name' => 'live-in-partner-document-type',
                'code' => $codes[5],
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'slug_type' => 'App\\Models\\DocumentType',
                'slug_id' => 6,
                'full' => $codes[6] . '-electric-document-type',
                'name' => 'electric-document-type',
                'code' => $codes[6],
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'slug_type' => 'App\\Models\\DocumentType',
                'slug_id' => 7,
                'full' => $codes[7] . '-water-document-type',
                'name' => 'water-document-type',
                'code' => $codes[7],
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'slug_type' => 'App\\Models\\DocumentType',
                'slug_id' => 8,
                'full' => $codes[8] . '-vehicle-document-type',
                'name' => 'vehicle-document-type',
                'code' => $codes[8],
                'created_at' => now(),
                'created_by' => 1,
            ],
            [
                'slug_type' => 'App\\Models\\DocumentType',
                'slug_id' => 9,
                'full' => $codes[9] . '-boat-document-type',
                'name' => 'boat-document-type',
                'code' => $codes[9],
                'created_at' => now(),
                'created_by' => 1,
            ],
        ]);
    }
}
