<style>
    .bg-secondary {
        background-color: #dedbf1!important;
        color: #272727 !important;
    }
</style>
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
         
        <div class="col-md-12"> 
            <div class="table-responsive" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <thead>
                        <tr>
                            <th colspan="14" class="text-center tbl_header_top"><span class="sams_title">Subscriber Report</span></th>
                        </tr> 
                        <tr>   
                            <th>Payment Term</th>
                            @foreach($months as $key=>$month)
                            <th class="text-center">{{ $month }}</th>
                            @endforeach
                            <th class="text-center">
                                Total
                            </th> 
                        </tr> 
                    </thead>
                    <tbody>

                        @foreach($subs_types as $s => $row)
                        <tr>
                            <td>
                                {{ $row['label'] }}
                                @if((count($subs_types)-1) == $s)
                                    <span style="background: #ddd;padding: 2px 6px;border-radius: 9px;font-size: 10px;" title="Summation of Renewed and New Subscriber" class="ml-1 tooltips">
                                        <i class="fa fa-info"></i>
                                    </span>
                                @endif
                            </td>
                            @foreach($row['months'] as $key=>$month)
                            <td class="text-center"> 
                               
                                @if($row['type']!='column_total') 
                                <a href="{{url('admin/invoice/invoice-report/subscriber-summery-details')}}/{{$year_01}}/{{$key}}/{{$row['type']}}" target="_blank">{{ $month }}</a>  
                                @else  
                                 {{$month}}
                                @endif 
                                                             
                            </td>
                            @endforeach
                            <td class="text-center"> 
                                {{ $row['total'] }} 
                            </td>
                        </tr>
                        @endforeach 
                    </tbody>
                </table>
            </div>

           {{--New--}}
            {{-- <div class="table-responsive mt-4" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
                <table class="table table-bordered list_table" id="tbl_header">
                    <thead>
                        
                        <tr>
                            <th colspan="2" class="text-center tbl_header_top">
                                <form method="POST" action='{{url("admin/invoice/invoice-report/$page")}}'>
                                    <input name="_token" value="{{ csrf_token() }}" type="hidden">
                                    <input name="year_01" value="{{$year_01}}" type="hidden">
                                <div class="pretty p-default">
                                    <input type="checkbox" class="package_type" name="package_type" value="1" @if($package_type==1) checked @endif/>
                                    <div class="state p-primary">
                                        <label style="font-weight: bold;">Exclude Micro</label>
                                    </div>
                                </div> 
                                </form>
                            </th>
                            <th colspan="12" class="text-center tbl_header_top"><span class="sams_title">Paid User Report ({{$year_01}})</span></th>
                        </tr>
                        <tr>   
                            <th></th>
                            @foreach($months as $month)
                            <th class="text-center">{{$month}}</th> 
                            @endforeach
                            <th>Total</th>
                        </tr> 
                    </thead>

                    <tbody>
                        
                        @foreach($paid_user_type as $row)
                        <tr> 
                            <td>{{$row['label']}} </td>
                            @foreach($row['months'] as $key=>$month)
                            <td>
                                @if($row['type']!='column_total' && $row['type']!='avarage') 
                                <a href="{{url('admin/invoice/invoice-report/user-summery-details')}}/{{$year_01}}/{{$key}}/{{$row['type']}}/{{$package_id}}" target="_blank">{{ $month }}</a> 
                                @else  
                                    {{$month}}
                                @endif 
                            </td>
                            @endforeach 
                            <td>{{$row['total']}}</td> 
                        </tr>
                        @endforeach  
                    </tbody>
                </table>
            </div> --}}


        <div class="table-responsive mt-4" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
            <table class="table table-bordered list_table" id="tbl_header">
                <thead>
                    <tr>
                        <th colspan="14" class="text-center tbl_header_top">
                            <span style="margin-left: 25%;" class="sams_title">Yearly Breakdown</span>
                            <span class="float-right">
                                <!-- <a class="hand" href="{{ route('admin.invoice.invoice-report',[
                                'page'=>'summary',
                                'status'=>1]) }}" style="border-bottom: none !important;">
                            </a> -->
                                <span class="sams_title mr-2 hand">
                                    <input type="radio" id="payment_term" class="hand" name="status" @if($status==1) checked @endif data-url="{{route('admin.invoice.invoice-report',[
                                        'page'=>'summary',
                                        'status'=>1])}}">
                                    New
                                </span>
                                <!-- <a class="hand" href="{{ route('admin.invoice.invoice-report',[
                                    'page'=>'summary',
                                    'status'=>2]) }}" style="border-bottom: none !important;">
                                </a> -->
                                <span class="sams_title mr-2 hand">
                                    <input type="radio" id="payment_term" class="hand" name="status" @if($status==2) checked @endif data-url="{{route('admin.invoice.invoice-report',[
                                'page'=>'summary',
                                'status'=>2])}}">
                                    Renew
                                </span>
                                <!-- <a class="hand" href="{{ route('admin.invoice.invoice-report',[
                                    'page'=>'summary',
                                    'status'=>3]) }}" style="border-bottom: none !important;">
                                </a> -->
                                <span class="sams_title hand">
                                    <input type="radio" id="payment_term" class="hand" name="status" @if($status==3) checked @endif data-url="{{route('admin.invoice.invoice-report',[
                                'page'=>'summary',
                                'status'=>3])}}">
                                    Non Renew
                                </span>
                            </span>
                        </th>
                    </tr> 
                    <tr>  
                         
                        <th></th>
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
                        <th class="text-center" width="6%">Nov</th>
                        <th class="text-center" width="6%">Dec</th> 
                        <th class="text-center">Total</th> 
                    </tr> 
                </thead>
                <tbody>
                    
                     @foreach($data_summary as $key=>$row)
                    <tr> 
                        <td>{{$row['year']}}</td>  
                        @foreach($row['months'] as $key=>$month)
                        <td width="6%" class="text-center">
                            @if($month['users'] > 0)
                            <span class="hand" data-toggle="tooltip" title="Users">
                                <a href="{{url('admin/invoice/invoice-report/yearly-user-details')}}/{{$row['year']}}/{{$key}}" target="_blank">{{ $month['users'] }}</a>
                            </span>
                            @endif
                            @if($month['subscriber'] > 0)
                            <br>
                            <span class="hand" data-toggle="tooltip" title="Subscriber">
                                <a href="{{url('admin/invoice/invoice-report/summary-subscriber-details')}}/{{$row['year']}}/{{$key}}" target="_blank">{{ $month['subscriber'] }}</a>
                            </span> 
                            @endif

                            @if($month['avg'] > 0)
                            <br>
                            <span class="hand" data-toggle="tooltip" title="Average">
                               {{ $month['avg'] }}
                            </span> 
                            @endif

                        </td>
                       
                        @endforeach  
                        <td class="text-center">
                            @if($row['total_user'] > 0)
                            <span class="hand badge bg-secondary" data-toggle="tooltip" title="Users">{{ $row['total_user'] }}</span> 
                            @endif
                            @if($row['total_subscriber'] > 0)
                            <br>
                            <span class="hand badge bg-secondary" data-toggle="tooltip" title="Subscriber">
                            {{ $row['total_subscriber'] }}
                            </span>
                            @endif
                            @if($row['avg_total'] > 0)
                            <br>
                            <span class="hand badge bg-secondary" data-toggle="tooltip" title="Average">
                               {{ $row['avg_total'] }}
                            </span>
                            @endif
                        </td>                 
                    </tr>
                    @endforeach 

                    @if(count($monthly_total) > 0)

                    <tr>
                        <td>
                            Monthly Total
                        </td>
                        @foreach($monthly_total as $key => $row)
                        @if($key < 12)
                            <td width="6%" class="text-center">
                            @if($row['users'] > 0)
                            <span class="hand" data-toggle="tooltip" title="Users">
                                <a href="#" target="_blank">{{ $row['users'] }}</a>
                            </span>
                            @endif

                            @if($row['subscriber'] > 0)
                            <br>
                            <span class="hand" data-toggle="tooltip" title="Subscriber">
                                <a href="#" target="_blank">{{ $row['subscriber'] }}</a>
                            </span>
                            @endif

                            @if($row['avg'] > 0)
                            <br>
                            <span class="hand" data-toggle="tooltip" title="Average">
                                {{ $row['avg'] }}
                            </span>
                            @endif

                            </td>
                            @else
                            <td class="text-center">
                                @if($row['users'] > 0)
                                <span class="hand badge bg-secondary" data-toggle="tooltip" title="Users">{{ $row['users'] }}</span>
                                @endif

                                @if($row['subscriber'] > 0)
                                <br>
                                <span class="hand badge bg-secondary" data-toggle="tooltip" title="Subscriber">
                                    {{ $row['subscriber'] }}
                                </span>
                                @endif

                                @if($row['avg'] > 0)
                                <br>
                                <span class="hand badge bg-secondary" data-toggle="tooltip" title="Average">
                                    {{ $row['avg'] }}
                                </span>
                                @endif

                            </td>
                            @endif
                            @endforeach

                    </tr>

                    @endif
                     
                </tbody>
            </table>
        </div>

        <div class="table-responsive mt-4" style="padding: 10px; border-radius: 4px; background: rgb(255, 255, 255);">
            <div id="summ_graph"></div>
        </div> 
        <div class="card mt-4">
            <div class="card-header">
                <span class="float-right d-flex">
                    Exclude Lost Subscriber
                    <input type="checkbox" id="toggle_data" class="ml-2"/>
                </span>
            </div>
            <div class="card-body">
                <div class="table-responsive mt-2">
                    <div id="monthly_user"></div>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script type="text/javascript">
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();  

        let options = {
        //     series: [{
        //         name: "2022",
        //         data: [4,80,55,20,6,5,3,21,434,45,22,76],
        //     },{
        //         name: "2023",
        //         data: [1,90,34,65,8,9,55,22,9,6,3,11],
        //     }
            
        //    ],
            series: @json($yearly_comparison_data),
            chart: {
            height: 350,
            type: 'line',
            zoom: {
                enabled: false
            }
            },
            colors: ['#afafaf', '#a08fb5', '#2e1153'],
            dataLabels: {
            enabled: true
            },
            stroke: {
                curve: 'smooth',
                width:[3,3,3]
            },
            title: {
                text: 'Yearly Subscriber Comparison',
                align: 'left',
                offsetY: -6,
                floating: false,
                style: {
                    fontSize: '13px',
                    color: 'rgb(134, 142, 150)',
                    fontWeight: '300'
                },
            },
            grid: {
                row: {
                    colors: ['#f3f3f3', 'transparent'],
                    opacity: 0.5
                },
            },
            xaxis: {
                categories:  ['Jan','Feb','Mar','Apr', 'May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'
            ],
            }
        };

        let chart = new ApexCharts(document.querySelector('#summ_graph'), options);
        chart.render();
    });
</script>

<script type="text/javascript">
    $(".change_year").change(function() {
         this.form.submit();
    });
    $(".package_type").change(function() {
         this.form.submit();
    });

    let xValues = [];
    let year = new Date().getFullYear();
    let currentMonth = (new Date().getMonth() + 1).toString().padStart(2, '0');

    let lastTwoYearsStrings = [
        `${year - 2}-12`,
        `${year - 1}-12`,  
    ];
    for (let index = 1; index < 37; index++) {
        if (index < 13) {
            if (index < 10) xValues.push((year - 2) + '-0' + index);
            else xValues.push((year - 2) + '-' + index);
        } else if (index < 25) {
            if (index < 20) xValues.push((year - 1) + '-0' + (index - 12));
            else xValues.push((year - 1) + '-' + (index - 12));
        } else if (index < 37) {
            if (index < 30) xValues.push(year + '-0' + (index - 24));
            else xValues.push(year + '-' + (index - 24));
        }

    }
    
    let showingFakeData = true;

    let options = {
        series: [{
                name: "Total User",
                data: @json($fake_total_agents),
            }, {
                name: "Active User",
                data: @json($fake_active_agents),
            }

        ],
        // series: @json($monthly_users),
        chart: {
            height: 450,
            type: 'line',
            zoom: {
                enabled: false
            }
        },
        annotations: {
              xaxis: [{
                x: lastTwoYearsStrings[1],
                borderColor: '#4d346d',
                label: {
                  borderColor: '#4d346d',
                  style: {
                    color: '#fff',
                    background: '#4d346d',
                  },
                  text: `End of ${year - 1}` ,
                }
              },
              {
                x: lastTwoYearsStrings[0],
                borderColor: '#4d346d',
                label: {
                  borderColor: '#4d346d',
                  style: {
                    color: '#fff',
                    background: '#4d346d',
                  },
                  text: `End of ${year - 2}`,
                }
              }],
            },
        
        colors: ['#B0D135', '#a08fb5', '#2e1153'],
        dataLabels: {
            enabled: true
        },
        stroke: {
            curve: 'smooth',
            width: [3, 3]
        },
        // markers: {
        //     size: 5,
        //     hover: {
        //         size: 7
        //     }
        // },
        title: {
            text: 'User Monthly Records',
            align: 'left',
            offsetY: -6,
            floating: false,
            style: {
                fontSize: '13px',
                color: 'rgb(134, 142, 150)',
                fontWeight: '300'
            },
        },
        grid: {
            row: {
                colors: ['#f3f3f3', 'transparent'],
                opacity: 0.5
            },
        },
        xaxis: {
            categories: xValues,
        }
    };

    let chart = new ApexCharts(document.querySelector('#monthly_user'), options);
    

    chart.render();
    
    $("#toggle_data").click(function() {
    if (showingFakeData) {
        
        chart.updateSeries([{
            name: "Total User",
            data: @json($total_agents),  
        }, {
            name: "Lost User",
            data: @json($lost_agents),  
        }]);
        // $("#show_real_data").text("Show Fake Data")
    } else {

        chart.updateSeries([{
            name: "Total User",
            data: @json($fake_total_agents),  
        }, {
            name: "Active User",
            data: @json($fake_active_agents),  
        }]);
        // $("#show_real_data").text("Show Original Data")
    }

    
    showingFakeData = !showingFakeData;
});


    $("input[type='radio']").on('change', function(e) {
        // console.log('working....',$(this).data('url'));
        window.location.href = $(this).data('url');
    })

</script>