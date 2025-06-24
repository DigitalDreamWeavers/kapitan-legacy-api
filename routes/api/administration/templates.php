<?php

Route::get('templates', 'TemplateController@index')->name('admin-barangay-document-templates.index');

Route::group([
    'prefix' => 'template'
], function()
{
    Route::get('barangays', 'TemplateController@barangaysOptions')->name('admin-barangay-document-templates.index');

    Route::get('document-types', 'TemplateController@documentTypesOptions')->name('admin-barangay-document-templates.index');
    
    Route::get('accounts/{barangayCode}', 'TemplateController@accountsOptions')->name('admin-barangay-document-templates.index');

    Route::get('officials/{barangayCode}', 'TemplateController@officialsOptions')->name('admin-barangay-document-templates.index');

    Route::post('', 'TemplateController@store')->name('admin-barangay-document-templates.store');

    Route::group([
        'prefix' => '{code}'
    ], function()
    {
        Route::get('', 'TemplateController@show')->name('admin-barangay-document-templates.index');

        Route::get('edit', 'TemplateController@edit')->name('admin-barangay-document-templates.index');

        Route::put('', 'TemplateController@update')->name('admin-barangay-document-templates.update');

        Route::put('border', 'TemplateController@updateBorder')->name('admin-barangay-document-templates.update');

        Route::put('left-signature', 'TemplateController@updateLeftSignature')->name('admin-barangay-document-templates.update');

        Route::put('right-signature', 'TemplateController@updateRightSignature')->name('admin-barangay-document-templates.update');

        Route::delete('', 'TemplateController@destroy')->name('admin-barangay-document-templates.destroy');

        Route::get('activities', 'TemplateController@showActivities')->name('admin-barangay-document-templates.index');
    });
});

?>