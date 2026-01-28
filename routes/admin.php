<?php 

// Route::group([
// 	'middleware' => ['admin']
// ], function(){





//---------- New Comment ::Demo Booking------------------------------------->

Route::prefix(
	'demo-booking'
)->namespace(
	'Admin'
)->as(
	'demo-booking.'
)->group(function(){

	Route::get(
		'available-countries',
		'DemoBookingController@available_countries'
	)->name('available-countries');

	Route::post(
		'available-countries',
		'DemoBookingController@update_available_countries'
	);

	Route::get(
		'available-dates',
		'DemoBookingController@available_dates'
	)->name('available-dates');

	Route::get(
		'list',
		'DemoBookingController@list'
	)->name('list');

	Route::get(
		'list/{demo_booking}/details',
		'DemoBookingController@list_details'
	)->name('list-details');

});




Route::get(
	'dashboard',
	'Admin\AdminController@dashboard'
)->name('admin_dashboard');

//Start Ticket

Route::get(
	'token-dashboard',
	'Admin\ManageTicketController@token_dashboard'
)->name('manage-tickets.token_dashboard');

Route::get(
	'manage-tickets/{slug}',
	'Admin\ManageTicketController@status_wise_token_list'
)->name('manage-tickets.status_wise_token_list');


Route::get(
	'manage-tickets',
	'Admin\ManageTicketController@index'
)->name('manage-tickets.index');

Route::get(
	'manage-tickets-new',
	'Admin\ManageTicketController@index_new'
)->name('manage-tickets.index_new');

Route::get(
	'manage-tickets/create',
	'Admin\ManageTicketController@create'
)->name('manage-tickets.create');

Route::get('ticket-assign-to', 'Admin\ManageTicketController@getAssignToList')->name('ticket-assign-to');

Route::get('/manage-tickets/close/{id}', 'Admin\ManageTicketController@close_status_update')->name('ticket-close-status-update'); 

Route::post(
	'manage-tickets/store',
	'Admin\ManageTicketController@store'
)->name('manage-tickets.store');

Route::post(
	'/manage-tickets/token_comment_store',
	'Admin\ManageTicketController@comment_store'
)->name('token_comment_store');

Route::delete('/ticket/delete/{id}', ['as' => 'delete_ticket', 'uses' => 'Admin\ManageTicketController@destroy']);

Route::delete('/manage-tickets/delete/{id}', ['as' => 'manage-tickets.destroy', 'uses' => 'Admin\ManageTicketController@destroy_token']);

Route::get(
	'archived-tickets',
	'Admin\ManageTicketController@archived_tickets'
)->name('archived-tickets.archived_tickets');

Route::get(
	'child-problem-areas',
	'Admin\ManageTicketController@child_problem_areas'
)->name('child-problem-areas');

//Ticket Report
Route::get(
	'activities-report',
	'Admin\TicketReportController@index'
)->name('activities-report.index');




Route::get(
	'status-wise-report',
	'Admin\TicketReportController@status_wise_report'
)->name('status-wise-report.status_wise_report'); 

Route::get(
	'reassigned-report',
	'Admin\TicketReportController@reassigned_report'
)->name('reassigned-report.reassigned_report');

Route::get(
	'reopened-report',
	'Admin\TicketReportController@reopened_report'
)->name('reopened-report.reopened_report');


// Notification

Route::post('notification/mark-as-read', 'Admin\NotificationController@markAsRead')->name('agent-notification-mark-as-read');
Route::get('notifications/mark-all-as-read', 'Admin\NotificationController@markAllAsRead')->name('agent-notification-all-mark-as-read');
Route::get('notifications/show-all', 'Admin\NotificationController@index')->name('agent-show-all-notification');
Route::get('notifications/get-notifications-partial', 'Admin\NotificationController@partial');

// End Ticket

// Route::get('/admins', 'Admin\AdminController@index');
// Route::get('/admins/create', 'Admin\AdminController@create');
// Route::post('/admins/store', ['as' => 'admins_store', 'uses' => 'Admin\AdminController@store']);
// Route::get('/admins/view/{id}', 'Admin\AdminController@show');
// Route::get('/admins/edit/{id}', 'Admin\AdminController@edit');
// Route::post('/admins/update/{id}', ['as' => 'admins_update', 'uses' => 'Admin\AdminController@update']);
// Route::delete('/admins/delete/{id}', ['as' => 'admins_delete', 'uses' => 'Admin\AdminController@destroy']);
// Route::get('/admins/status/{id}', 'Admin\AdminController@statusUpdate');

// Extra Permission

// Route::get('/admins/extra_permission/{id}', 'Admin\AdminController@extra_permission');
// Route::post('/admins/set_extra_permission/{id}', ['as' => 'set_extra_permission', 'uses' => 'Admin\AdminController@set_extra_permission']);

 



// End:: Extra Permission

Route::get(
	'download-media/{id}/{suffix?}',
	'Admin\AdminController@download_media'
)->name('download-media');

Route::get('/admins/manage-tickets/assign/{id}/{asign}','Admin\ManageTicketController@assign');
Route::post('/admins/manage-tickets/ticket_tags','Admin\ManageTicketController@ticket_tags_update');
Route::get('/admins/manage-tickets/assisting/{id}/{assisting}','Admin\ManageTicketController@assisting');
Route::get('/admins/manage-tickets/status/{id}/{status}','Admin\ManageTicketController@status');
Route::get('/admins/manage-tickets/product/{id}/{product}','Admin\ManageTicketController@productUpdate');
Route::get('/admins/manage-tickets/priority/{id}/{priority}','Admin\ManageTicketController@priorityUpdate');
Route::get('/admins/manage-tickets/department/{id}/{department}','Admin\ManageTicketController@departmentUpdate');
Route::get('/admins/manage-tickets/details/{id}','Admin\ManageTicketController@details')->name('manage-tickets-details');

Route::get('/manage-tickets/ticket-details/{ticket}','Admin\ManageTicketController@ticket_details')->name('tickets-details');

Route::get('/admins/manage-tickets/ticket-details-new/{id}','Admin\ManageTicketController@ticket_details_new')->name('tickets-details-new');



 Route::resource('members', 'Admin\MemberController');


//------------------ New Comment :: SAMS CRM-----------------------------------

 Route::get('crm_trial', 'Admin\MemberController@crm_trial');
 Route::get('crm_paid', 'Admin\MemberController@crm_paid');
 Route::get('billing_overdue', 'Admin\MemberController@billing_overdue');
 Route::get('crm_incomplete', 'Admin\MemberController@crm_incomplete');
 Route::get('crm_expired', 'Admin\MemberController@crm_expired');
 Route::get('crm_all', 'Admin\MemberController@crm_all');
 Route::get('expand_all', 'Admin\MemberController@trial_expand_history');
 Route::get('upcoming-renewals', 'Admin\MemberController@upcoming_renewals');

Route::get('crm_apply_trail', 'Admin\MemberController@crm_apply_trial');
Route::get('crm_apply_paid', 'Admin\MemberController@crm_apply_paid');
Route::get('crm_apply_incomplete', 'Admin\MemberController@crm_apply_incomplete');
Route::get('crm_exclusive', 'Admin\MemberController@crm_exclusive');

Route::get('members-old', 'Admin\MemberController@members_old');

//------------------ New Comment ::SAMS Apply-----------------------------------

// Route::get('applymembers', 'Admin\MemberController@apply_members');
// Route::get('apply_portal_user', 'Admin\MemberController@apply_portal_user');

Route::delete('/member/delete/{id}', ['as' => 'member_delete', 'uses' => 'Admin\MemberController@destroy']);

Route::get('members-show/{id}', 'Admin\MemberController@show');
Route::get('member/profile/{id}', 'Admin\MemberController@member_profile');
Route::get('remove_franchise/{id}', 'Admin\MemberController@remove_franchise');
Route::post('members/change-supervisor/{comapny_id}', 'Admin\MemberController@change_supervisor');
Route::post('change-agreement', 'Admin\MemberController@change_agreement');

Route::get('members/get_remarks/{company_id}', 'Admin\MemberController@get_remarks');
Route::post('members/store_remarks', 'Admin\MemberController@store_remarks')->name('admin_member_remarks_store');
Route::get('members/edit_remarks/{id}', 'Admin\MemberController@edit_remarks');
Route::post('members/update_remarks/{id}', 'Admin\MemberController@update_remarks')->name('admin_member_remarks_update');
Route::get('members/remarks/pinIt/{id}', 'Admin\MemberController@pinIt');
Route::get('members/remarks/delete/{id}', 'Admin\MemberController@delete_remarks');


Route::get('members/get_coms/{company_id}', 'Admin\MemberController@get_coms');
Route::get('members/add_coms/{company_id}', 'Admin\MemberController@add_coms');
Route::post('members/store_coms', 'Admin\MemberController@store_coms')->name('admin_member_store_coms');
Route::get('members/edit_coms/{id}', 'Admin\MemberController@edit_coms');
Route::post('members/update_coms/{id}', 'Admin\MemberController@update_coms')->name('admin_member_update_coms');

Route::get('members/get_tasks/{company_id}', 'Admin\MemberController@get_tasks');
Route::get('members/add_tasks/{company_id}', 'Admin\MemberController@add_tasks');
Route::post('members/store_tasks', 'Admin\MemberController@store_tasks')->name('admin_member_store_tasks');
Route::get('members/edit_tasks/{id}', 'Admin\MemberController@edit_tasks');
Route::post('members/update_tasks/{id}', 'Admin\MemberController@update_tasks')->name('admin_member_update_tasks');
Route::get('members/view_tasks/{id}', 'Admin\MemberController@view_tasks');

Route::get('members/get_taskComment/{task_id}', 'Admin\MemberController@getComment');
Route::get('members/taskComment/pin_update/{pin_val}/{id}', 'Admin\MemberController@pinUpdate');
Route::post('members/store_tasks_comment', 'Admin\MemberController@remarks')->name('admin_member_store_tasks_comment');
Route::get('members/task_comment_update/{id}/{remarks}', 'Admin\MemberController@task_comment_update');
Route::get('members/taskStatusUpdate/{sval}/{id}', 'Admin\MemberController@statusUpdate');


Route::post('supervisor_change', 'Admin\MemberController@supervisor_change')->name('supervisor_change');
Route::post(
	'members-post/{name}',
	'Admin\MemberController@post'
)->name('members-post');

Route::get('members/crm/excel-download','Admin\MemberController@membersCrmExcelDownload')->name('members.excel-download');
Route::get('members/crm/upcoming-renewals-download','Admin\MemberController@download_upcoming_renewals')->name('members.upcoming-renewals-download');

//---------------------New Comment :: invoice list------------------------------

Route::get('invoice/list', 'Admin\InvoiceController@invoice_list')->name('invoice.invoice_list');
Route::get('invoice/list/excel-download','Admin\InvoiceController@invoiceExcelDownload')->name('invoice.excel-download');

Route::get('invoice/invoice-report/{page}', 'Admin\InvoiceController@invoice_report')->name('invoice.invoice-report');
Route::post('invoice/invoice-report/{page}', 'Admin\InvoiceController@invoice_report')->name('invoice.invoice-report');
Route::get('invoice/invoice-report/yearly-subscriber-details-list/{year}/{month}/{package_id}/{payment_status?}/{payment_term?}/{new_subscriber?}', 'Admin\InvoiceController@yearly_subscriber_details_list')->name('invoice.yearly-subscriber-details-list');
Route::get('invoice/invoice-report/subscriber-summery-details/{year}/{month}/{payment_term}', 'Admin\InvoiceController@subscribe_summary_details')->name('invoice.subscriber-summery-details');
Route::get('invoice/invoice-report/user-summery-details/{year}/{month}/{payment_term}/{package_id}', 'Admin\InvoiceController@user_summary_details')->name('invoice.user-summery-details');
Route::get('invoice/invoice-report/yearly-user-details/{year}/{month}', 'Admin\InvoiceController@summary_breackdown_user_details')->name('invoice.yearly-user-details');
Route::get('invoice/invoice-report/summary-subscriber-details/{year}/{month}', 'Admin\InvoiceController@summary_breackdown_subscriber_details')->name('invoice.summary-subscriber-details');

Route::get('invoice/details', 'Admin\InvoiceController@invoice_details')->name('invoice.invoice_details');
Route::get('invoice/pdf-download', 'Admin\InvoiceController@invoicePdfDownload')->name('invoice.pdf-download');

//update invoice summary subscriber renewal counter
Route::get('invoice-report/update-invoice-subscriber-counter', 'Admin\InvoiceController@subscriber_counter')->name('invoice.update-invoice-subscriber-counter');


//------- -----------New Comment :: active user-----------------------------------------------
 // Route::get('active_user/list', 'Admin\AdminController@active_user_list')->name('active_user.active_user_list');



//-----------New Comment :: Subscriber Country------------------------------------->
// Route::get(
// 	'subscriber_country',
// 	'Admin\SubscriberCountryController@index'
// )->name('subscriber_country.countries');


 //---------- New Comment ::Settings-------------------------------------

// Route::get(
// 	'default-remarks',
// 	'Admin\RemarkTemplateController@index'
// )->name('remark_template.index');

// Route::get(
// 	'default-remarks/create',
// 	'Admin\RemarkTemplateController@create'
// )->name('remark_template.create');

// Route::post(
// 	'default-remarks',
// 	'Admin\RemarkTemplateController@store'
// )->name('remark_template.store');

// Route::get(
// 	'default-remarks/{remark_template}/edit',
// 	'Admin\RemarkTemplateController@edit'
// )->name('remark_template.edit');

// Route::put(
// 	'default-remarks/{remark_template}',
// 	'Admin\RemarkTemplateController@update'
// )->name('remark_template.update');

// Route::delete(
// 	'default-remarks/{remark_template}',
// 	'Admin\RemarkTemplateController@destroy'
// )->name('remark_template.destroy');

// Route::get(
// 	'default-remarks/status/{remark_template}',
// 	'Admin\RemarkTemplateController@update_status'
// );



 //---------- New Comment ::Settings------------------------------------->

 //Login Sources

// Route::get(
// 	'loginSources',
// 	'Admin\LoginSourceController@index'
// )->name('loginSources.index');

// Route::get(
// 	'loginSources/create',
// 	'Admin\LoginSourceController@create'
// )->name('loginSources.create');

// Route::post(
// 	'loginSources',
// 	'Admin\LoginSourceController@store'
// )->name('loginSources.store');

// Route::get(
// 	'loginSources/edit/{id}',
// 	'Admin\LoginSourceController@edit'
// )->name('loginSources.edit');

// Route::put(
// 	'loginSources/{id}',
// 	'Admin\LoginSourceController@update'
// )->name('loginSources.update');

// Route::delete(
// 	'loginSources/{id}',
// 	'Admin\LoginSourceController@destroy'
// )->name('loginSources.destroy');



//-----------New comment :: Students Requirements--------------------

// Route::get(
// 	'student_requirements',
// 	'Admin\StudentRequirementController@index'
// )->name('student_requirements.index');

// Route::get(
// 	'student_requirements/create',
// 	'Admin\StudentRequirementController@create'
// )->name('student_requirements.create');

// Route::post(
// 	'student_requirements',
// 	'Admin\StudentRequirementController@store'
// )->name('student_requirements.store');

// Route::get(
// 	'student_requirements/{student_requirements}/edit',
// 	'Admin\StudentRequirementController@edit'
// )->name('student_requirements.edit');

// Route::put(
// 	'student_requirements/{student_requirements}',
// 	'Admin\StudentRequirementController@update'
// )->name('student_requirements.update');

// Route::delete(
// 	'student_requirements/{student_requirements}',
// 	'Admin\StudentRequirementController@destroy'
// )->name('student_requirements.destroy');

// Route::get(
// 	'student_requirements/status/{student_requirements}',
// 	'Admin\StudentRequirementController@update_status'
// );

// Student Documents Finish


 //---------- New Comment ::Settings----------------------------------


// Route::get('/countries', 'Admin\CountryController@index');
// Route::get('/countries/view/{id}', 'Admin\CountryController@show');
// Route::get('/countries/status/{id}', 'Admin\CountryController@statusUpdate');




//---------- New Comment ::Settings----------------------------------

// Route::get('/levels', 'Admin\LevelController@index');
// Route::get('/levels/create', 'Admin\LevelController@create');
// Route::post('/levels/store', ['as' => 'admin_levels_store', 'uses' => 'Admin\LevelController@store']);
// Route::get('/levels/view/{id}', 'Admin\LevelController@show');
// Route::get('/levels/edit/{id}', 'Admin\LevelController@edit');
// Route::post('/levels/update/{id}', ['as' => 'admin_levels_update', 'uses' => 'Admin\LevelController@update']);
// Route::delete('/levels/delete/{id}', ['as' => 'admin_levels_delete', 'uses' => 'Admin\LevelController@destroy']);
// Route::get('/levels/status/{id}', 'Admin\LevelController@statusUpdate');


// Route::get('/universities', 'Admin\UniversityController@index');



//---------- New Comment :: Universities------------------------------------->

Route::get('/approved-universities', 'Admin\UniversityController@approved_index');
Route::get('/pending-universities', 'Admin\UniversityController@pending_index');


Route::get('/universities/create', 'Admin\UniversityController@create');
Route::post('/universities/store', ['as' => 'admin_universities_store', 'uses' => 'Admin\UniversityController@store']);
Route::get('/universities/view/{id}', 'Admin\UniversityController@show');

Route::get('/universities/edit/{university}', 'Admin\UniversityController@edit');

Route::post(
	'universities/edit/{university}', 
	'Admin\UniversityController@update'
)->name('admin_universities_update');

Route::delete(
	'universities/delete/{id}',
	'Admin\UniversityController@destroy'
)->name('admin_universities_delete');

Route::get('/universities/status/{id}', 'Admin\UniversityController@statusUpdate');
Route::get('/universities/entry_requirements/{array}', 'Admin\UniversityController@entry_requirements');
Route::get('/universities/levels/{array}', 'Admin\UniversityController@levels');
Route::get('/universities/edit/entry_requirements/{array}', 'Admin\UniversityController@entry_requirements');
Route::get('/universities/edit/levels/{array}', 'Admin\UniversityController@levels');





//---------- New Comment ::Pathway Providers------------------------------------->

// Route::get('/university_groups', 'Admin\UniversityGroupController@index');
// Route::get('/university_groups/create', 'Admin\UniversityGroupController@create');
// Route::post('/university_groups/store', ['as' => 'admin_university_groups_store', 'uses' => 'Admin\UniversityGroupController@store']);
// Route::get('/university_groups/view/{id}', 'Admin\UniversityGroupController@show');

// Route::get(
// 	'university_groups/edit/{id}',
// 	'Admin\UniversityGroupController@edit'
// );

// Route::post('/university_groups/update/{id}', ['as' => 'admin_university_groups_update', 'uses' => 'Admin\UniversityGroupController@update']);
// Route::delete('/university_groups/delete/{id}', ['as' => 'admin_university_groups_delete', 'uses' => 'Admin\UniversityGroupController@destroy']);
// Route::get('/university_groups/status/{id}', 'Admin\UniversityGroupController@statusUpdate');
// Route::get('/university_groups/university_list/{id}', 'Admin\UniversityGroupController@university_list');
// Route::get('/university_groups/edit/university_list/{id}', 'Admin\UniversityGroupController@university_list');
// Route::get('/university_groups/university_req/{ids}', 'Admin\UniversityGroupController@university_req');
// Route::get('/university_groups/university_level/{ids}', 'Admin\UniversityGroupController@university_level');
// Route::get('/university_groups/edit/university_req/{ids}', 'Admin\UniversityGroupController@university_req');
// Route::get('/university_groups/edit/university_level/{ids}', 'Admin\UniversityGroupController@university_level');

// Route::get('/university_groups/approveUniversity/{id}', 'Admin\UniversityGroupController@approveUniversity');
// Route::delete('/university_groups/removeUniversity/{id}', ['as' => 'admin_university_groups_removeUniversity', 'uses' => 'Admin\UniversityGroupController@removeUniversity']);
// Route::get('/university_groups/addUniversity/{group_id}', 'Admin\UniversityGroupController@addUniversity');
// Route::post('/university_groups/storeUniversity', ['as' => 'admin_university_groups_storeUniversity', 'uses' => 'Admin\UniversityGroupController@storeUniversity']);



//---------- New Comment ::Settings------------------------------------->

// Route::get('/course_groups', 'Admin\CourseGroupController@index');
// Route::get('/course_groups/create', 'Admin\CourseGroupController@create');
// Route::post('/course_groups/store', ['as' => 'admin_course_groups_store', 'uses' => 'Admin\CourseGroupController@store']);
// Route::get('/course_groups/view/{id}', 'Admin\CourseGroupController@show');
// Route::get('/course_groups/edit/{id}', 'Admin\CourseGroupController@edit');
// Route::post('/course_groups/update/{id}', ['as' => 'admin_course_groups_update', 'uses' => 'Admin\CourseGroupController@update']);
// Route::delete('/course_groups/delete/{id}', ['as' => 'admin_course_groups_delete', 'uses' => 'Admin\CourseGroupController@destroy']);
// Route::get('/course_groups/status/{id}', 'Admin\CourseGroupController@statusUpdate');




//---------- New Comment ::Settings------------------------------------->

// Route::get('/courses', 'Admin\CourseController@index');
// Route::get('/courses/create', 'Admin\CourseController@create');
// Route::post('/courses/store', ['as' => 'admin_courses_store', 'uses' => 'Admin\CourseController@store']);
// Route::get('/courses/view/{id}', 'Admin\CourseController@show');
// Route::get('/courses/edit/{id}', 'Admin\CourseController@edit');
// Route::post('/courses/update/{id}', ['as' => 'admin_courses_update', 'uses' => 'Admin\CourseController@update']);
// Route::delete('/courses/delete/{id}', ['as' => 'admin_courses_delete', 'uses' => 'Admin\CourseController@destroy']);
// Route::get('/courses/status/{id}', 'Admin\CourseController@statusUpdate');
// Route::get('/courses/university_list/{id}', 'Admin\CourseController@university_list');
// Route::get('/courses/entry_requirements/{array}', 'Admin\CourseController@entry_requirements');
// Route::get('/courses/levels/{array}', 'Admin\CourseController@levels');
// Route::get('/courses/edit/entry_requirements/{array}', 'Admin\CourseController@entry_requirements');
// Route::get('/courses/edit/levels/{array}', 'Admin\CourseController@levels');
// Route::get('/courses/course_level/{id}', 'Admin\CourseController@course_level');
// Route::get('/courses/edit/course_level/{id}', 'Admin\CourseController@course_level');



//---------- New Comment ::Settings------------------------------------->


// Route::get('/documents', 'Admin\DocumentController@index');
// Route::get('/documents/create', 'Admin\DocumentController@create');
// Route::post('/documents/store', ['as' => 'admin_documents_store', 'uses' => 'Admin\DocumentController@store']);
// Route::get('/documents/view/{id}', 'Admin\DocumentController@show');
// Route::get('/documents/edit/{id}', 'Admin\DocumentController@edit');
// Route::post('/documents/update/{id}', ['as' => 'admin_documents_update', 'uses' => 'Admin\DocumentController@update']);
// Route::delete('/documents/delete/{id}', ['as' => 'admin_documents_delete', 'uses' => 'Admin\DocumentController@destroy']);
// Route::get('/documents/status/{id}', 'Admin\DocumentController@statusUpdate');
// Route::get('/documents/list/{id}/{ic}', 'Admin\DocumentController@list_input');



//---------- New Comment ::Configuration------------------------------------->


// Route::get('/packages', 'Admin\PackageController@index');
// Route::get('/packages/create', 'Admin\PackageController@create');
// Route::post('/packages/store', ['as' => 'packages_store', 'uses' => 'Admin\PackageController@store']);
// Route::get('/packages/view/{id}', 'Admin\PackageController@show');
// Route::get('/packages/edit/{id}', 'Admin\PackageController@edit');
// Route::post('/packages/update/{id}', ['as' => 'packages_update', 'uses' => 'Admin\PackageController@update']);
// Route::delete('/packages/delete/{id}', ['as' => 'packages_delete', 'uses' => 'Admin\PackageController@destroy']);
// Route::get('/packages/status/{id}', 'Admin\PackageController@statusUpdate');

// Route::get(
// 	'package-addons',
// 	'Admin\PackageController@package_addons'
// )->name('package-addons');

// Route::delete(
// 	'package-addons/{package_addon}/delete',
// 	'Admin\PackageController@package_addon_delete'
// )->name('package-addon-delete');

// Route::get('/coupons', 'Admin\CouponController@index');
// Route::get('/coupons/create', 'Admin\CouponController@create');
// Route::post('/coupons/store', ['as' => 'coupons_store', 'uses' => 'Admin\CouponController@store']);
// Route::get('/coupons/view/{id}', 'Admin\CouponController@show');
// Route::get('/coupons/edit/{id}', 'Admin\CouponController@edit');
// Route::post('/coupons/update/{id}', ['as' => 'coupons_update', 'uses' => 'Admin\CouponController@update']);
// Route::delete('/coupons/delete/{id}', ['as' => 'coupons_delete', 'uses' => 'Admin\CouponController@destroy']);
// Route::get('/coupons/status/{id}', 'Admin\CouponController@statusUpdate');


//---------- New Comment ::Settings------------------------------------->

// Route::get('/language_tests', 'Admin\LanguageTestController@index');
// Route::get('/language_tests/create', 'Admin\LanguageTestController@create');
// Route::post('/language_tests/store', ['as' => 'admin_language_tests_store', 'uses' => 'Admin\LanguageTestController@store']);
// Route::get('/language_tests/view/{id}', 'Admin\LanguageTestController@show');
// Route::get('/language_tests/edit/{id}', 'Admin\LanguageTestController@edit');
// Route::post('/language_tests/update/{id}', ['as' => 'admin_language_tests_update', 'uses' => 'Admin\LanguageTestController@update']);
// Route::delete('/language_tests/delete/{id}', ['as' => 'admin_language_tests_delete', 'uses' => 'Admin\LanguageTestController@destroy']);
// Route::get('/language_tests/status/{id}', 'Admin\LanguageTestController@statusUpdate');



//---------- New Comment ::Configuration------------------------------------->


// For Task Type
// Route::get('/taskcategory', 'Admin\TaskCategoryController@index');
// Route::get('/taskcategory/create', 'Admin\TaskCategoryController@create');
// Route::post('/taskcategory/store', ['as' => 'taskcategory_store', 'uses' => 'Admin\TaskCategoryController@store']);
// Route::get('/taskcategory/view/{id}', 'Admin\TaskCategoryController@show');

// Route::get('/taskcategory/edit/{id}', 'Admin\TaskCategoryController@edit');
// Route::post('/taskcategory/update/{id}', ['as' => 'taskcategory_update', 'uses' => 'Admin\TaskCategoryController@update']);
// Route::delete('/taskcategory/delete/{id}', ['as' => 'taskcategory_delete', 'uses' => 'Admin\TaskCategoryController@destroy']);
// Route::get('/taskcategory/status/{id}', 'Admin\TaskCategoryController@statusUpdate');





 //---------- New Comment ::Settings------------------------------------->

//For Channels
// Route::get('/channels', 'Admin\ChannelController@index');
// Route::get('/channels/create', 'Admin\ChannelController@create');
// Route::post('/channels/store', ['as' => 'channels_store', 'uses' => 'Admin\ChannelController@store']);
// Route::get('/channels/view/{id}', 'Admin\ChannelController@show');
// Route::get('/channels/edit/{id}', 'Admin\ChannelController@edit');
// Route::post('/channels/update/{id}', ['as' => 'channels_update', 'uses' => 'Admin\ChannelController@update']);
// Route::delete('/channels/delete/{id}', ['as' => 'channels_delete', 'uses' => 'Admin\ChannelController@destroy']);
// Route::get('/channels/status/{id}', 'Admin\ChannelController@statusUpdate');



//---------- New Comment ::Settings------------------------------------->

//For Videos
// Route::get('/videos', 'Admin\VideoController@index');
// Route::get('/video/create', 'Admin\VideoController@create');
// Route::post('/video/store', ['as' => 'video_store', 'uses' => 'Admin\VideoController@store']);
// Route::get('/video/status/{id}', 'Admin\VideoController@statusUpdate');
// Route::delete('/video/delete/{id}', ['as' => 'video_delete', 'uses' => 'Admin\VideoController@destroy']);
// Route::get('/video/edit/{id}', 'Admin\VideoController@edit');
// Route::post('/video/update/{id}', ['as' => 'video_update', 'uses' => 'Admin\VideoController@update']);

/////////////////////////////




//---------- New Comment ::Settings------------------------------------->

//Course Level

// Route::get('/course_levels', 'Admin\CourseLevelController@index');
// Route::get('/course_levels/create', 'Admin\CourseLevelController@create');
// Route::post('/course_levels/store', ['as' => 'course_levels_add', 'uses' => 'Admin\CourseLevelController@store']);
// Route::get('/course_levels/view/{id}', 'Admin\CourseLevelController@show');
// Route::get('/course_levels/edit/{id}', 'Admin\CourseLevelController@edit');
// Route::post('/course_levels/update/{id}', ['as' => 'course_levels_updated', 'uses' => 'Admin\CourseLevelController@update']);
// Route::delete('/course_levels/delete/{id}', ['as' => 'course_groups_deleted', 'uses' => 'Admin\CourseLevelController@destroy']);
// Route::get('/course_levels/status/{id}', 'Admin\CourseLevelController@statusUpdate');

// Route::get('/course_levels/serial', 'Admin\CourseLevelController@serial');
// Route::post('/course_levels/serial_update', ['as' => 'course_levels_serials', 'uses' => 'Admin\CourseLevelController@course_levels_serial']);




//---------- New Comment ::Settings------------------------------------->

//Visa Type 

// Route::get('/visa_types', 'Admin\VisaTypeController@index');
// Route::get('/visa_types/create', 'Admin\VisaTypeController@create');
// Route::post('/visa_types/store', ['as' => 'visa_types_stores', 'uses' => 'Admin\VisaTypeController@store']);
// Route::get('/visa_types/view/{id}', 'Admin\VisaTypeController@show');
// Route::get('/visa_types/edit/{id}', 'Admin\VisaTypeController@edit');
// Route::post('/visa_types/update/{id}', ['as' => 'visa_types_updated', 'uses' => 'Admin\VisaTypeController@update']);
// Route::delete('/visa_types/delete/{id}', ['as' => 'visa_types_deleted', 'uses' => 'Admin\VisaTypeController@destroy']);
// Route::get('/visa_types/status/{id}', 'Admin\VisaTypeController@statusUpdate'); 



///////////////////////////

//M. Coms Purpose

// Route::get('/companyComsPurpose', 'Admin\CompanyComsPurposeController@index');
// Route::get('/companyComsPurpose/create', 'Admin\CompanyComsPurposeController@create');
// Route::post('/companyComsPurpose/store', ['as' => 'companyComsPurpose_store', 'uses' => 'Admin\CompanyComsPurposeController@store']);
// Route::get('/companyComsPurpose/view/{id}', 'Admin\CompanyComsPurposeController@show');
// Route::get('/companyComsPurpose/edit/{id}', 'Admin\CompanyComsPurposeController@edit');
// Route::post('/companyComsPurpose/update/{id}', ['as' => 'companyComsPurpose_update', 'uses' => 'Admin\CompanyComsPurposeController@update']);
// Route::delete('/companyComsPurpose/delete/{id}', ['as' => 'companyComsPurpose_delete', 'uses' => 'Admin\CompanyComsPurposeController@destroy']);
// Route::get('/companyComsPurpose/status/{id}', 'Admin\CompanyComsPurposeController@statusUpdate');




//M. Task Type

// Route::get('/companyTaskType', 'Admin\CompanyTaskTypeController@index');
// Route::get('/companyTaskType/create', 'Admin\CompanyTaskTypeController@create');
// Route::post('/companyTaskType/store', ['as' => 'companyTaskType_store', 'uses' => 'Admin\CompanyTaskTypeController@store']);
// Route::get('/companyTaskType/view/{id}', 'Admin\CompanyTaskTypeController@show');
// Route::get('/companyTaskType/edit/{id}', 'Admin\CompanyTaskTypeController@edit');
// Route::post('/companyTaskType/update/{id}', ['as' => 'companyTaskType_update', 'uses' => 'Admin\CompanyTaskTypeController@update']);
// Route::delete('/companyTaskType/delete/{id}', ['as' => 'companyTaskType_delete', 'uses' => 'Admin\CompanyTaskTypeController@destroy']);
// Route::get('/companyTaskType/status/{id}', 'Admin\CompanyTaskTypeController@statusUpdate');


//////----- Tickets-----///////////

Route::get('/department', 'Admin\TicketDepartmentController@index');
Route::get('/department/create', 'Admin\TicketDepartmentController@create');
Route::post('/department/store', ['as' => 'department_store', 'uses' => 'Admin\TicketDepartmentController@store']);
Route::get('/department/view/{id}', 'Admin\TicketDepartmentController@show');
Route::get('/department/edit/{id}', 'Admin\TicketDepartmentController@edit');
Route::post('/department/update/{id}', ['as' => 'department_update', 'uses' => 'Admin\TicketDepartmentController@update']);
Route::delete('/department/delete/{id}', ['as' => 'department_delete', 'uses' => 'Admin\TicketDepartmentController@destroy']);
Route::get('/department/status/{id}', 'Admin\TicketDepartmentController@statusUpdate');

Route::get('/products', 'Admin\TicketProductController@index');
Route::get('/products/create', 'Admin\TicketProductController@create');
Route::post('/products/store', ['as' => 'products_store', 'uses' => 'Admin\TicketProductController@store']);
Route::get('/products/view/{id}', 'Admin\TicketProductController@show');
Route::get('/products/edit/{id}', 'Admin\TicketProductController@edit');
Route::post('/products/update/{id}', ['as' => 'products_update', 'uses' => 'Admin\TicketProductController@update']);
Route::delete('/products/delete/{id}', ['as' => 'products_delete', 'uses' => 'Admin\TicketProductController@destroy']);
Route::get('/products/status/{id}', 'Admin\TicketProductController@statusUpdate');

Route::get('/ticket-priority', 'Admin\TicketPriorityController@index');
Route::get('/ticket-priority/create', 'Admin\TicketPriorityController@create');
Route::post('/ticket-priority/store', ['as' => 'priority_store', 'uses' => 'Admin\TicketPriorityController@store']);
Route::get('/ticket-priority/view/{id}', 'Admin\TicketPriorityController@show');
Route::get('/ticket-priority/edit/{id}', 'Admin\TicketPriorityController@edit');
Route::post('/ticket-priority/update/{id}', ['as' => 'priority_update', 'uses' => 'Admin\TicketPriorityController@update']);
Route::delete('/ticket-priority/delete/{id}', ['as' => 'priority_delete', 'uses' => 'Admin\TicketPriorityController@destroy']);
Route::get('/ticket-priority/status/{id}', 'Admin\TicketPriorityController@statusUpdate');


Route::get('/ticket-tags', 'Admin\TicketTagsController@index');
Route::get('/ticket-tags/create', 'Admin\TicketTagsController@create');
Route::post('/ticket-tags/store', 'Admin\TicketTagsController@store')->name('tags_store'); 
Route::get('/ticket-tags/edit/{id}', 'Admin\TicketTagsController@edit');
Route::post('/ticket-tags/update/{id}', ['as' => 'tags_update', 'uses' => 'Admin\TicketTagsController@update']);
Route::delete('/ticket-tags/delete/{id}', ['as' => 'tags_delete', 'uses' => 'Admin\TicketTagsController@destroy']);
Route::get('/ticket-tags/status/{id}', 'Admin\TicketTagsController@statusUpdate');

// //Problem Area

Route::get('/problem-area', 'Admin\ProblemAreaController@index');
Route::get('/problem-area/create', 'Admin\ProblemAreaController@create');
Route::post('/problem-area/store', ['as' => 'problem_area_store', 'uses' => 'Admin\ProblemAreaController@store']);
Route::get('/problem-area/view/{id}', 'Admin\ProblemAreaController@show');
Route::get('/problem-area/edit/{id}', 'Admin\ProblemAreaController@edit');
Route::post('/problem-area/update/{id}', ['as' => 'problem_area_update', 'uses' => 'Admin\ProblemAreaController@update']);
Route::delete('/problem-area/delete/{id}', ['as' => 'problem_area_delete', 'uses' => 'Admin\ProblemAreaController@destroy']);

Route::get(
	'module-wise-parent-problem-area',
	'Admin\ProblemAreaController@module_wise_parent_problem_area'
)->name('module-wise-parent-problem-area');

//////-- Payment Purpose-------////////
Route::get(
	'payment-purpose',
	'Admin\LeadInitialPaymentController@index'
)->name('payment-purpose.index');

Route::get(
	'payment-purpose/create',
	'Admin\LeadInitialPaymentController@create'
)->name('payment-purpose.create');

Route::post(
	'payment-purpose',
	'Admin\LeadInitialPaymentController@store'
)->name('payment-purpose.store');

Route::get(
	'payment-purpose/{payment_purpose}/edit',
	'Admin\LeadInitialPaymentController@edit'
)->name('payment-purpose.edit');

Route::put(
	'payment-purpose/{payment_purpose}',
	'Admin\LeadInitialPaymentController@update'
)->name('payment-purpose.update');

Route::delete(
	'payment-purpose/{payment_purpose}',
	'Admin\LeadInitialPaymentController@destroy'
)->name('payment-purpose.destroy');

Route::get(
	'payment-purpose/status/{payment_purpose}',
	'Admin\LeadInitialPaymentController@update_status'
);

//-----------New comment :: settings------------

//New Permissions
Route::get('/new-permissions', 'Admin\PermissionController@new_permission');
Route::get(
	'parent-permission',
	'Admin\PermissionController@parent_permission'
)->name('parent-permission');

Route::delete('/new-permissions/delete/{id}', 'Admin\PermissionController@destroyParentPermission')->name('new-permission-delete');





//Role
 
//Route::get('/roles', 'Admin\RoleController@index');
// Route::get('/roles/create', 'Admin\RoleController@create_role');
// Route::post('/roles/store', ['as' => 'admin_roles_store', 'uses' => 'Admin\RoleController@store']);
// Route::get('/roles/view/{id}', 'Admin\RoleController@show');
// Route::get('/roles/edit/{id}', 'Admin\RoleController@edit');
// Route::post('/roles/update/{id}', ['as' => 'admin_roles_update', 'uses' => 'Admin\RoleController@update']);
// Route::delete('/roles/delete/{id}', ['as' => 'admin_roles_delete', 'uses' => 'Admin\RoleController@destroy']);

 



//-----------New comment :: Configuration------------


// For Permissions

// Route::get('/permissions', 'Admin\PermissionController@index');
// Route::get('/permissions/create', 'Admin\PermissionController@create');

// Route::post(
// 	'permissions/store',
// 	'Admin\PermissionController@store'
// )->name('permissions_store');

// Route::get('/permissions/view/{id}', 'Admin\PermissionController@show');
// Route::get('/permissions/status/{id}', 'Admin\PermissionController@statusUpdate');
// Route::get('/permissions/edit/{id}', 'Admin\PermissionController@edit');
// Route::post('/permissions/update/{id}', ['as' => 'permissions_update', 'uses' => 'Admin\PermissionController@update']);

// Route::delete('/permissions/delete/{id}', ['as' => 'permissions_delete', 'uses' => 'Admin\PermissionController@destroy']);

// Route::get('/default-permissions', 'Admin\PermissionController@default_permissions');

Route::get(
	'modal/{name}',
	'Admin\ModalController@get'
)->name('modal-get');

Route::post(
	'modal/{name}',
	'Admin\ModalController@post'
)->name('modal-post');

Route::get(
	'ajax/{name}',
	'Admin\AjaxController@get'
)->name('ajax-get');

Route::post(
	'ajax/{name}',
	'Admin\AjaxController@post'
)->name('ajax-post');

Route::any(
	'sub-content/{name}',
	'Admin\SubContentController@get'
)->name('sub-content');


//---------- New Comment ::Appointments------------------------------------->

// Route::get(
// 'appointments/{tab?}', 'Admin\AdminController@appointments'
// )->name('appointments');

// Route::get(
// 	'appointments/{appointment}/details',
// 	'Admin\AdminController@appointment_details'
// )->name('appointment-details');




Route::get(
	'tasks', 'Admin\AdminController@tasks'
)->name('tasks'); 

Route::get(
	'tasks-report-view', 'Admin\AdminController@tasks_report'
)->name('tasks-report');

Route::get(
	'tasks-employee-view', 'Admin\AdminController@tasks_overview'
)->name('tasks-overview'); 

Route::get(
	'choose-one', 'HomeController@choose_one'
)->name('choose_one');

Route::post(
	'upload-company-logo','Admin\MemberController@upload_company_logo'
)->name('upload-company-logo');




//---------- New Comment ::Local Universities------------------------------------->


// Route::get('/local-universities', 'Admin\UniversityController@local_university_index');
// Route::get('/local-universities/create', 'Admin\UniversityController@local_university_create');
// Route::post('/local-universities/store', 'Admin\UniversityController@local_university_store')->name('local_university_store');
// Route::get('/local-universities/view/{id}', 'Admin\UniversityController@local_university_show');
// Route::get('/local-universities/edit/{id}', 'Admin\UniversityController@local_university_edit');
// Route::post('/local-universities/update/{id}', 'Admin\UniversityController@local_university_update')->name('local_universities_update');
// Route::delete('/local-universities/delete/{id}','Admin\UniversityController@destroy_local_university')->name('local_university_delete');
// Route::get('/local-universities/status/{id}', 'Admin\UniversityController@localUniStatusUpdate');

 




// }); //End of milleware admin

/* Route::group([
	'middleware'=>['admin'],
	'namespace'=>'Admin',
	'prefix'=>'marketing-suits',
	'as'=>'mkts.' //Marketing Suits short form
], function(){

	Route::get(
		'/', 'MarketingSuitsController@index'
	)->name('index');

	Route::get(
		'{batch_email}/sample',
		'MarketingSuitsController@sample_email'
	)->name('details');

}); */

// OLD Sales Suits
Route::group([
	'middleware'=>['admin'],
	'namespace'=>'Admin',
	'prefix'=>'sales-suits',
	'as'=>'slsts.' //Sales Suits short form
], function(){

	Route::get(
		'/', 'SalesSuitsController@index'
	)->name('index'); 

	Route::get('/remarks/delete/{id}', 'SalesSuitsController@agency_remarks_delete'); 
	Route::get('/remarks/remarks_pin/{id}', 'SalesSuitsController@remarks_pin_update'); 
	Route::get('taskStatusUpdate/{sval}/{id}', 'SalesSuitsController@statusUpdate'); 
	Route::get('get_taskComment/{task_id}', 'SalesSuitsController@getComment'); 
	
	Route::post('store_tasks_comment', 'SalesSuitsController@remarks')->name('admin_member_store_tasks_comment'); 
	Route::get('task_comment_update/{id}/{remarks}', 'SalesSuitsController@task_comment_update');
	Route::get('taskComment/pin_update/{pin_val}/{id}', 'SalesSuitsController@pinUpdate');

	Route::get('edit_tasks/{id}', 'SalesSuitsController@edit_tasks'); 
	Route::get('update_tasks/{id}', 'SalesSuitsController@update_tasks')->name('admin_agency_update_tasks');  
	 
});



// New Sales Suits
Route::group([
	'middleware'=>['admin'],
	'namespace'=>'Admin',
	'prefix'=>'sales-suites',
	'as'=>'slstes.' //Sales Suites short form
], function(){

	Route::get(
		'/', 'SalesSuitsController@list'
	)->name('list'); 

	Route::get(
			'/profile/{id}',
			'SalesSuitsController@profile'
		);

	Route::post(
			'/sales_image_store',
			'SalesSuitsController@image_store'
		)->name('sales_image_store');


	Route::get(
			'/application_accept/{id}',
			'SalesSuitsController@application_accept'
		);

	Route::get(
			'/converted/{id}',
			'SalesSuitsController@converted'
		);

	Route::post('import', 'SalesSuitsController@importExcelFile')->name('import');

	Route::post(
			'/tag',
			'SalesSuitsController@tags'
		)->name('tag');
});



//----------------New comment ::settings----------------------------------


// Franchise Companies

// Route::get('/franchise-companies', 'Admin\FranchiseCompanyController@index');
// Route::get('/franchise-companies/create', 'Admin\FranchiseCompanyController@create');
// Route::post('/franchise-companies/store', ['as' => 'franchise_companies_store', 'uses' => 'Admin\FranchiseCompanyController@store']);
// Route::get('/franchise-companies/view/{id}', 'Admin\FranchiseCompanyController@show');
// Route::get('/franchise-companies/edit/{id}', 'Admin\FranchiseCompanyController@edit');
// Route::post('/franchise-companies/update/{id}', ['as' => 'franchise_companies_update', 'uses' => 'Admin\FranchiseCompanyController@update']);
// Route::delete('/franchise-companies/delete/{id}', ['as' => 'franchise_companies_delete', 'uses' => 'Admin\FranchiseCompanyController@destroy']);
// Route::get('/franchise-companies/status/{id}', 'Admin\FranchiseCompanyController@statusUpdate');



// Franchise User

// Route::get('/franchise-user', 'Admin\FranchiseCompanyController@franchise_user_list');
// Route::get('/franchise-user/create', 'Admin\FranchiseCompanyController@create_franchise_user');
// Route::post('/franchise-user/store', ['as' => 'franchise_user_store', 'uses' => 'Admin\FranchiseCompanyController@store_franchise_user']);
// Route::get('/franchise-user/view/{id}', 'Admin\FranchiseCompanyController@show');
// Route::get('/franchise-user/edit/{id}', 'Admin\FranchiseCompanyController@edit_franchise_user');
// Route::post('/franchise-user/update/{id}', ['as' => 'franchise_user_update', 'uses' => 'Admin\FranchiseCompanyController@update_franchise_user']);
// Route::delete('/franchise-user/delete/{id}', ['as' => 'franchise_user_delete', 'uses' => 'Admin\FranchiseCompanyController@franchise_user_delete']);
// Route::get('/franchise-user/status/{id}', 'Admin\FranchiseCompanyController@statusUpdate');


// Route::get('/company-wise-franchise-user/{id}', 'Admin\FranchiseCompanyController@company_wise_franchise_user');


// Route::get('mail-sent-report', 'Admin\MemberController@mail_sent_report');

/* Route::get(
	'newsletter', 'HomeController@newsletter'
); */

Route::get(
	'request', 'HomeController@request'
);
Route::get(
	'demo-request', 'HomeController@demo_request'
);
Route::get(
	'training-request', 'HomeController@training_request'
);
// Route::get(
// 	'support', 'HomeController@support'
// );

Route::group([
	'middleware'=>['admin'],
	'namespace'=>'Admin',
	'prefix'=>'newsletter',
	'as'=>'mkts.' //Marketing Suits short form
], function(){

	Route::get(
		'/', 'MarketingSuitsController@index'
	)->name('index');

	Route::get(
		'{batch_email}/sample',
		'MarketingSuitsController@sample_email'
	)->name('details');

});

Route::group([
	'middleware'=>['admin'],
	'namespace'=>'Admin',
	'prefix'=>'drip-campaign',
	'as'=>'mkts.' //Marketing Suits short form
], function(){

	Route::get(
		'/', 'DripCampaignController@index'
	)->name('index');

	Route::get(
		'{batch_email}/sample',
		'DripCampaignController@sample_email'
	)->name('details');

});

Route::group([
	'middleware'=>['admin'],
	'namespace'=>'Admin',
	'prefix'=>'email-campaign',
	'as'=>'emcamp.' //Marketing Suits short form
], function(){
	Route::get(
		'/email-campaign-list',
		'EmailCampaignController@index'
	)->name('email-campaign-list');

	Route::get(
		'/create-email-campaign',
		'EmailCampaignController@create'
	)->name('create-email-campaign');

	Route::post(
		'/import-email',
		'EmailCampaignController@store'
	)->name('import-email');

	Route::get(
		'/update-email-campaign/{id}',
		'EmailCampaignController@show'
	)->name('update-email-campaign');

	Route::get(
		'/edit-email-campaign/{id}',
		'EmailCampaignController@edit'
	)->name('edit-email-campaign');

	Route::post(
		'/update-email-campaign',
		'EmailCampaignController@update'
	)->name('update-email-campaign');

	Route::get(
		'{sales_simple_email}/sales-sample-eamil',
		'EmailCampaignController@sales_sample_email'
	)->name('sales-sample-email-details');
});


Route::group([
	'middleware'=>['admin'],
	'namespace'=>'Admin',
], function(){
	Route::get('lead-create-login-record-count','AdminController@lead_login_job');
});

Route::group([
	'middleware'=>['admin'],
	'namespace'=>'Admin',
], function(){
	Route::get('agent-acitivity-count','AdminController@agent_acivity_job');
});

// User Manual Routes
Route::group(['prefix' => 'table_content', 'as' => 'table_content.'], function() {
    // Existing routes
    Route::get('list', 'Admin\UserManualTableContentController@index')->name('table_content_list');
    Route::get('create', 'Admin\UserManualTableContentController@create')->name('table_content_create');
    Route::post('store', 'Admin\UserManualTableContentController@store')->name('table_content_store');
    Route::get('edit/{id}', 'Admin\UserManualTableContentController@edit')->name('table_content_edit');
    Route::put('update/{id}', 'Admin\UserManualTableContentController@update')->name('table_content_update');
	Route::get('delete/{id}', 'Admin\UserManualTableContentController@destroy')->name('table_content_delete');
	Route::post('status', 'Admin\UserManualTableContentController@toggleStatus')->name('table_content_status_update');    
});


// User Manual Routes
Route::group(['prefix' => 'content_upload', 'as' => 'content_upload.'], function() {
    // Existing routes
    Route::get('list', 'Admin\UserManualContentUploadController@index')->name('content_upload_list');
    Route::get('create', 'Admin\UserManualContentUploadController@create')->name('content_upload_create');
    Route::post('store', 'Admin\UserManualContentUploadController@store')->name('content_upload_store');
    Route::get('edit/{id}', 'Admin\UserManualContentUploadController@edit')->name('content_upload_edit');
    Route::put('update/{id}', 'Admin\UserManualContentUploadController@update')->name('content_upload_update');
	Route::get('delete/{id}', 'Admin\UserManualContentUploadController@destroy')->name('content_upload_delete');
	// Route::get('status', 'Admin\UserManualContentUploadController@toggleStatus');

	Route::get('status/{id}', 'Admin\UserManualContentUploadController@toggleStatus');
    
    // New routes for chapter/subchapter operations
    Route::get('get_sub_chapters', 'Admin\UserManualContentUploadController@getSubChapters')->name('get_sub_chapters');
    Route::get('get_sub_chapter_content', 'Admin\UserManualContentUploadController@getSubChapterContent')->name('get_sub_chapter_content');
});

// User Manual note Routes
Route::group(['prefix' => 'user_manual_note', 'as' => 'user_manual_note.'], function() {
	// Existing routes
	Route::get('list', 'Admin\UserManualNoteController@index')->name('user_manual_note_list');
	Route::get('create', 'Admin\UserManualNoteController@create')->name('user_manual_note_create');
	Route::post('store', 'Admin\UserManualNoteController@store')->name('user_manual_note_store');
	Route::get('edit/{id}', 'Admin\UserManualNoteController@edit')->name('user_manual_note_edit');
	Route::put('update/{id}', 'Admin\UserManualNoteController@update')->name('user_manual_note_update');
	Route::get('delete/{id}', 'Admin\UserManualNoteController@destroy')->name('user_manual_note_delete');
	Route::get('status', 'Admin\UserManualNoteController@toggleStatus')->name('user_manual_note_status_update');    

	Route::get('get_sub_chapters', 'Admin\UserManualNoteController@getSubChapters')->name('get_sub_chapters');
    Route::get('get_sub_chapter_content', 'Admin\UserManualNoteController@getSubChapterContent')->name('get_sub_chapter_content');
});

Route::get('manual-note-structure', 'Admin\UserManualNoteController@user_guideline');

Route::get('manual-note', 'Admin\UserManualNoteController@getManualNote');

Route::get('feature-analysis', 'Admin\SalesSuitsController@featureAnalysis');

Route::get('export-feature-usage', 'Admin\SalesSuitsController@exportFeatureUsageReport');




 
 





 
 
		
 

 

 
 






