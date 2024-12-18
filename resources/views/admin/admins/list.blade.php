@extends('admin.layouts.admin')
<style type="text/css">

    .dropdown-menu {
        border-color: #d8e2e7;
        margin-top: 6px;
        font-size: .8125rem;
    }
     
    .dropdown-menu a{
        color: #333;
        border-bottom: unset !important; 
    }

    .dropdown-menu a:hover{
        color: #00a8ff;
        
    }

    .dropdown-toggle::after{
        margin-left: 0;
    }

   .dropdown-item {
       padding: 4px 12px;
     }
</style>

@section('content')
@push('css-head')
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h2>Admins</h2>
                        <div class="subtitle">All admins list</div>
                    </div>
                </div>
            </div>
        </header>
        <section class="card">
            <div class="card-header">
                <a href="{{ url('admin/admins/create') }}" class="btn btn-inline btn-secondary pull-right">
                    <span class="btn-icon"> 
                        <i class="fa fa-plus"></i>
                    </span>
                    Create
                </a>
            </div>
            <div class="card-block">
                <table class="display table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="10%">Photo</th>
                            <th width="25%">Name</th>
                            <th width="30%">Email</th>
                            {{-- <th width="20%">Type</th> --}}
                            <th width="10%">Status</th>
                            <th width="10%">Options</th> 
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $key => $row)
                        <tr>
                            <td width="5%">{{ ++$key }}</td>
                            <td width="10%">

                                @if($row->attachment_id) 
                                <img src="{{ aws_media_url($row->attachment_id) }}" alt="User photo" width="50px" height="50px" class="rounded-circle">
                                @else
                                <img class="img-responsive rounded-circle tooltips" src="{{ asset('images/test/12.jpg') }}" width="50px" height="50px">
                                @endif 
                                
                                
                            </td>
                            <td width="25%">{{ $row->name }}</td>
                            <td width="30%">{{ $row->email }}</td>
                            {{-- <td width="20%">
                                @if($row->type == 1)
                                Super Admin
                                @elseif($row->type == 2)
                                Country Office
                                @elseif($row->type == 3)
                                Technical Team
                                @elseif($row->type == 4)
                                Support Team
                                @elseif($row->type == 5)
                                Marketing Team
                                @endif
                            </td> --}}
                            <td style="text-align: center;" width="10%">
                            @if($row->id != 1)
                                <input type="checkbox" name="status{{ $row->id }}" @if($row->status == 1) {{ 'checked' }} @endif data-id="{{ $row->id }}">
                            @endif
                            </td>
                            {{-- <td width="30%">
                                @if(Auth::guard('admin')->user()->type ==1)
                                <span data-url="{{ route('admin.modal-get', ['name'=>'update_admin_list_password', 'admin_id'=>$row->id]) }}" class="btn btn-sm btn-inline btn-primary open_modal_page" data-toggle="tooltip" data-title="Update Password">
                                    <span class="fa fa-key"></span>
                                </span>
                                @endif
                                <span data-link="{{ url('admin/admins/view') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-primary modal_view" data-toggle="tooltip" title="View" data-placement="top">
                                    <span class="fa fa-eye"></span>
                                </span>
                            @if($row->id != 1)
                                <a href="{{ url('admin/admins/edit') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-warning" data-toggle="tooltip" title="Edit">
                                    <span class="fa fa-edit"></span>
                                </a>
                                {!! Form::model($admins, ['method' => 'delete', 'route' => ['admin.admins_delete', $row->id], 'class' =>'btn btn-sm btn-inline btn-danger form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
                                {!! Form::hidden('id', $row->id) !!}
                                    <span class="fa fa-trash delete"></span>
                                {!! Form::close() !!}
                            @endif
                            </td> --}}
                            <td width="10%">
                                
                                <div class="btn-group text-center">
                                <span class="btn btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="padding: 0 3px;line-height: 1.2;">
                                    <i class="fa fa-bars"></i>
                                 </span>
                                <div class="dropdown-menu">
                                    <span data-link="{{ url('admin/admins/view') }}/{{ $row->id }}" class="modal_view dropdown-item " data-toggle="tooltip" title="View" data-placement="top">
                                     <span class="fa fa-eye"></span> View
                                    </span>
                               
                                    {{-- @if($row->id != 1) --}}
                                    <a href="{{ url('admin/admins/edit') }}/{{ $row->id }}" class="dropdown-item" data-toggle="tooltip" title="Edit">
                                        <span class="fa fa-edit"></span> Edit
                                    </a>
                                   {{--  @endif --}} 
                                  
                                    @if(Auth::guard('admin')->user()->can('admins:161'))
                                    <a href="{{ url('admin/admins/extra_permission') }}/{{ $row->id }}" class="dropdown-item" data-toggle="tooltip" title="Edit">
                                        <span class="fa fa-key"></span> Extra Permission
                                    </a>
                                    @endif
                                      @if(Auth::guard('admin')->user()->can('admins:161'))
                                      <span data-url="{{ route('admin.modal-get', ['name'=>'update_admin_list_password', 'admin_id'=>$row->id]) }}" class="dropdown-item open_modal_page" data-toggle="tooltip" data-title="Password Change" data-placement="top">
                                       <a href="#"> <span class="fa fa-lock"></span> Change Password</a>
                                    </span>
                                     @endif
                                     @if($row->id != 1)
                                    {!! Form::model($admins, ['method' => 'delete', 'route' => ['admin.admins_delete', $row->id], 'class' =>'dropdown-item btn-danger form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
                                    {!! Form::hidden('id', $row->id) !!}
                                       <a href="#"> <span class="fa fa-trash delete"></span> Delete</a>
                                    {!! Form::close() !!}
                                    @endif
                                </div>
                            </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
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
            modal_call('Admin Information',link); //modal_call(title,route);
        });

        $("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
                var id = $(this).data('id');
                var urll="{{ url('admin/admins/status') }}/"+id;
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
    @include('admin.elements.info_modal')
@endpush
@endsection