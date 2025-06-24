<?php

    Route::get('barangays', 'BarangayController@index')->name('admin-barangays.index');

    Route::group([
        'prefix' => 'barangay',
    ], function()
    {
        Route::get('provinces', 'BarangayController@provincesOptions')->name('admin-barangays.index');

        Route::get('cities', 'BarangayController@citiesOptions')->name('admin-barangays.index');
        
        Route::get('barangays', 'BarangayController@barangaysOptions')->name('admin-barangays.index');
        
        Route::get('positions', 'BarangayController@positionsOptions')->name('admin-barangays.index');
        
        Route::get('accounts/{barangayCode}', 'BarangayController@accountsOptions')->name('admin-barangays.index');

        Route::get('officials/{barangayCode}', 'BarangayController@officialsOptions')->name('admin-barangays.index');

        Route::get('case-members/{barangayCode}', 'BarangayController@caseMembersOptions')->name('admin-barangays.index');

        Route::get('case-officers/{barangayCode}', 'BarangayController@caseOfficersOptions')->name('admin-barangays.index');

        Route::post('', 'BarangayController@store')->name('admin-barangays.store');

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('', 'BarangayController@show')->name('admin-barangays.index');

            Route::get('edit', 'BarangayController@edit')->name('admin-barangays.index');

            Route::put('', 'BarangayController@update')->name('admin-barangays.update');

            Route::put('barangay-logo', 'BarangayController@updateBarangayLogo')->name('admin-barangays.update');

            Route::put('city-logo', 'BarangayController@updateCityLogo')->name('admin-barangays.update');

            Route::put('kabataan-logo', 'BarangayController@updateKabataanLogo')->name('admin-barangays.update');

            Route::put('server', 'BarangayController@updateServerCapacity')->name('admin-barangays.update');

            Route::put('status', 'BarangayController@updateStatus')->name('admin-barangays.update');

            Route::delete('', 'BarangayController@destroy')->name('admin-barangays.destroy');

            Route::get('officials', 'BarangayController@showOfficials')->name('admin-barangays.index');

            Route::put('officials/arrange', 'BarangayController@arrangeOfficials')->name('admin-barangays.update');

            Route::group([
                'prefix' => 'official'
            ], function()
            {
                Route::get('{id}', 'BarangayController@showOfficial')->name('admin-barangays.index');

                Route::post('', 'BarangayController@storeOfficial')->name('admin-barangays.store');

                Route::put('{id}', 'BarangayController@updateOfficial')->name('admin-barangays.index');

                Route::put('{id}/photo', 'BarangayController@updateOfficialPhoto')->name('admin-barangays.update');

                Route::put('{id}/signature', 'BarangayController@updateOfficialSignature')->name('admin-barangays.update');

                Route::delete('{id}', 'BarangayController@destroyOfficial')->name('admin-barangays.destroy');
            });

            Route::get('accounts', 'BarangayController@showAccounts')->name('admin-barangays.index');

            Route::group([
                'prefix' => 'account'
            ], function()
            {
                Route::get('modules', 'BarangayController@modulesOptions')->name('admin-barangays.index');

                Route::post('', 'BarangayController@storeAccount')->name('admin-barangays.store');

                Route::put('{id}', 'BarangayController@updateAccount')->name('admin-barangays.index');

                Route::put('{id}/permission', 'BarangayController@updateAccountPermission')->name('admin-barangays.update');

                Route::put('{id}/photo', 'BarangayController@updateAccountPhoto')->name('admin-barangays.update');

                Route::delete('{id}', 'BarangayController@destroyAccount')->name('admin-barangays.destroy');
            });

            Route::group([
                'prefix' => 'case/setting'
            ], function()
            {
                Route::get('', 'BarangayController@showCaseSetting')->name('admin-barangays.index');

                Route::put('', 'BarangayController@updateCaseSetting')->name('admin-barangays.update');

                Route::put('prefix', 'BarangayController@updateCaseSettingPrefix')->name('admin-barangays.update');

                Route::put('border', 'BarangayController@updateCaseSettingBorder')->name('admin-barangays.update');

                Route::put('mediator', 'BarangayController@updateCaseSettingMediator')->name('admin-barangays.update');

                Route::put('conciliator', 'BarangayController@updateCaseSettingConciliator')->name('admin-barangays.update');

                Route::put('cba', 'BarangayController@updateCaseSettingCba')->name('admin-barangays.update');

                Route::put('report', 'BarangayController@updateCaseSettingReport')->name('admin-barangays.update');
            });

            Route::group([
                'prefix' => 'sms/setting'
            ], function()
            {
                Route::get('', 'BarangayController@showSmsSetting')->name('admin-barangays.index');

                Route::put('', 'BarangayController@updateSmsSetting')->name('admin-barangays.update');
            });

            Route::get('sms/credits', 'BarangayController@showSmsCredits')->name('admin-barangays.index');

            Route::group([
                'prefix' => 'sms/credit'
            ], function()
            {   
                Route::post('', 'BarangayController@storeSmsCredit')->name('admin-barangays.store');

                Route::put('{id}', 'BarangayController@updateSmsCredit')->name('admin-barangays.update');

                Route::put('{id}', 'BarangayController@destroySmsCredit')->name('admin-barangays.destroy');
            });

            Route::group([
                'prefix' => 'kabataan/sms/credit'
            ], function()
            {   
                Route::post('', 'BarangayController@storeKabataanSmsCredit')->name('admin-barangays.store');

                Route::put('{id}', 'BarangayController@updateKabataanSmsCredit')->name('admin-barangays.update');

                Route::put('{id}', 'BarangayController@destroyKabataanSmsCredit')->name('admin-barangays.destroy');
            });

            Route::group([
                'prefix' => 'invoice/setting'
            ], function()
            {
                Route::get('', 'BarangayController@showInvoiceSetting')->name('admin-barangays.index');

                Route::put('', 'BarangayController@updateInvoiceSetting')->name('admin-barangays.update');
            });

            Route::group([
                'prefix' => 'login/setting'
            ], function()
            {
                Route::get('', 'BarangayController@showLoginSetting')->name('admin-barangays.index');

                Route::put('', 'BarangayController@updateLoginSetting')->name('admin-barangays.update');
            });

            Route::group([
                'prefix' => 'data/setting'
            ], function()
            {
                Route::get('', 'BarangayController@showDataSetting')->name('admin-barangays.index');

                Route::put('', 'BarangayController@updateDataSetting')->name('admin-barangays.update');
            });

            Route::get('activities', 'BarangayController@showActivities')->name('admin-barangays.index');

            Route::get('summary/constituents', 'BarangayController@showSummaryOfConstituents')->name('admin-barangays.index');

            Route::get('summary/server', 'BarangayController@showSummaryOfServer')->name('admin-barangays.index');

            Route::get('summary/billings', 'BarangayController@showSummaryOfBilling')->name('admin-barangays.index');

            Route::get('summary/sms/credits', 'BarangayController@showSummaryOfSmsCredits')->name('admin-barangays.index');

            Route::get('summary/kabataan/sms/credits', 'BarangayController@showSummaryOfKabataanSmsCredits')->name('admin-barangays.index');

            Route::post('import/mambog/residents', 'BarangayController@importMambogResidents')->name('admin-barangays.store');

        });
    });

?>