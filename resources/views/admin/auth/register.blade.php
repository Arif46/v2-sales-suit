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

        <script src="{{ asset('/assets/js/lib/jquery/jquery-3.2.1.min.js')}}"></script>

        <style type="text/css">
            .page-center{
                /*background: #c6d3e1;*/
                background: #f2f3f5 !important;
                display: grid;
            }
            .sign-box{
                max-width: 560px;
            }
            .sl_div{
                width: 30px;
                height: 30px;
                border: 1px solid black;
                border-radius: 50%;
                margin-right: 10px;
                padding: 4px 10px;
            }
            h5{
                font-size: 1.25rem;
                font-weight: 600;
            }
            h6{
                font-size: 1rem;
                font-weight: 600;
                margin-top: 6px;
            }
            .btn_box{
                display: inline-flex;
                float: right;
            }
            #footer_box{
                background: transparent;
                border: transparent;
            }
            .page-center-in{
                padding: 7px 0;
            }
            label{
                font-weight: 600;
                font-size: 13px;
                color: #686b6e;
                margin-bottom: 2px;
            }
            [placeholder], input[placeholder] {
                color: #8e9fa7;
                font-weight: 500;
                font-size: 13px;
                color: #686b6e;
            }
            select.form-control:not([size]):not([multiple]) {
                height: calc(2rem + 2px);
                padding: 0 4px;
                color: #8e9fa7 !important;
                font-weight: 500;
                font-size: 13px;
            }
            
        </style>
    </head>
    <body>
        <div class="page-center">
            <form class="sign-box" method="POST" action="{{ url('/admin/register') }}">
                {{ csrf_field() }}
            <div class="page-center-in">
                <div class="container-fluid py-0 sign-box">
                    
                        <!-- <div class="sign-avatar no-photo">&plus;</div> -->
                        <div class="row">
                            <div class="col-md-12">
                                <h5>Agent Registration</h5>
                            </div>
                            <div class="col-md-12 d-flex">
                                <div class="sl_div">1</div><h6>Agency Information</h6>
                            </div>
                        </div>
                        <div class="row ml-4">
                            <div class="col-md-12 form-group">
                                <label>Agency Name <span class="text-danger">*</span></label>   
                                <input type="text" class="form-control" placeholder="Agency name">
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Address <span class="text-danger">*</span></label>   
                                <input type="text" class="form-control" placeholder="Address">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>City <span class="text-danger">*</span></label>   
                                <input type="text" class="form-control" placeholder="City">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Postcode <span class="text-danger">*</span></label>   
                                <input type="text" class="form-control" placeholder="Postcode">
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Country <span class="text-danger">*</span></label>   
                                <select name="mobile_code" class="form-control select2-photo" required="" data-validation="required" id="mobile_code">
                                    <option disabled="" selected="" value="">Select country..</option>
                                    <option data-photo="{{ asset('/assets/img/flags/4x3/bd.svg') }}" value="">Bangladesh</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Buisness Email <span class="text-danger">*</span></label>   
                                <input type="text" class="form-control" placeholder="Buisness email">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Buisness Contact <span class="text-danger">*</span></label>
                                <div class="row">
                                    <div class="col-md-4 pr-0">
                                        <select name="mobile_code" class="form-control select2-photo" required="" data-validation="required" id="mobile_code">
                                            <option disabled="" selected="" value="">Select country..</option>
                                            <option data-photo="{{ asset('/assets/img/flags/4x3/bd.svg') }}" value="">Bangladesh</option>
                                        </select>
                                    </div>
                                    <div class="col-md-8 pl-0">
                                        <input type="text" class="form-control" placeholder="Phone number">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Website <span class="text-danger">*</span></label>   
                                <input type="text" class="form-control" placeholder="Web address">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>What is it? <span class="text-danger">*</span></label>   
                                <input type="text" class="form-control" placeholder="What is it?">
                            </div>
                        </div>
                        
                        
                        
                    
                </div>
            </div>
            <div class="page-center-in">
                <div class="container-fluid py-0 sign-box">
                    
                        <!-- <div class="sign-avatar no-photo">&plus;</div> -->
                        <div class="row">
                            <div class="col-md-12 d-flex">
                                <div class="sl_div">2</div><h6>Main Contact for all Correspondance</h6>
                            </div>
                        </div>
                        <div class="row ml-4">
                            <div class="col-md-12 form-group">
                                <label>First Name <span class="text-danger">*</span></label>   
                                <input type="text" class="form-control" placeholder="First name">
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Last Name <span class="text-danger">*</span></label>   
                                <input type="text" class="form-control" placeholder="Last name">
                            </div>
                            <div class="col-md-12 form-group">
                                <label>Designation <span class="text-danger">*</span></label>   
                                <input type="text" class="form-control" placeholder="Designation">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Email <span class="text-danger">*</span></label>   
                                <input type="text" class="form-control" placeholder="Email">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Contact No<span class="text-danger">*</span></label>
                                <div class="row">
                                    <div class="col-md-4 pr-0">
                                        <select name="mobile_code" class="form-control select2-photo" required="" data-validation="required" id="mobile_code">
                                            <option disabled="" selected="" value="">Select country..</option>
                                            <option data-photo="{{ asset('/assets/img/flags/4x3/bd.svg') }}" value="">Bangladesh</option>
                                        </select>
                                    </div>
                                    <div class="col-md-8 pl-0">
                                        <input type="text" class="form-control" placeholder="Phone number">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                        
                    
                </div>
            </div>
            <div class="page-center-in">
                <div class="container-fluid py-0 sign-box">
                    
                        <!-- <div class="sign-avatar no-photo">&plus;</div> -->
                        <div class="row">
                            <div class="col-md-12 d-flex">
                                <div class="sl_div">3</div><h6>Other Information</h6>
                            </div>
                        </div>
                        <div class="row ml-4">
                            <div class="col-md-6 form-group">
                                <label>Market Country <span class="text-danger">*</span></label>   
                                <select name="mobile_code" class="form-control select2-photo" required="" data-validation="required" id="mobile_code">
                                    <option disabled="" selected="" value="">Select country..</option>
                                    <option data-photo="{{ asset('/assets/img/flags/4x3/bd.svg') }}" value="">Bangladesh</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Selected Market Country </label> 
                                <textarea class="form-control" placeholder="" id="selected_mkt" rows="5"></textarea>
                            </div>
                            <div class="col-md-12 form-group">
                                <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                            </div>
                        </div>
                        
                        
                        
                    
                </div>
            </div>
            <div class="page-center-in sign-box pt-0" id="footer_box">
            <div class="form-group btn_box">
                <button type="button" class="btn btn-inline btn-secondary">Cancel</button>
                <button type="button" class="btn btn-inline btn-success">Continue<i class="fa fa-long-arrow-right ml-2"></i></button>
            </div>
             </div>
         </form>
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