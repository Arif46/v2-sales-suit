<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
if(version_compare(PHP_VERSION, '7.2.0', '>=')) {
    error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);
}
use Illuminate\Http\Request;

 Route::get('/clear', function() {

   Artisan::call('cache:clear');
   Artisan::call('config:clear');
   Artisan::call('config:cache');
   Artisan::call('view:clear');
   Artisan::call('route:clear');

   return "Cleared!";

});
 

Route::get('/error', [ 'as' => 'notfound', 'uses' =>  'ErrorController@error_found']);

Auth::routes();
 

	/*
	|--------------------------------------------------------------------------
	| admin Routes
	|--------------------------------------------------------------------------
	*/

	Route::get('/', 'AdminAuth\LoginController@showLoginForm')->name('login');

	Route::group(['prefix' => 'admin'], function () {
		
		//Route::get('/login', 'AdminAuth\LoginController@showLoginForm');
		Route::post('/login', 'AdminAuth\LoginController@login');

		Route::get('/register', 'AdminAuth\RegisterController@showRegistrationForm');
		Route::post('/register', 'AdminAuth\RegisterController@register');

		Route::post('/password/email', 'AdminAuth\ForgotPasswordController@sendResetLinkEmail');
		Route::post('/password/reset', 'AdminAuth\ResetPasswordController@reset');
		Route::get('/password/reset', 'AdminAuth\ForgotPasswordController@showLinkRequestForm');
		Route::get('/password/reset/{token}', 'AdminAuth\ResetPasswordController@showResetForm');

		Route::post('/logout', 'AdminAuth\LoginController@logout');

	}); 

 
Route::get('/register', 'AdminAuth\LoginController@showRegisterForm');

Route::get(
	'modal-page/{name}', 'OpenModalController@page'
)->name('open.modal-page');

Route::get(
	'client-appointment/{email_token}/{status}',
	'HomeController@admin_client_appointment'
)->name('client-appointment');

Route::get('send-mail/{name?}', 'HomeController@send_mail');



Route::group([ 
	'middleware'=>['check.cron-job-token'],
	'namespace'=>'Admin',
	'prefix'=>'cron-job',
	'as'=>'cron-job.' 
], function(){

	Route::get('applyuser-support-token-closed', 'CronJobsController@applyuser_support_token_closed');
	Route::get('agent-support-token-closed', 'CronJobsController@agent_support_token_closed');
	Route::get('franchise-support-token-closed', 'CronJobsController@franchise_support_token_closed');
	Route::get('company-lead-login-activity', 'CronJobsController@company_lead_login_activity');

});

Route::get('send-mail/{name}', 'Admin\MailTestController@index');


Route::get('test', 'HomeController@test');


Route::get('invoice-payment/{id}', 'InvoicePaymentController@index');
Route::get('invoice-payment-success', 'InvoicePaymentController@payment_success')->name('stripe-payment-success');
Route::get('invoice-payment-cancel', 'InvoicePaymentController@payment_cancel')->name('stripe-payment-cancel');
Route::post('invoice-payment-post', 'InvoicePaymentController@invoice_payment_post')->name('stripe.post');

Route::get('update-login-records', 'HomeController@update_comapny_login_records');