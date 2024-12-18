<?php

namespace App\Http\Controllers;


use App\Mail\AgentEmail;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SendTestMailController extends Controller
{
    public function index()
    {
        $agent = Agent::all();
        foreach ($agent as $item) { 
            Mail::to("sojib.revinr@gmail.com")->send(new AgentEmail($item));
        }
        return "hello world";
    }
}
