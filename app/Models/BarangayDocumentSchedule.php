<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangayDocumentSchedule extends Model
{

    protected $guarded = [];
    public $searchFields = [
        'firstName' => ':first_name',
        'middleName' => ':middle_name',
        'lastName' => ':last_name',

    ];

    public $filterFields = [
        'gender' => ':gender',
        'isAccepted' => ':civil_status',
    ];
    public $genders = [
        1 => 'MALE',
        2 => 'FEMALE'
    ];


    public $rangeFields = [
        'dateRequested' => ':date_requested'
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function barangayProfile()
    {
        return $this->belongsTo('App\Models\BarangayProfile', 'barangay_id', 'barangay_id');
    }

    public function province()
    {
        return $this->belongsTo('App\Models\Province', 'province_id', 'prov_code');
    }

    public function city()
    {
        return $this->belongsTo('App\Models\City', 'city_id', 'city_code');
    }

    public function barangay()
    {
        return $this->belongsTo('App\Models\Barangay', 'barangay_id');
    }

    public function purok()
    {
        return $this->belongsTo('App\Models\BarangayPurok', 'barangay_purok_id');
    }

    public function street()
    {
        return $this->belongsTo('App\Models\BarangayStreet', 'barangay_street_id');
    }

    public function fullName($format = 'L, F M')
    {
        switch($format):

            case 'L, F M':
                return $this->last_name . ', ' . $this->first_name . ($this->middle_name ? ' ' . $this->middle_name : '');
                break;

            case 'F M L':
                return $this->first_name . ' ' . ($this->middle_name ? $this->middle_name .' ' : '') . $this->last_name;
                break;

            case 'L, F MI':
                return $this->last_name . ', ' . $this->first_name . ($this->middle_name ? (' ' . $this->middle_name[0] .'.') : '');
                break;

            default:
                return $this->last_name . ', ' . $this->first_name . ($this->middle_name ? ' ' . $this->middle_name : '');
                break;
        endswitch;
    }

    public function age()
    {
        return (new \Carbon\Carbon($this->date_of_birth))->age;
    }

}
