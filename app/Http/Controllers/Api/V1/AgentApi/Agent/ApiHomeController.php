<?php

namespace App\Http\Controllers\Api\V1\AgentApi\Agent;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ApiHomeController extends Controller{
	public function __construct()
    {
        $this->middleware('auth:api');
    }
    public function me()
    {
        $user_data = auth('api')->user();
        if($user_data && $user_data->agent_info){
            if(file_exists( public_path().'/uploads/files/profile/'.$user_data->agent_info->profile_picture ) && $user_data->agent_info->profile_picture != null){
                $user_picture = asset('/uploads/files/profile').'/'.$user_data->agent_info->profile_picture;
            }else{
                $user_picture = no_img_new();
            }
        }else{
            $user_picture = no_img_new();
        }
        $user= array(
            'name' =>$user_data->name,
            'email' =>$user_data->email,
            'status' =>$user_data->status,
            'active_status' =>$user_data->active_status,
            'type' =>$user_data->type,
            'company_id' =>$user_data->company_id,
            'verified' =>$user_data->verified,
            'last_logged_timezone' =>$user_data->last_logged_timezone,
            'primary' =>$user_data->primary,
            'profile_picture' =>$user_picture
        );
        return response()->json([
            'user' => $user
        ]);
    }

}
