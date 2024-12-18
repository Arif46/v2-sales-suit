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

    .table thead th{
        padding-top: 5px;
        padding-bottom: 5px;
    }
    .table.table-sm td{
        padding: 0px 10px;
    }
</style>
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h2 style="font-size: 1.5rem;">Franchise Users</h2> 
                    </div>
                    <div class="tbl-cell">
                        {{-- <a href="{{ url('admin/franchise-user/create') }}" class="btn btn-sm action-btn action-btn-rounded pull-right" style="font-size:15px; padding: 0 10px !important;"> 
                            Create new
                        </a> --}}

                        <a data-url="{{ route('admin.modal-get',['name'=>'company_wise_franchise_user', 'company_id'=>$franchise_company->id]) }}" class="btn btn-sm action-btn action-btn-rounded pull-right open_modal_page" data-title="Add Franchise User" style="font-size:15px; padding: 0 10px !important;"> 
                            Create new
                        </a>
                    </div>
                </div>
            </div>
        </header>
        
            
    <table class="display table table-striped table-bordered table-sm table-hover" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Designation</th>
                <th>Country</th>
                <th>Email</th>  
                <th class="text-center">Options</th>
            </tr>
        </thead>
        <tbody>
            @foreach($company_wise_franchise_user as $key => $row)
            <tr>
                <td>{{ $company_wise_franchise_user->firstItem() + $key }}</td>
                <td>
                    @if($row->photo !='')
                        <img class="img-responsive circle_img"  style="height: 20px;width:20px;border-radius: 100%;margin-right:3px;" src="{{ tmp_aws_media($row->aws_media_photo) }}" alt="Picture" data-toggle="tooltip" title="{{$row->name}}" data-placement="top">
                    @else
                        <img class="img-responsive circle_img" src="{{ default_avatar() }}" alt="User Image" style="width:20px; height: 20px;"> 
                    @endif 
                    {{$row->name}}

                </td> 
                
                <td>{{$row->designation}}</td>
                <td>{{ cn($row,'fanchise_company.country_name.name','') }}</td>
                <td>{{$row->email}}</td>  
                <td style="text-align: center;"> 
                   {{--  <a href="{{ url('admin/franchise-user/edit') }}/{{ $row->id }}" class="btn btn-sm btn-inline btn-warning" data-toggle="tooltip" title="Edit">
                        <span class="fa fa-edit"></span>
                    </a>  --}}

                    <a data-url="{{ route('admin.modal-get',['name'=>'edit_company_wise_franchise_user', 'apply_id'=>$row->id,'company_id'=>$row->company_id]) }}" class="btn btn-sm btn-inline btn-warning open_modal_page" data-toggle="tooltip" data-title="Edit Franchise User">
                        <span class="fa fa-edit"></span>
                    </a>
                    {!! Form::model($franchise_user, ['method' => 'delete', 'route' => ['admin.franchise_user_delete', $row->id], 'class' =>'btn btn-sm btn-inline btn-danger form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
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
        {{ $company_wise_franchise_user->appends(request()->all())->links() }}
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