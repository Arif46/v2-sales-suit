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
    <title>Reset Password | Sales</title>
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
.auth-wrapper.auth-v2 .auth-inner {
    overflow-y:unset;
}
</style>
</head>
</style>
    <body>
       

    <div>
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
                                <h2 class="card-title font-weight-bold mb-1">Reset Password</h2>
                                <form method="POST" class="auth-login-form mt-2" action="{{ url('/admin/password/email') }}">
                                    {{ csrf_field() }}
                                    @if ($message = Session::get('success'))
                                        <div class="row mb-1">
                                            <div class="col-md-12">
                                                <div class="alert alert-success" style="font-size: small; border-color: #e0f3e1 !important;padding: 10px;">
                                                  {{@$message}}
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($message = Session::get('error'))
                                        <div class="row mb-1">
                                            <div class="col-md-12">
                                                <div class="alert alert-dsnger" style="font-size: small; border-color: #158a1b !important;padding: 10px;">
                                                  {{@$message}}
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="form-group">
                                        <label class="form-label" for="login-email">Email</label>
                                        <input class="form-control" id="login-email" type="text" name="email" placeholder="Please write your e-mail address"/>
                                        @if ($errors->has('email'))
                                            <span style="font-size: smaller;color: red;">{{ $errors->first('email') }}</span>
                                        @endif
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block" id="">Send Request</button>
                                </form>

                            </div>
                        </div>
                        <!-- /Login-->
                    </div>
                </div>
            </div>
        </div>
    </div>

        <!-- Hero Start -->
        <!-- <section>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                            <div class="row align-items-center">
                                <div class="col-md-8 col-sm-12">
                                    <img src="{{ asset('new_login/img/login_back1.jpg') }}" class="img-fluid ig" alt="" style="margin-left:-12px; width:100%; ">
                                </div>

                                <div class="col-md-4" style="margin-left:-10px;"> 
                                                <div style="padding:1rem !important; margin-left:1rem;">
                                                <h3 class="text-center" style="font-size:25px !important; font-weight: 100; color: #5e5873;">Reset Password</h3>                    
                                                    <form>
                                                        <div class="form-group" style="margin-left:1rem;">
                                                        <label class="frm">Email</label>
                                                            <input type="email" class="form-control sss" id="email_address" placeholder="Please write your e-mail address" style="width:93% !important;">
                                                        </div>
                                                              
                                                          <div class="col-md-12 mt-4" style="display:flex;">
                                                          <button type="submit" class="btn btn-primary m-1" id="signin_btn" style="margin-left: 2.6rem !important;">Send Request</button>
                                                          <div class="text-end">
                                                                    or  <a href="{{ url('/agent/login') }}"> <button type="submit" class="btn btn-primary m-1" id="signin_btn" style="width: 141px;">Sign in</button></a>
                                                                    </div>
                                                                </div>
                                                          </div>     
                                                    </form>
                                                </div>
                                </div>
                            </div>                     
                    </div>
                </div>
            </div>
        </section> -->
        <!-- Hero End -->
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
</html>