<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ApplyApplication;

class ApplyuserController extends Controller{

	private function get_all_app_id(\App\Models\Applyuser $user){
        if($user->type == 1 || $user->type == 3){
            if(applyuser_permission('95:only-office_county_data:104',$user)){
                $office_country = $user->office_country;
                $result = ApplyApplication::where('partner_approval_status', null)->whereHas('enrollment.lead.office',function ($qry) use ($office_country){
                    $qry->where('country_id',$office_country);
                })->pluck('id')->toArray();
            }else{
                $result = ApplyApplication::where('partner_approval_status', null)->pluck('id')->toArray();
            }
        }else{
            $result = ApplyApplication::where('partner_approval_status', 1)->where('partner_id', $user->company_id)->pluck('id')->toArray();
        }

        return $result;
    }

    public function top_search_sams_ref($applyuser_id, $text){
        $user=\App\Models\Applyuser::find($applyuser_id);
        $applications = ApplyApplication::whereIn('id', $this->get_all_app_id($user))->where('sams_ref', 'like', '%' . $text . '%')->orderBy('id','desc')->take(20)->get();
        $data = array();
        foreach ($applications as $key => $app) {
            $data[] = array(
                'id' => $app->id,
                'sams_ref' => $app->sams_ref,
                'given_name' => $app->enrollment->lead->given_name,
                'family_name' => $app->enrollment->lead->family_name
            );
        }

        return $data;
    }

    public function top_search_uni_ref($applyuser_id, $text){
        $user=\App\Models\Applyuser::find($applyuser_id);
        $all_ids = $this->get_all_app_id($user);
        $applications = ApplyApplication::whereIn('id', $all_ids)->whereHas('enrollment', function($qry) use ($text){
            $qry->where('uni_ref_no', 'like', '%' . $text . '%');
        })->orderBy('id','desc')->take(20)->get();
        $data = array();
        foreach ($applications as $key => $app) {
            $data[] = array(
                'id' => $app->id,
                'uni_ref' => $app->enrollment->uni_ref_no,
                'given_name' => $app->enrollment->lead->given_name,
                'family_name' => $app->enrollment->lead->family_name
            );
        }

        return $data;
    }

    public function reminder($id){

        $reminder=model('Reminder')::with('applyuser_creator')->find($id);
        $applyuser=cn($reminder, 'applyuser_creator');

        $carbon=new \Carbon\Carbon;

        if($reminder){

            $data=[
                'id'=>$reminder->id,
                'reminder_icon_url'=>asset('assets/img/reminder3.jpg'),
                'description'=>$reminder->description,
                'creator_name'=>cn($reminder, 'applyuser_creator.name', 'N/A'),
                'creation_date'=>$carbon->parse($reminder->created_at)->format('d M Y'),
                'creation_time'=>$carbon->parse($reminder->created_at)->format('g:i A')
            ];

            if($reminder->enroll){

                $enroll_uni=cn($reminder, 'enroll.university', NULL);

                $data['uni_id']=$enroll_uni->id;
                $data['uni_name']=$enroll_uni->name;
                $data['uni_flag_url']=flag_url(cn($enroll_uni, 'country.iso_3166_2', '_'));

                $data['course_level']=cn($reminder, 'enroll.level.name', 'N/A');

            }

            $profile_picture=cn($reminder, 'applyuser_creator.photo', NULL);

            if($profile_picture){

                $data['creator_image']=public_file_exists("uploads/applyuser/{$profile_picture}");

            }else $data['creator_image']=no_img();

            return $data;

        }else return response(['msg'=>'Found no reminder!.'], 403);

    }

}
