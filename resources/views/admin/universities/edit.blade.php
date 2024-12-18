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
</style>
@endpush
<div class="page-content">
    <div class="container-fluid">
                <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Edit University</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/approved-universities') }}">Approved List</a>
                            </li>
                            <li>
                                <a href="{{ url('admin/pending-universities') }}">Pending List</a>
                            </li>
                            <li class="active">Edit University</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>
                {!!Form::open(array('route'=>['admin.admin_universities_update', $university->id],'method'=>'POST','enctype'=>'multipart/form-data'))!!}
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
                                        <input type="radio" class="check-all" name="uni_type" @if($university->uni_type_id==$type->id) checked="" @endif value="{{$type->id}}"/>
                                        <div class="state p-success">
                                            <label>{{$type->name}}</label>
                                        </div>
                                    </div>
                                    @endforeach
                                   <!-- <div class="pretty p-default p-curve mr-3">
                                        <input type="radio" class="check-all" name="uni_type"  value="university" @if($university->uni_type=='university') checked="" @endif/>
                                        <div class="state p-success">
                                            <label>University</label>
                                        </div>
                                    </div>
                                    <div class="pretty p-default p-curve mr-0">
                                        <input type="radio" class="check-all" name="uni_type"  value="college" @if($university->uni_type=='college') checked="" @endif/>
                                        <div class="state p-success">
                                            <label>College</label>
                                        </div>
                                    </div> -->
                                </fieldset>
                            </div>
                            <div class="col-md-6">
                                <fieldset class="form-group">
                                    <label for="country_id" class="form-label text-semibold">
                                        Select Destination
                                        <span class="color-red">*</span>
                                    </label>
                                    <select id="country_id" name="country_id" class="form-control" required="">
                                        <option selected="" disabled="">Choose one..</option>
                                        @foreach($countries as $row)
                                        <option value="{{$row->id}}" @if($row->id==old('country_id') || $row->id==$university->country_id) selected @endif>{{$row->name}} ({{$row->iso_3166_3}})</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-md-6">
                                <fieldset class="form-group">
                                    <label for="city_name" class="form-label text-semibold">
                                        City
                                    </label>
                                   <input type="text" name="city_name" id="city_name" value="{{old('city_name') ?? $university->city }}" class="form-control" placeholder="Type City Name">
                                </fieldset>
                            </div>
                            <div class="col-md-6">
                               <fieldset class="form-group">
                                    <label class="form-label text-semibold" for="name">
                                        Institution Name
                                        <span class="color-red">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="name" id="name" placeholder="Type Institute Name" required value="{{old('name') ?? $university->name}}">
                                </fieldset>
                           </div>
                           <div class="col-md-6">
                               <fieldset class="form-group">
                                    <label class="form-label text-semibold" for="short_name">
                                        Short Name
                                    </label>
                                    <input type="text" class="form-control" name="short_name" id="short_name" placeholder="Type short name" required value="{{ old('short_name') ?? $university->short_name }}">
                                </fieldset>
                           </div>
                           <div class="col-md-12">
                               <fieldset class="form-group">
                                <label class="form-label" for="address">
                                    Address
                                    <span class="color-red">*</span>
                                </label>
                                <input type="text" class="form-control" name="address" id="address" placeholder="Type address" required value="{{ old('address') ?? $university->address }}">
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
                                        <input type="text" class="form-control" name="web_address" id="web_address" placeholder="ex. http://www.example.com" value="{{ old('web_address') ?? @$university->web_address }}">
                                    </div>
                                </fieldset>
                           </div>
                           <div class="col-md-6">
                               <fieldset class="form-group">
                                <label class="form-label" for="logo">
                                    Logo
                                    <span class="color-red"> </span>
                                </label>
                                <input type="file" class="form-control" name="logo" id="logo" accept="image/*">
                                {{-- @if($university->logo) --}}
                              
                               {{--  <img src="{{asset('uploads/universities_image/logo')}}/{{$university->logo}}" height="60" class="img-responsive mt-1" style="max-width: 200px;">  --}}

                                {{-- <div class="col-lg-1"> --}}
                                @if($university->logo_id != '')
                                    <img class="img-responsive mt-1"  style="height: 60px;max-width:200px;" src="{{ tmp_aws_media($university->aws_media_logo) }}" alt="Picture" >

                                @elseif($university->logo !='') 
                                    <img src="{{asset('uploads/universities_image/logo')}}/{{$university->logo}}" height="60" class="img-responsive mt-1" style="max-width: 200px;">  
                                @else
                                     <img class="img-responsive mt-1" style="height: 60px;max-width: 200px;" src="{{asset('uploads/default.jpg')}}"/>
                                @endif
                               {{--  </div> --}}
                             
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
                                <textarea rows="4" class="form-control" id="description" name="description" placeholder="Description" required="">{{ old('description') ?? $university->description }}</textarea>
                            </fieldset>
                            </div>
                            <div class="col-md-12 my-3">
                                <strong style="color: #9e9b9b;">Social Media Channels</strong>
                            </div>
                            @php $social_contacts= json_decode($university->contact_details,true); @endphp
                            <div class="col-md-6">
                                <fieldset class="form-group">
                                    <label class="form-label" for="facebook">
                                        Facebook
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-facebook"></i>
                                        </div>
                                        <input type="text" class="form-control" name="facebook" id="facebook" placeholder="ex. http://www.facebook.com/username" value="{{ @$social_contacts['facebook'] }}">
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
                                        <input type="text" class="form-control" name="twitter" id="twitter" placeholder="ex. http://www.twitter.com/#!/username"  value="{{ @$social_contacts['twitter'] }}">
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
                                        <input type="text" class="form-control" name="youtube" id="twitter" placeholder="ex. http://www.youtube.com/channel"  value="{{ @$social_contacts['youtube'] }}">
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
                                        <input type="text" class="form-control" name="instagram" id="twitter" placeholder="ex. http://www.instagram.com/#!/username"  value="{{ @$social_contacts['instagram'] }}">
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
            <div class="text-right mt-3 pr-3">
                {{-- <input type="reset" name="Reset" value="Reset" class="btn btn-md btn-warning mr-2"> --}}
                {{-- <input type="submit" name="Save" class="btn btn-md btn-primary" value="Save"> --}}
                <button type="submit" class="btn btn-inline btn-success pull-right">
                    <span class="btn-icon"> 
                        <i class="fa fa-save"></i>
                    </span>
                    Save
                </button>
                <button type="reset" class="btn btn-inline btn-warning pull-right">
                    <span class="btn-icon"> 
                        <i class="fa fa-refresh"></i>
                    </span>
                    Reset
                </button>
            </div>
                {!! Form::close() !!}
            
        </div>
        
    </div><!--.container-fluid-->
</div><!--.page-content-->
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