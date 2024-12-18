<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head lang="en">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <title>Admin || {{ config('app.name') }}</title>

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
        <link rel="stylesheet" href="{{ asset('/assets/css/main.css')}}">
        <link rel="stylesheet" href="{{ asset('/assets/custom/css/main.css')}}">

        <script src="{{ asset('/assets/js/lib/jquery/jquery-3.2.1.min.js')}}"></script>

        <style type="text/css">
            .page-center{
                background: #c6d3e1;
            }
            .sign-box{
                max-width: 500px;
                height: 800px;
            }
            .sign-logo-box {
                height: 170px;
                background: #fff;
            }
            center{
                position: absolute;
                left: 50%;
                top: 50%;
                transform: translate(-50%, -50%);
            }
            .sign-title{
                font-weight: 600;
                color: #334152;
            }
            .separetor_div{
                background: #c6d3e1;
                height: 0.5px;
                position: relative;
            }
            .separetor{
                height: 6px;
                position: absolute;
                width: 30px;
                background: #047bf8;
                border-radius: 15%;
                top: -2px;
                left: 61px;
            }
            label{
                font-size: 0.9rem;
            }
            #icon_parent_div{
                position: relative;
            }
            #user_icon{
                position: absolute;
                left: -35px;
                align-self: center;
                width: 25px;
                height: 25px;
                background: #047bf8;
                color: #fff;
                border-radius: 50%;
                padding: 6px;
                font-size: 20px;
            }
            #regi_btn{
                background: #5ca9fa;
                border: none;
            }
            #regi_btn:hover{
                background: #569de6;
                border: none;
            }
            #email_icon{
                position: absolute;
                left: -35px;
                align-self: center;
                color: #047bf8;
                padding: 1px;
                font-size: 22px;
            }
            #phone_icon{
                position: absolute;
                left: -35px;
                align-self: center;
                color: #047bf8;
                padding: 1px;
                font-size: 23px;
                top: 25px;
            }
        </style>
    </head>
    <body>
        <div class="page-center">
            <div class="page-center-in">
                <div class="container-fluid py-4">
                    <form class="sign-box" method="POST" action="{{ url('/admin/register') }}">
                        {{ csrf_field() }}
                        <!-- <div class="sign-avatar no-photo">&plus;</div> -->
                        <div class="sign-logo-box">
                            <center>
                                <a href="{{ url('/') }}">
                                    <img src="{{ url('/images/test/education-link-logo.png') }}" class="img-responsive" alt="" style="width: 250px;">
                                </a>
                            </center>
                        </div>
                        
                        
                        <div class="row">
                            <div class="col"></div>
                            <div class="col-md-9">
                                <header class="sign-title text-left">Create New Account</header>
                            </div>
                            <div class="col"></div>
                        </div>
                        <div class="separetor_div">
                            <div class="separetor"></div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col"></div>
                            <div class="col-md-9">
                                <div class="form-row" id="icon_parent_div">
                                    <i class="fa fa-user" id="user_icon"></i>
                                    <div class="col form-group">
                                        <label>First name </label>   
                                        <input type="text" class="form-control" placeholder="">
                                    </div>
                                    <div class="col form-group">
                                        <label>Last name</label>
                                        <input type="text" class="form-control" placeholder=" ">
                                    </div>
                                </div>
                                <div class="form-row" id="icon_parent_div">
                                    <i class="fa fa-envelope" id="email_icon"></i>
                                    <div class="col form-group">
                                        <label>Email address</label>
                                        <input type="email" class="form-control" placeholder="">
                                    </div>
                                </div>
                                <fieldset class="form-group" id="icon_parent_div">
                                    <i class="fa fa-phone" id="phone_icon"></i>
                                <label for="mobile">Phone </label>
                                <div class="form-row">
                                    <div class="col-md-3 form-group pr-0">
                                        <select name="mobile_code" class="form-control select2-photo" required="" data-validation="required" id="mobile_code">
                                            <option disabled="" selected="" value="">Choose one..</option>
                                            
                                                <option data-photo="{{ asset('/assets/img/us_flag.png')}}" value="">+880</option>
                                            
                                        </select>
                                    </div>
                                    <div class="col-md-9 form-group pl-0">
                                        <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Enter a phone number" required="" data-validation="required" value="{{old('mobile')}}">
                                    </div>
                                </div>
                                </fieldset><hr style="margin: 0;margin-top: 1.5em;margin-bottom: 1em;">
                                <div class="form-group">
                                    <div class="checkbox">
                                        <input type="checkbox" id="check-1">
                                        <label for="check-1">I agree to the <a href="#">Term and Conditions.</a></label>
                                    </div>
                                </div>
                                <div class="form-group" style="float: left;">
                                    <button type="button" class="btn btn-inline btn-primary" id="regi_btn">Register Now</button>
                                </div>
                                <div class="form-group" style="display: inline-block;font-size: 12px;">
                                    <p>We need the contact information you provide to us to contact you about our products and services. You may unsubscribe from these communications at anytime. For information on how to unsubscribe, as well as our privacy practices and commitment to protecting your privacy, check out our <a href="#">Privacy Policy.</a></p>
                                </div>
                            </div>
                            <div class="col"></div>
                        </div>
                    </form>
                </div>
            </div>

        </div><!--.page-center-->
        <script src="{{ asset('/assets/js/lib/popper/popper.min.js')}}"></script>
        <script src="{{ asset('/assets/js/lib/tether/tether.min.js')}}"></script>
        <script src="{{ asset('/assets/js/lib/bootstrap/bootstrap.min.js')}}"></script>
        <script src="{{ asset('/assets/js/plugins.js')}}"></script>
            <script type="text/javascript" src="{{ asset('/assets/js/lib/match-height/jquery.matchHeight.min.js')}}"></script>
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
    </body>
</html>