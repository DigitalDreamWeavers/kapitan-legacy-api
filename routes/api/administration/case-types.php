<?php

    Route::get('case-types', 'CaseTypeController@index')->name('admin-case-types.index');

    Route::group([
        'prefix' => 'case-type',
    ], function()
    {

        Route::post('', 'CaseTypeController@store')->name('admin-case-types.store');

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('', 'CaseTypeController@show')->name('admin-case-types.index');

            Route::get('edit', 'CaseTypeController@edit')->name('admin-case-types.index');

            Route::put('', 'CaseTypeController@update')->name('admin-case-types.update');

            Route::put('status', 'CaseTypeController@updateStatus')->name('admin-case-types.update');

            Route::get('activities', 'CaseTypeController@showActivities')->name('admin-case-types.index');

        });
    });

?>