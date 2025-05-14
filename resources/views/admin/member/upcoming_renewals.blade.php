@extends('admin.layouts.admin')

@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">

<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">

<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">

<link rel="stylesheet" href="{{ asset('assets/custom/datepicker/jquery-ui.css') }}">

<style type="text/css">
    .divTable {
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

    .divTableCell,
    .divTableHead {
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

    #tab_table_header .divTableCell {
        font-weight: bold;
        font-size: 12px;
        border: 1px solid #e9ecef;
        border-bottom: 0;
        background-color: #f6f8fa;
        padding: 6px 10px;
    }

    .divTableCell {
        border: 1px solid lightgray;
        font-size: 13px;
    }

    .btn.dropdown-toggle:after {
        display: none;
    }

    .control-panel-container {
        display: none;
    }

    .pagination {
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

    select.form-control:not([size]):not([multiple]) {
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

    .clear_btn a {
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

    .dateNicon input {
        background: #fff !important;
        border-right: none;
    }

    .dateNicon .input-group-addon {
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

    .list_table .priority_box .fast_track {
        background: #c29b5a;
    }

    .list_table .priority_box .regular {
        background: #acafb1;
    }

    .list_table .priority_box .potential {
        background: #007bff;
    }

    .list_table .priority_box .not_prospective {
        background: #dc3545;
    }

    .list_table .priority_box .futute_lead {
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

    .pagination li.active {
        background: #2e1153;
        color: #fff;
    }

    .pagination li:first-child,
    .pagination li:last-child {
        background: #f5f4fd;
    }

    .pagination {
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
        margin: 2px;
    }

    .office_info_counter_badge i {
        background: #fff;
        padding: 3px 4px;
        border-radius: 50%;
        font-size: 8px;
        margin-left: -7px;
        margin-right: 1px;
    }

    .activity_counter_badge {
        /* background-image: linear-gradient(to right, rgb(46 17 83 / 19%), rgb(245, 244, 253)); */
        background-color: #e7f3ea;
        color: rgb(46, 17, 83);
        border-radius: 20px;
        padding: 6px 0px;
        font-size: 10px;
        font-weight: 500;
        line-height: 1.3;
        letter-spacing: .2px;
        display: inline-block;
        margin: 1px;
        width: 26px !important;
        height: 26px !important;
        cursor: pointer;
        border: 1px solid #e7f3ea;
    }

    .activity_counter_badge:hover {
        background-color: #ffffff;
        color: #0ba52e;
        ;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s !important;
        border: 1px solid #0ba52e;
    }

    .swraper.light .stoggler .slabel-off {
        background: #2e1153 !important;
        color: #fff;
    }

    .swraper.light .stoggler .slabel-on {
        background: #2e1153 !important;
        color: #fff;
    }

    .submit_button {
        background-color: #2e1153;
        border-width: 1px;
        border-color: #2e1153;
        color: #fff;
        border-radius: 30px;
        padding: 0 7px !important;
        height: 18px !important;
        font-size: .7rem !important;
        line-height: 1 !important;
    }

    .hover-circle {
        margin-right: -10px;
        transition: .3s;
    }

    .hover-circle:hover {
        /* margin-left: 0px; */
        margin-right: -3px;
        transition: .3s;
    }

    .title-hover:hover {
        color: rgb(255,127,0) !important;
    }
</style>
@endpush

@section('content')

<div class="page-content pr-3" style="padding-top: 90px;">

    @include('admin.member.sub_menu_nav')

    <div class="container-fluid">

        <div class="row">
            <div class="col-md-12">
                <form action="{{ url()->current() }}" method="GET">
                    <div class="filter_top_part">
                        <div class="form-row">
                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                    Expire Date (From)
                                </label>
                                <div class="input-group dateNicon">
                                    <input type="text" class="form-control datepicker" name="expired_date" id="expire_date_from" placeholder="From" autocomplete="off" value="{{ old('expired_date') }}">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                    Expire Date (To)
                                </label>
                                <div class="input-group dateNicon">
                                    <input type="text" class="form-control datepicker expired_date_to" name="expired_date_to" id="expired_date_to" placeholder="To" autocomplete="off" value="">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                    SAMS APPLY
                                </label>
                                <select class="form-control" name="preference" id="preference">
                                    <option value="0" selected="">Select One</option>
                                    <option value=1 @if(old('preference')==1) selected="" @endif>YES</option>

                                    <option value=2 @if(old('preference')==2) selected="" @endif>No </option>
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                    Package
                                </label>
                                <select id="package" name="package" class="form-control">
                                    <option selected="" value="">Select Package</option>
                                    @foreach($package as $id=>$name)
                                    <option @if($id==old('package')) @endif value="{{$id}}">{{$name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 form-group my-2">
                                <label class="form-label">
                                    Verified
                                </label>
                                <select id="email_verified" name="email_verified" class="form-control">
                                    <option value="none" disabled="" selected=""> Select Verified</option>
                                    <option value="verified" @if(old('email_verified')=='verified') selected="" @endif>Verified Email</option>
                                    <option value="unverified" @if(old('email_verified')=='unverified') selected="" @endif>Unverified Email</option>
                                </select>
                            </div>
                            <div class="col-md-3 form-group my-2">
                                <label class="form-label">
                                    Franchise
                                </label>
                                <select id="franchise" name="franchise" class="form-control">
                                    <option value="" disabled="" selected="">Select Franchise</option>
                                    @foreach($franchise as $id=>$name)
                                    <option value="{{ $id }}" @if($id==old('franchise')) selected="selected" @endif>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 form-group my-2">
                                <label class="form-label">
                                    Country
                                </label>
                                <select id="country" name="country" class="form-control">
                                    <option value="" disabled="" selected="">Select Country</option>
                                    @foreach($countries as $id=>$name)
                                    <option value="{{ $id }}" @if($id==old('country')) selected="selected" @endif>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 form-group my-2">
                                <label class="form-label">
                                    Invoice Status
                                </label>
                                <select id="invoice" name="invoice" class="form-control">
                                    <option value="none" disabled="" selected="">Select Status</option>
                                    <option value="Paid" @if(old('invoice')=='Paid') selected="" @endif>Paid</option>
                                    <option value="Due" @if(old('invoice')=='Due') selected="" @endif>Due</option>
                                    <option value="Missing" @if(old('invoice')=='Missing') selected="" @endif>None</option>
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                    Client Name
                                </label>
                                <input type="text" class="form-control form-control-sm" name="client_name" placeholder="Client name" value="{{ old('client_name') }}" />
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                    Expired Status
                                </label>
                                <select id="expired_date_status" name="expired_date_status" class="form-control">
                                    <option value="none" disabled="" selected="">Select Status</option>
                                    <option value="Yes" @if(old('expired_date_status')=='Yes') selected="" @endif>Yes</option>
                                    <option value="No" @if(old('expired_date_status')=='No') selected="" @endif>No</option>
                                </select>
                            </div>
                            <div class="col-md-3 form-group text-center">
                                <label class="form-label">
                                    &nbsp;
                                </label>
                                <button type="submit" class="btn submit_button mr-1 get_data_btn">
                                    Search
                                </button>
                                <a href="{{ url()->current() }}" class="btn cancel_button">
                                    <i class="fa fa-refresh" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 text-right my-1">
                {{-- @php
                $currentURL = \Request::fullUrl();
                $parameters = [];
                $parameters = (explode("?",$currentURL));

                if(isset($parameters[1]) != null){
                $param = $parameters[1];
                }else{
                $param ='';
                }
                @endphp --}}
                @php
                $params = [
                    'expired_date' => request()->expired_date,
                    'expired_date_to' => request()->expired_date_to,
                    'preference' => request()->preference,
                    'package' => request()->package,
                    'email_verified' => request()->email_verified,
                    'franchise' => request()->franchise,
                    'country' => request()->country,
                    'invoice' => request()->invoice,
                    'client_name' => request()->client_name,
                    'email' => request()->email,
                    'expired_date_status' => request()->expired_date_status,
                ];
            @endphp
            
            <a class="p-2 badge badge-primary font-weight-bold text-uppercase"
               href="{{ route('admin.members.upcoming-renewals-download', $params) }}"
               style="background: none;">
                <span class="btn btn-sm btn_excel">
                    <i class="fa fa-cloud-download excel_icon" aria-hidden="true"></i>
                    <span style="text-transform: capitalize !important;"> Export</span>
                </span>
            </a>
            
            </div>
            <div class="col-md-12">
                @foreach($tmp_arr as $key => $row)
                <div class="list_tbl_back mb-3">
                    <div class="d-flex mb-2">
                        <span class="badge badge-pill badge-success mr-2">{{$row['month']}}</span>
                        <span class="badge badge-pill badge-info badge-sm mr-2">Expiring Clients: {{count($row['list'])}}</span>
                        <span class="badge badge-pill badge-info badge-sm mr-2">Total Expected Renewal Income: £<span id="total_amount{{$key}}">{{round($row['total'])}}</span> (Without Discount)</span>
                    </div>
                    <table class="table table-bordered list_table">
                        <thead>
                            <tr style="width: 100%;">
                                <th class="text-center" style="width: 3%;">SN</th>
                                <th style="width: 18%;">Client Information</th>

                                <th class="text-center" style="width: 20%;">Activity <i class="fa fa-info-circle tooltips" title="1st row - Lead Number , 2nd row - Daily Login" aria-hidden="true" style="font-size: 12px; cursor: pointer;"></i></th>
                                <th class="text-center" style="width: 6%;">Package</th>
                                <th class="text-center" style="width: 9%;">New Invoice Created</th>
                                <th class="text-center" style="width: 6%;">Remarks</th>
                                <th class="text-center" style="width: 8%;">Renewal Income</th>
                                <th class="text-center" style="width: 6%;">Expire Date</th>
                                <th class="text-center" style="width: 8%;">Client Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            
                            @if(!empty($row['list']) && count($row['list']) > 0)
                                
                                @foreach($row['list'] as $k => $item)

                                    <tr>
                                        <td class="text-center">
                                            {{ $k+1 }}
                                        </td>
                                        <td>

                                            @php
                                                $id = hash_ids($item->id);
                                            @endphp
                                            <a href="{{url('admin/member/profile/')}}/{{$id}}" target="_blank" style="border-bottom: none; font-size: large;">

                                                <span style="font-weight: 700;" class="text_bold title-hover"> {{ $item->name }} </span>
                                            </a>
                                            .
                                            <span class="tooltips" title="" style="color: #868e96; margin-top: 1px; display: inline-block;" data-original-title="Registration Date">
                                                <i class="fa fa-calendar-plus-o" style="color: #908f8f;"></i>
                                                {{$item->created_at->format('d M Y')}}
                                            </span>
                                            .
                                            @php

                                                $date1 = date_create(date('Y-m-d'));
                                                $date2 = date_create($item->created_at);
                                                //date_diff($date1, $date2)->format('%y years, %m months and %d days');
                                                $dateDifference = date_diff($date1, $date2)->format('%y Years');
                                                $monthDifference = date_diff($date1, $date2)->format('%m Months');
                                                $dayDifference = date_diff($date1, $date2)->format('%d Days');
                                            @endphp

                                            <span class="package_badge" style="background-image: linear-gradient(to right, rgb(126 162 166 / 13%), rgb(245, 244, 253)); color: #03A9F4; padding: 1px 7px;">
                                                @if($dateDifference != '0 Years')
                                                    {{ $dateDifference }}
                                                @elseif($monthDifference != '0 Months')
                                                    {{ $monthDifference }}
                                                @elseif($dayDifference != '0 Days')
                                                    {{ $dayDifference }}
                                                @endif
                                            </span>
                                            
                                            @if(cn($item, 'setup_status.overall_setup_status', NULL)==NULL)
                                            <span>•</span>
                                            <i class="fa fa-warning text-danger tooltips" title="Setup not Finished" style="margin-left: 3px;"></i>
                                            @endif
                                            @if($item->primary_user)
                                            @if($item->primary_user->verified==0)
                                            <span>•</span>
                                            <i class="fa fa-envelope text-danger tooltips" title="Not Verified" style="color: #2e1153; margin-left: 3px;"></i>
                                            @endif
                                            @endif

                                            @if($item->has_training)
                                            <span>•</span>
                                            <i class="fa fa-check-circle tooltips" title="Training Conducted" style="color: #2e1153; margin-left: 3px;"></i>
                                            @endif

                                            @if($item->has_white_labelling == 1)
                                                <span>•</span>
                                                <span class="tooltips" title="Whitelevel" style="padding: 4px 3px;
                                                    background: #c8e6f3;
                                                    border-radius: 20px;
                                                    font-size: 10px;">
                                                    <span>
                                                        WL
                                                    </span>
                                                </span>
                                            @endif

                                            @php
                                            $exist = \DB::table("fb_leadgen_settings")->where([
                                            'company_id'=>$item->id,
                                            ['long_lived_user_token','!=',NULL]
                                            ])->exists();
                                            @endphp

                                            @if($exist == true)
                                                <span>•</span>
                                                <span title="Facebook Integrated" class="tooltips">
                                                    <i class="fa fa-facebook-official"  aria-hidden="true"></i>
                                                </span>
                                            @endif

                                            @if(cn($item, 'setup_status.apply_preference_setup_status', NULL) != NULL)
                                            <span>

                                                @php
                                                $apply_pref_status=cn($item, 'setup_status.apply_preference_setup_status', NULL);
                                                @endphp

                                                @if($apply_pref_status==3)

                                                    @if($item->apply_agreement)
                                                        @php
                                                            $toDate = \Carbon\Carbon::parse($item->apply_agreement->end_date);
                                                            $fromDate = \Carbon\Carbon::today();
                                                
                                                            $days = $toDate->diffInDays($fromDate);
                                                            $string = $days > 1 ? $days." Days" : $days." Day";
                                                            $end_date = now()->parse($item->apply_agreement->end_date);
                                                        @endphp
                                                        @if($end_date >= now()->format('Y-m-d'))
                                                        <span>•</span>
                                                        <span class="tooltips" title="Expired Date: {{ date('d M Y', strtotime($end_date)) }} - {{$string}}" style="font-size: 11px;background: darkolivegreen;width: 17px;height: 17px;color: #fff;text-align: center;border-radius: 50%; line-height: 17px; padding: 1px 4px;">
                                                            <span>A</span>
                                                        </span>
                                                        @endif
                                                    @endif
                                                @endif
                                            </span>
                                            @endif
                                            <br>
                                            @if(@$item->city)
                                            <span style="font-size: 12px; color: #868e96;">{{$item->city}}</span>
                                            @endif

                                            @if(@$item->city && @$item->company_country->name),
                                            <span style="font-size: 12px; color: #868e96;">{{@$item->company_country->name}}</span>
                                            @endif
                                        </td>
                                        <td class="text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">
                                            @foreach($lead_counter as $l)
                                            @if($l['company_id'] == $item->id)
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-1">
                                                <span>
                                                    {{$l['day_1'] == 0 ? '.' : $l['day_1']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-2">
                                                <span>
                                                    {{$l['day_2'] == 0 ? '.' : $l['day_2']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-3">
                                                <span>
                                                    {{$l['day_3'] == 0 ? '.' : $l['day_3']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-4">
                                                <span>
                                                    {{$l['day_4'] == 0 ? '.' : $l['day_4']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-5">
                                                <span>
                                                    {{$l['day_5'] == 0 ? '.' : $l['day_5']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-6">
                                                <span>
                                                    {{$l['day_6'] == 0 ? '.' : $l['day_6']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-7">
                                                <span>
                                                    {{$l['day_7'] == 0 ? '.' : $l['day_7']}}
                                                </span>
                                            </span>
                                            <span style="border-left: 1px solid #9E9E9E; border-radius: 0px; padding: 3px;margin-left: 15px;margin-right: 0px;"> </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-7-14">
                                                <span>
                                                    {{$l['day_7_14'] == 0 ? '.' : $l['day_7_14']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-14-30">
                                                <span>
                                                    {{$l['day_14_30'] == 0 ? '.' : $l['day_14_30']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Month-2-4">
                                                <span>
                                                    {{$l['month_2_4'] == 0 ? '.' : $l['month_2_4']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Month-4-6">
                                                <span>
                                                    {{$l['month_4_6'] == 0 ? '.' : $l['month_4_6']}}
                                                </span>
                                            </span>
                                            @endif
                                            @endforeach
                                            <br>
                                            @foreach($login_data as $log)
                                            @if($log['company_id'] == $item->id)
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-1">
                                                <span>
                                                    {{$log['day_1'] == 0 ? '.' : $log['day_1']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-2">
                                                <span>
                                                    {{$log['day_2'] == 0 ? '.' : $log['day_2']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-3">
                                                <span>
                                                    {{$log['day_3'] == 0 ? '.' : $log['day_3']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-4">
                                                <span>
                                                    {{$log['day_4'] == 0 ? '.' : $log['day_4']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-5">
                                                <span>
                                                    {{$log['day_5'] == 0 ? '.' : $log['day_5']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-6">
                                                <span>
                                                    {{$log['day_6'] == 0 ? '.' : $log['day_6']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-7">
                                                <span>
                                                    {{$log['day_7'] == 0 ? '.' : $log['day_7']}}
                                                </span>
                                            </span>
                                            <span style="border-left: 1px solid #9E9E9E; border-radius: 0px; padding: 3px;margin-left: 15px;margin-right: 0px;"> </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-7-14">
                                                <span>
                                                    {{$log['day_7_14'] == 0 ? '.' : $log['day_7_14']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Day-14-30">
                                                <span>
                                                    {{$log['day_14_30'] == 0 ? '.' : $log['day_14_30']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Month-2-4">
                                                <span>
                                                    {{$log['month_2_4'] == 0 ? '.' : $log['month_2_4']}}
                                                </span>
                                            </span>
                                            <span class="activity_counter_badge tooltips hover-circle" title="Month-4-6">
                                                <span>
                                                    {{$log['month_4_6'] == 0 ? '.' : $log['month_4_6']}}
                                                </span>
                                            </span>
                                            @endif
                                            @endforeach
                                        </td>
                                        <td class="text-center">

                                            @if($item->company_package->name != NULL)
                                            <label class="label custom-label mb-1" style="font-size: 12px;color: rgb(61, 84, 71);background: rgb(219, 228, 234); font-weight: bold;">
                                                <span style="font-size: 12px; color: #868e96;">{{$item->company_package->name}}</span>
                                            </label>
                                            @elseif(cn($item,'company_invoice_last.package.name',NULL) != NULL)
                                            <label class="label custom-label mb-1 d-block" style="font-size: 12px;color: rgb(61, 84, 71);background: rgb(219, 228, 234); font-weight: bold;">
                                                <span style="font-size: 12px; color: #868e96;">{{cn($item,'company_invoice_last.package.name','-')}}</span>
                                            </label>
                                            @else
                                            <span class="badge badge-secondary badge-sm" style="font-size: 12px;background: #dedbf1 !important;color: #535353;display: block;width: 19%;margin-left: 39.5%;margin-bottom: 5px;">-</span>
                                            
                                            @endif

                                            @if(count($item->company_invoices) > 0)
                                            @php 
                                                $year = cn($item,'company_invoice_last.created_at',NULL) != NULL ? date('Y', strtotime(cn($item,'company_invoice_last.created_at',NULL))) : NULL;
                                                $month = cn($item,'company_invoice_last.created_at',NULL) != NULL ? date('m', strtotime(cn($item,'company_invoice_last.created_at',NULL))) : NULL;
                                                $current_month = date('m');
                                                $current_year = date('Y');

                                            @endphp
                                            
                                            @if($current_month <= $month && $current_year > $year)
                                                <span class="d-block"></span>
                                                <span class="badge badge-secondary badge-sm" style="font-size: 12px;background: #dedbf1 !important;color: #535353;margin-bottom:5px;">-</span>
                                            @elseif($current_month > $month && ($year == $current_year || $year < $current_year))
                                                <span class="d-block"></span>
                                                <span class="badge badge-secondary badge-sm" style="font-size: 12px;background: #dedbf1 !important;color: #535353;margin-bottom:5px;">-</span>
                                            @endif
                                            
                                            <div class="">
                                                @foreach($item->company_invoices as $i => $invoice)

                                                @php 
                                                    $year1 = date('Y', strtotime($invoice->created_at));
                                                    $month1 = date('m', strtotime($invoice->created_at));
                                                    $current_month1 = date('m');
                                                    $current_year1 = date('Y');

                                                @endphp
                                                
                                                <div class="d-block mb-1">
                                                    <span class="badge badge-secondary" @if($current_month1 == $month1 && $current_year1 == $year1) style="font-size: 12px;background: #85d685 !important;color: #fff;" @else style="font-size: 12px;background: #dedbf1 !important;color: #535353;" @endif>
                                                        {{$invoice->pricing_period}}M
                                                        
                                                        @if($invoice && $invoice->invoice_details_user)
                                                            @php
                                                            $total_user = 0;
                                                            foreach($invoice->invoice_details_user as $key => $inv){
                                                            $total_user += $inv->num_of_user;
                                                            }

                                                            @endphp
                                                            <span style="font-size: 10px;font-family: cursive;">({{$total_user}})</span>
                                                            @if(count($item->company_invoices) > 1 && $i - 1)
                                                            @endif
                                                            @endif
                                                    </span>
                                                    
                                                </div>
                                                @endforeach
                                            </div>
                                            @else
                                                <span class="d-block"></span>
                                                <span class="badge badge-secondary badge-sm" style="font-size: 12px;background: #dedbf1 !important;color: #535353;">-</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span><input type="radio" id="button_show{{$item->id}}" data-id="{{ $item->id }}" data-val="1" name="button_show{{$item->id}}" value="1"> Yes</span>
                                            <span><input type="radio" id="button_show{{$item->id}}" data-id="{{ $item->id }}" data-val="2" checked name="button_show{{$item->id}}" value="2"> No</span>

                                            @if(cn($item,'company_invoice_last.id',NULL) != NULL)
                                            <div class="dropdown action_dropdown tooltips open_modal_page" title="" data-url="{{ route('admin.modal-get', ['name'=>'sams_invoice_details_n', 'invoice_id'=>$item['company_invoice_last']['id']]) }}" data-title="Invoice Details" data-original-title="View">
                                                <i class="fa fa-file-text dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 7px;"></i>
                                            </div>
                                            @endif
                                            <button class="btn open_modal_page submit_button mt-1 ml-2 d-none" id="create_invoice_btn{{$item->id}}" data-title="Create New Invoice" data-url="{{ route('admin.modal-get', ['name'=>'create_billing_invoice', 'company_id'=>$item->id]) }}">
                                                Create Invoice
                                            </button>

                                        </td>
                                        <td class="text-center">
                                            @if($item->renewal_all_remarks_count > 0)
                                            <span class="tooltips d-block" title="{{cn($item,'renewal_remarks.remarks','-')}}">
                                                <i class="fa fa-commenting-o" style="font-size: 20px;"></i>
                                            </span>
                                            <span style="position: absolute; background: #556b2f; border-radius: 50%; margin-left: 19px; margin-top: -25px; color: #fff; font-size: 8.5px;font-family: cursive; width: 12px; height: 12px; text-align-last: center;">
                                                <span style="top: 0px; position: relative;">{{$item->renewal_all_remarks_count}}</span>
                                            </span>
                                            @endif
                                            <button class="btn open_modal_page submit_button ml-2 mt-1" id="create_remarks_btn{{$item->id}}" data-title="Create New Remarks" data-url="{{ route('admin.modal-get', ['name'=>'create_remarks', 'company_id'=>$item->id]) }}">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </td>

                                        <td class="text-center">
                                            {{-- <input type="checkbox" class="d-none" id="toggle{{ $item->id }}" name="status{{ $item->id }}" data-id="{{ $item->id }}" data-amount="{{ $item['company_invoice_last']['net_total'] }}" data-key="{{$key}}"> --}}
                                            @php
                                                $discount = $item['company_invoice_last']['discount'] ?? 0;
                                                $grand_total = ($item['company_invoice_last']['net_total'] - $item['company_invoice_last']['discount']) ?? 0;
                                                $net_total = $item['company_invoice_last']['net_total'] ?? 0;

                                                $amount = $discount > 0 ? ($discount/$net_total)*100 : 00;
                                            @endphp
                                            <span class="tooltips d-block" id="amount_count" title="Without discount">
                                                £{{round($grand_total) ?? 00}}
                                            </span>
                                            @if($amount > 0)
                                            <span class="tooltips" title="Discount">{{round($amount) ?? 0}}%</span>
                                            @endif
                                        </td>

                                        <td class="divTableCell text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 700;">

                                            @php
                                                $current_date = \Carbon\Carbon::today();
                                                $expired_date = \Carbon\Carbon::parse($item->expired_date);
                                                $diff = $current_date->diffInWeeks($expired_date);
                                                $days = $current_date->diffInDays($expired_date);
                                                $today = date("Y-m-d");
                                            @endphp

                                            
                                            @if(strtotime($today) > strtotime($item->expired_date))
                                                <span style="color: red;">{{date('d M Y', strtotime($item->expired_date))}}</span>
                                            @elseif($diff < 3)
                                                <span style="color: orange">{{date('d M Y', strtotime($item->expired_date))}}</span>
                                                <br>
                                                {{$days}} {{$days > 1 ? 'Days' : 'Day'}}
                                            @elseif($diff > 2 && $diff < 7)
                                                <span style="color: #e6c892">{{date('d M Y', strtotime($item->expired_date))}}</span>
                                                <br>
                                                {{$days}} {{$days > 1 ? 'Days' : 'Day'}}
                                            @else
                                                {{date('d M Y', strtotime($item->expired_date))}}
                                                <br>
                                                {{$days}} {{$days > 1 ? 'Days' : 'Day'}}
                                            @endif

                                        </td>
                                        <td class="divTableCell text-center">
                                            <div>
                                                <select name="client_status" data-id="{{$item->id}}" class="form-control" @if($item->client_status == 1) style="color:#f4c37d !important;" @elseif($item->client_status == 2) style="color:#22bb33 !important;" @elseif($item->client_status == 3) style="color: #fff !important;background: #f9502b !important;font-weight: 700;" @elseif($item->client_status == 4) style="color:#FF0000 !important;" @endif>
                                                    <option value="" selected disabled hidden>Select</option>
                                                    <option value="1" style="color:#000 !important;" @if($item->client_status == "1") selected @endif>Negotiating</option>
                                                    <option value="2" style="color:#000 !important;" @if($item->client_status == "2") selected @endif>Payment Received</option>
                                                    <option value="3" style="color:#000 !important;" @if($item->client_status == "3") selected @endif>Not Renewing</option>
                                                    <option value="4" style="color:#000 !important;" @if($item->client_status == "4") selected @endif>Cannot Contact</option>
                                                </select>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @elseif(count($row['list']) == 0 && empty($row['list']))
                                <tr>
                                    <td class="text-center" colspan="9">
                                        <span class="text-danger">No Subscriber available.</span>
                                    </td>
                                </tr>
                            @endif

                        </tbody>

                    </table>
                    {{-- {{ $members->appends(request()->all())->links() }} --}}

                </div>
                @endforeach
            </div>

        </div><!--.container-fluid-->
    </div><!--.container-fluid-->
</div><!--.page-content-->

@endsection

@push('scripts')

<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>

<script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
<script src="{{ asset('/assets/custom/datepicker/jquery-ui.js') }}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $("input[type='checkbox']").prop('checked', 'true').change();

        $('.sidebar_nav_part').css('display', 'none');
        $(document.body).addClass('sidebar-hidden');

        $('[data-toggle="tooltip"]').tooltip();
        // $("input[type='checkbox']").rcSwitcher();
        //$('.table').DataTable();
        // data tables
        /*var table = $('.table').DataTable( {
            pageLength : 50,
            lengthMenu: [[50, 150, 200, -1], [50, 150, 200, 'All']]
          } );*/
        // data table
        $("body").removeClass("control-panel control-panel-compact");
    });
    $('.modal_view').on('click', function() {
        var link = $(this).data('link');
        modal_call('Level Details', link); //modal_call(title,route);
    });

    $("input[type='radio']").on('change', function(e) {
        // console.log($(this).data('id'));

        let id = $(this).data('id');

        if ($(this).data('val') == 1) {
            $('#create_invoice_btn' + id).removeClass('d-none');
            $('#create_invoice_btn' + id).addClass('d-block');
        } else {
            $('#create_invoice_btn' + id).removeClass('d-block');
            $('#create_invoice_btn' + id).addClass('d-none');
        }

    })

    $("input[type='checkbox']").rcSwitcher().on({
        'toggle.rcSwitcher': function(e, dataObj, changeType) {
            // console.log(e);
            var id = $(this).data('id');
            var amount = $(this).data('amount');
            var key = $(this).data('key') > 0 ? $(this).data('key') - 1 : $(this).data('key');
            var total_amount = $('#total_amount' + key).text();
            // console.log(key);
            if (changeType == 'turnon' && amount != null && amount != 0) {
                $('#total_amount' + key).text('');
                var new_amount = parseFloat(total_amount) + parseFloat(amount);

                $('#total_amount' + key).text(new_amount);
            } else if (changeType == 'turnoff' && amount != null && amount != 0) {
                $('#total_amount' + key).text('');
                var new_amount = parseFloat(total_amount) - parseFloat(amount);

                $('#total_amount' + key).text(new_amount);
            }
        },
    });

    $("select.form-control").on('change', function() {

        var status = $(this).find("option:selected").val();

        var form_data = {
            status: status,
            id: $(this).data('id'),
            _token: "{{ csrf_token() }}"
        };

        $.post("{{ route('admin.ajax-post', ['name'=>'update_company_client_status']) }}", form_data, function(res) {

            pop_up_msg(res.msg);
            window.location.reload();

        }).fail(function(err) {

            pop_up_msg(err_msg(err), 'error');

        });

    });
</script>

<script type="text/javascript">
    $('.form-delete').click(function(e) {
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
        $('button.confirm').on('click', function() {
            $form.submit();
        });
    });
</script>

<script>
    $(function() {

        $(".datepicker").flatpickr({
            maxDate: "today",
            dateFormat: "d M Y",
        });

        var expired_date_to = $("#expired_date_to").flatpickr({
            maxDate: "today",
            dateFormat: "d M Y"
        });

        $("#expire_date_from").flatpickr({
            dateFormat: "d M Y",
            maxDate: "today",
            onChange: function(selectedDates, dateStr, instance) {
                expired_date_to.config.minDate = dateStr;
                // $(".expired_date_to").flatpickr({
                //     dateFormat: "d M Y",
                //     minDate: dateStr
                // });
            }
        });

        $('.check-all-row').on('change', function() {

            var checked = $(this).prop('checked');

            if (checked) {
                $('.check-row').prop('checked', true);
            } else {
                $('.check-row').prop('checked', false);
            }

            var form_data = {
                check_all_member: checked,
                _token: "{{ csrf_token() }}"
            };

            //to save all member id in session
            $.post("{{ route('admin.ajax-post', ['name'=>'check_all_member_for_batch_email']) }}", form_data, function(res) {

                pop_up_msg(res.msg);

            }).fail(function(err) {

                pop_up_msg(err_msg(err), 'error');

            });

        });

        $('.check-row').on('change', function() {

            var checked = $(this).prop('checked');

            if (checked) {
                //$('.check-all-row').prop('checked', true);
            } else {
                $('.check-all-row').prop('checked', false);
            }

        });

    });
</script>

@if ($message = Session::get('success'))
<script type="text/javascript">
    $(document).ready(function() {
        var msg = "{{ $message }}";
        notify('success', msg);
    });
</script>
@endif
@include('admin.elements.info_modal')

@endpush