@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<style type="text/css">
    ul.pagination {
        margin:10px 15px 25px;
    }

    ul.pagination li {
        display: inline;
        font-size: 12px;
        font-weight: bold;
    }

    ul.pagination li a {

        color: black;
        padding: 10px 15px;
        text-decoration: none;
        transition: background-color .3s;
        border: 1px solid #eceff4;
        border-radius: 50%;
        margin: 5px;
    }

    ul.pagination li a.active {
        background-color: #4CAF50;
        padding: 10px 15px;
        margin: 4px;
        color: white;
        border: 1px solid #eceff4;
        border-radius: 50%;
        cursor: default;
    }

    ul.pagination li.active {
        background: #00a8ff;
        color: #ffffff;
        padding: 10px 15px;
        border-radius: 50%;
        margin: 5px;
    }

    /*ul.pagination li a:hover:not(.active) {background-color: #ddd;}*/
    ul.pagination li a:hover {background-color: #eceff4;}

    ul.pagination li.disabled {
        color: #a9a9a9;
        padding: 10px 15px;
        border: 1px solid #eceff4;
        border-radius: 50%;
        margin: 4px;
        cursor: default;
    }
    ul.pagination li span {
        cursor: default;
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

    .divTable{
        display: table;
        width: 100%;
    }
    .divTableRow {
        display: table-row;
    }

    .divTableCell{
        font-weight: 500;
        font-size: 12px;
        border: 1px solid #e9ecef;
        border-bottom: 0;
        background-color: #f6f8fa;
        /* padding: 6px 10px; */
    }

    .btn_excel {
        background-color: #0e7e77 !important;
        border-width: 1px !important;
        border-color: #0e7e77 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        height: 25px;
    }
    .btn_excel:hover {
        background-color: #fff !important;
        border-color: #0e7e77 !important;
        color: #0e7e77 !important;05a8cc
    }

    .excel_icon{
        color: #fff !important;
    }

    .excel_icon:hover{
        color: #05a8cc !important;
    }
    #tbl_header .tbl_header_top{
        background: #348191 !important;
    }

    #tbl_header .sams_title{
        color: #ffffff;
        font-size: 18px;
        font-weight: bold;
    }

    #tbl_header .year{
        background: #ffffff;
    }

</style>

<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css') }}">

@endpush
<div class="page-content pr-3" style="padding-top: 90px;">

      @include('admin.invoice.sub_menu_nav')

    <div class="container-fluid">
        <div class="row" style="display: flex; width: -moz-available;">
            <div class="col-md-12">
             @include('admin.invoice.invoice_tab')
            </div>
            <div class="col-md-12 mt-5">
               <section class="tabs-section">
                    <div class="">
                        <div role="tabpanel" class="active show">
                            <div class="top_application" style="width: inherit;">
                                {{-- Final Report --}}
                                @if($page=='final-report')
                                <div class="table-responsive" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                                    <?php 
                                        $month_ary = [
                                            'Jan' => 'January',
                                            'Feb' => 'February',
                                            'Mar' => 'March',
                                            'Apr' => 'April',
                                            'May' => 'May',
                                            'Jun' => 'June',
                                            'Jul' => 'July',
                                            'Aug' => 'August',
                                            'Sep' => 'September',
                                            'Oct' => 'October',
                                            'Nov' => 'November',
                                            'Dec' => 'December',
                                        ];
                                    ?>
                                    <table class="table table-bordered list_table" id="tbl_header">
                                        <thead>
                                            <tr>
                                                <th colspan="10" class="text-center tbl_header_top"><span class="sams_title">Sams Global UK CRM INCOME</span></th>
                                            </tr>
                                            <tr>
                                                <th class="year"></th>
                                                <th colspan="3" class="text-center year">{{$year_01}}</th>
                                                <th colspan="3" class="text-center year">{{$year_02}}</th> 
                                                <th colspan="3" class="text-center year">{{$year_03}}</th> 
                                            </tr>
                                            <tr>
                                                <th>Month</th>
                                                <th class="text-center">New</th>
                                                <th class="text-center">Renew</th>
                                                <th class="text-center">AMT</th>
                                                <th class="text-center">New </th>
                                                <th class="text-center">Renew</th>
                                                <th class="text-center">AMT</th>
                                                <th class="text-center">New </th>
                                                <th class="text-center">Renew</th>
                                                <th class="text-center">AMT</th>
                                            </tr> 
                                        </thead>
                                        
                                        <tbody>
                                            @foreach($month_ary as $key=>$val)
                                            <tr>
                                                <th>{{$key}}</th>
                                                <td class="text-center">
                                                    @if(array_key_exists($val, $year_01_ary))
                                                        @if(array_key_exists('new', $year_01_ary[$val]))
                                                            {{$year_01_ary[$val]['new']}}
                                                        @else
                                                            -
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if(array_key_exists($val, $year_01_ary))
                                                        @if(array_key_exists('renew', $year_01_ary[$val]))
                                                            {{$year_01_ary[$val]['renew']}}
                                                        @else
                                                            -
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-right">
                                                    @if(array_key_exists($val, $year_01_ary))
                                                        @if(array_key_exists('atm', $year_01_ary[$val]))
                                                            {{round($year_01_ary[$val]['atm'])}}
                                                        @else
                                                            -
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if(array_key_exists($val, $year_02_ary))
                                                        @if(array_key_exists('new', $year_02_ary[$val]))
                                                            {{$year_02_ary[$val]['new']}}
                                                        @else
                                                            -
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if(array_key_exists($val, $year_02_ary))
                                                        @if(array_key_exists('renew', $year_02_ary[$val]))
                                                            {{$year_02_ary[$val]['renew']}}
                                                        @else
                                                            -
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-right">
                                                    @if(array_key_exists($val, $year_02_ary))
                                                        @if(array_key_exists('atm', $year_02_ary[$val]))
                                                            {{round($year_02_ary[$val]['atm'])}}
                                                        @else
                                                            -
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if(array_key_exists($val, $year_03_ary))
                                                        @if(array_key_exists('new', $year_03_ary[$val]))
                                                            {{$year_03_ary[$val]['new']}}
                                                        @else
                                                            -
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @if(array_key_exists($val, $year_03_ary))
                                                        @if(array_key_exists('renew', $year_03_ary[$val]))
                                                            {{$year_03_ary[$val]['renew']}}
                                                        @else
                                                            -
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td class="text-right">
                                                    @if(array_key_exists($val, $year_03_ary))
                                                        @if(array_key_exists('atm', $year_03_ary[$val]))
                                                            {{round($year_03_ary[$val]['atm'])}}
                                                        @else
                                                            -
                                                        @endif
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                            <tr>
                                                <td><span class="font-weight-bold">Total</span></td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right">{{$year_01_total}}</td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right">{{$year_02_total}}</td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right">{{$year_03_total}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                {{--End:: Final Report --}} 
                               

                                {{-- Final Report --}}
                                @elseif($page=='yearly-subscriber-details')
                                 
                                 @include('admin.invoice.reports.subscriber_details')

                                @elseif($page=='package-wise-breakdown')
                                {{-- Final Report --}}
                                @include('admin.invoice.reports.package_wise_breakdown')
                                
                                @endif
                                {{--End:: Final Report --}}


                            </div>
                        </div>
                    </div>
                </section> 
          </div>
       </div>
       
    </div><!--.container-fluid-->
</div><!--.page-content-->



@push('scripts')
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js') }}"></script>


<script type="text/javascript">
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
<script type="text/javascript">
$(function(){

    // $('#filterBtn').click(function(){
    //     //alert('ok');
    //   if ($('input[value=""]').length > 0) {
    //     //console.log('some fields are empty!')
    //     pop_up_msg('some fields are empty!');
    //     return false; 
    //   }
    // });

    $(".date").flatpickr({
        maxDate : "today",
        dateFormat:"d M Y",
    });

    var expired_date_to=$("#date_to").flatpickr({
        maxDate : "today",
        dateFormat:"d M Y"
    });

    $("#date_from").flatpickr({
      dateFormat: "d M Y",
      maxDate: "today",
      onChange:function(selectedDates, dateStr, instance){
        expired_date_to.config.minDate=dateStr;
        // $(".expired_date_to").flatpickr({
        //     dateFormat: "d M Y",
        //     minDate: dateStr
        // });
      }
    });

});
</script>
@endpush
@endsection