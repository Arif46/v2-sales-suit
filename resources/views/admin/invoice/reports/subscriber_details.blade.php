<div class="col-md-12">
    <div class="row">
        <div class="col-md-6"></div>
        <div class="col-md-6 mb-2 mt-3"> 
            {{-- <span class="sams_title">Payment Status ({{$year_01}}) (Paid/Due) --}}
            {{-- <span class="sams_title">Year --}}
                <?php 
                    $c_year = date('Y');
                ?>
                <form method="POST" action='{{url("admin/invoice/invoice-report/$page")}}'>
                    <input name="_token" value="{{ csrf_token() }}" type="hidden">
                    <select class="form-control pull-right change_year" name="year" style="width: 80px; margin-top: -29px;">
                        <option @if($year_01 == $c_year) selected="" @endif value="{{$c_year}}">{{$c_year}}</option>
                        <option @if($year_01 == $c_year-1) selected="" @endif value="{{$c_year-1}}">{{$c_year-1}}</option>
                        <option @if($year_01 == $c_year-2) selected="" @endif value="{{$c_year-2}}">{{$c_year-2}}</option>
                    </select>
                </form>
            </span>
        </div>
        <div class="col-md-3"> 
            <div class="table-responsive" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <tbody>
                        <tr>
                            <th colspan="2" class="text-center tbl_header_top"><span class="sams_title">Annual Summary</span></th>
                        </tr> 
                        <tr>
                            <th style="background: #dedbf1;">Total Paid Subscriber</td>
                            <td class="text-center" style="font-size: 12px;">{{$company_wise_ary != NULL ? count($company_wise_ary) : '-'}}</th> 
                        </tr>
                        <tr>
                            <th style="background: #dedbf1;">Total Sales</td>
                            <td class="text-center" style="font-size: 12px;">{{round($current_year_total)}}</th> 
                        </tr> 
                    </thead>
                </table>
            </div>

            <div class="table-responsive mt-4" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <tbody>
                        <tr>
                            <th colspan="2" class="text-center tbl_header_top"><span class="sams_title">Paid Subscriber</span></th>
                        </tr> 
                        <tr>
                            <th style="background: #dedbf1;">Monthly</td>
                            <td class="text-center" style="font-size: 12px;">{{$pricing_period_wise_ary != NULL ? sizeof($pricing_period_wise_ary[1]) : '-'}}</th> 
                        </tr>
                        <tr>
                            <th style="background: #dedbf1;">3m</td>
                            <td class="text-center" style="font-size: 12px;">{{$pricing_period_wise_ary != NULL ? sizeof($pricing_period_wise_ary[3]) : '-'}}</th> 
                        </tr> 
                        <tr>
                            <th style="background: #dedbf1;">6m</td>
                            <td class="text-center" style="font-size: 12px;">{{$pricing_period_wise_ary != NULL ? sizeof($pricing_period_wise_ary[6]) : '-'}}</th> 
                        </tr> 
                        <tr>
                            <th style="background: #dedbf1;">12m</td>
                            <td class="text-center" style="font-size: 12px;">{{$pricing_period_wise_ary != NULL ? sizeof($pricing_period_wise_ary[12]) : '-'}}</th> 
                        </tr> 
                    </thead>
                </table>
            </div>

            <div class="table-responsive mt-4" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <tbody>
                        <tr>
                            <th colspan="2" class="text-center tbl_header_top"><span class="sams_title">Package Summary</span></th>
                        </tr> 
                        <tr>
                            <th style="background: #dedbf1;">Micro</td>
                            <td class="text-center" style="font-size: 12px;">{{empty($package_wise_ary[6]) ? 0 : count($package_wise_ary[6])}}</th> 
                        </tr>
                        <tr>
                            <th style="background: #dedbf1;">Pro</td>
                            <td class="text-center" style="font-size: 12px;">{{empty($package_wise_ary[2]) ? 0 : count($package_wise_ary[2])}}</th> 
                        </tr> 
                        <tr>
                            <th style="background: #dedbf1;">Enterprise</td>
                            <td class="text-center" style="font-size: 12px;">{{empty($package_wise_ary[3]) ? 0 : count($package_wise_ary[3])}}</th> 
                        </tr> 
                    </thead>
                </table>
            </div>
            
        </div>
        <div class="col-md-9">
            {{-- <div class="col-md-12 text-center">
                <h3 class="font-weight-bold">Year - {{$year_01}}</h3>
            </div>  --}}

            <div class="table-responsive" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <thead>
                        <tr>
                            <th colspan="14" class="text-center tbl_header_top"><span class="sams_title">New Subscriber</span></th>
                        </tr> 
                        <tr>  
                            <th>Sl.</th>
                            <th>Category</th>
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
                        </tr> 
                    </thead>
                    <tbody>
                        @php 
                        $packages=[6,3,2];
                        $total_month_paid[]=0;
                        $total_month_due[]=0;
                
                        @endphp 
                        @foreach($packages as $key=>$package)
                        <tr>
                            <td>{{$key+1}}</td>

                            <td>
                                @if($package==6)
                                    {{'Micro'}}
                                @endif
                                @if($package==3)
                                    {{'Enterprise'}}
                                @endif
                                @if($package==2)
                                    {{'Pro'}}
                                @endif
                               
                            </td>

                            @for($i=1; $i<13; $i++)
                            <td>
                                <?php 
                                    $monthly_new_paid=0; 
                                    $monthly_new_due=0; 
                                ?>
                                @if(@$month_wise_new_paid_ary[$package][$i] || @$month_wise_new_due_ary[$package][$i])
                                
                                    @if(array_key_exists($package, $month_wise_new_paid_ary)) 
                                        @if(array_key_exists($i, $month_wise_new_paid_ary[$package]))
                                        <a href="{{url('admin/invoice/invoice-report/yearly-subscriber-details-list')}}/{{$year_01}}/{{$i}}/{{$package}}/{{$paid_payment_status}}/{{$paid_payment_term}}/{{'new-subscriber'}}" target="_blank">
                                            {{$month_wise_new_paid_ary[$package][$i]}}
                                            <?php $monthly_new_paid += $month_wise_new_paid_ary[$package][$i]; ?>
                                        </a>
                                        @else
                                            0
                                        @endif
                                      
                                       
                                    @else
                                        0
                                    @endif
                                     /
                                    @if(array_key_exists($package, $month_wise_new_due_ary))
                                        @if(array_key_exists($i, $month_wise_new_due_ary[$package]))
                                        <a href="{{url('admin/invoice/invoice-report/yearly-subscriber-details-list')}}/{{$year_01}}/{{$i}}/{{$package}}/{{$due_payment_status}}/{{$due_payment_term}}/{{'new-subscriber'}}" target="_blank">
                                            {{$month_wise_new_due_ary[$package][$i]}}
                                            <?php $monthly_new_due += $month_wise_new_due_ary[$package][$i]; ?>
                                        </a>
                                        @else
                                            0
                                        @endif
                                    @else
                                        0
                                    @endif
                                     
                                @endif
                                @php
                                    $total_month_paid[$i] += $month_wise_new_paid_ary[$package][$i];
                                    $total_month_due[$i] += $month_wise_new_due_ary[$package][$i]; 
                                @endphp
                            </td>
                            @endfor
                         
                        </tr>
                    
                       @endforeach

                       <tr>
                        <th colspan="2">
                            Total
                        </th>

                        @for($j=1; $j<13; $j++)
                        <td> 
                            @if($total_month_paid[$j] > 0 || $total_month_due[$j] > 0)
                                {{$total_month_paid[$j]}} / {{$total_month_due[$j]}}
                            @endif
                        </td>
                        
                        @endfor
                        
                    </tr> 
                    </tbody>
                </table>
            </div>

            <div class="table-responsive mt-4" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <thead>
                        {{-- <tr>
                            <th colspan="14" class="text-center tbl_header_top">
                                <span class="sams_title">Payment Status ({{$year_01}}) (Paid/Due)
                                   
                                    <form method="POST" action='{{url("admin/invoice/invoice-report/$page")}}'>
                                        <input name="_token" value="{{ csrf_token() }}" type="hidden">
                                        <select class="form-control pull-right change_year" name="year" style="width: 80px; margin-top: -29px;">
                                            <option @if($year_01 == $c_year) selected="" @endif value="{{$c_year}}">{{$c_year}}</option>
                                            <option @if($year_01 == $c_year-1) selected="" @endif value="{{$c_year-1}}">{{$c_year-1}}</option>
                                            <option @if($year_01 == $c_year-2) selected="" @endif value="{{$c_year-2}}">{{$c_year-2}}</option>
                                        </select>
                                    </form>
                                </span>
                            </th>
                        </tr>  --}}
                        <tr>
                            <th colspan="14" class="text-center tbl_header_top"><span class="sams_title">Payment Status ({{$year_01}}) (Paid/Due)</span></th>
                        </tr>
                        <tr>  
                            <th>Sl.</th>
                            <th>Category</th>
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
                        </tr> 
                    </thead>

                    <tbody>
                        @php 
                            $pricing_period=[1,3,6,12];
                        @endphp 
                         @foreach($pricing_period as $key=>$period)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>
                                @if($period==1)
                                  Monthly Invoice (m)
                                @endif
                                @if($period==3)
                                  Quaterly Invoice (3m)
                                @endif

                                @if($period==6)
                                    Half Yearly Invoice (6m)
                                @endif

                                @if($period==12)
                                    Annual Invoice (12m)
                                @endif
                            
                             </td>
                             @for($i=1; $i<13; $i++)
                            <td>
                                @if(@$month_wise_paid_ary[$period][$i] || @$month_wise_due_ary[$period][$i])
                                    @if(array_key_exists($period, $month_wise_paid_ary))
                                        @if(array_key_exists($i, $month_wise_paid_ary[$period]))
                                        <a href="{{url('admin/invoice/invoice-report/yearly-subscriber-details-list')}}/{{$year_01}}/{{$i}}/{{$period}}/{{$monthly_paid_payment_status}}/{{$monthly_paid_payment_term}}/{{'package-summery'}}" target="_blank">
                                            {{$month_wise_paid_ary[$period][$i]}}
                                        </a>
                                        @else
                                            0
                                        @endif
                                    @else
                                        0
                                    @endif/
                                    @if(array_key_exists($period, $month_wise_due_ary))
                                        @if(array_key_exists($i, $month_wise_due_ary[$period]))
                                        <a href="{{url('admin/invoice/invoice-report/yearly-subscriber-details-list')}}/{{$year_01}}/{{$i}}/{{$period}}/{{$monthly_due_payment_status}}/{{$monthly_due_payment_term}}/{{'package-summery'}}" target="_blank">
                                            {{$month_wise_due_ary[$period][$i]}}
                                        </a>
                                        @else
                                            0
                                        @endif
                                    @else
                                        0
                                    @endif
                                @endif
                            </td>
                            @endfor 
                        </tr>
                        @endforeach
                        
                    </tbody>
                </table>
            </div>

            <div class="table-responsive mt-4" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <thead>
                        <tr>
                            <th colspan="14" class="text-center tbl_header_top"><span class="sams_title">Expired/Renewed Subscriber</span></th>
                        </tr> 
                        <tr>  
                            <th>Sl.</th>
                            <th>Category</th>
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
                        </tr> 
                    </thead>
                    <tbody>
                        @php 
                        $packages=[6,3,2];
                        $total_renew_paid[]=0;
                        $total_renew_due[]=0; 
                        @endphp 
                         @foreach($packages as $key=>$package)
                        <tr>
                            <td>{{$key+1}}</td>

                            <td>
                                @if($package==6)
                                    {{'Micro'}}
                                @endif
                                @if($package==3)
                                    {{'Enterprise'}}
                                @endif
                                @if($package==2)
                                    {{'Pro'}}
                                @endif
                               
                            </td>
                            @for($i=1; $i<13; $i++)
                            <td>
                                <?php 
                                    $renew_paid=0; 
                                    $renew_due=0; 
                                ?>
                                @if(@$month_wise_renew_paid_ary[$package][$i] || @$month_wise_renew_due_ary[$package][$i])
                                    @if(array_key_exists($package, $month_wise_renew_paid_ary))
                                        @if(array_key_exists($i, $month_wise_renew_paid_ary[$package]))
                                        <a href="{{url('admin/invoice/invoice-report/yearly-subscriber-details-list')}}/{{$year_01}}/{{$i}}/{{$package}}/{{$renew_paid_payment_status}}/{{$renew_paid_payment_term}}/{{'expired-renewed'}}" target="_blank">
                                            {{$month_wise_renew_paid_ary[$package][$i]}}
                                            <?php $renew_paid += $month_wise_renew_paid_ary[$package][$i]; ?>
                                        </a>
                                        @else
                                            0
                                        @endif
                                    @else
                                        0
                                    @endif/
                                    @if(array_key_exists($package, $month_wise_renew_due_ary))
                                        @if(array_key_exists($i, $month_wise_renew_due_ary[$package]))
                                        <a href="{{url('admin/invoice/invoice-report/yearly-subscriber-details-list')}}/{{$year_01}}/{{$i}}/{{$package}}/{{$renew_due_payment_status}}/{{$renew_due_payment_term}}/{{'expired-renewed'}}" target="_blank">
                                            {{$month_wise_renew_due_ary[$package][$i]}}
                                            <?php $renew_due += $month_wise_renew_due_ary[$package][$i]; ?>
                                        </a>
                                        @else
                                            0
                                        @endif
                                    @else
                                        0
                                    @endif
                                @endif

                                @php
                                    $total_renew_paid[$i] += $month_wise_renew_paid_ary[$package][$i];
                                    $total_renew_due[$i] += $month_wise_renew_due_ary[$package][$i]; 
                                @endphp 
                            </td>
                            @endfor
                        </tr>
                        @endforeach 
                        <tr>
                            <th colspan="2">
                                Total
                            </th>
    
                            @for($j=1; $j<13; $j++)
                            <td> 
                                @if($total_renew_paid[$j] > 0 || $total_renew_due[$j] > 0)
                                {{$total_renew_paid[$j]}} / {{$total_renew_due[$j]}}
                                @endif
                            </td> 
                            @endfor 
                        </tr>   
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(".change_year").change(function() {
         this.form.submit();
    });
</script>
