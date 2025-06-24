<?php

    Route::group([
        'prefix' => 'my-barangay',
    ], function()
    {
        Route::get('', 'MyBarangayController@index')->name('my-barangay-profile.index');

        Route::get('address', 'MyBarangayController@showAddress')->name('my-barangay-profile.index');

        Route::put('', 'MyBarangayController@update')->name('my-barangay-profile.update');

        Route::put('barangay-logo', 'MyBarangayController@updateBarangayLogo')->name('my-barangay-profile.update');

        Route::put('city-logo', 'MyBarangayController@updateCityLogo')->name('my-barangay-profile.update');

        Route::put('kabataan-logo', 'MyBarangayController@updateKabataanLogo')->name('my-barangay-profile.update');

        Route::get('positions', 'MyBarangayController@positionsOptions')->name('my-barangay-profile.index');
        
        Route::get('officials', 'MyBarangayController@officialsOptions')->name('my-barangay-profile.index');
        
        Route::get('case-members', 'MyBarangayController@caseMembersOptions')->name('my-barangay-profile.index');
        
        Route::get('case-officers', 'MyBarangayController@caseOfficersOptions')->name('my-barangay-profile.index');

        Route::get('case-types', 'MyBarangayController@caseTypesOptions')->name('my-barangay-profile.index');

        Route::get('summary/constituents', 'MyBarangayController@showSummaryOfConstituents')->name('my-barangay-profile.index');

        Route::get('summary/documents', 'MyBarangayController@showSummaryOfDocuments')->name('my-barangay-profile.index');

        Route::get('summary/storage', 'MyBarangayController@showSummaryOfStorage')->name('my-barangay-profile.index');

        Route::get('summary/server', 'MyBarangayController@showSummaryOfServer')->name('my-barangay-profile.index');

        Route::get('billings/unpaid', 'MyBarangayController@showUnpaidBillings')->name('my-barangay-profile.index');


        Route::get('officials', 'MyBarangayController@showOfficials')->name('my-barangay-officials.index');

        Route::put('officials/arrange', 'MyBarangayController@arrangeOfficials')->name('my-barangay-officials.update');

        Route::group([
            'prefix' => 'official'
        ], function()
        {
            Route::get('{id}', 'MyBarangayController@showOfficial')->name('my-barangay-officials.index');

            Route::post('', 'MyBarangayController@storeOfficial')->name('my-barangay-officials.store');

            Route::put('{id}', 'MyBarangayController@updateOfficial')->name('my-barangay-officials.update');

            Route::put('{id}/photo', 'MyBarangayController@updateOfficialPhoto')->name('my-barangay-officials.update');

            Route::put('{id}/signature', 'MyBarangayController@updateOfficialSignature')->name('my-barangay-officials.update');

            Route::delete('{id}', 'MyBarangayController@destroyOfficial')->name('my-barangay-officials.destroy');
        });



        Route::get('accounts', 'MyBarangayController@showAccounts')->name('my-barangay-accounts.index');

        Route::group([
            'prefix' => 'account'
        ], function()
        {
            Route::get('modules', 'MyBarangayController@modulesOptions')->name('my-barangay-accounts.index');

            Route::post('', 'MyBarangayController@storeAccount')->name('my-barangay-accounts.store');

            Route::put('{id}', 'MyBarangayController@updateAccount')->name('my-barangay-accounts.update');

            Route::put('{id}/photo', 'MyBarangayController@updateAccountPhoto')->name('my-barangay-accounts.update');

            Route::put('{id}/permission', 'MyBarangayController@updateAccountPermission')->name('my-barangay-accounts.update');

            Route::delete('{id}', 'MyBarangayController@destroyAccount')->name('my-barangay-accounts.destroy');
        });

        Route::get('case-members', 'MyBarangayController@showCaseMembers')->name('my-barangay-case-members.index');

        Route::put('case-members/arrange', 'MyBarangayController@arrangeCaseMembers')->name('my-barangay-case-members.update');

        Route::group([
            'prefix' => 'case-member'
        ], function()
        {
            Route::get('{id}', 'MyBarangayController@showCaseMember')->name('my-barangay-case-members.index');

            Route::post('', 'MyBarangayController@storeCaseMember')->name('my-barangay-case-members.store');

            Route::put('{id}', 'MyBarangayController@updateCaseMember')->name('my-barangay-case-members.update');

            Route::put('{id}/status', 'MyBarangayController@updateCaseMemberStatus')->name('my-barangay-case-members.update');

            Route::delete('{id}', 'MyBarangayController@destroyCaseMember')->name('my-barangay-case-members.destroy');
        });

        Route::get('case-officers', 'MyBarangayController@showCaseOfficers')->name('my-barangay-case-officers.index');

        Route::put('case-officers/arrange', 'MyBarangayController@arrangeCaseOfficers')->name('my-barangay-case-officers.update');

        Route::group([
            'prefix' => 'case-officer'
        ], function()
        {
            Route::get('{id}', 'MyBarangayController@showCaseOfficer')->name('my-barangay-case-officers.index');

            Route::post('', 'MyBarangayController@storeCaseOfficer')->name('my-barangay-case-officers.store');

            Route::put('{id}', 'MyBarangayController@updateCaseOfficer')->name('my-barangay-case-officers.update');

            Route::put('{id}/status', 'MyBarangayController@updateCaseOfficerStatus')->name('my-barangay-case-officers.update');

            Route::delete('{id}', 'MyBarangayController@destroyCaseOfficer')->name('my-barangay-case-officers.destroy');
        });


        Route::get('templates', 'MyBarangayController@showTemplates')->name('my-barangay-document-templates.index');

        Route::group([
            'prefix' => 'template'
        ], function()
        {
            Route::get('document-types', 'MyBarangayController@documentTypesOptions')->name('my-barangay-document-templates.index');
            
            Route::get('accounts', 'MyBarangayController@accountsOptions')->name('my-barangay-document-templates.index');

            Route::get('officials', 'MyBarangayController@officialsOptions')->name('my-barangay-document-templates.index');

            Route::post('', 'MyBarangayController@storeTemplate')->name('my-barangay-document-templates.store');

            Route::group([
                'prefix' => '{code}'
            ], function()
            {
                Route::get('', 'MyBarangayController@showTemplate')->name('my-barangay-document-templates.index');

                Route::get('edit', 'MyBarangayController@editTemplate')->name('my-barangay-document-templates.index');

                Route::put('', 'MyBarangayController@updateTemplate')->name('my-barangay-document-templates.update');

                Route::put('border', 'MyBarangayController@updateTemplateBorder')->name('my-barangay-document-templates.update');

                Route::put('left-signature', 'MyBarangayController@updateTemplateLeftSignature')->name('my-barangay-document-templates.update');

                Route::put('right-signature', 'MyBarangayController@updateTemplateRightSignature')->name('my-barangay-document-templates.update');

                Route::delete('', 'MyBarangayController@destroyTemplate')->name('my-barangay-document-templates.destroy');

                Route::get('activities', 'MyBarangayController@showTemplateActivities')->name('my-barangay-document-templates.index');
            });
        });

        Route::get('case-templates', 'MyBarangayController@showCaseTemplates')->name('my-barangay-case-templates.index');

        Route::group([
            'prefix' => 'case-template'
        ], function()
        {
            Route::post('', 'MyBarangayController@storeCaseTemplate')->name('my-barangay-case-templates.store');

            Route::group([
                'prefix' => '{code}'
            ], function()
            {
                Route::get('', 'MyBarangayController@showCaseTemplate')->name('my-barangay-case-templates.index');

                Route::get('edit', 'MyBarangayController@editCaseTemplate')->name('my-barangay-case-templates.index');

                Route::put('', 'MyBarangayController@updateCaseTemplate')->name('my-barangay-case-templates.update');

                Route::delete('', 'MyBarangayController@destroyCaseTemplate')->name('my-barangay-case-templates.destroy');

                Route::get('activities', 'MyBarangayController@showCaseTemplateActivities')->name('my-barangay-case-templates.index');
            });
        });



        Route::get('puroks', 'MyBarangayController@showPuroks')->name('my-barangay-puroks.index');

        Route::put('puroks/arrange', 'MyBarangayController@arrangePuroks')->name('my-barangay-puroks.update');

        Route::group([
            'prefix' => 'purok'
        ], function()
        {
            Route::get('{id}', 'MyBarangayController@showPurok')->name('my-barangay-puroks.index');

            Route::post('', 'MyBarangayController@storePurok')->name('my-barangay-puroks.store');

            Route::put('{id}', 'MyBarangayController@updatePurok')->name('my-barangay-puroks.update');

            Route::put('{id}/status', 'MyBarangayController@updatePurokStatus')->name('my-barangay-puroks.update');

            Route::delete('{id}', 'MyBarangayController@destroyPurok')->name('my-barangay-puroks.destroy');
        });



        Route::get('streets', 'MyBarangayController@showStreets')->name('my-barangay-streets.index');

        Route::put('streets/arrange', 'MyBarangayController@arrangeStreets')->name('my-barangay-streets.update');

        Route::group([
            'prefix' => 'street'
        ], function()
        {
            Route::get('{id}', 'MyBarangayController@showStreet')->name('my-barangay-streets.index');

            Route::post('', 'MyBarangayController@storeStreet')->name('my-barangay-streets.store');

            Route::put('{id}', 'MyBarangayController@updateStreet')->name('my-barangay-streets.update');

            Route::put('{id}/status', 'MyBarangayController@updateStreetStatus')->name('my-barangay-streets.update');

            Route::delete('{id}', 'MyBarangayController@destroyStreet')->name('my-barangay-streets.destroy');
        });

        

        Route::get('business-types', 'MyBarangayController@showBusinessTypes')->name('my-barangay-business-types.index');

        Route::put('business-types/arrange', 'MyBarangayController@arrangeStreets')->name('my-barangay-business-types.update');

        Route::group([
            'prefix' => 'business-type'
        ], function()
        {
            Route::get('{id}', 'MyBarangayController@showBusinessType')->name('my-barangay-business-types.index');

            Route::post('', 'MyBarangayController@storeBusinessType')->name('my-barangay-business-types.store');

            Route::put('{id}', 'MyBarangayController@updateBusinessType')->name('my-barangay-business-types.update');

            Route::put('{id}/status', 'MyBarangayController@updateBusinessTypeStatus')->name('my-barangay-business-types.update');

            Route::delete('{id}', 'MyBarangayController@destroyBusinessType')->name('my-barangay-business-types.destroy');
        });

        Route::group([
            'prefix' => 'case/setting'
        ], function()
        {
            Route::get('', 'MyBarangayController@showCaseSetting')->name('my-barangay-case-setting.index');

            Route::put('', 'MyBarangayController@updateCaseSetting')->name('my-barangay-case-setting.update');

            Route::put('prefix', 'MyBarangayController@updateCaseSettingPrefix')->name('my-barangay-case-setting.update');

            Route::put('border', 'MyBarangayController@updateCaseSettingBorder')->name('my-barangay-case-setting.update');

            Route::put('mediator', 'MyBarangayController@updateCaseSettingMediator')->name('my-barangay-case-setting.update');

            Route::put('conciliator', 'MyBarangayController@updateCaseSettingConciliator')->name('my-barangay-case-setting.update');

            Route::put('cba', 'MyBarangayController@updateCaseSettingCba')->name('my-barangay-case-setting.update');

            Route::put('report', 'MyBarangayController@updateCaseSettingReport')->name('my-barangay-case-setting.update');
        });

        Route::get('billings', 'MyBarangayController@showBillings')->name('my-barangay-billings.index');

        Route::group([
            'prefix' => 'billing'
        ], function()
        {

            Route::group([
                'prefix' => '{code}'
            ], function()
            {
                Route::get('', 'MyBarangayController@showBilling')->name('my-barangay-billings.index');

                Route::get('inclusions', 'MyBarangayController@showBillingInclusions')->name('my-barangay-billings.index');

                Route::get('attachments', 'MyBarangayController@showBillingAttachments')->name('my-barangay-billings.index');

                Route::post('attachment', 'MyBarangayController@storeBillingAttachment')->name('my-barangay-billings.store');

                Route::delete('attachment/{id}', 'MyBarangayController@destroyBillingAttachment')->name('my-barangay-billings.destroy');

                Route::get('download', 'MyBarangayController@downloadBilling')->name('my-barangay-billings.index');

            });
        });

        Route::post('sms/send', 'MyBarangayController@storeSmsTransaction')->name('my-barangay-sms.store');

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
    });

?>