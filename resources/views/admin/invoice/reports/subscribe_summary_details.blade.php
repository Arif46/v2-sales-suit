@extends('admin.layouts.admin')

@push('css-head')

    {{-- <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}"> --}}

    {{-- <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}"> --}}

    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">

    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">

    {{-- <link rel="stylesheet" href="{{ asset('assets/css/lib/datatables-net/datatables.min.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/separate/vendor/datatables-net.min.css') }}"> --}}

    <link rel="stylesheet" href="{{ asset('assets/custom/datepicker/jquery-ui.css') }}">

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

    .pagination{
        display: flex;
        margin: 0px !important;
    }

    .search_filter_box {
        width: 100%;
        float: left;
        padding: 15px 15px 15px 15px;
        background: #fbfbfb !important;
        margin-bottom: 15px;
        border-radius: 5px;
    }
    .search_filter_box .form-group {
        margin-right: 8px;
        margin-bottom: 0px;
    }

    .form-control {
        font-size: 13px;
    }
    select.form-control:not([size]):not([multiple]){
        height: 33px !important;
    }

    .applyBtn {
        background-color: #2e58a6 !important;
        border-width: 1px !important;
        border-color: #2e58a6 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 0 12px !important;
        height: 28px;
    }
    .applyBtn:hover {
        background-color: #fff !important;
        border-color: #2e58a6 !important;
        color: #2e58a6 !important;
    }
    .clear_btn {
        background-color: #ffc107 !important;
        border-width: 1px !important;
        border-color: #ffc107 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 2px 12px !important;
        height: 27px;
        display: inline-block;
    }
    .clear_btn div {
        position: relative;
        top: 3px;
        font-size: 14px;
        letter-spacing: .5px;
    }

    .clear_btn a{ 
        color: #fff !important; 
    }

    .btn_excel {
        background-color: #dedbf1 !important;
        border-width: 1px !important;
        border-color: #dedbf1 !important;
        color: #2e1153 !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        height: 25px;
    }

    

    /*.btn_excel:hover {
        background-color: #fff !important;
        border-color: #0e7e77 !important;
        color: #0e7e77 !important;
    }

    .excel_icon{
        color: #fff !important;
    }

    .excel_icon:hover{
        color: #05a8cc !important;
    }*/

    .dateNicon input{
        background: #fff !important;
        border-right: none;
    }
    .dateNicon .input-group-addon{
        padding: 0 3px;
        border-left: none;
        background: #fff;
    }
    .list_table .potential_status {
        width: 17px;
        height: 17px;
        border-radius: 40px;
        margin: auto;
        color: #fff;
        line-height: 17px;
    }
    .list_table .priority_box .fast_track{
        background: #c29b5a;
    }
    .list_table .priority_box .regular{
        background: #acafb1;
    }
    .list_table .priority_box .potential{
        background: #007bff;
    }
    .list_table .priority_box .not_prospective{
        background: #dc3545;
    }
    .list_table .priority_box .futute_lead{
        background: lightseagreen;
    }
    .pagination li {
        min-width: 20px;
        min-height: 20px;
        padding: 3px 10px;
        text-align: center;
        font-size: 14px;
        margin: 0 4px;
        background: #dedbf1;
    }
    .pagination li.active{
        background: #2e1153;
        color: #fff;
    }
    .pagination li:first-child, .pagination li:last-child{
        background: #f5f4fd;
    }
    .pagination{
        margin: 20px 0 10px !important;
    }
    .office_info_counter_badge {
        /* background-image: linear-gradient(to right, rgb(46 17 83 / 19%), rgb(245, 244, 253)); */
        color: rgb(46, 17, 83);
        border-radius: 20px;
        padding: 2px 9px;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.3;
        letter-spacing: .2px;
        background: #2e1153;
        display: inline-block;
        margin: 3px;
    }
    .office_info_counter_badge i {
        background: #fff;
        padding: 3px 4px;
        border-radius: 50%;
        font-size: 8px;
        margin-left: -7px;
        margin-right: 1px;
    }

    </style>
@endpush

@section('content')

<div class="page-content pr-3" style="padding-top: 90px;"> 

    <div class="container-fluid">  
        <div class="row"> 
            <div class="col-md-12 my-1"> 
                @if($payment_term=="renew")  
                    <b>Subscriber Breakdown ({{$year}})</b><br>
                    <span class="badge badge-pill badge-success">Renew </span>
                    <span class="badge badge-pill badge-success">{{date('M', mktime(0, 0, 0, $month, 1))}} </span> 
                    <span class="badge badge-pill badge-success">Total - {{$count}}</span>
                @endif

                @if($payment_term=="new")  
                    <b>Subscriber Breakdown ({{$year}})</b><br>
                    <span class="badge badge-pill badge-success">New </span>
                    <span class="badge badge-pill badge-success">{{date('M', mktime(0, 0, 0, $month, 1))}} </span> 
                    <span class="badge badge-pill badge-success">Total - {{$count}}</span>
                @endif

                @if($payment_term=="lost")  
                <b>Subscriber Breakdown ({{$year}})</b><br>
                <span class="badge badge-pill badge-success">Lost </span>
                <span class="badge badge-pill badge-success">{{date('M', mktime(0, 0, 0, $month, 1))}} </span> 
                <span class="badge badge-pill badge-success">Total - {{$count}}</span>
                @endif
                @if($payment_term=="dropouts")  
                <b>Subscriber Breakdown ({{$year}})</b><br>
                <span class="badge badge-pill badge-success">Dropouts </span>
                <span class="badge badge-pill badge-success">{{date('M', mktime(0, 0, 0, $month, 1))}} </span> 
                <span class="badge badge-pill badge-success">Total - {{$count}}</span>
                @endif
            </div>
            <div class="col-md-12">
                <div class="list_tbl_back">
                    <table class="table table-bordered list_table">
                        <thead>
                        <tr style="width: 100%;">
                            <th class="text-center" style="width: 4%;">SL</th>
                            <th class="text-center" style="width: 8%;">Status</th>
                            <th style="width: 35%;">Client Information</th>
                            <th class="text-center" style="width: 20%;">Office Information</th>
                            <th class="text-center" style="width: 8%;">Package</th>
                            <th class="text-center" style="width: 9%;">Apply Service</th>
                            <th class="text-center" style="width: 9%;">Expire Date</th>
                            <th class="text-center" style="width: 9%;">Total Invoice</th>
                            <th class="text-center" style="width: 8%;">Action</th> 
                        </tr>
                        </thead>

                        <tbody>
                        @if($members->isNotEmpty())
                        @foreach($members as $key => $row)
                        <tr>
                            <td class="text-center">
                                {{ $page_sl->sl($key) }}
                            </td>
                            <td class="text-center priority_box">
                                @if($row->priority == "Fast Track")
                                <div class="potential_status fast_track tooltips"  title="Fast Track">F</div>
                                @elseif($row->priority == "Regular")
                                <div class="potential_status regular tooltips" title="Regular">R</div>
                                @elseif($row->priority == "Potential")
                                <div class="potential_status potential tooltips" title="Potential">P</div>
                                @elseif($row->priority == "Not Perspective")
                                <div class="potential_status not_prospective tooltips" title="Not Perspective">N</div>
                                @elseif($row->priority == "Future Lead")
                                <div class="potential_status futute_lead tooltips" title="Future Lead">F</div>
                                @endif
                                
                                @if($row->company_paid_invoice_last->payment_status)
                                <span class="label_badge_radius" style="@if($row->company_paid_invoice_last->payment_status == "Paid") background: #e7f3ea !important; color: #0ba52e; @elseif($row->company_paid_invoice_last->payment_status == "Due") background: #f3dadc !important; color: #de1528; @endif margin-top: 4px;">{{ cn($row,'company_paid_invoice_last.payment_status', '')}}</span>
                                @endif
                            </td>
                            <td>
                                <strong class="text_bold"> {{ $row->name }} </strong>
                                @if(cn($row, 'setup_status.overall_setup_status', NULL)==NULL)
                                <i class="fa fa-warning text-danger tooltips" title="Setup not Finished" style="margin-left: 3px;"></i>
                                @endif
                                @if($row->primary_user)
                                    @if($row->primary_user->verified==0)
                                        <i class="fa fa-envelope text-danger tooltips" title="Not Verified" style="color: #2e1153; margin-left: 3px;"></i>
                                    @endif    
                                @endif

                                @if($row->has_training)
                                <i class="fa fa-check-circle tooltips" title="Training Conducted" style="color: #2e1153; margin-left: 3px;"></i>
                                @endif
                                <br>
                                <span style="font-size: 12px; color: #868e96;">{{$row->city}}</span>
                                @if(@$row->city && @$row->company_country->name),
                                <span style="font-size: 12px; color: #868e96;">{{@$row->company_country->name}}</span>
                                @endif
                                &bull;
                                <span class="tooltips" title="" style="color: #868e96; margin-top: 1px; display: inline-block;" data-original-title="Registration Date">
                                    <i class="fa fa-calendar-plus-o" style="color: #908f8f;"></i>
                                    {{$row->created_at->format('d M Y')}}
                                </span>
                                {{-- @if($row->company_paid_invoice_last->payment_status)
                                &bull;
                                <span class="label_badge_radius" style="@if($row->company_paid_invoice_last->payment_status == "Paid") background: #e7f3ea !important; color: #0ba52e; @elseif($row->company_paid_invoice_last->payment_status == "Due") background: #f3dadc !important; color: #de1528; @endif">{{ cn($row,'company_paid_invoice_last.payment_status', '')}}</span>
                                @endif --}}
                            </td>
                            <td class="text-center">
                                <span class="office_info_counter_badge tooltips" title="Office" style="@if(count($row->offices) > 0) background: #c8e6f3; @else background: #fdd8d8; @endif">
                                    <i class="fa fa-building-o" style="padding: 4px 5px;"></i>
                                    <span style="color: black;">{{ count($row->offices) }}</span>
                                </span>
                                <span class="office_info_counter_badge tooltips" title="User" style="@if(count($row->agents) > 0) background: #cbd5cb; @else background: #fdd8d8; @endif">
                                    <i class="fa fa-user" style="padding: 4px 5px;"></i>
                                    <span style="color: black;">{{ count($row->agents) }}</span>
                                </span>
                                <span class="office_info_counter_badge tooltips" title="Destination" style="@if(count($row->market_countries) > 0) background: #ccdbaf; @else background: #fdd8d8; @endif">
                                    <i class="fa fa-flag" style="padding: 4px 5px;"></i>
                                    <span style="color: black;">{{ count($row->market_countries) }}</span>
                                </span>
                                @if($row->apply_preference_status != 2)
                                <span class="office_info_counter_badge tooltips" title="University" style="@if(count($row->agent_universities) > 0) background: #d9d3d0; @else background: #fdd8d8; @endif">
                                    <i class="fa fa-university" style="padding: 4px;"></i>
                                    <span style="color: black;">{{ count($row->agent_universities) }}</span>
                                </span>
                                @endif
                            </td>

                            {{-- <td class="divTableCell text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;">{{ count($row->agents) }}</td>
                            <td class="divTableCell text-center" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 400;"> {{ count($row->market_countries) }} </td> --}}
                            <td class="divTableCell text-center">
                                <label class="label custom-label" style="font-size: 12px;color: rgb(61, 84, 71);background: rgb(219, 228, 234); font-weight: bold;">
                                    
                                    @if($row->apply_preference_status==2)
                                        Apply
                                    @elseif($row->apply_preference_status==1 || $row->apply_preference_status==3)
                                        CRM
                                    @else
                                        N/A
                                    @endif
                                    
                                </label>

                            </td>
                            <td class="text-center">
                                <div style="text-align: -webkit-center;display: flex; justify-content: center;">

                                    @php
                                    $apply_pref_status=cn($row, 'setup_status.apply_preference_setup_status', NULL);
                                    @endphp

                                @if($apply_pref_status==3)

                                    @if($row->apply_agreement)
                                    @php
                                    $end_date = now()->parse($row->apply_agreement->end_date);
                                    @endphp
                                        @if($end_date >= now()->format('Y-m-d'))
                                        <div class="tooltips" title="Expired Date: {{ date('d M Y', strtotime($end_date)) }}" style="font-size: 12px;background: darkolivegreen;width: 17px;height: 17px;color: #fff;text-align: center;border-radius: 50%; line-height: 17px;">
                                        <span>A</span>
                                        </div>
                                        @else
                                        <span class="text-danger">No Agreement</span>
                                        @endif
                                    @else
                                    <span class="text-danger">No Agreement</span>
                                    @endif
                                @endif

                                </div>
                                

                            </td>

                            <td class="divTableCell" style="font-size: 12px;color: rgb(98, 95, 139);font-weight: 700;">

                                @php
                                    $carbon =new \Carbon\Carbon;
                                    $expiry_on = $carbon->parse($row->expired_date);
                                    $now= $carbon->now();
                                    $result = $now->diffInDays($expiry_on);
                                    $totalhours = $now->diffInHours($expiry_on);
                                @endphp

                                @if($row->source=='apply')
                                --
                                @else
                                {{date('d M Y', strtotime($row->expired_date))}}</br>
                                @if($expiry_on < $now)
                                   <span class="text-danger">Already Expired</span> 
                                @elseif($result > 0)
                                <span class="text-danger">{{$result}} Days Remaining </span>
                                @elseif($totalhours < 24)
                                <span class="text-danger">{{$totalhours}} Hours Remaining </span>
                                @endif
                                @endif
                            </td>
                            <td class="text-center">
                                @php
                                   $qb = model('SamsInvoice')::whereMonth(
                                            'payment_date',$month
                                        )->whereYear(
                                            'payment_date',$year
                                        )->where(
                                            'company_id',$row->id
                                        )->whereIn(
                                            'payment_status', ['Paid','Due']
                                        );

                                   if($payment_term =='renew'){
                                       $com_renew_inv_ids =  $qb->where('payment_term','renew')->count(); 
                                   }
                                   if($payment_term =='new'){
                                       $com_renew_inv_ids =  $qb->where('payment_term','new')->count(); 
                                   }
                                   if($payment_term =='lost'){
                                       $company_ids =  $qb->whereIn('payment_term',['renew','new'])->pluck('company_id'); 
                                       $com_renew_inv_ids = model('Company')::whereIn(
                                            'id', $company_ids
                                        )->whereDate(
                                            'expired_date', '<', now()->toDateString()
                                        )->count();
                                   }
                                   
                                @endphp
                               
                                    @if($com_renew_inv_ids > 0)
                                        {{ $com_renew_inv_ids }}
                                    @endif 
                                    @if($com_new_inv_ids > 0)
                                        {{ $com_new_inv_ids }}
                                    @endif
                               
                                    @if($com_lost_inv_ids > 0)
                                        {{ $com_lost_inv_ids }}
                                    @endif
                                
                            </td>
                            <td class="text-center">
                                @php
                                    $id = hash_ids($row->id);
                                @endphp

                                {{-- <a href="@if($row->id==1) {{url('admin/member/profile/')}}/{{$id}} @else {{url('admin/members-show')}}/{{$row->id}} @endif" target="_blank" class="tooltips" title="View" style="border-bottom: none; font-size: large;">
                                    <div class="dropdown action_dropdown">
                                      <i type="button" class="fa fa-search dropdown-toggle" style="font-size: 0.71rem; padding: 4px 5px;"></i>
                                    </div>
                                </a> --}}

                                <a href="{{url('admin/member/profile/')}}/{{$id}}" target="_blank" class="tooltips" title="View" style="border-bottom: none; font-size: large;">
                                    <div class="dropdown action_dropdown">
                                      <i type="button" class="fa fa-search dropdown-toggle" style="font-size: 0.71rem; padding: 4px 5px;"></i>
                                    </div>
                                </a>

                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td class="text-center" colspan="8">
                                <span class="text-danger">No Subscriber available.</span>
                            </td>
                        </tr>
                        @endif
                        </tbody>

                    </table>

                    {{ $members->appends(request()->all())->links() }}

                </div>
            </div>

    </div><!--.container-fluid-->
    </div><!--.container-fluid-->
</div><!--.page-content-->

@endsection

@push('scripts')

<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>

{{-- <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script> --}}
{{-- <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}
{{-- date picker --}}
<script src="{{ asset('/assets/custom/datepicker/jquery-ui.js') }}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
        // $("input[type='checkbox']").rcSwitcher();
        //$('.table').DataTable();
        // data tables
        /*var table = $('.table').DataTable( {
            pageLength : 50,
            lengthMenu: [[50, 150, 200, -1], [50, 150, 200, 'All']]
          } );*/
        // data table
        $("body").removeClass("control-panel control-panel-compact");
    });
    $('.modal_view').on('click', function(){
        var link = $(this).data('link');
        modal_call('Level Details',link); //modal_call(title,route);
    });

    /*$("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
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
    });*/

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

<script>
$(function(){

    $(".datepicker").flatpickr({
        maxDate : "today",
        dateFormat:"d M Y",
    });

    var expired_date_to=$("#expired_date_to").flatpickr({
        maxDate : "today",
        dateFormat:"d M Y"
    });

    $("#expire_date_from").flatpickr({
      dateFormat: "d M Y",
      maxDate: "today",
      onChange:function(selectedDates, dateStr, instance){
        expired_date_to.config.minDate=dateStr;
        // $(".expired_date_to").flatpickr({
        //     dateFormat: "d M Y",
        //     minDate: dateStr
        // });
      }
  });

    $('.check-all-row').on('change', function(){

        var checked=$(this).prop('checked');

        if(checked){
            $('.check-row').prop('checked', true);
        }else{
            $('.check-row').prop('checked', false);
        }

        var form_data={
            check_all_member: checked,
            _token: "{{ csrf_token() }}"
        };

        //to save all member id in session
        $.post("{{ route('admin.ajax-post', ['name'=>'check_all_member_for_batch_email']) }}", form_data, function(res){

            pop_up_msg(res.msg);

        }).fail(function(err){

            pop_up_msg(err_msg(err), 'error');

        });

    });

    $('.check-row').on('change', function(){

        var checked=$(this).prop('checked');

        if(checked){
            //$('.check-all-row').prop('checked', true);
        }else{
            $('.check-all-row').prop('checked', false);
        }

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