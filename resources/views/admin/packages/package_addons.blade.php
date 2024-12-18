@extends('admin.layouts.admin')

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
                        <h2>Package Addons</h2>
                        <div class="subtitle">To configure package addons.</div>
                    </div>
                    <div class="tbl-cell">
                        <span data-url="{{ route('admin.modal-get', ['name'=>'add_edit_package_addon']) }}" class="btn btn-inline btn-secondary pull-right open_modal_page" title="Add Package Addon" data-title="Add Package Addon">
                            <span class="btn-icon"> 
                                <i class="fa fa-plus"></i>
                            </span>
                            Create new
                        </span>
                    </div>
                </div>
            </div>
        </header>
        <section class="card">
            <div class="card-block">
                <table class="display table table-striped table-bordered" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Package</th>
                            <th>Unit</th>
                            <th>Feature Price</th>
                            <th>Additional Features</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($package_addons as $key => $row)
                        <tr>
                            <td>{{ ++$key }}</td>
                            <td>{{ cn($row, 'package.name', 'N/A') }}</td>
                            
                            <td>
                                {{ $row->unit_quantity }}
                                <span class="badge badge-success">
                                    {{ $row->unit_type }}
                                </span>
                            </td>

                            <td>
                                @if($row->feature_type=='user')
                                User Price:
                                @elseif($row->feature_type=='email')
                                Email Price: 
                                @elseif($row->feature_type=='storage')
                                Storage Price:
                                @endif
                                {{ nf($row->feature_price) }}
                            </td>

                            <td>
                                @if($row->additional_user)
                                Additional User: 
                                {{ nf($row->additional_user) }}
                                <br>
                                @endif

                                @if($row->additional_email)
                                Additional Email: 
                                {{ nf($row->additional_email) }}
                                <br>
                                @endif

                                @if($row->additional_storage)
                                Additional Storage: 
                                {{ nf($row->additional_storage) }} GB
                                <br>
                                @endif
                            </td>

                            <td style="text-align: center;">

                                <span data-url="{{ route('admin.modal-get', ['name'=>'add_edit_package_addon', 'id'=>$row->id]) }}" class="btn btn-sm btn-inline btn-primary open_modal_page" data-toggle="tooltip" title="Edit Package Addon" data-placement="top" data-title="Add Package Addon">
                                    <i class="fa fa-edit"></i>
                                </span>

                                {{-- <span href="{{ url('admin/packages/edit') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-warning" data-toggle="tooltip" title="Edit">
                                    <span class="fa fa-edit"></span>
                                </span> --}}

                                {!! Form::model($package_addons, ['method' => 'delete', 'route' => ['admin.package-addon-delete', $row->id], 'class' =>'btn btn-sm btn-inline btn-danger form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
                                {!! Form::hidden('id', $row->id) !!}
                                    <span class="fa fa-trash delete"></span>
                                {!! Form::close() !!}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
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
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

    @js('inputmask/dist/jquery.inputmask.min.js')

    <script type="text/javascript">
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
            $("input[type='checkbox']").rcSwitcher();
            $('.table').DataTable();
        });

        $("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
                var id = $(this).data('id');
                var urll="{{ url('admin/packages/status') }}/"+id;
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

@endpush
@endsection