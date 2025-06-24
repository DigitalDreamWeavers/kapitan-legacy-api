<?php

    Route::get('buildings', 'BuildingController@index')->name('app-buildings.index');

    Route::group([
        'prefix' => 'building',
    ], function()
    {
        Route::post('', 'BuildingController@store')->name('app-buildings.store');

        Route::get('provinces', 'BuildingController@provincesOptions')->name('app-buildings.index');

        Route::get('cities', 'BuildingController@citiesOptions')->name('app-buildings.index');
        
        Route::get('barangays', 'BuildingController@barangaysOptions')->name('app-buildings.index');

        Route::get('residents', 'BuildingController@residentsOptions')->name('app-buildings.index');

        Route::get('templates', 'BuildingController@templatesOptions')->name('app-buildings.index');

        Route::get('barangay/{barangayCode}/puroks', 'BuildingController@puroksOptions')->name('app-buildings.index');

        Route::get('barangay/{barangayCode}/streets', 'BuildingController@streetsOptions')->name('app-buildings.index');

        Route::get('barangay/profiles/filters', 'BuildingController@barangayProfilesFilters')->name('app-buildings.index');

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('', 'BuildingController@show')->name('app-buildings.index');

            Route::get('edit', 'BuildingController@edit')->name('app-buildings.index');

            Route::get('contact', 'BuildingController@showContact')->name('app-buildings.index');

            Route::put('', 'BuildingController@update')->name('app-buildings.update');

            Route::put('owner/photo', 'BuildingController@updateOwnerPhoto')->name('app-buildings.update');

            Route::delete('', 'BuildingController@destroy')->name('app-buildings.destroy');

            Route::get('documents', 'BuildingController@showDocuments')->name('app-buildings.index');

            Route::get('attachments', 'BuildingController@showAttachments')->name('app-buildings.index');

            Route::group([
                'prefix' => 'attachment'
            ], function()
            {
                Route::post('', 'BuildingController@storeAttachment')->name('app-buildings.store');

                Route::put('{id}', 'BuildingController@updateAttachment')->name('app-buildings.update');

                Route::delete('{id}', 'BuildingController@destroyAttachment')->name('app-buildings.update');
            });

            Route::get('activities', 'BuildingController@showActivities')->name('app-buildings.index');

            Route::get('barangay/templates', 'BuildingController@templatesOptions')->name('app-buildings.index');
        });
    });

?>