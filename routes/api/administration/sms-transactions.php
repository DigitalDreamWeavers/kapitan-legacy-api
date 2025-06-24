<?php

    Route::get('sms-transactions', 'SmsTransactionController@index')->name('admin-sms-transactions.index');

    Route::group([
        'prefix' => 'sms-transaction',
    ], function()
    {

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('', 'SmsTransactionController@show')->name('admin-sms-transactions.index');

            Route::put('message', 'SmsTransactionController@updateMessage')->name('admin-sms-transactions.update');

            Route::put('status/pending', 'SmsTransactionController@updateStatusPending')->name('admin-sms-transactions.update');

            Route::put('status/approve', 'SmsTransactionController@updateStatusApprove')->name('admin-sms-transactions.update');

            Route::put('status/cancel', 'SmsTransactionController@updateStatusCancel')->name('admin-sms-transactions.update');

            Route::put('send', 'SmsTransactionController@send')->name('admin-sms-transactions.update');

            Route::delete('', 'SmsTransactionController@destroy')->name('admin-sms-transactions.destroy');

            Route::get('recipients', 'SmsTransactionController@showSmsRecipients')->name('admin-sms-transactions.index');

            Route::group([
                'prefix' => 'recipient/{recipientId}'
            ], function()
            {
                Route::put('', 'SmsTransactionController@updateSmsRecipient')->name('admin-sms-transactions.update');

                Route::put('send', 'SmsTransactionController@sendSmsRecipient')->name('admin-sms-transactions.update');

                Route::delete('', 'SmsTransactionController@destroySmsRecipient')->name('admin-sms-transactions.destroy');
            });

        });
    });

?>