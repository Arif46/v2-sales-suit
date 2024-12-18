<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agent;
use App\Models\LoginRecords;
use App\Models\LoginSource;
use Illuminate\Support\Facades\Auth;
use Session;

class PublicAuth extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getRequest(Request $request){
        $host = $request->host;
        $check = $this->checkAuthenticatedHost($host);
        if($check){
            $agent = Agent::where('email',$request->email)->first();
            if($agent){
                if($agent->type==2){
                    if($agent->sub_agents()->exists()){
                        $sub_agent=$agent->sub_agents()->first();
                        if(!$sub_agent->portal_access){
                            return response()->json([
                                "success" => false,
                                "message" => 'Sorry!, your access is been terminated by admin, Please! contact your admin to solve this issue.'
                            ]);
                        }
                    }else{
                        return response()->json([
                            "success" => false,
                            "message" => 'Sorry!, as a sub agent you are not assocciated with any sub agent agency.'
                        ]);
                    }
                }

                if($agent->status == '0'){
                    return response()->json([
                        "success" => false,
                        "message" => 'Account Status is not Activated!'
                    ]);
                }elseif(!$agent->company()->exists()){
                    return response()->json([
                        "success" => false,
                        "message" => 'Sorry!, you are not associated with any company. Please!, contact to admin.'
                    ]);
                }else{
                    $credentials = [
                        'email' => $request->email,
                        'password' => $request->password,
                        'status' => '1'
                    ];

                    if (Auth::guard('agent')->attempt($credentials)) {
                        $token = $agent->rollApiKey();
                        return response()->json([
                            "success" => true,
                            "next_url" => route('authenticate-user-by-token',[$host, $token]),
                            "message" => 'Authenticated Agent.'
                        ]);
                    }else{
                        return response()->json([
                            "success" => false,
                            "message" => 'Wrong Email/Password combination.'
                        ]);
                    }
                }
            }else{
                return response()->json([
                    "success" => false,
                    "message" => 'Wrong Email/Password combination.'
                ]);
            }
        }else{
            return response()->json([
                "success" => false,
                "message" => 'Sorry! You have no permission for this request.'
            ]);
        }
    }

    public function authCheck($host, $access_token){
        $check = $this->checkAuthenticatedHost($host);
        if($check){
            $agent = Agent::where('token', $access_token)->first();
            if($agent){
                Auth::guard('agent')->login($agent);
                $time = date('y-m-d h:i:s',time());
                $ip = \Request::ip();

                $records = new LoginRecords;
                $records->auth_type = 'agents';
                $records->auth_id = $agent->id;
                $records->ip_address = $ip;
                $records->login_source = $check->id;
                $records->start_time = $time;
                $records->save();

                Session::put('session_start', $time);
                Session::put('login_record', $records->id);
                Session::put('admin_type', 'agents');

                return redirect('agent/dashboard');
            }
        }

        return redirect()->back()->withInput(['error' => 'Something Wrong!']);
    }

    private function checkAuthenticatedHost($host){
        $check = LoginSource::where('host_name', $host)->first();
        if($check){
            return $check;
        }else{
            return false;
        }
    }
}
