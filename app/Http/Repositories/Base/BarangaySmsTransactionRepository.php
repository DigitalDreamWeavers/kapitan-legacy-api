<?php

namespace App\Http\Repositories\Base;

use Illuminate\Support\Facades\Auth;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

use App\Models\Slug;
use App\Models\BarangaySmsTransaction;
use App\Models\TransactionYear;

use App\Http\Repositories\Base\SlugRepository;
use App\Http\Repositories\Base\BarangaySmsCreditRepository;
use App\Http\Repositories\Base\BarangaySmsRecipientRepository;
use App\Http\Repositories\Base\BarangayProfileRepository;

use App\Traits\MeSender;

class BarangaySmsTransactionRepository
{
    use MeSender;

    public function __construct()
    {
        $this->slugRepository = new SlugRepository;
        $this->smsCreditRepository = new BarangaySmsCreditRepository;
        $this->profileRepository = new BarangayProfileRepository;
        $this->smsRecipientRepository = new BarangaySmsRecipientRepository;
    }

    public function new($data, $barangay, $mobile = false)
    {
        $transactionYear = TransactionYear::where('is_default', 1)->first();
        
        $smsSetting = $barangay->smsSetting;
        $smsHeaderName = $smsSetting->header_name;
        $smsFooterName = $smsSetting->footer_name;

        if (isset($data['registered_domain']) && $data['registered_domain'] == 2):
            $smsHeaderName = $smsSetting->kabataan_header_name;
            $smsFooterName = $smsSetting->kabataan_footer_name;
        endif;

        $smsMessage = formSmsMessage(
            $data['message'],
            $smsHeaderName,
            $smsFooterName,
            $mobile
        );

        $chargePerSms = $data['sms_type'] == 1
            ? ($smsSetting->credit_per_regular_sms ?: .30)
            : ($smsSetting->credit_per_branding_sms ?: .50);

        return new BarangaySmsTransaction([
            'code' => self::generateCode($data['transaction_date'], $barangay),
            'transaction_year_id' => $transactionYear->id,
            'amount' => 0.00,
            'message' => $smsMessage,
            'max_char_per_sms' => $smsSetting->max_char_per_sms,
            'credit_per_sent' => computeMessageCreditCharge(
                $smsMessage,
                $chargePerSms,
                $smsSetting->max_char_per_sms
            ),
            'sms_type' => $data['sms_type'],
            'transaction_date' => $data['transaction_date'],
            'transaction_type' => $data['transaction_type'],
            'scheduled_date' => $data['scheduled_date'] ?: null,
            'scheduled_time' => $data['scheduled_time'] ?: null,
            'status' => 1,
            'source' => $data['source'] ?: null,
            'registered_domain' => isset($data['registered_domain']) && $data['registered_domain']
                ? $data['registered_domain']
                : 1,
                
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function newResetPassword($data, $barangay)
    {
        $transactionYear = TransactionYear::where('is_default', 1)->first();
        
        $smsSetting = $barangay->smsSetting;

        $chargePerSms = $data['sms_type'] == 1
            ? ($invoiceSetting->regular_sms ?: .30)
            : ($invoiceSetting->branding_sms ?: .50);

        return new SmsCredit([
            'code' => self::generateCode($data['transaction_date'], $barangay),
            'transaction_year_id' => $transactionYear->id,
            'amount' => 0,
            'message' => $data['message'],
            'sms_type' => $data['sms_type'],
            'transaction_date' => $data['transaction_date'],
            'transaction_type' => $data['transaction_type'],
            'max_char_per_sms' => $smsSetting->max_char_per_sms,
            'credit_per_sent' => computeMessageCreditCharge(
                $data['message'],
                $chargePerSms,
                $smsSetting->max_char_per_sms
            ),
            'scheduled_date' => $data['scheduled_date'] ?: null,
            'scheduled_time' => $data['scheduled_time'] ?: null,
            'status' => 1,
            'source' => $data['source'] ?: null,
            'created_by' => Auth::id() ?: 1
        ]);
    }

    public function storeAndSend($barangay, $mobileNumber, $message, $source, $barangayPosition)
    {
        $newSmsTransaction = $barangay->smsTransactions()->save(
            self::new([
                'message' => $message,
                'sms_type' => 2,
                'transaction_date' => now()->format('Y-m-d'),
                'transaction_type' => 1,
                'scheduled_date' => null,
                'scheduled_time' => null,
                'source' => $source,
                'registered_domain' => $barangayPosition == 6
                    ? 2
                    : 1,
            ], $barangay)
        );

        $newSmsTransaction->slug()->save(
            $this->slugRepository->new(
                $newSmsTransaction->code . ' SMS Transaction'
            )
        );

        $newSmsRecipient = $newSmsTransaction->smsRecipients()->save(
            $this->smsRecipientRepository->new([
                'mobile_number' => $mobileNumber,
                'message' => $newSmsTransaction->message,
            ])
        );

        if ($barangayPosition == 6):
            self::sendKabataanSmsTransaction($newSmsTransaction);
        else:
            self::sendSmsTransaction($newSmsTransaction);
        endif;
    }

    public function sendSmsTransaction($smsTransaction, $source = NULL)
    {
        $recipients = $smsTransaction->smsRecipients()->where('status', 1)->get();

        $barangay = $smsTransaction->profile;

        $smsSetting = $barangay->smsSetting;

        $sentMobileNumbers = [];
        $failedMobileNumbers = [];

        $creditBalance = $barangay->sms_credit;

        $totalCreditBalance = $creditBalance + $smsSetting->credit_threshold;

        $totalCreditCharge = 0;

        foreach($recipients as $recipient):

            if(mobileNumberValidator($recipient->mobile_number)):

                if(!in_array($recipient->mobile_number, $sentMobileNumbers)):

                    if ($totalCreditBalance >= $smsTransaction->credit_per_sent):

                        $response = $this->fireSmsToRecipient(
                            $recipient,
                            $smsSetting->branding_api_url,
                            $smsSetting->branding_api_code,
                        );
    
                        if ($response['statusCode'] == 200 && strpos($response['response'], 'successfully') !== false):
    
                            $recipient->update([
                                'status' => 2,
                                'sent_at' => now(),
                                'failure_message' => null,
                                'updated_by' => 1
                            ]);
    
                            $sentMobileNumbers[] = $recipient->mobile_number;

                            $totalCreditBalance -= $smsTransaction->credit_per_sent;
    
                        else:

                            if ($source == 'LOGIN OTP'):

                                $response = $this->fireDiafaanOtp(
                                    $recipient->mobile_number,
                                    $recipient->message,
                                );

                                $recipient->update([
                                    'status' => 2,
                                    'sent_at' => now(),
                                    'failure_message' => null,
                                    'updated_by' => 1
                                ]);
        
                                $sentMobileNumbers[] = $recipient->mobile_number;
    
                                $totalCreditBalance -= $smsTransaction->credit_per_sent;

                            else:

                                $recipient->update([
                                    'status' => 3,
                                    'failure_message' => 'Failure to send SMS.',
                                    'updated_by' => 1
                                ]);
        
                                $failedMobileNumbers[] = $recipient->mobile_number;

                            endif;
    
                            
                            
                        endif;

                    else:
                        $recipient->update([
                            'status' => 3,
                            'failure_message' => 'Insufficient credit balance.',
                            'updated_by' => 1
                        ]);
        
                        $failedMobileNumbers[] = $recipient->mobile_number;

                    endif;
                else:

                    $recipient->update([
                        'status' => 3,
                        'failure_message' => 'Duplicate mobile number',
                        'updated_by' => 1
                    ]);
    
                    $failedMobileNumbers[] = $recipient->mobile_number;

                endif;

            else:

                $recipient->update([
                    'status' => 3,
                    'failure_message' => 'Invalid format of mobile number',
                    'updated_by' => 1
                ]);

                $failedMobileNumbers[] = $recipient->mobile_number;
            endif;

        endforeach;

        $this->computeTransactionAmount($smsTransaction);

        $this->approveTransactionStatus($smsTransaction);

        $this->smsCreditRepository->newTransaction($barangay, $smsTransaction);

        $this->profileRepository->refreshCreditAmount($barangay);

        $log = new Logger('barangay_sms_transactions_logs');
        $log->pushHandler(new StreamHandler(storage_path('logs/barangay_sms_transactions_logs.log')), Logger::INFO);
        $log->info('barangay_sms_transactions_logs', [
            'api_url' => $smsSetting->branding_api_url,
            'api_key' => $smsSetting->branding_api_code,
            'code' => $smsTransaction->code,
            'message' => $smsTransaction->message,
            'sent_mobile_numbers' => count($sentMobileNumbers),
            'failed_mobile_numbers' => count($failedMobileNumbers),
        ]);
    }

    public function sendKabataanSmsTransaction($smsTransaction, $source = NULL)
    {
        $recipients = $smsTransaction->smsRecipients()->where('status', 1)->get();

        $barangay = $smsTransaction->profile;

        $smsSetting = $barangay->smsSetting;

        $sentMobileNumbers = [];
        $failedMobileNumbers = [];

        $creditBalance = $barangay->sms_credit;

        $totalCreditBalance = $creditBalance + $smsSetting->credit_threshold;

        $totalCreditCharge = 0;

        foreach($recipients as $recipient):

            if(mobileNumberValidator($recipient->mobile_number)):

                if(!in_array($recipient->mobile_number, $sentMobileNumbers)):

                    if ($totalCreditBalance >= $smsTransaction->credit_per_sent):

                        $response = $this->fireSmsToRecipient(
                            $recipient,
                            $smsSetting->kabataan_api_url,
                            $smsSetting->kabataan_api_code,
                        );
    
                        if ($response['statusCode'] == 200 && strpos($response['response'], 'successfully') !== false):
    
                            $recipient->update([
                                'status' => 2,
                                'sent_at' => now(),
                                'failure_message' => null,
                                'updated_by' => 1
                            ]);
    
                            $sentMobileNumbers[] = $recipient->mobile_number;

                            $totalCreditBalance -= $smsTransaction->credit_per_sent;
    
                        else:

                            if ($source == 'LOGIN OTP'):

                                $response = $this->fireDiafaanOtp(
                                    $recipient->mobile_number,
                                    $recipient->message,
                                );

                                $recipient->update([
                                    'status' => 2,
                                    'sent_at' => now(),
                                    'failure_message' => null,
                                    'updated_by' => 1
                                ]);
        
                                $sentMobileNumbers[] = $recipient->mobile_number;
    
                                $totalCreditBalance -= $smsTransaction->credit_per_sent;

                            else:

                                $recipient->update([
                                    'status' => 3,
                                    'failure_message' => 'Failure to send SMS.',
                                    'updated_by' => 1
                                ]);
        
                                $failedMobileNumbers[] = $recipient->mobile_number;

                            endif;
    
                            
                            
                        endif;

                    else:
                        $recipient->update([
                            'status' => 3,
                            'failure_message' => 'Insufficient credit balance.',
                            'updated_by' => 1
                        ]);
        
                        $failedMobileNumbers[] = $recipient->mobile_number;

                    endif;
                else:

                    $recipient->update([
                        'status' => 3,
                        'failure_message' => 'Duplicate mobile number',
                        'updated_by' => 1
                    ]);
    
                    $failedMobileNumbers[] = $recipient->mobile_number;

                endif;

            else:

                $recipient->update([
                    'status' => 3,
                    'failure_message' => 'Invalid format of mobile number',
                    'updated_by' => 1
                ]);

                $failedMobileNumbers[] = $recipient->mobile_number;
            endif;

        endforeach;

        $this->computeTransactionAmount($smsTransaction);

        $this->approveTransactionStatus($smsTransaction);

        $this->smsCreditRepository->newTransaction($barangay, $smsTransaction);

        $this->profileRepository->refreshCreditAmount($barangay);

        $log = new Logger('barangay_sms_transactions_logs');
        $log->pushHandler(new StreamHandler(storage_path('logs/barangay_sms_transactions_logs.log')), Logger::INFO);
        $log->info('barangay_sms_transactions_logs', [
            'api_url' => $smsSetting->kabataan_api_url,
            'api_key' => $smsSetting->kabataan_api_code,
            'code' => $smsTransaction->code,
            'message' => $smsTransaction->message,
            'sent_mobile_numbers' => count($sentMobileNumbers),
            'failed_mobile_numbers' => count($failedMobileNumbers),
        ]);
    }

    public function sendSmsRecipient($recipient)
    {
        $smsTransaction = $recipient->smsTransaction;

        $barangay = $smsTransaction->profile;

        $smsSetting = $barangay->smsSetting;

        $sentMobileNumbers = [];
        $failedMobileNumbers = [];

        $creditBalance = $barangay->sms_credit;

        $totalCreditBalance = $creditBalance + $smsSetting->credit_threshold;

        $totalCreditCharge = 0;

        if(mobileNumberValidator($recipient->mobile_number)):

            if(!in_array($recipient->mobile_number, $sentMobileNumbers)):

                if ($totalCreditBalance >= $smsTransaction->credit_per_sent):

                    $response = $this->fireSmsToRecipient(
                        $recipient,
                        $smsSetting->branding_api_url,
                        $smsSetting->branding_api_code,
                    );
    
                    if ($response['statusCode'] == 200 && strpos($response['response'], 'successfully') !== false):
    
                        $recipient->update([
                            'status' => 2,
                            'sent_at' => now(),
                            'failure_message' => null,
                            'updated_by' => 1
                        ]);
    
                        $sentMobileNumbers[] = $recipient->mobile_number;

                        $totalCreditBalance -= $smsTransaction->credit_per_sent;
    
                    else:
    
                        $recipient->update([
                            'status' => 3,
                            'failure_message' => 'Failure to send SMS.',
                            'updated_by' => 1
                        ]);
    
                        $failedMobileNumbers[] = $recipient->mobile_number;
                        
                    endif;

                else:
                    $recipient->update([
                        'status' => 3,
                        'failure_message' => 'Insufficient credit balance.',
                        'updated_by' => 1
                    ]);
    
                    $failedMobileNumbers[] = $recipient->mobile_number;
                endif;
            
                
            else:

                $recipient->update([
                    'status' => 3,
                    'failure_message' => 'Duplicate mobile number',
                    'updated_by' => 1
                ]);

                $failedMobileNumbers[] = $recipient->mobile_number;

            endif;

        else:

            $recipient->update([
                'status' => 3,
                'failure_message' => 'Invalid format of mobile number',
                'updated_by' => 1
            ]);

            $failedMobileNumbers[] = $recipient->mobile_number;
        endif;

        $this->computeTransactionAmount($smsTransaction);

        $this->smsCreditRepository->newRecipient($barangay, $recipient);

        $this->profileRepository->refreshCreditAmount($barangay);

        $log = new Logger('barangay_sms_transactions_logs');
        $log->pushHandler(new StreamHandler(storage_path('logs/barangay_sms_transactions_logs.log')), Logger::INFO);
        $log->info('barangay_sms_transactions_logs', [
            'api_url' => $smsSetting->branding_api_url,
            'api_key' => $smsSetting->branding_api_code,
            'code' => $smsTransaction->code,
            'message' => $smsTransaction->message,
            'sent_mobile_numbers' => count($sentMobileNumbers),
            'failed_mobile_numbers' => count($failedMobileNumbers),
        ]);
    }

    public function sendKabataanSmsRecipient($recipient)
    {
        $smsTransaction = $recipient->smsTransaction;

        $barangay = $smsTransaction->profile;

        $smsSetting = $barangay->smsSetting;

        $sentMobileNumbers = [];
        $failedMobileNumbers = [];

        $creditBalance = $barangay->sms_credit;

        $totalCreditBalance = $creditBalance + $smsSetting->credit_threshold;

        $totalCreditCharge = 0;

        if(mobileNumberValidator($recipient->mobile_number)):

            if(!in_array($recipient->mobile_number, $sentMobileNumbers)):

                if ($totalCreditBalance >= $smsTransaction->credit_per_sent):

                    $response = $this->fireSmsToRecipient(
                        $recipient,
                        $smsSetting->kabataan_api_url,
                        $smsSetting->kabataan_api_code,
                    );
    
                    if ($response['statusCode'] == 200 && strpos($response['response'], 'successfully') !== false):
    
                        $recipient->update([
                            'status' => 2,
                            'sent_at' => now(),
                            'failure_message' => null,
                            'updated_by' => 1
                        ]);
    
                        $sentMobileNumbers[] = $recipient->mobile_number;

                        $totalCreditBalance -= $smsTransaction->credit_per_sent;
    
                    else:
    
                        $recipient->update([
                            'status' => 3,
                            'failure_message' => 'Failure to send SMS.',
                            'updated_by' => 1
                        ]);
    
                        $failedMobileNumbers[] = $recipient->mobile_number;
                        
                    endif;

                else:
                    $recipient->update([
                        'status' => 3,
                        'failure_message' => 'Insufficient credit balance.',
                        'updated_by' => 1
                    ]);
    
                    $failedMobileNumbers[] = $recipient->mobile_number;
                endif;
            
                
            else:

                $recipient->update([
                    'status' => 3,
                    'failure_message' => 'Duplicate mobile number',
                    'updated_by' => 1
                ]);

                $failedMobileNumbers[] = $recipient->mobile_number;

            endif;

        else:

            $recipient->update([
                'status' => 3,
                'failure_message' => 'Invalid format of mobile number',
                'updated_by' => 1
            ]);

            $failedMobileNumbers[] = $recipient->mobile_number;
        endif;

        $this->computeTransactionAmount($smsTransaction);

        $this->smsCreditRepository->newRecipient($barangay, $recipient);

        $this->profileRepository->refreshCreditAmount($barangay);

        $log = new Logger('barangay_sms_transactions_logs');
        $log->pushHandler(new StreamHandler(storage_path('logs/barangay_sms_transactions_logs.log')), Logger::INFO);
        $log->info('barangay_sms_transactions_logs', [
            'api_url' => $smsSetting->kabataan_api_url,
            'api_key' => $smsSetting->kabataan_api_code,
            'code' => $smsTransaction->code,
            'message' => $smsTransaction->message,
            'sent_mobile_numbers' => count($sentMobileNumbers),
            'failed_mobile_numbers' => count($failedMobileNumbers),
        ]);
    }

    public function generateCode($date, $barangay)
    {
        $smsTransaction = $barangay->smsTransactions()->whereYear('transaction_date', $date)->latest()->first();

        $smsTransactionCode = 'SMSTRNSCT-';
        $smsTransactionCode .= customDateFormat($date, 'MMYYYY') . leadingZeros($barangay->id) . '-';
        $smsTransactionCode .= self::formSmsTransactionCount($smsTransaction);

        return $smsTransactionCode;
    }

    public function formSmsTransactionCount($smsTransaction)
    {
        if (!$smsTransaction) return leadingZeros(1, $strType = 's', $padChar = 0, $padLength = 3);

        $smsTransactionCode = $smsTransaction->code;

        $arrSmsTransactionCode = explode('-', $smsTransactionCode);

        $currentSmsTransactionCode = (int) $arrSmsTransactionCode[2];

        return leadingZeros($currentSmsTransactionCode+1, $strType = 's', $padChar = 0, $padLength = 3);
    }

    public function computeTransactionAmount($smsTransaction)
    {
        $recipientsCount = $smsTransaction->smsRecipients()->where('status', 2)->count();

        $totalCreditAmount = $recipientsCount * $smsTransaction->credit_per_sent;

        $smsTransaction->update([
            'amount' => $totalCreditAmount,
            'updated_by' => 1
        ]);
    }

    public function computeCreditPerSent($smsTransaction)
    {
        $barangay = $smsTransaction->profile;
        $smsSetting = $barangay->smsSetting;

        $chargePerSms = $smsTransaction->sms_type == 1
            ? ($smsSetting->credit_per_regular_sms ?: .30)
            : ($smsSetting->credit_per_branding_sms ?: .50);

        $creditPerSent = computeMessageCreditCharge(
            $smsTransaction->message,
            $chargePerSms,
            $smsSetting->max_char_per_sms
        );

        $smsTransaction->update([
            'credit_per_sent' => $creditPerSent,
            'updated_by' => Auth::id() ?: 1
        ]);
    }

    public function approveTransactionStatus($smsTransaction)
    {
        $smsTransaction->update([
            'status' => 2,
            'updated_by' => 1
        ]);
    }

    public function isRecipientRelated($smsTransaction, $recipientId)
    {
        $checking = $smsTransaction->smsRecipients()->where('id', $recipientId)->first();

        if (!$checking) return abort(404, 'SMS recipient is not related to SMS credit.');

        return $checking;
    }
}
?>