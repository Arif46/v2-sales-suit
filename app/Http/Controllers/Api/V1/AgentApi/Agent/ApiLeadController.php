<?php

namespace App\Http\Controllers\Api\V1\AgentApi\Agent;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ApiLeadController extends Controller{
	public function __construct()
    {
        $this->middleware('auth:api');
    }
    public function all_lead()
    {
        $agent = auth('api')->user();
        $lead = model('Lead')::get()->take(4);

        return response()->json(['lead' =>$lead],200);
    }

}
