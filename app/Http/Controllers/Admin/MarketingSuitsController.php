<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Helpers\PageSL;
use App\Models\BatchEmail;
use App\Mail\Admin\AdminBatchEmail;

class MarketingSuitsController extends Controller{

	public function index(){

		$auth_admin=auth_user('admin');

		if(!in_array($auth_admin->type, [1, 5])){
			abort(404);
		}

		$data=[
			'api_token'=>$auth_admin->api_token
		];
		
		return view('admin.marketing_suits.index', $data);

	}

	public function sample_email(BatchEmail $batch_email){

		$mail=new AdminBatchEmail($batch_email);

		return $mail->with([
			'to_email'=>'example@gmail.com'
		]);

	}

}
