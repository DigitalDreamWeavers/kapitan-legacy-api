<?php

    Route::get('sms-credits', 'SmsCreditController@index')->name('admin-sms-credits.index');

    Route::group([
        'prefix' => 'sms-credit',
    ], function()
    {

        Route::group([
            'prefix' => '{id}'
        ], function()
        {
            Route::put('status/pending', 'SmsCreditController@updateStatusPending')->name('admin-sms-credits.update');

            Route::put('status/approve', 'SmsCreditController@updateStatusApprove')->name('admin-sms-credits.update');

            Route::put('status/cancel', 'SmsCreditController@updateStatusCancel')->name('admin-sms-credits.update');

            Route::put('send', 'SmsCreditController@sendSmsCredit')->name('admin-sms-credits.update');

            Route::get('transactions', 'SmsCreditController@showSmsTransactions')->name('admin-sms-credits.index');

            Route::group([
                'prefix' => 'transaction/{transactionId}'
            ], function()
            {
                Route::put('failed', 'SmsCreditController@updateFailedSmsTransaction')->name('admin-sms-credits.update');

                Route::delete('', 'SmsCreditController@destroySmsTransaction')->name('admin-sms-credits.destroy');
            });

        });
    });

?>