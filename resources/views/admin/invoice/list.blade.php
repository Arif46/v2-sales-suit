@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<style type="text/css">
    /*ul.pagination {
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
    }*/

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
        margin-bottom: 3px;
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
        margin-bottom: 3px;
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
        color: #0e7e77 !important;05a8cc
    }

    .excel_icon{
        color: #fff !important;
    }

    .excel_icon:hover{
        color: #05a8cc !important;
    }*/

 /*'''''''''''''''''''''*/

     .filter_top_part {
        background: #dedbf1;
        border-radius: 0.25rem;
        padding: 10px 10px 15px;
    }

    .filter_top_part .form-label {
        color: #5d5d5d !important;
        font-size: 12px;
        font-weight: 600;
    }

    .filter_top_part .form-group {
        margin-bottom: 0;
    }

    .box-white{
     float: unset;
    }

    .counter_part {
          display: flex;
          width: 100%;
      }
      .counter_part .left {
          width: 80%;
      }

      .counter_part .right {
          width: 20%;
      }

      .counter_part .right .cancel_button .fa-refresh {
          padding: 5px 8px;
      }

      .counter_part .right .cancel_button {
          margin-right: 0 !important;
          padding: 0;
          margin-left: 5px;
      }

      .cancel_button {
          background-color: #ffc107;
          border-width: 1px;
          border-color: #ffc107;
          color: #fff;
          border-radius: 30px;
          padding: 0 15px;
          height: 28px;
          font-size: .9rem;
          margin-right: 8px !important;
      }


      .top_btn_part{
        display: flex;
        margin-left: auto;
        width: fit-content;
        top: -12px;
        position: relative;
      }
      .dateNicon input{
        background: #fff !important;
        border-right: none;
    }
    .dateNicon .input-group-addon{
        padding: 0 3px;
        border-left: none;
        background: #fff;
    }
    .list_table .round_btn_groups {
        display: flex;
        justify-content: center;
    }
    .list_table .round_btn_groups .action_dropdown {
        margin: 0 4px;
    }
    .top_part_status_name {
        border-radius: 20px;
        /*padding: 4px 22px 4px 12px;*/
        padding: 1px 22px 1px 10px;
        font-size: 11px;
        font-weight: 400;
        line-height: 1.3;
        letter-spacing: .2px;
        top: 0;
        position: relative;
        width: max-content;
        display: flex;
        margin: 0 auto;
    }
    .top_part_status .dropdown .dropdown-toggle{
      margin-left: 5px;
      cursor: pointer;

      top: 0px !important;
      position: relative;
    }
    .top_part_status .dropdown .dropdown-menu.show{
      margin-left: -55px;
      min-width: auto;
      padding: 0;
      margin-top: 3px;
      text-align-last: left;
    }
    .top_part_status .dropdown .dropdown-menu.show .dropdown-item{
      background: #dedbf1;
      color: #2e1153;
      font-size: 12px;
      border: none;
    }
    .top_part_status .dropdown .dropdown-menu.show .dropdown-item:hover{
      background: #2e1153;
      color: #fff !important;
    }
    .top_part_status .dropdown .dropdown-menu.show .activate{
      background: #2e1153;
      color: #fff;
    }
    .top_part_status .dropdown .dropdown-menu.show .dropdown-item:first-child{
      border-top-left-radius: .25rem;
      border-top-right-radius: .25rem;
    }
    .top_part_status .dropdown .dropdown-menu.show .dropdown-item:last-child{
      border-bottom-left-radius: .25rem;
      border-bottom-right-radius: .25rem;
    }
    .top_part_status .dropdown .dropdown-toggle::after{
      display: none;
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
        display: flex;
        margin: 20px 0 10px !important;
    }
</style>

<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css') }}">

@endpush
<div class="page-content pr-3" style="padding-top: 90px;">

      @include('admin.invoice.sub_menu_nav')

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 text-right">
                @php
                  $currentURL = \Request::fullUrl();
                  $parameters = [];
                  $parameters = (explode("?",$currentURL));

                    if(isset($parameters[1]) != null){
                        $param = $parameters[1];
                    }else{
                        $param ='';
                    } 
                @endphp
                <div class="top_btn_part">
                    <form action="{{ route('admin.invoice.excel-download', $param) }}" method="POST"> 
                        <a class="badge badge-primary font-weight-bold text-uppercase" href="{{ route('admin.invoice.excel-download', $param) }}" style="background: none;"><span class="btn btn-sm btn_excel"><i class="fa fa-cloud-download excel_icon" aria-hidden="true"></i> <span style="text-transform: capitalize !important;"> Export</span></span></a> 
                    </form>
                    <button class="btn open_modal_page submit_button ml-2" data-title="Create New Invoice" data-url="{{ route('admin.modal-get', ['name'=>'create_billing_invoice']) }}">
                       Create New
                    </button>
                </div>
            </div>

            <div class="col-md-12">
                <form action="{{ url()->current() }}" method="GET" id="filterBtn">
                    <div class="box-white" style="margin-bottom: 25px; border-radius: 4px; padding: 0px;">
                        <div class="filter_top_part" style="border-bottom-left-radius: 0; border-bottom-right-radius: 0;">
                        <input type="hidden" name="search" value="search" class="d-none">
                        <div class="form-row">
                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                    Invoice Date
                                </label> 
                                <div class="input-group dateNicon">
                                    <input type="text" class="form-control invoice_date" name="invoice_date" id="invoice_date" placeholder="Invoice Date" autocomplete="off" value="{{ old('invoice_date')}}" data-validation="required"> 
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                   Expired Date
                                </label>
                                <div class="input-group dateNicon">
                                    <input type="text" class="form-control expired_date" name="expired_date" id="expire_date" placeholder="Expired Date" autocomplete="off" value="{{ old('expired_date')}}" data-validation="required">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                                    </span>
                                </div> 
                            </div>

                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                   Renewal Date
                                </label>
                                <div class="input-group dateNicon">
                                    <input type="text" class="form-control renewal_date" name="renewal_date" id="renewal_date" placeholder="Renewal Date" autocomplete="off" value="{{ old('renewal_date')}}" data-validation="required">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                                    </span>
                                </div> 
                            </div> 
                             
                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                   Payment Date
                                </label>
                                <div class="input-group dateNicon">
                                    <input type="text" class="form-control payment_date" name="payment_date" id="payment_date" placeholder="Payment Date" autocomplete="off" value="{{ old('payment_date')}}" data-validation="required">
                                    <span class="input-group-addon">
                                        <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                                    </span>
                                </div> 
                            </div>
                        </div>
                        <div class="form-row mt-2">
                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                    Country
                                </label> 
                                <select id="franchise" name="franchise" class="form-control">
                                   <option value="" disabled="" selected="">Select Country</option>
                                    @foreach($franchise as $id=>$name)
                                        <option value="{{ $id }}" @if($id==old('franchise')) selected="selected" @endif>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="form-label">
                                   Pay Method
                                </label>
                                <select id="pay_method" name="pay_method" class="form-control">
                                    <option value="" disabled="" selected="">Select Method</option>
                                    <option value="Cash" @if(old('pay_method')=="Cash") selected="" @endif>Cash</option>
                                    <option value="Credit Card" @if(old('pay_method')=="Credit Card") selected="" @endif>Credit Card</option>
                                    <option value="Bank Transfer" @if(old('pay_method')=="Bank Transfer") selected="" @endif>Bank Transfer</option>
                                    <option value="St Com" @if(old('pay_method')=="St Com") selected="" @endif>St Com</option>
                                     
                                </select>
                                
                            </div>
                            <div class="col-md-3 form-group">
                                    <label class="form-label">
                                        Package
                                    </label>
                                    <select id="package" name="package" class="form-control"> 
                                        <option selected="" value="">Select Package</option>
                                        @foreach($package as $id=>$name)
                                        <option @if($id == old('package')) selected="selected" @endif value="{{$id}}">{{$name}}</option>
                                        @endforeach 
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="form-label">
                                        Client Name
                                    </label>
                                    <input type="text" class="form-control form-control-sm" name="client_name" placeholder="Client Name" value="{{ old('client_name') }}" style="height: 33px;"/>
                                </div> 
                          </div>
                          <div class="form-row mt-2"> 
                            <div class="col-md-6 form-group"> 
                                <label class="form-label">  
                                </label>
                                <div> 
                                    <span style="color: #5d5d5d; font-size: 12px; font-weight: 600;">Invoice Status</span>
                                    <input type="checkbox" class="hand" id="" name="invoice_status[]" value='Paid'  @if(is_array(old('invoice_status')) && in_array("Paid", old('invoice_status'))) checked @endif style="top: 2px; position: relative; margin-left: 5px;">
                                    <span style="color: #5d5d5d; font-size: 12px; font-weight: 600;">Paid</span>
                                    <input type="checkbox" class="hand" id="" name="invoice_status[]" value='Due'  @if(is_array(old('invoice_status')) && in_array("Due", old('invoice_status'))) checked @endif style="top: 2px; position: relative; margin-left: 5px;">
                                    <span style="color: #5d5d5d; font-size: 12px; font-weight: 600;">Due</span>
                                    <input type="checkbox" class="hand" id="" name="invoice_status[]" value='Cancelled'  @if(is_array(old('invoice_status')) && in_array("Cancelled", old('invoice_status'))) checked @endif style="top: 2px; position: relative; margin-left: 5px;">
                                    <span style="color: #5d5d5d; font-size: 12px; font-weight: 600;">Cancelled</span>
                                </div>
                            </div> 
                          </div> 
                        </div> 

                        <hr class="m-0 mb-2">   
                        <div class="counter_part my-1 px-2 pb-2">
                          <div class="left">
                             
                          </div>
                          <div class="right text-right">
                              <button type="submit" class="btn submit_button mr-1">Search</button>
                              <a href="{{ url()->current() }}" class="btn cancel_button tooltips" title="" data-original-title="Refresh" aria-describedby="tooltip113250">
                                <i class="fa fa-refresh" aria-hidden="true"></i>
                              </a>
                          </div>
                        </div>
                    </div>
                </form> 
            </div>

            <div class="col-md-12">
                <div class="list_tbl_back">
                    <table class="table table-bordered list_table">
                    <thead>
                        <tr style="width: 100%;">
                            <th class="text-center" style="width: 4%;">SL</th>
                            <th class="text-center" style="width: 8%;">Invoice No.</th>
                            <th style="width: 26%;">Company Name </th>
                            <th style="width: 8%;">Franchise</th>
                            <th class="text-center" style="width: 8%;">Package</th>
                            <th style="width: 20%;">Date Details</th>
                            <th class="text-right" style="width: 6%;">Amount</th>
                            <th class="text-center" style="width: 6%;">Pay Status</th> 
                            <th class="text-center" style="width: 6%;">Pay Method</th> 
                            <th class="text-center" style="width: 8%;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $key => $row)
                        <tr>
                            <td class="text-center">
                                {{ $page_sl->sl($key) }}
                            </td>
                            <td class="text-center">
                                {{$row->invoice_no}}
                            </td>
                            <td>
                                @php
                                    $hash_id = hash_ids($row->company_id);
                                @endphp
                                {{-- <a href="{{url('admin/members-show')}}/{{$row->company_id}}" target="_blank" style="border-bottom: none;">
                                  <strong class="text_bold link_hover">{{ cn($row,'company.name','')}}</strong>
                                </a> --}}

                                <a href="{{url('admin/member/profile/')}}/{{$hash_id}}" target="_blank" style="border-bottom: none;">
                                  <strong class="text_bold link_hover">{{ cn($row,'company.name','')}}</strong>
                                </a>

                                <br>
                                <span class="tooltips" title="Expire Date" style="color: #868e96; margin-top: 1px; display: inline-block;">
                                    <i class="fa fa-calendar-times-o" style="color: #908f8f;"></i>
                                    {{date('d M Y',strtotime(cn($row,'company.expired_date','')))}}
                                </span>
                            </td>
                            <td>
                                {{ cn($row,'company.franchise.name','') }}
                            </td>
                            <td class="text-center">
                                @if($row->invoice_type == 'Package')
                                    @if($row->package_id ==2)
                                    <span class="label_badge_radius" style="background: #d0f1d0;color: #055205; margin-bottom: 1px;">
                                        Pro
                                    </span>
                                    @elseif($row->package_id ==3)
                                    <span class="label_badge_radius" style="background: #d1d1ff;color: #0000b3; margin-bottom: 1px;">
                                        Enterprise
                                    </span>
                                    @elseif($row->package_id ==6)
                                    <span class="label_badge_radius" style="background: #4343ab;color: #f6f8fa; margin-bottom: 1px;">
                                        Micro
                                    </span>
                                    @endif 
                                    <br>
                                    {{ $row->pricing_period}} @if($row->pricing_period == 1) {{'month'}} @else {{'months'}} @endif
                                @else 
                                    {{ $row->pricing_period }} months
                                @endif
                            </td>
                            <td>
                                <span style="color: #868e96;">Invoice Date: </span>
                                @if(!empty($row->invoice_date))
                                {{date('d M Y',strtotime($row->invoice_date))}}
                                @else
                                --
                                @endif
                                <br>
                                <span style="color: #868e96;">Due Date: </span>
                                @if($row->payment_status=='Due') 
                                  {{date('d M Y',strtotime(cn($row,'company.expired_date','')))}}
                                @endif
                                <br>
                                <span style="color: #868e96;">Payment Date: </span>
                                @if(!empty($row->payment_date))
                                {{date('d M Y',strtotime($row->payment_date))}}
                                @else
                                --
                                @endif
                            </td>
                            <td class="text-right">
                                £{{round($row->grand_total)}}
                            </td>
                            <td class="text-center">

                                @if($row->payment_status=='Paid')
                                <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e;">{{$row->payment_status}}</span>
                                @elseif($row->payment_status=='Cancelled')
                                @php
                                $reason_type =model('SamsInvoiceReason')::where('invoice_id',$row->id)->first();
                                @endphp
                                <span class="label_badge_radius tooltips" title="{{ @$reason_type->summary }}" style="background: #fdd8d8; color: maroon;">{{$row->payment_status}}</span>
                                @else

                                <div class="top_part_status" style="position: relative; width: fit-content; margin: 0 auto;">
                                    <span class="top_part_status_name" style="background: #f3dadc; color: #de1528;">
                                      {{$row->payment_status}}
                                    </span>

                                    @if($row->payment_status=='Due')
                                    <div class="dropdown" style="top: 1px; position: absolute; right: 8px;">
                                        <i class="fa fa-caret-down dropdown-toggle add_hover tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" data-original-title="Change Status" aria-describedby="tooltip130259"
                                        style="color: #de1528;" 
                                        ></i>
                                      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); top: 0px; left: 0px; will-change: transform; margin-left: -55px; z-index: 2; margin-top: 6px;">
                                        <a href="javascript:void(0)" name="sublead_status" class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'invoice_payment_status_change','id'=>$row->id])}}" data-title="Invoice Payment Method Change" style="border: 0px">Paid</a>
                                        <a href="javascript:void(0)" name="sublead_status" class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'invoice_payment_status_cancel','id'=>$row->id])}}" data-title="Invoice Reason" style="border: 0px">Cancel</a>
                                      </div>
                                    </div>
                                    @endif
                                </div>
                                @endif
                            </td>

                            <td class="text-center">

                                <div class="top_part_status " style="position: relative; width: fit-content; margin: 0 auto; @if($row->payment_status=='Cancelled' || $row->payment_status=='Paid')  pointer-events: none; @endif" >
                                    <span class="top_part_status_name" style="
                                    @if($row->payment_method == 'Credit Card')
                                    background: #e7d0fd;color: #6019a3;
                                    @elseif($row->payment_method == 'Bank Transfer')
                                    background: #f3efc1; color: #5e5c3e;
                                    @elseif($row->payment_method == 'St Com')
                                    background: #d7ffaf; color: #448702;
                                    @elseif($row->payment_method == 'Cash')
                                    background: #cbf2ff; color: #017299;
                                    @elseif($row->payment_method == NULL)
                                    background: #e4e4eb;color: #2929a9;
                                    @endif
                                    ">
                                        @if($row->payment_method == 'Credit Card')
                                        Credit Card 
                                        @elseif($row->payment_method == 'Bank Transfer')
                                        Bank Transfer
                                        @elseif($row->payment_method == 'St Com')
                                        St Com
                                        @elseif($row->payment_method == 'Cash')
                                        Cash
                                        @elseif($row->payment_method == NULL)
                                        Select
                                        @endif
                                    </span>

                                    <div class="dropdown" style="top: 1px; position: absolute; right: 8px;">
                                        <i class="fa fa-caret-down dropdown-toggle add_hover tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" data-original-title="Change Status" aria-describedby="tooltip130259"
                                        style="
                                        @if($row->payment_method == 'Credit Card')
                                        color: #6019a3;
                                        @elseif($row->payment_method == 'Bank Transfer')
                                        color: #5e5c3e;
                                        @elseif($row->payment_method == 'St Com')
                                        color: #448702;
                                        @elseif($row->payment_method == 'Cash')
                                        color: #017299;
                                        @elseif($row->payment_method == NULL)
                                        color: #2929a9;
                                        @endif
                                        " 
                                        ></i>
                                      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); top: 0px; left: 0px; will-change: transform; margin-left: -75px; z-index: 2; margin-top: 10px;">
                                        <a href="javascript:void(0)" name="sublead_status" class="dropdown-item payment_method @if($row->payment_method == 'Cash') activate @endif" data-id="{{ $row->id }}" data-sval="Cash" style="border: 0px">Cash</a>
                                        <a href="javascript:void(0)" name="sublead_status" class="dropdown-item payment_method @if($row->payment_method == 'Credit Card') activate @endif" data-id="{{ $row->id }}" data-sval="Credit Card" style="border: 0px">Credit Card</a>
                                        <a href="javascript:void(0)" name="sublead_status" class="dropdown-item payment_method @if($row->payment_method == 'Bank Transfer') activate @endif" data-id="{{ $row->id }}" data-sval="Bank Transfer" style="border: 0px">Bank Transfer</a>
                                        <a href="javascript:void(0)" name="sublead_status" class="dropdown-item payment_method @if($row->payment_method == 'St Com') activate @endif" data-id="{{ $row->id }}" data-sval="St Com" style="border: 0px">St Com</a>
                                      </div>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="text-center">

                                <div class="round_btn_groups">
                                    @if($row->payment_status=='Due')
                                    <div class="dropdown action_dropdown tooltips open_modal_page @if(@$reason_type->reason_type == 'cancel' && $row->payment_status =='Due') d-none @endif" title="Send Email" data-url="{{ route('admin.modal-get', ['name'=>'invoice_send_email', 'invoice_id'=>$row->id]) }}" data-title="Invoice Send Email">
                                        <i class="fa fa-envelope dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 6px;"></i>
                                    </div>
                                    @endif
                                    {{--<div class="dropdown action_dropdown tooltips open_modal_page" title="View" data-url="{{ route('admin.modal-get', ['name'=>'sams_invoice_details', 'invoice_id'=>$row->id]) }}" data-title="Invoice Details">
                                        <i class="fa fa-file-text dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 7px;"></i>
                                    </div>--}}
                                    <div class="dropdown action_dropdown tooltips open_modal_page" title="View" data-url="{{ route('admin.modal-get', ['name'=>'sams_invoice_details_n', 'invoice_id'=>$row->id]) }}" data-title="Invoice Details">
                                        <i class="fa fa-file-text dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 7px;"></i>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                {{$invoices->appends(request()->all())->links('pagination::default')}}

                </div>
            </div>
        </div>

    </div><!--.container-fluid-->
</div><!--.page-content-->



@push('scripts')
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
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

    $('.payment_method').on('click', function(e){ 

              var self =$(this); 
              var id =$(this).data('id'); 
              var change_method =$(this).data('sval');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id, 
                'payment_method':change_method, 
             }  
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
                         $.post("{{ route('admin.ajax-post', ['name'=>'payment_method'])}}" ,form_data).done(function(res){ 

                              pop_up_msg(res.msg);
                              window.location.reload();

                        }).fail(function(error){

                              let msg='Sorry!, form submission failed try again later.';

                              if(error.responseJSON.msg){
                                  msg=error.responseJSON.msg;
                              }

                              pop_up_msg(msg, 'error');  
                        }); 
                     } 
                }); 
        });

    $(".date").flatpickr({
        maxDate : "today",
        dateFormat:"d M Y",
    });

    $("#invoice_date,#expire_date,#payment_date,#renewal_date").flatpickr({
        // maxDate : "today",
        dateFormat:"d M Y",
        mode: "range"
    });

    

    // var expired_date_to=$("#date_to").flatpickr({
    //     maxDate : "today",
    //     dateFormat:"d M Y"
    // });

    // $("#date_from").flatpickr({
    //   dateFormat: "d M Y",
    //   maxDate: "today",
    //   onChange:function(selectedDates, dateStr, instance){
    //     expired_date_to.config.minDate=dateStr;
    //     // $(".expired_date_to").flatpickr({
    //     //     dateFormat: "d M Y",
    //     //     minDate: dateStr
    //     // });
    //   }
    // });

});
</script>
@endpush
@endsection