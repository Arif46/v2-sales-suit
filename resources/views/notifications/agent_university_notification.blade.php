<div class="notif_item_card" style="@if($notification->read_at == null) background: aliceblue; @else background: #fff; @endif">
    <div class="dropdown-menu-notif-item" onclick="">
        <div style="display: flex;width: 100%;">
            <div style="width: 15%;align-self: center;">
                <div class="photo">
                    <i class="fa fa-university" style="background: #dbe4ea !important; padding: 5px; border-radius: 50%; {{--border: 1.5px solid #2e58a6; box-shadow: inset 0 0 3px #2e58a6;--}} color: #2e58a6 !important;"></i>
                </div>
            </div>
            <div style="width: 85%;">
                @if($notification['data']['actionType'] =='Created')
                <a href="{{url('/admin/pending-universities')}}" onclick="markAdminAsRead('{{$notification->id}}');" class="file_no"> 
                    <b>Agent: <span style="text-transform: capitalize;">{{$notification['data']['company']['name']}}</span> has added a new institute "{{$notification['data']['university']['name']}}"</b> 
                </a><br>

                <div class="color-blue-grey-lighter">{{$notification->created_at->diffForHumans()}}</div>

                @elseif($notification['data']['actionType'] =='Approved')
                <a href="#" onclick="markAsRead('{{$notification->id}}');" class="file_no">
                    Your Requested <b style="text-transform: capitalize;">{{$notification['data']['university']['name']}}</b> has been approved by SAMS GLOBAL
                </a><br>
                <div class="color-blue-grey-lighter">{{$notification->created_at->diffForHumans()}}</div>

                @endif
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    function markAsRead(id) {
         $.post('{{url('')}}/agent/notification/mark-as-read', {'_token': '{{ csrf_token() }}','id': id}, function (data) {
            data.success ? (window.location.href = targetHref) : false;
        }, 'json');

        return false;
    }

    function markAdminAsRead(id) {
         $.post('{{url('')}}/admin/notification/mark-as-read', {'_token': '{{ csrf_token() }}','id': id}, function (data) {
            data.success ? (window.location.href = targetHref) : false;
        }, 'json');

        return false;
    }
</script>
