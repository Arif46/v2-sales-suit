@extends('admin.layouts.admin')

@push('css-head')
<link rel="stylesheet" href="{{ asset('assets/custom/select2/css/select2.css') }}">
@endpush

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Create Member</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ route('admin.members.index') }}">Member List</a>
                            </li>
                            <li class="active">Create New</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>

        <div class="box-typical box-typical-padding">

            {!! Form::open(array('route'=>'admin.members.store', 'method'=>'POST', 'class'=>'ajax-form')) !!}
                <div class="row">
                    <div class="col">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="company_name">
                                Company Name
                                <span class="color-red">*</span>
                            </label>
                            <input class="form-control form-control-sm" name="company[name]" id="company_name" placeholder="Enter Company Name" required=""/>
                        </fieldset>
                    </div>
                    <div class="col">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="company_address">
                                Company Address
                                <span class="color-red">*</span>
                            </label>
                            <input class="form-control form-control-sm" name="company[address]" id="company_address" placeholder="Enter Company Address" required=""/>
                        </fieldset>
                    </div>
                    {{-- <div class="col">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="remarks">
                                Company Name
                                <span class="color-red">*</span>
                            </label>
                            <textarea class="form-control form-control-sm" name="remarks" id="name" placeholder="Enter Remarks" required="" rows="6"></textarea>
                        </fieldset>
                    </div> --}}
                </div><!--.row-->

                <div class="row mt-2">
                    <div class="col text-center">
                        <strong class="mt-2">Office Related Information</strong>
                    </div>                    
                </div>

                <div class="row mt-2">
                    <div class="col">
                        <label class="form-label semibold" for="office_type">
                            Office Type
                            <span class="color-red">*</span>
                        </label>
                        <select class="form-control form-control-sm" name="office[officetype]" id="office_type" required="">
                            <option value="" selected="" disabled="">Select Office Type</option>
                        @foreach($office_types as $value)
                            <option value="{{ $value }}">{{ $value }}</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="office_name">
                            Office Country
                            <span class="color-red">*</span>
                        </label>
                        <select class="form-control form-control-sm" name="office[country_id]" id="office_type" required="">
                            <option value="" selected="" disabled="">Select Country</option>
                        @foreach($countries as $row)
                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="office_name">
                            Office Name
                            <span class="color-red">*</span>
                        </label>
                        <input class="form-control form-control-sm" name="office[name]" id="office_name" placeholder="Enter Office Name" required=""/>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col">
                        <label class="form-label semibold" for="office_email">
                            Office Email
                            <span class="color-red">*</span>
                        </label>
                        <input class="form-control form-control-sm" name="office[email]" id="office_email" placeholder="Enter Office Email" required=""/>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="office_address">
                            Office Address
                            <span class="color-red">*</span>
                        </label>
                        <input class="form-control form-control-sm" name="office[address]" id="office_address" placeholder="Enter Office Address" required=""/>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="office_name">
                            Time Zone
                            <span class="color-red">*</span>
                        </label>
                        <select class="form-control form-control-sm" name="office[timezone]" id="time_zone" required="">
                            <option value="" selected="" disabled="">Select Time Zone</option>
                        @foreach($time_zones as $row)
                            <option value="{{ $row['value'] }}">{{ $row['name'] }}</option>
                        @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col">
                        <label class="form-label semibold" for="office_start_time">
                            Start Time
                            <span class="color-red">*</span>
                        </label>
                        <input class="form-control time_picker form-control-sm" name="office[start_time]" id="office_start_time" placeholder="Enter Start Time" required=""/>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="office_end_time">
                            End Time
                            <span class="color-red">*</span>
                        </label>
                        <input class="form-control time_picker form-control-sm" name="office[end_time]" id="office_end_time" placeholder="Enter End Time" required=""/>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="holidays">
                            Holidays
                            <span class="color-red">*</span>
                        </label>
                        <select class="form-control select2 form-control-sm" name="office[holiday][]" id="holidays" required="" multiple="">
                        @foreach($holidays as $value)
                            <option value="{{ $value }}">{{ $value }}</option>
                        @endforeach
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col text-center">
                        <strong>Admin User Information</strong>
                    </div>                    
                </div>

                <div class="row mt-2">
                    <div class="col">
                        <label class="form-label semibold" for="first_name">
                            First Name
                            <span class="color-red">*</span>
                        </label>
                        <input class="form-control form-control-sm" name="agent[first_name]" id="first_name" placeholder="Enter First Name" required=""/>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="last_name">
                            Last Name
                            <span class="color-red">*</span>
                        </label>
                        <input class="form-control form-control-sm" name="agent[last_name]" id="last_name" placeholder="Enter Last Name" required=""/>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="birthday">
                            Birthday
                            <span class="color-red">*</span>
                        </label>
                        <input class="form-control form-control-sm date" name="agent[dob]" id="birthday" placeholder="Enter Date of Birth" required=""/>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col">
                        <label class="form-label semibold" for="gender">
                            Gender
                            <span class="color-red">*</span>
                        </label>
                        <select class="form-control form-control-sm" name="agent[gender]" id="gender" required="">
                            <option value="" selected="" disabled="">Select Country</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="contact_country_id">
                            Contact Country
                            <span class="color-red">*</span>
                        </label>
                        <select class="form-control form-control-sm" name="agent[contact_country_id]" id="contact_country_id" required="">
                            <option value="" selected="" disabled="">Select Country</option>
                        @foreach($countries as $row)
                            <option value="{{ $row->id }}">{{ $row->name }} +({{ $row->calling_code }})</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="contact">
                            Contact Number
                            <span class="color-red">*</span>
                        </label>
                        <input class="form-control form-control-sm" name="agent[contact]" id="contact" placeholder="Enter Contact Number" required=""/>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col">
                        <label class="form-label semibold" for="level">
                            Status
                            <span class="color-red">*</span>
                        </label>
                        <select class="form-control form-control-sm" name="agent[level]" id="level" required="">
                            <option value="" selected="" disabled="">Select Status</option>
                        @foreach($levels as $key=>$value)
                            <option value="{{ $key }}">{{ $value }}</option>
                        @endforeach
                        </select>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="password">
                            Password
                            <span class="color-red">*</span>
                        </label>
                        <input type="password" class="form-control form-control-sm" name="agent[password]" id="password" placeholder="Enter Password" required=""/>
                    </div>
                    <div class="col">
                        <label class="form-label semibold" for="confirm_password">
                            Password
                            <span class="color-red">*</span>
                        </label>
                        <input type="password" class="form-control form-control-sm" name="agent[confirm_password]" id="confirm_password" placeholder="Enter Confirm Password" required=""/>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="present_address">
                                Present Address
                                <span class="color-red">*</span>
                            </label>
                            <textarea class="form-control form-control-sm" name="agent[present_address]" id="present_address" placeholder="Enter Present Address" required="" rows="3"></textarea>
                        </fieldset>
                    </div>
                   <div class="col">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="permanent_address">
                                Permanent Address
                                <span class="color-red">*</span>
                            </label>
                            <textarea class="form-control form-control-sm" name="agent[permanent_address]" id="permanent_address" placeholder="Enter Permanent Address" required="" rows="3"></textarea>
                        </fieldset>
                    </div>                    
                </div>

                <div class="row mt-3">
                    <div class="col-lg-12">
                        <a href="{{ url()->current() }}" class="btn btn-inline btn-secondary pull-left">
                            <span class="btn-icon"> 
                                <i class="fa fa-refresh"></i>
                            </span>
                            Refresh
                        </a>
                        <button type="submit" class="btn btn-inline btn-success pull-right btn-submit">
                            <span class="btn-icon"> 
                                <i class="fa fa-save"></i>
                            </span>
                            Submit
                        </button>
                    </div>
                </div>
            {!! Form::close() !!}

        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content-->
@endsection

@push('scripts')
<script src="{{ asset('assets/custom/select2/js/select2.full.min.js') }}"></script>

<script>
$(function(){

    $('.date').flatpickr({
        dateFormat: "d M Y"
    });

    $('.time_picker').flatpickr({
        dateFormat: "h:i K",
        noCalendar: true,
        enableTime: true
    });

    $('.select2').select2();

    $('.ajax-form').on('submit', function(event){

        event.preventDefault();

        $('.btn-submit').prop('disabled', true);
        
        $(this).ajaxSubmit({
          success:function(res){

            if(res.msg){
                new Noty({
                    theme:'sunset',
                    text: res.msg,
                    type: 'success',
                    timeout:2000,
                    callbacks:{
                        afterClose:function(){

                            $('.btn-submit').prop('disabled', false);                           
                            //window.location.reload();
                            window.location.href="{{ route('admin.members.index') }}";

                        }
                    }
                }).show();
            }

          },
          error:function(res){
            if(res.responseJSON && res.responseJSON.msg){
               new Noty({
                    theme:'sunset',
                    text: res.responseJSON.msg,
                    type: 'error',
                    timeout:3000,
                    callbacks:{
                        afterClose:function(){
                            $('.btn-submit').prop('disabled', false);
                        }
                    }
                }).show();
            }else{
                $('.btn-submit').prop('disabled', false);
            }
          }
        });

    });

});
</script>
@endpush