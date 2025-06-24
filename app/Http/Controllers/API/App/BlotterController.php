<?php

namespace App\Http\Controllers\API\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Slug;
use App\Models\Activity;
use App\Models\BarangayBlotter;
use App\Models\BarangayProfile;

use App\Http\Repositories\App\BlotterRepository as Repository;

use App\Http\Requests\App\Blotter\StoreRequest;
use App\Http\Requests\App\Blotter\UpdateRequest;

class BlotterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth.permission');

        $this->repository = new Repository;
    }

    public function index(Request $request)
    {
        $accountTypeId = Auth::user()->account->account_type_id;
        
        if($accountTypeId == 2):

            $user = Auth::user();

            $barangay = $user->barangay();

            $barangayAccount = $user->account->barangayAccount;

            $dataSetting = $barangay->dataSetting;

            $request->merge([
                'blotters-related' => true,
            ]);

            $model = new BarangayBlotter;

            return $model->where('barangay_profile_id', $barangay->id)
                        ->where(function($q) use ($request)
                        {
                            if($request->has('search') && $request->get('search')):
                                $q->where('case_no', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_last_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_first_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_group_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_last_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_first_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_group_name', 'LIKE', '%'.$request->get('search').'%');
                            endif;
                        })
                        ->where(function($q) use ($request)
                        {
                            if($request->has('range') && $request->get('range')['blotterDate']):
                                $dates = explode(',', $request->get('range')['blotterDate']);

                                $q->whereDate('blotter_date', $dates[0])
                                    ->orWhereDate('blotter_date', $dates[1])
                                    ->orWhereBetween('blotter_date', [$dates[0], $dates[1]]);
                            endif;
                        })
                        ->where(function($q) use ($barangayAccount, $dataSetting)
                        {
                            
                            if ($barangayAccount->barangay_position_id == 6):
                                
                                if ($dataSetting->kabataan_merge_blotters_kapitan):
                                    $q->whereIn('registered_domain', [1,2]);
                                else:
                                    $q->where('registered_domain', 2);
                                endif;

                            else:

                                if ($dataSetting->kapitan_merge_blotters_kabataan):
                                    $q->whereIn('registered_domain', [1,2]);
                                else:
                                    $q->where('registered_domain', 1);
                                endif;
                                
                            endif;
                        })
                        ->orderBy('blotter_date', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        else:

            $request->merge([
                'blotters-related' => true,
            ]);

            $model = new BarangayBlotter;

            return $model->where(function($q) use ($request)
                        {
                            if($request->has('search') && $request->get('search')):
                                $q->where('case_no', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_last_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_first_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('complainant_group_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_last_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_first_name', 'LIKE', '%'.$request->get('search').'%')
                                    ->orWhere('respondent_group_name', 'LIKE', '%'.$request->get('search').'%');
                            endif;
                        })
                        ->where(function($q) use ($request)
                        {
                            if($request->has('range') && $request->get('range')['blotterDate']):
                                $dates = explode(',', $request->get('range')['blotterDate']);

                                $q->whereDate('blotter_date', $dates[0])
                                    ->orWhereDate('blotter_date', $dates[1])
                                    ->orWhereBetween('blotter_date', [$dates[0], $dates[1]]);
                            endif;
                        })
                        ->orderBy('blotter_date', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        endif;
    }

    public function store(Request $request, StoreRequest $formRequest)
    {
        $request->merge([
            'blotters-related' => true,
        ]);

        return $this->repository->store($formRequest);
    }

    public function show(Request $request, $code)
    {
        $request->merge([
            'blotters-related' => true,
        ]);

        return $this->repository->show($request, $code);
    }

    public function edit(Request $request, $code)
    {
        $request->merge([
            'blotters-related' => true,
        ]);

        return $this->repository->edit($request, $code);
    }

    public function showContact(Request $request, $code)
    {
        $request->merge([
            'blotters-sms-related' => true
        ]);

        return $this->repository->showContact($request, $code);
    }

    public function update(Request $request, UpdateRequest $formRequest, $code)
    {
        $request->merge([
            'blotters-related' => true,
        ]);

        return $this->repository->update($formRequest, $code);
    }

    public function destroy(Request $request, $code)
    {
        $request->merge([
            'blotter-deletion' => true,
        ]);

        return $this->repository->destroy($request, $code);
    }

    public function showActivities(Request $request, $code)
    {
        $module = Slug::findCodeOrDie($code);

        $filters = [
            'activityType' => 'App\\Models\\BarangayBlotter',
            'activityId' => $module->slug_id
        ];

        $sorts = [
            'created' => 'desc'
        ];

        $request->merge([
            'blotters-related' => true,
            'filter' => $this->handleQueries('filter', $request, $filters),
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);

        $model = new Activity;

        return $model->build();
    }

    public function printConsolidatedReport(Request $request)
    {
        ini_set('max_execution_time', 500);

        $dates = $this->queryDates($request);

        return $this->repository->printConsolidatedReport($request, $dates);
    }

    public function barangaysOptions(Request $request)
    {
        $sorts = [
            'barangayName' => 'asc'
        ];

        $request->merge([
            'blotter-options' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
            'all' => true
        ]);

        $model = new BarangayProfile;

        return $model->build();
    }

    public function showBarangayOption(Request $request, $barangayCode)
    {
        $barangaySlug = Slug::findCodeOrDie($barangayCode);

        $barangay = $barangaySlug->slug;

        return $barangay->toArrayBlotterOptions();
    }
}
