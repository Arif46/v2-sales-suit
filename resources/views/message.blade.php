<div class="dropdown dropdown-notification notif">
    <a href="#"
       class="header-alarm dropdown-toggle active"
       id="dd-notification"
       data-toggle="dropdown"
       aria-haspopup="true"
       aria-expanded="false">
        <i class="font-icon-alarm" title="Task Notifications"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-right dropdown-menu-notif" aria-labelledby="dd-notification">
        <div class="dropdown-menu-notif-header">
            Task Notifications
            <span class="label label-pill label-danger">{{ count($messageList) }}</span>
        </div>
        <div class="dropdown-menu-notif-list">

            @foreach ($messageList as $message)
                <div class="dropdown-menu-notif-item">
                    <div class="dot"></div>
                    <a href="/agent/tasks/onlyedit/{{$message->task_id}}">{{$message->title}}</a>

                </div>
            @endforeach

        </div>
        {{--<div class="dropdown-menu-notif-more">--}}
            {{--<a href="#">See more</a>--}}
        {{--</div>--}}
    </div>
</div>
@push('alljs')
    <!-- receive notifications -->
    <script src="{{ asset('js/notify.js') }}"></script>
    <script src="{{ asset('js/echo.js') }}"></script>

    <script src="https://js.pusher.com/4.1/pusher.min.js"></script>

    <script>
        $(document).ready(function () {
            Pusher.logToConsole = true;


            window.Echo = new Echo({
                authEndpoint: '/broadcast',
                broadcaster: 'pusher',
                key: '{{env("PUSHER_APP_KEY")}}',
                cluster: '{{env("PUSHER_APP_CLUSTER")}}',
                encrypted: true,
                logToConsole: true
            });



            Echo.private('user.{{ Auth::guard('agent')->user()->id }}')
                .listen('NewMessageNotification', (e) => {

                    var info = e.message;
                    $('.dropdown-menu-notif-list').prepend('<div class="dropdown-menu-notif-item">\n' +
                        '                    <div class="dot"></div>\n' +
                        '                    <a href="/agent/tasks/onlyedit/'+info.task_id+'">'+info.title+'</a>\n' +
                        '\n' +
                        '                </div>');
                    $.notify(info.title,"success");
                });
        })

    </script>
    <!-- receive notifications -->
@endpush