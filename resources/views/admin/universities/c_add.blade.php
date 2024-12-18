@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/css/separate/elements/steps.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/custom/css/admin_style.css') }}">
<style type="text/css">
  .months{
        display: inline-block;
  }
</style>
<style type="text/css">
    .box-typical{
        border: none;
    }
    .form-label{
        font-size: 12px;
        color: #9b9b9b !important;
        font-weight: 500;
    }
    .form-control{
        font-size: 13px;
    }
    .total{
        width: 100%;
        display: flex;
        background: #fff;
        padding: 20px;
    }
    .left{
        width: 49%;
        border: 1px solid lightgray;
    }
    .right{
        width: 49%;
        margin-left: auto;
        border: 1px solid lightgray;
    }

    .btn_sales_import {
        background-color: #505d25 !important;
        border-width: 1px !important;
        border-color: #505d25 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        height: 25px;
    }
    .btn_sales_import:hover {
        background-color: #fff !important;
        border-color: #505d25 !important;
        color: #505d25 !important;
    }
    .btn_sales_agent {
        background-color: #2e1153 !important;
        border-width: 1px !important;
        border-color: #2e58a6 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        height: 25px;
    }
    .btn_sales_agent:hover {
        background-color: #fff !important;
        border-color: #2e58a6 !important;
        color: #2e58a6 !important;
    }
</style>
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Create University</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/approved-universities') }}">Approved List</a>
                            </li>
                            <li>
                                <a href="{{ url('admin/pending-universities') }}">Pending List</a>
                            </li>
                            <li class="active">Create New</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>
        {!!Form::open(array('route'=>'admin.admin_universities_store','method'=>'POST','enctype'=>'multipart/form-data'))!!}
            <div class="row">
                <div class="col-lg-12">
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
                </div> 
            </div> 
            <div class="total">
                <div class="left">
                    <div class="box-typical box-typical-padding" style="padding: 20px; margin-bottom: 0;">
                        <div class="row">
                            <div class="col-md-12">
                                <fieldset class="form-group">
                                    <label for="city_name" class="form-label text-semibold" style="display: inline;margin-right: 20px;">
                                        Select Institute Type: 
                                    </label>
                                    {{-- <select name="uni_type" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="college">College</option>
                                        <option value="university">University</option>
                                    </select> --}}
                                    @foreach($uni_types as $type)
                                    <div class="pretty p-default p-curve mr-3">
                                        <input type="radio" class="check-all" name="uni_type"  value="{{$type->id}}"/>
                                        <div class="state p-success">
                                            <label>{{$type->name}}</label>
                                        </div>
                                    </div>
                                    @endforeach
                                </fieldset>
                            </div>
                            <div class="col-md-6">
                                <fieldset class="form-group">
                                    <label for="country_id" class="form-label text-semibold">
                                        Select Destination
                                        <span class="color-red">*</span>
                                    </label>
                                    <select id="country_id" name="country_id" class="form-control" required="" style="font-size: 13px;height: 2.1rem;">
                                        <option selected="" disabled="">Choose one..</option>
                                        @foreach($countries as $row)
                                        <option value="{{$row->id}}" @if($row->id==old('country_id')) selected @endif>{{$row->name}} ({{$row->iso_3166_3}})</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-md-6">
                                <fieldset class="form-group">
                                    <label for="city_name" class="form-label text-semibold">
                                        City
                                    </label>
                                <input type="text" name="city_name" id="city_name" value="{{old('city_name')}}" class="form-control" placeholder="Type City Name">
                                </fieldset>
                            </div>
                            <div class="col-md-6">
                            <fieldset class="form-group">
                                <label class="form-label text-semibold" for="name">
                                    Institution Name
                                    <span class="color-red">*</span>
                                </label>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Type Institute Name" required value="{{old('name')}}">
                            </fieldset>
                        </div>
                        <div class="col-md-6">
                            <fieldset class="form-group">
                                <label class="form-label text-semibold" for="short_name">
                                    Short Name
                                </label>
                                <input type="text" class="form-control" name="short_name" id="short_name" placeholder="Type short name" required value="{{old('short_name')}}">
                            </fieldset>
                        </div>
                        <div class="col-md-12">
                            <fieldset class="form-group">
                                <label class="form-label" for="address">
                                    Address
                                    <span class="color-red">*</span>
                                </label>
                                <input type="text" class="form-control" name="address" id="address" placeholder="Type address" required value="{{old('address')}}">
                            </fieldset>
                        </div>
                        <div class="col-md-6">
                            <fieldset class="form-group">
                                    <label class="form-label" for="web_address">
                                        Website
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-globe"></i>
                                        </div>
                                        <input type="text" class="form-control" name="web_address" id="web_address" placeholder="ex. http://www.example.com" value="{{old('web_address')}}">
                                    </div>
                                </fieldset>
                        </div>
                        <div class="col-md-6">
                            <fieldset class="form-group">
                                <label class="form-label" for="logo">
                                    Logo
                                </label>
                                <input type="file" class="form-control" name="logo" id="logo" accept="image/*">
                            </fieldset>
                        </div>
                        </div>
                    </div>
                </div>
                <div class="right">
                    <div class="box-typical box-typical-padding" style="padding: 20px; margin-bottom: 0;">
                        <div class="row">
                            <div class="col-md-12">
                                <fieldset class="form-group">
                                <label class="form-label text-semibold" for="description">
                                    A few words about the institute
                                    <span class="color-red">*</span>
                                </label>
                                <textarea rows="4" class="form-control" id="description" name="description" placeholder="Description" required="">{{old('description')}}</textarea>
                            </fieldset>
                            </div>
                            <div class="col-md-12 my-3">
                                <strong style="color: #9e9b9b;">Social Media Channels</strong>
                            </div>
                            <div class="col-md-6">
                                <fieldset class="form-group">
                                    <label class="form-label" for="facebook">
                                        Facebook
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-facebook"></i>
                                        </div>
                                        <input type="text" class="form-control" name="facebook" id="facebook" placeholder="ex. http://www.facebook.com/username" value="{{old('web_address')}}">
                                    </div>
                                </fieldset>
                            </div>
                            <div class="col-md-6">
                                <fieldset class="form-group">
                                    <label class="form-label" for="twitter">
                                        Twitter
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-twitter"></i>
                                        </div>
                                        <input type="text" class="form-control" name="twitter" id="twitter" placeholder="ex. http://www.twitter.com/#!/username"  value="{{old('twitter')}}">
                                    </div>
                                </fieldset>
                            </div>
                            <div class="col-md-6">
                                <fieldset class="form-group">
                                    <label class="form-label" for="twitter">
                                        Youtube
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-youtube"></i>
                                        </div>
                                        <input type="text" class="form-control" name="youtube" id="twitter" placeholder="ex. http://www.youtube.com/channel"  value="{{old('youtube')}}">
                                    </div>
                                </fieldset>
                            </div>
                            <div class="col-md-6">
                                <fieldset class="form-group">
                                    <label class="form-label" for="twitter">
                                        Instagram
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-instagram"></i>
                                        </div>
                                        <input type="text" class="form-control" name="instagram" id="twitter" placeholder="ex. http://www.instagram.com/#!/username"  value="{{old('instagram')}}">
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-lg-12">
                    <a href="{{ url('admin/universities/create') }}" class="btn btn-inline btn-secondary pull-left">
                        <span class="btn-icon"> 
                            <i class="fa fa-refresh"></i>
                        </span>
                        Refresh
                    </a>
                    <button type="submit" class="btn btn-inline btn-success pull-right">
                        <span class="btn-icon"> 
                            <i class="fa fa-save"></i>
                        </span>
                        Submit
                    </button>
                </div> --}}
            
            </div>
            <div class="text-right mt-3">
                {{-- <input type="reset" name="Reset" value="Reset" class="btn btn-md btn-warning mr-2"> --}}
                {{-- <input type="submit" name="Save" class="btn btn-md btn-primary" value="Save"> --}}
                
                <button type="reset" class="btn btn-sm btn_sales_import">
                    <span style="margin-right: 4px;border-radius: 50%;line-height: 1.6;"> 
                        <i class="fa fa-refresh"></i>
                    </span>
                    Reset
                </button>
                <button type="submit" class="btn btn-sm btn_sales_agent">
                    <span style="margin-right: 4px;border-radius: 50%;line-height: 1.6;"> 
                        <i class="fa fa-save"></i>
                    </span>
                    Submit
                </button>
                
            </div>
        {!! Form::close() !!}
            
    </div>
        
</div><!--.container-fluid-->
</div><!--.page-content-->
<div class="control-panel-container">
    <ul>
        <li class="add">
            <div class="control-item-header">
                <a href="#" class="icon-toggle no-caret">
                    <span class="icon fa fa-plus"></span>
                </a>
            </div>
        </li>
    </ul>
    <a class="control-panel-toggle">
        <span class="fa fa-angle-double-left"></span>
    </a>
</div>
@push('scripts')
<script type="text/javascript">
$(function(){

    $('.months_div').hide();

    $('.level').each(function(){

        level_id=$(this).val();

        if($(this).prop("checked")){
            $('#months_div_'+level_id).show();
        }else{
            $('#months_div_'+level_id).hide();
        }       

    });

    $('.level').on('change', function(){

        level_id=$(this).val();

        if($(this).prop("checked")){
            $('#months_div_'+level_id).show();
        }else{
            $('#months_div_'+level_id).hide();
        }

        

    });

});
</script>
@endpush
@endsection