<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AgentController extends Controller{

	public function reminder($id){

		$reminder=model('Reminder')::with('added_by_data')->find($id);
		$agent=cn($reminder, 'added_by_data');

		//$carbon=ltz_carbon($agent);
		if(empty($carbon)) $carbon=new \Carbon\Carbon;

		if($reminder){

			$data=[
				'id'=>$reminder->id,
				'reminder_icon_url'=>asset('assets/img/reminder3.jpg'),
				'description'=>$reminder->description,
				'creator_name'=>cn($reminder, 'added_by_data.name', 'N/A'),
				'creation_date'=>$carbon->parse($reminder->created_at)->setTimeZone(local_tz($agent))->format('d M Y'),
				'creation_time'=>$carbon->parse($reminder->created_at)->setTimeZone(local_tz($agent))->format('g:i A')
			];

			if($reminder->enroll){

				$enroll_uni=cn($reminder, 'enroll.university', NULL);

				$data['uni_id']=$enroll_uni->id;
				$data['uni_name']=$enroll_uni->name;
				$data['uni_flag_url']=flag_url(cn($enroll_uni, 'country.iso_3166_2', '_'));

				$data['course_level']=cn($reminder, 'enroll.level.name', 'N/A');

			}

			$profile_picture=cn($reminder, 'added_by_data.agent_info.profile_picture', NULL);

			if($profile_picture){

				$data['creator_image']=public_file_exists("uploads/files/profile/{$profile_picture}");

			}else $data['creator_image']=no_img();

			return $data;

		}else return response(['msg'=>'Found no reminder!.'], 403);

	}


	public function child_problem_areas(Request $request){

		$child_problem_areas = model('ProblemArea')::where('parent_id',$request->problem_area_id)->orderBy('serial')->select('id','area')->get();

		return [
			'msg'=>'Child problem areas data',
			'data'=>[
				'child_problem_areas'=>$child_problem_areas
			]
		];

	}

}
