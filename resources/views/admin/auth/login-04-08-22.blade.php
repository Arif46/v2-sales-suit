<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head lang="en">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Please login to your account | SAMS Global</title>

        <!-- <link href="{{ asset('/assets/img/favicon.144x144.png')}}" rel="apple-touch-icon" type="image/png" sizes="144x144">
        <link href="{{ asset('/assets/img/favicon.114x114.png')}}" rel="apple-touch-icon" type="image/png" sizes="114x114">
        <link href="{{ asset('/assets/img/favicon.72x72.png')}}" rel="apple-touch-icon" type="image/png" sizes="72x72">
        <link href="{{ asset('/assets/img/favicon.57x57.png')}}" rel="apple-touch-icon" type="image/png">
        <link href="{{ asset('/assets/img/favicon.png')}}" rel="icon" type="image/png">
        <link href="{{ asset('/assets/img/favicon.ico')}}" rel="shortcut icon"> -->

        <link href="{{ asset('/assets/custom/img/favicon.png')}}" rel="icon" type="image/png">

        <link rel="stylesheet" href="{{ asset('/assets/css/separate/pages/login.min.css')}}">
        <link rel="stylesheet" href="{{ asset('/assets/css/lib/font-awesome/font-awesome.min.css')}}">
        <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
        <link rel="stylesheet" href="{{ asset('/assets/css/main.css')}}">
        <link rel="stylesheet" href="{{ asset('/assets/custom/css/main.css')}}"> 

        <link rel="stylesheet" type="text/css" href="{{ asset('frontend/stylesheets/main.css') }}" />

        <script src="{{ asset('/assets/js/lib/jquery/jquery-3.2.1.min.js')}}"></script>

        <style type="text/css">
            .sign-logo-box{
                background: #fff;
            }

            #signin_btn{
                background-color: #2e58a6 !important;
                border-width: 2px !important;
                border-color: #2e58a6 !important;
                color: #fff !important;
                display: inline-block !important;
                cursor: pointer !important;
                font-size: 1rem !important;
                line-height: 1.4 !important;
                font-weight: 600 !important;
                text-transform: capitalize !important;
                margin: 0;
            }
            #signin_btn:hover, #signin_btn:focus, #signin_btn:active, #signin_btn:not([disabled]):not(.disabled):active, #signin_btn:not([disabled]):not(.disabled).active, .show > #signin_btn.dropdown-toggle {
                background-color: #fff !important;
                border-color: #2e58a6 !important;
                outline: none !important;
                box-shadow: none !important;
                color: #2e58a6 !important;
                margin: 0;
            }
            .form-control{
                /*color: rgb(173, 183, 190) !important;
                font-size: 12px;
                font-weight: 600;
                letter-spacing: .3px;*/
                color: #2e58a6 !important;
                font-size: 0.875rem !important;
            }
            .col-md-3{
                background: #fff;
            }
            .sign-box{
                border: none;
            }
            .sign-title{
                margin: 0 0 25px !important;
            }
            .sign-logo-box{
                top: 50%;
                transform: translateY(-50%);
            }
            .sign-box .checkbox label {
                font-size: 12px;
                color: #adb7be;
            }
            .reset a{
                font-size: 12px;
            }
        </style>
    </head>
    <body>
        <div class="page-center">
            <div class="page-center-in" style="min-height: 100vh;background: url(./login/img/sams-pc-bg2-l.jpg);height: 550px;background-position: center;background-size: 260px 100px;">
                <div class="container-fluid">
                    <div class="row justify-content-md-center" style="height: 50px;">
                        <div class="col-md-3 pr-0" style="border-top-left-radius: 15px;">
                            &nbsp;
                        </div>
                        <div class="col-md-3 pl-0" style="border-top-right-radius: 15px;">
                            &nbsp;
                        </div>
                    </div>
                    <div class="row justify-content-md-center">
                        <div class="col-md-3">
                            <div class="sign-logo-box" style="padding: 0px;margin:0px;">
                                <center>
                                    <a href="{{ url('/') }}">
                                        {{--<img src="{{ url('/assets/custom/img/sams.png') }}" style="height: 150px;width: 250px;" alt="">--}}
                                        <img src="{{ url('/assets/custom/img/login_logo_admin.png') }}" class="img-fluid com_logo" alt=""/>
                                    </a>
                                </center>
                            </div>
                        </div>
                        <div class="col-md-3" style="border-left: 1.2px solid #eeeded;">
                            <form class="sign-box" method="POST" action="{{ url('/admin/login') }}">
                            {{ csrf_field() }}

                            <input type="hidden" id="last_logged_timezone" name="last_logged_timezone"/>

                            @if ($message = Session::get('success'))
                                <div class="row mb-1">
                                    <div class="col-md-12">
                                        <div class="alert alert-success">
                                          {{@$message}}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <header class="sign-title">
                                <h5><span class="badge badge-primary">Please login to your account</span></h5>
                            </header>
                            <div class="form-group">
                                <input type="text" class="form-control" name="email" placeholder="Please write your e-mail address" required="" />
                                @if ($errors->has('email'))
                                        <span style="font-size: smaller;color: red;">{{ $errors->first('email') }}</span>
                                @endif
                            </div>
                            <div class="form-group">
                                <input type="password" class="form-control" name="password" placeholder="Please type your password" required="" />
                                @if ($errors->has('password'))
                                        <span style="font-size: smaller;color: red;">{{ $errors->first('password') }}</span>
                                @endif
                            </div>
                            <div class="form-group">
                                <div class="checkbox float-left">
                                    <input type="checkbox" name="remember" id="signed-in" {{ old('remember') ? 'checked' : '' }}>
                                    <label for="signed-in">Keep me signed in</label>
                                </div>
                                <div class="float-right reset">
                                    <a href="{{ url('/admin/password/reset') }}">Reset Password</a>
                                </div>
                            </div>
                            <div class="form-group mb-0 mt-4" style="text-align: center;"> 
                                <button type="submit" class="btn btn-primary btn-rounded" id="signin_btn">Sign In</button>
                            </div>
                            
                        </form>
                        </div>
                    </div>
                    <div class="row justify-content-md-center" style="height: 50px;">
                        <div class="col-md-3 pr-0" style="border-bottom-left-radius: 15px;">
                            &nbsp;
                        </div>
                        <div class="col-md-3 pl-0" style="border-bottom-right-radius: 15px;">
                            &nbsp;
                        </div>
                    </div>
           
                </div>
            </div>
        </div>
        @if ($message = Session::get('error'))
        <script type="text/javascript">
            $(document).ready(function(){
                var msg = "{{ $message }}";
                notify('error',msg);
            });
        </script>
        @endif
        <script src="{{ asset('/assets/js/lib/popper/popper.min.js')}}"></script>
        <script src="{{ asset('/assets/js/lib/tether/tether.min.js')}}"></script>
        <script src="{{ asset('/assets/js/lib/bootstrap/bootstrap.min.js')}}"></script>
        <script src="{{ asset('/assets/js/plugins.js')}}"></script>
        <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
        <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
        <script type="text/javascript" src="{{ asset('/assets/js/lib/match-height/jquery.matchHeight.min.js')}}"></script>
        @js('moment/min/moment-with-locales.min.js')
        @js('moment-timezone/builds/moment-timezone-with-data.min.js')

        <script>
            $(function() {
                $('.page-center').matchHeight({
                    target: $('html')
                });

                $(window).resize(function(){
                    setTimeout(function(){
                        $('.page-center').matchHeight({ remove: true });
                        $('.page-center').matchHeight({
                            target: $('html')
                        });
                    },100);
                });
            });
        </script>
        <script src="{{ asset('/assets/js/app.js')}}"></script>
        <style type="text/css">
            .alert-with-icon .alert .font-icon{
                top: -2px !important;
            }
        </style>

        <script>
            $(function(){
              $('#last_logged_timezone').val(moment.tz.guess());
            });
        </script>
    </body>
</html>