<?php

namespace App\Exports\Resident;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ResidentExport implements FromArray, WithTitle, ShouldAutoSize, WithEvents
{
    public function __construct($request, $residents)
    {
        $this->request = $request;

        $this->residents = $residents;

        $this->requestedFields = explode(',', $request->input('fields'));

        $this->rowCount = count($this->requestedFields);

        $this->letters = ['A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z'];

        $this->availableFields = [];
    }

    public function title(): string
    {
        return 'RESIDENTS';
    }

    public function registerEvents(): array
    {
    
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->mergeCells('A1:'.$this->letters[$this->rowCount-1].'1');
                $event->sheet->mergeCells('A3:'.$this->letters[$this->rowCount-1].'3');
                $event->sheet->mergeCells('A4:'.$this->letters[$this->rowCount-1].'4');
                // $event->sheet->mergeCells('A6:H6');
                // $event->sheet->mergeCells('A7:H7');

                $event->sheet->getStyle('A1:'.$this->letters[$this->rowCount-1].'1')->applyFromArray([
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                    'font' => [
                        'size' => 16,
                        'bold' => true,
                        'color' => ['argb' => '228CDB'],
                    ]
                ]);

                $event->sheet->getStyle('A3:'.$this->letters[$this->rowCount-1].'3')->applyFromArray([
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                    'font' => [
                        'size' => 14,
                        'bold' => true,
                        'underline' => true,
                    ]
                ]);

                $event->sheet->getStyle('A4:'.$this->letters[$this->rowCount-1].'4')->applyFromArray([
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                    'font' => [
                        'bold' => true,
                        'italic' => true,
                    ]
                ]);

                $event->sheet->getStyle('A6:'.$this->letters[$this->rowCount-1].'6')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'borders' => [
                        'bottom' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ]
                    ],
                ]);

            },
        ];
    }

    public function array(): array
    {
        $data = [
            [
                'BARANGAY COMPREHENSIVE MANAGEMENT PLATFORM (BCMP)'
            ],
            [''],
            [
                'RESIDENTS REPORT'
            ],
            [
                'Data downloaded as of ' . now()->format('M d, Y h:iA')
            ],
            [''],
        ];

        $residentModel = new \App\Models\Resident;

        $this->availableFields = $residentModel->reportFieldOptions;

        $setFields = [
            'DATE REGISTERED',
            'FULL NAME'
        ];

        foreach($this->requestedFields as $field):

            if(array_key_exists($field, $this->availableFields)):

                $setFields[] = $this->availableFields[$field]['name'];

            endif;

        endforeach;

        $data[] = $setFields;

        

        foreach($this->residents as $resident):

            $setRows = [
                (new \Carbon\Carbon($resident->date_registered))->format('d-M-Y'),
                $resident->fullName()
            ];

            foreach($this->requestedFields as $field):

                if(array_key_exists($field, $this->availableFields)):

                    if ($field == 'gender'):
                        $value = $resident->genders[$resident->gender];
                    elseif ($field == 'barangay_purok_id'):
                        $value = $resident->barangay_purok_id
                            ? $resident->purok->name
                            : '';
                    elseif ($field == 'barangay_street_id'):
                        $value = $resident->barangay_street_id
                            ? $resident->street->name
                            : '';
                    elseif ($field == 'civil_status'):
                        $value = $resident->civil_status
                            ? $resident->civilStatuses[$resident->civil_status]
                            : '';
                    elseif ($field == 'is_household'):
                        $value = $resident->is_household ? 'YES' : 'NO';
                    elseif ($field == 'primary_education'):
                        $value = $resident->primary_school 
                            ? $resident->primary_school . ' (' . $resident->primary_year_graduated . ')'
                            : 'N/A';
                    elseif ($field == 'secondary_education'):
                        $value = $resident->secondary_school
                            ? $resident->secondary_school . ' (' . $resident->secondary_year_graduated . ')'
                            : 'N/A';
                    elseif ($field == 'tertiary_education'):
                        $value = $resident->tertiary_school
                            ? $resident->tertiary_school . ' - ' . $resident->tertiary_course . ' (' . $resident->tertiary_year_graduated . ')'
                            : 'N/A';
                    elseif ($field == 'tertiary_education'):
                        $value = $resident->other_school
                            ? $resident->other_school . ' - ' . $resident->other_course . ' (' . $resident->other_year_graduated . ')'
                            : 'N/A';
                    elseif ($field == 'age'):
                        $value = \Carbon\Carbon::parse($resident->date_of_birth)->age;
                    else:
                        $value = $resident->{$this->availableFields[$field]['field']};
                    endif;

                    if(is_object($value)):

                        $setRows[] = $value->name;
                        
                    else:
                        $setRows[] = $value;
                    endif;
    
                endif;

            endforeach;

            $data[] = $setRows;

        endforeach;

        return $data;
    }
}
