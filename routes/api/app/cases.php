<?php

    Route::get('cases', 'CaseController@index')->name('app-cases.index');

    Route::get('cases/consolidated/print', 'CaseController@printConsolidatedReport')->name('app-cases.index');

    Route::group([
        'prefix' => 'case',
    ], function()
    {
        Route::post('', 'CaseController@store')->name('app-cases.store');

        Route::get('barangays', 'CaseController@barangaysOptions')->name('app-cases.index');

        Route::get('barangay/{barangayCode}', 'CaseController@showBarangayOption')->name('app-cases.index');

        Route::get('barangay/profiles/filters', 'CaseController@barangayProfilesFilters')->name('app-cases.index');

        Route::get('officials/{barangayCode}', 'CaseController@officialsOptions')->name('app-cases.index');

        Route::get('case-members/{barangayCode}', 'CaseController@caseMembersOptions')->name('app-cases.index');

        Route::get('case-officers/{barangayCode}', 'CaseController@caseOfficersOptions')->name('app-cases.index');

        Route::get('templates/{barangayCode}/{caseLevel}', 'CaseController@caseTemplatesOptions')->name('app-cases.index');

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('', 'CaseController@show')->name('app-cases.index');

            Route::get('document', 'CaseController@showCaseForDocument')->name('app-cases.index');

            Route::get('edit', 'CaseController@edit')->name('app-cases.index');

            Route::get('contact', 'CaseController@showContact')->name('app-cases.index');

            Route::put('', 'CaseController@update')->name('app-cases.update');
            
            Route::put('pangkat', 'CaseController@updatePangkat')->name('app-cases.update');

            Route::put('mediator/manage', 'CaseController@manageMediator')->name('app-cases.update');

            Route::put('conciliator/manage', 'CaseController@manageConciliator')->name('app-cases.update');

            Route::put('cba/manage', 'CaseController@manageCba')->name('app-cases.update');

            Route::delete('', 'CaseController@destroy')->name('app-cases.destroy');

            Route::get('documents', 'CaseController@showCaseDocuments')->name('app-cases.index');

            Route::group([
                'prefix' => 'document'
            ], function()
            {
                Route::post('', 'CaseController@storeCaseDocument')->name('app-cases.store');

                Route::get('{id}/edit', 'CaseController@editCaseDocument')->name('app-cases.index');

                Route::put('{id}', 'CaseController@updateCaseDocument')->name('app-cases.update');

                Route::get('{id}/print', 'CaseController@printCaseDocument')->name('app-cases.index');

                Route::delete('{id}', 'CaseController@destroyCaseDocument')->name('app-cases.destroy');
            });

            Route::get('template/{templateCode}', 'CaseController@showCaseTemplate')->name('app-cases.index');

            Route::get('proceedings', 'CaseController@showCaseProceedings')->name('app-cases.index');

            Route::group([
                'prefix' => 'proceeding',
            ], function()
            {
                Route::post('', 'CaseController@storeCaseProceeding')->name('app-cases.store');

                Route::get('{id}/edit', 'CaseController@editCaseProceeding')->name('app-cases.index');

                Route::put('{id}', 'CaseController@updateCaseProceeding')->name('app-cases.update');

                Route::delete('{id}', 'CaseController@destroyCaseProceeding')->name('app-cases.destroy');
            });

            Route::get('settlements', 'CaseController@showCaseSettlements')->name('app-cases.index');

            Route::group([
                'prefix' => 'settlement',
            ], function()
            {
                Route::post('', 'CaseController@storeCaseSettlement')->name('app-cases.store');

                Route::get('{id}/edit', 'CaseController@editCaseSettlement')->name('app-cases.index');

                Route::put('{id}', 'CaseController@updateCaseSettlement')->name('app-cases.update');

                Route::delete('{id}', 'CaseController@destroyCaseSettlement')->name('app-cases.destroy');
            });

            Route::get('download', 'CaseController@download')->name('app-cases.index');

            Route::get('activities', 'CaseController@showActivities')->name('app-cases.index');
        });
    });

?>