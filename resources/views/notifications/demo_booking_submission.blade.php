<style type="text/css">
    .file_no{
        border-bottom: none !important;
        color: #4c4c4c !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .file_no:hover{
        border-bottom: none !important;
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .site-header .dropdown-menu-notif .dropdown-menu-notif-item{
        /*background: #dbe4ea !important;*/
        /*background: aliceblue !important;*/
    }
    /*.site-header .dropdown-menu-notif .dropdown-menu-notif-item .dot{
        display: none;
    }

    .site-header .dropdown-menu-notif .dropdown-menu-notif-item{
        padding: 8px 15px 8px 50px !important;
        border-bottom: .5px dashed #e3e8ec;
    }
    .site-header .dropdown-menu-notif .dropdown-menu-notif-item .photo{
        width: 35px !important;
        height: 35px !important;
    }*/

    .dot{
        display: inline-block;
        vertical-align: middle;
        width: 6px;
        height: 6px;
        margin: 0 0 6px;
        -webkit-border-radius: 50%;
        border-radius: 50%;
        background: #fa424a;
        position: relative;
        top: 2px;
    }
</style>

<div class="notif_item_card" style="@if($notification->read_at == null) background: aliceblue; @else background: #fff; @endif">
    <div class="dropdown-menu-notif-item" onclick="">
        <div style="display: flex;width: 100%;">
            <div style="width: 15%;align-self: center;">
                <div class="photo">
                    <i class="fa fa-coffee" style="background: #dbe4ea; padding: 7px; border-radius: 50%; color: #ff7f00; font-size: 13px;"></i>
                </div>
            </div>
            <div style="width: 85%;">                

                <a href="{{ route('admin.demo-booking.list-details', ['demo_booking'=>$notification->data['demo_booking']['id']]) }}" onclick="markAdminAsRead('{{ $notification->id }}');" class="file_no">

                    A demo booking request is submitted from <strong>{{ $notification->data['demo_booking']['first_name'] }} {{ $notification->data['demo_booking']['last_name'] }}</strong> on <strong>{{ now()->parse($notification->data['demo_booking']['booking_date_time'])->setTimezone(cn(auth_user('admin'), 'last_logged_timezone', 'UTC'))->toDayDateTimeString() }}</strong> time slot.

                
            </a><br> 
                <div class="color-blue-grey-lighter">{{$notification->created_at->diffForHumans()}}</div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">

    function markAdminAsRead(id) {
         $.post('{{url('')}}/admin/notification/mark-as-read', {'_token': '{{ csrf_token() }}','id': id}, function (data) {
            data.success ? (window.location.href = targetHref) : false;
        }, 'json');

        return false;
    }

</script>