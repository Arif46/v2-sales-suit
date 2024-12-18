@extends('admin.layouts.admin')
@section('content')
@push('css-head')
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
    <style type="text/css">
        

        .btn_uni {
            background-color: #2e58a6 !important;
            border-width: 1px !important;
            border-color: #2e58a6 !important;
            color: #fff !important;
            border-radius: 30px !important;
            padding: 1px 15px !important;
            height: 25px;
        }

        .btn_uni:hover {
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
                        <h2>University List</h2>
                        <div class="subtitle">Make a list of Exams in "Approved Universities" that you want to use in your system. Add new Exam and check it in "Pending Universities" list.<br> Change status for approval.</div>
                    </div>
                    <div class="tbl-cell">
                        <a href="{{ url('admin/local-universities/create') }}" class="btn btn-inline btn_uni pull-right">
                           <i class="fa fa-plus"></i>
                            Create new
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
                                    Approved Universities
                                    <span class="label label-pill label-success">{{ count($approved) }}</span>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#pending" data-name="pending" role="tab" data-toggle="tab">
                                <span class="nav-link-in">
                                    Pending Universities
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
                                <th>Country</th>
                                <th>Publish</th>
                                <th>Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($approved as $key => $row)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ $row->name }} {{ $row->short_name?'('.$row->short_name.')':'' }}</td>
                                <td>{{ @$row->nationality->name }}</td>
                                <td style="text-align: center;">
                                    <input type="checkbox" class="publishstatus" name="status{{ $row->id }}" @if($row->status == 1) {{ 'checked' }} @endif data-id="{{ $row->id }}">
                                </td>
                                <td style="text-align: center;">
                                    <div class="btn-group text-center">
                                        <span class="btn btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa fa-bars"></i>
                                         </span>
                                        <div class="dropdown-menu">
                                            <span data-link="{{ url('admin/local-universities/view') }}/{{ $row->id }}" class="dropdown-item modal_view" title="View" data-placement="top">
                                                <span class="fa fa-eye"></span> View
                                            </span>
                                            <a href="{{ url('admin/local-universities/edit') }}/{{ $row->id }}" class="dropdown-item" title="Edit" style="border: 0;">
                                                <span class="fa fa-edit"></span> Edit
                                            </a>
                                        
                                            {!! Form::model($approved, ['method' => 'delete', 'route' => ['admin.local_university_delete', $row->id], 'class' =>'dropdown-item form-delete','title' => 'Delete']) !!}
                                            {!! Form::hidden('id', $row->id) !!}
                                                <span class="fa fa-trash delete"></span> Delete
                                            {!! Form::close() !!}
                                        </div>
                                    </div>

                                    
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
                                <th>Country</th>
                                <th>Publish</th>
                                <th>Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pending as $key => $row)
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>{{ $row->name }} {{ $row->location?'('.$row->location.')':'' }}</td>
                                <td>{{ @$row->nationality->name }}</td>
                                <td style="text-align: center;">
                                    <input type="checkbox" class="publishstatus" name="status{{ $row->id }}" @if($row->status == 1) {{ 'checked' }} @endif data-id="{{ $row->id }}">
                                </td>
                                <td  style="text-align: center;">
                                    <span data-link="{{ url('admin/local-universities/view') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-primary modal_view" data-toggle="tooltip" title="View" data-placement="top">
                                        <span class="fa fa-eye"></span>
                                    </span>
                                    <a href="{{ url('admin/local-universities/edit') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-warning" data-toggle="tooltip" title="Edit">
                                        <span class="fa fa-edit"></span>
                                    </a>
                                    {{-- <a href="{{ url('agent/uni-commission') }}/{{ $row->id }}" class="dropdown-item"  title="Edit">
                                            <span class="fa fa-file"></span> Commission Structure
                                        </a> --}}
                                    {!! Form::model($pending, ['method' => 'delete', 'route' => ['admin.local_university_delete', $row->id], 'class' =>'btn btn-sm btn-inline btn-danger form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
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
            modal_call('University Details',link); //modal_call(title,route);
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
                var urll="{{ url('admin/local-universities/status') }}/"+id;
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