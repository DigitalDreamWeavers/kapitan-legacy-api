<?php

    Route::get('invoices', 'InvoiceController@index')->name('admin-invoices.index');

    Route::post('invoices/generate', 'InvoiceController@generateInvoices')->name('admin-invoices.index');

    Route::group([
        'prefix' => 'invoice',
    ], function()
    {
        Route::post('', 'InvoiceController@store')->name('admin-invoices.store');

        Route::get('barangays', 'InvoiceController@barangaysOptions')->name('admin-invoices.index');

        Route::get('barangay/{barangayCode}', 'InvoiceController@showBarangayOption')->name('admin-invoices.index');

        Route::get('accounts/{barangayCode}', 'InvoiceController@accountsOptions')->name('admin-invoices.index');

        Route::get('officials/{barangayCode}', 'InvoiceController@officialsOptions')->name('admin-invoices.index');

        Route::group([
            'prefix' => '{code}'
        ], function()
        {
            Route::get('', 'InvoiceController@show')->name('admin-invoices.index');

            Route::get('edit', 'InvoiceController@edit')->name('admin-invoices.index');

            Route::get('download', 'InvoiceController@download')->name('admin-invoices.index');

            Route::put('', 'InvoiceController@update')->name('admin-invoices.update');

            Route::put('status/unpaid', 'InvoiceController@updateStatusUnpaid')->name('admin-invoices.update');

            Route::put('status/paid', 'InvoiceController@updateStatusPaid')->name('admin-invoices.update');

            Route::put('status/cancel', 'InvoiceController@updateStatusCanceled')->name('admin-invoices.update');

            Route::put('deliver', 'InvoiceController@updateDelivered')->name('admin-invoices.update');

            Route::put('discount-tax', 'InvoiceController@updateDiscountTax')->name('admin-invoices.update');

            Route::get('inclusions', 'InvoiceController@showInclusions')->name('admin-invoices.index');

            Route::group([
                'prefix' => 'inclusion'
            ], function()
            {
                Route::post('', 'InvoiceController@storeInclusion')->name('admin-invoices.store');

                Route::put('{id}', 'InvoiceController@updateInclusion')->name('admin-invoices.update');

                Route::delete('{id}', 'InvoiceController@destroyInclusion')->name('admin-invoices.destroy');
            });

            Route::get('payments', 'InvoiceController@showPayments')->name('admin-invoices.index');

            Route::group([
                'prefix' => 'payment'
            ], function()
            {
                Route::post('', 'InvoiceController@storePayment')->name('admin-invoices.store');

                Route::put('{id}', 'InvoiceController@updatePayment')->name('admin-invoices.update');

                Route::delete('{id}', 'InvoiceController@destroyPayment')->name('admin-invoices.destroy');
            });

            Route::get('attachments', 'InvoiceController@showAttachments')->name('admin-invoices.index');

            Route::group([
                'prefix' => 'attachment'
            ], function()
            {
                Route::post('', 'InvoiceController@storeAttachment')->name('admin-invoices.store');

                Route::put('{id}', 'InvoiceController@updateAttachment')->name('admin-invoices.update');

                Route::delete('{id}', 'InvoiceController@destroyAttachment')->name('admin-invoices.destroy');
            });

            Route::get('activities', 'InvoiceController@showActivities')->name('admin-invoices.index');

        });
    });

?>