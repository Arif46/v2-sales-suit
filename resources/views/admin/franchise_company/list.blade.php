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
    .pagination {
        display: inline-flex;
    }
    .pagination li{
        padding: 3px 7px;
    }
    .pagination li.active{
        background: #00a8ff; 
        color: #fff;
        border-radius: 3px;
    }

    .action-btn{ 
      background-color: #2e58a6 !important;
      color: #fff !important;
      border-color:#2e58a6 !important;
    } 

    .action-btn:hover{
      color: #2e58a6 !important;
      background-color: #fff !important;
      border-color: #2e58a6 !important; 
    }
     

    .action-btn-rounded{ 
      border-radius:25px !important;
    }

    .bootstrap-table .table a, .fixed-table-body .table a, .table a {
     border-bottom: solid 1px #ffffff; 
    position: relative;
    top: -1px;
}
</style>
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h2>Franchise Companies</h2> 
                    </div>
                    <div class="tbl-cell">
                        <a href="{{ url('admin/franchise-companies/create') }}" class="btn btn-inline action-btn action-btn-rounded pull-right"> 
                            Create new
                        </a>
                    </div>
                </div>
            </div>
        </header>
        
            
    <table class="display table table-striped table-bordered" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Country</th> 
                <th class="text-center">Users</th> 
                <th class="text-center">Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($franchise_companies as $key => $row)
            <tr>
                <td>{{ $franchise_companies->firstItem() + $key }}</td>
                <td>{{ $row->name }}</td> 
                <td>{{ cn($row, 'country_name.name','') }}</td> 
                <td class="text-center">
                    @php 
                    $company_wise_user_count = model('Applyuser')::where('company_id', $row->id)->count(); 
                    @endphp

                    {{-- @if($company_wise_user_count > 0) --}}
                        <a  href="{{ url('admin/company-wise-franchise-user')}}/{{ $row->id}}" style="text-underline-position: none;">{{ $company_wise_user_count }}</a> 
                   {{--  @endif --}} 
                </td> 
                
                <td style="text-align: center;">
                    <input type="checkbox" name="status{{ $row->id }}" @if($row->status == 1) {{ 'checked' }} @endif data-id="{{ $row->id }}">
                </td>
                <td style="text-align: center;"> 
                    <a href="{{ url('admin/franchise-companies/edit') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-warning" data-toggle="tooltip" title="Edit">
                        <span class="fa fa-edit"></span>
                    </a>
                    {!! Form::model($franchise_companies, ['method' => 'delete', 'route' => ['admin.franchise_companies_delete', $row->id], 'class' =>'btn btn-sm btn-inline btn-danger form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
                    {!! Form::hidden('id', $row->id) !!}
                        <span class="fa fa-trash delete"></span>
                    {!! Form::close() !!}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <br/>
    <div class="text-center pagaination float-left">
        {{ $franchise_companies->appends(request()->all())->links() }}
    </div>
                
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
            //$('.table').DataTable();
        });
        $('.modal_view').on('click', function(){
            var link = $(this).data('link');
            modal_call('Level Details',link); //modal_call(title,route);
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

        $("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
                var id = $(this).data('id');
                var urll="{{ url('admin/franchise-companies/status') }}/"+id;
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