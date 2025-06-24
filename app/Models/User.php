<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Laravel\Passport\HasApiTokens;

use App\Traits\QueryBuilder;
use App\Traits\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable, HasApiTokens, QueryBuilder, SoftDeletes;

    protected $fillable = [
        'username', 'password', 'locked', 'code'
    ];

    protected $hidden = [
        'password'
    ];

    public function findForPassport($username) 
	{
        return $this->where('username', $username)->first();
    }

    public function account()
    {
        return $this->hasOne('App\Models\Account');
    }

    public function barangay()
    {
        return $this->account->barangayAccount->profile;
    }

    public function barangayAccountsCreator()
    {
        return $this->hasMany('App\Models\BarangayAccount', 'created_by', 'id');
    }

    public function barangayOfficialsCreator()
    {
        return $this->hasMany('App\Models\BarangayOfficial', 'created_by', 'id');
    }

    public function residentsCreator()
    {
        return $this->hasMany('App\Models\Resident', 'created_by', 'id');
    }

    public function establishmentsCreator()
    {
        return $this->hasMany('App\Models\Establishment', 'created_by', 'id');
    }

    public function buildingsCreator()
    {
        return $this->hasMany('App\Models\Building', 'created_by', 'id');
    }

    public function verifications()
    {
        return $this->hasMany('App\Models\UserVerification');
    }

    public function pins()
    {
        return $this->hasMany('App\Models\UserPin');
    }

    public function toArray()
    {
        $arr = [
            'code' => $this->code,
            'username' => $this->username,
            'locked' => $this->locked,
            'pin' => $this->pin,
        ];

        if(false):
            $arr['account'] = $this->account;
        endif;

        return $arr;
    }
}
