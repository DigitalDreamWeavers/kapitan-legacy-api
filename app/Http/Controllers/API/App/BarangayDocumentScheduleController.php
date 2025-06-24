<?php

namespace App\Http\Controllers\API\App;

use App\Http\Controllers\Controller;
use App\Models\BarangayDocumentSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



use App\Http\Repositories\App\ResidentRepository as Repository;



class BarangayDocumentScheduleController extends Controller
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
                'document-schedule-related' => true
            ]);

            $model = new BarangayDocumentSchedule;

            return $model->where('barangay_id', $barangay->barangay_id)
                        ->where(function($q) use ($request)
                        {
                            if($request->has('firstName') && $request->get('firstName')):
                                $q->where('first_name', 'LIKE', '%'.$request->get('firstName').'%');
                            endif;

                            if($request->has('middleName') && $request->get('middleName')):
                                $q->where('middle_name', 'LIKE', '%'.$request->get('middleName').'%');
                            endif;

                            if($request->has('lastName') && $request->get('lastName')):
                                $q->where('last_name', 'LIKE', '%'.$request->get('lastName').'%');
                            endif;

                            if($request->has('filter')):

                                if(isset($request->get('filter')['isHousehold'])):
                                    $q->where('gender', $request->get('filter')['gender']);
                                endif;

                                if(isset($request->get('filter')['gender'])):
                                    $q->where('isAccepted', $request->get('filter')['isAccepted']);
                                endif;
                            endif;
                        })
                        ->where(function($q) use ($request)
                        {
                            if($request->has('range') && $request->get('range')['dateRequested']):
                                $dates = explode(',', $request->get('range')['dateRequested']);

                                $q->whereDate('date_requested', $dates[0])
                                    ->orWhereDate('date_requested', $dates[1])
                                    ->orWhereBetween('date_requested', [$dates[0], $dates[1]]);
                            endif;
                        })
                        // ->where(function($q) use ($barangayAccount, $dataSetting)
                        // {

                        //     if ($barangayAccount->barangay_position_id == 6):

                        //         if ($dataSetting->kabataan_merge_residents_kapitan):
                        //             $q->whereIn('registered_domain', [1,2]);
                        //         else:
                        //             $q->where('registered_domain', 2);
                        //         endif;

                        //     else:

                        //         if ($dataSetting->kapitan_merge_residents_kabataan):
                        //             $q->whereIn('registered_domain', [1,2]);
                        //         else:
                        //             $q->where('registered_domain', 1);
                        //         endif;

                        //     endif;
                        // })
                        // ->orderBy('date_requested', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        else:

            $request->merge([
                'document-schedule-related' => true
            ]);

            $model = new BarangayDocumentSchedule;

            return $model->where(function($q) use ($request)
                        {
                            if($request->has('firstName') && $request->get('firstName')):
                                $q->where('first_name', 'LIKE', '%'.$request->get('firstName').'%');
                            endif;

                            if($request->has('middleName') && $request->get('middleName')):
                                $q->where('middle_name', 'LIKE', '%'.$request->get('middleName').'%');
                            endif;

                            if($request->has('lastName') && $request->get('lastName')):
                                $q->where('last_name', 'LIKE', '%'.$request->get('lastName').'%');
                            endif;


                            if($request->has('filter')):

                                if(isset($request->get('filter')['isHousehold'])):
                                    $q->where('gender', $request->get('filter')['gender']);
                                endif;

                                if(isset($request->get('filter')['gender'])):
                                    $q->where('isAccepted', $request->get('filter')['isAccepted']);
                                endif;
                            endif;
                        })
                        ->where(function($q) use ($request)
                        {
                            if($request->has('filter') && $request->get('filter')['brgyId']):
                                $q->where('barangay_id', $request->get('filter')['brgyId']);
                            endif;
                        })
                        ->where(function($q) use ($request)
                        {
                            if($request->has('range') && $request->get('range')['dateRegistered']):
                                $dates = explode(',', $request->get('range')['dateRegistered']);

                                $q->whereDate('date_registered', $dates[0])
                                    ->orWhereDate('date_registered', $dates[1])
                                    ->orWhereBetween('date_registered', [$dates[0], $dates[1]]);
                            endif;
                        })
                        ->orderBy('date_registered', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        endif;
    }

    public function isAccepted(Request $request)
    {

        $accountTypeId = Auth::user()->account->account_type_id;

        if($accountTypeId == 2){
            $data = $request->validate([
                'id' => 'required|exists:barangay_document_schedules,id',
                'is_accepted' => 'required',
            ]);
            \Log::info('Executing isAccepted method', ['data' => $data]);
            $schedule = BarangayDocumentSchedule::find($data['id']);

            if ($schedule) {
                $schedule->update([
                    'isAccepted' => $data['is_accepted']
                ]);

                return response()->json([
                    'message' => 'Record updated successfully',
                    'schedule' => $schedule,
                ]);
            }
        }


        return response()->json([
            'error' => 'Record not found.',
        ], 404);
    }
}
