@extends('admin.layouts.admin')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <h1>Coming soon...</h1>
            </div>
        </div>
    </div>
</div>

{{-- <div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <div class="row">
                    <div class="col"> 
                       <div class="alert alert-info alert-dismissible fade show" role="alert" style="padding: 30px 30px;"> 
                           <div style="margin-top:-20px; color:#767676;" class="ml-4">
                                <strong>Open</strong>
                           </div>
                           <div class="mt-2 ml-4">
                                <span class="badge badge-info ml-1" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important;">{{ $open_new }}</span> 
                           </div> 
                         
                      </div>
                    </div>
                    <div class="col">
                         <div class="alert alert-success alert-dismissible fade show" role="alert" style="padding: 30px 30px;"> 
                           <div style="margin-top:-20px; color:#767676;" >
                                <strong>Unassigned</strong>
                           </div>
                           <div class="mt-2 ml-4">
                            <span class="badge badge-success ml-1" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important;">{{ $unassigned }}</span> 
                           </div> 
                         
                      </div>
                    </div>
                    <div class="col">
                         <div class="alert alert-danger alert-dismissible fade show" role="alert" style="padding: 30px 30px;"> 
                           <div style="margin-top:-20px; color:#767676;" >
                                <strong>Overdue</strong>
                           </div>
                           <div class="mt-2 ml-3">
                               <span class="badge badge-danger ml-1" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important;">{{ $overdue }}</span> 
                           </div> 
                         
                      </div>
                    </div> 
                </div> 
            @if(count($latestTicketList) > 0 )
            <div class="row" style="margin-top: 100px;"> 
                <div class="col">
                    <strong>Recent Activity</strong> 
                </div>
                <table class="table table-bordered mt-1"> 
                    @foreach($latestTicketList as $row)
                    <tbody>
                        <tr>
                            <td>
                                <span class="text-info">{{ $row->assigned_user->name }}</span> 
                                <span class="text-info font-weight-bold">{{ $row->subject }}</span>
                                @if($row->status=='in_process')
                                <span class="text-danger font-weight-bold">{{ 'In Process' }}</span>
                                @elseif($row->status=='initiate')
                                <span class="text-danger font-weight-bold">{{ 'Initiate' }}</span>
                                @elseif($row->status=='completed')
                                 <span class="text-danger font-weight-bold">{{ 'Completed' }}</span>
                                @endif
                                <span class="font-weight-bold">{{ $row->created_at->diffForHumans() }}</span>
                                
                            </td> 
                        </tr>
                    </tbody>
                      @endforeach
                </table>   
            </div>
            @endif
            </div>
            <div class="col-md-6">
                
            </div>
        </div> 
        
    </div><!--.container-fluid-->
</div> --}}

<!--.page-content-->

{{-- <div class="control-panel-container">
    <ul>
        <li class="tasks">
            <div class="control-item-header">
                <a href="#" class="icon-toggle">
                    <span class="caret-down fa fa-caret-down"></span>
                    <span class="icon fa fa-tasks"></span>
                </a>
                <span class="text">Task list</span>
                <div class="actions">
                    <a href="#">
                        <span class="fa fa-refresh"></span>
                    </a>
                    <a href="#">
                        <span class="fa fa-cog"></span>
                    </a>
                    <a href="#">
                        <span class="fa fa-trash"></span>
                    </a>
                </div>
            </div>
            <div class="control-item-content">
                <div class="control-item-content-text">You don't have pending tasks.</div>
            </div>
        </li>
        <li class="sticky-note">
            <div class="control-item-header">
                <a href="#" class="icon-toggle">
                    <span class="caret-down fa fa-caret-down"></span>
                    <span class="icon fa fa-file"></span>
                </a>
                <span class="text">Sticky Note</span>
                <div class="actions">
                    <a href="#">
                        <span class="fa fa-refresh"></span>
                    </a>
                    <a href="#">
                        <span class="fa fa-cog"></span>
                    </a>
                    <a href="#">
                        <span class="fa fa-trash"></span>
                    </a>
                </div>
            </div>
            <div class="control-item-content">
                <div class="control-item-content-text">
                    StartUI – a full featured, premium web application admin dashboard built with Twitter Bootstrap 4, JQuery and CSS
                </div>
            </div>
        </li>
        <li class="emails">
            <div class="control-item-header">
                <a href="#" class="icon-toggle">
                    <span class="caret-down fa fa-caret-down"></span>
                    <span class="icon fa fa-envelope"></span>
                </a>
                <span class="text">Recent e-mails</span>
                <div class="actions">
                    <a href="#">
                        <span class="fa fa-refresh"></span>
                    </a>
                    <a href="#">
                        <span class="fa fa-cog"></span>
                    </a>
                    <a href="#">
                        <span class="fa fa-trash"></span>
                    </a>
                </div>
            </div>
            <div class="control-item-content">
                <section class="control-item-actions">
                    <a href="#" class="link">My e-mails</a>
                    <a href="#" class="mark">Mark visible as read</a>
                </section>
                <ul class="control-item-lists">
                    <li>
                        <a href="#">
                            <h6>Welcome to the Community!</h6>
                            <div>Hi, welcome to the my app...</div>
                            <div>
                                Message text
                            </div>
                        </a>
                        <a href="#" class="reply-all">Reply all</a>
                    </li>
                    <li>
                        <a href="#">
                            <h6>Welcome to the Community!</h6>
                            <div>Hi, welcome to the my app...</div>
                            <div>
                                Message text
                            </div>
                        </a>
                        <a href="#" class="reply-all">Reply all</a>
                    </li>
                    <li>
                        <a href="#">
                            <h6>Welcome to the Community!</h6>
                            <div>Hi, welcome to the my app...</div>
                            <div>
                                Message text
                            </div>
                        </a>
                        <a href="#" class="reply-all">Reply all</a>
                    </li>
                </ul>
            </div>
        </li>
        <li class="add">
            <div class="control-item-header">
                <a href="#" class="icon-toggle no-caret">
                    <span class="icon fa fa-plus"></span>
                </a>
            </div>
        </li>
    </ul>
    <a class="control-panel-toggle">
        <span class="fa fa-angle-double-left"></span>
    </a>
</div> --}}

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script>
    $(document).ready(function() {
        $('.panel').each(function () {
            try {
                $(this).lobiPanel({
                    sortable: true
                }).on('dragged.lobiPanel', function(ev, lobiPanel){
                    $('.dahsboard-column').matchHeight();
                });
            } catch (err) {}
        });

        google.charts.load('current', {'packages':['corechart']});
        google.charts.setOnLoadCallback(drawChart);
        function drawChart() {
            var dataTable = new google.visualization.DataTable();
            dataTable.addColumn('string', 'Day');
            dataTable.addColumn('number', 'Values');
            // A column for custom tooltip content
            dataTable.addColumn({type: 'string', role: 'tooltip', 'p': {'html': true}});
            dataTable.addRows([
                ['MON',  130, ' '],
                ['TUE',  130, '130'],
                ['WED',  180, '180'],
                ['THU',  175, '175'],
                ['FRI',  200, '200'],
                ['SAT',  170, '170'],
                ['SUN',  250, '250'],
                ['MON',  220, '220'],
                ['TUE',  220, ' ']
            ]);

            var options = {
                height: 314,
                legend: 'none',
                areaOpacity: 0.18,
                axisTitlesPosition: 'out',
                hAxis: {
                    title: '',
                    textStyle: {
                        color: '#fff',
                        fontName: 'Proxima Nova',
                        fontSize: 11,
                        bold: true,
                        italic: false
                    },
                    textPosition: 'out'
                },
                vAxis: {
                    minValue: 0,
                    textPosition: 'out',
                    textStyle: {
                        color: '#fff',
                        fontName: 'Proxima Nova',
                        fontSize: 11,
                        bold: true,
                        italic: false
                    },
                    baselineColor: '#16b4fc',
                    ticks: [0,25,50,75,100,125,150,175,200,225,250,275,300,325,350],
                    gridlines: {
                        color: '#1ba0fc',
                        count: 15
                    }
                },
                lineWidth: 2,
                colors: ['#fff'],
                curveType: 'function',
                pointSize: 5,
                pointShapeType: 'circle',
                pointFillColor: '#f00',
                backgroundColor: {
                    fill: '#008ffb',
                    strokeWidth: 0,
                },
                chartArea:{
                    left:0,
                    top:0,
                    width:'100%',
                    height:'100%'
                },
                fontSize: 11,
                fontName: 'Proxima Nova',
                tooltip: {
                    trigger: 'selection',
                    isHtml: true
                }
            };

            var chart = new google.visualization.AreaChart(document.getElementById('chart_div'));
            chart.draw(dataTable, options);
        }
        $(window).resize(function(){
            drawChart();
            setTimeout(function(){
            }, 1000);
        });
    });
</script>
@endsection