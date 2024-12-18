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
                <div class="photo" style="position: relative;">
                    <i class="fa fa-list-ul" style="background: #dbe4ea !important; padding: 5px; border-radius: 50%; {{--border: 1.5px solid #2e58a6; box-shadow: inset 0 0 3px #2e58a6;--}} color: #ff7f00 !important;"></i>
                    <i class="fa fa-paper-plane" style="font-size: 8px; color: #2e58a6; position: absolute; bottom: 0; right: 6px; padding: 1px; border-radius: 50%; width: 12px; height: 12px; background: #fff;"></i>
                </div>
            </div>
            <div style="width: 85%;">
                {{--@if($notification->read_at == null)
                <div class="dot"></div>
                @endif--}}
                <a href="{{url('/agent/leads/full-profile/'.$notification['data']['lead']['id'])}}" onclick="markAsRead('{{$notification->id}}');" class="file_no"><b>{{$notification['data']['lead']['file_number']}}</b></a> : <b>{{$notification['data']['lead']['family_name']}}</b><br> 
                <small>New <b>{{count($notification['data']['requirements'])}}</b> requirement has been added.</small>
                <div class="color-blue-grey-lighter">{{--<i class="fa fa-paper-plane mr-1" style="font-size: 12px; color: rgb(253 137 22);"></i>--}} {{--<label class="label" style="background-color:#2e58a6 ;color: white;">SAMS Apply</label>--}} {{--. <small>{{date('d M Y',strtotime($notification->created_at))}}</small> . <small>--}} {{$notification->created_at->diffForHumans()}}</small></div>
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
</script>