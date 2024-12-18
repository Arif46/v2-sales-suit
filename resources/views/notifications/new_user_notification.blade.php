<div class="dropdown-menu-notif-item" onclick="">
    <div class="photo">
        <i class="fa fa-user"></i>
    </div>
    @if($notification->read_at == null)
    <div class="dot"></div>
    @endif
    A new user : <b>{{$notification['data']['newUser']['name']}}</b> has been added to the system by <b>{{$notification['data']['addedBy']['name']}}</b>.
    <div class="color-blue-grey-lighter">{{$notification->created_at->diffForHumans()}}</div>
</div>