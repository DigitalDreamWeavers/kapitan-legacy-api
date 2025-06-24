<?php

    Route::get('documents', 'DocumentController@index')->name('app-documents.index');

    Route::get('documents/print', 'DocumentController@print')->name('app-documents.index');

    Route::group([
        'prefix' => 'document',
    ], function()
    {
        Route::post('', 'DocumentController@store')->name('app-documents.store');

        Route::get('residents', 'DocumentController@residentsOptions')->name('app-documents.index');

        Route::get('resident/{residentCode}', 'DocumentController@showResident')->name('app-documents.index');

        Route::get('establishments', 'DocumentController@establishmentsOptions')->name('app-documents.index');

        Route::get('establishment/{establishmentCode}', 'DocumentController@showEstablishment')->name('app-documents.index');

        Route::get('buildings', 'DocumentController@buildingsOptions')->name('app-documents.index');

        Route::get('building/{buildingCode}', 'DocumentController@showBuilding')->name('app-documents.index');

        Route::get('barangays', 'DocumentController@barangaysOptions')->name('app-documents.index');

        Route::get('barangay/{barangayCode}', 'DocumentController@showBarangay')->name('app-documents.index');

        Route::get('barangay/{barangayCode}/officials', 'DocumentController@showBarangayOfficials')->name('app-documents.index');

        Route::get('barangay/{barangayCode}/accounts', 'DocumentController@showBarangayAccounts')->name('app-documents.index');

        Route::get('barangay/{barangayCode}/templates', 'DocumentController@showBarangayTemplates')->name('app-documents.index');

        Route::get('barangay/{barangayCode}/template/{templateCode}', 'DocumentController@showBarangayTemplate')->name('app-documents.index');

        Route::get('barangay/{barangayCode}/residents', 'DocumentController@showBarangayResidents')->name('app-documents.index');

        Route::get('barangay/{barangayCode}/establishments', 'DocumentController@showBarangayEstablishments')->name('app-documents.index');

        Route::get('barangay/{barangayCode}/buildings', 'DocumentController@showBarangayBuildings')->name('app-documents.index');

        Route::get('templates/filters', 'DocumentController@templatesFilters')->name('app-documents.index');

        Route::get('barangay/profiles/filters', 'DocumentController@barangayProfilesFilters')->name('app-documents.index');

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('', 'DocumentController@show')->name('app-documents.index');

            Route::get('edit', 'DocumentController@edit')->name('app-documents.index');

            Route::put('', 'DocumentController@update')->name('app-documents.update');

            Route::put('left-signature', 'DocumentController@updateLeftSignature')->name('app-documents.update');

            Route::put('right-signature', 'DocumentController@updateRightSignature')->name('app-documents.update');

            Route::put('left-signature-substitute', 'DocumentController@updateLeftSignatureSubstitute')->name('app-documents.update');

            Route::put('right-signature-substitute', 'DocumentController@updateRightSignatureSubstitute')->name('app-documents.update');

            Route::delete('', 'DocumentController@destroy')->name('app-documents.destroy');

            Route::get('download', 'DocumentController@download')->name('app-documents.index');

            Route::get('activities', 'DocumentController@showActivities')->name('app-documents.index');

            Route::get('barangay/templates', 'DocumentController@templatesOptions')->name('app-documents.index');
        });
    });

?>