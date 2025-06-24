<?php

namespace App\Models;

use App\Models\Model;

use App\Observers\BarangayProfileObserver as Observer;

class BarangayProfile extends Model
{
    use Observer;

    public $searchFields = [
        'barangayName' => 'barangay:name',
        'cityName' => 'city:name',
        'provinceName' => 'province:name',
    ];

    public $filterFields = [
        'status' => ':status',
        'smsStatus' => 'smsSetting:sms_status',
        'otpStatus' => 'smsSetting:otp_status',
    ];

    public $sortFields = [
        'created' => ':created_at',
        'barangayName' => ':barangay_name',
        'status' => ':status',
    ];

    public $rangeFields = [];

    public function slug()
    {
        return $this->morphOne('App\Models\Slug', 'slug');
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

    public function activities()
    {
        return $this->morphMany('App\Models\Activity', 'module');
    }

    public function accounts()
    {
        return $this->hasMany('App\Models\BarangayAccount');
    }

    public function officials()
    {
        return $this->hasMany('App\Models\BarangayOfficial');
    }

    public function templates()
    {
        return $this->hasMany('App\Models\BarangayTemplate');
    }

    public function caseTemplates()
    {
        return $this->hasMany('App\Models\BarangayCaseTemplate');
    }

    public function identificationTemplates()
    {
        return $this->hasMany('App\Models\BarangayIdentificationTemplate');
    }

    public function puroks()
    {
        return $this->hasMany('App\Models\BarangayPurok');
    }

    public function streets()
    {
        return $this->hasMany('App\Models\BarangayStreet');
    }

    public function businessTypes()
    {
        return $this->hasMany('App\Models\BarangayBusinessType');
    }

    public function documents()
    {
        return $this->hasMany('App\Models\BarangayDocument');
    }

    public function identifications()
    {
        return $this->hasMany('App\Models\BarangayIdentification');
    }

    public function cases()
    {
        return $this->hasMany('App\Models\BarangayCase');
    }

    public function caseSetting()
    {
        return $this->hasOne('App\Models\BarangayCaseSetting');
    }

    public function caseMembers()
    {
        return $this->hasMany('App\Models\BarangayCaseMember');
    }

    public function caseOfficers()
    {
        return $this->hasMany('App\Models\BarangayCaseOfficer');
    }

    public function smsSetting()
    {
        return $this->hasOne('App\Models\BarangaySmsSetting');
    }

    public function invoiceSetting()
    {
        return $this->hasOne('App\Models\BarangayInvoiceSetting');
    }

    public function loginSetting()
    {
        return $this->hasOne('App\Models\BarangayLoginSetting');
    }

    public function dataSetting()
    {
        return $this->hasOne('App\Models\BarangayDataSetting');
    }

    public function blotters()
    {
        return $this->hasMany('App\Models\BarangayBlotter');
    }

    public function residents()
    {
        return $this->hasMany('App\Models\Resident', 'barangay_id', 'barangay_id');
    }

    public function establishments()
    {
        return $this->hasMany('App\Models\Establishment', 'barangay_id', 'barangay_id');
    }

    public function buildings()
    {
        return $this->hasMany('App\Models\Building', 'barangay_id', 'barangay_id');
    }

    public function invoices()
    {
        return $this->hasMany('App\Models\Invoice');
    }

    public function smsCredits()
    {
        return $this->hasMany('App\Models\BarangaySmsCredit');
    }

    public function smsTransactions()
    {
        return $this->hasMany('App\Models\BarangaySmsTransaction');
    }

    public function attachments()
    {
        return $this->hasMany('App\Models\BarangayAttachment');
    }

    public function officialsShown()
    {
        return $this->officials()->where('show_certificate', 1)
                    ->orderBy('order_no', 'asc')
                    ->get();
    }

    public function totalConsumption()
    {
        return $this->photo_consumption + $this->record_consumption + $this->document_consumption + $this->external_document_consumption;
    }

    public function remainingCapacity()
    {
        return $this->server_capacity - $this->totalConsumption();
    }

    public function lastReplenishSmsCreditRecord()
    {
        return $this->smsCredits()->where('credit_mode', 1)->latest()->first();
    }

    public function lastSmsTransactionRecord()
    {
        return $this->smsTransactions()->latest()->first();
    }

    public function lastReplenishKabataanSmsCreditRecord()
    {
        return $this->smsCredits()->where('credit_mode', 1)->where('registered_domain', 2)->latest()->first();
    }

    public function lastKabataanSmsTransactionRecord()
    {
        return $this->smsTransactions()->where('registered_domain', 2)->latest()->first();
    }

    public function totalInvoicesAmount()
    {
        return $this->invoices()->sum('amount');
    }

    public function totalInvoicesDiscount()
    {
        return $this->invoices()->sum('discount');
    }

    public function totalPayment()
    {
        $amount = 0;

        foreach($this->invoices()->get() as $invoice):

            $amount += $invoice->payments()->where('status', 1)->sum('amount');

        endforeach;

        return $amount;
    }

    public function runningBalance()
    {
        $amount = $this->totalInvoicesAmount();

        $less = $this->totalInvoicesDiscount() + $this->totalPayment();
        
        return $amount - $less;
    }

    public function toArray()
    {
        $arr = [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'kabataan_logo' => $this->kabataan_logo
                ? env('CDN_URL', '') . '/storage/' . $this->kabataan_logo
                : '',
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        if(request()->has('admin-barangays-list-related')):

            $arr['province'] = $this->province;
            $arr['city'] = $this->city;
            $arr['sms_credit'] = $this->sms_credit;
            $arr['remaining_capacity'] = $this->remainingCapacity();
            $arr['running_balance'] = $this->runningBalance();
            // $arr['officials_count'] = $this->officials->count();
            // $arr['residents_count'] = $this->residents->count();
            // $arr['establishments_count'] = $this->establishments->count();
            // $arr['buildings_count'] = $this->buildings->count();
            // $arr['accounts_count'] = $this->accounts->count();


        endif;

        if(request()->has('document-options')):

            $arr['province'] = $this->province;
            $arr['city'] = $this->city;
            $arr['province_name'] = $this->province_name;
            $arr['city_name'] = $this->city_name;
            $arr['barangay_name'] = $this->barangay_name;

        endif;

        if(request()->has('case-options')):

            $arr['province'] = $this->province;
            $arr['city'] = $this->city;
            $arr['province_name'] = $this->province_name;
            $arr['city_name'] = $this->city_name;
            $arr['barangay_name'] = $this->barangay_name;
            $arr['case_setting'] = $this->caseSetting->toArrayCaseOptions();
            $arr['case_setting_prefix'] = $this->caseSetting
                ? $this->caseSetting->case_prefix
                : 'CASE';

        endif;

        if(request()->has('blotter-options')):

            $arr['province'] = $this->province;
            $arr['city'] = $this->city;
            $arr['province_name'] = $this->province_name;
            $arr['city_name'] = $this->city_name;
            $arr['barangay_name'] = $this->barangay_name;

        endif;

        if(request()->has('admin-template-options')):

            $arr['province'] = $this->province;
            $arr['city'] = $this->city;

        endif;

        if(request()->has('admin-case-template-options')):

            $arr['province'] = $this->province;
            $arr['city'] = $this->city;

        endif;

        if(request()->has('admin-invoice-options')):

            $arr['province'] = $this->province;
            $arr['city'] = $this->city;
            $arr['province_name'] = $this->province_name;
            $arr['city_name'] = $this->city_name;
            $arr['barangay_name'] = $this->barangay_name;
            $arr['invoice_no'] = leadingZeros($this->id, $strType = 's', $padChar = 0, $padLength = 3);
            $arr['domain_hosting'] = $this->invoiceSetting->domain_hosting;
            $arr['virtual_storage'] = $this->invoiceSetting->virtual_storage;
            $arr['branding_sms'] = $this->invoiceSetting->branding_sms;
            $arr['regular_sms'] = $this->invoiceSetting->regular_sms;
            $arr['show_left_representative'] = $this->invoiceSetting->show_left_representative;
            $arr['left_representative_name'] = $this->invoiceSetting->left_representative_name;
            $arr['left_representative_position'] = $this->invoiceSetting->left_representative_position;
            $arr['show_right_representative'] = $this->invoiceSetting->show_right_representative;
            $arr['right_representative_name'] = $this->invoiceSetting->right_representative_name;
            $arr['right_representative_position'] = $this->invoiceSetting->right_representative_position;

        endif;

        if(request()->has('admin-id-template-options')):

            $arr['province'] = $this->province;
            $arr['city'] = $this->city;

        endif;

        
        if(request()->has('admin-dashboard-barangays-server-related')):
            $arr['province'] = $this->province;
            $arr['city'] = $this->city;
            $arr['server_capacity'] = $this->server_capacity;
            $arr['total_consumption'] = $this->totalConsumption();
            $arr['remaining_capacity'] = $this->remainingCapacity();
            $arr['photo_consumption'] = $this->photo_consumption;
            $arr['record_consumption'] = $this->record_consumption;
            $arr['document_consumption'] = $this->document_consumption;
            $arr['external_document_consumption'] = $this->external_document_consumption;
            $arr['last_consumption_updated_at'] = $this->last_consumption_updated_at;

        endif;

        if(
            request()->has('resident-barangays-filters') ||
            request()->has('establishment-barangays-filters') ||
            request()->has('building-barangays-filters')
        ):
            $arr['barangay_id'] = $this->barangay_id;
            $arr['city_name'] = $this->city_name;
        endif;

        if(
            request()->has('document-barangays-filters') ||
            request()->has('case-barangays-filters') || 
            request()->has('admin-case-template-filters')
        ):
            $arr['city_name'] = $this->city_name;
            $arr['province_name'] = $this->province_name;
        endif;

        return $arr;
    }

    public function toArrayEdit()
    {
        return [
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
            'start_term' => $this->start_term,
            'end_term' => $this->end_term,
            'address' => $this->address,
            'contact_no' => $this->contact_no,
            'tagline' => $this->tagline
        ];
    }

    public function toArrayMyAccountRelated()
    {
        $setting = \App\Models\SystemSetting::where('is_default', 1)->first();

        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'kabataan_logo' => $this->kabataan_logo
                ? env('CDN_URL', '') . '/storage/' . $this->kabataan_logo
                : '',
            'status' => $this->status,
            'sms_credit' => $this->sms_credit,
            'sms_setting' => [
                'max_char' => $this->smsSetting->max_char_per_sms,
                'credit_per_sent' => $this->smsSetting->credit_per_branding_sms,
                'header_name' => $this->smsSetting->header_name,
                'footer_name' => $this->smsSetting->footer_name,
                'sms_status' => $this->smsSetting->sms_status,
                'sms_service_status' => $setting->sms_service,

            ],
        ];
    }

    public function toArrayMyKabataanAccountRelated()
    {
        $setting = \App\Models\SystemSetting::where('is_default', 1)->first();

        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'kabataan_logo' => $this->kabataan_logo
                ? env('CDN_URL', '') . '/storage/' . $this->kabataan_logo
                : '',
            'status' => $this->status,
            'sms_credit' => $this->sms_credit,
            'sms_setting' => [
                'max_char' => $this->smsSetting->max_char_per_sms,
                'credit_per_sent' => $this->smsSetting->credit_per_branding_sms,
                'header_name' => $this->smsSetting->kabataan_header_name,
                'footer_name' => $this->smsSetting->kabataan_footer_name,
                'sms_status' => $this->smsSetting->kabataan_sms_status,
                'sms_service_status' => $setting->sms_service,

            ],
        ];
    }

    public function toArrayView()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'kabataan_logo' => $this->kabataan_logo
                ? env('CDN_URL', '') . '/storage/' . $this->kabataan_logo
                : '',
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
            'start_term' => $this->start_term,
            'end_term' => $this->end_term,
            'address' => $this->address,
            'contact_no' => $this->contact_no,
            'tagline' => $this->tagline,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'sms_credit' => $this->sms_credit,
            // 'last_sms_contract' => $this->lastSmsContractRecord(),
            // 'last_sms_credit' => $this->lastSmsCreditRecord(),
        ];
    }

    public function toArrayMyBarangayRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'kabataan_logo' => $this->kabataan_logo
                ? env('CDN_URL', '') . '/storage/' . $this->kabataan_logo
                : '',
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
            'start_term' => $this->start_term,
            'end_term' => $this->end_term,
            'address' => $this->address,
            'contact_no' => $this->contact_no,
            'tagline' => $this->tagline,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
            'officials_count' => $this->officials->count(),
            'residents_count' => $this->residents->count(),
            'establishments_count' => $this->establishments->count(),
            'buildings_count' => $this->buildings->count(),
        ];
    }

    public function toArrayAdminTemplatesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
        ];
    }

    public function toArrayAdminIDTemplatesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString(),
        ];
    }

    public function toArrayDocumentOptions()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'province' => $this->province,
            'city' => $this->city,
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
            'start_term' => $this->start_term,
            'end_term' => $this->end_term,
            'tagline' => $this->tagline,
            'address' => $this->address,
            'contact_no' => $this->contact_no,
        ];
    }

    public function toArrayDocumentsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'province' => $this->province,
            'city' => $this->city,
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
        ];
    }

    public function toArrayDocumentViewRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'province' => $this->province,
            'city' => $this->city,
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
            'start_term' => $this->start_term,
            'end_term' => $this->end_term,
            'tagline' => $this->tagline,
            'address' => $this->address,
            'contact_no' => $this->contact_no,
            'officials' => $this->officialsShown(),
        ];
    }

    public function toArrayPublicDocumentRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'province' => $this->province,
            'city' => $this->city,
        ];
    }

    public function toArrayResidentsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
        ];
    }

    public function toArrayEstablishmentsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
        ];
    }

    public function toArrayBuildingsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'province' => $this->province,
            'city' => $this->city,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
        ];
    }

    public function toArrayResidentCheckingRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code
        ];
    }

    public function toArrayCasesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'province' => $this->province,
            'city' => $this->city,
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
        ];
    }

    public function toArrayCaseOptions()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'province' => $this->province,
            'city' => $this->city,
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
            'case_setting_prefix' => $this->caseSetting
                ? $this->caseSetting->case_prefix
                : 'CASE',
            'case_setting' => $this->caseSetting->toArrayCaseOptions(),
        ];
    }

    public function toArrayBlottersRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'province' => $this->province,
            'city' => $this->city,
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
        ];
    }

    public function toArrayBlotterOptions()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'province' => $this->province,
            'city' => $this->city,
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
        ];
    }

    public function toArrayAdminInvoicesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'province' => $this->province,
            'city' => $this->city,
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
            'domain_hosting' => $this->invoiceSetting->domain_hosting,
            'virtual_storage' => $this->invoiceSetting->virtual_storage,
            'branding_sms' => $this->invoiceSetting->branding_sms,
            'regular_sms' => $this->invoiceSetting->regular_sms,
        ];
    }

    public function toArrayAdminInvoiceOptions()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'province' => $this->province,
            'city' => $this->city,
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
            'invoice_no' => leadingZeros($this->id, $strType = 's', $padChar = 0, $padLength = 3),
            'domain_hosting' => $this->invoiceSetting->domain_hosting,
            'virtual_storage' => $this->invoiceSetting->virtual_storage,
            'branding_sms' => $this->invoiceSetting->branding_sms,
            'regular_sms' => $this->invoiceSetting->regular_sms,
        ];
    }

    public function toArrayMyBarangayBillingsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'barangay_logo' => $this->barangay_logo
                ? env('CDN_URL', '') . '/storage/' . $this->barangay_logo
                : '',
            'city_logo' => $this->city_logo
                ? env('CDN_URL', '') . '/storage/' . $this->city_logo
                : '',
            'province' => $this->province,
            'city' => $this->city,
            'province_name' => $this->province_name,
            'city_name' => $this->city_name,
            'barangay_name' => $this->barangay_name,
        ];
    }

    public function toArrayAdminDashboardInvoicesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'province' => $this->province,
            'city' => $this->city,
        ];
    }

    public function toArrayAdminSmsTransactionsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'province' => $this->province,
            'city' => $this->city,
        ];
    }

    public function toArrayMyBarangaySmsTransactionsRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'province' => $this->province,
            'city' => $this->city,
        ];
    }

    public function toArrayAdminCaseTemplatesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'province' => $this->province,
            'city' => $this->city,
        ];
    }

    public function toArrayMyBarangayCaseTemplatesRelated()
    {
        return [
            'slug' => $this->slug,
            'code' => $this->code,
            'barangay' => $this->barangay,
            'province' => $this->province,
            'city' => $this->city,
        ];
    }
}
