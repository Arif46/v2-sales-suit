<?php


namespace App\Http\ViewComposers;

use App\Message;
use App\Models\Notitifation;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
class MessageComposer
{



    public function compose(View $view)
    {
        $agent = Auth::guard('agent')->user();
        $message = Notitifation::where('user_id',$agent->id)->latest()->get();
        $view->with('messageList', $message);
    }

}