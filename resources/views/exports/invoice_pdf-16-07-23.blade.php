

<!DOCTYPE html>
<html>
    <head>
        <title>Invoice</title>
        <link rel="stylesheet" href="{{ asset('/assets/custom/css/invoice_print.css') }}">
    </head>
    <body>

        <div class="box-white" id="print-section">
            <div class="container-fluid px-0">

                <div class="box-white mt-2">
                    <div class="row" id="print_area">
                        <div class="col-md-12">
                            <div class="invoice_header">
                                <img src="{{ asset('assets/custom/img/sams_crm_logo_2.png') }}" class="img-responsive">
                                <h3>SAMS Global Solutions Ltd</h3>
                                <p>The Workstation, 15 Paternoster Row, Sheffield S1 2BX, United Kingdom</p>
                                <p>
                                    Telephone: +44 114 272 5444, Email: sales@samscrm.co.uk
                                </p>
                            </div>
                            <hr style="border-top-color: #d8e2e7; border-width: 2px; margin-bottom: 0; margin-top: 20px;">
                            <hr style="border-top-color: #c8d0d5; border-width: 2px; margin-top: 1px; margin-bottom: 20px;">
                        </div>
                        <div class="col-md-12">
                            <div class="invoice_body">
                                <div class="row">
                                    <div class="col-md-10">
                                        <table class="table info_table">
                                            <thead>
                                                <tr>
                                                    <td class="td_one">Bill To</td>
                                                    <td class="td_two">:</td>
                                                    <td class="td_three"><strong>{{$invoice->company->name}}</strong></td>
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
                                    <div class="col-md-2" style="text-align: right !important;">
                                        <div class="inv_no">
                                            <div class="text">Invoice</div>
                                            <div class="number">#{{$invoice->invoice_no}}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <strong class="university_name">
                                            From @if($invoice->start_date){{date("F j, Y", strtotime($invoice->start_date))}}@else -- @endif to @if($invoice->end_date){{date("F j, Y", strtotime($invoice->end_date))}}@else -- @endif
                                        </strong>
                                    
                                        <table class="table color_table" style="width: 100% !important;" id="export_csv">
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
                                                            {{$invoice->package->name}}

                                                        @endif

                                                    </td>
                                                    <td>
                                                        @if($invoice->package->package_type!='Spacial')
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
                                                        @else
                                                        
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($invoice->invoice_type == 'Addon')
                                                            {{$invoice->pricing_period}} months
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
                                                                    {{'/'.$value->unit.' Emails'}}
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
                                                        £{{$invoice->pricing_period * $value->num_of_user * $value->unit_price}}
                                                    </td>
                                                </tr>
                                                @endforeach
                                                <tr>
                                                    <th colspan="4" style="text-align: right !important;" class="text-bold total_text">GRAND TOTAL</th>
                                                    <th style="text-align: right !important;" class="text-bold total_text">£{{$invoice->net_total}}</th>
                                                </tr>
                                                <tr class="footer_row">
                                                    <th colspan="4" style="text-align: right !important;">Discount (-)</th>
                                                    <th style="text-align: right !important;">£{{$invoice->discount}}</th>
                                                </tr>
                                                <tr class="footer_row">
                                                    <th colspan="4" style="text-align: right !important;">Vat @if($invoice->vat_amount > 0)20% (+) @endif</th>
                                                    <th style="text-align: right !important;">£{{round($invoice->vat_amount)}}</th>
                                                </tr>
                                                <tr>
                                                    <th colspan="4" style="text-align: right !important;" class="text-bold total_text">PAYABLE AMOUNT</th>
                                                    <th style="text-align: right !important;" class="text-bold total_text">£{{round($invoice->grand_total)}}</th>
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
                                                <div class="inner_div" style="float: left;">
                                                    <div class="title">
                                                        Paying through Bank Transfer
                                                    </div>  
                                                    <div class="info">
                                                        You can make the payment through online Bank Transfer. <br>
                                                        <div class="pay_meth_icons">
                                                            <img src="{{ asset('assets/img/pay_meth_bank_transfer.png') }}" class="img-fluid" alt="Bank Transfer">
                                                        </div>

                                                        <table class="table info_table mt-3">
                                                            <thead>
                                                                
                                                                <tr>
                                                                    <td class="td_one">Account Name</td>
                                                                    <td class="td_two">:</td>
                                                                    <td class="td_three">{{$bank_info->account_name}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="td_one">Bank Name</td>
                                                                    <td class="td_two">:</td>
                                                                    <td class="td_three">{{$bank_info->bank_name}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="td_one">Sort Code</td>
                                                                    <td class="td_two">:</td>
                                                                    <td class="td_three">{{$bank_info->sort_code}}</td>
                                                                </tr>
                                                                
                                                                <tr>
                                                                    <td class="td_one">Account No</td>
                                                                    <td class="td_two">:</td>
                                                                    <td class="td_three">{{$bank_info->account_no}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="td_one">IBAN</td>
                                                                    <td class="td_two">:</td>
                                                                    <td class="td_three">{{$bank_info->iban}}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="td_one">Swift</td>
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
                                                <div class="inner_div" style="float: right;">
                                                    <div class="title" style="padding-left: 15px !important;">
                                                        Online Payment
                                                    </div>
                                                    <div class="info" style="padding-left: 15px !important;">
                                                        You can also make the payment through our online Billing Portal.
                                                        <div class="pay_meth_icons">
                                                            <img src="{{ asset('assets/img/pay_meth_paypal.jpg') }}" class="img-fluid" style="margin-top: 10px !important;" alt="Paypal">
                                                            <img src="{{ asset('assets/img/pay_meth_amex.png') }}" class="img-fluid" style="margin-top: 10px !important;" alt="Amex">
                                                            <img src="{{ asset('assets/img/pay_meth_master.png') }}" class="img-fluid" style="margin-top: 10px !important;" alt="Master Card">
                                                            <img src="{{ asset('assets/img/pay_meth_visa.png') }}" class="img-fluid" style="margin-top: 10px !important;" alt="Visa Card">
                                                        </div>
                                                        <p class="mt-3 mb-0">Link: https://samscrm.co.uk/billing</p>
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
        </div>
    </body>
</html>