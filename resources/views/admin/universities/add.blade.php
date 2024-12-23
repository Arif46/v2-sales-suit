@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/css/separate/elements/steps.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
<style type="text/css">
    .steps-numeric-inner field{
        display: none;
    }
    .btn-prev{
        margin-left: 10px;
    }
    .language_test_list{
        padding-top: 10px;
    }
    .select_unit{
        border-color:#f6f8fa;
        cursor: pointer;
        background: #f6f8fa;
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
            {!!Form::open(array('route'=>'admin.admin_universities_store','method'=>'POST','enctype'=>'multipart/form-data'))!!}
            <section class="box-typical steps-numeric-block">
                <div class="steps-numeric-header">
                    <div class="steps-numeric-header-in">
                        <ul>
                            <li class="active">
                                <div class="item">
                                    <span class="num">1</span>University information
                                </div>
                            </li>
                            <li>
                                <div class="item">
                                    <span class="num">2</span>Entry Requirement
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="steps-numeric-inner">
                    <field>
                        <div class="row">
                            <div class="col-lg-6">
                                <fieldset class="form-group">
                                    <label for="country_id" class="form-label semibold">
                                        Choose Destination Country
                                        <span class="color-red">*</span>
                                    </label>
                                    <select id="country_id" name="country_id" class="form-control" required="" style="font-size: 13px;height: 2.1rem;">
                                        <option selected="" disabled="">Choose one..</option>
                                        @foreach($countries as $row)
                                        <option value="{{$row->id}}" @if($row->id==old('country_id')) selected @endif>{{$row->name}} ({{$row->iso_3166_3}})</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                                <fieldset class="form-group">
                                    <label class="form-label semibold" for="name">
                                        Institution Name
                                        <span class="color-red">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="name" id="name" placeholder="Name" required value="{{old('name')}}">
                                </fieldset>
                                <fieldset class="form-group">
                                    <label class="form-label" for="description">
                                        Description
                                        <span class="color-red">*</span>
                                    </label>
                                    <textarea rows="4" class="form-control" id="description" name="description" placeholder="Description" required="">{{old('description')}}</textarea>
                                </fieldset>
                                <fieldset class="form-group">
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
                                </fieldset>
                                <fieldset class="form-group">
                                    <label class="form-label" for="address">
                                        Location Address
                                        <span class="color-red">*</span>
                                    </label>
                                    <textarea rows="4" class="form-control" id="address" name="address" placeholder="Address" required="">{{old('address')}}</textarea>
                                </fieldset>
                                <fieldset class="form-group">
                                    <label class="form-label" for="logo">
                                        Select Logo
                                        <span class="color-red">*</span>
                                    </label>
                                    <input type="file" name="logo" id="logo" accept="image/*">
                                </fieldset>
                                <fieldset class="form-group">
                                    <label class="form-label" for="cover">
                                        Select Cover Photo
                                        <span class="color-red">*</span>
                                    </label>
                                    <input type="file" name="cover" id="cover" accept="image/*">
                                </fieldset>
                            </div>
                            <div class="col-lg-6">
                                <fieldset class="form-group">
                                    <label class="form-label" for="contact_details">
                                        Contact Details
                                    </label>
                                    <textarea rows="4" class="form-control" id="contact_details" name="contact_details" placeholder="Contact Details">{{old('contact_details')}}</textarea>
                                </fieldset>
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
                                    <label class="form-label" for="entry_requirement">Entry Requirement</label>
                                    <input type="checkbox" name="entry_requirement">
                                    <div class="language_test_list hidden" style="min-height: 150px; overflow-y: auto; max-height: 200px;">
                                        @foreach($levels as $row)
                                        <div class="checkbox-bird green">
                                            <input type="checkbox" id="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->name)) }}" name="levels[]" value="{{ $row->id }}" />
                                            <label for="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->name)) }}">{{ $row->name }}</label>
                                        </div>
                                        @endforeach
                                        @foreach($language_tests as $row)
                                        <div class="checkbox-bird green">
                                            <input type="checkbox" id="{{ strtolower($row->short_name) }}" name="language_tests[]" value="{{ $row->id }}"/>
                                            <label for="{{ strtolower($row->short_name) }}">{{ $row->short_name }}</label>
                                        </div>
                                        @endforeach
                                        <div class="checkbox-bird green">
                                            <input type="checkbox" id="work_experience" name="work_experience" />
                                            <label for="work_experience">Work Experience</label>
                                        </div>
                                        <p><i class="fa fa-info-circle"></i> Choose options to get input forms.</p>
                                    </div>
                                </fieldset>
                            </div>
                        </div><!--.row-->
                    </field>
                    <field>
                        <div id="level"></div>
                        <div id="language"></div>
                        <div id="work"></div>
                    </field>
                </div>
                <div class="tbl steps-numeric-footer">
                    <div class="tbl-row">
                        <span class="btn btn-inline btn-secondary btn-prev hidden pull-left">
                            <i class="fa fa-arrow-left"></i>
                            Previous
                        </span>
                        <span class="btn btn-inline btn-secondary btn-next hidden pull-right">
                            Next
                            <span class="btn-icon-right"> 
                                <i class="fa fa-arrow-right"></i>
                            </span>
                        </span>
                        <button type="submit" class="btn btn-inline btn-success pull-right">
                            <i class="fa fa-save"></i>
                            Submit
                        </button>
                    </div>
                </div>
            </section>
            {!! Form::close() !!}
        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content-->
@push('scripts')
    <script type="text/javascript">
        $(document).ready(function () {
            $("input[name='entry_requirement']").rcSwitcher({
                onText: 'YES',
                offText: 'NO'
            });
            
            $("input[name='entry_requirement']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
                    var check = $("input[name='entry_requirement']").attr('checked');
                    if(check == 'checked'){
                        $("input[name='entry_requirement']").attr('checked',false);
                        $('.steps-numeric-footer button').removeClass('hidden');
                        $('.steps-numeric-footer .btn-next').addClass('hidden');
                        $('.language_test_list').addClass('hidden');
                    }else{
                        $("input[name='entry_requirement']").attr('checked',true);
                        $('.steps-numeric-footer button').addClass('hidden');
                        $('.steps-numeric-footer .btn-next').removeClass('hidden');
                        $('.language_test_list').removeClass('hidden');
                    }
                },
            });

            $('.steps-numeric-inner field:first-child').fadeIn('slow');

            $('.steps-numeric-footer .btn-next').on('click', function () {
                $('.steps-numeric-header-in li:first-child').removeClass('active');
                $('.steps-numeric-inner field:first-child').fadeOut(400, function () {
                    $('.steps-numeric-inner field:last-child').fadeIn('slow');
                    $('.steps-numeric-header-in li:last-child').addClass('active');
                    $('.steps-numeric-footer button').removeClass('hidden');
                    $('.steps-numeric-footer .btn-prev').removeClass('hidden');
                    $('.steps-numeric-footer .btn-next').addClass('hidden');
                });
            });

            $('.steps-numeric-footer .btn-prev').on('click', function () {
                $('.steps-numeric-header-in li:last-child').removeClass('active');
                $('.steps-numeric-inner field:last-child').fadeOut(400, function () {
                    $('.steps-numeric-inner field:first-child').fadeIn('slow');
                    $('.steps-numeric-header-in li:first-child').addClass('active');
                    $('.steps-numeric-footer button').addClass('hidden');
                    $('.steps-numeric-footer .btn-prev').addClass('hidden');
                    $('.steps-numeric-footer .btn-next').removeClass('hidden');
                });
            });

            $("input[name='levels[]']").on('change', function(){
                var n = $("input[name='levels[]']:checked").length;
                var array = $("input[name='levels[]']:checked");
                var levels = [];
                for(i=0;i<n;i++)
                {
                    levels.push(array[i].value);
                }
                levels = JSON.stringify(levels);
                $('#level').load('levels/'+levels);
            });
            $("input[name='language_tests[]']").on('change', function(){
                var n = $("input[name='language_tests[]']:checked").length;
                var array = $("input[name='language_tests[]']:checked");
                var tests = [];
                for(i=0;i<n;i++)
                {
                    tests.push(array[i].value);
                }
                tests = JSON.stringify(tests);
                $('#language').load('entry_requirements/'+tests);
            });
            $('#work_experience').on('change',function(){
                var work = $(this).prop("checked");
                if(work == true){
                    $('#work').append(''
                    +'<fieldset class="form-group">'
                    +'<label class="form-label semibold">'
                    +'Work Experience'
                    +'</label>'
                    +'<div class="input-group">'
                    +'<div class="input-group-addon">'
                    +'Year'
                    +'</div>'
                    +'<input type="number" class="form-control" min="0" name="year">'
                    +'</div>'
                    +'<div class="input-group">'
                    +'<div class="input-group-addon">'
                    +'Month'
                    +'</div>'
                    +'<input type="number" class="form-control" min="0" max="12" name="month">'
                    +'</div>'
                    +'</fieldset>'
                    );
                }else{
                    $('#work fieldset').remove();
                }
            });
        });
    </script>    
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
@endpush
@endsection