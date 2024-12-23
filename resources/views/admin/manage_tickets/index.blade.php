@push('title') Active Token List || @endpush

@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/subagent/subagent_style.css') }}">

<style type="text/css">

    body{
      font-family: 'Proxima Nova', sans-serif;
    }
    .pagination {
       display: inline-flex;
    }
    .pagination li{ 
        padding: 3px 7px;
    }
    .pagination li.active{
        background: #00a8ff; 
        color: #fff;
        border-radius: 3px;
    }
 

    select.form-control:not([size]):not([multiple]) {
        height: calc(29px + 3px);
        font-size: small;
    } 

    .q_remark_btn {
        padding: 5px;
        border: 1px solid #333;
        float: right;padding: 5px;
        background: #fff;
        border: 1px solid skyblue;
        padding: 3px 5px 1px 5px;
        z-index: 1;
        border-radius: 50%;
        font-size: 10px;
        cursor: pointer;
    }

    .action_btn {  
        background: #fff;
        border: 1px solid skyblue;
        padding: 3px 5px 1px 5px;
        z-index: 1;
        border-radius: 50%;
        font-size: 10px;
        cursor: pointer; 
        height: 20px;
        width: 20px;  
    }

.spacing-table { 
  font-size: 15px;
  border-collapse: separate;
  table-layout: fixed;
  width: 100%;
  border-spacing: 0 5px; /* this is the ultimate fix */
}
.spacing-table th {
  text-align: left;
  padding: 5px 15px;
  background-color: #dfdfdf;
}
.spacing-table td {
  border-width: 3px 0;
  /*width: 50%;*/
  border-color: #dddddd;
  border-style:1px solid;
  background-color: #fff;
  color: #000;
  padding: 5px 15px;
}
.spacing-table td:first-child {
  border-left-width: 3px;
  /*border-radius: 5px 0 0 5px;*/
}
.spacing-table td:last-child {
  border-right-width: 3px;
  /*border-radius: 0 5px 5px 0;*/
}
.spacing-table thead {
  display: table;
  table-layout: fixed;
  width: 100%;
}
.spacing-table tbody {
  display: table;
  table-layout: fixed;
  width: 100%;
  border-spacing: 0 10px;
}

.btn-color{
  background-color: #008000;
}

.btn-color:hover {
    color: #008000;
    background-color: #fff;
    border-color: #008000; /*set the color you want here*/
}

.btn-info2{
  background-color: #0a4e56 !important;
  color: #fff !important;
  border-color:#0a4e56 !important; 
}

.btn-ticket{ 
  background-color: #2e58a6 !important;
  color: #fff !important;
  border-color:#2e58a6 !important;
} 

.btn-ticket:hover{
  color: #2e58a6 !important;
  background-color: #fff !important;
  border-color: #2e58a6 !important; 
}
 

.btn-ticket-rounded{ 
  border-radius:25px !important;
}

.btn-info2:hover{
  color: #0a4e56 !important;
  background-color: #fff !important;
  border-color: #0a4e56 !important; 
}

.btn.dropdown-toggle:after {
    top: 2px;
    position: static;
}

.text-left {
    text-align: left !important;
}

.spacing-table tr th{
  font-weight: bold;
    font-size: 12px;
    border: 1px solid #e9ecef;
    border-bottom: 0;
    background-color: #f6f8fa;
    padding: 6px 10px;
}
.spacing-table tr td{
  font-size: 13px;
  border: 1px solid #e9ecef;
}
.btn.close_drop:after {
  display: none;
}
  .btn.close_drop{
    padding: 0;
  border: none;
  background: none;
  }
  .btn.close_drop:focus{
    background: #fff;
  }
  .priority{
    padding:5px 8px; 
    color:#ffffff;
    font-size: 10px;
    border-radius:4px; 
    text-transform: uppercase;
  }

  .franchise-company{
    color:#0c610c;
  } 

  .applyuser-company{
    color:#da7f18;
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
<div class="page-content" style="padding-top: 50px;">
    <div class="container-fluid">
        <div class="col" style="float:left;position: sticky;top: 50px;background-color: #f2f3f5;padding-top: 50px;z-index: 1;">
            {{-- <div class="row">
                <div class="col"> 
                   <div class="alert alert-info alert-dismissible fade show" role="alert" style="width:150px; height: 100px;"> 
                       <div style="margin-top:20px; color:#767676; margin-left:30px;">
                            <strong>Total Open</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $open_new }}</span> 
                       </div> 
                     
                  </div>
                </div>

                <div class="col"> 
                   <div class="alert alert-warning alert-dismissible fade show" role="alert" style="width:150px; height: 100px;"> 
                       <div style="margin-top:20px; color:#767676; margin-left:26px;">
                            <strong>Total Closed</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $closed }}</span> 
                       </div> 
                     
                  </div>
                </div>
                <div class="col"> 
                   <div class="alert alert-info alert-dismissible fade show" role="alert" style="width:150px; height: 100px;"> 
                       <div style="margin-top:20px; color:#767676; margin-left:26px;">
                            <strong>Total Fixed</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $fixed }}</span> 
                       </div> 
                     
                  </div>
                </div>
                <div class="col">
                     <div class="alert alert-success alert-dismissible fade show" role="alert" style="width:150px; height: 100px;"> 
                       <div style="margin-top:20px; color:#767676; margin-left:12px;" >
                            <strong>Total Unassigned</strong>
                       </div>
                       <div class="mt-2 ml-4">
                        <span class="badge badge-success" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $unassigned }}</span> 
                       </div> 
                     
                  </div>
                </div>
                <div class="col">
                     <div class="alert alert-danger alert-dismissible fade show" role="alert" style="width:150px; height: 100px;"> 
                       <div style="margin-top:20px; color:#767676; margin-left:20px;" >
                            <strong>Average Time</strong>
                       </div>
                       <div class="mt-2 ml-3"> 
                           <span class="badge badge-danger" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:30px;">
                              @if($avg_time > 0 )
                                {{ @$avg_time }} 
                              @else
                                {{ '0'}}
                              @endif
                         </span>  Hours
                       </div> 
                     
                  </div>
                </div> 
            </div> --}} 
            <header class="section-header p-0">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell"> 
                        <h2 style="font-size: 1rem;color: rgb(98, 95, 139);"><strong>Active Token List</strong></h2>
                    </div>
                    <div class="tbl-cell"> 
                      <button class="btn btn-sm btn-ticket btn-rounded pull-right hand p-3 tooltips open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'add_ticket_form'])}}" data-title="Create Token" style="font-size:15px; padding: 0 10px !important;" data-toggle="tooltip"  title="New Token Create"> Create Token</button> 
                    </div>
                </div>
            </div>
        </header>

           <form action="{{ url()->current() }}" method="GET">
             <div class="row mt-3">
                <div class="col-md-12"> 
                    
                    <div class="search_filter_box d-flex mb-0 pb-0" style="border-bottom-left-radius: 0; border-bottom-right-radius: 0;">

                      <fieldset class="form-group" style="width: 15%">
                          <select class="form-control" name="type" id="type"> 
                              <option value="" disabled="" selected="">Type</option> 
                              <option value="crm" @if(old('type')=='crm') selected="selected" @endif>CRM</option>
                              <option value="apply" @if(old('type')=='apply') selected="selected" @endif >APPLY</option>
                             
                              <option value="franchise" @if(old('type')=='franchise') selected="selected" @endif>FRANCHISE </option> 
                          </select>
                        </fieldset>

                        <fieldset class="form-group" style="width: 25%">
                            <select id="assigned_to" name="assigned_to" class="form-control">
                               <option value="" disabled="" selected="">Assign To</option>
                                @foreach($users as $row)
                                    <option value="{{ $row->id }}" @if($row->id==old('assigned_to')) selected="selected" @endif>{{ $row->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>

                        <fieldset class="form-group" style="width: 20%">
                            <select id="status" name="status" class="form-control">
                                <option value="none" disabled="" selected=""> Status</option>
                                <option value="open" @if(old('status')=='open') selected="" @endif>Open</option> 
                                <option value="in_process" @if(old('status')=='in_process') selected="" @endif>Working</option> 
                                <option value="assigned" @if(old('status')=='assigned') selected="" @endif>Assigned</option>
                                <option value="fixed" @if(old('status')=='fixed') selected="" @endif>Fixed</option>
                                <option value="close" @if(old('status')=='close') selected="" @endif>Close</option>
                             </select>
                        </fieldset> 

                        <fieldset class="form-group dateNicon ml-1" style="width: 35%;" > 
                          <div class="input-group input-daterange" style="height: 33px;">
                              <input type="text" name="from" placeholder="Select Date.." class="form-control flatpickr flatpickr-input">
                              <div class="input-group-addon">to</div>
                              <input type="text" name="to" placeholder="Select Date.." class="form-control" id="secondRangeInput">  
                          </div>
                       </fieldset>

                       <fieldset class="form-group ml-1" style="width: 15%;">
                       <span style="color: #5d5d5d; font-size: 12px; font-weight: 600;">Has comment ?</span>   
                            <input type="checkbox" id="has_comment" name="has_comment" @if($has_comment == 'on') checked="" @endif> 
                       </fieldset> 
                        
                    </div>
                    
                    <div class="search_filter_box d-flex col-md-12" style="border-top-left-radius: 0; border-top-right-radius: 0;"> 

                      <fieldset class="form-group" style="width: 20%; margin-left: 80%;">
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

        
           <table class="spacing-table table-responsive">
             <tr>
               <th width="8%" class="text-center">Token Ref.</th>
               <th width="20%" class="text-left">Created By</th>
               <th width="20%">Issue</th> 
               {{-- <th width="7%" class="text-center">Priority</th> --}}
               {{-- <th width="12%" class="text-left">Department</th> --}} 
               <th width="15%" class="text-left">Assigned To</th> 
               <th width="10%" class="text-left">Last Activity</th>
               <th width="7%" class="text-left">Status</th> 
               <th width="8%" class="text-left">Action</th>
             </tr>
           </table>  
        </div> 

        <section class="ticket_list">
           <div class="container-fluid">
            <table class="spacing-table">
              <tbody>
               @if($tickets->isEmpty()) 
                <tr>
                  <td colspan="6" class="text-center">
                    <span class="text-center text-danger">No data available !</span>
                  </td> 
                </tr>
                @else 
                @foreach($tickets as $key => $row)
           
            <tr>
                  <td class="text-center" width="8%">
                    @if($row->creator_agent)
                        <strong> 
                           #{{'C'}}{{ $row->ticket_number }} 
                        </strong> 
                    @endif 
                    @if($row->creator_applyuser)
                        <strong> 
                            #{{'A'}}{{ $row->ticket_number }} 
                        </strong> 
                    @endif

                    @if($row->creator_franchise)
                        <strong> 
                            #{{'F'}}{{ $row->ticket_number }} 
                        </strong> 
                    @endif

                    @if($row->created_by_admin)
                        <strong> 
                            #AD{{ $row->ticket_number }} 
                        </strong> 
                    @endif
                    <br> 
                      @if($row->redo > 0) 
                        @for($i=0; $i<$row->redo; $i++)
                         <i class="fa fa-flag-o" data-toggle="tooltip" title="Reopen"  style="color:#0099CC;"></i> 
                        @endfor 
                    @endif 
                  </td>
                  <td width="20%" class="text-left">
                      @if($row->requester_id)
                        @if($row->created_by_requester->attachment_id)
                          <img class="rounded-circle tooltips" src="{{ aws_media_url($row->created_by_requester->attachment_id) }}"  data-toggle="tooltip" title="{{$row->created_by_requester->name}}"  width="40px" height="40px" alt="Creator">
                        @else
                         <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="{{$row->created_by_requester->name}}">
                      @endif

                      @elseif(@$row->creator_agent->company)

                      {{-- @if(@$row->creator_agent->company->logo_media_id != null)
                          <img class="tooltips1" data-toggle="tooltip1" title=" {{ $row->company ? $row->company->name :'' }}" src="{{ media_url($row->creator_agent->company->logo_media_id) }}" alt="{{@$row->company->name}}" style="max-width: 50px; height: 22px;" onerror="this.src='{{ url('/assets/custom/img/nav_logo_crm.png') }}'"/> 
                      @endif --}}
                      <span class="text-justify">{{ cn($row, 'creator_agent.company.name' , '') }}</span>
                      {{-- @else 
                          <img src="{{ url('/assets/custom/img/nav_logo_crm.png') }}" alt="" style="max-width: 180px; height: 65px;" onerror="this.src='{{ no_img() }}'"/>
                      @endif --}}
                      {{-- <img class="tooltips" data-toggle="tooltip" title=" {{ $row->company ? $row->company->name :'' }}" src="{{ url('/assets/custom/img/sams1.png')}}" alt="International Education Counselling Centre (IECC)" style="max-width: 50px; height: 22px;" onerror="this.src='{{ url('/assets/custom/img/sams1.png')}}'"> --}}

                       {{-- @if($row->creator_agent->attachment_id)
                          <img class="rounded-circle tooltips" src="{{ aws_media_url($row->creator_agent->attachment_id) }}"  data-toggle="tooltip" title="Created By {{$row->creator_agent->name}}"  width="40px" height="40px" alt="Creator">
                          @else
                          <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="Created By {{$row->creator_agent->name}}"> 
                      @endif --}}

                      {{-- @elseif(@$row->creator_franchise->company) --}}
                      @elseif(@$row->creator_franchise)

                      {{-- @if(@$row->creator_agent->company->logo_media_id != null)
                          <img class="tooltips1" data-toggle="tooltip1" title=" {{ $row->company ? $row->company->name :'' }}" src="{{ media_url($row->creator_agent->company->logo_media_id) }}" alt="{{@$row->company->name}}" style="max-width: 50px; height: 22px;" onerror="this.src='{{ url('/assets/custom/img/nav_logo_crm.png') }}'"/> 
                      @endif --}}
                     {{--  <span class="text-justify franchise-company">{{ cn($row, 'creator_franchise.company.name' , '') }}</span>  --}}

                      <span class="text-justify franchise-company">{{ 'SAMS FRANCHISE' }}</span> 

                      {{-- @elseif(@$row->creator_applyuser->company) --}}
                      @elseif(@$row->creator_applyuser)
                      {{--   <span class="text-justify applyuser-company">{{ cn($row, 'creator_applyuser.company.name' , '') }} --}}
                       <span class="text-justify applyuser-company">{{ 'SAMS APPLY' }}</span> 
                      @else
                        {{-- @if($row->created_by_admin->attachment_id)
                          <img class="rounded-circle tooltips" src="{{ aws_media_url($row->created_by_admin->attachment_id) }}"  data-toggle="tooltip" title="{{$row->created_by_admin->name}}"  width="40px" height="40px" alt="Creator" onerror="this.src='{{ 'SAMS' }}'">
                          @else
                          <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="{{$row->created_by_admin->name}}">
                          @endif --}}
                           <span class="ml-1">{{ $row->created_by_admin ? $row->created_by_admin->name : ''}}</span> 
                      @endif

                     
                  </td>
                  <td width="20%" class="text-left">

                   {{-- <p class="tooltips text-dark text-justify" data-toggle="tooltip" title="{{ $row->description }}"> {{ \Illuminate\Support\Str::limit($row->description, $limit = 40, $end = '...') }} </p> --}}
                    {{--  {{substr($row->subject,0,30).' ...'}} --}}

                    {{ $row->problem_area ? $row->problem_area->area :'' }} 

                    @if($row->child_problem_area)
                    <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                         {{ $row->child_problem_area ? $row->child_problem_area->area :'' }}
                    @endif


                  </td> 
                  
                 {{--  <td width="7%" class="text-left"> 
                    @if($row->ticket_priority)
                      <span class="priority" style="background:{{ $row->ticket_priority ? $row->ticket_priority->color :'' }};">{{ $row->ticket_priority ? $row->ticket_priority->name : ''}}</span>
                       @endif --}}
                    {{-- <span style="display: flex;">
                      @if($row->ticket_priority)
                      <input type="color" disabled value="{{ $row->ticket_priority ? $row->ticket_priority->color :'' }}" style="width: 20px;height: 20px; border-radius: 50%; border-color:#ffffff; position: relative;margin-right: 5px; "> 
                      {{ $row->ticket_priority ? $row->ticket_priority->name :''}}</span>
                      @endif --}}
                 {{--  </td> --}}

                  {{-- <td width="12%" class="text-left"> 
                      {{$row->department_types ? $row->department_types->department :''}}
                  </td> --}}
                  <td class="text-center" width="15%"> 
                    {{-- @if(Auth::guard('admin')->user()->type ==1 && $row->status !="close" || Auth::guard('admin')->user()->type ==2 && Auth::guard('admin')->user()->is_supervisor ==1  &&  $row->status !="close" || Auth::guard('admin')->user()->type ==3 && Auth::guard('admin')->user()->is_supervisor ==1  &&  $row->status !="close" || Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor ==1  &&  $row->status !="close" || Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor ==1  && $row->status !='fixed' &&  $row->status !="close") --}}

                    @if(Auth::guard('admin')->user()->can('token_active:154') && Auth::guard('admin')->user()->is_supervisor ==1  &&  $row->status !="close")
                      <select class="form-control form-control-sm assigned_to" name="assigned_to" id="assigned_to" data-uid="{{$row->id}}" data-ticket="{{$row->ticket_number}}">
                          <option value="" selected="" disabled="">Not Assigned</option>
                          @foreach($users as $user)
                          <option value="{{ $user->id }}" data-name="{{ $user->name }}"  @if($row->assigned_to == $user->id){{'selected'}}@endif >{{ $user->name }}</option>
                          @endforeach
                      </select>

                      @else

                        @if($row->status =="open")
                          &nbsp;
                        @else
                        @if($row->assigned_user) 
                         <img class="rounded-circle tooltips" src="{{ aws_media_url($row->assigned_user->attachment_id) }}"  data-toggle="tooltip" title="{{ $row->assigned_user->name }}"  width="40px" height="40px" alt="Creator" onerror="this.src='{{ no_img() }}';">
                        @else
                        <img class="img-responsive rounded-circle tooltips" src="{{ asset('images/test/12.jpg') }}" width="20px" height="20px" data-toggle="tooltip" title="{{$row->assigned_user ? $row->assigned_user->name :''}}">
                        @endif 
                        @endif
                      @endif
                  </td>

                  <td width="10%" class="text-left"> 
                     @if($row->last_activity)
                    @foreach($row->last_activity as $activity)
                      @if($loop->last)
                        {{ Carbon\Carbon::parse($activity->created_at)->setTimezone(admin_local_tz())->diffForHumans() }} 
                      @endif
                    @endforeach 
                    @endif
                  </td> 

                  <td width="7%" class="text-center">
                    @if($row->status=="open")
                         <label class="label label-success" style="background: #00a8ff;padding: .70em .4em;font-size: 10px;font-weight: 400;">Open</label> 
                     @endif
                      @if($row->status =="assigned")
                         <label class="label label-success" style="background: #adb7be;padding: .70em .4em;font-size: 10px;font-weight: 400;">Assigned</label>
                     @endif
                      @if($row->status =="in_process")
                       <label class="label label-success" style="background: darkorange;padding: .70em .4em;font-size: 10px;font-weight: 400;">Working</label>
                        
                     @endif
                     @if($row->status =="fixed")
                      <label class="label label-success" style="background: #46c35f;padding: .70em .4em;font-size: 10px;font-weight: 400;">Fixed</label> 
                     @endif 
                  </td> 
                   
                  <td width="8%" class="text-center"> 

                    <div class="tabledit-toolbar btn-toolbar" style="justify-content: center;">
                       <div class="btn-group btn-group-sm" style="float: none;">
                        @if(Auth::guard('admin')->user()->id ==$row->creator_admin_id && Auth::guard('admin')->user()->id ==$row->assigned_to || Auth::guard('admin')->user()->id ==$row->assigned_to ) 
                            @if($row->status =="assigned")
                            <span class="btn btn-sm btn-default ticket_start" value="in_process" data-id="{{ $row->id }}" data-ticket="{{ $row->ticket_number }}" data-toggle="tooltip"  title="Start working on this token" style="float: none; padding: 0 3px; background: #fff; border: none; position: relative; margin-right: 3px;">
                                <i class="fa fa-play" aria-hidden="true" style="color: #c3c3c3;"></i>
                            </span>
                            @endif
                            @if($row->status =="in_process") 
                            <span class="btn btn-sm btn-default ticket_finish" value="fixed" data-id="{{ $row->id }}" data-ticket="{{ $row->ticket_number }}" data-toggle="tooltip" title="Finished this token now." style="float: none; padding: 0 3px; background: #fff; border: none; margin-right: 6px;color: red;">
                                <span class="fa fa-check" style="color: #c3c3c3;font-size: 16px;"></span>
                            </span>
                            @endif
                          @endif
                         {{--  @if(Auth::guard('admin')->user()->type ==1 || Auth::guard('admin')->user()->is_supervisor ==1 || Auth::guard('admin')->user()->id ==$row->requester_id || Auth::guard('admin')->user()->id ==$row->creator_admin_id) --}}

                         @if(Auth::guard('admin')->user()->can('token_active:154') && Auth::guard('admin')->user()->is_supervisor ==1 || Auth::guard('admin')->user()->can('token_active:154') && Auth::guard('admin')->user()->id ==$row->requester_id || Auth::guard('admin')->user()->can('token_active:154') &&  Auth::guard('admin')->user()->id ==$row->creator_admin_id)
                              @if($row->status =='fixed')
                            <div class="btn-group">
                                <span data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-close" data-toggle="tooltip" data-original-title="Close or Reopen this token" style="color: #c3c3c3;font-size: 16px;margin-right: 6px;cursor: pointer;"></i>
                                </span>
                                <div class="dropdown-menu">
                                  <ul>
                                    <li>
                                      <a class="status-dropdown" data-ticket="{{$row->ticket_number}}" href="{{ route('admin.ticket-close-status-update', ['ticket_id'=>$row->id]) }}"><i class="fa fa-circle mr-1"></i>Close</a>
                                    </li>
                                    <li>
                                      <a class="open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$row->id])}}" data-title="Reopen Token #{{ $row->ticket_number}}"><i class="fa fa-circle mr-1"></i>Reopen</a>
                                    </li>
                                  </ul>
                                </div>
                              </div>
                              @endif
                          @endif

                        <a href="{{ route('admin.tickets-details', $row->id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;">
                             <span class="fa fa-search mr-1"></span>
                        </a> 

                         {{-- {!! Form::model($tickets, ['method' => 'delete', 'route' => ['admin.manage-tickets.destroy', $row->id], 'class' =>'btn btn-sm btn-inline btn-danger form-delete', 'data-ticket' =>"$row->ticket_number" ,'data-toggle' => 'tooltip','title' => 'Delete']) !!}
                                {!! Form::hidden('id', $row->id) !!}
                                    <span class="fa fa-trash delete"></span>
                                {!! Form::close() !!}  --}}

                        </div>
                   </div>

                  </td>
                </tr>
             
                @endforeach
                @endif 
                
              </tbody>
            </table>
          </div>

          {{-- <div class="card-footer">
            <div class="text-center custom_pagaination float-left m-0">
                {{ $tickets->appends(request()->all())->links() }}
             </div>                      
          </div> --}}
      </section>   
       
    </div><!--.container-fluid-->
</div><!--.page-content--> 
 
@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
   {{--  <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/rangePlugin.js"></script>
    
    <script type="text/javascript">

      $(document).ready(function () {
            
            $('.input-daterange input').flatpickr({
                     
                  "plugins": [new rangePlugin({ input: "#secondRangeInput"})]

            });

            
        });
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
            //$("input[type='checkbox']").rcSwitcher();
            // $('.table').DataTable();
        });
        $('.modal_view').on('click', function(){
            var link = $(this).data('link');
            modal_call('Level Details',link); //modal_call(title,route);
        });

        // $("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
        //         var id = $(this).data('id');
        //         var urll="{{ url('admin/default-remarks/status') }}/"+id;
        //         var msg_success = 'Status Updated Successfully.';
        //         var msg_error = 'Something went wrong!';
        //         $.ajax({
        //             url:urll,
        //             success: function(data){
        //                notify('success',msg_success);
        //             },
        //             error: function (data) {
        //                 notify('error',msg_error);
        //             }
        //         });
        //     },
        // });
    </script>

    <script type="text/javascript">
        $('.form-delete').click(function(e){
            e.preventDefault();
            $form = $(this);
            var ticket_number = $(this).data('ticket');
             
            swal({
                title: "Are you sure?",
                text: "You will not be able to recover this token #" + ticket_number + "?",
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

    <script type="text/javascript">
        $(function(){

          //Status schanges confirmation
        $('.status-dropdown').on('click', function(event){

            event.preventDefault();
            let url=$(this).attr('href');
            var ticket_number = $(this).data('ticket'); 

            swal({
                title: "Are you sure?", 
                text: "Do you want to close ticket #"+ticket_number+" ?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn btn-md btn-danger",
                cancelButtonClass: 'btn btn-md btn-light',
                confirmButtonText: "Yes"
            }, function(isConfirm){

                if(isConfirm) window.location.href=url;

            });

        });
        //End of status change confirmation

            $('.product_id').on('change', function(e){ 

               var asign = $(this).val(); 
               var id =  $(this).data('id'); 
               var ticket_number = $(this).data('ticket'); 
               urll = "{{ url('admin/admins/manage-tickets/product')}}/"+id+"/"+asign;
               var msg_success = 'Product updated Successfully.';
               var msg_error = 'Something went wrong!';

                swal({
                    title: "Are you sure?", 
                    text: "Do you want to change ticket #"+ticket_number+" ?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-sm btn-danger",
                    cancelButtonClass: 'btn btn-sm btn-light',
                    confirmButtonText: "Yes"
                }, function(isConfirm){

                     if(isConfirm) {
                         $.ajax({
                            url:urll,
                            success: function(data){
                               notify('success',msg_success);
                               window.location.reload();
                            },
                            error: function(data){
                                notify('error',msg_error);
                            }
                        });
                     }

                });
               

            });

            $('.assigned_to').on('change', function(e){ 
                
               var asign = $(this).val();  
               var id =  $(this).data('uid');
               var ticket_number =$(this).data('ticket');  
               var name = ($(this).find(':selected').data("name")); 
               
               urll = "{{ url('admin/admins/manage-tickets/assign')}}/"+id+"/"+asign;
               var msg_success = " #"+ticket_number+" ticket assigned \""+name+"\" Successfully.";
               var msg_error = 'Something went wrong!';

                swal({
                    title: "Are you sure?", 
                    text: "Do you want to assign ticket #"+ticket_number+" to "+name+"?", 
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-md btn-danger",
                    cancelButtonClass: 'btn btn-md btn-info',
                    confirmButtonText: "Yes"
                }, function(isConfirm){

                    if(isConfirm) {
                        $.ajax({ 
                            url:urll,
                            success: function(data){
                                notify('success',msg_success);
                                window.location.reload();
                            },
                            error: function(data){
                                notify('error',msg_error);
                            }
                             
                        });
                    }

                }); 
            }); 

            $('.assisting').on('change', function(e){ 
                
               var asign = $(this).val();  
               var id =  $(this).data('uid');
               var ticket_number =$(this).data('ticket');
               urll = "{{ url('admin/admins/manage-tickets/assisting')}}/"+id+"/"+asign;
               var msg_success = 'Assigned Successfully.';
               var msg_error = 'Something went wrong!';

                swal({
                    title: "Are you sure?", 
                    text: "Do you want to change ticket #"+ticket_number+" ?", 
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-sm btn-danger",
                    cancelButtonClass: 'btn btn-sm btn-light',
                    confirmButtonText: "Yes"
                }, function(isConfirm){

                    if(isConfirm) {
                        $.ajax({ 
                            url:urll,
                            success: function(data){
                                notify('success',msg_success);
                                window.location.reload();
                            },
                            error: function(data){
                                notify('error',msg_error);
                            }
                             
                        });
                    }

                }); 
            }); 


            $('.status').on('change', function(e){
               var asign = $(this).val(); 
               var id =  $(this).data('id');
               var ticket_number = $(this).data('ticket');
               urll = "{{ url('admin/admins/manage-tickets/status')}}/"+id+"/"+asign;
               var msg_success = 'Status changed Successfully.';
               var msg_error = 'Something went wrong!';

                swal({
                    title: "Are you sure?", 
                    text: "Do you want to change ticket #"+ticket_number+" ?", 
                    // \""+item.product_name+"\". 
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-sm btn-danger",
                    cancelButtonClass: 'btn btn-sm btn-light',
                    confirmButtonText: "Yes"
                }, function(isConfirm){

                    if(isConfirm){
                        $.ajax({
                            url:urll,
                            success: function(data){
                               notify('success',msg_success);
                               window.location.reload();
                            },
                            error: function(data){
                                notify('error',msg_error);
                            }
                        });
                    }

                }); 

            });

              // Ticket status change on in-process

          $('.ticket_start').on('click', function(e){ 

              var self =$(this); 
              var id =$(this).data('id');
              //var value =$(this).val(); 

              var ticket_number =$(this).data('ticket');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id,
                //'status':value
             }  
             swal({
                  title: "Are you sure?", 
                  text: "Do you want to start working on the ticket #"+ticket_number+" ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-md btn-danger",
                  cancelButtonClass: 'btn btn-md btn-light',
                  confirmButtonText: "Yes"
                }, function(isConfirm){

                     if(isConfirm) {
                         $.post("{{ route('admin.ajax-post', ['name'=>'ticket_start_update'])}}" ,form_data).done(function(res){ 

                              pop_up_msg(res.msg);
                              window.location.reload();

                        }).fail(function(error){

                              let msg='Sorry!, form submission failed try again later.';

                              if(error.responseJSON.msg){
                                  msg=error.responseJSON.msg;
                              }

                              pop_up_msg(msg, 'error');  
                        }); 
                     } 
                }); 
            });


          // Ticket status change on finish

          $('.ticket_finish').on('click', function(e){ 

              var self =$(this); 
              
              var id =$(this).data('id');
              //var value =$(this).val();

              var ticket_number =$(this).data('ticket');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id,
                //'status':value
             }  
             swal({
                  title: "Are you sure?", 
                  text: "Do you want to finish working on the ticket #"+ticket_number+" ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-md btn-danger",
                  cancelButtonClass: 'btn btn-md btn-light',
                  confirmButtonText: "Yes"
                }, function(isConfirm){

                     if(isConfirm) {
                         $.post("{{ route('admin.ajax-post', ['name'=>'ticket_finish_update'])}}" ,form_data).done(function(res){ 

                              pop_up_msg(res.msg);
                              window.location.reload();

                        }).fail(function(error){

                              let msg='Sorry!, form submission failed try again later.';

                              if(error.responseJSON.msg){
                                  msg=error.responseJSON.msg;
                              }

                              pop_up_msg(msg, 'error');  
                        }); 
                     } 
                }); 
            });

          


          // Ticket status change on close

          $('.ticket_close').on('click', function(e){ 

              var self =$(this); 
              
              var id =$(this).data('id');
              var value =$(this).val();

              var ticket_number =$(this).data('ticket');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id,
                'status':value
             }  
             swal({
                  title: "Are you sure?", 
                  text: "The ticket #"+ticket_number+" is resolved and close it ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-md btn-danger",
                  cancelButtonClass: 'btn btn-md btn-light',
                  confirmButtonText: "Yes"
                }, function(isConfirm){

                     if(isConfirm) {
                         $.post("{{ route('admin.ajax-post', ['name'=>'ticket_close_update'])}}" ,form_data).done(function(res){ 

                              pop_up_msg(res.msg);
                              window.location.reload();

                        }).fail(function(error){

                              let msg='Sorry!, form submission failed try again later.';

                              if(error.responseJSON.msg){
                                  msg=error.responseJSON.msg;
                              }

                              pop_up_msg(msg, 'error');  
                        }); 
                     } 
                }); 
            });

        });
        
    </script>

    <script type="text/javascript">
       
    </script>
    @include('admin.elements.info_modal')
@endpush
@endsection