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
                        <h3>Update Course</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/courses') }}">Course List</a>
                            </li>
                            <li class="active">Update New</li>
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
            {!!Form::model($course,['method'=>'PETCH','route'=>['admin.admin_courses_update',$course->id]])!!}
                <section class="box-typical steps-numeric-block">
                    <div class="steps-numeric-header">
                        <div class="steps-numeric-header-in">
                            <ul>
                                <li class="active">
                                    <div class="item">
                                        <span class="num">1</span>Course information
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
                                            Choose Country
                                            <span class="color-red">*</span>
                                        </label>
                                        <select id="country_id" name="country_id" class="form-control" required="">
                                            <option selected="" disabled="">Choose one..</option>
                                            @foreach($countries as $row)
                                            <option value="{{$row->id}}" @if($course->country_id == $row->id){{ 'selected' }}@endif>{{$row->name}} ({{$row->iso_3166_3}})</option>
                                            @endforeach
                                        </select>
                                    </fieldset>
                                    <div id="frame">
                                        <fieldset class="form-group">
                                            <label for="university_id" class="form-label semibold">
                                                Choose University
                                                <span class="color-red">*</span>
                                            </label>
                                            <select id="university_id" name="university_id" class="form-control" required="">
                                                <option selected="" disabled="">Choose one..</option>
                                                @foreach($universities as $row)
                                                <option value="{{$row->id}}" @if($course->university_id == $row->id){{'selected'}}@endif>{{$row->name}}</option>
                                                @endforeach
                                            </select>
                                        </fieldset>
                                    </div>
                                    <div id="level">
                                        <fieldset class="form-group">
                                            <label for="level_id" class="form-label semibold">
                                                Choose Level
                                                <span class="color-red">*</span>
                                            </label>
                                            <select id="level_id" name="level_id" class="form-control" required="">
                                                <option selected="" disabled="">Choose one..</option>
                                                @foreach($levels as $row)
                                                <option value="{{$row->id}}" @if($course->level_id == $row->id){{'selected'}}@endif>
                                                    {{$row->name}}
                                                    @if($apply_mode->check_mode($university_id,$row->id)==1)
                                                        {{'(Group)'}}
                                                    @elseif($apply_mode->check_mode($university_id,$row->id)==2)
                                                        {{'(Both)'}}
                                                    @else
                                                        {{'(Direct)'}}
                                                    @endif
                                                </option>
                                                @endforeach
                                            </select>
                                        </fieldset>
                                    </div>
                                    <fieldset class="form-group">
                                        <label class="form-label semibold" for="name">
                                            Name
                                            <span class="color-red">*</span>
                                        </label>
                                        <input type="text" class="form-control" name="name" value="{{ $course->name }}" id="name" placeholder="Name" required="">
                                    </fieldset>
                                    <fieldset class="form-group">
                                        <label class="form-label semibold" for="short_name">
                                            Short Name
                                        </label>
                                        <input type="text" class="form-control" name="short_name" value="{{ $course->short_name }}" id="short_name" placeholder="Short Name" required="">
                                    </fieldset>
                                    <fieldset class="form-group">
                                        <label for="course_group_id" class="form-label semibold">
                                            Choose Course Group
                                            <span class="color-red">*</span>
                                        </label>
                                        <select id="course_group_id" name="course_group_id" class="form-control" required="">
                                            <option selected="" disabled="">Choose one..</option>
                                            @foreach($course_groups as $row)
                                            <option value="{{$row->id}}" @if($course->course_group_id == $row->id){{'selected'}}@endif>{{$row->name}} ({{$row->short_name}})</option>
                                            @endforeach
                                        </select>
                                    </fieldset>
                                </div>
                                <div class="col-lg-6">
                                    <fieldset class="form-group">
                                        <label class="form-label" for="entry_requirement">Entry Requirement</label>
                                        <input type="checkbox" name="entry_requirement" @if($course->entry_requirement == 1){{ 'checked' }}@endif>
                                        <div class="language_test_list hidden">
                                            @foreach($levels as $row)
                                            <div class="checkbox-bird green">
                                                <input type="checkbox" id="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->name)) }}" name="levels[]" value="{{ $row->id }}" @if(in_array($row->id,$level_ckecked)){{'checked'}}@endif />
                                                <label for="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->name)) }}">{{ $row->name }}</label>
                                            </div>
                                            @endforeach
                                            @foreach($language_tests as $row)
                                            <div class="checkbox-bird green">
                                                <input type="checkbox" id="{{ strtolower($row->short_name) }}" name="language_tests[]" value="{{ $row->id }}" @if(in_array($row->id,$language_ckecked)){{'checked'}}@endif />
                                                <label for="{{ strtolower($row->short_name) }}">{{ $row->short_name }}</label>
                                            </div>
                                            @endforeach
                                            <div class="checkbox-bird green">
                                                <input type="checkbox" id="work_experience" name="work_experience" @if($experience_ckecked != 0){{'checked'}}@endif />
                                                <label for="work_experience">Work Experience</label>
                                            </div>
                                            <p><i class="fa fa-info-circle"></i> Choose options to get input forms.</p>
                                        </div>
                                    </fieldset>
                                </div>
                            </div><!--.row-->
                        </field>
                        <field>
                            <div id="level">
                                @if(!empty($level_detail))
                                    @foreach($level_detail as $row)
                                    <fieldset class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                {{$row->level_data->name}}
                                            </div>
                                            <input type="number" class="form-control" min="0" step=".1" name="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->level_data->name)) }}" value="{{$row->value}}">
                                            <div class="input-group-addon">
                                                <select class="select_unit" name="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->level_data->name)).'_unit' }}">
                                                    <option value="gpa" @if($row->unit == 'gpa'){{ 'selected' }}@endif>GPA</option>
                                                    <option value="percent" @if($row->unit == 'percent'){{ 'selected' }}@endif>%</option>
                                                </select>
                                            </div>
                                        </div>
                                    </fieldset>
                                    @endforeach
                                @endif
                            </div>
                            <div id="language">
                                @if(!empty($language_detail))
                                    @foreach($language_detail as $row)
                                    <fieldset class="form-group">
                                        <label class="form-label semibold">
                                            {{$row->level_data->short_name}} Score
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-addon">
                                                Overall
                                            </div>
                                            <input type="number" class="form-control" step=".1" min="0" name="overall[]" value="{{ $row->overall }}">
                                        </div>
                                        @if($row->individual != '[]')
                                            @foreach(json_decode($row->individual,true) as $sec)
                                                <div class="input-group">
                                                    <div class="input-group-addon">
                                                        {{ ucfirst($sec['name']) }}
                                                    </div>
                                                    <input type="number" class="form-control" min="0" step=".1" name="{{ $sec['name'] }}[]" value="{{ $sec['value'] }}">
                                                </div>
                                            @endforeach
                                        @endif
                                    </fieldset>
                                    @endforeach
                                @endif
                            </div>
                            <div id="work">
                                @if(!empty($experience_detail))
                                <fieldset class="form-group">
                                    <label class="form-label semibold">
                                        Work Experience
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            Year
                                        </div>
                                        <input type="number" class="form-control" min="0" name="year" value="{{ floor($experience_detail->month/12) }}">
                                    </div>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            Month
                                        </div>
                                        <input type="number" class="form-control" min="0" max="12" name="month" value="{{ floor($experience_detail->month%12) }}">
                                    </div>
                                </fieldset>
                                @endif
                            </div>
                        </field>
                    </div>
                    <div class="tbl steps-numeric-footer">
                        <div class="tbl-row">
                            <span class="btn btn-inline btn-secondary btn-prev hidden pull-left">
                                <span class="btn-icon"> 
                                    <i class="fa fa-arrow-left"></i>
                                </span>
                                Previous
                            </span>
                            <span class="btn btn-inline btn-secondary btn-next hidden pull-right">
                                Next
                                <span class="btn-icon-right"> 
                                    <i class="fa fa-arrow-right"></i>
                                </span>
                            </span>
                            <button type="submit" class="btn btn-inline btn-success pull-right">
                                <span class="btn-icon"> 
                                    <i class="fa fa-save"></i>
                                </span>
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
        $('#country_id').on('change',function(){
            var country_id = $('#country_id option:selected').val();
            $('#frame').hide('slow');
            $('#frame').show('slow',function(){
                $('#frame').load('university_list/'+country_id);
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function () {
            check_switch();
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
                    +'<label for="country_id" class="form-label semibold">'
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
        function check_switch(){
            var check = $("input[name='entry_requirement']").attr('checked');
            if(check == 'checked'){
                $("input[name='entry_requirement']").attr('checked',true);
                $('.steps-numeric-footer button').addClass('hidden');
                $('.steps-numeric-footer .btn-next').removeClass('hidden');
                $('.language_test_list').removeClass('hidden');
            }else{
                $("input[name='entry_requirement']").attr('checked',false);
                $('.steps-numeric-footer button').removeClass('hidden');
                $('.steps-numeric-footer .btn-next').addClass('hidden');
                $('.language_test_list').addClass('hidden');
            }
        }
    </script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
@endpush
@endsection