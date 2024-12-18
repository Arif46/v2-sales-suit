<!DOCTYPE html>
<html class="loading" lang="{{ app()->getLocale() }}" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
    {{-- <meta name="description" content="Vuexy admin is super flexible, powerful, clean &amp; modern responsive bootstrap 4 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Vuexy admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="PIXINVENT"> --}}
    <title>Please sign-in to your account | Sales</title>
    {{-- <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="images/fav.png"> --}}
    <link href="{{ asset('assets/custom/img/branding.ico')}}" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600" rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/vendors/css/vendors.min.css') }}">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/bootstrap-extended.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/colors.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/components.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/themes/dark-layout.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/themes/bordered-layout.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/themes/semi-dark-layout.css') }}">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/core/menu/menu-types/horizontal-menu.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/plugins/forms/form-validation.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/pages/page-auth.css') }}">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/assets/css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.3.0/css/font-awesome.css" rel="stylesheet"  type='text/css'>
    <!-- END: Custom CSS-->
<style type="text/css">
/*.auth-wrapper .auth-bg {
    background-color: #8febf6;
}*/
.feather, [data-feather] {
    height: 2rem;
    width: 2rem;
    display: inline-block;
}

.login_cover_image img {
    position: absolute;
    left: 0;
    top: 0;
    height: 100%;
    width: 100%;
}

.auth-login-form .btn-primary {
    border-color: #2e1153 !important;
    background-color: #2e1153 !important;
    color: #fff !important;
}
.auth-login-form .custom-control-input:checked ~ .custom-control-label::before {
    color: #fff;
    border-color: #2e1153;
    background-color: #2e1153;
}
.auth-login-form .form-control:focus{
    border-color: #2e1153;
}
.auth-login-form .input-group:not(.bootstrap-touchspin):focus-within .form-control, .auth-login-form .input-group:not(.bootstrap-touchspin):focus-within .input-group-text{
    border-color: #2e1153;
}

</style>

<style>
  / Hide page by default /
  html { display : none; }
</style>

<style>
       .error_msg{
            background: #e90341;
            padding: 10px 10px;
            font-size: 0.845rem;
            font-weight: 500;
            margin-bottom: 16px; 
            line-height: 1.55; 
        }

        .error_msg_inner{
            width: fit-content !important;
            margin: 0 auto;
            display: flex;
            width: 100%;

        }

        .error_msg .left{
            width: 30px; 
            align-self: center;

        }

        .error_msg .right{
            width: calc(100% - 30px);
            padding-left: 10px;
            color: #e90341;  
            align-self: center;
        }
        
        .bounce { 
            -webkit-animation: spin 8s infinite linear;
            color: #e90341;
        }

        @-webkit-keyframes spin {
            0%  {-webkit-transform: rotate(0deg);}
            100% {-webkit-transform: rotate(360deg);}	
        }
    </style>

</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="horizontal-layout horizontal-menu blank-page navbar-floating footer-static  " data-open="hover" data-menu="horizontal-menu" data-col="blank-page">
    <!-- BEGIN: Content-->
    <div style="position: absolute;z-index:1;width: 100%;">
        {!! sys_notification() !!}
    </div>

    <div class="app-content content " style="position: relative;">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper">
            <div class="content-header row">
            </div>
            <div class="content-body">
                <div class="auth-wrapper auth-v2">
                    <div class="auth-inner row m-0">
                        <!-- Brand logo-->
                        <!-- <a class="brand-logo" href="javascript:void(0);">
                            <img src="images/logo.png" width="100">
                        </a> -->
                        <!-- /Brand logo-->
                        <!-- Left Text-->
                        <div class="d-none d-lg-flex col-lg-8 align-items-center p-5 login_cover_image">
                            <img class="img-fluid" src="{{ asset('new_login/img/login_back2.jpg') }}" alt="Login V2" />
                        </div>
                        <!-- /Left Text-->
                        <!-- Login-->
                        <div class="d-flex col-lg-4 align-items-center auth-bg px-2 p-lg-5">
                            <div class="col-12 col-sm-8 col-md-6 col-lg-12 px-xl-2 mx-auto">
                                <button class="btn btn-outline-primary toast-basic-toggler mt-2" style="display:none">Toast</button>
                                <h2 class="card-title font-weight-bold mb-1">Welcome!</h2>
                                <p class="card-text mb-2">Please sign-in to your account.</p>
                                <form method="POST" class="auth-login-form mt-2" action="{{ url('/admin/login') }}">
                                    {{ csrf_field() }}
                                    <input type="hidden" id="last_logged_timezone" name="last_logged_timezone"/>
                                    @if ($message = Session::get('success'))
                                    <div class="form-group">
                                        <div class="alert alert-success" style="    padding: 5px 15px; font-size: .9rem;">
                                          {{@$message}}
                                        </div>
                                    </div>
                                    @endif
                                    <div class="form-group">
                                        <label class="form-label" for="login-email">Email</label>
                                        <input class="form-control" id="login-email" type="text" name="email" placeholder="Email Address" aria-describedby="login-email" autofocus="" tabindex="1" value="{{@$email??old('email')}}" required=""/>
                                        @if ($errors->has('email'))
                                          <span style="font-size: smaller;color: red;">{{ $errors->first('email') }}</span>
                                        @endif
                                    </div>
                                    <div class="form-group">
                                        <div class="d-flex justify-content-between">
                                            <label for="login-password">Password</label><a href="{{ url('/admin/password/reset') }}"><small>Forgot Password?</small></a>
                                        </div>
                                        <div class="input-group input-group-merge form-password-toggle">
                                            <input class="form-control form-control-merge" id="login-password" type="password" name="password" placeholder="Password" aria-describedby="login-password" tabindex="2" required=""/>
                                            <!-- <div class="input-group-append"><span class="input-group-text cursor-pointer"><i data-feather="eye"></i></span></div> -->
                                            @if ($errors->has('password'))
                                              <span style="font-size: smaller;color: red;">{{ $errors->first('password') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" id="remember-me" type="checkbox" tabindex="3" name="remember" {{ old('remember') ? 'checked' : '' }}/>
                                            <label class="custom-control-label" for="remember-me"> Remember Me</label>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block" id="signin_btn">Sign in</button>
                                </form>

                            </div>
                        </div>
                        <!-- /Login-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Content-->

    <div class="toast toast-basic hide position-fixed" role="alert" aria-live="assertive" aria-atomic="true" data-delay="5000" style="top: 1rem; right: 1rem">
        <div class="toast-header">
            <!-- <img src="images/logo.png" width="100"> -->
            <!-- <img src="images/logo.png" class="mr-1" alt="Toast image" width="50" /> -->
            <i data-feather='check-circle'  style="color: #28c76f;"></i>
            <strong class="mr-auto" style="color: #28c76f; margin-left: 10px;">Thank you for signup</strong>
            <small class="text-muted">just now</small>
            <button type="button" class="ml-1 close" data-dismiss="toast" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="toast-body">Hello, DU! please wait for confirmation email. Hope you're doing well.. :)</div>
    </div>
    <!-- Basic toast ends -->

    <!-- BEGIN: Vendor JS-->
    <script src="{{ asset('new_login/app-assets/vendors/js/vendors.min.js') }}"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="{{ asset('new_login/app-assets/vendors/js/ui/jquery.sticky.js') }}"></script>
    <script src="{{ asset('new_login/app-assets/vendors/js/forms/validation/jquery.validate.min.js') }}"></script>
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="{{ asset('new_login/app-assets/js/core/app-menu.js') }}"></script>
    <script src="{{ asset('new_login/app-assets/js/core/app.js') }}"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <script src="{{ asset('new_login/app-assets/js/scripts/pages/page-auth-login.js') }}"></script>

    <script src="{{ asset('new_login/app-assets/js/scripts/components/components-bs-toast.js') }}"></script>
    <!-- END: Page JS-->


    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

    @js('moment/min/moment-with-locales.min.js')
    @js('moment-timezone/builds/moment-timezone-with-data.min.js')

    <script>
      if (self == top) {
        // Everything checks out, show the page.
        document.documentElement.style.display = 'block';
      } else {
        // Break out of the frame.
        top.location = self.location;
      }
    </script>

    <script>
        $(window).on('load', function() {

            // if (top.location.hostname != self.location.hostname){
            //     top.location.href = self.location.href;
            // }

            if (feather) {
                feather.replace({
                    width: 14,
                    height: 14
                });
            }
        })
    </script>

    @if ($message = Session::get('error'))
    <script type="text/javascript">
        $(document).ready(function(){
            var msg = "{{ $message }}";
            if(msg == 'ExpiredAlert!'){
              notify('error', 'Your CRM trail period is expired. You can still submit applications through SAMS Apply portal.'
                +'\nWe\'re now redirecting you to SAMS Apply Application Portal.');
              setTimeout(function(){
                window.location.replace('https://client.samsapply.co.uk/agent/login/');
              }, 3000);
            }else{
              notify('error',msg);
            }
        });
    </script>
    @endif
    @if ($msg = Session::get('success'))
    <script type="text/javascript">
        $(document).ready(function(){
            var msg_success = "{{ $msg }}";
            notify('success',msg_success);
        });
    </script>
    @endif

    <script>
    $(function(){
      $('#last_logged_timezone').val(moment.tz.guess());
    });
    </script>
</body>
<!-- END: Body-->

</html>