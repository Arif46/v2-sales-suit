@extends('admin.layouts.admin')

@push('css-head')

    {{-- <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}"> --}}

    {{-- <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}"> --}}

    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">

    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">

    {{-- <link rel="stylesheet" href="{{ asset('assets/css/lib/datatables-net/datatables.min.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/separate/vendor/datatables-net.min.css') }}"> --}}

    <link rel="stylesheet" href="{{ asset('assets/custom/datepicker/jquery-ui.css') }}">

    <style type="text/css">
        
    .divTable{
        display: table;
        width: 100%;
    }
    .divTableRow {
        display: table-row;
    }
    .divTableHeading {
        background-color: #EEE;
        display: table-header-group;
    }
    .divTableCell, .divTableHead {
        display: table-cell;
        padding: 3px 10px;
    }
    .divTableHeading {
        background-color: #EEE;
        display: table-header-group;
        font-weight: bold;
    }
    .divTableFoot {
        background-color: #EEE;
        display: table-footer-group;
        font-weight: bold;
    }
    .divTableBody {
        display: table-row-group;
    }
    #tab_table_header .divTableCell{
        font-weight: bold;
        font-size: 12px;
        border: 1px solid #e9ecef;
        border-bottom: 0;
        background-color: #f6f8fa;
        padding: 6px 10px;
    }
    .divTableCell{
        border: 1px solid lightgray;
        font-size: 13px;
    }
    .btn.dropdown-toggle:after{
        display: none;
    }
    .control-panel-container{
        display: none;
    }

    .pagination{
        display: flex;
        margin: 0px !important;
    }

    .search_filter_box {
        width: 100%;
        float: left;
        padding: 15px 15px 15px 15px;
        background: #fbfbfb !important;
        margin-bottom: 15px;
        border-radius: 5px;
    }
    .search_filter_box .form-group {
        margin-right: 8px;
        margin-bottom: 0px;
    }

    .form-control {
        font-size: 13px;
    }
    select.form-control:not([size]):not([multiple]){
        height: 33px !important;
    }

    .applyBtn {
        background-color: #2e58a6 !important;
        border-width: 1px !important;
        border-color: #2e58a6 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 0 12px !important;
        height: 28px;
    }
    .applyBtn:hover {
        background-color: #fff !important;
        border-color: #2e58a6 !important;
        color: #2e58a6 !important;
    }
    .clear_btn {
        background-color: #ffc107 !important;
        border-width: 1px !important;
        border-color: #ffc107 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 2px 12px !important;
        height: 27px;
        display: inline-block;
    }
    .clear_btn div {
        position: relative;
        top: 3px;
        font-size: 14px;
        letter-spacing: .5px;
    }

    .clear_btn a{ 
        color: #fff !important; 
    }

    .btn_excel {
        background-color: #dedbf1 !important;
        border-width: 1px !important;
        border-color: #dedbf1 !important;
        color: #2e1153 !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        height: 25px;
    }

    

    /*.btn_excel:hover {
        background-color: #fff !important;
        border-color: #0e7e77 !important;
        color: #0e7e77 !important;
    }

    .excel_icon{
        color: #fff !important;
    }

    .excel_icon:hover{
        color: #05a8cc !important;
    }*/

    .dateNicon input{
        background: #fff !important;
        border-right: none;
    }
    .dateNicon .input-group-addon{
        padding: 0 3px;
        border-left: none;
        background: #fff;
    }
    .list_table .potential_status {
        width: 17px;
        height: 17px;
        border-radius: 40px;
        margin: auto;
        color: #fff;
        line-height: 17px;
    }
    .list_table .priority_box .fast_track{
        background: #c29b5a;
    }
    .list_table .priority_box .regular{
        background: #acafb1;
    }
    .list_table .priority_box .potential{
        background: #007bff;
    }
    .list_table .priority_box .not_prospective{
        background: #dc3545;
    }
    .list_table .priority_box .futute_lead{
        background: lightseagreen;
    }
    .pagination li {
        min-width: 20px;
        min-height: 20px;
        padding: 3px 10px;
        text-align: center;
        font-size: 14px;
        margin: 0 4px;
        background: #dedbf1;
    }
    .pagination li.active{
        background: #2e1153;
        color: #fff;
    }
    .pagination li:first-child, .pagination li:last-child{
        background: #f5f4fd;
    }
    .pagination{
        margin: 20px 0 10px !important;
    }
    .office_info_counter_badge {
        /* background-image: linear-gradient(to right, rgb(46 17 83 / 19%), rgb(245, 244, 253)); */
        color: rgb(46, 17, 83);
        border-radius: 20px;
        padding: 2px 9px;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.3;
        letter-spacing: .2px;
        background: #2e1153;
        display: inline-block;
        margin: 3px;
    }
    .office_info_counter_badge i {
        background: #fff;
        padding: 3px 4px;
        border-radius: 50%;
        font-size: 8px;
        margin-left: -7px;
        margin-right: 1px;
    }

    </style>
@endpush

@section('content')

<div class="page-content pr-3" style="padding-top: 90px;"> 

    <div class="container-fluid">  
        <div class="row"> 
            <div class="col-md-12 my-1"> 
                <b>Yearly Breakdown ({{$year}})</b><br>
                <span class="badge badge-pill badge-success">Users </span>
                <span class="badge badge-pill badge-success">{{date('M', mktime(0, 0, 0, $month, 1))}}</span>
                <span class="badge badge-pill badge-success">Active - {{$active}}</span> 
                <span class="badge badge-pill badge-success">Total - {{$total}}</span> 
            </div>
            <div class="col-md-12">
                <div class="list_tbl_back">
                    <table class="table table-bordered list_table">
                        <thead>
                        <tr style="width: 100%;">
                            <th class="text-center" style="width: 4%;">SL</th>
                            <th style="width: 30%;">Name</th>
                            <th style="width: 35%;">Email</th>
                            <th style="width: 20%;">Company</th> 
                        </tr>
                        </thead>

                        <tbody>
                        @if($members->isNotEmpty())
                        @foreach($members as $key => $row)
                        <tr>
                            <td class="text-center">
                                {{ $page_sl->sl($key) }}
                            </td>
                            <td class="priority_box">
                                <strong class="text_bold"> {{ $row->name }} </strong>
                            </td>
                            <td> 
                               {{$row->email}}
                            </td> 
                            <td>{{cn($row,'company.name','')}}</td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td class="text-center" colspan="8">
                                <span class="text-danger">No Subscriber available.</span>
                            </td>
                        </tr>
                        @endif
                        </tbody>

                    </table>

                    {{ $members->appends(request()->all())->links() }}

                </div>
            </div>

    </div><!--.container-fluid-->
    </div><!--.container-fluid-->
</div><!--.page-content-->

@endsection

@push('scripts')

<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>

{{-- <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script> --}}
{{-- <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}
{{-- date picker --}}
<script src="{{ asset('/assets/custom/datepicker/jquery-ui.js') }}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

<script type="text/javascript">
   
</script>

<script type="text/javascript">
   
</script>

<script>
 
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