<?php

    Route::get('document-types', 'DocumentTypeController@index')->name('admin-document-templates.index');

    Route::group([
        'prefix' => 'document-type',
    ], function()
    {

        Route::post('', 'DocumentTypeController@store')->name('admin-document-templates.store');

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('', 'DocumentTypeController@show')->name('admin-document-templates.index');

            Route::get('edit', 'DocumentTypeController@edit')->name('admin-document-templates.index');

            Route::put('', 'DocumentTypeController@update')->name('admin-document-templates.update');

            Route::put('status', 'DocumentTypeController@updateStatus')->name('admin-document-templates.update');

            Route::get('activities', 'DocumentTypeController@showActivities')->name('admin-document-templates.index');

        });
    });

?>