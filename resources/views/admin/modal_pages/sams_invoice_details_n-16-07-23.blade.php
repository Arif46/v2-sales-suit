@extends('admin.modal_pages.base')
@section('main')

<link rel="stylesheet" href="{{ asset('/assets/custom/css/invoice_print.css') }}">

<div class="box-white" id="print-section">
    <div class="container-fluid px-0" id="edit_invoice_billing_section">

        <div class="box-white mt-2">
            <div class="invoice_body btn_group">
                <div class="btn-group">
                  {{-- <a href="javascript:void()" class="btn"><i class="fa fa-edit mr-1"></i>Edit</a>
                  <button id="print_button" class="btn"><i class="fa fa-print mr-1"></i>Save as PDF</button> --}}
                  {{--data-link="{{ route('admin.modal-get', ['name'=>'create_billing_invoice', 'invoice_id'=>$invoice->id]) }}"--}}
                  <button class="light_btn" id="edit_invoice_btn">
                    <i class="fa fa-pencil mr-1"></i>
                    Edit
                  </button>
                  <a class="light_btn ml-2" href="{{route('admin.invoice.pdf-download', ['invoice_id'=>$invoice->id])}}">
                    <i class="fa fa-file-pdf-o mr-1"></i>
                    Download as PDF
                  </a>
                </div>
                
            </div>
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
                            <div class="col-md-2 text-right">
                                <div class="inv_no">
                                    <div class="text">Invoice</div>
                                    <div class="number">#{{$invoice->invoice_no}}</div>
                                </div>
                                {{-- <table class="table info_table">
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
                                </table> --}}
                            </div>
                            <div class="col-md-12">
                                <strong class="university_name">
                                    From @if($invoice->start_date){{date("F j, Y", strtotime($invoice->start_date))}}@else -- @endif to @if($invoice->end_date){{date("F j, Y", strtotime($invoice->end_date))}}@else -- @endif
                                </strong>
                               
                                <table class="table color_table" id="export_csv">
                                    <thead>
                                        <tr>
                                            <th>Particular</th>
                                            <th>
                                                @if($invoice->package->package_type!='Spacial')
                                                    Quantity
                                                @endif
                                            </th>
                                            <th>
                                                Pricing Periods
                                            </th>
                                            <th class="text-right">
                                                @if($invoice->package->package_type!='Spacial')
                                                    Unit Price
                                                @endif
                                            </th>
                                            <th class="text-right">Total</th>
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
                                            <td class="text-right">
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
                                            <td class="text-right">
                                                £{{($invoice->pricing_period * $value->num_of_user * $value->unit_price)}}
                                            </td>
                                        </tr>
                                        @endforeach
                                        <tr>
                                            <th colspan="4" class="text-right text-bold total_text">GRAND TOTAL</th>
                                            <th class="text-right text-bold total_text">£{{$invoice->net_total}}</th>
                                        </tr>
                                        <tr class="footer_row">
                                            <th colspan="4" class="text-right">Discount (-)</th>
                                            <th class="text-right">£{{$invoice->discount}}</th>
                                        </tr>
                                        <tr class="footer_row">
                                            <th colspan="4" class="text-right" >Vat @if($invoice->vat_amount>0) 20% (+) @endif</th>
                                            <th class="text-right">£{{round($invoice->vat_amount)}}</th>
                                        </tr>
                                        <tr>
                                            <th colspan="4" class="text-right text-bold total_text">PAYABLE AMOUNT</th>
                                            <th class="text-right text-bold total_text">£{{round($invoice->grand_total)}}</th>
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
                                        <div class="inner_div">
                                            <div class="title">
                                                {{-- <div class="circle_box">&nbsp;</div> --}}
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

                                                {{-- <span class="bank_name">Dubai Islamic Bank</span> <br>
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
                                                </dl> --}}
                                            </div>
                                            
                                        </div>
                                        <div class="inner_div">
                                            <div class="title">
                                                {{-- <div class="circle_box">&nbsp;</div> --}}
                                                Online Payment
                                            </div>
                                            <div class="info">
                                                You can also make the payment through our online Billing Portal.
                                                <div class="pay_meth_icons">
                                                    <img src="{{ asset('assets/img/pay_meth_paypal.jpg') }}" class="img-fluid" alt="Paypal">
                                                    <img src="{{ asset('assets/img/pay_meth_amex.png') }}" class="img-fluid" alt="Amex">
                                                    <img src="{{ asset('assets/img/pay_meth_master.png') }}" class="img-fluid" alt="Master Card">
                                                    <img src="{{ asset('assets/img/pay_meth_visa.png') }}" class="img-fluid" alt="Visa Card">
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


<script>
$(function(){

	$('#modal_page_footer').hide();


});
</script>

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

    

    $('#edit_invoice_btn').on('click', function(){

        var self=$(this);
        // $('#modal_page').modal('hide');
        var url="{{ route('admin.sub-content', ['name'=>'edit_billing_invoice', 'invoice_id'=>$invoice->id]) }}";

        fetch_sub_content(
            '#edit_invoice_billing_section',
            url
        );


    });
});
</script> 
@endsection