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
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Client Information</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Email</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Phone No</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Office Information</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Package</th>
                                <th style="word-wrap:break-word;width: 45; font-weight:bold">Expire Date</th>
                            </tr>
                        </thead> 

                        <tbody>
                            @if(count($listData) > 0)
                                @foreach($listData as $k => $item)
                                    <tr>
                                        <td style="word-wrap:break-word;width: 45">
                                            {{$item['company_info']}}
                                            @if(!empty($item['setup_status']))
                                            <br>
                                            {{$item['setup_status']}}
                                            @endif
                                            @if(!empty($item['has_training']))
                                            <br>
                                            {{$item['has_training']}}
                                            @endif
                                            @if(!empty($item['city']))
                                            <br>
                                            {{$item['city']}}
                                            @endif
                                            @if(!empty($item['created_at']))
                                            <br>
                                            {{$item['created_at']}}
                                            @endif
                                            @if(!empty($item['payment_status']))
                                            <br>
                                            {{$item['payment_status']}}
                                            @endif
                                        </td>
                                        <td style="word-wrap:break-word;width: 45">
                                            {{$item['email']}}

                                        </td>
                                        <td style="word-wrap:break-word;width: 45">
                                            {{$item['phone_no']}}
                                        </td>

                                        <td style="word-wrap:break-word;width: 45">
                                            Office: {{$item['total_office']}}
                                            <br>
                                            Total User: {{$item['total_user']}}
                                            <br>
                                            Destination: {{$item['total_market_country']}}
                                        </td>

                                        <td style="word-wrap:break-word;width: 45">
                                            {{$item['package']}}
                                        </td>
                                        <td style="word-wrap:break-word;width: 45">
                                            {{$item['expired_date']}}
                                        </td>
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