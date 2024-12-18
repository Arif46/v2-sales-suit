@extends('admin.layouts.admin')

@section('content')
@push('css-head')

<style type="text/css">
    .steps-numeric-inner field{
        display: none;
    }
    .btn-prev{
        margin-left: 10px;
    }
    .mb-10{
        margin-bottom: 10px;
    }
    .btn.disabled{
        pointer-events: none;
    }
    .light.red{
        color: #ff0000;
    }
    .light.green{
        color: #00a752;
    }
    .steps-numeric-block .steps-numeric-inner{
        padding: unset;
    }
    .steps-numeric-block .steps-numeric-header-in {
    color: #919fa9;
    display: table;
    width: 100%;
    border-collapse: collapse;
    margin: 0 0 -2px;
    background: #fff;
    /* border-bottom: 1px solid red; */
    margin-bottom: 0px;
}
.steps-numeric-block .steps-numeric-footer{
    border-top: unset;
}

#report_tbl td{
    height: 40px !important;
}
</style>

@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h4>Create Franchise</h4>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/franchise-user') }}">User List</a>
                            </li>
                            <li class="active">Create New</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>

        <div class="box-typical box-typical-padding">
            @if (count($errors) > 0)
                <div class="alert alert-danger alert-no-border alert-txt-colored alert-close alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <strong>Whoops!</strong> There were some problems with your input.
                    <ul>
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                </div>
            @endif
            {!!Form::open(array('route'=>'admin.franchise_user_store','method'=>'POST','enctype'=>'multipart/form-data'))!!} 
                <section class="steps-numeric-block">
                    <div class="steps-numeric-inner">
                        <div class="box-white">
                            <fieldset class="form-group">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label class="form-label semibold" for="given_name">Given Name <span class="color-red">*</span>
                                        </label>
                                        <input type="text" class="form-control required" name="given_name" placeholder="Given Name" required="">
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="form-label semibold" for="family_name">Family Name <span class="color-red">*</span>
                                        </label>
                                        <input type="text" class="form-control required" name="family_name" placeholder="Family Name" required="">
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset class="form-group">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label class="form-label semibold" for="designation">Designation
                                        </label>
                                        <input type="text" class="form-control required" name="designation" placeholder="Designation">
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="form-label semibold" for="email">Email <span class="color-red">*</span>
                                        </label>
                                        <input type="email" class="form-control required" name="email" placeholder="Email" required="">
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset class="form-group">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label class="form-label semibold" for="password">Password <span class="color-red">*</span>
                                        </label>
                                        <input type="password" class="form-control required" name="password" placeholder="Password" id="password" required="">
                                    </div>
                                    <div class="col-lg-6">
                                        <label class="form-label semibold" for="password_confirmation">Confirm Password <span class="color-red">*</span>
                                            <span class="light">
                                                <i class="fa fa-lightbulb-o" aria-hidden="true"></i>
                                            </span>
                                        </label>
                                        <input type="password" class="form-control required" name="password_confirmation" placeholder="Confirm Password" id="password_confirmation" required="">
                                    </div>
                                </div>
                            </fieldset>
                            
                            <fieldset class="form-group">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <label for="photo" class="form-label semibold">
                                            Photo
                                        </label>
                                        <input type="file" class="form-control" name="photo" id="photo">
                                    </div>
                                    <div class="col-lg-6">
                                        <label for="role" class="form-label semibold">
                                            Company
                                        </label>
                                        <select name="company_id" id="company_id" class="form-control  cursor-pointer" required="">
                                            <option selected="" disabled="">Choose one..</option>
                                            @foreach($franchise_company as $company)
                                            <option value="{{$company->id}}">{{$company->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </fieldset>
                            <div class="tbl steps-numeric-footer">
                                <div class="tbl-row"> 
                                  <span class="btn btn-inline btn-secondary btn-submit pull-right">
                                        <i class="fa fa-save"></i>
                                        Submit
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            {!! Form::close() !!}
        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content--> 

<script type="text/javascript"> 
    $(function(){  

        $(document).ready(function () {
            $('.select2').select2();
        });

        $('#password_confirmation').on('keyup',function(){
            var pass1 = $('#password').val();
            var pass2 = $(this).val();
            if(pass1 == pass2){
                $('.light').removeClass('red');
                $('.light').addClass('green');
            }else{
                $('.light').removeClass('green');
                $('.light').addClass('red');
            }
        });

        $('.steps-numeric-footer .btn-submit').on('click', function () {
            if(check_required_last() == true){
                $(this).closest('form').submit();
            }
        });

        function check_required_first(){
            var check = 0;
            var required = 0;
            $('.steps-numeric-inner field:first-child .required').each(function(){
                required = required + 1;
                if($(this).val() == null || $(this).val() == ''){
                    $(this).css('border-color','#ff0000');
                }else{
                    $(this).css('border-color','#d6e2e8');
                    check = check + 1;
                }
            });
            if(check == required){
                return true;
            }else{
                notify('error','Required Field Empty!');
            }
        }

        function check_required_last(){
            var check = 0;
            var required = 0;
            $('.steps-numeric-inner field:last-child .required').each(function(){
                required = required + 1;
                if($(this).val() == null || $(this).val() == ''){
                    $(this).css('border-color','#ff0000');
                }else{
                    $(this).css('border-color','#d6e2e8');
                    check = check + 1;
                }
            });
            if(check == required){
                return true;
            }else{
                notify('error','Required Field Empty!');
            }
        }
   }); 
</script>
@endsection

