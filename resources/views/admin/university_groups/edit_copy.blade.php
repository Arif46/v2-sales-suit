@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/elements/steps.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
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
</style>
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Create University Group</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/university_groups') }}">University Group List</a>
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
            {!!Form::model($university_group,['method'=>'PETCH','route'=>['admin_university_groups_update',$university_group->id]])!!}
                <section class="box-typical steps-numeric-block">
                    <div class="steps-numeric-header">
                        <div class="steps-numeric-header-in">
                            <ul>
                                <li class="active">
                                    <div class="item">
                                        <span class="num">1</span>Choose University & Levels
                                    </div>
                                </li>
                                <li>
                                    <div class="item">
                                        <span class="num">2</span>University Requirements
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
                                        <label class="form-label semibold" for="name">
                                            Name
                                            <span class="color-red">*</span>
                                        </label>
                                        <input type="text" class="form-control" name="name" id="name" value="{{ $university_group->name }}" placeholder="Name" required="">
                                    </fieldset>
                                    <fieldset class="form-group">
                                        <label for="country_id" class="form-label semibold">
                                            Choose Country
                                            <span class="color-red">*</span>
                                        </label>
                                        <select id="country_id" name="country_id" class="form-control" required="">
                                            <option selected="" disabled="">Choose one..</option>
                                            @foreach($countries as $row)
                                            <option value="{{$row->id}}" @if($row->id == $university_group->country_id){{ 'selected' }}@endif>{{$row->name}} ({{$row->iso_3166_3}})</option>
                                            @endforeach
                                        </select>
                                    </fieldset>
                                    <div id="frame">
                                        <fieldset class="form-group">
                                            <label class="form-label semibold" for="universities">
                                                Choose Universities
                                            </label>
                                            <select multiple class="form-control select2" name="universities[]" id="universities">
                                                @foreach ($universities as $row)
                                                    <option value="{{ $row->id }}" @if(in_array($row->id,json_decode($university_group->universities,true))){{'selected'}}@endif>{{ $row->name }}</option>
                                                @endforeach
                                            </select>
                                        </fieldset>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div id="level">
                                        @foreach($added_uni as $key => $university)
                                        <section class="card mb-3">
                                            <header class="card-header card-header-lg">
                                                {{$university->name}}
                                            </header>
                                            <div class="card-block">
                                                <input type="hidden" name="level_university_id[]" value="{{$university->id}}">
                                                @foreach($levels as $level)
                                                <fieldset class="form-group">
                                                    <label class="form-label semibold" for="name">
                                                        {{$level->name}}
                                                    </label>
                                                    <div class="btn-group" data-toggle="buttons">
                                                        <label class="btn @if($apply_mode->check_mode($university->id,$level->id)==0){{'active'}}@endif">
                                                            <input type="radio" name="{{ 'level_'.\Illuminate\Support\Str::replace(' ','_',strtolower($level->name)) }}[{{$key}}]" autocomplete="off" value="0" @if($apply_mode->check_mode($university->id,$level->id)==0){{'checked'}}@endif>Direct
                                                        </label>
                                                        <label class="btn  @if($apply_mode->check_mode($university->id,$level->id)==1){{'active'}}@endif">
                                                            <input type="radio" name="{{ 'level_'.\Illuminate\Support\Str::replace(' ','_',strtolower($level->name)) }}[{{$key}}]" autocomplete="off" value="1" @if($apply_mode->check_mode($university->id,$level->id)==1){{'checked'}}@endif>Group
                                                        </label>
                                                        <label class="btn  @if($apply_mode->check_mode($university->id,$level->id)==2){{'active'}}@endif">
                                                            <input type="radio" name="{{ 'level_'.\Illuminate\Support\Str::replace(' ','_',strtolower($level->name)) }}[{{$key}}]" autocomplete="off" value="2" @if($apply_mode->check_mode($university->id,$level->id)==2){{'checked'}}@endif>Both
                                                        </label>
                                                    </div>
                                                </fieldset>
                                                @endforeach
                                            </div>
                                        </section>
                                        @endforeach
                                    </div>
                                </div>
                            </div><!--.row-->
                        </field>
                        <field>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div id="result">
                                        @foreach($requirements as $key => $university)
                                        <section class="card mb-3">
                                            <header class="card-header card-header-lg">
                                                {{$university->name}}
                                            </header>
                                            <div class="card-block">
                                                <input type="hidden" name="req_university_id[]" value="{{$university->id}}">
                                                @if($university->entry_requirement == 0)
                                                {{ 'No Requirements added yet.' }}
                                                @endif
                                            </div>
                                        </section>
                                        @endforeach
                                    </div>
                                </div>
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
                            <span class="btn btn-inline btn-secondary btn-next pull-right">
                                Next
                                <span class="btn-icon-right"> 
                                    <i class="fa fa-arrow-right"></i>
                                </span>
                            </span>
                            <span class="btn btn-inline btn-success btn-submit hidden pull-right">
                                <span class="btn-icon"> 
                                    <i class="fa fa-save"></i>
                                </span>
                                Submit
                            </span>
                        </div>
                    </div>
                </section>
            {!! Form::close() !!}
        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content-->
@push('scripts')
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function(){
        $('.select2').select2();
    });
</script>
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
        $('.steps-numeric-inner field:first-child').fadeIn('slow');

        $('.steps-numeric-footer .btn-next').on('click', function () {
            if(check_required_first() == true){
                $('.steps-numeric-header-in li:first-child').removeClass('active');
                $('.steps-numeric-inner field:first-child').fadeOut(400, function () {
                    $('.steps-numeric-inner field:last-child').fadeIn('slow');
                    $('.steps-numeric-header-in li:last-child').addClass('active');
                    $('.steps-numeric-footer .btn-submit').removeClass('hidden');
                    $('.steps-numeric-footer .btn-prev').removeClass('hidden');
                    $('.steps-numeric-footer .btn-next').addClass('hidden');
                });
            }
        });

        $('.steps-numeric-footer .btn-prev').on('click', function () {
            $('.steps-numeric-header-in li:last-child').removeClass('active');
            $('.steps-numeric-inner field:last-child').fadeOut(400, function () {
                $('.steps-numeric-inner field:first-child').fadeIn('slow');
                $('.steps-numeric-header-in li:first-child').addClass('active');
                $('.steps-numeric-footer .btn-submit').addClass('hidden');
                $('.steps-numeric-footer .btn-prev').addClass('hidden');
                $('.steps-numeric-footer .btn-next').removeClass('hidden');
            });
        });

        $('.steps-numeric-footer .btn-submit').on('click', function () {
            if(check_required_last() == true){
                $(this).closest('form').submit();
            }
        });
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
    $('#universities').on('change', function(){
        var uni_ids = $(this).val();
        $('#level').load('university_level/'+uni_ids);
        $('#result').load('university_req/'+uni_ids);
    });
</script>
@if ($message = Session::get('error'))
<script type="text/javascript">
    $(document).ready(function(){
        var msg = "{{ $message }}";
        notify('error',msg);
    });
</script>
@endif
@endpush
@endsection

