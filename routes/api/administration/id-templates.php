<?php

    Route::get('id-templates', 'IDTemplateController@index')->name('admin-barangay-id-templates.index');

    Route::group([
        'prefix' => 'id-template',
    ], function()
    {
        Route::post('', 'IDTemplateController@store')->name('admin-barangay-id-templates.store');

        Route::get('barangays', 'IDTemplateController@barangaysOptions')->name('admin-barangay-id-templates.index');

        Route::get('accounts/{barangayCode}', 'IDTemplateController@accountsOptions')->name('admin-barangay-id-templates.index');

        Route::get('officials/{barangayCode}', 'IDTemplateController@officialsOptions')->name('admin-barangay-id-templates.index');

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('', 'IDTemplateController@show')->name('admin-barangay-id-templates.index');

            Route::get('edit', 'IDTemplateController@edit')->name('admin-barangay-id-templates.index');

            Route::put('', 'IDTemplateController@update')->name('admin-barangay-id-templates.update');

            Route::put('status', 'IDTemplateController@updateStatus')->name('admin-barangay-id-templates.update');

            Route::put('left-signature', 'IDTemplateController@updateLeftSignature')->name('admin-barangay-id-templates.update');

            Route::put('right-signature', 'IDTemplateController@updateRightSignature')->name('admin-barangay-id-templates.update');
        });
    });

?>