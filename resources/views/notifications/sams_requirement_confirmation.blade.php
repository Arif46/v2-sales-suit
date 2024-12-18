<style type="text/css">
    .file_no:hover{
        border-bottom: none !important;
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .site-header .dropdown-menu-notif .dropdown-menu-notif-item{
        /*background: #dbe4ea !important;*/
        /*background: aliceblue !important;*/
    }
    .site-header .dropdown-menu-notif .dropdown-menu-notif-item .dot{
        display: none;
    }

    .site-header .dropdown-menu-notif .dropdown-menu-notif-item{
        padding: 8px 15px 8px 50px !important;
        border-bottom: .5px dashed #e3e8ec;
    }
    .site-header .dropdown-menu-notif .dropdown-menu-notif-item .photo{
        width: 35px !important;
        height: 35px !important;
    }
</style>

<div class="notif_item_card" style="@if($notification->read_at == null) background: aliceblue; @else background: #fff; @endif">
    <div class="dropdown-menu-notif-item" onclick="">
        <div style="display: flex;width: 100%;">
            <div style="width: 15%;align-self: center;">
                <div class="photo">
                    <i class="fa fa-list-ul" style="background: #dbe4ea !important; padding: 5px; border-radius: 50%; {{--border: 1.5px solid #2e58a6; box-shadow: inset 0 0 3px #2e58a6;--}} color: #2e58a6 !important;"></i>
                </div>
            </div>
            <div style="width: 85%;">
                {{--@if($notification->read_at == null)
                <div class="dot"></div>
                @endif--}}
                <a href="{{url('/applyuser/show/'.$notification['data']['application']['id'].'/profile')}}" onclick="markAsRead('{{$notification->id}}');" class="file_no"><b>{{$notification['data']['application']['sams_ref']}}</b></a> : {{$notification['data']['lead']['family_name']}}<br>
                <small>Requirement <b>{{$notification['data']['req_map']['need_upload']==1?'Document':'Information'}}</b> has been {{$notification['data']['req_map']['need_upload']==1?'uploaded':'added'}}.</small>
                <div class="color-blue-grey-lighter">{{$notification->created_at->diffForHumans()}}</div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function markAsRead(id) {
         $.post('{{url('')}}/applyuser/notification/mark-as-read', {'_token': '{{ csrf_token() }}','id': id}, function (data) {
            data.success ? (window.location.href = targetHref) : false;
        }, 'json');

        return false;
    }
</script>