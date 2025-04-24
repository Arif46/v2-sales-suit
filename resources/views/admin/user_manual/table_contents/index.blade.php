@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">


<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css') }}">

<style type="text/css">
    table.table-bordered.dataTable tbody th, table.table-bordered.dataTable tbody td{
        padding: 2px 10px;
    }

    .pagination{
        display: flex;
        margin: 20px 0px 10px;
    }
    .pagination li {
        padding: 3px 7px;
    }
    ul.pagination li {
        display: inline;
        font-size: 13px;
        font-weight: 600;
    }
    ul.pagination li.active{
        border-radius: unset;
        margin: unset;
        padding: 3px 11px;
        background: #00a8ff;
        color: #ffffff;
    }
    ul.pagination li a{
        color: black;
    }
    
</style>

@endpush
<div class="page-content pr-3" style="padding-top: 90px;">
    @if ($message = Session::get('success'))
    <div class="row mb-1">
        <div class="col-md-12">
            <div class="alert alert-success" style="font-size: small; border-color: #e0f3e1 !important;padding: 10px;">
              {{@$message}}
            </div>
        </div>
    </div>
    @endif
    @if ($message = Session::get('error'))
        <div class="row mb-1">
            <div class="col-md-12">
                <div class="alert alert-danger" style="font-size: small; border-color: #158a1b !important;padding: 10px;">
                {{@$message}}
                </div>
            </div>
        </div>
    @endif

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 text-right">
                <div class="top_btn_part">
                    <a href="{{ url('admin/table_content/create') }}" class="btn btn-inline btn-secondary pull-right">
                        <i class="fa fa-plus"></i>
                         Create New
                     </a>
                </div>
            </div>

            <div class="col-md-12">
                <div class="list_tbl_back">
                    <table class="table table-bordered list_table">
                    <thead>
                        <tr style="width: 100%;">
                            <th class="text-center">SL</th>
                            <th class="text-center">Chapter Name</th>
                            <th class="text-center">Sub Chapter Name </th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if($chapters->count() > 0)
                            @foreach($chapters as $key => $content)
                                <tr style="width: 100%;">
                                    <td class="text-center">{{ $key + 1 }}</td>
                                    <td class="text-center">{{ $content->name }}</td>
                                    <td class="text-center">{{ $content->parent_name }}</td>
                                    <td class="text-center">
                                        <a href="{{ url('admin/table_content/edit/'.$content->id) }}" class="btn btn-inline btn-primary" data-toggle="tooltip" title="Edit">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                      
                                        <a href="javascript:void(0);" class="btn btn-inline btn-danger delete-button" 
                                            data-id="{{ $content->id }}" 
                                            data-url="{{ url('admin/table_content/delete/'.$content->id) }}" 
                                            data-toggle="tooltip" 
                                            title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr style="width: 100%;">
                                <td colspan="4" class="text-center">No data found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                {{$chapters->appends(request()->all())->links('pagination::default')}}

                </div>
            </div>
        </div>

    </div><!--.container-fluid-->
</div><!--.page-content-->



@push('scripts')
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js') }}"></script>

<script type="text/javascript">

    $(document).ready(function () {
        $('.delete-button').click(function (e) {
            e.preventDefault();
            var url = $(this).data('url');
            var id = $(this).data('id');

            swal({
                title: "Are you sure?",
                text: "This action cannot be undone. Do you want to delete this entry?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn btn-md btn-danger",
                cancelButtonClass: "btn btn-md btn-light",
                confirmButtonText: "Yes, delete it!",
                closeOnConfirm: false,
            }, function (isConfirm) {
                if (isConfirm) {
                    window.location.href = url;
                }
            });
        });
    });

</script>

@endpush
@endsection