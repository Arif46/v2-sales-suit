@extends('admin.layouts.admin')

@section('content')
@push('css-head')
   {{--  <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}"> --}}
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
  background-color: #05735a !important;
  color: #fff !important;
  border-color:#05735a !important;
} 

.btn-ticket:hover{
  color: #05735a !important;
  background-color: #fff !important;
  border-color: #05735a !important; 
}
 

.btn-ticket-rounded{ 
  border-radius:25px;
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

/*.btn-danger.btn-outline {
    color: #d9534f;
}

.btn-danger.btn-outline:hover {
    color: #fff;
}*/
</style>
@endpush
<div class="page-content" style="padding-top: 50px;">
    <div class="container-fluid">
        <div class="col" style="float:left;position: sticky;top: 50px;background-color: #f2f3f5;padding-top: 50px;">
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
            <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell"> 
                        <span class="badge badge-primary" style="background: none !important;font-size: 18px !important; font-weight: 700; padding: .5rem 0.2rem !important; color: rgb(253 137 22) !important;">Ticket List</span>
                    </div>
                    <div class="tbl-cell"> 
                      <button class="btn btn-sm btn-ticket btn-rounded pull-right open_modal_page  hand p-3 tooltips" data-url="{{ route('admin.modal-get',['name'=>'add_ticket_form'])}}" data-title="Create Ticket" style="font-size:15px;" data-toggle="tooltip"  title="New Ticket Create"><i class="fa fa-plus"></i> New ticket</button> 
                    </div>
                </div>
            </div>
        </header>

        
           <table class="spacing-table table-responsive">
             <tr>
               <th width="4%" class="text-center"></th>
               <th width="9%">Subject</th>
               <th width="12%" class="text-center">Ticket</th>
              {{--  <th width="11%" class="text-center">Product</th> --}}
              {{--  <th width="9%" class="text-center">Tags</th> --}}
               <th width="9%" class="text-center">Priority</th>
               <th width="11%" class="text-center">Department</th>
               <th width="16%" class="text-center">Assigned</th>
               <th width="6%" class="text-center">Status</th>
               <th width="12%" class="text-left">Last Activity</th>
              {{--  <th width="14%" class="text-center">Processing</th>  --}}
               <th width="18%" class="text-center">Action</th>
             </tr>
           </table>  
        </div> 

        <section class="ticket_list">
           <div class="container-fluid">
            <table class="spacing-table">
              <tbody>
                @if(!count($tickets)) 
                <tr>
                  <td colspan="6" class="text-center">
                    <span class="text-center text-danger">No data available !</span>
                  </td> 
                </tr>
                @elseif(count($tickets) > 0)
                @foreach($tickets as $key => $row)
 
                {{--Start Admin && Super Admin User --}}
                @if(Auth::guard('admin')->user()->type ==1 && $row->status !="close" || Auth::guard('admin')->user()->type ==2 && Auth::guard('admin')->user()->is_supervisor ==1  &&  $row->status !="close" || Auth::guard('admin')->user()->type ==3 && Auth::guard('admin')->user()->is_supervisor ==1  &&  $row->status !="close" || Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor ==1  &&  $row->status !="close" || Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor ==1  && $row->status !='fixed' &&  $row->status !="close")
                <tr>
                  <td width="4%">
                      @if($row->requester_id)
                        @if($row->created_by_requester->attachment_id)
                          <img class="rounded-circle tooltips" src="{{ media_url($row->created_by_requester->attachment_id) }}"  data-toggle="tooltip" title="{{$row->created_by_requester->name}}"  width="40px" height="40px" alt="Creator">
                        @else
                         <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="{{$row->created_by_requester->name}}">
                      @endif

                      @else

                      @if($row->created_by_admin->attachment_id)
                      <img class="rounded-circle tooltips" src="{{ media_url($row->created_by_admin->attachment_id) }}"  data-toggle="tooltip" title="{{$row->created_by_admin->name}}"  width="40px" height="40px" alt="Creator">
                      @else
                      <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="{{$row->created_by_admin->name}}">
                      @endif
                      @endif
                  </td>
                  <td width="9%" class="text-justify"> {{substr($row->subject,0,30).' ...'}}</td> 
                  <td class="text-center" width="12%">
                    #<strong>{{ $row->ticket_number }}</strong><br>
                    @if($row->redo > 0)

                        @for($i=0; $i<$row->redo; $i++)
                         <i class="fa fa-flag-o" data-toggle="tooltip" title="Reopen"  style="color:#0099CC;"></i> 
                        @endfor 
                    @endif 
                  </td>
                   {{-- <td width="9%" class="text-justify"> 
                    @if($row->ticketTags)
                        @foreach($row->ticketTags as $row)
                          <span class="badge badge-success">{{$row->tags_name->title }}</span>
                        @endforeach 
                    @endif
                      
                  </td> --}}
                  <td width="9%" class="text-left"> 
                     {{--  <span class="label label-success font-weight-bold text-uppercase text-dark p-2">{{$row->ticket_product->name}}</span> --}}
                      <span class="label label-success font-weight-bold text-uppercase text-dark p-2">{{$row->ticket_priority ? $row->ticket_priority->name :''}}</span>  
                  </td>

                  <td width="11%" class="text-left"> 
                      <span class="label label-warning font-weight-bold text-uppercase text-dark p-2">{{$row->department_types ? $row->department_types->department :''}}</span>  
                  </td>
                  <td class="text-center" width="16%">
                      <select class="form-control form-control-sm assigned_to" name="assigned_to" id="assigned_to" data-uid="{{$row->id}}" data-ticket="{{$row->ticket_number}}">
                          <option value="" selected="" disabled="">Not Assigned</option>
                          @foreach($users as $user)
                          <option value="{{ $user->id }}" data-name="{{ $user->name }}"  @if($row->assigned_to == $user->id){{'selected'}}@endif >{{ $user->name }}</option>
                          @endforeach
                      </select>
                  </td>

                  <td width="6%" class="text-center">
                      @if($row->status=="open")
                         <span class="label label-secondary font-weight-bold text-uppercase text-dark p-2">Open</span> 
                     @endif
                      @if($row->status =="assigned")
                         <span class="label label-secondary font-weight-bold text-uppercase text-dark  p-2">Assigned</span>
                     @endif
                      @if($row->status =="in_process")
                       <span class="label label-secondary font-weight-bold text-uppercase text-dark p-2">Working</span>
                        
                     @endif
                     @if($row->status =="fixed")
                      <span class="label label-secondary font-weight-bold text-uppercase text-dark p-2">Fixed</span> 
                     @endif
                  </td>
                  
                  <td width="12%" class="text-center"> 
                    @if($row->last_activity)
                    @foreach($row->last_activity as $activity)
                      @if($loop->last)
                        {{ Carbon\Carbon::parse($activity->created_at)->diffForHumans() }} 
                      @endif
                    @endforeach 
                    @endif
                  </td> 
                   
                  <td width="18%" class="text-center"> 

                     {{-- @if(Auth::guard('admin')->user()->type==1 || Auth::guard('admin')->user()->is_supervisor==1)
                      <span data-url="{{ route('admin.modal-get', ['name'=>'edit_ticket_form','ticket_id'=>$row->id])}}" data-title="{{ 'Edit Ticket No : '. $row->ticket_number }}" class="open_modal_page action_btn mr-1" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-pencil"> </i></span>
                      @endif --}}

                      {{-- {!! Form::model($packages, ['method' => 'delete', 'route' => ['delete_ticket', $row->id], 'class' =>'q_remark_btn form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
                      {!! Form::hidden('id', $row->id) !!}
                          <span class="fa fa-trash"></span>
                      {!! Form::close() !!} --}}
                     

                     <div style="float:left; margin-left: 20px;">
                           @if(Auth::guard('admin')->user()->id ==$row->creator_admin_id && Auth::guard('admin')->user()->id ==$row->assigned_to || Auth::guard('admin')->user()->id ==$row->assigned_to) 
                                 @if($row->status =="assigned")
                                    <span class="number">
                                        <button class="btn btn-sm btn-info2 btn-rounded ticket_start tooltips" value="in_process" data-id="{{$row->id}}" data-ticket="{{ $row->ticket_number }}" data-toggle="tooltip"  title="Start working on this ticket">Start</button> 
                                    </span>
                                  @endif

                                  @if($row->status =="in_process")  
                                      <span class="number mt-2">
                                          <button class="btn btn-sm btn-info2 btn-rounded ticket_finish tooltips" value="fixed" data-id="{{ $row->id }}" data-ticket="{{ $row->ticket_number }}" data-toggle="tooltip" title="Finished this ticket now.">Finish</button>
                                     </span>
                                  @endif
                            @endif
                        </div>

                        <div style="float:left;margin-left:74px;margin-top: -30px;">
                          @if(Auth::guard('admin')->user()->type ==1 || Auth::guard('admin')->user()->is_supervisor ==1)
                              @if($row->status =='fixed')
                                <div class="dropdown fixed" style="position: static">  
                                  <button class="btn btn-sm dropdown-toggle btn-info2 btn-rounded save_btn_new tooltips" id="dd-header-add" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="margin-left: 50px;" data-toggle="tooltip" title="Close or Reopen this ticket">
                                  {{-- <i class="fa fa-plus" style="font-size: small;"></i> --}} <span style="margin-right: 5px;">Close</span>
                                  <span style="border-left: 1px solid #898b90; position: static;">&nbsp;</span>
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="dd-header-add" id="new_drop" style="margin-left: -65px !important;"> 
                                    <a class="dropdown-item status-dropdown" data-ticket="{{$row->ticket_number}}" href="{{ route('ticket-close-status-update', ['ticket_id'=>$row->id]) }}"><div><span><i class="fa fa-close"></i></span><span class="drop_text"> Close</span></div>
                                    </a>
                                    <a class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$row->id])}}" data-title="Reopen Ticket #{{ $row->ticket_number}}"><div><span><i class="fa fa-pencil-square-o"></i></span><span class="drop_text"> Reopen</span></div>
                                   </a> 
                                </div>
                              </div> 
                            @endif
                          @endif
                         </div>

                         <div style="float:left; margin-left:65px;"> 
                        <a href="{{ route('tickets-details', $row->id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: large;border-bottom: 1px solid #fff;">
                             <span class="fa fa-search mr-1"></span>
                        </a> 
                     </div>  
                  </td>
                </tr> 
                @endif 
                {{--End Admin && Super Admin User --}} 

                {{--Start Normal User --}}
                @if(Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1 && $row->status !='fixed' &&  $row->status !="close" || Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1 && Auth::guard('admin')->user()->id ==$row->creator_admin_id && $row->status =='fixed' &&  $row->status !="close" || Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1 && Auth::guard('admin')->user()->id ==$row->requester_id &&  $row->status !="close" || Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1 && Auth::guard('admin')->user()->id ==$row->assigned_to  && $row->status !='fixed' && $row->status !="close" || Auth::guard('admin')->user()->type ==3 && Auth::guard('admin')->user()->is_supervisor !=1 && $row->status !='fixed' &&  $row->status !="close" || Auth::guard('admin')->user()->type ==3 && Auth::guard('admin')->user()->is_supervisor !=1 && Auth::guard('admin')->user()->id ==$row->creator_admin_id && $row->status =='fixed' &&  $row->status !="close" || Auth::guard('admin')->user()->type ==3 && Auth::guard('admin')->user()->is_supervisor !=1 && Auth::guard('admin')->user()->id ==$row->requester_id &&  $row->status !="close" || Auth::guard('admin')->user()->type ==3 && Auth::guard('admin')->user()->is_supervisor !=1 && Auth::guard('admin')->user()->id ==$row->assigned_to  && $row->status !='fixed' && $row->status !="close" || Auth::guard('admin')->user()->type ==2 && Auth::guard('admin')->user()->is_supervisor !=1 && $row->status !='fixed' &&  $row->status !="close" || Auth::guard('admin')->user()->type ==2 && Auth::guard('admin')->user()->is_supervisor !=1 && Auth::guard('admin')->user()->id ==$row->creator_admin_id && $row->status =='fixed' &&  $row->status !="close" || Auth::guard('admin')->user()->type ==2 && Auth::guard('admin')->user()->is_supervisor !=1 && Auth::guard('admin')->user()->id ==$row->requester_id &&  $row->status !="close" || Auth::guard('admin')->user()->type ==2 && Auth::guard('admin')->user()->is_supervisor !=1 && Auth::guard('admin')->user()->id ==$row->assigned_to  && $row->status !='fixed' && $row->status !="close") 
                    <tr>
                      <td width="4%">
                          @if($row->requester_id)
                        @if($row->created_by_requester->attachment_id)
                          <img class="rounded-circle tooltips" src="{{ media_url($row->created_by_requester->attachment_id) }}"  data-toggle="tooltip" title="{{$row->created_by_requester->name}}"  width="40px" height="40px" alt="Creator">
                        @else
                         <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="{{$row->created_by_requester->name}}">
                      @endif

                      @else
                      
                      @if($row->created_by_admin->attachment_id)
                      <img class="rounded-circle tooltips" src="{{ media_url($row->created_by_admin->attachment_id) }}"  data-toggle="tooltip" title="{{$row->created_by_admin->name}}"  width="40px" height="40px" alt="Creator">
                      @else
                      <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="{{$row->created_by_admin->name}}">
                      @endif
                      @endif
                      </td>
                      <td width="9%" class="text-justify"> {{substr($row->subject,0,30).' ...'}}</td> 
                      <td class="text-center" width="12%">
                        #<strong>{{ $row->ticket_number }}</strong><br>
                         @if($row->redo > 0) 
                            @for($i=0; $i<$row->redo; $i++)
                              <i class="fa fa-flag-o" data-toggle="tooltip" title="Reopen"  style="color:#0099CC;"></i>
                            @endfor 
                         @endif
                      </td>
                      {{--  <td width="9%" class="text-justify"> 
                        @if($row->ticketTags)
                            @foreach($row->ticketTags as $row)
                              <span class="badge badge-success">{{$row->tags_name->title }}</span>
                            @endforeach 
                        @endif 
                      </td>  --}}

                      <td width="9%" class="text-left"> 
                         {{--  <span class="label label-success font-weight-bold text-uppercase text-dark p-2">{{$row->ticket_product->name}}</span> --}}
                         <span class="label label-success font-weight-bold text-uppercase text-dark p-2">{{$row->ticket_priority ? $row->ticket_priority->name :''}}</span>  
                      </td>

                      <td width="11%" class="text-left"> 
                          <span class="label label-warning font-weight-bold text-uppercase text-dark p-2">{{$row->department_types ? $row->department_types->department :''}}</span>  
                      </td>
                      <td width="16%" class="text-left">
                        @if($row->status =="open")
                          &nbsp;
                        @else
                        @if($row->assigned_user) 
                         <img class="rounded-circle tooltips" src="{{ media_url($row->assigned_user->attachment_id) }}"  data-toggle="tooltip" title="{{ $row->assigned_user->name }}"  width="40px" height="40px" alt="Creator">  
                        @endif 
                        @endif
                      </td> 

                      <td width="6%" class="text-left">
                         @if($row->status =="open")
                         <span class="label label-secondary font-weight-bold text-uppercase text-dark p-2">Open</span> 
                         @endif
                          @if($row->status =="assigned")
                             <span class="label label-secondary font-weight-bold text-uppercase text-dark  p-2">Assigned</span>
                         @endif
                          @if($row->status =="in_process")
                           <span class="label label-secondary font-weight-bold text-uppercase text-dark p-2">Working</span>
                            
                         @endif
                         @if($row->status =="fixed")
                          <span class="label label-secondary font-weight-bold text-uppercase text-dark p-2">Fixed</span> 
                         @endif
                      </td>
                       <td width="12%" class="text-center"> 
                          @if($row->last_activity)
                            @foreach($row->last_activity as $activity)
                              @if($loop->last)
                                {{ Carbon\Carbon::parse($activity->created_at)->diffForHumans() }} 
                              @endif
                            @endforeach 
                          @endif
                      </td>   

                      <td width="18%" class="text-left"> 

                        <div style="float:left; margin-left: 60px;">
                          @if(Auth::guard('admin')->user()->is_supervisor ==1 || Auth::guard('admin')->user()->id ==$row->assigned_to || Auth::guard('admin')->user()->id ==$row->creator_admin_id && Auth::guard('admin')->user()->id ==$row->assigned_to)
                                 @if($row->status =="assigned")
                                    <span class="number">
                                        <button class="btn btn-sm btn-info2 btn-rounded ticket_start tooltips" value="in_process" data-id="{{$row->id}}" data-ticket="{{ $row->ticket_number }}" data-toggle="tooltip"  title="Start working on this ticket">Start</button> 
                                    </span>
                                  @endif

                                  @if($row->status =="in_process")  
                                      <span class="number mt-2">
                                          <button class="btn btn-sm btn-info2 btn-rounded ticket_finish tooltips" value="fixed" data-id="{{ $row->id }}" data-ticket="{{ $row->ticket_number }}" data-toggle="tooltip" title="Finished this ticket now.">Finish</button>
                                     </span>
                                  @endif
                            @endif
                        </div>
                         <div style="float:left;margin-left:-34px;margin-top: -4px;">
                          @if(Auth::guard('admin')->user()->id ==$row->requester_id || Auth::guard('admin')->user()->id ==$row->creator_admin_id )
                              @if($row->status =='fixed')
                                <div class="dropdown fixed" style="position: static">  
                                  <button class="btn btn-sm dropdown-toggle btn-info2 btn-rounded save_btn_new tooltips" id="dd-header-add" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="margin-left: 50px;" data-toggle="tooltip" title="Close or Reopen this ticket">
                                  {{-- <i class="fa fa-plus" style="font-size: small;"></i> --}} <span style="margin-right: 5px;">Close</span>
                                  <span style="border-left: 1px solid #898b90; position: static;">&nbsp;</span>
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="dd-header-add" id="new_drop" style="margin-left: -65px !important;"> 
                                    <a class="dropdown-item status-dropdown" data-ticket="{{$row->ticket_number}}" href="{{ route('ticket-close-status-update', ['ticket_id'=>$row->id]) }}"><div><span><i class="fa fa-close"></i></span><span class="drop_text"> Close</span></div>
                                    </a>
                                    <a class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$row->id])}}" data-title="Reopen Ticket #{{ $row->ticket_number}}"><div><span><i class="fa fa-pencil-square-o"></i></span><span class="drop_text"> Reopen</span></div>
                                   </a> 
                                </div>
                              </div> 
                            @endif
                          @endif
                         </div> 

                         <div style="float:left; margin-left:123px; margin-top: 4px;"> 
                               <a href="{{ route('tickets-details', $row->id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="" data-original-title="Details" style="color: #c3c3c3;font-size: large;border-bottom: 1px solid #fff;">
                                 <span class="fa fa-search mr-1"></span>
                              </a> 
                         </div>

                        {{-- <div style="float:left;">
                          <div>
                            @if(Auth::guard('admin')->user()->is_supervisor ==1 || Auth::guard('admin')->user()->id ==$row->assigned_to || Auth::guard('admin')->user()->id ==$row->creator_admin_id && Auth::guard('admin')->user()->id ==$row->assigned_to)
                                 @if($row->status =="assigned")
                                    <span class="number">
                                        <button class="btn btn-sm btn-info2 btn-rounded ticket_start tooltips" value="in_process" data-id="{{$row->id}}" data-ticket="{{ $row->ticket_number }}" data-toggle="tooltip"  title="Start working on this ticket">Start</button> 
                                    </span>
                                  @endif

                                  @if($row->status =="in_process")  
                                      <span class="number mt-2">
                                          <button class="btn btn-sm btn-info2 btn-rounded ticket_finish tooltips" value="fixed" data-id="{{ $row->id }}" data-ticket="{{ $row->ticket_number }}" data-toggle="tooltip" title="Finished this ticket now.">Finish</button>
                                     </span>
                                  @endif
                            @endif
                       @if(Auth::guard('admin')->user()->id ==$row->creator_admin_id )
                           @if($row->status =='fixed')
                              <div class="dropdown fixed" style="position: static">  
                                  <button class="btn btn-sm dropdown-toggle btn-info2 btn-rounded save_btn_new tooltips" id="dd-header-add" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="margin-left: 50px;" data-toggle="tooltip" title="Close or Reopen this ticket">
                                  <i class="fa fa-plus" style="font-size: small;"></i> <span style="margin-right: 5px;">Close</span>
                                  <span style="border-left: 1px solid #898b90; position: static;">&nbsp;</span>
                                  </button>
                                  <div class="dropdown-menu" aria-labelledby="dd-header-add" id="new_drop" style="margin-left: -65px !important;"> 
                                  <a class="dropdown-item status-dropdown" data-ticket="{{$row->ticket_number}}" href="{{ route('ticket-close-status-update', ['ticket_id'=>$row->id]) }}"><div><span><i class="fa fa-close"></i></span><span class="drop_text"> Close</span></div>
                                  </a>
                                  <a class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$row->id])}}" data-title="Reopen Ticket"><div><span><i class="fa fa-pencil-square-o"></i></span><span class="drop_text"> Reopen</span></div>
                                 </a> 
                            </div>
                        </div> 
                        @endif
                        @endif
                          </div>
                          <div>
                            <a href="{{ route('tickets-details', $row->id) }}" target="_blank" data-toggle="tooltip" title="" data-original-title="Details" style="color: #c3c3c3;font-size: large;border-bottom: 1px solid #fff;"> 
                          <span class="fa fa-search mr-1"></span>
                        </a> 
                          </div>
                        </div> --}} 
                      </td>
                    </tr> 
                @endif  
                {{--End Normal User --}}
                @endforeach
                @endif
              </tbody>
            </table>
          </div>
      </section>   
       
    </div><!--.container-fluid-->
</div><!--.page-content--> 
 
@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
   {{--  <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
            $("input[type='checkbox']").rcSwitcher();
            // $('.table').DataTable();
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
              var value =$(this).val();

              var ticket_number =$(this).data('ticket');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id,
                'status':value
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
              var value =$(this).val();

              var ticket_number =$(this).data('ticket');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id,
                'status':value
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