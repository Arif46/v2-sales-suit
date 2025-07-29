@extends('admin.layouts.admin')

@push('css-head')

{{-- <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}"> --}}

<link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">

<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">

<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">

{{-- <link rel="stylesheet" href="{{ asset('assets/css/lib/datatables-net/datatables.min.css') }}"> --}}
{{-- <link rel="stylesheet" href="{{ asset('assets/css/separate/vendor/datatables-net.min.css') }}"> --}}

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
                                    Email
                                </label>
                                <input type="text" class="form-control form-control-sm" name="email" placeholder="Email" value="{{ old('email') }}" />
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
            <div class="col-md-8">
                @if(Request::url() === url('admin/crm_incomplete'))
                    <span class="text-white mb-2 mt-2 bg-danger p-1" style="border-radius: 5px;position: absolute;">Company information setup not completed</span>
                @endif
            </div>
            <div class="col-md-4 text-right my-1">

                @php
                $currentURL = \Request::fullUrl();
                $parameters = [];
                $parameters = (explode("?",$currentURL));
                
                if(parse_url($currentURL)['path'] == '/admin/crm_paid'){
                    $param = 'paid';
                }elseif(parse_url($currentURL)['path'] == '/admin/crm_trial'){
                    $param = 'trial';
                }elseif(parse_url($currentURL)['path'] == '/admin/crm_incomplete'){
                    $param = 'incomplete';
                }elseif(parse_url($currentURL)['path'] == '/admin/crm_expired'){
                    $param = 'expired';
                }elseif(parse_url($currentURL)['path'] == '/admin/crm_all'){
                    $param = 'all';
                }else{
                    $param = '';
                }
                @endphp
                
                <a class="p-2 badge badge-primary font-weight-bold text-uppercase" href="{{ route('admin.members.excel-download', [
                    'qstr'=>$param,
                    'expired_date'=>request()->expired_date,
                    'expired_date_to'=>request()->expired_date_to,
                    'preference'=>request()->preference,
                    'package'=>request()->package,
                    'email_verified'=>request()->email_verified,
                    'franchise'=>request()->franchise,
                    'country'=>request()->country,
                    'invoice'=>request()->invoice,
                    'client_name'=>request()->client_name,
                    'email'=>request()->email,
                    'expired_date_status'=>request()->expired_date_status
                ]) }}" style="background: none;"> <span class="btn btn-sm btn_excel"><i class="fa fa-cloud-download excel_icon" aria-hidden="true"></i><span style="text-transform: capitalize !important;"> Export</span></span></a>
                
            </div>
            
            <div class="col-md-12">
                <div class="list_tbl_back">
                    <table class="table table-bordered list_table">
                        <thead>
                            <tr style="width: 100%;">
                                <th class="text-center" style="width: 3%;">SN</th>
                                <th class="text-center" style="width: 5%;">Status</th>
                                <th style="width: 20%;">Client Information</th>
                                <th class="text-center" style="width: 12%;">Office Information</th>

                                {{-- @if(active(url('admin/crm_paid')) || active(url('admin/crm_trial')) || active(url('admin/crm_all'))) --}}
                                {{-- <th class="text-center" style="width: 38%;">Activity <i class="fa fa-info-circle tooltips" title="First row represents - Lead Number , 2nd row represents - Daily Login" aria-hidden="true" style="font-size: 12px; cursor: pointer;"></i></th> --}}
                                {{-- @endif --}}

                                <!-- design start -->
                                <th class="text-center" style="width: 26%;">Activity <i class="fa fa-info-circle tooltips" title="1st row - Lead Number , 2nd row - Daily Login" aria-hidden="true" style="font-size: 12px; cursor: pointer;"></i></th>
                                
                                <!-- design end -->

                                <th class="text-center" style="width: 6%;">Package</th>
                                {{-- <th class="text-center" style="width: 8%;">Apply Service</th> --}}
                                <th class="text-center" style="width: 9%;">Expire Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @if($members->isNotEmpty())
                            @foreach($members as $key => $row)
                            <tr>
                                <td class="text-center">
                                    {{ $page_sl->sl($key) }}
                                </td>
                                <td class="text-center priority_box">
                                    @if($row->priority == "Fast Track")
                                    <div class="potential_status fast_track tooltips" title="Fast Track">F</div>
                                    @elseif($row->priority == "Regular")
                                    <div class="potential_status regular tooltips" title="Regular">R</div>
                                    @elseif($row->priority == "Potential")
                                    <div class="potential_status potential tooltips" title="Potential">P</div>
                                    @elseif($row->priority == "Not Perspective")
                                    <div class="potential_status not_prospective tooltips" title="Not Perspective">N</div>
                                    @elseif($row->priority == "Future Lead")
                                    <div class="potential_status futute_lead tooltips" title="Future Lead">F</div>
                                    @endif

                                    @if($row->company_paid_invoice_last->payment_status)
                                    <span class="label_badge_radius" style="@if($row->company_paid_invoice_last->payment_status == " Paid") background: #e7f3ea !important; color: #0ba52e; @elseif($row->company_paid_invoice_last->payment_status == "Due") background: #f3dadc !important; color: #de1528; @endif margin-top: 4px;">{{ cn($row,'company_paid_invoice_last.payment_status', '')}}</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $id = hash_ids($row->id);
                                    @endphp
                                    <a href="{{url('admin/member/profile/')}}/{{$id}}" target="_blank" style="border-bottom: none; font-size: large;">

                                        <span style="font-weight: 700;" class="text_bold title-hover"> {{ $row->name }} </span>
                                    </a>
                                    &bull;
                                    <span class="tooltips" title="" style="color: #868e96; margin-top: 1px; display: inline-block;" data-original-title="Registration Date">
                                        <i class="fa fa-calendar-plus-o" style="color: #908f8f;"></i>
                                        {{$row->created_at->format('d M Y')}}
                                    </span>
                                    &bull;
                                    @php

                                        $date1 = date_create(date('Y-m-d'));
                                        $date2 = date_create($row->created_at);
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

                                    @if(cn($row, 'setup_status.overall_setup_status', NULL)==NULL)
                                    <span>•</span>
                                    <i class="fa fa-warning text-danger tooltips" title="Setup not Finished" style="margin-left: 3px;"></i>
                                    @endif

                                    @if($row->primary_user)
                                        @if($row->primary_user->verified==0)
                                            <span>•</span>
                                            <i class="fa fa-envelope text-danger tooltips" title="Not Verified" style="color: #2e1153; margin-left: 3px;"></i>
                                        @endif
                                    @endif

                                    @if($row->has_training)
                                    <span>•</span>
                                    <i class="fa fa-check-circle tooltips" title="Training Conducted" style="color: #2e1153; margin-left: 3px;"></i>
                                    @endif

                                    @if($row->has_white_labelling == 1)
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
                                    'company_id'=>$row->id,
                                    ['long_lived_user_token','!=',NULL]
                                    ])->exists();
                                    @endphp

                                    @if($exist == true)
                                        <span>•</span>
                                        <span title="Facebook Integrated" class="tooltips">
                                            <i class="fa fa-facebook-official"  aria-hidden="true"></i>
                                        </span>
                                    @endif

                                    <span>

                                        @php
                                        $apply_pref_status=cn($row, 'setup_status.apply_preference_setup_status', NULL);
                                        @endphp

                                        @if($apply_pref_status==3)

                                        @if($row->apply_agreement)
                                        @php
                                            $toDate = \Carbon\Carbon::parse($row->apply_agreement->end_date);
                                            $fromDate = \Carbon\Carbon::today();
                                
                                            $days = $toDate->diffInDays($fromDate);
                                            $string = $days > 1 ? $days." Days" : $days." Day";
                                            $end_date = now()->parse($row->apply_agreement->end_date);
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
                                    <br>
                                    @if(@$row->city)
                                    <span style="font-size: 12px; color: #868e96;">{{$row->city}}</span>
                                    @endif
                                    @if(@$row->city && @$row->company_country->name),
                                    
                                    <span style="font-size: 12px; color: #868e96;">{{@$row->company_country->name}}</span>
                                    @endif
                                    
                                    {{-- @if($row->company_paid_invoice_last->payment_status)
                                    &bull;
                                    <span class="label_badge_radius" style="@if($row->company_paid_invoice_last->payment_status == "Paid") background: #e7f3ea !important; color: #0ba52e; @elseif($row->company_paid_invoice_last->payment_status == "Due") background: #f3dadc !important; color: #de1528; @endif">{{ cn($row,'company_paid_invoice_last.payment_status', '')}}</span>
                                        @endif --}}
                                    </td>
                                <td class="text-center">
                                    <span class="office_info_counter_badge tooltips" title="Office" style="@if(count($row->offices) > 0) background: #c8e6f3; @else background: #fdd8d8; @endif">
                                        <i class="fa fa-building-o" style="padding: 4px 5px;"></i>
                                        <span style="color: black;">{{ count($row->offices) }}</span>
                                    </span>

                                    <span class="office_info_counter_badge tooltips" title="Total User" style="@if(count($row->main_agents) > 0) background: #cbd5cb; @else background: #fdd8d8; @endif">
                                        <i class="fa fa-user" style="padding: 4px 5px;"></i>
                                        <span style="color: black;">
                                            {{-- {{ cn($row,'company_package_current.num_of_user',0) }} --}}
                                            @if(sizeof($row->main_agents) > 0) {{ sizeof($row->main_agents) }}
                                            @else 0
                                            @endif
                                        </span>
                                    </span>
                                    
                                    <span class="office_info_counter_badge tooltips" title="Active User" style="@if(count($row->main_agents) > 0) background: #cbd5cb; @else background: #fdd8d8; @endif">
                                        <i class="fa fa-user" style="padding: 4px 5px;"></i>
                                        <span style="color: black;">
                                            @if(sizeof($row->active_user) > 0) {{ sizeof($row->active_user) }}
                                            @else 0
                                            @endif
                                        </span>
                                    </span>

                                    <span class="office_info_counter_badge tooltips" title="Destination" style="@if(count($row->market_countries) > 0) background: #ccdbaf; @else background: #fdd8d8; @endif">
                                        <i class="fa fa-flag" style="padding: 4px 5px;"></i>
                                        <span style="color: black;">{{ count($row->market_countries) }}</span>
                                    </span>
                                    @if($row->apply_preference_status != 2)
                                    <span class="office_info_counter_badge tooltips" title="University" style="@if(count($row->agent_universities) > 0) background: #d9d3d0; @else background: #fdd8d8; @endif">
                                        <i class="fa fa-university" style="padding: 4px;"></i>
                                        <span style="color: black;">{{ count($row->agent_universities) }}</span>
                                    </span>
                                    @endif
                                </td>

                                {{--@if(active(url('admin/crm_paid')))--}}
                                <td class="text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">
                                    @foreach($lead_counter as $k => $item)
                                    @if($item['company_id'] == $row->id)
                                    <span class="activity_counter_badge tooltips hover-circle" title="Day-1">
                                        <span>
                                            {{$item['day_1'] == 0 ? '.' : $item['day_1']}}
                                        </span>
                                    </span>
                                    <span class="activity_counter_badge tooltips hover-circle" title="Day-2">
                                        <span>
                                            {{$item['day_2'] == 0 ? '.' : $item['day_2']}}
                                        </span>
                                    </span>
                                    <span class="activity_counter_badge tooltips hover-circle" title="Day-3">
                                        <span>
                                            {{$item['day_3'] == 0 ? '.' : $item['day_3']}}
                                        </span>
                                    </span>
                                    <span class="activity_counter_badge tooltips hover-circle" title="Day-4">
                                        <span>
                                            {{$item['day_4'] == 0 ? '.' : $item['day_4']}}
                                        </span>
                                    </span>
                                    <span class="activity_counter_badge tooltips hover-circle" title="Day-5">
                                        <span>
                                            {{$item['day_5'] == 0 ? '.' : $item['day_5']}}
                                        </span>
                                    </span>
                                    <span class="activity_counter_badge tooltips hover-circle" title="Day-6">
                                        <span>
                                            {{$item['day_6'] == 0 ? '.' : $item['day_6']}}
                                        </span>
                                    </span>
                                    <span class="activity_counter_badge tooltips hover-circle" title="Day-7">
                                        <span>
                                            {{$item['day_7'] == 0 ? '.' : $item['day_7']}}
                                        </span>
                                    </span>
                                    <span style="border-left: 1px solid #9E9E9E; border-radius: 0px; padding: 3px;margin-left: 15px;margin-right: 0px;"> </span>
                                    <span class="activity_counter_badge tooltips hover-circle" title="Day-7-14">
                                        <span>
                                            {{$item['day_7_14'] == 0 ? '.' : $item['day_7_14']}}
                                        </span>
                                    </span>
                                    <span class="activity_counter_badge tooltips hover-circle" title="Day-14-30">
                                        <span>
                                            {{$item['day_14_30'] == 0 ? '.' : $item['day_14_30']}}
                                        </span>
                                    </span>
                                    <span class="activity_counter_badge tooltips hover-circle" title="Month-2-4">
                                        <span>
                                            {{$item['month_2_4'] == 0 ? '.' : $item['month_2_4']}}
                                        </span>
                                    </span>
                                    <span class="activity_counter_badge tooltips hover-circle" title="Month-4-6">
                                        <span>
                                            {{$item['month_4_6'] == 0 ? '.' : $item['month_4_6']}}
                                        </span>
                                    </span>
                                    @endif
                                    @endforeach
                                    <br>
                                    @foreach($login_data as $i => $log)
                                    @if($log['company_id'] == $row->id)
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
                                {{--@endif--}}


                                {{-- <td class="divTableCell text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">{{ count($row->agents) }}</td>
                                <td class="divTableCell text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;"> {{ count($row->market_countries) }} </td> --}}
                                <td class="divTableCell text-center">
                                    {{--<label class="label custom-label" style="font-size: 12px;color: rgb(61, 84, 71);background: rgb(219, 228, 234); font-weight: bold;">
                                   
                                        @if($row->apply_preference_status==2)
                                            Apply
                                        @elseif($row->apply_preference_status==1 || $row->apply_preference_status==3)
                                            CRM
                                        @else
                                            N/A
                                        @endif
                                    </label>--}}

                                    @php
                                        $company_current_pkg = '';
                                        if(now()->lt(now()->parse($row->expired_date))) {
                                            if($row->membership > 1) {
                                                $company_current_pkg = cn($company_details, 'package.name');
                                            } elseif($row->is_trial == 1) {
                                                $company_current_pkg = 'Trial';
                                            }
                                        } else {
                                            $company_current_pkg = 'Expired';
                                        }
                                    @endphp
                                

                                    {{-- @if($row->company_package->name != NULL)
                                        <label class="label custom-label mb-1 d-block" style="font-size: 12px;color: rgb(61, 84, 71);background: rgb(219, 228, 234); font-weight: bold;">
                                            <span style="font-size: 12px; color: #868e96;">{{$row->company_package->name}}</span>
                                        </label>
                                        @if(count($row->company_paid_invoices) > 0)
                                        <hr style="margin: .1em 0 !important;">
                                        <span class="badge badge-secondary badge-sm tooltips" title="Total Invoice" style="font-size: 12px;background: #dedbf1 !important;color: #535353;display: block;width: 19%;margin-left: 39.5%;margin-bottom: 5px;">
                                            {{count($row->company_paid_invoices) ?? 0}}
                                        </span>
                                        @endif

                                    @else
                                        <span class="badge badge-secondary badge-sm" style="font-size: 12px;background: #dedbf1 !important;color: #535353;display: block;width: 19%;margin-left: 39.5%;margin-bottom: 5px;">-</span>
                                    @endif --}}

                                    @if($company_current_pkg != '')
                                        <label class="label custom-label mb-1 d-block" style="font-size: 12px;color: rgb(61, 84, 71);background: rgb(219, 228, 234); font-weight: bold;">
                                            <span style="font-size: 12px; color: #868e96;">{{ $company_current_pkg }}</span>
                                        </label>
                                        @if(count($row->company_paid_invoices) > 0)
                                            <hr style="margin: .1em 0 !important;">
                                            <span class="badge badge-secondary badge-sm tooltips" title="Total Invoice" style="font-size: 12px;background: #dedbf1 !important;color: #535353;display: block;width: 19%;margin-left: 39.5%;margin-bottom: 5px;">
                                                {{ count($row->company_paid_invoices) ?? 0 }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="badge badge-secondary badge-sm" style="font-size: 12px;background: #dedbf1 !important;color: #535353;display: block;width: 19%;margin-left: 39.5%;margin-bottom: 5px;">-</span>
                                    @endif
                                    
                                    <br>

                                    @if(!active(url('admin/crm_trial')))

                                        @if(count($row->company_paid_invoices))
                                            <div>
                                                @foreach($row->company_paid_invoices as $k => $invoice)
                                                
                                                <div class="d-block mb-1">
                                                    <span class="badge badge-secondary" style="font-size: 12px;background: #dedbf1 !important;color: #535353;">
                                                        {{$invoice->pricing_period}}M
                                                        @if($invoice && $invoice->invoice_details_user)
                                                            @php
                                                                $total_user = 0;
                                                                foreach($invoice->invoice_details_user as $key => $inv){
                                                                    $total_user += $inv->num_of_user;
                                                                }
                                                            @endphp
                                                            <span style="font-size: 10px;font-family: cursive;">({{$total_user}})</span>
                                                        @endif
                                                    </span>
                                                </div>
                                                
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="badge badge-secondary badge-sm" style="font-size: 12px;background: #dedbf1 !important;color: #535353;">-</span>
                                        @endif
                                    @endif

                                </td>

                                <td class="divTableCell text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 700;">

                                    {{-- @if($row->source=='apply') 
                                            --
                                        @else
                                        {{date('d M Y', strtotime($row->expired_date))}}
                                    @endif --}}

                                    @php
                                        $current_date = \Carbon\Carbon::today();
                                        $expired_date = \Carbon\Carbon::parse($row->expired_date);
                                        $diff = $current_date->diffInWeeks($expired_date);
                                        $days = $current_date->diffInDays($expired_date);
                                        $today = date("Y-m-d");
                                    @endphp

                                    @if($row->source=='apply')
                                        --
                                    @else
                                        @if(strtotime($today) > strtotime($row->expired_date))
                                            <span style="color: red;">{{date('d M Y', strtotime($row->expired_date))}}</span>
                                        @elseif($diff > 0 && $diff < 3)
                                            <span style="color: orange">{{date('d M Y', strtotime($row->expired_date))}}</span>
                                            <br>
                                            {{$days}} {{$days > 1 ? 'Days' : 'Day'}}
                                        @elseif($diff > 2 && $diff < 7)
                                            <span style="color: #e6c892">{{date('d M Y', strtotime($row->expired_date))}}</span>
                                            <br>
                                            {{$days}} {{$days > 1 ? 'Days' : 'Day'}}
                                        @else
                                            {{date('d M Y', strtotime($row->expired_date))}}
                                            <br>
                                            {{$days}} {{$days > 1 ? 'Days' : 'Day'}}
                                        @endif

                                        
                                    @endif
                                    @if(Request::url() === url('admin/billing_overdue'))
                                    <span class="d-block">
                                        <input type="checkbox" name="is_expired{{ $row->id }}" @if($row->is_expired == 1) {{ 'checked' }} @endif data-id="{{ $row->id }}" data-expired="{{$row->is_expired}}">
                                    </span>
                                    @endif
                                </td>
                                {{-- <td class="text-center">
                                    @php
                                    $id = hash_ids($row->id);
                                    @endphp

                                    <a href="@if($row->id==1) {{url('admin/member/profile/')}}/{{$id}} @else {{url('admin/members-show')}}/{{$row->id}} @endif" target="_blank" class="tooltips" title="View" style="border-bottom: none; font-size: large;">
                                    <div class="dropdown action_dropdown">
                                        <i type="button" class="fa fa-search dropdown-toggle" style="font-size: 0.71rem; padding: 4px 5px;"></i>
                                    </div>
                                    </a> 

                                    <a href="{{url('admin/member/profile/')}}/{{$id}}" target="_blank" class="tooltips" title="View" style="border-bottom: none; font-size: large;">
                                        <div class="dropdown action_dropdown">
                                            <i type="button" class="fa fa-search dropdown-toggle" style="font-size: 0.71rem; padding: 4px 5px;"></i>
                                        </div>
                                    </a>

                                </td>--}}
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td class="text-center" colspan="9">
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

<script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
{{-- <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}
{{-- date picker --}}
<script src="{{ asset('/assets/custom/datepicker/jquery-ui.js') }}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

<script type="text/javascript">
    $("input[type='checkbox']").rcSwitcher({
	width: 80,
	onText: 'Active',
	offText: 'Deactive',
}).on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
            
            var self =$(this); 
            var id =$(this).data('id');
            var is_expired =$(this).data('expired');
            
            var form_data={
                _token:"{{ csrf_token() }}",
                'id':id,
                'is_expired':is_expired
            }  
            var msg_success = 'Status Updated Successfully.';
            var msg_error = 'Something went wrong!';

             swal({
                  title: "Are you sure?", 
                  text: "Do you want to change method of payment ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-md btn-danger",
                  cancelButtonClass: 'btn btn-md btn-light',
                  confirmButtonText: "Yes"
                }, function(isConfirm){

                     if(isConfirm) {
                         $.post("{{ route('admin.ajax-post', ['name'=>'expired_company_status_change'])}}" ,form_data).done(function(res){ 

                              notify('success',msg_success);
                              window.location.reload();

                        }).fail(function(error){
                            notify('error',msg_error); 
                        }); 
                     } 
                });
        },
    });

    $(document).ready(function() {
        $('.sidebar_nav_part').css('display', 'none');
        $(document.body).addClass('sidebar-hidden');

        $('[data-toggle="tooltip"]').tooltip();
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
  
</script>

<script type="text/javascript">
    $(function() {

        $(".datepicker").flatpickr({
            maxDate: "today",
            dateFormat: "d M Y",
        });

        var expired_date_to = $("#expired_date_to").flatpickr({
            // maxDate : "today",
            dateFormat: "d M Y"
        });

        $("#expire_date_from").flatpickr({
            dateFormat: "d M Y",
            //maxDate: "today",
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