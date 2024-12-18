<?php


namespace App\Http\ViewComposers;

use App\Message;
use App\Models\Notitifation;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
class LeadmessageComposer
{



    public function compose(View $view)
    {
        $agent_data = Auth::guard('agent')->user();
        $message = Notitifation::where('user_id',$agent_data->id)->latest()->get();
        $view->with('messageList', $message);
    }

}