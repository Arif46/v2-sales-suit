@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/elements/steps.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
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
    .cursor-pointer{
        cursor: pointer;
    }
</style>
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Edit University Group</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ url('admin/university_groups') }}">University Group List</a>
                            </li>
                            <li class="active">Edit University Group</li>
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
            {!!Form::model($university_group,['method'=>'PETCH','route'=>['admin.admin_university_groups_update',$university_group->id],'enctype'=>'multipart/form-data'])!!}
                <section class="box-typical steps-numeric-block">
                    <div class="steps-numeric-header">
                        <div class="steps-numeric-header-in">
                            <ul>
                                <li class="active">
                                    <div class="item">
                                        <span class="num">1</span>Update Group Information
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
                                </div>
                                <div class="col-lg-6">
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
                                </div>
                                <div class="col-lg-6">
                                    <fieldset class="form-group">
                                        <label class="form-label semibold" for="logo">
                                            Logo
                                        </label>
                                        @if(file_exists( public_path().'/uploads/uni_groups_image/logo/'.$university_group->logo) && $university_group->logo != null)
                                          <img src="{{ asset('uploads/uni_groups_image/logo')}}/{{$university_group->logo}}" height="40" width="40" class="img-responsive mr-2">
                                        @else
                                          <img src="{{ asset('assets/img/placeholder.png')}}" height="40" width="40" class="img-responsive mr-2">
                                        @endif
                                        <input type="file" name="logo" id="logo" accept="image/*">
                                    </fieldset>
                                </div>
                                <div class="col-lg-6">
                                    <fieldset class="form-group semibold">
                                        <label class="form-label" for="cover">
                                            Cover Photo
                                        </label>
                                        @if(file_exists( public_path().'/uploads/uni_groups_image/cover/'.$university_group->cover) && $university_group->cover != null)
                                          <img src="{{ asset('uploads/uni_groups_image/cover')}}/{{$university_group->cover}}" height="40" width="40" class="img-responsive mr-2">
                                        @else
                                          <img src="{{ asset('assets/img/placeholder.png')}}" height="40" width="40" class="img-responsive mr-2">
                                        @endif
                                        <input type="file" name="cover" id="cover" accept="image/*">
                                    </fieldset>
                                </div>
                            </div><!--.row-->
                        </field>
                    </div>
                    <div class="tbl steps-numeric-footer">
                        <div class="tbl-row">
                            <button class="btn btn-sm btn-inline btn-success btn-submit pull-right">
                                <span class="btn-icon"> 
                                    <i class="fa fa-edit"></i>
                                </span>
                                Update
                            </button>
                        </div>
                    </div>
                </section>
            {!! Form::close() !!}
            <section class="box-typical steps-numeric-block">
                <div class="steps-numeric-header">
                    <div class="steps-numeric-header-in">
                        <ul>
                            <li class="active">
                                <div class="item">
                                    <span class="num">2</span>Add or Remove Universities
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="steps-numeric-inner">
                    <field>
                        <div class="row">
                            <div class="col-lg-12">
                                <span class="btn btn-sm btn-primary-outline pull-right addUniversity" data-link="{{ url('admin/university_groups/addUniversity/') }}/{{ $university_group->id }}">
                                    <i class="fa fa-plus"></i>
                                    Add University
                                </span>
                            </div>
                            @if(count($university_group->universities) > 0)
                            <div class="col-lg-12 mt-2">
                                <section class="box-white">
                                    <table class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th style="width: 5%;">#</th>
                                                <th>University</th>
                                                <th class="text-center" style="width: 10%;">Approval Status</th>
                                                <th class="text-center" style="width: 5%;">Remove</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($university_group->universities as $key => $university)
                                            <tr>
                                                <td>{{ ++$key }}</td>
                                                <td>
                                                    {{ $university->university->name }}
                                                </td>
                                                <td style="text-align: center;">
                                                    <input type="checkbox" name="status{{ $university->id }}" @if($university->approval_status == 1) {{ 'checked' }} @endif data-id="{{ $university->id }}">
                                                </td>
                                                <td style="text-align: center;">
                                                    {!! Form::model($university_group->universities, ['method' => 'delete', 'route' => ['admin.admin_university_groups_removeUniversity', $university->id], 'class' =>'dropdown-item cursor-pointer form-delete', 'title' => 'Delete']) !!}
                                                    {!! Form::hidden('id', $row->id) !!}
                                                        <span class="fa fa-times fa-lg text-danger delete"></span>
                                                    {!! Form::close() !!} 
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </section>
                            </div>
                            @endif
                        </div><!--.row-->
                    </field>
                </div>
            </section>
        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content-->
@push('scripts')
<script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
<script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('.steps-numeric-inner field:first-child').fadeIn('slow');
    });

    $("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
        var id = $(this).data('id');
        var urll="{{ url('admin/university_groups/approveUniversity') }}/"+id;
        var msg_success = 'Status Updated Successfully.';
        var msg_error = 'Something went wrong!';
        $.ajax({
            url:urll,
            success: function(data){
               notify('success',msg_success);
            },
            error: function (data) {
                notify('error',msg_error);
            }
        });
    },});

    $('.addUniversity').on('click', function(){
        var link = $(this).data('link');
        modal_input('Add University',link); //modal_call(title,route);
    });
</script>
<script type="text/javascript">
    $('.form-delete').click(function(e){
        e.preventDefault();
        $form = $(this);
        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this data!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Yes, delete!",
            cancelButtonText: "No, cancel!",
            closeOnConfirm: false,
            closeOnCancel: false
        });
        $('button.confirm').on('click',function(){
            $form.submit();
        });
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
@if ($message = Session::get('success'))
<script type="text/javascript">
    $(document).ready(function(){
        var msg = "{{ $message }}";
        notify('success',msg);
    });
</script>
@endif
@include('agent.elements.input_modal')
@endpush
@endsection

