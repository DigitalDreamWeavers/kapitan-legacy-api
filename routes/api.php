<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('document/schedule','API\PublicController@barangaySchedule')->withoutMiddleware(['auth:api']);

Route::group([
    'namespace' => 'API',
    'middleware' => ['format.response']
], function()
{
    Route::post('login', 'AuthController@login');

    Route::post('login/otp', 'AuthController@loginWithOtp');

    Route::post('validate/otp', 'AuthController@validateOtp');

    Route::post('mobile/login', 'AuthController@mobileLogin');

    Route::get('test', 'AuthController@test');

    Route::get('document/validate/{code}', 'PublicController@viewDocument');

    Route::post('document/schedules','PublicController@barangaySchedule');

    Route::get('identification/validate/{code}', 'PublicController@viewIdentification');

    Route::post('contact', 'PublicController@contact');

    Route::post('password/forgot', 'PublicController@forgotPassword');

    Route::post('password/reset', 'PublicController@resetPassword');

    Route::get('membership/residents', 'PublicController@membershipResidents');

    Route::get('membership/resident/{residentCode}', 'PublicController@membershipResident');

});

Route::group([
    'namespace' => 'API',
    'middleware' => [
        'auth:api',
        'format.response'
    ]
], function()
{
    Route::get('logout', 'AuthController@logout');

    include('api/my-account.php');

    include('api/my-barangay.php');
});


Route::group([
    'namespace' => 'API\Administration',
    'prefix' => 'administration',
    'middleware' => [
        'auth:api',
        'format.response'
    ]
], function()
{
    include('api/administration/barangays.php');

    include('api/administration/accounts.php');

    include('api/administration/document-types.php');

    include('api/administration/templates.php');

    include('api/administration/id-templates.php');

    include('api/administration/invoices.php');

    include('api/administration/dashboard.php');

    // include('api/administration/sms.php');

    include('api/administration/sms-transactions.php');

    include('api/administration/case-types.php');

    include('api/administration/case-templates.php');

});

Route::group([
    'namespace' => 'API\App',
    'middleware' => [
        'auth:api',
        'format.response'
    ]
], function()
{
    include('api/app/residents.php');
    include('api/app/documentSchedule.php');
    include('api/app/establishments.php');

    include('api/app/buildings.php');

    include('api/app/documents.php');

    include('api/app/cases.php');

    include('api/app/blotters.php');

});

Route::group([
    'namespace' => 'API\Mobile',
    'middleware' => [
        'auth:api',
        'format.response'
    ]
], function()
{
    include('api/mobile/my-barangay.php');
});



// Route::fallback(function()
// {
//     return abort('404', 'Sorry, your request is not found.');
// });
