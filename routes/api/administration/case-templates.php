<?php

Route::get('case-templates', 'CaseTemplateController@index')->name('admin-barangay-case-templates.index');

Route::group([
    'prefix' => 'case-template'
], function()
{
    Route::get('barangays', 'CaseTemplateController@barangaysOptions')->name('admin-barangay-case-templates.index');

    Route::get('barangays/filters', 'CaseTemplateController@barangaysFilters')->name('admin-barangay-case-templates.index');

    Route::get('case-types', 'CaseTemplateController@caseTypesOptions')->name('admin-barangay-case-templates.index');
    
    Route::get('members/{barangayCode}', 'CaseTemplateController@membersOptions')->name('admin-barangay-case-templates.index');

    Route::get('officers/{barangayCode}', 'CaseTemplateController@officersOptions')->name('admin-barangay-case-templates.index');

    Route::get('officials/{barangayCode}', 'CaseTemplateController@officialsOptions')->name('admin-barangay-case-templates.index');

    Route::post('', 'CaseTemplateController@store')->name('admin-barangay-case-templates.store');

    Route::group([
        'prefix' => '{code}'
    ], function()
    {
        Route::get('', 'CaseTemplateController@show')->name('admin-barangay-case-templates.index');

        Route::get('edit', 'CaseTemplateController@edit')->name('admin-barangay-case-templates.index');

        Route::put('', 'CaseTemplateController@update')->name('admin-barangay-case-templates.update');

        Route::delete('', 'CaseTemplateController@destroy')->name('admin-barangay-case-templates.destroy');

        Route::get('activities', 'CaseTemplateController@showActivities')->name('admin-barangay-case-templates.index');
    });
});

?>