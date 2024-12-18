

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Invoice</title>
        <!-- <link rel="stylesheet" href="{{ asset('/assets/custom/css/invoice_print.css') }}"> -->

        <style>
            body{
                font-family: 'Proxima Nova', sans-serif !important;
                color: #525252 !important;
            }
            .print_body{
                color: #525252;
                font-family: 'Proxima Nova', sans-serif;
                margin-left: 0 !important;
            }
            .print_body .invoice_header span{
                margin-bottom: 3px;
                font-size: 12px;
                font-weight: 400;
                display: block;
                color: #6e6d6d;
            }
            .print_body #print_area .head_bottom_border{
                border-top: 2px solid #dadbdb;
                border-bottom: 2px solid #b8bcbf;
                height: 1px;
                margin: 12px 0;
            }
            .print_body .invoice_body .main_content .top_content{
                width: 100% !important;
                display: -webkit-box;
                display: flex;
            }
            .print_body .invoice_body .main_content .top_content .left{
                width: 100% !important;
                order: 1;
                float: left;
                text-align: left;
            }
            .print_body .invoice_body .main_content .top_content .right{
                width: 200px !important;
                text-align: right;
                order: 2;
                float: right;
            }
            .print_body .invoice_body .main_content .top_content .left table.info_table{
                width: 80% !important;
            }
            .print_body .invoice_body .main_content .top_content .left table.info_table thead tr {
                width: 100%;
            }
            .print_body .invoice_body .main_content .top_content .left table.info_table .td_one {
                width: 22%;
                /* font-weight: 700;
                font-size: 11px; */
            }
            .print_body .invoice_body .main_content .top_content .left table.info_table .td_two {
                width: 5%;
            }
            .print_body .invoice_body .main_content .top_content .left table.info_table .td_three {
                width: 73%;
            }
            .box-white{
                position: relative;
            }
            .btn_group{
                position: absolute;
                right: 34px;
                z-index: 2;
            }
            .tbl .td_three strong {
                color: #525252;
            }
            .tbl .td_two {
                padding: 0 15px;
            }
            .color_table tbody tr td {
                font-size: 12px;
                height: 24px;
                padding: 0px 10px 2px;
            }
            .color_table thead tr th {
                padding: 6px 10px 9px;
            }
            .color_table{
                border-collapse: collapse;
            }


            /* extra css added */

            .invoice_header{
                width: 500px;
                margin: 0 auto;
                text-align: center;
            }
            .invoice_header img{
                width: 170px;
            }
            .invoice_header h3{
                font-size: 15px;
                font-weight: bold;
                margin: 10px 0 10px;
            }
            .color_table{
                margin-top: 30px;
            }
            .color_table thead tr th {
                font-weight: 700;
                font-size: 11px;
                background: #e4e4e4;
                padding: 6px 10px 5px;
                vertical-align: middle;
            }
            .color_table tbody tr td {
                font-size: 12px;
                height: 30px;
                padding: 5px 10px;
                border-top: none;
            }
            .color_table tbody tr:nth-child(even) td {
                background: #f5f5f5;
            }
            .btn_group .btn-group{
                /*margin-top: 30px;
                */
                float: right;
                margin-bottom: 15px;
            }
            .invoice_body .university_name{
                font-weight: 700;
                font-size: 12px;
                letter-spacing: 0.5px;
                top: 16px;
                position: relative;
                color: #525252;
            }
            .invoice_body .university_name .fa{
                font-size: 13px;
            }
            .btn_group .btn-group .btn{
                padding: 2px 10px;
                margin: 0 5px;
                background: #e4e4e4;
                color: #333333;
                font-weight: 400;
                font-size: 13px;
                border-color: #9e9993;
            }
            .btn_group .btn-group .btn:last-child{
                margin: 0;
            }
            .btn_group .btn-group .btn .fa{
                font-size: 12px;
            }
            /* Start new */
            .color_table tbody tr th.total_text {
                background: #f1f3f4;
                text-align: right;
                font-size: 11px;
                letter-spacing: 0.5px;
                padding: 5px 10px;
                border-top: 1px solid #f2f7f9;
                font-weight: 700 !important;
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
                font-weight: 600;
            }
            .info_table td {
                line-height: 1.5;
            }
            .pay_method{
                margin: 35px auto 16px;
                width: 100%;
            }
            .pay_method h3{
                font-size: 12px;
                /* font-weight: 600; */
                text-align: center;
                color: #6e6d6d;
            }
            /* .pay_method .pay_method_inner{
                display: flex;
                width: 100%;
            }
            .pay_method .pay_method_inner .inner_div{
                width: 50%;
            } */
            .pay_method .pay_method_inner{
                width: 100% !important;
                display: -webkit-box;
                display: flex;
            }
            .pay_method .pay_method_inner .inner_div.left{
                width: 50% !important;
                order: 1;
                float: left;
            }
            .pay_method .pay_method_inner .inner_div.right{
                width: 50% !important;
                order: 2;
                float: right;
            }
            .pay_method .pay_method_inner .inner_div:last-child .title, .pay_method .pay_method_inner .inner_div:last-child .info{
                padding-left: 16px;
            }
            .pay_method .pay_method_inner .inner_div:first-child{
                border-right: 1px solid #dedbf1;
            }
            .pay_method .pay_method_inner .inner_div .title{
                font-weight: 700;
                display: flex;
                font-size: 12px !important;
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
                /* margin-left: 21px;
                */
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
            .box-white{
                position: relative;
            }
            .btn_group{
                position: absolute;
                right: 34px;
                z-index: 2;
            }
            #print-section{
                padding: 0 !important;
            }
            .table .td_three {
                width: 72%;
            }
            .inv_no .text{
                font-size: 13px;
                color: rgb(134, 142, 150);
            }
            .inv_no .number{
                font-size: 18px;
                font-weight: 600;
            }
            .light_btn {
                background: #fff;
                padding: 5px 10px;
                line-height: 1.4;
                border: 1px solid #d8e2e7;
                border-radius: .25rem;
                letter-spacing: .2px;
                display: inline-block;
                font-size: 12px;
                color: #343434;
            }
            .light_btn:hover {
                background: #dedbf1;
                transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
                color: currentColor;
            }
            .pay_method .pay_method_inner .info_table tr td{
                padding-bottom: 6px;
            }
            .table .td_three strong{
                font-weight: 600;
                color: black;
            }

            .pay_method .info_table.bank_tbl .td_one{
                width: 37% !important;
            }
            .pay_method .info_table.bank_tbl .td_two{
                width: 5% !important;
            }
            .pay_method .info_table.bank_tbl .td_three{
                width: 58% !important;
            }
            .pay_method{
                margin-top: 60px;
            }
 
        </style>
    </head>
    <body>

        <div class="print_body">
            <div class="container-fluid px-0">

                <div class="mt-2">
                    <div id="print_area">
                        <div class="invoice_header">
                            <img src="{{ asset('assets/custom/img/sams_crm_logo_2.png') }}" class="img-responsive">
                            <h3>SAMS Global Solutions Ltd</h3>
                            <span>269 Glossop Road, Sheffield S10 2HB, United Kingdom</span>
                            <span>
                                Telephone: +44 114 272 5444, Email: sales@samscrm.co.uk
                            </span>
                        </div>
                        <div class="head_bottom_border"></div>
                        <div class="invoice_body">
                            <div class="main_content">
                                <div class="top_content">
                                    <div class="left">
                                        <table class="tbl info_table">
                                            <thead>
                                                <tr>
                                                    <td class="td_one">Bill To</td>
                                                    <td class="td_two">:</td>
                                                    <td class="td_three"><strong>{{$invoice->company->name}}</strong></td>
                                                </tr>
                                                <tr>
                                                    <td class="td_one">Billing Address</td>
                                                    <td class="td_two">:</td>
                                                    <td class="td_three">{{$invoice->company->address}}</td>
                                                </tr>
                                                <tr>
                                                    <td class="td_one">Invoice Created Date</td>
                                                    <td class="td_two">:</td>
                                                    <td class="td_three">{{date("F j, Y", strtotime($invoice->created_at))}}</td>
                                                </tr>
                                                <tr>
                                                    <td class="td_one">Product Type</td>
                                                    <td class="td_two">:</td>
                                                    <td class="td_three">
                                                        {{$invoice->package->name}}
                                                    </td>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    <div class="right">
                                        <div class="inv_no">
                                            <div class="text">Invoice</div>
                                            <div class="number">#{{$invoice->invoice_no}}</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="tbl_content">
                                    <span class="university_name">
                                        From @if($invoice->start_date){{date("F j, Y", strtotime($invoice->start_date))}}@else -- @endif to @if($invoice->end_date){{date("F j, Y", strtotime($invoice->end_date))}}@else -- @endif
                                    </span>
                                
                                    <table class="tbl color_table" style="width: 100% !important;" id="export_csv">
                                        <thead>
                                            <tr>
                                                <th style="text-align:left !important;">Particular</th>
                                                <th style="text-align:left !important;">
                                                    @if($invoice->package->package_type!='Spacial')
                                                        Quantity
                                                    @endif
                                                </th>
                                                <th style="text-align:left !important;">
                                                    Pricing Periods
                                                </th>
                                                <th style="text-align: left !important;">
                                                    @if($invoice->package->package_type!='Spacial')
                                                        Unit Price
                                                    @endif
                                                </th>
                                                <th style="text-align: right !important;">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($invoice->invoice_details as $value)
                                            <tr>
                                                <td>
                                                    @if($invoice->package->package_type != 'Spacial')
                                                        @if($value->type=='Package') 
                                                        {{$value->type}} ({{$invoice->package->name}}) 
                                                        @elseif($value->type=='Extra')
                                                        Additional
                                                        @else
                                                        {{$value->type}} 
                                                        @endif
                                                    @else
                                                        @if($value->type=='Extra')
                                                            Additional {{$invoice->addon_type}}
                                                        @else 
                                                            {{$value->type}}: {{$invoice->package->name}}
                                                        @endif

                                                    @endif

                                                    @if($invoice->invoice_type == 'Addon')
                                                        (Additional)
                                                    @endif

                                                </td>
                                                <!-- <td>
                                                    {{$value->unit}}
                                                    @if($value->type=='Package' || $value->type=='Extra' || $value->type=='User')
                                                        Users
                                                    @endif
                                                </td> -->
                                                <td>
                                                    @if($invoice->package->package_type!='Spacial')
                                                        @if($value->SamsInvoice->invoice_type == 'Addon')
                                                            @if($value->type == 'User')
                                                                {{$value->num_of_user}} Users 
                                                            @else 
																@if($value->num_of_email)
																	{{$value->num_of_email}} Emails
																@else
																	-
																@endif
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
                                                    @else
                                                    
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($invoice->invoice_type == 'Addon')
                                                        @if($value->type == 'White Labeling')
                                                            -
                                                        @else
                                                            {{$invoice->pricing_period}} months
                                                        @endif
                                                    @else
                                                        {{$invoice->pricing_period_data->name}}
                                                    @endif

                                                </td>
                                                <td style="text-align: left !important;">
                                                    @if($invoice->package->package_type!='Spacial')
                                                        @if($value->SamsInvoice->invoice_type == 'Addon')
                                                            £{{number_format($value->unit_price,2)}}
                                                            @if($value->type == 'User')
                                                                {{'/'.$value->unit.' Users'}}
                                                            @else 
                                                                {{-- '/'.$value->unit.' Emails' --}}
                                                            @endif
                                                        @else 
                                                            £{{number_format($value->unit_price,2)}}
                                                            @if($value->type=='Package' || $value->type=='Extra' || $value->type=='User')
                                                            /User
                                                            @endif
                                                        @endif

                                                    @endif
                                                </td>
                                                <td style="text-align: right !important;">
                                                    @if($invoice->invoice_type == 'Addon')
                                                        £{{round($invoice->net_total)}}
                                                    @else
                                                        @if($value->type=='Extra')
                                                            {{-- {{$value->num_of_user * $value->unit_price}} --}}
                                                            £{{round($invoice->pricing_period * $value->num_of_user * $value->unit_price)}}
                                                        @else 
                                                            £{{round($invoice->pricing_period * $value->num_of_user * $value->unit_price)}}
                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                            @endforeach
                                            <tr>
                                                <th colspan="4" class="text-right text-bold total_text" style="text-align: right !important;font-family:'Proxima Nova', sans-serif !important;" class="text-bold">SUB TOTAL</th>
                                                <th class="text-right text-bold total_text" style="text-align: right !important;" class="text-bold">£{{round($invoice->net_total)}}</th>
                                            </tr>
                                            <tr class="footer_row">
                                                <th colspan="4" style="text-align: right !important;">Discount (-)</th>
                                                <th style="text-align: right !important;">£{{$invoice->discount}}</th>
                                            </tr>
                                            <tr>
                                                <th colspan="4" class="text-right text-bold total_text" style="text-align: right !important;">TOTAL</th>
                                                <th class="text-right text-bold total_text" style="text-align: right !important;">£{{$invoice->net_total - $invoice->discount}}</th>
                                            </tr>
                                            <tr class="footer_row">
                                                <th colspan="4" style="text-align: right !important;">Vat @if($invoice->vat_amount > 0)20% (+) @endif</th>
                                                <th style="text-align: right !important;">£{{round($invoice->vat_amount)}}</th>
                                            </tr>
                                            <tr>
                                                <th colspan="4" class="text-right text-bold total_text" style="text-align: right !important;" class="text-bold">
                                                    @if($invoice->payment_status == 'Paid')
                                                        <span style="color:green;">PAID AMOUNT</span>
                                                    @else
                                                        <span>PAYABLE AMOUNT</span>
                                                    @endif
                                                </th>
                                                <th class="text-right text-bold total_text" style="text-align: right !important;" class="text-bold">£{{round($invoice->grand_total)}}</th>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="pay_method">
                                        <h3>Payment Method</h3>
                                        <div class="pay_method_inner">
                                            <div class="inner_div left">
                                                <div class="title">
                                                    Paying through Bank Transfer
                                                </div>  
                                                <div class="info">
                                                    You can make the payment through online Bank Transfer. <br>
                                                    <div class="pay_meth_icons">
                                                        <img src="{{ asset('assets/img/pay_meth_bank_transfer.png') }}" class="img-fluid" alt="Bank Transfer">
                                                    </div>

                                                    <table class="tbl info_table bank_tbl mt-3">
                                                        <thead>
                                                            
                                                            <tr>
                                                                <td class="td_one">Account Holder Name</td>
                                                                <td class="td_two">:</td>
                                                                <td class="td_three">{{$bank_info->account_name}}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="td_one">Bank Name</td>
                                                                <td class="td_two">:</td>
                                                                <td class="td_three">{{$bank_info->bank_name}}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="td_one">Account Number</td>
                                                                <td class="td_two">:</td>
                                                                <td class="td_three">{{$bank_info->account_no}}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="td_one">Sort Code</td>
                                                                <td class="td_two">:</td>
                                                                <td class="td_three">{{$bank_info->sort_code}}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="td_one">IBAN</td>
                                                                <td class="td_two">:</td>
                                                                <td class="td_three">{{$bank_info->iban}}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="td_one">SWIFTBIC</td>
                                                                <td class="td_two">:</td>
                                                                <td class="td_three">{{$bank_info->swift}}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="td_one">Bank Address</td>
                                                                <td class="td_two">:</td>
                                                                <td class="td_three">{{$bank_info->bank_address}}</td>
                                                            </tr>
                                                        </thead>
                                                    </table>
                                                </div>
                                                
                                            </div>
                                            <div class="inner_div right">
                                                <div class="title">
                                                    Online Payment
                                                </div>
                                                <div class="info">
                                                    Also make the payment through our online Billing Portal. <br>
                                                    <div class="pay_meth_icons">
                                                        {{-- <img src="{{ asset('assets/img/pay_meth_paypal.jpg') }}" class="img-fluid" alt="Paypal"> --}}
                                                        <img src="{{ asset('assets/img/pay_meth_amex.png') }}" class="img-fluid" alt="Amex">
                                                        <img src="{{ asset('assets/img/pay_meth_master.png') }}" class="img-fluid" alt="Master Card">
                                                        <img src="{{ asset('assets/img/pay_meth_visa.png') }}" class="img-fluid" alt="Visa Card">
                                                    </div>
                                                    <p class="mt-3 mb-0">Link: https://app.samscrm.co.uk/billing</p>
                                                    <p class="mt-3 mb-0">Please login to our Billing Portal using your CRM login details and make the payment online using your debit/credit card. </p>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </body>
</html>