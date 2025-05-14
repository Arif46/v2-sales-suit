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
                <div class="list_tbl_back mb-3">
                    {{-- <div class="d-flex mb-2">
                        <tr>
                            <td><span class="badge badge-pill badge-success mr-2">{{$row['month']}}</span></td>
                            <td><span class="badge badge-pill badge-info badge-sm mr-2">Expiring Clients: {{count($row['list'])}}</span></td>
                            <td><span class="badge badge-pill badge-info badge-sm mr-2">Total Expected Renewal Income: £<span id="total_amount{{$key}}">{{$row['total']}}</span></span></td>
                        </tr>
                    </div> --}}
                    <table class="table table-bordered list_table">
                        <thead>
                            <tr>
                                {{-- <th>SL</th> --}}
                                <!-- <th class="text-center" style="width: 5%;">Status</th> -->
                                <th >Month</th>
                                <th>Company Name</th>
                                <th>Contact Name</th>
                                <th >Email Address</th>
                                <th >Phone Number</th>
                                <th >Country </th>
                                <th >City</th>
                                <th >Start Date</th>
                                <th >Status</th>
                                <th >Package</th>
                                <th >Office</th>
                                <th >Total User</th>
                                <th >Active User</th>
                                <th >Paid Amount</th>
                                <th >Destination</th>
                                <th >Exp Date</th>
                            </tr>
                        </thead>

                        @php
                            // Check if all months have total = 0
                            $allEmpty = true;
                            foreach($listData as $row) {
                                if ($row['total'] > 0) {
                                    $allEmpty = false;
                                    break;
                                }
                            }
                        @endphp

                        @foreach($listData as $key => $row)
                        <tbody>
                            @if($allEmpty)
                            <tr>
                                <td class="text-center" colspan="9">
                                    <span class="text-danger">No Subscriber available.</span>
                                </td>
                            </tr>
                            @else
                            {{-- @if(count($row['list']) > 0) --}}
                                {{-- @php
                                    $count = 0;
                                @endphp --}}
                                @foreach($row['list'] as $k => $item)
                                    <tr>
                                        {{-- <td class="text-center">
                                            {{ $count+1 }}
                                        </td> --}}
                                        <td> {{ $row['month'] }} </td>
                                        <td> {{ $item->name }}   </td>
                                      
                                        @php
                                            $director_contacts = '';

                                            if ($item->primary_user?->id) {
                                                $director_contacts = model('AgentInformation')::where(
                                                    'agent_id', $item->primary_user->id
                                                )->first()->contact;
                                            }
                                        @endphp

                                        <td> {{ $item->primary_user?->name }} </td>
                                        <td> {{ $item->primary_user?->email }} </td>
                                        <td> {{ $director_contacts  }} </td>

                                        <td> {{@$item->company_country->name}}   </td>
                                        <td> {{$item->city}}    </td>


                                        <td> {{$item->created_at->format('d M Y')}}   </td>

                                        <td> {{ $item->priority }} </td>

                                        <td>
                                            @php
                                                $trail = 'Trial';
                                                 if($item->is_trial ==1){
                                                    $trail = 'Trial';
                                                }else{
                                                    $trail = cn($item,'package.name'); 
                                                }
                                            @endphp
                                            {{ $trail }}
                                        </td>
                                        <td> {{ count($item->offices) }}   </td>
                                        <td> {{ count($item->agents) }}   </td>
                                        <td> {{ count($item->active_user) }}   </td>
                                       @php
                                           // Get the latest invoice for the company
                                            $latestInvoice = model('SamsInvoice')::where('company_id', $item->id)
                                            ->where('invoice_type','Package')
                                            ->where('payment_status','Paid')
                                            ->OrderBy('id', 'DESC')
                                            ->first();
                                            $paid_amount = 0;
                                            if ($latestInvoice) {
                                                $startDate = $latestInvoice->start_date; // Use the created_at or another date column
                                                if(!empty($startDate)){
                                                    // Get the sum of 'total' from the selected start date
                                                    $paid_amount = model('SamsInvoice')::where('company_id', $item->id)
                                                        ->where('start_date', '>=', \Carbon\Carbon::parse($startDate)->toDateTimeString())
                                                        ->sum('grand_total');
                                                }
                                            }
                                        @endphp
                                        <td> {{ $paid_amount }}</td>
                                        <td> {{ count($item->market_countries ?? []) }}</td>
                                        <td>
                                            {{date('d M Y', strtotime($item->expired_date))}}
                                        </td>
                                    </tr>
                                @endforeach
                            {{-- @elseif(count($row['total']) != 0)
                                <tr>
                                    <td class="text-center" colspan="9">
                                        <span class="text-danger">No Subscriber available.</span>
                                    </td>   
                                </tr>
                            @endif --}}
                            @endif
                            
                        </tbody>
                        @endforeach

                    </table>
                    {{-- {{ $members->appends(request()->all())->links() }} --}}
                    
                </div>
            </div>
        </div>
    </body>
</html>