@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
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
</style>

<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css') }}">

@endpush
<div class="page-content pr-3" style="padding-top: 90px;">

      @include('admin.invoice.sub_menu_nav')

    <div class="container-fluid">
        <header class="section-header">  

            <div class="col-md-12">
                <div class="row d-flex">
                    <div class="col-md-6">
                        <h2 style="font-size: 1rem;color: rgb(98, 95, 139);"><strong>Invoice List</strong></h2>
                    </div>
                    <div class="col-md-4 text-right" style="margin-top: -18px;">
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
                        <form action="{{ route('admin.invoice.excel-download', $param) }}" method="POST"> 
                            <a class="p-2 badge badge-primary font-weight-bold text-uppercase" href="{{ route('admin.invoice.excel-download', $param) }}" style="background: none; margin-top: 14px;"><span class="btn btn-sm btn_excel"><i class="fa fa-cloud-download excel_icon" aria-hidden="true"></i> <span style="text-transform: capitalize !important;"> Export</span></span></a> 
                        </form>
                    </div>
                    <div class="col-md-2 text-right">
                        <button class="btn btn-info btn-sm open_modal_page" data-title="Create New Invoice" data-url="{{ route('admin.modal-get', ['name'=>'create_billing_invoice']) }}">
                               Create New Invoice
                            </button>
                    </div>
                    
                </div>
                
            </div>
          <form action="{{ url()->current() }}" method="GET" id="filterBtn">
            <div class="row">
            <div class="col-md-12">
              <div class="box-white" style="margin-bottom: 25px; border-radius: 4px; padding: 0px;">
                <div class="filter_top_part">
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
                                
                            </label> 
                            <div class="input-group dateNicon mt-4">
                                <input type="text" class="form-control" id="date_from" name="date_from" value="{{ old('date_from') }}" autocomplete="off" placeholder="Date From" data-validation="required"> 
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="form-label">
                               
                            </label>
                            <div class="input-group dateNicon mt-4">
                                <input type="text" class="form-control date_to" name="date_to" id="date_to" placeholder="Date To" autocomplete="off" value="{{ old('date_to')}}" data-validation="required">
                                <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                                </span>
                            </div> 
                        </div>
                    </div>
                    <div class="form-row mt-2">
                        

                        <div class="col-md-3 form-group">
                            <select id="franchise" name="franchise" class="form-control">
                               <option value="" disabled="" selected="">Select Franchise</option>
                                @foreach($franchise as $id=>$name)
                                    <option value="{{ $id }}" @if($id==old('franchise')) selected="selected" @endif>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                            {{-- <label class="form-label">
                                Companies
                            </label> --}}
                            <select id="invoice" name="invoice" class="form-control">
                                <option value="" disabled="" selected="">Invoice Status</option>
                                <option value="Paid" @if(old('invoice')==Paid) selected="" @endif>Paid</option>
                                <option value="Due" @if(old('invoice')==Due) selected="" @endif>Due</option>
                                 
                            </select>
                        </div>
                        <div class="col-md-3 form-group">
                                {{-- <label class="form-label">
                                    Req. Date (From)
                                </label> --}}
                                <select id="package" name="package" class="form-control"> 
                                    <option selected="" value="">Choose Package</option>
                                    @foreach($package as $id=>$name)
                                    <option @if($id == old('package')) @endif value="{{$id}}">{{$name}}</option>
                                    @endforeach 
                                </select>
                            </div>
                            <div class="col-md-3 form-group">
                                {{-- <label class="form-label">
                                    Req. Date (To)
                                </label> --}}
                                <input type="text" class="form-control form-control-sm" name="client_name" placeholder="Client Name" value="{{ old('client_name') }}" style="height: 33px;"/>
                            </div> 
                      </div> 
                    </div> 

                    <hr class="m-0 mb-2">   
                    <div class="counter_part my-1 px-2">
                      <div class="left">
                         
                      </div>
                      <div class="right text-right">
                          <button type="submit" class="btn applyBtn">Search</button>
                                    
                            <span class="btn btn-secondary p-0" id="btn_clear_input" style="margin-left: 5px;cursor: pointer;border: #fbfbfb; background: #fbfbfb;">
                                <div class="clear_btn"><div><a href="{{ url()->current() }}">Clear</a></div></div>
                            </span> 
                      </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </form>
            {{-- <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h2 style="font-size: 1rem;color: rgb(98, 95, 139);"><strong>Invoice List</strong></h2>
                    </div>
                    <div class="tbl-cell text-right">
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
                      <div class="d-flex">
                        <div class="col-md-12"> 
                        <div class="col-md-4">
                            <form action="{{ route('admin.invoice.excel-download', $param) }}" method="POST"> 
                            <a class="p-2 badge badge-primary font-weight-bold text-uppercase" href="{{ route('admin.invoice.excel-download', $param) }}" style="background: none;"> <i class="fa fa-cloud-download fa-4x" style="color: #05a8cc;" aria-hidden="true"></i></a> 
                            </form>
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-info btn-sm open_modal_page" data-title="Create New Invoice" data-url="{{ route('admin.modal-get', ['name'=>'create_billing_invoice']) }}">
                               Create New Invoice
                            </button>
                        </div> 
                        </div>  
                      </div> 
                        
                    </div>
                </div>
            </div> --}}

            {{-- <div class="col-md-12">
                <div class="row d-flex">
                    <div class="col-md-6">
                        <h2 style="font-size: 1rem;color: rgb(98, 95, 139);"><strong>Invoice List</strong></h2>
                    </div>
                    <div class="col-md-4 text-right" style="margin-top: -18px;">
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
                        <form action="{{ route('admin.invoice.excel-download', $param) }}" method="POST"> 
                            <a class="p-2 badge badge-primary font-weight-bold text-uppercase" href="{{ route('admin.invoice.excel-download', $param) }}" style="background: none; margin-top: 14px;"><span class="btn btn-sm btn_excel"><i class="fa fa-cloud-download excel_icon" aria-hidden="true"></i> <span style="text-transform: capitalize !important;"> Export</span></span></a> 
                        </form>
                    </div>
                    <div class="col-md-2 text-right">
                        <button class="btn btn-info btn-sm open_modal_page" data-title="Create New Invoice" data-url="{{ route('admin.modal-get', ['name'=>'create_billing_invoice']) }}">
                               Create New Invoice
                            </button>
                    </div>
                    
                </div>
                
            </div>
        </header> --}}

        {{-- Filtering --}}
         {{-- <form action="{{ url()->current() }}" method="GET" id="filterBtn">
            <div class="row">
                <div class="col-md-12"> 
                     
                    
                    <div class="search_filter_box d-flex mb-0 pb-0" style="border-bottom-left-radius: 0; border-bottom-right-radius: 0;"> 

                        <fieldset class="form-group" style="width: 30%">
                            <div class="input-group" style="height: 33px;">
                                <input type="text" class="form-control" id="date_from" name="date_from" value="{{ old('date_from') }}" autocomplete="off" placeholder="Date From" data-validation="required"> 
                                <span class="input-group-addon">
                                  <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                                </span>
                            </div>
                        </fieldset>

                        <fieldset class="form-group dateNicon ml-1" style="width: 30%" > 
                        <div class="input-group" style="height: 33px;">
                            <input type="text" class="form-control date_to" name="date_to" id="date_to" placeholder="Date To" autocomplete="off" value="{{ old('date_to')}}" data-validation="required">
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                            </span>
                        </div>
                    </fieldset> 

                    <fieldset class="form-group" style="width: 30%">
                        <select id="franchise" name="franchise" class="form-control">
                           <option value="" disabled="" selected="">Select Franchise</option>
                            @foreach($franchise as $id=>$name)
                                <option value="{{ $id }}" @if($id==old('franchise')) selected="selected" @endif>{{ $name }}</option>
                            @endforeach
                        </select>
                    </fieldset>

                    <fieldset class="form-group" style="width: 30%">
                        <select id="invoice" name="invoice" class="form-control">
                            <option value="" disabled="" selected="">Invoice Status</option>
                            <option value="Paid" @if(old('invoice')==Paid) selected="" @endif>Paid</option>
                            <option value="Due" @if(old('invoice')==Due) selected="" @endif>Due</option>
                            
                        </select>
                    </fieldset> 
                    </div> 
                    
                    <div class="search_filter_box d-flex col-md-12" style="border-top-left-radius: 0; border-top-right-radius: 0;">  

                        <fieldset class="form-group" style="width: 24%">
                        <select id="package" name="package" class="form-control"> 
                            <option selected="" value="">Choose Package</option>
                            @foreach($package as $id=>$name)
                            <option @if($id == old('package')) @endif value="{{$id}}">{{$name}}</option>
                            @endforeach 
                        </select>
                    </fieldset> 
                         <fieldset class="form-group" style="width: 30%">
                            <input type="text" class="form-control form-control-sm" name="client_name" placeholder="Client Name" value="{{ old('client_name') }}" style="height: 33px;"/> 
                        </fieldset> 
                         
                        <fieldset class="form-group" style="width: 30%;">
                            <fieldset class="form-group mt-1">
                                <button type="submit" class="btn applyBtn">Search</button>
                                    
                                <span class="btn btn-secondary p-0" id="btn_clear_input" style="margin-left: 5px;cursor: pointer;border: #fbfbfb; background: #fbfbfb;">
                                    <div class="clear_btn"><div><a href="{{ url()->current() }}">Clear</a></div></div>
                                </span>
                            </fieldset>
                        </fieldset>
                    </div>
                </div>
                 
                <div class="col-md-2 mx-auto"> </div> 
            </div>
        </form> --}}
        {{-- Filtering --}}
        <section class="card">
            <div class="row">
            <div class="col-md-12">
                <table class="table table-striped table-bordered dataTable no-footer table-sm table-hover">
                    <thead>
                        <tr class="divTableRow" id="table_header">
                            <th width="3%">#</th>
                            <th class="divTableCell text-center" width="5%">Invoice No.</th>
                            <th class="divTableCell" width="20%">Company Name </th>
                            <th class="divTableCell" width="10%">Franchise</th>
                            <th class="divTableCell" width="4%">Package Name</th>
                            <th class="divTableCell" width="4%">Pricing Duration</th> 
                            <th class="divTableCell" width="10%">Invoice Date</th>
                            <th class="divTableCell" width="10%">Due Date</th>
                            <th class="divTableCell" width="10%">Date Of Payment</th>
                            <th class="divTableCell" width="10%">Amount</th>
                            <th class="divTableCell" width="5%">Payment Status</th> 
                            <th class="divTableCell" width="5%">Method of Payment</th> 
                            <th class="divTableCell" width="10%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $key => $row)
                        <tr class="divTableRow">
                            <td class="divTableCell text-center" width="3%">
                                {{ $page_sl->sl($key) }}
                            </td>
                            <td class="divTableCell" style="font-weight: bold;" width="5%">
                                {{$row->invoice_no}}
                            </td>
                            <td class="divTableCell" width="20%" style="font-weight: 600;">
                                 <a href="{{url('admin/members-show')}}/{{$row->company_id}}" target="_blank">
                                  {{ cn($row,'company.name','')}}</span>
                            </a>

                                &nbsp;&nbsp;
                                <p style="font-weight: 600; margin-top: 3px;">Exp {{date('d M Y',strtotime(cn($row,'company.expired_date','')))}}</p>
                            </td>
                            <td class="divTableCell" width="10%">
                                {{ cn($row,'company.franchise.name','') }}
                            </td>
                            <td class="divTableCell text-center" width="4%">
                                {{-- {{cn($row,'package.name','')}} --}} 
                                @if($row->package_id ==2)
                                    <div style="font-size: 13px;background: #2E58A7;width: 17px;height: 17px;color: #fff;text-align: center;border-radius: 50%; margin-left: 10px;" >
                                 <span>P</span>
                                </div>
                                @elseif($row->package_id ==3)
                                    <div style="font-size: 13px;background: #ab51d9;width: 17px;height: 17px;color: #fff;text-align: center;border-radius: 50%;margin-left: 10px;">
                                    <span>E</span>
                                    </div>
                                @endif  
                            </td>
                            <td class="divTableCell text-center" width="4%">
                                {{ $row->pricing_period}}{{'m'}} {{-- pricing Duration --}}
                            </td>
                            <td class="divTableCell color-blue-grey-lighter" width="10%" style="font-weight: bold;">
                                @if(!empty($row->invoice_date))
                                {{date('d M Y',strtotime($row->invoice_date))}}
                                @else
                                --
                                @endif
                            </td>
                            <td class="divTableCell color-blue-grey-lighter" width="10%" style="font-weight: bold;">
                                @if($row->payment_status=='Due') 
                                  {{date('d M Y',strtotime(cn($row,'company.expired_date','')))}}
                                @endif
                            </td>
                            <td class="divTableCell color-blue-grey-lighter" width="10%" style="font-weight: bold;">
                                @if(!empty($row->payment_date))
                                {{date('d M Y',strtotime($row->payment_date))}}
                                @else
                                --
                                @endif
                            </td>

                            <td class="divTableCell text-right" width="10%">
                                £{{round($row->grand_total)}}
                            </td>
                            <td class="divTableCell text-center" width="5%">
                                @if($row->payment_status=='Paid')
                                <span class="btn btn-sm btn-success" style="min-width: 85px;border-radius: 20px;padding: 1px 4px; font-size: 11px;">{{$row->payment_status}}</span>
                                {{-- <label class="label label-success" style="padding: 3px 6px;height: 16px;font-size: 12px;font-weight: 500;">{{$row->payment_status}}</label> --}}
                                @else


                                <div class="btn-group text-center">
                                    <span class="btn btn-sm dropdown-toggle btn-danger" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="min-width: 85px;border-radius: 20px;padding: 1px 10px; font-size: 11px; line-height: 15px;" id="status_btn">
                                      {{$row->payment_status}}
                                        @php
                                        $reason_type =model('SamsInvoiceReason')::where('invoice_id',$row->id)->first();
                                        @endphp
                                        @if(!empty($reason_type))
                                        @if($reason_type->reason_type == 'cancel')
                                        <span data-toggle="tooltip" style="background: #fff;color: red;padding: 0 4px;border-radius: 1.25rem;" title="{{ $reason_type->summary }}">Cancel </span>
                                        @endif
                                        @else
                                        @endif
                                    <div class="dropdown-menu">
                                      <button name="sublead_status" class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'invoice_payment_status_change','id'=>$row->id])}}" data-title="Invoice Payment Method Change" style="border: 0px">Paid</button>
                                      <button name="sublead_status" class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'invoice_payment_status_cancel','id'=>$row->id])}}" data-title="Invoice Reason" style="border: 0px">Cancel</button>
                                    </div>
                                </span>
                                  </div>


                                {{-- <label class="label label-info" style="padding: 3px 6px;height: 16px;font-size: 12px;font-weight: 500;">{{$row->payment_status}}</label>


                                <div class="btn-group text-center" style="width: 100px;">
                                <span class="btn btn-sm dropdown-toggle btn-warning" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="min-width: 85px;border-radius: 20px;padding: 1px 4px; font-size: 11px;" id="status_btn">

                                    @php
                                         $reason_type =model('SamsInvoiceReason')::where('invoice_id',$row->id)->first();
                                    @endphp
                                    @if(!empty($reason_type))
                                    @if($reason_type->reason_type == 'cancel')
                                      <span data-toggle="tooltip" title="{{ $reason_type->summary }}">Cancel </span>
                                    @endif
                                    @else 
                                      Select
                                    @endif
                                   
                                <div class="dropdown-menu">
                                  <button name="sublead_status" class="dropdown-item open_modal_page"  data-url="{{ route('admin.modal-get',['name'=>'invoice_payment_status_change','id'=>$row->id])}}" data-toggle="tooltip" data-title="Invoice Payment Method Change" style="border: 0px">Paid</button>
                                  <button name="sublead_status" class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'invoice_payment_status_cancel','id'=>$row->id])}}" data-toggle="tooltip" data-title="Invoice Reason" style="border: 0px">Cancel </button>
                                  
                                </div>
                              </div> --}}
                                @endif
                            </td>

                            <td class="divTableCell text-center" width="5%">
                                <div class="btn-group text-center" style="width: 100px;">
                                <span class="btn btn-sm dropdown-toggle btn-primary" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="min-width: 85px;border-radius: 20px;padding: 1px 4px; font-size: 11px;" id="status_btn">
                                  @if($row->payment_method == 'Credit Card')
                                  Credit Card 
                                  @elseif($row->payment_method == 'Bank Transfer')
                                  Bank Transfer
                                  @elseif($row->payment_method == 'St Com')
                                  St Com
                                  @elseif($row->payment_method == 'Cash')
                                  Cash
                                  @endif
                                <div class="dropdown-menu">
                                  <button name="sublead_status" class="dropdown-item payment_method @if($row->payment_method == 'Cash ') active @endif" data-id="{{ $row->id }}"  data-sval="Cash" style="border: 0px">Cash</button>
                                  <button name="sublead_status" class="dropdown-item payment_method @if($row->payment_method == 'Credit Card ') active @endif" data-id="{{ $row->id }}"  data-sval="Credit Card" style="border: 0px">Credit Card </button>
                                  <button name="sublead_status" class="dropdown-item payment_method @if($row->payment_method == 'Bank Transfer') active @endif" data-id="{{ $row->id }}" data-sval="Bank Transfer" style="border: 0px">Bank Transfer</button>
                                  <button name="sublead_status" class="dropdown-item payment_method @if($row->payment_method == 'St Com') active @endif" data-id="{{ $row->id }}" data-sval="St Com" style="border: 0px">St Com</button>
                                </div>
                              </div>
                            </td>
                            
                            <td class="divTableCell text-center" width="10%">

                                <div class="tabledit-toolbar btn-toolbar" style="justify-content: center;">
                                   <div class="btn-group btn-group-sm" style="float: none;">
                                        @if($row->payment_status=='Due')

                                        <a href="#" class="dropdown-item pr-1 open_modal_page @if(@$reason_type->reason_type == 'cancel' && $row->payment_status =='Due') d-none @endif" data-url="{{ route('admin.modal-get', ['name'=>'invoice_send_email', 'invoice_id'=>$row->id]) }}" data-title="Invoice Send Email" data-toggle="tooltip" title="Send Email" style="border: 0px">
                                          <span class="fa fa-send new_action_btn"></span>
                                        </a>
                                        @endif
                                        <a href="#" class="dropdown-item pr-1 open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'sams_invoice_details', 'invoice_id'=>$row->id]) }}" data-title="Invoice Details" data-toggle="tooltip" title="View" style="border: 0px">
                                          <span class="fa fa-eye new_action_btn"></span>
                                        </a>
                                    </div>
                               </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-3">
                    {{$invoices->appends(request()->all())->links()}}
                </div>
            </div>
            </div>
        </section><!--.tabs-section-->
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

    $("#invoice_date,#expire_date").flatpickr({
        // maxDate : "today",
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