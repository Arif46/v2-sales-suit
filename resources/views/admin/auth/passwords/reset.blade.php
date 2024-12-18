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
    <title>Reset Password || SAMS Sales</title>
    {{-- <link rel="apple-touch-icon" href="app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="images/fav.png"> --}}
    <link href="{{ asset('assets/custom/img/branding.ico')}}" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600" rel="stylesheet">


    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/vendors/css/vendors.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/bootstrap-extended.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/colors.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/components.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/themes/dark-layout.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/themes/bordered-layout.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/themes/semi-dark-layout.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/core/menu/menu-types/horizontal-menu.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/plugins/forms/form-validation.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/app-assets/css/pages/page-auth.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('new_login/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">


<style type="text/css">

.feather, [data-feather] {
    height: 1rem;
    width: 1rem;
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

.auth-wrapper {
    font-family: "Montserrat", Helvetica, Arial, serif !important;
    color: #6e6b7b !important;
}
.auth-wrapper .card-title, #sss .card-text {
    font-family: "Montserrat", Helvetica, Arial, serif !important;
}
.auth-wrapper .card-text {
    font-size: 14px !important;
    margin-bottom: 24px !important;
}
.auth-wrapper label {
    font-size: 12px;
}
.auth-wrapper .form-control {
    font-size: 15px !important;
}
.auth-wrapper small {
    font-size: 12px !important;
}
.auth-wrapper .btn-primary {
    border-color: #2e1153 !important;
    background-color: #2e1153 !important;
    color: #fff !important;
    font-size: 14px;
    line-height: 1.2;
    border-radius: 0.358rem !important;
}
.auth-wrapper .btn-primary:hover:not(.disabled):not(:disabled) {
    box-shadow: 0 8px 25px -8px #7367f0;
}
body, html, input, select, textarea{
  font-family: 'Proxima Nova', sans-serif !important;
  font-size: 12px !important;
  color: #343434 !important;
}
.form-control:focus{
    border-color: #2e1153;
}
</style>

</head>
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
                        <div class="d-none d-lg-flex col-lg-8 align-items-center p-5 login_cover_image">
                            <img class="img-fluid" src="{{ asset('new_login/img/login_back2.jpg') }}" alt="Login V2" />
                        </div>
                        
                        
                        
                            <div class="d-flex col-lg-4 align-items-center auth-bg px-2 p-lg-5">
                                <form class="sign-box reset-password-box" role="form" method="POST" action="{{ url('/admin/password/reset') }}" style="width: 100%;">
                                {{ csrf_field() }}
                                <input type="hidden" name="token" value="{{ $token }}">
                                <div class="col-12 col-sm-8 col-md-6 col-lg-12 px-xl-2 mx-auto">
                                    <h2 class="card-title font-weight-bold mb-1">Set New Password 🔒</h2>
                                    <div class="forgot-password-form mt-2">
                                        <div class="form-group">
                                            <label class="form-label" for="email">Email</label>
                                            <input class="form-control" name="email" id="email" type="text" value="{{ old('email') }}" placeholder="E-Mail" autofocus="" tabindex="1"/>
                                            @if ($errors->has('email'))
                                                <span class="help-block text-danger">
                                                    <strong>{{ $errors->first('email') }}</strong>
                                                </span>
                                            @endif
                                        </div>                                    
                                        <div class="form-group">
                                            <label class="form-label" for="password">Password</label>
                                            <input class="form-control" name="password" id="password" type="password" autofocus="" placeholder="New Password" tabindex="2"/>
                                            @if ($errors->has('password'))
                                                <span class="help-block text-danger">
                                                    <strong>{{ $errors->first('password') }}</strong>
                                                </span>
                                            @endif
                                            @if($errors->first('password') =='The password format is invalid.')
                                            <br/>
                                            <span class="text-danger">
                                                <small>The password must contain at lowercase, uppercase, digit and special character.</small>
                                            </span>
                                            @endif
                                        </div>                                    
                                        <div class="form-group">
                                            <label class="form-label" for="confirm_password">Confirm Password</label>
                                            <input name="password_confirmation" class="form-control" id="confirm_password" placeholder="Confirm New Password" type="password" autofocus="" tabindex="3"/>
                                            @if ($errors->has('password_confirmation'))
                                                <span class="help-block text-danger">
                                                    <strong>{{ $errors->first('password_confirmation') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <div class="form-group">
                                            <span>
                                                <span class="text-success character-success">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                </span>
                                                <span class="text-warning character-warning">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                </span>
                                                At least 8 character long.
                                            </span><br>
                                            <span>
                                                <span class="text-success lower-success">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                </span>
                                                <span class="text-warning lower-warning">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                </span>
                                                One lowercase character
                                            </span><br>
                                            <span>
                                                <span class="text-success upper-success">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                </span>
                                                <span class="text-warning upper-warning">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                </span>
                                                One uppercase character
                                            </span><br>
                                            <span>
                                                <span class="text-success number-success">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                </span>
                                                <span class="text-warning number-warning">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                </span>
                                                One Number
                                            </span><br>
                                            <span>
                                                <span class="text-success special-success">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                </span>
                                                <span class="text-warning special-warning">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                </span>
                                                One special character
                                            </span><br>
                                            <span>
                                                <span class="text-success confirm-success">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-check"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                                </span>
                                                <span class="text-warning confirm-warning">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                                </span>
                                                Confirm password not match.
                                            </span>
                                        </div>

                                        <button class="btn btn-primary btn-block btn-submit" type="submit" tabindex="4">Update Password</button>
                                    </div>
                                    <p class="text-center mt-2">
                                        <a href="{{url('/admin/login')}}">
                                            <span>
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-left"><polyline points="15 18 9 12 15 6"></polyline></svg>
                                            </span>
                                            Back to login
                                        </a>
                                    </p>
                                </div>
                                </form>
                            </div>
                        
                        
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('new_login/app-assets/vendors/js/vendors.min.js') }}"></script>
    <script src="{{ asset('new_login/app-assets/vendors/js/ui/jquery.sticky.js') }}"></script>
    <script src="{{ asset('new_login/app-assets/vendors/js/forms/validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('new_login/app-assets/js/core/app-menu.js') }}"></script>
    <script src="{{ asset('new_login/app-assets/js/core/app.js') }}"></script>
    <script src="{{ asset('new_login/app-assets/js/scripts/pages/page-auth-login.js') }}"></script>
    <script src="{{ asset('new_login/app-assets/js/scripts/components/components-bs-toast.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

    <script type="text/javascript">
        $(document).ready(function(){

            $('.character-success').hide();
            $('.lower-success').hide();
            $('.upper-success').hide();
            $('.number-success').hide();
            $('.special-success').hide();
            $('.confirm-success').hide();
            $("#confirm_password").attr("disabled", true);
            // $(".btn-submit").attr("disabled", true);

            $("#password").on("input", function() {
                var pass_val = $('#password').val();
                var pass_confirm_val = $('#confirm_password').val();

                if(pass_val.length >= 8 ){
                    $('.character-success').show();
                    $('.character-warning').hide();
                }else{
                    $('.character-warning').show();
                    $('.character-success').hide();
                }

                var i=0;
                var character='';
                var upper_chk = 0;
                while (i <= pass_val.length){
                    character = pass_val.charAt(i);
                    if (/^[a-zA-Z0-9- ]*$/.test(character) == false || !isNaN(character * 1)){
                        // alert('character is numeric');
                    }else{
                        if (character == character.toUpperCase() && pass_val.length >= 1) {
                            upper_chk = 1;
                        }
                    }
                    i++;
                }

                if(upper_chk == 1){
                    $('.upper-success').show();
                    $('.upper-warning').hide();
                }else{
                    $('.upper-success').hide();
                    $('.upper-warning').show();
                }

                var k=0;
                var lower_val='';
                var lower_chk = 0;
                while (k <= pass_val.length){
                    lower_val = pass_val.charAt(k);
                    // if (!isNaN(lower_val * 1)){
                    if (/^[a-zA-Z0-9- ]*$/.test(lower_val) == false || !isNaN(lower_val * 1)){
                        // alert('character is numeric');
                        
                    }else{
                        if (lower_val == lower_val.toLowerCase() && pass_val.length >= 1){
                            lower_chk = 1;
                        }
                    }
                    
                    k++;
                }

                if(lower_chk == 1){
                    $('.lower-success').show();
                    $('.lower-warning').hide();
                }else{
                    $('.lower-success').hide();
                    $('.lower-warning').show();
                }

                var j=0;
                var number_val='';
                var number_chk = 0;
                while (j <= pass_val.length){
                    number_val = pass_val.charAt(j);
                    // if (!isNaN(number_val * 1)){
                    //     number_chk = 1;
                    // }
        
                    if (number_val.match(/^\d+$/)){
                        number_chk = 1;
                    }

                    j++;
                }

                var m=0;
                var special_val='';
                var special_chk = 0;
                while (m <= pass_val.length){
                    special_val = pass_val.charAt(m);
                    
                    if(/^[a-zA-Z0-9- ]*$/.test(special_val) == false) {
                        // alert("Nickname can have only alphabets and numbers.");
                        special_chk = 1;
                    }

                    m++;
                }

                if(number_chk == 1){
                    $('.number-success').show();
                    $('.number-warning').hide();
                }else{
                    $('.number-success').hide();
                    $('.number-warning').show();
                }

                if(special_chk == 1){
                    $('.special-success').show();
                    $('.special-warning').hide();
                }else{
                    $('.special-success').hide();
                    $('.special-warning').show();
                }

                if(pass_val.length == 0){
                    $('.number-success').hide();
                    $('.number-warning').show();
                    $('.special-success').hide();
                    $('.special-warning').show();
                }

                if(pass_val.length >= 1 && upper_chk == 1 && lower_chk == 1 && number_chk == 1 && special_chk == 1){    
                    $("#confirm_password").attr("disabled", false);
                    // $(".btn-submit").attr("disabled", false);
                }else{
                    // $(".btn-submit").attr("disabled", true);
                }

            });

            $("#confirm_password").on("input", function() {
                $('.confirm-success').hide();

                var pass_val = $('#password').val();
                var pass_confirm_val = $('#confirm_password').val();

                if(pass_val.length >= 1 && (pass_val == pass_confirm_val)){
                    $('.confirm-success').show();
                    $('.confirm-warning').hide();
                    // $(".btn-submit").attr("disabled", false);
                }else{
                    $('.confirm-success').hide();
                    $('.confirm-warning').show();
                    // $(".btn-submit").attr("disabled", true);
                }
            });
        });
    </script>

</html>