@extends('admin.layouts.admin')

@section('content')
@push('css-head')
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">

<link rel="stylesheet" href="{{ asset('assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/separate/vendor/datatables-net.min.css') }}">
    <style type="text/css">
        
        .divTable{
            display: table;
            width: 100%;
        }
        .divTableRow {
            display: table-row;
        }
        .divTableHeading {
            background-color: #EEE;
            display: table-header-group;
        }
        .divTableCell, .divTableHead {
            display: table-cell;
            padding: 3px 10px;
        }
        .divTableHeading {
            background-color: #EEE;
            display: table-header-group;
            font-weight: bold;
        }
        .divTableFoot {
            background-color: #EEE;
            display: table-footer-group;
            font-weight: bold;
        }
        .divTableBody {
            display: table-row-group;
        }
        #tab_table_header .divTableCell{
            font-weight: bold;
            font-size: 12px;
            border: 1px solid #e9ecef;
            border-bottom: 0;
            background-color: #f6f8fa;
            padding: 6px 10px;
        }
        .divTableCell{
            border: 1px solid lightgray;
            font-size: 13px;
        }
        .btn.dropdown-toggle:after{
            display: none;
        }
        .control-panel-container{
            display: none;
        }

    </style>
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h2 style="font-size: 1rem;color: rgb(98, 95, 139);"><strong>Subscribers List</strong></h2>
                    </div>
                    {{-- <div class="tbl-cell">
                        <a href="{{ route('members.create') }}" class="btn btn-inline btn-secondary pull-right">
                            <span class="btn-icon"> 
                                <i class="fa fa-plus"></i>
                            </span>
                            Create new
                        </a>
                    </div> --}}
                </div>
            </div>
        </header>
        <section class="card">
            <div class="card-block">
                <div class="divTable">
                    <table class="table table-striped table-bordered dataTable no-footer table-sm">
    <thead>
    <tr class="divTableRow" id="tab_table_header">
        <th class="divTableCell text-center">SL</th>
        <th class="divTableCell text-center">Status</th>

        <th class="divTableCell">Client Information</th>
        <th class="divTableCell text-center">Offices</th>
        <th class="divTableCell text-center">
            <i class="font-icon font-icon-user" data-toggle="tooltip" data-original-title="Total Users"></i>
        </th>
        <th class="divTableCell text-center"><span data-toggle="tooltip" data-placement="top" title="Destination">Dest.</span></th>
        <th class="divTableCell">Package</th>
        <th class="divTableCell"><span data-toggle="tooltip" data-placement="top" title="Preference">Pref.</span></th>
        <th class="divTableCell"><span data-toggle="tooltip" data-placement="top" title="Expiry Date">Exp Date</span></th>
        <th class="divTableCell">Supervisor</th>
        <th class="divTableCell text-center">&nbsp;</th> 
    </tr>
    </thead>
    @foreach($members as $key => $row)
    <tr class="divTableRow">
        <td class="divTableCell text-center">{{ $key+1 }}</td>
        <td class="divTableCell text-center">@if(isset($priority_images[$row->priority]))
                        <img src="{{ asset('/assets/custom/img/status_icon/'.$priority_images[$row->priority])}}" data-toggle="tooltip" title="{{ $row->priority }}" data-placement="top" style="height: 14px; margin-right: 2px;" />
            @endif</td>

        <td class="divTableCell">
            <b style="color: rgb(98, 95, 139);"> {{ $row->name }} </b>
            @if(cn($row, 'setup_status.overall_setup_status', NULL)==NULL)
            <i class="fa fa-warning text-danger"></i>
            @endif
            @if($row->has_training)
                    <i class="fa fa-check-circle" data-toggle="tooltip" title="Training Conducted" style="color: #5ad071;"></i>
                    @endif
             
           
            <br>
            <ul class="dot-list font-small text-muted">
                <li>
                    <span class="" title="Company City & Country">
                        
                        {{$row->city}}
                        @if(@$row->city && @$row->company_country->name), 
                        {{@$row->company_country->name}}
                        @endif
                        @if(@$row->company_country->name)
                         <i class="fa fa-circle dot_icon" aria-hidden="true"></i>
                         @endif
                    </span> 
                </li>
                <li>
                    <i class="fa fa-calendar-check-o" aria-hidden="true" data-toggle="tooltip" data-original-title="Registration Date"></i>
                    <span>{{$row->created_at->format('d M Y')}}</span>
                </li>
            </ul>
        </td>
        <td class="divTableCell text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">{{ count($row->offices) }}</td>
        <td class="divTableCell text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">{{ count($row->agents) }}</td>
        <td class="divTableCell text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;"> {{ count($row->market_countries) }} </td>
        <td class="divTableCell">
            <label class="label custom-label" style="font-size: 10px;color: rgb(61, 84, 71);background: rgb(219, 228, 234);">
                
                @if($row->is_trial ==1)
                  Trial
                @else
                    {{cn($row,'package.name')}}  
                @endif
            </label>
        </td>
        <td class="divTableCell">
            
            {{-- @if(@$row->setup_status->apply_preference_setup_status==1) 
            <label class="label custom-label" style="color: #fff;background: green;font-size: 9px;font-weight: 600;padding: 4px 8px;">CRM Only</label>
            @elseif(@$row->setup_status->apply_preference_setup_status==2) 
            <label class="label custom-label" style="color: #fff;background: orange;font-size: 9px;font-weight: 600;padding: 4px 8px;">
            SAMS Apply</label>
            @elseif(@$row->setup_status->apply_preference_setup_status==3) 
            <label class="label custom-label" style="color: #fff;background: blue;font-size: 9px;font-weight: 600;padding: 4px 8px;">Both</label>
            @else <i class="fa fa-warning text-danger"></i>
            @endif --}}

            <div style="text-align: -webkit-center;display: flex; justify-content: space-evenly;">

                <div style="font-size: 13px;background: #2E58A7;width: 17px;height: 17px;color: #fff;text-align: center;border-radius: 50%;">
                <span>C</span>
                </div>

                @php
                $apply_pref_status=cn($row, 'setup_status.apply_preference_setup_status', NULL);
                @endphp

                @if($apply_pref_status==2 || $apply_pref_status==3)
                <div style="font-size: 13px;background: orange;width: 17px;height: 17px;color: #fff;text-align: center;border-radius: 50%;">
                <span>A</span>
                </div>
                @endif

                @if($apply_pref_status==1 || $apply_pref_status==3)
                <div style="font-size: 13px;background: darkolivegreen;width: 17px;height: 17px;color: #fff;text-align: center;border-radius: 50%;">
                <span>D</span>
                </div>
                @endif

            </div>
            

        </td>
        <td class="divTableCell" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">
            {{date('d M Y', strtotime($row->expired_date))}}
        </td>
        <td class="divTableCell" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">{{@$row->supervisor->name}}</td>
        <td class="divTableCell text-center">
            
            <a href="{{url('admin/members-show')}}/{{$row->id}}" target="_blank" data-toggle="tooltip" title="" data-original-title="View" style="color: #c3c3c3;font-size: large;border-bottom: 1px solid #fff;">
            <span class="fa fa-search mr-1"></span>
        </a>
        </td>
    </tr>
    @endforeach
</table>
                </div>
            </div>
        </section>
    </div><!--.container-fluid-->
</div><!--.page-content-->

<div class="control-panel-container">
    <ul>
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
</div>

@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script>
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
            $("input[type='checkbox']").rcSwitcher();
            //$('.table').DataTable();
            // data tables
            var table = $('.table').DataTable( {
                pageLength : 50,
                lengthMenu: [[50, 150, 200, -1], [50, 150, 200, 'All']]
              } );
            // data table
            $("body").removeClass("control-panel control-panel-compact");
        });
        $('.modal_view').on('click', function(){
            var link = $(this).data('link');
            modal_call('Level Details',link); //modal_call(title,route);
        });

        $("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
                var id = $(this).data('id');
                var urll="{{ url('admin/default-remarks/status') }}/"+id;
                var msg_success = 'Status Updated Successfully.';
                var msg_error = 'Something went wrong!';
                $.ajax({
                    url:urll,
                    success: function(data){
                       notify('success',msg_success);
                    },
                    error: function (data) {
                        notify('error',msg_error);
                    }
                });
            },
        });
    </script>

    <script type="text/javascript">
        $('.form-delete').click(function(e){
            e.preventDefault();
            $form = $(this);
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this data!",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Yes, delete!",
                cancelButtonText: "No, cancel!",
                closeOnConfirm: false,
                closeOnCancel: false
            });
            $('button.confirm').on('click',function(){
                $form.submit();
            });
        });
    </script>
    @if ($message = Session::get('success'))
    <script type="text/javascript">
        $(document).ready(function(){
            var msg = "{{ $message }}";
            notify('success',msg);
        });
    </script>
    @endif
    @include('admin.elements.info_modal')
@endpush
@endsection