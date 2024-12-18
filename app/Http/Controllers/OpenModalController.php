<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OpenModalController extends Controller{

	public function page(Request $req, $name){

		$data=[
			'page'=>$page,
			'carbon'=>new \Carbon\Carbon
		];

		if($name=="add_edit_admin_appointment"){

			$auth_admin=model('Admin')::find($req->auth_admin_id);
			$data['auth_admin']=$auth_admin; 

			$timezone=$auth_admin->last_logged_timezone;

			if(empty($timezone)) $timezone='UTC';

			$data['timezone']=$timezone;

			if($req->id){

				$appointment=model('Appointment')::find($req->id);

			}else $appointment=new \App\Models\Appointment;

			$data['appointment']=$appointment;

			$data['admins']=model('Admin')::where([
				'status'=>1,
			])->orderBy('name')->get();

			$data['services']=model('Service')::where([
				'status'=>1
			])->orderBy('name')->get();

			$hours=array_merge(range(9 ,12), range(1, 9));
			$data['hours']=[];

			foreach($hours as $hour){
				if($hour < 10){
					array_push($data['hours'], '0'.$hour);
				}else{
					array_push($data['hours'], $hour);
				}
			}

			$minutes=range(0, 59, 5);
			$data['minutes']=[];

			foreach($minutes as $minute){
				if($minute < 10){
					array_push($data['minutes'], '0'.$minute);
				}else{
					array_push($data['minutes'], $minute);
				}
			}			

			$data['am_pm']=['AM', 'PM'];

			$data['length']=range(10, 120, 10);

			$data['countries']=model('Country')::select('id', 'name')->pluck('name', 'id');

		}elseif($name=="change_admin_appointment_status"){

            $appointment=model('Appointment')::find($req->appointment_id);

            $data['appointment']=$appointment;

            $data['admins']=model('Admin')::where([
                'status'=>1
            ])->orderBy('name')->get();

           $data['length']=range(10, 120, 10);

           $data['auth_admin']=model('Admin')::find($req->auth_admin_id);

		}elseif($name=="change_admin_client_appointment_status"){

			$data['client']=model(
				'AppointmentClient'
			)::find($req->client_id);
			
			$data['api_token']=$req->api_token;

		}elseif($name=="add_edit_admin_task"){

			$auth_admin=model('Admin')::where([
				'api_token'=>$req->api_token
			])->whereNotNull('api_token')->first();

			$data['api_token']=$req->api_token;

            $responsible_person_ids=collect([]);
            $assisting_person_ids=collect([]);
            $following_person_ids=collect([]);
            $sub_tasks=collect([]);

            if($req->id){

                $admin_task=model('AdminTask')::find($req->id);

                $responsible_person_ids=model(
                	'AdminTaskRelatedAdmin'
                )::where([
                    'type'=>'Responsible Person',
                    'admin_task_id'=>$admin_task->id
                ])->pluck('admin_id');

                $assisting_person_ids=model(
                	'AdminTaskRelatedAdmin'
                )::where([
                    'type'=>'Assisting',
                    'admin_task_id'=>$admin_task->id
                ])->pluck('admin_id');

                $following_person_ids=model(
                	'AdminTaskRelatedAdmin'
                )::where([
                    'type'=>'Following',
                    'admin_task_id'=>$admin_task->id
                ])->pluck('admin_id');

                $sub_tasks=model('AdminSubTask')::with(
                	'editor'
                )->where([
                    'admin_task_id'=>$admin_task->id
                ])->get();

            }else $admin_task=new \App\Models\AdminTask;

            $data['admin_task']=$admin_task;

            $data['users']=model('Admin')::where([
                'status'=>1
            ])->select(
                'id', 'name'
            )->orderBy('name')->pluck('name', 'id');

            $task_open_time=strtotime('09:00 AM');
            $task_close_time=strtotime('09:00 PM');

            $task_times=[];

            for($i=$task_open_time; $i<$task_close_time; $i+=1800){

                array_push($task_times, date("h:i A", $i));

            }

            $data['task_times']=$task_times;

            $data['task_categories']=model('AdminTaskCategory')::where([
                'status'=>1
            ])->select(
                'id', 'name', 'task_time'
            )->get();

            $data['responsible_person_ids']=$responsible_person_ids;
            $data['assisting_person_ids']=$assisting_person_ids;
            $data['following_person_ids']=$following_person_ids;

            $data['sub_tasks']=$sub_tasks;

		}elseif($name=="admin_task_details"){

			$auth_admin=model('Admin')::where(
				'api_token', $req->api_token
			)->first();

			$data['api_token']=$req->api_token;

			$admin_task=model('AdminTask')::find($req->id);

			$data['admin_task']=$admin_task;

			$data['responsible_person']=$admin_task->responsible_person;
			$data['assisting']=$admin_task->assisting;
			$data['following']=$admin_task->following;

			$data['sub_tasks']=$admin_task->sub_tasks;

			$data['task_remarks']=$admin_task->task_remarks;

			$data['task_logs']=model('AdminCrudOperation')::where([
				'module_type'=>'Task',
				'module_id'=>$admin_task->id
			])->get();


		}elseif($name=="assign_franchise_to_company"){

			$data['api_token']=auth_user('admin')->api_token;
			$data['company']=model('Company')::find($req->company_id);
			$data['franchises']=model('FranchiseCompany')::get();

		}elseif($name=="add_sales_admin_appointment"){

			$auth_admin=model('Admin')::find($req->auth_admin_id);
			$data['auth_admin']=$auth_admin;

			$data['sales_agency'] =model('SalesNewAgent')::find($req->sales_id);  

			$timezone=$auth_admin->last_logged_timezone;

			if(empty($timezone)) $timezone='UTC';

			$data['timezone']=$timezone; 

			$data['admins']=model('Admin')::where([
				'status'=>1,
			])->orderBy('name')->get();

			$data['services']=model('Service')::where([
				'status'=>1
			])->orderBy('name')->get();

			$hours=array_merge(range(9 ,12), range(1, 9));
			$data['hours']=[];

			foreach($hours as $hour){
				if($hour < 10){
					array_push($data['hours'], '0'.$hour);
				}else{
					array_push($data['hours'], $hour);
				}
			}

			$minutes=range(0, 59, 5);
			$data['minutes']=[];

			foreach($minutes as $minute){
				if($minute < 10){
					array_push($data['minutes'], '0'.$minute);
				}else{
					array_push($data['minutes'], $minute);
				}
			}			

			$data['am_pm']=['AM', 'PM'];

			$data['length']=range(10, 120, 10);

			$data['countries']=model('Country')::select('id', 'name')->pluck('name', 'id');

		}elseif($name=="create_token"){

			$data['api_token']=auth_user('admin')->api_token;

			$data['problem_area']=model(
					'ProblemArea'
				)::where(
					'module','admin'
				)->where(
					'parent_id',0
				)->orderBy('serial','ASC')->get();

			$data['current_url'] =$req->current_url;

			$data['child_problem_areas']=model(
					'ProblemArea'
				)::where(
					'module','admin'
				)->where(
					'parent_id', '!=', 0
				)->orderBy(
					'serial', 'ASC'
				)->get();

        }else $name='default';

		return view("open_modal_pages.{$name}", $data);

	}

}
