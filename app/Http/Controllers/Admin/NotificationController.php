<?php

namespace App\Http\Controllers\Admin;
use Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index()
    {
        $user = Auth::guard('admin')->user(); 
        return view('admin.notifications.notifications');
    }

    public function partial()
    {
        $user = Auth::guard('admin')->user();
        $notifications = $user->notifications()->paginate(30);  

        return view('admin.notifications.notification_partial',compact('notifications'));
    }

    public function markAsRead(Request $request)
    {
        $user = Auth::guard('admin')->user();
        $notification = $user->unreadNotifications()->where('id',$request->id)->first();
        if ($notification){
            $notification->markAsRead();
        }
        echo 'success';
    }

    public function markAllAsRead()
    {
        $user = Auth::guard('admin')->user();
        $notifications = $user->unreadNotifications()->get();
        foreach ($notifications as $key => $notification) {
            $notification->markAsRead();
        }

        return redirect()->back();
    }
}
