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

    </style>
@endpush

@section('content')

<div class="page-content" style="padding-right: 10px; padding-top: 95px;">
    <div class="container-fluid">
        {{-- Filtering --}}
         <form action="{{ url()->current() }}" method="GET">
        <div class="row">
                <div class="col-md-12"> 
                    
                    <div class="search_filter_box d-flex mb-0 pb-0" style="border-bottom-left-radius: 0; border-bottom-right-radius: 0;">

                        

                           <fieldset class="form-group" style="width: 30%">
                            <select id="package" name="package" class="form-control"> 
                                <option selected="" value="">Choose Package</option>
                                @foreach($package as $id=>$name)
                                <option @if($id == old('package')) @endif value="{{$id}}">{{$name}}</option>
                                @endforeach 
                            </select>
                        </fieldset>
                        
                        <fieldset class="form-group" style="width: 30%">
                            <select id="email_verified" name="email_verified" class="form-control">
                                <option value="none" disabled="" selected=""> Choose Verified</option>
                                <option value=verified @if(old('email_verified')==verified) selected="" @endif>Verified Email</option>
                                <option value=unverified @if(old('email_verified')==unverified) selected="" @endif>Unverified Email</option>
                                 
                             </select>
                        </fieldset>
                    </div>
                    
                    <div class="search_filter_box d-flex col-md-12" style="border-top-left-radius: 0; border-top-right-radius: 0;"> 

                        <fieldset class="form-group" style="width: 15%">
                            <select id="franchise" name="franchise" class="form-control">
                               <option value="" disabled="" selected="">Select Office</option>
                                @foreach($franchise as $id=>$name)
                                    <option value="{{ $id }}" @if($id==old('franchise')) selected="selected" @endif>{{ $name }}</option>
                                @endforeach
                            </select>
                        </fieldset>

                        <fieldset class="form-group" style="width: 15%">
                            <select id="country" name="country" class="form-control">
                                <option value="" disabled="" selected="">Select Country</option>
                                @foreach($countries as $id=>$name)
                                    <option value="{{ $id }}" @if($id==old('country')) selected="selected" @endif>{{ $name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                        
                       
                         <fieldset class="form-group" style="width: 15%">
                            <input type="text" class="form-control form-control-sm" name="client_name" placeholder="Search by client name" value="{{ old('client_name') }}"/> 
                        </fieldset>

                         <fieldset class="form-group" style="width: 18%">
                            <select id="expired_date_status" name="expired_date_status" class="form-control">
                                <option value="none" disabled="" selected="">Expired Status</option>
                                <option value="Yes" @if(old('expired_date_status')==Yes) selected="" @endif>Yes</option>
                                <option value="No" @if(old('expired_date_status')==No) selected="" @endif>No</option> 
                             </select>
                        </fieldset> 
                         
                        <fieldset class="form-group" style="width: 15%;">
                            <fieldset class="form-group mt-1">
                                <button type="submit" class="btn applyBtn">Search</button>
                                    
                                <span class="btn btn-secondary p-0" id="btn_clear_input" style="margin-left: 5px;cursor: pointer;border: #fbfbfb; background: #fbfbfb;">
                                    <div class="clear_btn"><div><a href="{{ url()->current() }}">Clear</a></div></div>
                                </span>
                            </fieldset>
                        </fieldset>
                    </div>
                </div>
                {{-- /date picker--}}
                <div class="col-md-2 mx-auto"> </div>
                
            </div>
        </form>
        {{-- Filtering --}}




        <div class="row">
            <div class="col">
                <div class="card">
                  <div class="card-header p-2">
                    <div class="row">
                        <div class="col-md-5 mt-2">
                            <span style="font-size: 1rem;color: rgb(98, 95, 139); margin-left: 10px;"><strong>Subscribers List</strong></span>
                        </div>
                        <div class="col">

                            {{-- <form action="{{ url()->current() }}" method="GET">
                                <div class="form-row">
                                    <div class="col">
                                        <select id="country" name="country" class="form-control form-control-sm">
                                        <option value="">Select Country</option>
                                        @foreach($countries as $id=>$name)
                                            <option value="{{ $id }}" @if($id==old('country')) selected="selected" @endif>{{ $name }}</option>
                                        @endforeach
                                        </select>
                                    </div>
                                    <div class="col">
                                        <input type="text" class="form-control form-control-sm" name="client_name" placeholder="Search by client name" value="{{ old('client_name') }}"/>
                                    </div>
                                    <div class="col-md-1">
                                        <button type="submit" class="btn btn-default btn-sm btn-block">
                                            <i class="fa fa-search" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    <div class="col-md-1">
                                        <a href="{{ url()->current() }}" class="btn btn-default btn-sm btn-block">
                                            <i class="fa fa-refresh" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </form>

                        </div> --}}
                    </div>
                    
                    
                  </div>

                  <div class="card-body p-0">
                    <table class="table table-striped table-bordered dataTable no-footer table-sm table-hover">
                        <thead>
                        <tr class="divTableRow" id="tab_table_header">
                            {{-- <th class="text-center">
                                <div class="pretty p-default p-curve mr-0">
                                    <input class="check-all-row" type="checkbox" name="chk_all_member" value="1" />
                                    <div class="state p-info">
                                        <label></label>
                                    </div>
                                </div>
                            </th> --}}
                            <th class="divTableCell text-center">SL</th>
                            
                            <th class="divTableCell">Client Information</th>           
                            <th class="divTableCell">Lead</th>
                            <th class="divTableCell">Applications</th>
                            <th class="divTableCell">Office</th>
                            <th class="divTableCell">Commission Tier</th>
                            <th class="divTableCell">Agreement</th>
                            {{-- <th class="divTableCell">7 days Login</th> --}}
                            <th class="divTableCell">Territories</th>
                            <th class="divTableCell text-center">&nbsp;</th> 
                        </tr>
                        </thead>

                        <tbody>
                        @if($members->isNotEmpty())
                        @foreach($members as $key => $row)
                        <tr class="divTableRow">

                            {{-- <td class="text-center">
                                <div class="pretty p-default p-curve mr-0">
                                    <input class="check-row" name="chk_members[]" type="checkbox" value="{{ $row->id }}"/>
                                    <div class="state p-info">
                                        <label></label>
                                    </div>
                                </div>
                            </td> --}}

                            <td class="divTableCell text-center">
                                {{ $page_sl->sl($key) }}
                            </td>

                           

                            {{-- Client information --}}

                            <td class="divTableCell">
                                <b style="color: rgb(98, 95, 139);"> {{ $row->name }} </b>
                                @if(cn($row, 'setup_status.overall_setup_status', NULL)==NULL)
                                <i class="fa fa-warning text-danger"></i>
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
                                        <span>
                                            {{$row->created_at->format('d M Y')}}
                                            {{-- @if($auth_admin->type==1)
                                             <i class="fa fa-circle dot_icon" aria-hidden="true"></i>
                                            @endif --}}
                                        </span>
                                    </li>

                                    {{-- @if($auth_admin->type==1)
                                    <li>
                                        <div class="hand tooltips open_modal_page" title="Franchise" data-title="Assign Franchise" data-url="{{ route('open.modal-page', ['name'=>'assign_franchise_to_company', 'company_id'=>$row->id]) }}">
                                        @if($row->franchise_id)
                                        <i class="fa fa-flag" aria-hidden="true"></i>
                                        <span>{{ $row->franchise->name }}</span>
                                        @else
                                        <i class="fa fa-flag-o" aria-hidden="true"></i>
                                        @endif
                                        </div>
                                    </li>
                                    @endif --}}
                                    @if($row->is_trial==1)
                                    Trial
                                    @else 
                                    @if($row->membership==3)
                                    Enterprise
                                    @elseif($row->membership==2)
                                    Pro
                                    @endif
                                    @endif 

                                    @if($row->company_paid_invoice_last->payment_status)
                                    <li> 
                                        <i class="fa fa-circle dot_icon" aria-hidden="true"></i>
                                        {{-- <i class="fa fa-credit-card" aria-hidden="true" data-toggle="tooltip" data-original-title="Payment Status"></i> --}}
                                       {{ cn($row,'company_paid_invoice_last.payment_status', '')}} 

                                    </li>
                                    @endif
                                </ul>
                              
                            </td>
                            
                           
                            <!-- lead -->
                            <td class="divTableCell text-center">
                                {{model('Lead')::where('company_id', $row->id)->count()}}
                            </td>
                            <!-- Enrolled -->
                            <td class="divTableCell text-center">
                                <?php 
                                    $officeId = model('Office')::where('company_id', $row->id)->pluck('id')->toArray();
                                ?>
                                {{model('Enrollment')::whereIn('office_id', $officeId)->count()}}
                            </td>
                            <!-- franchise name -->
                            <td class="divTableCell text-center">
                                {{ @$row->franchise->name }}
                            </td>
                            <!-- Commission Tier -->
                            <td class="divTableCell text-center">
                                <?php 
                                    $agreement_tire = model('CompanyAgreement')::where('company_id', $row->id)->orderBy('id', 'DESC')->first();
                                    echo $agreement_tire->tier;
                                ?>
                            </td>
                            <!-- agreeemnt -->
                            <td class="divTableCell text-center">
                                <?php 
                                    $today = date('Y-m-d');
                                    if($agreement_tire){
                                        if($today>$agreement_tire->end_date){
                                            echo "<span class='text-danger'>Expired</span>";
                                        }else{
                                            echo date('d M,Y', strtotime($agreement_tire->end_date));
                                        }
                                    }
                                    else{
                                        echo "N/A";
                                    }
                                ?>
                            </td>
                           {{--  <td class="divTableCell text-center"></td> --}}
                            <td class="divTableCell text-center">
                                {{$agreement_tire->territory}}
                            </td>
                            <td class="divTableCell text-center">
                                
                                <a href="{{url('admin/members-show')}}/{{$row->id}}" target="_blank" data-toggle="tooltip" title="" data-original-title="View" style="color: #c3c3c3;font-size: large;border-bottom: 1px solid #fff;">
                                <span class="fa fa-search mr-1"></span>
                            </a>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td class="text-center" colspan="11">
                                <strong>
                                    <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                                    Found no subscriber
                                </strong>
                            </td>
                        </tr>
                        @endif
                        </tbody>

                    </table>
                  </div> {{-- End of card body --}}

                  <div class="card-footer">
                    <div class="text-center custom_pagaination float-left m-0">
                        {{ $members->appends(request()->all())->links() }}
                     </div>                      
                  </div>

                </div> {{-- End of card --}}
            </div>
        </div>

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

    $(".date").flatpickr({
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