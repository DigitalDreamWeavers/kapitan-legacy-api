<?php

    Route::get('blotters', 'BlotterController@index')->name('app-blotters.index');

    Route::get('blotters/consolidated/print', 'BlotterController@printConsolidatedReport')->name('app-blotters.index');

    Route::group([
        'prefix' => 'blotter',
    ], function()
    {
        Route::post('', 'BlotterController@store')->name('app-blotters.store');

        Route::get('barangays', 'BlotterController@barangaysOptions')->name('app-blotters.index');

        Route::get('barangay/{barangayCode}', 'BlotterController@showBarangayOption')->name('app-blotters.index');

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('', 'BlotterController@show')->name('app-blotters.index');

            Route::get('edit', 'BlotterController@edit')->name('app-blotters.index');

            Route::get('contact', 'BlotterController@showContact')->name('app-blotters.index');

            Route::put('', 'BlotterController@update')->name('app-blotters.update');

            Route::delete('', 'BlotterController@destroy')->name('app-blotters.destroy');

            Route::get('activities', 'BlotterController@showActivities')->name('app-blotters.index');
        });
    });

?>