<?php

    Route::get('establishments', 'EstablishmentController@index')->name('app-establishments.index');

    Route::group([
        'prefix' => 'establishment',
    ], function()
    {
        Route::post('', 'EstablishmentController@store')->name('app-establishments.store');

        Route::get('provinces', 'EstablishmentController@provincesOptions')->name('app-establishments.index');

        Route::get('cities', 'EstablishmentController@citiesOptions')->name('app-establishments.index');
        
        Route::get('barangays', 'EstablishmentController@barangaysOptions')->name('app-establishments.index');

        Route::get('residents', 'EstablishmentController@residentsOptions')->name('app-establishments.index');

        Route::get('barangay/{barangayCode}/puroks', 'EstablishmentController@puroksOptions')->name('app-establishments.index');

        Route::get('barangay/{barangayCode}/streets', 'EstablishmentController@streetsOptions')->name('app-establishments.index');

        Route::get('barangay/{barangayCode}/business-types', 'EstablishmentController@businessTypesOptions')->name('app-establishments.index');

        Route::get('barangay/profiles/filters', 'EstablishmentController@barangayProfilesFilters')->name('app-establishments.index');

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('', 'EstablishmentController@show')->name('app-establishments.index');

            Route::get('edit', 'EstablishmentController@edit')->name('app-establishments.index');

            Route::get('contact', 'EstablishmentController@showContact')->name('app-establishments.index');

            Route::put('', 'EstablishmentController@update')->name('app-establishments.update');

            Route::put('owner/photo', 'EstablishmentController@updateOwnerPhoto')->name('app-establishments.update');

            Route::delete('', 'EstablishmentController@destroy')->name('app-establishments.destroy');

            Route::get('documents', 'EstablishmentController@showDocuments')->name('app-establishments.index');

            Route::get('attachments', 'EstablishmentController@showAttachments')->name('app-establishments.index');

            Route::group([
                'prefix' => 'attachment'
            ], function()
            {
                Route::post('', 'EstablishmentController@storeAttachment')->name('app-establishments.store');

                Route::put('{id}', 'EstablishmentController@updateAttachment')->name('app-establishments.update');

                Route::delete('{id}', 'EstablishmentController@destroyAttachment')->name('app-establishments.update');
            });

            Route::get('activities', 'EstablishmentController@showActivities')->name('app-establishments.index');

            Route::get('barangay/templates', 'EstablishmentController@templatesOptions')->name('app-establishments.index');
        });
    });

?>