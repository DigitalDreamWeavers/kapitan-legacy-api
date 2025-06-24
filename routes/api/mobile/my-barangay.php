<?php

    Route::group([
        'prefix' => 'my-barangay/mobile',
    ], function()
    {
        Route::get('summary/constituents', 'MyBarangayController@showSummaryOfConstituents')->name('my-barangay-profile.index');

        Route::put('sms-setting', 'MyBarangayController@updateSmsSetting')->name('my-barangay-sms.update');

        Route::get('sms-transactions', 'MyBarangayController@showSmsTransactions')->name('my-barangay-sms.index');

        Route::group([
            'prefix' => 'sms-transaction/{code}'
        ], function()
        {
            Route::get('', 'MyBarangayController@showSmsCredit')->name('my-barangay-sms.index');

            Route::put('status/cancel', 'MyBarangayController@cancelSmsCredit')->name('my-barangay-sms.update');

            Route::put('message', 'MyBarangayController@updateSmsCreditMessage')->name('my-barangay-sms.update');

            Route::delete('', 'MyBarangayController@destroySmsCredit')->name('my-barangay-sms.destroy');
            
            Route::get('transactions', 'MyBarangayController@showSmsTransactions')->name('my-barangay-sms.index');
        });



        Route::get('sms-transactions', 'MyBarangayController@showSmsTransactions')->name('my-barangay-sms.index');

        Route::group([
            'prefix' => 'sms-transaction',
        ], function()
        {

            Route::group([
                'prefix' => '{code}'
            ], function()
            {
                Route::get('', 'MyBarangayController@showSmsTransaction')->name('my-barangay-sms.index');

                Route::put('message', 'MyBarangayController@updateSmsTransactionMessage')->name('my-barangay-sms.update');

                Route::put('status/cancel', 'MyBarangayController@cancelSmsTransaction')->name('my-barangay-sms.update');

                Route::delete('', 'MyBarangayController@destroySmsTransaction')->name('my-barangay-sms.destroy');


                Route::get('recipients', 'MyBarangayController@showSmsRecipients')->name('my-barangay-sms.index');

                Route::group([
                    'prefix' => 'recipient/{recipientId}'
                ], function()
                {
                    Route::put('', 'MyBarangayController@updateSmsRecipient')->name('my-barangay-sms.update');

                    Route::put('send', 'MyBarangayController@sendSmsRecipient')->name('my-barangay-sms.update');

                    Route::delete('', 'MyBarangayController@destroySmsRecipient')->name('my-barangay-sms.destroy');
                });

            });
        });

        Route::post('sms', 'MyBarangayController@storeSmsTransaction')->name('my-barangay-sms.store');

        Route::get('sms/streets/options', 'MyBarangayController@streetsOptions')->name('my-barangay-sms.index');

        Route::get('sms/puroks/options', 'MyBarangayController@puroksOptions')->name('my-barangay-sms.index');

        Route::post('sms/residents', 'MyBarangayController@showSmsResidents')->name('my-barangay-sms.index');

    });

?>