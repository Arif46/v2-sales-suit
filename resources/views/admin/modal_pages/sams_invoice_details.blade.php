@extends('admin.modal_pages.base')
@section('main')
<style type="text/css">

    @media print {
        body * {
          visibility: hidden;
        }
        #print-section, #print-section * {
          visibility: visible;
        }
        #print-section {
          position: absolute;
          width: 100%;
          left: 0;
          top: 0;
        }
        .print-none{
            display: none;
        }
        .print-only{
            display: block;
        }
        .col-lg-1, .col-lg-2, .col-lg-3, .col-lg-4, .col-lg-5, .col-lg-6, .col-lg-7, .col-lg-8, .col-lg-9, .col-lg-10, .col-lg-11, .col-lg-12 {
          float: left;
          display: inline-block;
          position: relative;
        }
        .col-lg-12 {
          flex: 0 0 100%;
        }
        .col-lg-11 {
          flex: 0 0 91.66666667%;
        }
        .col-lg-10 {
          flex: 0 0 83.33333333%;
        }
        .col-lg-9 {
          width: 75%;
        }
        .col-lg-8 {
          flex: 0 0 66.66666667%;
        }
        .col-lg-7 {
          flex: 0 0 58.33333333%;
        }
        .col-lg-6 {
          flex: 0 0 50%;
        }
        .col-lg-5 {
          flex: 0 0 41.66666667%;
        }
        .col-lg-4 {
          flex: 0 0 33.33333333%;
        }
        .col-lg-3 {
          flex: 0 0 25%;
        }
        .col-lg-2 {
          flex: 0 0 16.66666667%;
        }
        .col-lg-1 {
          flex: 0 0 8.33333333%;
        }
    }
    .box-white{
        background: #fff;
        padding: 15px;
        border-radius: 4px;
    }
    .inv_for{
        font-size: larger;
        font-weight: 700;
    }
    .inv_id{
        font-size: 14px;
        font-weight: 600;
    }
    .fa-facebook-square{
        font-size: 40px;
        color: #166fe5;
    }
    .first_part .col-lg-2{
        align-self: center;
        text-align: right;
    }
    .first_part .col-lg-10{
        line-height: 1;
    }
    .first_part{
        border-bottom: 1px solid #d8e2e7;
        padding: 10px 0;
    }
    .second_part{
        border-bottom: 1px solid #d8e2e7;
        padding: 25px 0;
    }
    .second_part dl dd{
        margin-left: 0;
        font-size: 13px;
    }
    .second_part dl dt{
        font-size: 13px;
    }
    .second_part .right{
        align-self: center;
        text-align: right;
    }
    .second_part .right span{
        font-size: larger;
        font-weight: 600;
    }
    .second_part .right dd{
        margin-left: 0;
        font-size: 13px;
    }
    .second_part .right h3{
        font-weight: 600;
        margin: 15px 0;
    }
    .third_part{
        padding: 10px 0;
    }
    .table_title{
        font-size: 17px;
        font-weight: 700;
    }
    .third_part .table tbody tr td,.third_part .table tbody tr th,.third_part .table thead tr td,.third_part .table thead tr th,.third_part .table tfoot tr th,.third_part .table tfoot tr td{
        border: none;
        padding: 7px 0 !important;
        height: 40px !important;
    }
    .third_part td{
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    .third_part .table thead{
        border-bottom: 2px dashed #e3e8ec !important;
    }
    .third_part .table tbody{
        border-bottom: 1px solid #d8e2e7;
    }
    .third_part .table tfoot{
        border-bottom: 1px solid #d8e2e7;
    }
    .third_part .table thead span{
        font-weight: 700;
        font-size: 13px;
    }
    .table{
        font-size: 13px;
    }
    .fourth_part{
        padding: 10px 0;
        font-size: 13px;
        color: lightslategray;
        border-bottom: 1px solid #d8e2e7;
    }
    .footer{
        padding: 10px 0;
        font-size: 13px;
        color: lightslategray;
    }
    .first_part img{
        width: 60px;
    }
</style>
<div class="box-white" id="print-section">
    <div class="row first_part">

        <div class="col-lg-2 text-left">
            <img src="{{ asset('assets/custom/img/sams1.png') }}" class="img-responsive">
        </div>
        <div class="col-lg-10 text-right">
            <span class="inv_for">Invoice for {{$invoice->invoice_for->name}}</span><br>
            {{-- <span class="inv_id">Account ID: 2541554</span> --}}
        </div>
    </div>

    <div class="row second_part">
        <div class="col-lg-6">
            <dl class="mb-2">
                <dd>Invoice No</dd>
                <dt>
                    #{{ $invoice->invoice_no }}
                </dt>
            </dl>
            <dl class="mb-2">
                <dd>
                    Invoice/Payment Date
                </dd>
                <dt>
                    @if($invoice->payment_date)
                        {{date("F j, Y", strtotime($invoice->payment_date))}}
                    @else
                        --
                    @endif
                </dt>
            </dl>
            <dl class="mb-2">
                <dd>Payment Method</dd>
                <dt>{{$invoice->payment_method ? $invoice->payment_method : '--'}}</dt>
                {{-- <dd>Reference Number: QES4556102454</dd> --}}
            </dl>
            <dl class="mb-2">
                <dd>Transaction ID</dd>
                <dt>{{$invoice->transaction_id ? $invoice->transaction_id:'--' }}</dt>
            </dl>
            <dl>
                <dd>Product Type</dd>
                <dt>{{$invoice->invoice_type}}</dt>
            </dl>
        </div>
        <div class="col-lg-6 right">
            <span>{{$invoice->payment_status}}</span>
            <h3>£{{round($invoice->grand_total)}}</h3>
            {{-- <dd>You are being billed because you reached your $350.00 billing threshold.</dd> --}}
        </div>
    </div>

    <div class="row third_part">
        <div class="col-lg-12">
            {{-- <span class="table_title">Compaigns</span> --}}
            <table class="table">
                {{-- @if($invoice->payment_status =='Paid') --}}
                <thead>
                    <tr>
                        <td style="border: none;width: 40%">
                            From @if($invoice->start_date){{date("F j, Y", strtotime($invoice->start_date))}}@else -- @endif to @if($invoice->end_date){{date("F j, Y", strtotime($invoice->end_date))}}@else -- @endif
                        </td>
                        <td style="width: 20%">&nbsp;</td>
                        <td style="width: 20%">&nbsp;</td>
                        <td style="width: 20%">&nbsp;</td>
                    </tr>
                </thead>
                {{-- @endif --}}
                {{-- <thead>
                    <tr>
                        <th>Type</th>
                        <th class="text-right">User</th>
                        <th class="text-right">Per User Price</th>
                        <th class="text-right">Amount</th>
                    </tr>
                </thead> --}}
                @if($invoice->package->package_type=='Spacial')
                <tbody>
                    <tr>
                        <th>Particular</th>
                        <th style="width: 20%" class="text-center">
                        </th>
                        <th style="width: 20%" class="text-right">
                        </th>
                        <th style="width: 20%" class="text-right">Total</th>
                    </tr>
                    @php $total =0 @endphp
                    @if(count($invoice->invoice_details)>0)
                    @php $total = $invoice->grand_total  @endphp
                    <tr>
                        <td style="width: 40%">
                            {{$invoice->package->name}}
                        </td>
                        <td style="width: 20%" class="text-center">
                        </td>
                        <td style="width: 20%" class="text-right">
                        </td>
                        <th style="width: 20%" class="text-right">£{{round($invoice->grand_total)}}</th>
                    </tr>
                    @endif
                </tbody>
                @else
                <tbody>
                    <tr>
                        <th>Particular</th>
                        <th style="width: 20%" class="text-center">
                            Quantity
                        </th>
                        <th style="width: 20%" class="text-center">
                            Unit Price
                        </th>
                        <th style="width: 20%" class="text-right">Total</th>
                    </tr>
                    @php $total =0 @endphp
                    @if(count($invoice->invoice_details)>0)
                    @foreach($invoice->invoice_details as $key => $value)
                    
                    @php $total = $total+ ($value->unit*$value->unit_price)  @endphp
                    <tr>
                        <td style="width: 30%">
                            @if($value->type=='Package') 
                            {{$value->type}} ({{$invoice->package->name}}) 
                            @elseif($value->type=='Extra')
                            Additional
                            @else
                            {{$value->type}} 
                            @endif
                        </td>
                        <td style="width: 20%" class="text-center">
                            @if($value->SamsInvoice->invoice_type == 'Addon')
                                @if($value->type == 'User')
                                    {{$value->num_of_user}} Users 
                                @else 
                                    {{$value->num_of_email}} Emails
                                @endif
                            @else 
                                {{$value->unit}}
                                @if($value->type=='Package' || $value->type=='Extra' || $value->type=='User')
                                Users
                                @else
                                {{$value->type}}
                                @endif
                                @if($invoice->company_id==1165)
                                <br/>
                                1000 Emails
                                @endif
                            @endif
                        </td>
                        
                        <td style="width: 20%" class="text-right">
                            @if($value->SamsInvoice->invoice_type == 'Addon')
                                £{{number_format($value->unit_price,2)}}
                                @if($value->type == 'User')
                                    {{'/'.$value->unit.' Users'}}
                                @else 
                                    {{'/'.$value->unit.' Emails'}}
                                @endif
                            @else 
                                £{{number_format($value->unit_price,2)}}
                                @if($value->type=='Package' || $value->type=='Extra' || $value->type=='User')
                                /User
                                @endif
                            @endif
                        </td>
                        
                        <th style="width: 20%" class="text-right">£{{round($value->amount)}}</th>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
                @endif
                <tbody style="border-bottom: 1px solid #d8e2e7;"> 
                    <tr>
                        <td style="width: 80%"  class="text-right" colspan="3">Total: </td>
                        
                        @if($invoice->invoice_type == 'Addon')
                        <th style="width: 20%" class="text-right">£{{round($invoice->grand_total)}}</th>
                        @else 
                        <th style="width: 20%" class="text-right">£{{$total}}</th>
                        @endif
                    </tr>
                    <tr>
                        <td style="width: 80%" class="text-right" colspan="3">Pricing Periods: </td>
                        @if($invoice->invoice_type == 'Addon')
                        <th style="width: 20%" class="text-right">{{$invoice->pricing_period. " Months"}}</th>
                        @else 
                        <th style="width: 20%" class="text-right">{{$invoice->pricing_period_data->name}}</th>
                        @endif
                    </tr>
                </tbody>
                <tfoot> 
                    @if($invoice->package->package_type=='Spacial')
                    @else
                    <tr>
                        <td style="width: 80%"  class="text-right" colspan="3">Sub - Total: </td>
                        <th style="width: 20%" class="text-right">£{{round($invoice->net_total)}}</th>
                    </tr>
                    <tr>
                        <td style="width: 80%" class="text-right" colspan="3">Discount (-): </td>
                        <th style="width: 20%" class="text-right">£{{round($invoice->discount)}}</th>
                    </tr>
                    @endif
                    @if($invoice->vat_amount>0)
                    <tr>
                        <td style="width: 80%" class="text-right" colspan="3">20% VAT (+): </td>
                        <th style="width: 20%" class="text-right">£{{round($invoice->vat_amount)}}</th>
                    </tr>
                    @endif
                    <tr>
                        <td style="width: 80%" class="text-right" colspan="3">Payable Amount: </td>
                        <th style="width: 20%" class="text-right">£{{round($invoice->grand_total)}}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="row fourth_part mt-3">
        <div class="col-lg-6">
            <span>SAMS Global Solutions Ltd.</span><br>
            <span>269 Glossop Road</span><br>
            <span>Sheffield S10 2HB</span><br>
            <span>United Kingdom</span>
        </div>
        <div class="col-lg-6 text-right">
            <span>{{$invoice->company->name}}</span><br>
            <span>{{$invoice->company->address}}</span><br>
            <span>{{$invoice->company->city}}</span><br>
            <span>{{$invoice->company->company_country->name}}</span>
        </div>
    </div>

    <div class="row print-none">
        {{-- <div class="col-lg-12">
            <button class="btn btn-sm btn-inline btn-secondary pull-right" onclick="invoice_print();">Print</button>
        </div> --}}
    </div>

    <div class="row footer">
        <div class="col-lg-12">
            {{-- <span>Customer to account for any VAT arising on this supply in accordance with Article 196, Council Directive 2006/112/EC.</span> --}}
        </div>
    </div>
</div>


<script>
$(function(){

	$('#modal_page_footer').hide();


});
</script>
@endsection