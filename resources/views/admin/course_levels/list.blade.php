@extends('admin.layouts.admin')

@section('content')
@push('css-head')
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/css/custom_style.css') }}">
    <style type="text/css">
        .btn.btn-inline{
            margin-top: unset !important;
            margin-bottom: unset !important;
        }
        table.dataTable tbody td{
            padding: 7px 8px;
            font-size: 10px;
        }
        table th{
            text-align: center;
        }
        .tab-pane{
            height: auto !important;

        }
    </style>
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h2>Course Level</h2>
                        <div class="subtitle">
                            Change status for approval.
                        </div>
                    </div>
                    <div class="tbl-cell">
                        <a href="{{ url('admin/course_levels/create') }}" class="btn btn-md btn-inline btn-secondary pull-right">
                            <i class="fa fa-plus"></i>
                            Create new
                        </a>
                        
                        <a href="{{ url('admin/course_levels/serial') }}" class="btn btn-inline btn-warning pull-right">
                            <span class="btn-icon"> 
                                <i class="fa fa-list"></i>
                            </span>
                            Customize Serial
                        </a>
                    </div>
                </div>
            </div>
        </header>
        <section class="tabs-section">
            <div class="tabs-section-nav">
                <div class="tbl">
                    <ul class="nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" href="#approved" data-name="approved" role="tab" data-toggle="tab">
                                <span class="nav-link-in">
                                    Approved Levels
                                    <span class="label label-pill label-success">{{ count($approved) }}</span>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#pending" data-name="pending" role="tab" data-toggle="tab">
                                <span class="nav-link-in">
                                    Pending Levels
                                    <span class="label label-pill label-danger">{{ count($pending) }}</span>
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div><!--.tabs-section-nav-->

            <div class="tab-content">
                <div role="tabpanel" class="tab-pane active" id="approved">
                    <table class="display table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Publish</th>
                                <th>Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($approved as $key => $row)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ $row->name }} {{ $row->short_name?'('.$row->short_name.')':'' }}</td>
                                <td style="text-align: center;">
                                    <input type="checkbox" class="publishstatus" name="status{{ $row->id }}" @if($row->status == 1) {{ 'checked' }} @endif data-id="{{ $row->id }}">
                                </td>
                                <td style="text-align: center;">
                                    <span data-link="{{ url('admin/course_levels/view') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-primary modal_view" data-toggle="tooltip" title="View" data-placement="top">
                                        <span class="fa fa-eye"></span>
                                    </span>
                                    <a href="{{ url('admin/course_levels/edit') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-warning" data-toggle="tooltip" title="Edit">
                                        <span class="fa fa-edit"></span>
                                    </a>
                                    {!! Form::model($approved, ['method' => 'delete', 'route' => ['admin.course_groups_deleted', $row->id], 'class' =>'btn btn-sm btn-inline btn-danger form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
                                    {!! Form::hidden('id', $row->id) !!}
                                        <span class="fa fa-trash delete"></span>
                                    {!! Form::close() !!}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div role="tabpanel" class="tab-pane" id="pending">
                    <table class="display table table-striped table-bordered" cellspacing="0" width="100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Publish</th>
                                <th>Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pending as $key => $row)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ $row->name }} {{ $row->short_name?'('.$row->short_name.')':'' }}</td>
                                <td style="text-align: center;">
                                    <input type="checkbox" class="publishstatus" name="status{{ $row->id }}" @if($row->status == 1) {{ 'checked' }} @endif data-id="{{ $row->id }}">
                                </td>
                                <td  style="text-align: center;">
                                    <span data-link="{{ url('admin/course_levels/view') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-primary modal_view" data-toggle="tooltip" title="View" data-placement="top">
                                        <span class="fa fa-eye"></span>
                                    </span>
                                    <a href="{{ url('admin/course_levels/edit') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-warning" data-toggle="tooltip" title="Edit">
                                        <span class="fa fa-edit"></span>
                                    </a>
                                    {!! Form::model($pending, ['method' => 'delete', 'route' => ['admin.course_groups_deleted', $row->id], 'class' =>'btn btn-sm btn-inline btn-danger form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
                                    {!! Form::hidden('id', $row->id) !!}
                                        <span class="fa fa-trash delete"></span>
                                    {!! Form::close() !!}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div><!--.tab-content-->
        </section><!--.tabs-section-->
    </div><!--.container-fluid-->
</div><!--.page-content--> 

@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
            $("input[type='checkbox']").rcSwitcher();
            $('.table').DataTable();
        });
        $('.modal_view').on('click', function(){
            var link = $(this).data('link');
            modal_call('Course Level Details',link); //modal_call(title,route);
        });

        $('.nav-link').on('click',function(){
            var name = $(this).data('name');
            if(name == 'approved'){
                $('#pending').removeClass('active'); 
                $('#pending').attr('aria-expanded',false);
            }else{
                $('#approved').removeClass('active'); 
                $('#approved').attr('aria-expanded',false);
            }
        });

        $(".publishstatus").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
                var id = $(this).data('id');
                var urll="{{ url('admin/course_levels/status') }}/"+id;
                var msg_success = 'Updated Successfully.';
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
            },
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
    @if ($message = Session::get('success'))
    <script type="text/javascript">
        $(document).ready(function(){
            var msg = "{{ $message }}";
            notify('success',msg);
        });
    </script>
    @endif
    @include('agent.elements.info_modal')
@endpush
@endsection