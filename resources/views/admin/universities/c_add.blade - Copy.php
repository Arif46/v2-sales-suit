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
                                <a href="{{ url('admin/universities') }}">University List</a>
                            </li>
                            <li class="active">Create New</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>
                <div class="box-title">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 title="" class="app">Primary Information</h5>
                        </div> 
                       
                    </div>
                </div>
                {!!Form::open(array('route'=>'admin_universities_store','method'=>'POST','enctype'=>'multipart/form-data'))!!}
                <div class="box-white">
                    <div class="row">
                        <div class="col">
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
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <fieldset class="form-group">
                                        <label for="country_id" class="form-label text-semibold">
                                            Choose Destination Country
                                            <span class="color-red">*</span>
                                        </label>
                                        <select id="country_id" name="country_id" class="form-control" required="">
                                            <option selected="" disabled="">Choose one..</option>
                                            @foreach($countries as $row)
                                            <option value="{{$row->id}}" @if($row->id==old('country_id')) selected @endif>{{$row->name}} ({{$row->iso_3166_3}})</option>
                                            @endforeach
                                        </select>
                                    </fieldset>
                                </div>
                                <div class="col-md-3">
                                    <fieldset class="form-group">
                                        <label for="city_name" class="form-label text-semibold">
                                            City
                                           
                                        </label>
                                       <input type="text" name="city_name" id="city_name" value="{{old('city_name')}}" class="form-control" placeholder="Type City Name">
                                    </fieldset>
                                </div>
                                <div class="col-md-3">
                                    <fieldset class="form-group">
                                        <label for="city_name" class="form-label text-semibold">
                                            Type
                                           
                                        </label>
                                       <select name="uni_type" class="form-control" required>
                                           <option value="">Select Type</option>
                                           <option value="college">College</option>
                                           <option value="university">University</option>
                                       </select>
                                    </fieldset>
                                </div>
                            </div>
                           <div class="row">
                               <div class="col-md-9">
                                   <fieldset class="form-group">
                                    <label class="form-label text-semibold" for="name">
                                        Institution Name
                                        <span class="color-red">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="name" id="name" placeholder="Type Institute Name" required value="{{old('name')}}">
                                </fieldset>
                               </div>
                               <div class="col-md-3">
                                   <fieldset class="form-group">
                                    <label class="form-label text-semibold" for="short_name">
                                        Short Name
                                    </label>
                                    <input type="text" class="form-control" name="short_name" id="short_name" placeholder="Type short name" required value="{{old('short_name')}}">
                                </fieldset>
                               </div>
                           </div>
                            
                            <fieldset class="form-group">
                                <label class="form-label text-semibold" for="description">
                                    Description
                                    <span class="color-red">*</span>
                                </label>
                                <textarea rows="4" class="form-control" id="description" name="description" placeholder="Description" required="">{{old('description')}}</textarea>
                            </fieldset>
                            {{-- <fieldset class="form-group">
                                <label class="form-label" for="email">
                                    Primary Email
                                    <span class="color-red">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-addon">
                                        <i class="fa fa-envelope"></i>
                                    </div>
                                    <input type="email" class="form-control" name="email" id="email" placeholder="ex. mail@mail.com" required="" value="{{old('email')}}">
                                </div>
                            </fieldset> --}}
                            <fieldset class="form-group">
                                <label class="form-label" for="address">
                                    Address
                                    <span class="color-red">*</span>
                                </label>
                                <textarea rows="4" class="form-control" id="address" name="address" placeholder="Address" required="">{{old('address')}}</textarea>
                            </fieldset>
                            <fieldset class="form-group">
                                <label class="form-label" for="logo">
                                    Select Logo
                                    
                                </label>
                                <input type="file" name="logo" id="logo" accept="image/*">
                            </fieldset>
                         {{--    <fieldset class="form-group">
                                <label class="form-label" for="cover">
                                    Select Cover Photo
                                    <span class="color-red">*</span>
                                </label>
                                <input type="file" name="cover" id="cover" accept="image/*">
                            </fieldset> --}}
                        </div>
                        
                    </div>
                </div>


              {{--    <div class="box-title">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 title="" class="app">Admission Information</h5>
                        </div> 
                        
                    </div>
                </div> --}}
                {{-- --}}
                {{-- <div class="box-white">
                    <div class="row">
                        <div class="col-lg-12">
                            <label class="text-semibold">Course Level</label><br/>
                            <div class="fixed_height" style="height: 150px; overflow-y: auto;">
                                @foreach($levels as $row)
                                    <div class="checkbox-bird green">
                                        <input class="level" type="checkbox" id="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->name)) }}" name="levels[]" value="{{ $row->id }}" />
                                        <label for="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->name)) }}">{{ $row->name }}</label>
                                    </div>
                                    <div id="months_div_{{ $row->id }}" class="months_div ml-3">
                                    @foreach($months as $key=>$value)
                                        <div class="checkbox-bird green months">
                                            <input class="month" type="checkbox" id="level_{{ $row->id }}_month_{{ $key+1 }}" name="level_months[{{ $row->id }}][]" value="{{ $key+1 }}" />
                                            <label for="level_{{ $row->id }}_month_{{ $key+1 }}">{{ $value }}</label>
                                        </div>
                                        @if($key==5)
                                        <br>
                                        @endif
                                    @endforeach
                                    </div>
                                @endforeach
                            </div>
                         </div>

                         <div class="col-lg-6">
                            <label class="text-semibold">Intake</label><br/>
                            <div class="fixed_height" style="height: 150px; overflow-y: auto;">
                               <div class="checkbox-bird green">
                                    <input type="checkbox" id="January" name="month[]" value="1" />
                                    <label for="January">January</label>
                                </div>
                                <div class="checkbox-bird green">
                                    <input type="checkbox" id="February" name="month[]" value="2" />
                                    <label for="February">February</label>
                                </div>
                                 <div class="checkbox-bird green">
                                    <input type="checkbox" id="March" name="month[]" value="3" />
                                    <label for="March">March</label>
                                </div>
                                 <div class="checkbox-bird green">
                                    <input type="checkbox" id="April" name="month[]" value="4" />
                                    <label for="April">April</label>
                                </div>
                                 <div class="checkbox-bird green">
                                    <input type="checkbox" id="May" name="month[]" value="5" />
                                    <label for="May">May</label>
                                </div>
                                 <div class="checkbox-bird green">
                                    <input type="checkbox" id="June" name="month[]" value="6" />
                                    <label for="June">June</label>
                                </div>
                                 <div class="checkbox-bird green">
                                    <input type="checkbox" id="July" name="month[]" value="7" />
                                    <label for="July">July</label>
                                </div>
                                 <div class="checkbox-bird green">
                                    <input type="checkbox" id="August" name="month[]" value="8" />
                                    <label for="August">August</label>
                                </div>
                                 <div class="checkbox-bird green">
                                    <input type="checkbox" id="September" name="month[]" value="9" />
                                    <label for="September">September</label>
                                </div>
                                 <div class="checkbox-bird green">
                                    <input type="checkbox" id="October" name="month[]" value="10" />
                                    <label for="October">October</label>
                                </div>
                                 <div class="checkbox-bird green">
                                    <input type="checkbox" id="November" name="month[]" value="11" />
                                    <label for="November">November</label>
                                </div>
                                 <div class="checkbox-bird green">
                                    <input type="checkbox" id="December" name="month[]" value="12" />
                                    <label for="December">December</label>
                                </div>
                            </div>
                         </div>

                     </div>
                 </div>
                --}} {{-- box -3--}}
                <div class="box-title">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 title="" class="app">Social Contacts</h5>
                        </div> 
                        
                    </div>
                </div>
                <div class="box-white">
                    <div class="row">
                         <div class="col-lg-12">
                                {{-- <fieldset class="form-group">
                                    <label class="form-label" for="contact_details">
                                        Contact Details
                                    </label>
                                    <textarea rows="4" class="form-control" id="contact_details" name="contact_details" placeholder="Contact Details">{{old('contact_details')}}</textarea>
                                </fieldset> --}}
                                <fieldset class="form-group">
                                    <label class="form-label" for="web_address">
                                        Website address
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-globe"></i>
                                        </div>
                                        <input type="text" class="form-control" name="web_address" id="web_address" placeholder="ex. http://www.example.com" value="{{old('web_address')}}">
                                    </div>
                                </fieldset>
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
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-right">
                        <input type="reset" name="Reset" value="Reset" class="btn btn-md btn-warning mr-2">
                        <input type="submit" name="Save" class="btn btn-md btn-primary" value="Save">
                    </div>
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