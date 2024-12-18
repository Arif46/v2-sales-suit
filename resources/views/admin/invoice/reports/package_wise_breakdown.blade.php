<div class="col-md-12">
    <div class="row">
        <div class="col-md-9">
            <div class="table-responsive" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <thead>
                        <tr>
                            <th colspan="14" class="text-center tbl_header_top"><span class="sams_title">Total CRM Sales</span></th>
                        </tr> 
                        <tr>  
                            <th>Month</th>
                            <th class="text-center">Jan</th>
                            <th class="text-center">Feb</th>
                            <th class="text-center">Mar</th>
                            <th class="text-center">Apr</th>
                            <th class="text-center">May</th>
                            <th class="text-center">Jun</th>
                            <th class="text-center">Jul</th>
                            <th class="text-center">Aug</th>
                            <th class="text-center">Sept</th>
                            <th class="text-center">Oct</th>
                            <th class="text-center">Nov</th>
                            <th class="text-center">Dec</th>
                            <th class="text-center">Total</th> 
                        </tr> 
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-weight-bold">Subscriber Number</td>
                            <td class="text-center">
                                 @if(array_key_exists(1, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[1]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center">
                                 @if(array_key_exists(2, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[2]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center">
                                 @if(array_key_exists(3, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[3]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center">
                                 @if(array_key_exists(4, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[4]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center">
                                 @if(array_key_exists(5, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[5]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center">
                                 @if(array_key_exists(6, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[6]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center">
                                 @if(array_key_exists(7, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[7]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center">
                                 @if(array_key_exists(8, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[8]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center">
                                 @if(array_key_exists(9, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[9]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center">
                                 @if(array_key_exists(10, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[10]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center">
                                 @if(array_key_exists(11, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[11]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center">
                                 @if(array_key_exists(12, $all_month_wise_paid_ary))
                                    {{$all_month_wise_paid_ary[12]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td class="text-center" style="font-weight: 600; text-decoration: underline;">
                                {{array_sum($all_month_wise_paid_ary)}}
                            </td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold">Sales</td>
                            <td>
                                 @if(array_key_exists(1, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[1]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td>
                                 @if(array_key_exists(2, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[2]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td>
                                 @if(array_key_exists(3, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[3]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td>
                                 @if(array_key_exists(4, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[4]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td>
                                 @if(array_key_exists(5, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[5]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td>
                                 @if(array_key_exists(6, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[6]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td>
                                 @if(array_key_exists(7, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[7]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td>
                                 @if(array_key_exists(8, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[8]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td>
                                 @if(array_key_exists(9, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[9]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td>
                                 @if(array_key_exists(10, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[10]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td>
                                 @if(array_key_exists(11, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[11]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td>
                                 @if(array_key_exists(12, $all_month_wise_paid_amount_ary))
                                    {{$all_month_wise_paid_amount_ary[12]}}
                                 @else
                                    
                                 @endif
                            </td>
                            <td style="font-weight: 600; text-decoration: underline;">
                                {{array_sum($all_month_wise_paid_amount_ary)}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-md-3">
            <div class="table-responsive" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <tbody>
                        <tr>
                            <th colspan="2" class="text-center tbl_header_top"><span class="sams_title">Payment Overview</span></th>
                        </tr> 
                        <tr>
                            <th style="background: #dedbf1;">Total Sales</td>
                            <td class="text-center" style="font-size: 12px;">{{$total_amount}}</th> 
                        </tr>
                        <tr>
                            <th style="background: #dedbf1;">Paid</td>
                            <td class="text-center" style="font-size: 12px;">{{$total_paid_amount}}</th> 
                        </tr>
                        <tr>
                            <th style="background: #dedbf1;">Due</td>
                            <td class="text-center" style="font-size: 12px;">{{$total_due_amount}}</th> 
                        </tr> 
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- <div class="col-md-12 mt-5">
    <div class="row">
        <div class="col-md-9">
            <div class="table-responsive" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <thead>
                        <tr>
                            <th colspan="14" class="text-center tbl_header_top"><span class="sams_title">Monthly Subscriber CRM Sales</span></th>
                        </tr> 
                        <tr>  
                            <th>Month</th>
                            <th class="text-center">Jan</th>
                            <th class="text-center">Feb</th>
                            <th class="text-center">Mar</th>
                            <th class="text-center">Apr</th>
                            <th class="text-center">May</th>
                            <th class="text-center">Jun</th>
                            <th class="text-center">Jul</th>
                            <th class="text-center">Aug</th>
                            <th class="text-center">Sept</th>
                            <th class="text-center">Oct</th>
                            <th class="text-center">Nov</th>
                            <th class="text-center">Dec</th>
                            <th class="text-center">Total</th> 
                        </tr> 
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-weight-bold">Subscriber Number</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td class="font-weight-bold">Sales</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-md-3">
            <div class="table-responsive" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <thead>
                        <tr>
                            <th colspan="2" class="text-center tbl_header_top"><span class="sams_title">Payment Overview</span></th>
                        </tr> 
                        <tr>
                            <th>Total Sales</td>
                            <td class="text-center">1233</th> 
                        </tr>
                        <tr>
                            <th>Paid</td>
                            <td class="text-center">1233</th> 
                        </tr>
                        <tr>
                            <th>Due</td>
                            <td class="text-center">1233</th> 
                        </tr> 
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div> -->