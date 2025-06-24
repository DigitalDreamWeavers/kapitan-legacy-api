<?php

    Route::get('residents', 'ResidentController@index')->name('app-residents.index');

    Route::get('residents/download', 'ResidentController@download')->name('app-residents.index');

    Route::group([
        'prefix' => 'resident',
    ], function()
    {
        Route::post('check', 'ResidentController@check')->name('app-residents.store');

        Route::post('', 'ResidentController@store')->name('app-residents.store');

        Route::get('provinces', 'ResidentController@provincesOptions')->name('app-residents.index');

        Route::get('cities', 'ResidentController@citiesOptions')->name('app-residents.index');
        
        Route::get('barangays', 'ResidentController@barangaysOptions')->name('app-residents.index');

        Route::get('barangay/puroks', 'ResidentController@puroksOptions')->name('app-residents.index');

        Route::get('barangay/purok/options', 'ResidentController@purokOptions')->name('app-residents.index');

        Route::get('barangay/streets', 'ResidentController@streetsOptions')->name('app-residents.index');

        Route::get('barangay/street/options', 'ResidentController@streetOptions')->name('app-residents.index');

        Route::get('report/field/options', 'ResidentController@reportFieldOptions')->name('app-residents.index');

        Route::get('relationships', 'ResidentController@relationshipsOptions')->name('app-residents.index');

        Route::get('barangay/profiles/filters', 'ResidentController@barangayProfilesFilters')->name('app-residents.index');

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('barangay/id-templates', 'ResidentController@idTemplatesOptions')->name('app-residents.index');

            Route::get('barangay/templates', 'ResidentController@templatesOptions')->name('app-residents.index');

            Route::get('barangay/residents', 'ResidentController@residentsOptions')->name('app-residents.index');

            Route::get('', 'ResidentController@show')->name('app-residents.index');

            Route::get('edit', 'ResidentController@edit')->name('app-residents.index');

            Route::put('', 'ResidentController@update')->name('app-residents.update');
            
            Route::put('photo', 'ResidentController@updatePhoto')->name('app-residents.update');

            Route::put('thumbmark/left', 'ResidentController@updateLeftThumbmark')->name('app-residents.update');

            Route::put('thumbmark/right', 'ResidentController@updateRightThumbmark')->name('app-residents.update');

            Route::get('profile', 'ResidentController@showProfile')->name('app-residents.index');

            Route::get('contact', 'ResidentController@showContact')->name('app-residents.index');

            Route::delete('', 'ResidentController@destroy')->name('app-residents.destroy');

            Route::get('documents', 'ResidentController@showDocuments')->name('app-residents.index');

            Route::get('identification/store', 'ResidentController@storeIdentification')->name('app-residents.index');
            
            Route::get('identification/{idCode}/download', 'ResidentController@downloadIdentification')->name('app-residents.index');

            Route::get('relatives', 'ResidentController@showRelatives')->name('app-residents.index');

            Route::put('relatives/arrange', 'ResidentController@arrangeRelatives')->name('app-residents.index');

            Route::post('relative', 'ResidentController@storeRelative')->name('app-residents.store');

            Route::delete('relative/{id}', 'ResidentController@destroyRelative')->name('app-residents.destroy');

            Route::get('cases', 'ResidentController@showCases')->name('app-residents.index');

            Route::put('case/{caseId}/pending', 'ResidentController@updatePendingCase')->name('app-residents.update');

            Route::put('case/{caseId}/confirm', 'ResidentController@updateConfirmCase')->name('app-residents.update');

            Route::delete('case/{caseId}', 'ResidentController@destroyCase')->name('app-residents.destroy');

            Route::get('attachments', 'ResidentController@showAttachments')->name('app-residents.index');

            Route::group([
                'prefix' => 'attachment'
            ], function()
            {
                Route::post('', 'ResidentController@storeAttachment')->name('app-residents.store');

                Route::put('{id}', 'ResidentController@updateAttachment')->name('app-residents.update');

                Route::delete('{id}', 'ResidentController@destroyAttachment')->name('app-residents.update');
            });

            Route::get('activities', 'ResidentController@showActivities')->name('app-residents.index');
        });
    });

?>