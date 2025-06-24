<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublicRequest\BarangayScheduleRequest;
use App\Models\Barangay;
use Illuminate\Http\Request;

use App\Models\Slug;
use App\Models\BarangayDocument;
use App\Models\Account;
use App\Models\UserVerification;
use App\Models\BarangaySmsTransaction;
use App\Models\BarangaySmsRecipient;
use App\Models\Resident;
use App\Models\BarangayDocumentSchedule;


use App\Http\Requests\PublicRequest\ContactRequest;
use App\Http\Requests\PublicRequest\ForgotPasswordRequest;
use App\Http\Requests\PublicRequest\ValidatePasswordRequest;

use App\Http\Repositories\Base\UserVerificationRepository;
use App\Http\Repositories\Base\BarangayProfileRepository;
use App\Http\Repositories\Base\BarangaySmsTransactionRepository;
use App\Http\Repositories\Base\BarangaySmsRecipientRepository;
use App\Http\Repositories\Base\BarangaySmsSettingRepository;
use App\Http\Repositories\Base\SystemSettingRepository;
use App\Http\Repositories\Base\SlugRepository;

use App\Traits\MeSender;

class PublicController extends Controller
{
    use MeSender;

    public function __construct()
    {
        $this->userVerificationRepository = new UserVerificationRepository;
        $this->profileRepository = new BarangayProfileRepository;
        $this->smsTransactionRepository = new BarangaySmsTransactionRepository;
        $this->smsRecipientRepository = new BarangaySmsRecipientRepository;
        $this->smsSettingRepository = new BarangaySmsSettingRepository;
        $this->systemSettingRepository = new SystemSettingRepository;
        $this->slugRepository = new SlugRepository;
    }

    public function viewDocument(Request $request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        if ($model->slug_type != 'App\\Models\\BarangayDocument')
            return abort(404, 'Invalid document code.');


        $document = $model->slug;

        return $document->toArrayPublicDocumentRelated();
    }

    public function viewIdentification(Request $request, $code)
    {
        $model = Slug::findCodeOrDie($code);

        if ($model->slug_type != 'App\\Models\\BarangayIdentification')
            return abort(404, 'Invalid ID code.');


        $identification = $model->slug;

        return $identification->toArrayPublicDocumentRelated();
    }

    public function contact(Request $request, ContactRequest $formRequest)
    {
        $this->fireMail(
            env('MAIL_RECEIVER'),
            'contact.index',
            'Inquiry from Kapitan PH',
            [
                'fullname' => $request->input('fullname'),
                'email' => $request->input('email'),
                'contact' => $request->input('contact'),
                'message' => $request->input('message')
            ]
        );

        return response([
            'message' => 'Inquiry has been sent!',
        ], 200);
    }

    public function forgotPassword(Request $request, ForgotPasswordRequest $formRequest)
    {
        $request->merge([
            'public-forgot-password-related' => true
        ]);

        $account = Account::where('mobile_number', $formRequest->input('mobile_number'))
                            ->where('account_type_id', 2)
                            ->first();

        $barangay = $account->barangayAccount->profile;

        $user = $account->user;

        $this->systemSettingRepository->serviceStatus();

        $this->profileRepository->barangaySmsServiceStatus($barangay);

        $userVerification = $user->verifications()->latest()->first();

        if (!$userVerification):

            $userVerification = $user->verifications()->save(
                $this->userVerificationRepository->new([
                    'action' => 'forgot-password',
                ])
            );
        endif;

        $message = "Hi " . $account->full_name . "," . PHP_EOL;
        $message .= "You reset code is " . $userVerification->code . '.';

        $newSmsTransaction = $barangay->smsTransactions()->save(
            $this->smsTransactionRepository->new([
                'message' => $message,
                'sms_type' => 2,
                'transaction_date' => now()->format('Y-m-d'),
                'transaction_type' => 1,
                'scheduled_date' => now()->format('Y-m-d'),
                'scheduled_time' => now()->format('H:i:s'),
                'source' => 'RESET PASSWORD'
            ], $barangay)
        );

        $newSmsTransaction->slug()->save(
            $this->slugRepository->new(
                $newSmsTransaction->code . ' SMS Transaction'
            )
        );

        $newSmsRecipient = $newSmsTransaction->smsRecipients()->save(
            $this->smsRecipientRepository->new([
                'mobile_number' => $request->input('mobile_number'),
                'message' => $newSmsTransaction->message,
            ])
        );

        $this->smsTransactionRepository->sendSmsTransaction($newSmsTransaction);

        $updatedTransaction = BarangaySmsTransaction::find($newSmsTransaction->id);
        $updatedRecipient = BarangaySmsRecipient::find($newSmsRecipient->id);

        if ($updatedRecipient->status == 2):
            return response([
                'full_name' => $account->full_name,
                'token' => $userVerification->token,
                'mobile_number' => $account->mobile_number
            ], 200);
        endif;

        return abort(403, 'Your reset code was not sent due to some reason. Kindly contact your System Provider to confirm.');
    }

    public function resetPassword(Request $request, ValidatePasswordRequest $formRequest)
    {
        $request->merge([
            'public-forgot-password-related' => true
        ]);

        $verification = UserVerification::where('token', $formRequest->input('token'))->first();

        if (!$verification) return abort(403, 'Token not found.');

        if ($verification->code != $formRequest->input('code'))
            return response([
                'errors' => [
                    'code' => ['Code is not valid.']
                ]
            ], 422);

        $user = $verification->user;

        $newpass = $formRequest->input('password');

        $user->update([
            'password' => bcrypt($newpass),
            'updated_by' => 1
        ]);

        $verification->update([
            'token' => 'DELETED',
            'updated_by' => 1,
            'deleted_at' => now(),
        ]);

        return response([
            'message' => 'Your password is now reset. You may now sign in your new password.'
        ], 200);
    }

    public function membershipResidents(Request $request)
    {
        $sorts = [
            'dateRegistered' => 'desc',
        ];

        $request->merge([
            'public-membership-residents-related' => true,
            'sort' => $this->handleQueries('sort', $request, $sorts),
        ]);


        $model = new Resident;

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
                        })
                        ->where(function($q) use ($request)
                        {
                            if($request->has('filter') && $request->get('filter')['brgyId']):
                                $q->where('barangay_id', $request->get('filter')['brgyId']);
                            endif;
                        })
                        ->orderBy('date_registered', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
    }

    public function membershipResident(Request $request, $residentCode)
    {
        $model = Slug::findCodeOrDie($residentCode);

        $resident = $model->slug;

        return $resident->toArrayPublicMembershipResidentsRelated();
    }


    public function barangaySchedule(BarangayScheduleRequest $request){
        $data = $request->validated();
        $created = BarangayDocumentSchedule::create($data);

        $account = Account::where('id', '434')
        ->where('account_type_id', 2)
        ->first();

        $barangay = $account->barangayAccount->profile;

        $user = $account->user;

        $this->systemSettingRepository->serviceStatus();

        $this->profileRepository->barangaySmsServiceStatus($barangay);


        $message = "Hi " . $data['first_name'] . "," . PHP_EOL;
        $message .= "We Already Received the Document that you requested! Please come on the date that you requested! Thank you";

        $newSmsTransaction = $barangay->smsTransactions()->save(
            $this->smsTransactionRepository->new([
                'message' => $message,
                'sms_type' => 2,
                'transaction_date' => now()->format('Y-m-d'),
                'transaction_type' => 1,
                'scheduled_date' => now()->format('Y-m-d'),
                'scheduled_time' => now()->format('H:i:s'),
                'source' => 'DOCUMENT-REQUESTED'
            ], $barangay)
        );

        $newSmsTransaction->slug()->save(
            $this->slugRepository->new(
                $newSmsTransaction->code . ' SMS Transaction'
            )
        );

        $newSmsRecipient = $newSmsTransaction->smsRecipients()->save(
            $this->smsRecipientRepository->new([
                'mobile_number' => $data['contact_no'],
                'message' => $newSmsTransaction->message,
            ])
        );

        $this->smsTransactionRepository->sendSmsTransaction($newSmsTransaction);

        $updatedTransaction = BarangaySmsTransaction::find($newSmsTransaction->id);
        $updatedRecipient = BarangaySmsRecipient::find($newSmsRecipient->id);

        if ($updatedRecipient->status == 2):
            return response('Successfully Booked!',200);
        endif;

        return abort(403, "We already Received your request document but we didnt sent the sms due to have failure please put the correct number thank you!");

    }
}
