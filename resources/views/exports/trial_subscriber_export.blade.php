<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Trial Subscriber</title>
    </head>
    <body>
        <div class="print_body">
            <div class="container-fluid px-0">
                <div class="list_tbl_back mb-3">
                    <table class="table table-bordered list_table">
                        <thead>
                            <tr> 
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Company Name</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Contact Name</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Email Address</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Phone Number</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Country</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">City</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Start Date</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Status</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Package</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Office</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Total User</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Active User</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Paid Amount</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Destination</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Exp Date</th>
                            </tr>
                        </thead> 
                        <tbody>
                            @if(count($listData) > 0)
                                @foreach($listData as $item)
                                    <tr>
                                        <td>{{$item['company_name']}}</td>
                                        <td>{{$item['contact_name']}}</td>
                                        <td>{{$item['contact_email']}}</td>
                                        <td>{{$item['contact_phone']}}</td>
                                        <td>{{$item['country']}}</td>
                                        <td>{{$item['city']}}</td>
                                        <td>{{$item['start_date']}}</td>
                                        <td>{{$item['status']}}</td>
                                        <td>{{$item['package']}}</td>
                                        <td>{{$item['tot_office']}}</td>
                                        <td>{{$item['tot_user']}}</td>
                                        <td>{{$item['tot_active_user']}}</td>
                                        <td>{{$item['paid_amount']}}</td>
                                        <td>{{$item['tot_destination']}}</td>
                                        <td>{{$item['expired_date']}}</td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </body>
</html>
