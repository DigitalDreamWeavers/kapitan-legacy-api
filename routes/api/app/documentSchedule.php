<?php

    Route::get('documentSchedule', 'BarangayDocumentScheduleController@index')->name('app-residents.index');
    Route::post('documentSchedule', 'BarangayDocumentScheduleController@isAccepted')->name('app-residents.index');




?>
