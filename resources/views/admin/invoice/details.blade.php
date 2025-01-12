@extends('admin.layouts.admin')
@push('title') Invoice view | @endpush

@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/custom/css/report.css') }}">
<link rel="stylesheet" href="{{ asset('assets/custom/datepicker/jquery-ui.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">

<link rel="stylesheet" href="{{ asset('/assets/custom/css/lead_profile.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/custom/css/custom_style.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/custom/css/invoice_print.css') }}">


<style>
    /* .invoice_body .info_table .td_three strong{
        font-weight: 600;
    } */
    .color_table tbody tr th.total_text {
        background: #f1f3f4;
        text-align: right;
        font-size: 12px;
        letter-spacing: 0.5px;
        padding: 5px 10px;
        border-top: 1px solid #f2f7f9;
        font-weight: 600 !important;
    }
    .footer_row th{
        font-weight: 400;
        font-size: 85%;
        padding: 5px 10px;
        border-top: 1px solid #f2f7f9;
    }
    .box-white {
        background-color: #fff !important;
        padding: 20px !important;
        border-radius: 3px !important;
    }
    .table .td_one {
        width: 30%;
    }
    .color_table thead tr th{
        background: transparent;
        border-top: 1px solid #d8e2e7;
        border-bottom: 1px solid #d8e2e7;
    }
    .invoice_header p {
        font-size: 12px;
    }
    .invoice_body .info_table{
        font-size: 12px;
    }
    .info_table .td_one1 {
        font-size: 12px !important;
    }
    .info_table td {
        line-height: 1.5;
    }
    .invoice_body .university_name {
        top: 16px;
        font-weight: 600;
    }
    .pay_method{
        margin: 35px auto 16px;
        width: 700px;
    }
    .pay_method h3{
        font-size: 14px;
        font-weight: 600;
        text-align: center;
    }
    .pay_method .pay_method_inner{
        display: flex;
        width: 700px;
        font-size: 14px;
    }
    .pay_method .pay_method_inner .inner_div{
        width: 350px;
        padding: 0 16px;
    }
    .pay_method .pay_method_inner .inner_div:first-child{
        border-right: 1px solid #dedbf1;
    }
    .pay_method .pay_method_inner .inner_div .title{
        font-weight: 600;
        display: flex;
    }
    .pay_method .pay_method_inner .inner_div .title .circle_box{
        background: #9e9993;
        width: 15px;
        height: 15px;
        border-radius: 0.25rem;
        margin-right: 6px;
        margin-top: 2px;
    }
    .pay_method .pay_method_inner .inner_div .info{
        /* margin-left: 21px; */
        font-size: 12px;
    }
    .pay_method .pay_method_inner .inner_div .pay_meth_icons{
        margin-top: 16px;
    }
    .pay_method .pay_method_inner .inner_div .pay_meth_icons img{
        width: 32px;
        margin-right: 4px;
        border-radius: 0.25rem;
    }
    .pay_method .pay_method_inner .inner_div .pay_meth_icons img:last-child{
        margin-right: 0;
    }
    .invoice_header img {
        width: 80px;
    }
    .info dd{
        margin-left: 0;
        color: #868e96;
    }
    .pay_method .pay_method_inner .inner_div .info dt{
        color: black;
        font-size: 12px;
        font-weight: 400;
        margin-bottom: 6px;
    }
    .pay_method .pay_method_inner .inner_div .info dl:first-of-type{
        margin-top: 12px;
    }
    .pay_method .pay_method_inner .inner_div .info .bank_name{
        font-weight: 600;
        font-size: 13px;
    }
</style>

@endpush

@section('content')
<div class="page-content pr-1">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">
                <h5><span class="badge badge-primary">Invoice Details</span></h5>
            </div>
            <div class="col-md-9 text-right">
                <div class="invoice_body">
                    <div class="btn-group">
                      <a href="javascript:void()" class="btn"><i class="fa fa-edit mr-1"></i>Edit</a>
                      <button id="print_button" class="btn"><i class="fa fa-print mr-1"></i>Save as PDF</button>
                      <button class="btn" id="export_csv_btn"><i class="fa fa-file-excel-o mr-1"></i>Export</button>
                      <button class="btn open_modal_page" data-url="" data-title="Send Email"><i class="fa fa-envelope mr-1"></i>Email</button>
                      <button class="btn open_modal_page" data-url="" data-title="Invoice Status"><i class="fa fa-check mr-1"></i>Send</button>
                    </div>
                    
                </div>
            </div>
        </div>
        <div class="box-white box_white_counter" style="margin: 0px 0 10px;padding: 0px !important;">
            <div class="row">
                <div class="col-lg-12 pl-0">
                    <ul class="breadcrumb" style="padding: 10px 27px;margin: 0px;background: none;">
                      
                      <li><a href="javascript:void()">Invoice List</a></li>
                      <li>Invoice View</li>
                    </ul>
                </div>
            </div>
        </div> 

        <div class="box-white mt-2">
            <div class="row" id="print_area">
                <div class="col-md-12">
                     <div class="invoice_header">
                        <img src="{{ asset('frontend/images/logo.png') }}" class="img-responsive">
                        <h3>SAMS Global Solutions Ltd</h3>
                        <p>The Workstation, 15 Paternoster Row, Sheffield S1 2BX, United Kingdom</p>
                        <p>
                            Telephone: +44 114 272 5444, Email: contact@samsglobal.co.uk
                        </p>
                    </div>
                    <hr style="border-top-color: #d8e2e7; border-width: 2px; margin-bottom: 0;">
                    <hr style="border-top-color: #c8d0d5; border-width: 2px; margin-top: 1px;">
                </div>
                <div class="col-md-12">
                    <div class="invoice_body">
                        <div class="row">
                            <div class="col">
                                <table class="table info_table">
                                    <thead>
                                        <tr>
                                            <td class="td_one">Invoice</td>
                                            <td class="td_two">:</td>
                                            <td class="td_three">#2204117</td>
                                        </tr>
                                        <tr>
                                            <td class="td_one">Invoice Created Date</td>
                                            <td class="td_two">:</td>
                                            <td class="td_three">11 May 2023</td>
                                        </tr>
                                        <tr>
                                            <td class="td_one">Product Type</td>
                                            <td class="td_two">:</td>
                                            <td class="td_three">
                                                SAMS CRM
                                            </td>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                            <div class="col">
                                <table class="table info_table">
                                    <thead>
                                        <tr>
                                            <td class="td_one1">A/C Name</td>
                                            <td class="td_two">:</td>
                                            <td class="td_three">INTERNATIONAL EDUCATION COUNSELLING CENTRE LTD</td>
                                        </tr>
                                        <tr>
                                            <td class="td_one1">Bank Name</td>
                                            <td class="td_two">:</td>
                                            <td class="td_three">Dubai Islamic Bank</td>
                                        </tr>
                                        <tr>
                                            <td class="td_one1">Account Number</td>
                                            <td class="td_two">:</td>
                                            <td class="td_three">097521207039602</td>
                                        </tr>
                                        <tr>
                                            <td class="td_one1">IBAN Number</td>
                                            <td class="td_two">:</td>
                                            <td class="td_three">AE800240097521207039602</td>
                                        </tr>
                                        <tr>
                                            <td class="td_one1">Swift Code</td>
                                            <td class="td_two">:</td>
                                            <td class="td_three">DUIBAEAD</td>
                                        </tr>
                                        <tr>
                                            <td class="td_one1">Bank Address</td>
                                            <td class="td_two">:</td>
                                            <td class="td_three">Al Islami Plus SZR BRANCH, Dubai, United Arab Emirates</td>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                            <div class="col-md-12">
                                <strong class="university_name">From April 6, 2022 to April 6, 2023</strong>
                                <table class="table color_table" id="export_csv">
                                    <thead>
                                        <tr>
                                            <th>Particular</th>
                                            <th>Quantity</th>
                                            <th class="text-right">Unit Price</th>
                                            <th class="text-right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                SAMS CRM Enterprise Package
                                            </td>
                                            <td>
                                                6 Users
                                            </td>
                                            <td class="text-right">
                                                £15.00 / User
                                            </td>
                                            <td class="text-right">
                                                £90
                                            </td>
                                        </tr>
                                        <tr>
                                            <th colspan="3" class="text-right text-bold total_text">GRAND TOTAL</th>
                                            <th class="text-right text-bold total_text">£90</th>
                                        </tr>
                                        <tr class="footer_row">
                                            <th colspan="3" class="text-right">Pricing Periods</th>
                                            <th class="text-right">12 Months</th>
                                        </tr>
                                        <tr class="footer_row">
                                            <th colspan="3" class="text-right">Sub - Total</th>
                                            <th class="text-right">£1080</th>
                                        </tr>
                                        <tr class="footer_row">
                                            <th colspan="3" class="text-right">Discount (-)</th>
                                            <th class="text-right">£324</th>
                                        </tr>
                                        <tr>
                                            <th colspan="3" class="text-right text-bold total_text">PAYABLE AMOUNT</th>
                                            <th class="text-right text-bold total_text">£756</th>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="pay_method">
                        <h3>Payment Method</h3>
                        <div class="pay_method_inner">
                            <div class="inner_div">
                                <div class="title">
                                    {{-- <div class="circle_box">&nbsp;</div> --}}
                                    Payment by Bank Transfer
                                </div>  
                                <div class="info">
                                    To pay directly - <br>
                                    <span class="bank_name">Dubai Islamic Bank</span> <br>
                                    Al Islami Plus SZR BRANCH, Dubai, United Arab Emirates
                                    <dl>
                                        <dd>A/C Name</dd>
                                        <dt>INTERNATIONAL EDUCATION COUNSELLING CENTRE LTD</dt>
                                    </dl>
                                    <dl>
                                        <dd>Account Number</dd>
                                        <dt>097521207039602</dt>
                                    </dl>
                                    <dl>
                                        <dd>IBAN Number</dd>
                                        <dt>AE800240097521207039602</dt>
                                    </dl>
                                    <dl>
                                        <dd>Swift Code</dd>
                                        <dt>DUIBAEAD</dt>
                                    </dl>
                                </div>
                                <div class="pay_meth_icons">
                                    <img src="{{ asset('assets/img/pay_meth_bank_transfer.png') }}" class="img-fluid" alt="Bank Transfer">
                                </div>
                            </div>
                            <div class="inner_div">
                                <div class="title">
                                    {{-- <div class="circle_box">&nbsp;</div> --}}
                                    Payment by Credit Card
                                </div>
                                <div class="info">
                                    To pay by credit card, go to <br><a href="#">www.icef.com/payments</a>.
                                    <p class="mt-2">All bank cards need to be 3d secure!</p>
                                    <p class="mt-2">A charge of 2.5% handling fee is made for credit card payments.</p>
                                    <p class="mt-2">This link is for credit card payments only. Do not use this link for Bank Transfer Payments - Bank Payments are only possible via Dubai Islamic Bank.</p>
                                </div>
                                <div class="pay_meth_icons">
                                    <img src="{{ asset('assets/img/pay_meth_paypal.jpg') }}" class="img-fluid" alt="Paypal">
                                    <img src="{{ asset('assets/img/pay_meth_amex.png') }}" class="img-fluid" alt="Amex">
                                    <img src="{{ asset('assets/img/pay_meth_master.png') }}" class="img-fluid" alt="Master Card">
                                    <img src="{{ asset('assets/img/pay_meth_visa.png') }}" class="img-fluid" alt="Visa Card">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('/assets/js/lib/bootstrap-select/bootstrap-select.min.js')}}"></script>
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>
<script src="{{ asset('/assets/custom/datepicker/jquery-ui.js') }}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/printThis/1.15.0/printThis.js"></script>
<script src="https://cdn.jsdelivr.net/npm/table2csv@1.1.4/src/table2csv.min.js"></script>

<script type="text/javascript">
$(document).ready(function(){
    $('#print_button').on('click', function(){
        $('#print_area').printThis({
            importCSS: false,
            loadCSS: [
                "{{ asset('/cdns/node_modules/font-awesome/css/font-awesome.min.css') }}",
                "{{ asset('/assets/css/lib/bootstrap/bootstrap.min.css') }}",
                "{{ asset('/assets/css/main.css') }}",
                "{{ asset('/assets/custom/css/main.css') }}",
                "{{ asset('/assets/custom/css/custom_style.css') }}",
                "{{ asset('/assets/custom/css/invoice_print.css') }}"
            ]
        });
    });
    $('#export_csv_btn').on('click', function(){

        let options = {
            "separator": ",",
            "newline": "\n",
            "quoteFields": true,
            "excludeColumns": "",
            "excludeRows": "",
            "trimContent": true,
            "filename": "invoice.csv",
            "appendTo": "#output"
        }

        $('#export_csv').table2csv('download', options)
    });
    @if($message = Session::get('success'))
    var msg="{{ $message }}";
    notify('success', msg);
    @endif
});
</script> 
@endpush
