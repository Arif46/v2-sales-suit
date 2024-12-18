<?php

namespace App\Http\ViewComposers;
use Illuminate\Contracts\View\View;
use Auth;
use DB;
use App\Models\Agent;
use App\Models\AgentInformation;

class HeaderComposer{

    public function compose(View $view){
    	
        $agent = Auth::guard('agent')->user();

        if($agent && $agent->type==1){
            $agent_details = Agent::with(['agent_info'])->find($agent->id);
        }elseif($agent){
            $agent_details = $agent;
        }else $agent_details=[];   

        $overall_setup_status=model('InitialSetupStatus')::where('company_id',$agent->company_id)->first()->overall_setup_status;     

        $view->with('agent_data', $agent_details);
        $view->with('overall_setup_status', $overall_setup_status);

    }
}

?>