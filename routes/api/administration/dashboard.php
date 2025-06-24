<?php

    Route::group([
        'prefix' => 'dashboard'
    ], function()
    {
        Route::get('summary/barangays', 'DashboardController@summaryOfBarangays')->name('admin-dashboard.index');

        Route::get('summary/constituents', 'DashboardController@summaryOfConstituents')->name('admin-dashboard.index');

        Route::get('summary/billings/unpaid', 'DashboardController@summaryOfUnpaidBillings')->name('admin-dashboard.index');

        Route::get('billings/unpaid/with-payment-attachments', 'DashboardController@unpaidWithPaymentAttachmentsInvoiceList')->name('admin-dashboard.index');
        
        Route::get('summary/sms-service', 'DashboardController@summaryOfSmsService')->name('admin-dashboard.index');

        Route::get('barangays/server/status', 'DashboardController@barangaysServerStatus')->name('admin-dashboard.index');

        Route::get('sms/pending', 'DashboardController@pendingSmsTransactionList')->name('admin-dashboard.index');

        Route::put('sms-service/status', 'DashboardController@updateSmsServiceStatus')->name('admin-dashboard.index');

    });
    


?>