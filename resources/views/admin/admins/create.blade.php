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
                        <h3>Create Admin</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{url('admin/admins')}}">Admin List</a>
                            </li>
                            <li class="active">Create New</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>

        <div class="box-typical box-typical-padding">

            <form action="{{ route('admin.admins_store') }}" method="POST" enctype="multipart/form-data">
            	{{ csrf_field() }}
                <div class="row">
                    <div class="col-md-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="company_name">
                                Name
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="name" id="name" placeholder="Enter Name" required=""/>
                        </fieldset>
                    </div>
                    <div class="col-md-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="company_address">
                                Email
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control form-control-sm" name="email" id="email" placeholder="Enter Email Address" required=""/>
                        </fieldset>
                    </div>
                   
                    <div class="col-md-6">
                        <label class="form-label semibold" for="office_name">
                            User Role
                            <span class="color-red">*</span>
                        </label>
                        <select id="role" name="role" class="form-control required" required="">
                            <option selected="" disabled="">Choose one..</option>
                            @foreach($roles as $row)
                            <option value="{{$row->id}}">{{$row->name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="company_address">
                                Password
                                <span class="color-red">*</span>
                            </label>
                            <input type="password" class="form-control form-control-sm" name="password" id="password" placeholder="Enter Password" required=""/>
                        </fieldset>
                    </div>
                     <div class="col-md-6">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="confirm_password">
                                Confirm Password
                                <span class="color-red">*</span>
                            </label>
                            <input type="password" class="form-control form-control-sm" name="confirm_password" id="confirm_password" placeholder="Enter Confirm Password" required=""/>
                        </fieldset>
                    </div>
                    <div class="col-md-6 d-none" id="countryDiv">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="country">
                               Assign Country
                            </label>
                            <select class="form-control form-control-sm" name="country" id="country">
                            <option value="" selected="" disabled="">Select Country</option>
                            @foreach($country as $row)
                            <option value="{{$row->id}}">{{$row->name}}</option>
                            @endforeach
                        </select>
                        </fieldset>
                    </div>

                    {{--  <div class="col-md-6">
                        <label class="form-label semibold" for="office_name">
                            Type
                            <span class="color-red">*</span>
                        </label>
                        <select class="form-control form-control-sm" name="type" id="type" required="">
                            <option value="" selected="" disabled="">Select Type</option>
                            <option value="1">Super Admin</option>
                            <option value="2">Country Office</option>
                            <option value="3">Technical Team</option>
                            <option value="4">Support Team</option>
                            <option value="5">Marketing Team</option>

                        </select>
                    </div> --}}

                   {{--  <div class="col-md-6 d-none" id="departmentDiv"> --}}
                    <div class="col-md-6 mt-3">
                        {{-- <fieldset class="form-group">
                            <label class="form-label semibold" for="department_id">
                              Department
                            </label>
                            <select class="form-control form-control-sm" name="department_id" id="department_id">
                            <option value="" selected="" disabled="">--Select Department--</option>
                            @foreach($department_type as $row)
                            <option value="{{$row->id}}">{{$row->department}}</option>
                            @endforeach
                        </select>
                        </fieldset> --}}
                        <fieldset class="form-group"> 
                             <label class="form-label semibold" for="department_id">
                              
                            </label>
                            <div class="checkbox">
                                <input type="checkbox" id="is_supervisor" name="is_supervisor">
                                <label for="is_supervisor" class="text-danger font-weight-bold">is supervisor ?</label>
                            </div> 
                        </fieldset>
                    </div>

                      

                    <div class="col-md-6" id="attachment_id">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="attachment_id">
                              Photo
                            </label>
                             <input type="file" name="attachment_id" class="form-control">
                        </fieldset>
                    </div>
                </div><!--.row-->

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
            </form>

        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content-->
@endsection

@push('scripts')
<script src="{{ asset('assets/custom/select2/js/select2.full.min.js') }}"></script>
<script type="text/javascript">
    $('#type').on('change', function(){
        var type = $('#type option:selected').val();
        if (type==2) {
            $('#countryDiv').removeClass('d-none');
        }else{
            $('#countryDiv').addClass('d-none');
        }

        if(type==4 || type==3 || type==2){
            $('#departmentDiv').removeClass('d-none');
        }else{
            $('#departmentDiv').addClass('d-none');
        }
        
    });
</script>

@endpush