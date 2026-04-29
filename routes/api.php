<?php

use Illuminate\Http\Request;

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
Route::post('/let-me-in','PublicAuth@getRequest');

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('resource/{name}','ResourceController@dynamic_resource');

Route::get('agent/leads/{id}', 'Agent\LeadController@show');

Route::namespace(
	'Student'
)->prefix(
	'v1/student'
)->group(function(){

	Route::post('login', 'StudentApiController@login');
	Route::post('register', 'StudentApiController@register');
	
});

Route::middleware([
	'auth:student_api'
])->namespace(
	'Student'
)->prefix(
	'v1/student'
)->group(function(){

	Route::get('status', 'StudentApiController@status');
	Route::post('logout', 'StudentApiController@logout');
	Route::get('enrollments', 'StudentApiController@enrollments');
	Route::get('resources/{name}', 'StudentApiController@student_resources');
	Route::post('apply-now', 'StudentApiController@apply_now');

	Route::prefix('profile')->group(function(){

		Route::put(
			'personal-information',
			'StudentApiController@update_personal_information'
		);

		Route::put(
			'contact-details',
			'StudentApiController@update_contact_details'
		);

		Route::post(
			'add-edit-educational-history',
			'StudentApiController@add_edit_educational_history'
		);

		Route::post(
			'add-edit-study-gap',
			'StudentApiController@add_edit_study_gap'
		);

		Route::post(
			'add-edit-work-experience',
			'StudentApiController@add_edit_work_experience'
		);

		Route::post(
			'previous-study-abroad',
			'StudentApiController@previous_study_abroad'
		);

		Route::delete(
			'delete-info/{table}/{id}',
			'StudentApiController@delete_info'
		);

		Route::post(
			'passport',
			'StudentApiController@passport'
		);

		Route::post(
			'visa-history',
			'StudentApiController@visa_history'
		);

		Route::post(
			'visa-refusal',
			'StudentApiController@visa_refusal'
		);

		Route::post(
			'visa-refusal',
			'StudentApiController@visa_refusal'
		);

		Route::post(
			'need-visa',
			'StudentApiController@need_visa'
		);

		Route::get(
			'completed/{step}',
			'StudentApiController@check_profile_completed'
		);

	});

	Route::prefix('documents')->group(function(){

		Route::get('/', 'StudentApiController@documents');
		Route::post('upload', 'StudentApiController@store_document');
		Route::delete('delete/{document}', 'StudentApiController@delete_document');
		Route::post('additional', 'StudentApiController@store_additional_document');

		Route::post(
			'additional/{document}',
			'StudentApiController@update_additional_document'
		);

		Route::delete(
			'additional/{document}',
			'StudentApiController@delete_additional_document'
		);

	});

	Route::get('assigned-supervisor', 'StudentApiController@assigned_supervisor');

	Route::post(
		'enrollment-tasks/{enrollment}/{subject}',
		'StudentApiController@enrollment_tasks'
	);

	Route::post(
		'update-login-pin',
		'StudentApiController@update_login_pin'
	);

	Route::post(
		'update-login-password',
		'StudentApiController@update_login_password'
	);

	Route::post(
		'student-schedule',
		'StudentApiController@studentSchedule'
	);

	Route::post(
		'request-callback',
		'StudentApiController@request_callback'
	);

});

Route::prefix(
	'v1/agent'
)->namespace(
	'Api\V1'
)->group(function(){

	Route::get('reminder/{id}', 'AgentController@reminder');
	Route::get('child-problem-areas', 'AgentController@child_problem_areas')->name('v1.agent.child-problem-areas');


});

Route::prefix(
	'v1/applyuser'
)->namespace(
	'Api\V1'
)->group(function(){

	Route::get('sams_ref/{applyuser_id}/{text}', 'ApplyuserController@top_search_sams_ref');
	Route::get('uni_ref/{applyuser_id}/{text}', 'ApplyuserController@top_search_uni_ref');

	Route::get(
		'reminder/{id}',
		'ApplyuserController@reminder'
	);

});

Route::middleware([
	'api'
])->namespace(
	'Api\V1\AgentApi'
)->prefix(
	'v1/agent'
)->group(function(){

	Route::post('login', 'Auth\AuthController@login');
    Route::post('logout', 'Auth\AuthController@logout');
    Route::post('refresh', 'Auth\AuthController@refresh');
    
    Route::post('me', 'Agent\ApiHomeController@me');

	Route::prefix('lead')->group(function(){
		Route::get(
			'all_lead',
			'Agent\ApiLeadController@all_lead'
		);
	});

});


Route::group([
	'middleware'=>['api'],
	'namespace'=>'Api\V1\Home',
	'prefix'=>'v1/home',
	'as'=>'api.v1.home.'
],
	__DIR__.'/api/home.php'
);

Route::group([
	'middleware'=>['auth:admin_api'],
	'namespace'=>'Api\V1\Admin',
	'prefix'=>'v1/admin',
	'as'=>'api.v1.admin.'
],
	__DIR__.'/api/admin.php'
);


 

Route::group([
	'middleware'=>['api', 'check.pm-wh-token'],
	'namespace'=>'Api\V1\Home',
	'prefix'=>'v1/home/postmark-webhooks',
	'as'=>'api.v1.home.pm-webhooks.'
],function(){

	Route::post(
		'batch-email',
		'PostmarkWebhooksController@batch_email'
	);

});


Route::prefix(
	'v1/admin'
)->namespace(
	'Api\V1'
)->group(function(){ 
	 
	Route::get('child-problem-areas', 'AdminController@child_problem_areas')->name('v1.admin.child-problem-areas');

});



Route::middleware('check.api.key')->group(function () {
	Route::get('paid-invoices', 'Connect\Api\SamsConnectController@paidInvoices');
	Route::get('crm-paid-clients', 'Connect\Api\SamsConnectController@crmPaidClients');
	Route::get('trial-list', 'Connect\Api\SamsConnectController@getTrailList');
	Route::get('country-list', 'Connect\Api\SamsConnectController@getCountryList');
	Route::get('franchise-list', 'Connect\Api\SamsConnectController@getFrachiseList');
	Route::get('package-list', 'Connect\Api\SamsConnectController@getPackageList');
});


