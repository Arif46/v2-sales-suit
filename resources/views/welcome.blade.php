<!doctype html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Welcome || {{ config('app.name') }}</title>
        <link href="{{ asset('/assets/custom/img/favicon.png')}}" rel="icon" type="image/png">
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Raleway:100,600" rel="stylesheet" type="text/css">

        <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">

        <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/lib/font-awesome/font-awesome.min.css') }}">
        {{-- <link rel="stylesheet" type="text/css" href="{{ asset('/assets/css/lib/bootstrap/bootstrap.min.css') }}"> --}}

        <script src="{{ asset('/assets/js/lib/jquery/jquery-3.2.1.min.js')}}"></script>
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Raleway', sans-serif;
                font-weight: 100;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
                background: #ffffff !important;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .content {
                text-align: center;
            }

            .title {
                font-size: 84px;
            }

            .links > a {
                color: #636b6f;
                /*padding: 0 25px;*/
                padding: 0 15px;
                font-size: 12px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
            }

            .m-b-md {
                margin-bottom: 30px;
            }

            .logo{
                width: 45%;
                margin-bottom: 20px;
            }
            .upper_part{
                text-align: left;
                padding-left: 5px;
            }
            .upper_part > li .fa-chevron-circle-up{
                margin-right: 10px;
            }
            .upper_part > li{
                list-style-type: none;
                color: #4db37a;
                margin-bottom: 6px;
            }
            h1{
                color: #7e7c7b;
                font-size: x-large;
                letter-spacing: 1px;
            }
            .sams_link{
                text-decoration: none;
                color: #00a2e8;
                font-size: smaller;
            }
            .upper_part > li a{
                color: #4db37a;
                text-decoration: none;
            }
            p{
                color: #7e7c7b;
                font-weight: 600;
                letter-spacing: .5px;
                font-size: unset;
            }
        </style>
    </head>
    <body>
        <div class="flex-center position-ref full-height" style="background: #fff !important;">
            @if(Route::has('login'))
                <div class="top-right links">
                    <a href="{{ url('/agent/dashboard') }}">Log In</a>
                </div>
            @endif
            <div class="top-right links" style="right: 80px;">
                <a href="{{ url('/sign-up') }}">Sign Up</a>
            </div>

            <div class="content">

                <div class="row mb-2">
                    @if ($message = Session::get('success'))
                    <div class="col-md-12" style="border: 1px solid #f79322;padding: 10px;font-size: 15px;color: #000; font-weight: 600;">
                        <span class="text-success">{{$message}}</span>
                    </div>
                    @endif
                    {{-- @if ($message = Session::get('msg'))
                    <div class="col-md-12" style="border: 1px solid #f79322;padding: 10px;font-size: 15px;color: #000; font-weight: 600;">
                        <span class="text-success">{{$message}}</span>
                    </div>
                    @endif --}}
                    @if ($message = Session::get('warning'))
                    <div class="col-md-12" style="border: 1px solid #f79322;padding: 10px;font-size: 15px;color: #000; font-weight: 600;">
                        <span class="text-success">{{$message}}</span>
                    </div>
                    @endif
                </div><br/>
                <center>
                    <img src="{{ url('/assets/custom/img/sams.png') }}" alt="" class="img-responsive logo">

                    @if(Session::get('signup-msg'))
                        <h1>Verify your email address to access all of <a href="#" class="sams_link">SAMS Global</a></h1>
                        <p class="text-center" style="margin-bottom: -10px;margin-top: 30px;">We've just sent an email to your address: {{@Session::get('email')}}</p>
                        <p class="text-center" style="margin-bottom: 30px;">Please check your email and click on the link provided to verify your address.</p>
                        {{-- <ul class="upper_part">
                            <li><i class="fa fa-chevron-circle-up mr-2"></i><a href="#"><strong>Change email</strong></a></li>
                            <li><i class="fa fa-chevron-circle-up mr-2"></i><a href="#"><strong>I need help verifying my email</strong></a></li>
                            <li><i class="fa fa-chevron-circle-up mr-2"></i><a href="#"><strong>Please re-send that verification email</strong></a></li>
                        </ul> --}}

                    @endif
                </center> 
            </div>
        </div>


<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

{{-- @if ($message = Session::get('msg'))
<script type="text/javascript">
    $(document).ready(function(){
        var msg = "{{ $message }}";
        notify('success',msg);
    });
</script>
@endif --}}

    </body>
</html>
