@push('title') Token #{{ $ticket->ticket_number}} details || @endpush
@extends('admin.layouts.admin')

@section('content')
@push('css-head')

<link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/subagent/subagent_style.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">

{{-- For new tab --}}
<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tabs.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tabstyles.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tab_customized.css') }}" />
<script src="{{ asset('/new_tab/js/modernizr.custom.js') }}"></script>
{{-- For new tab --}}

<style type="text/css">
  .page-content{
      font-family: 'Proxima Nova', sans-serif;
      font-size: 12px;
    }

    .top_info{
      min-height: 102px;
    }
    .top_info_upper{
      width: 100%;
      display: flex;
    }
    .top_info_upper .left{
      width: 25%;
      padding: 10px;
      text-align: center;
      padding-left: 0;
    }
    .top_info_upper .right{
      width: 75%;
      padding: 10px;
    }
    .ticket_id{
      font-weight: 600;
      color: rgb(98, 95, 139);
    }
    .ticket_status{
      display: block;
      background: #adb7be;
      color: #fff;
      padding: 5px 0;
      text-transform: uppercase;
      font-size: smaller;
      letter-spacing: 0.2px;
    }
    .ticket_subject{
      font-size: 13px; 
      font-weight: bold; 
      margin-bottom: 7px; 
    }
    .ticket_description{
      color: rgb(166, 168, 170);
    }
    .top_info_lower{
      background: #e8efff;
      min-height: 40px;
      border-bottom-left-radius: .25rem;
      border-bottom-right-radius: .25rem;
      width: 100%;
      display: flex;
    }
    .top_info_lower_child{
      /*width: 24%;*/
      width: 34%;
      padding: 7px;
      border: .5px solid #dedede;
    }
    .top_info_lower_child_last{
      width: 5%;
      padding: 5px;
      text-align: center;
      border: .5px solid #dedede;
    }
    .creator_info{
      width: 100%;
      display: flex;
    }
    .creator_info .left{
      width: 20%;
    }
    .creator_info .right{
      width: 80%;
    }
    .creator_info .left img{
      width: 21px;
      border-radius: 40px;
      border: 1px solid #adb7be;
    }
    .creator_info .right dd, .creator_info dd, .ticket_single_activity dd{
      font-size: 11px;
      color: rgb(166, 168, 170);
      margin-left: 0;
    }
    .creator_info .right dt, .creator_info dt, .ticket_single_activity dt{
      font-weight: 600;
      font-size: 11px;
    }
    .creator_info .right dl, .creator_info dl, .ticket_single_activity dl{
      line-height: 1;
    }
    .priority_dot{
      color: red;
      font-size: initial;
      vertical-align: -webkit-baseline-middle;
    }
    .card_tab_info{
      border: none;
      background: none;
    }
    .ticket_single_comment .creator_info .left{
      width: 4%;
    }
    .ticket_single_comment .creator_info .right{
      width: 96%;
    }
    .ticket_comment_text{
      font-weight: 600;
      font-size: 11px;
      border-top: .5px dashed #e3e8ec;
      margin-top: 10px;
      padding-top: 10px;
    }
    .ticket_single_comment{
      background: #fbfbfb;
      padding: 10px 7px;
      border-radius: 6px;
      margin-bottom: 10px;
      border: .5px solid #e3e8ec;
    }
    .ticket_single_comment:last-child{
      margin-bottom: 0;
    }
    .ticket_single_activity{
      background: #fbfbfb;
      padding: 10px 7px;
      border-radius: 6px;
      margin-bottom: 10px;
      border: .5px solid #e3e8ec;
    }
    .ticket_single_activity:last-child{
      margin-bottom: 0;
    }
    .add_comment_btn{
      position: absolute;
      width: 100px;
      height: 25px;
      border-radius: 40px;
      border: .5px solid #d4d6d8;
      text-align: center;
      top: 7px;
      right: 0;
      cursor: pointer;
    }
    .add_comment_btn .fa{
      font-size: 13px;
      color: #ffffff;
    }

    .right_part .card-header{
      color: rgb(166, 168, 170);
      padding: 10px 15px;
    }
    .right_part .card-body{
      padding: 10px 15px;
      background: #e8efff;
    }
    .last_activity_text{
      color: rgb(253 137 22);
    }
    .form-control-label {
      font-size: 12px;
      font-weight: 500;
      color: #9b9b9b;
      margin-bottom: 3px;
    }
  select.form-control:not([size]):not([multiple]) {
      height: calc(25px + 2px);
      font-size: 13px;
      padding: 0 10px;
    }
    .select2-results__option[aria-selected] {
      cursor: pointer;
      font-size: 12px;
  }
  /*Select2 multiple design*/
    .select2-container--default .select2-search--inline .select2-search__field{
        padding: 0 10px;
        height: calc(1.25rem + -2px);
        font-size: 12px;
        color: #98abc5 !important;
    }
    .select2-results__option[aria-selected] {
        font-size: 12px !important;
        padding: 0 10px;
        font-weight: 300;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice{
        font-size: 12px;
        font-weight: 400;
    }
    .select2-container--arrow .select2-selection--multiple .select2-selection__choice__remove, .select2-container--default .select2-selection--multiple .select2-selection__choice__remove, .select2-container--white .select2-selection--multiple .select2-selection__choice__remove{
        width: 15px;
        font-size: 1.3rem;
    }
    .select2-container--arrow .select2-selection--multiple .select2-selection__choice, .select2-container--default .select2-selection--multiple .select2-selection__choice, .select2-container--white .select2-selection--multiple .select2-selection__choice{
        height: 20px;
        line-height: 19px;
    }
    /*Select2 multiple design*/
    #tags .btn{
      border: solid 1px #c9cdce;
      background: #ffffff;
      color: #404040;
      font-weight: 500;
      font-size: 12px;
      padding: 1px 5px 0px;
      margin-right: 5px;
      margin-bottom: 5px;
    }
  /*New*/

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
    border-radius:4px;
    font-size: 10px;
    text-transform: uppercase; 
     
  }

</style>

@endpush 

<div class="page-content pr-0">
    <div class="container-fluid">   
      <div class="row">
        <div class="col-md-8">
          <div class="card top_info">
            <div class="top_info_upper">
              <div class="left">
                <span class="ticket_id tooltips" ata-toggle="tooltip" title="Token ID: #{{ $ticket->ticket_number }}">#{{ $ticket->ticket_number}}</span>

                {{-- Btn --}}
              @if(Auth::guard('admin')->user()->id ==$ticket->assigned_to) 
                @if($ticket->status =="assigned")
                  <span class="btn btn-sm btn-default ticket_start" value="in_process" data-id="{{ $ticket->id }}" data-ticket="{{ $ticket->ticket_number }}" data-toggle="tooltip"  title="Start working on this {{ $token }}" style="float: none; padding: 0 3px; background: #fff; border: none; position: relative; margin-right: 3px;">
                      <i class="fa fa-play" aria-hidden="true" style="color: #c3c3c3;"></i>
                  </span>
                @endif
                  @if($ticket->status =="in_process") 
                  <span class="btn btn-sm btn-default ticket_finish" value="fixed" data-id="{{ $ticket->id }}" data-ticket="{{ $ticket->ticket_number }}" data-toggle="tooltip" title="Finished this {{ $token }} now." style="float: none; padding: 0 3px; background: #fff; border: none; margin-right: 6px;color: red;">
                      <span class="fa fa-check" style="color: #c3c3c3;font-size: 16px;"></span>
                  </span>
                @endif
              @endif

              @if($ticket->status =='fixed')
                <div class="btn-group">
                    <span data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-close" data-toggle="tooltip" data-original-title="Close or Reopen this token" style="color: #c3c3c3;font-size: 16px;margin-right: 6px;cursor: pointer;"></i>
                    </span>
                    <div class="dropdown-menu">
                      <ul>
                        <li>
                          <a class="status-dropdown" data-ticket="{{$ticket->ticket_number}}" href="{{ route('ticket-close-status-update', ['ticket_id'=>$ticket->id]) }}"><i class="fa fa-circle mr-1"></i>Close</a>
                        </li>
                        <li>
                          <a class="open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$ticket->id])}}" data-title="Reopen Token #{{ $ticket->ticket_number}}"><i class="fa fa-circle mr-1"></i>Reopen</a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  @endif
                {{-- End Btn --}}



              @if($ticket->status =='open')
                  <span class="ticket_status tooltips" data-toggle="tooltip"  title="The status of this {{ $token }} #{{$ticket->ticket_number}} open.">Open</span> 
              @elseif($ticket->status =='assigned')
                  <span class="ticket_status tooltips" data-toggle="tooltip"  title="The status of this {{ $token }} #{{$ticket->ticket_number}} assigned.">Assigned</span>    
              @elseif($ticket->status =='in_process')
                  <span class="ticket_status tooltips" data-toggle="tooltip"  title="The status of this {{ $token }} #{{$ticket->ticket_number}} is working.">Working</span> 
              @elseif($ticket->status =='fixed')
                  <span class="ticket_status tooltips" data-toggle="tooltip"  title="The status of this {{ $token }} #{{$ticket->ticket_number}} finish.">Fixed</span> 
              @elseif($ticket->status =='close')
                  <span class="ticket_status tooltips" data-toggle="tooltip"  title="The status of this {{ $token }} #{{$ticket->ticket_number}} close.">Close</span> 
              @endif
              </div>
              <div class="right">
                {{-- <h3 class="ticket_subject">Test ticket subject</h3> --}}
                <div class="ticket_description">
                  {{ $ticket->description }}
                </div>
                 @if($ticket->media)
                  @php
                    // $count =1;
                    $img_count =0;

                    $comment_ids = model('TicketComment')::where('ticket_id',$ticket->id)->whereNotNull('attachment')->pluck('attachment')->toArray();

                  @endphp
                  @foreach($ticket->media()->whereNotIn('id',$comment_ids)->get() as $key=>$row) 
                  <?php if($img_count == 10) break; ?> 

                  <ul> 
                    <li style="float: left;">
                      @if($row->attachment_by->created_by_requester)

                        <a href="{{ url('admin/download-media/'.$row->id.'/ticket_attachment') }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $row->attachment_by ? $row->attachment_by->created_by_requester->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}"><i class="fa fa-paperclip mr-1"></i>Attachment</a>&nbsp;

                      @elseif($row->attachment_by->created_by_admin) 

                        <a href="{{ url('admin/download-media/'.$row->id.'/ticket_attachment') }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $row->attachment_by ? $row->attachment_by->created_by_admin->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}"><i class="fa fa-paperclip mr-1"></i>Attachment</a>&nbsp;

                      @elseif($row->attachment_by->creator_agent) 
                        <a href="{{ url('admin/download-media/'.$row->id.'/ticket_attachment') }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $row->attachment_by ? $row->attachment_by->creator_agent->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}"> <i class="fa fa-paperclip mr-1"></i>Attachment </a> &nbsp;
                      @endif
                      </li>  
                  </ul>
                   <?php $img_count++; ?>
                  @endforeach 
                  @endif
              </div>
            </div>
            <div class="top_info_lower">
              <div class="top_info_lower_child">
                <div class="creator_info">
                  <div class="left">
                    @if($ticket->requester_id)
                      @if($ticket->created_by_requester->attachment_id)
                        <img class="img-responsive rounded-circle tooltips" src="{{ aws_media_url($ticket->created_by_requester->attachment_id) }}"  data-toggle="tooltip" title="Created By {{$ticket->created_by_requester ? $ticket->created_by_requester->name :''}}"  width="20px" height="20px" alt="Creator">
                      @else
                       <img class="img-responsive rounded-circle tooltips" src="{{ asset('images/test/12.jpg') }}" width="20px" height="20px" data-toggle="tooltip" title="{{$ticket->created_by_requester ? $ticket->created_by_requester->name :''}}">
                    @endif 

                     @elseif($ticket->created_by_admin)
                     @if($ticket->created_by_admin->attachment_id)
                      <img class="img-responsive rounded-circle tooltips" src="{{ aws_media_url($ticket->created_by_admin->attachment_id) }}"  data-toggle="tooltip" title="{{$ticket->created_by_admin ? $ticket->created_by_admin->name :''}}"  width="20px" height="20px" alt="Creator">
                      @else
                      <img class="img-responsive rounded-circle tooltips" src="{{ asset('images/test/12.jpg') }}" width="20px" height="20px" data-toggle="tooltip" title="{{$ticket->created_by_admin ? $ticket->created_by_admin->name :''}}">
                      @endif 

                      @elseif($ticket->creator_agent_id)
                       {{-- <img class="tooltips" data-toggle="tooltip" title=" {{ $ticket->company ? $ticket->company->name :'' }}" src="{{ url('/assets/custom/img/sams1.png')}}" alt="International Education Counselling Centre (IECC)" style="max-width: 50px; height: 22px;" onerror="this.src='{{ url('/assets/custom/img/sams1.png')}}'"> --}}
                       @if(@$ticket->creator_agent->company->logo_media_id != null)
                          <img class="tooltips" data-toggle="tooltip" title=" {{ $ticket->creator_agent->company ? $ticket->creator_agent->company->name :'' }}" src="{{ media_url($ticket->creator_agent->company->logo_media_id) }}" alt="{{@$ticket->company->name}}" style="max-width: 50px; height: 22px;" onerror="this.src='{{ url('/assets/custom/img/sams1.png') }}'"/> 
                      @endif

                      @endif
                    {{-- <img src="{{ asset('images/test/12.jpg') }}" class="img-responsive"> --}}
                  </div>
                  <div class="right">
                    <dl>
                      <dd>Created By</dd>
                      <dt>
                        @if($ticket->requester_id)
                          {{$ticket->created_by_requester ? $ticket->created_by_requester->name :''}}
                          
                        @elseif($ticket->creator_agent_id)
                          {{ $ticket->creator_agent ? $ticket->creator_agent->name :''}}  
                        @else
                          {{$ticket->created_by_admin ? $ticket->created_by_admin->name :''}}
                        @endif
                      </dt>
                    </dl>
                  </div>
                </div>
              </div>
              <div class="top_info_lower_child">
                <div class="creator_info">
                  <div class="left">
                    @if($ticket->assigned_user->attachment_id) 
                      <img class="img-responsive rounded-circle tooltips" src="{{ aws_media_url($ticket->assigned_user->attachment_id) }}"  data-toggle="tooltip" title="{{ $ticket->assigned_user ? $ticket->assigned_user->name : '' }}"  alt="Creator" onerror="this.src='{{ no_img() }}';" width="20px" height="20px">  
                    @else  
                      <img src="{{ asset('images/test/12.jpg') }}" class="img-responsive" width="20px" height="20px">
                    @endif
                  </div>
                  <div class="right">
                    <dl>
                      @if($ticket->assigned_user)
                      <dd>Assign To</dd> 
                      <dt data-toggle="tooltip"  title="{{ $ticket->assigned_user ? $ticket->assigned_user->name :''}}  is working on this {{ $token }} #{{ $ticket->ticket_number}}"> 
                        {{ $ticket->assigned_user ? $ticket->assigned_user->name :''}}  
                      </dt>
                       @else
                        <span>Nobody is assigned</span>
                      @endif
                    </dl>
                  </div>
                </div>
              </div>
              {{-- <div class="top_info_lower_child">
                <div class="creator_info">
                  <dl>
                    <dd class="mt-1">
                       @if($ticket->ticket_priority)
                      <span class="priority" style="background:{{ $ticket->ticket_priority ? $ticket->ticket_priority->color :'' }};">{{ $ticket->ticket_priority ? $ticket->ticket_priority->name : ''}}</span>
                       @endif 
                  </dd> --}}
                   {{--  <dt>
                      @if($ticket->ticket_priority)
                      <span style="background:{{ $ticket->ticket_priority ? $ticket->ticket_priority->color :'' }}; padding:1px">{{ $ticket->ticket_priority ? $ticket->ticket_priority->name : ''}}</span>
                       @endif
                    </dt> --}}
                 {{--  </dl>
                 <div class="right">
                  <dl>
                    <dd style="margin-left: 10px; margin-top:2px;">
                      Priority --}}
                      {{-- @if($ticket->ticket_priority)
                      <input type="color" disabled value="{{ $ticket->ticket_priority ? $ticket->ticket_priority->color :'' }}" style="border-color:#e8efff; width:20px; height:20px;">
                      <i class="fa fa-circle priority_dot"></i>
                      @endif --}}
                  {{--   </dd> 
                  </dl>
                </div> 
                </div>
              </div> --}}
             {{--  <div class="top_info_lower_child">
                <div class="creator_info">
                  <dl>
                    <dd>Deparetment</dd>
                    <dt>{{ $ticket->department_types ? $ticket->department_types->department : '' }}</dt>
                  </dl>
                </div>
              </div> --}}
              <div class="top_info_lower_child">
                <div class="creator_info">
                  <dl>
                    <dd>Created On</dd>
                    <dt>{{ utc_to_local(admin_local_tz(), $ticket->created_at, 'M d, Y')}}
                      {{ utc_to_local(admin_local_tz(), $ticket->created_at, 'g:i A')}}
                    
                    {{--  <dt>{{ date('M d, Y', strtotime($ticket->created_at))}}
                     {{ date('H:i A', strtotime($ticket->created_at))}}</dt> --}}
                  </dl>
                </div>
              </div>
              {{-- <div class="top_info_lower_child_last">
                <i class="fa fa-circle priority_dot"></i>
                @if($ticket->source_url) 
                 <i class="fa fa-link tooltips mt-2 copy" data-toggle="tooltip" title="{{ $ticket->source_url }}" aria-hidden="true" data-clipboard-text="{{ $ticket->source_url }}" ></i>
                @endif
              </div> --}}
            </div>
            <div class="p-2 ml-1">
             <span class="copy" data-clipboard-text="{{ $ticket->source_url }}">{{ $ticket->source_url }}</span>
           </div>
          </div>


          <div class="card card_tab_info">
            <div class="tabs tabs-style-tzoid">
                <nav>
                  <ul>
                    <li>
                      <a href="#section-tzoid-1" class="icon icon-comment">
                        <span>Comments</span>
                        @if($total_comment)
                        <span class="label label-pill counter_label">{{ $total_comment }}</span>
                        @endif
                      </a>
                    </li>
                    <li>
                      <a href="#section-tzoid-2" class="icon icon-user">
                        <span>Activities</span>
                      </a>
                    </li>

                    <li>
                      <a href="#section-tzoid-3" class="icon icon-user">
                        <span>Summary</span>
                      </a>
                    </li>
                  </ul> 
                  <span class="add_comment_btn open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'ticket_comment','ticket_id'=>$ticket->id])}}" data-title="Add a Comment to Token #{{ $ticket->ticket_number}}" style="padding: .2rem .78rem; font-size: .8rem; font-weight: 500;cursor: pointer;background-color: #2e58a6 !important;"><i class="fa fa-2x fa-plus tooltips" data-toggle="tooltip" data-title="Add a Comment to Token #{{ $ticket->ticket_number}}"> Comment</i></span> 
                </nav>
                <div class="content-wrap">
                  <section id="section-tzoid-1">
                    @include('admin.manage_tickets.ticket_details_tab.ticket_comment')
                  </section>
                  <section id="section-tzoid-2">
                     @include('admin.manage_tickets.ticket_details_tab.activity_log') 
                  </section> 
                  <section id="section-tzoid-3">
                     @include('admin.manage_tickets.ticket_details_tab.summery_log') 
                  </section>
                </div>
              </div>
          </div>
        </div>
        <div class="col-md-4 right_part">
           <div class="card">
            <div class="card-header">
              Instant Action
            </div>
            <div class="card-body">
              <div class="form-row">

                {{-- <div class="form-group col-md-6">
                  <label for="company_name" class="form-control-label">Priority</label>
                  <select class="priority form-control" name="priority" id="priority" data-id="{{$ticket->id}}" data-old="{{ $ticket->ticket_priority->name }}" data-ticket="{{$ticket->ticket_number}}"> 
                      @foreach($priority as $row)
                      <option value="{{ $row->id }}" data-priority="{{ $row->name }}" @if($ticket->priority == $row->id){{'selected'}}@endif>{{ $row->name }}</option>
                      @endforeach
                  </select>
                </div> --}}
                @if(Auth::guard('admin')->user()->type ==1 || Auth::guard('admin')->user()->is_supervisor ==1)
                <div class="form-group col-md-12">
                  <label for="company_name" class="form-control-label">Status</label>
                  <div class="dropdown mr-5">
                    <button class="btn btn-sm btn-default btn-outline dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #ffffff !important; color: #272727 !important; padding:2px 70px; ">
                      @if($ticket->status =='open')
                          <span class="text-dark">Open </span>
                      @elseif($ticket->status =='assigned')
                         <span class="text-dark">Assigned </span>  
                      @elseif($ticket->status =='in_process')
                         <span class="text-dark">Working </span> 
                      @elseif($ticket->status =='fixed')
                          <span class="text-dark">Fixed </span> 
                      @elseif($ticket->status =='close')
                          <span class="text-dark">Close </span>
                      @endif  
                    </button>
                      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="color: #272727;"> 
                        <a class="dropdown-item ticket_start" value="in_process" data-id="{{ $ticket->id }}" data-ticket="{{ $ticket->ticket_number }}" data-toggle="tooltip"  title="Start working on this {{ $token }}">Working</a> 
                        <a class="dropdown-item ticket_finish" value="fixed" data-id="{{ $ticket->id }}" data-ticket="{{ $ticket->ticket_number }}" data-toggle="tooltip" title="Finished this {{ $token }} now.">Fixed</a> 
                        <a class="dropdown-item status-dropdown" data-ticket="{{$ticket->ticket_number}}" href="{{ route('ticket-close-status-update', ['ticket_id'=>$ticket->id]) }}" data-toggle="tooltip" title="Close this {{ $token }} now.">Close</a>
                        <a class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$ticket->id])}}" data-toggle="tooltip" data-title="Reopen Token #{{ $ticket->ticket_number}}">Reopen</a>
                      </div>
                  </div>
                   
                </div>
                <div class="form-group col-md-12">
                  <label for="company_name" class="form-control-label">Assigned</label>
                  <select class="form-control form-control-sm assigned_to" name="assigned_to" id="assigned_to" data-uid="{{$ticket->id}}" data-ticket="{{$ticket->ticket_number}}">
                      <option value="" selected="" disabled="">Not Assigned</option>
                      @foreach($users as $user)
                      <option value="{{ $user->id }}" data-name="{{ $user->name }}"  @if($ticket->assigned_to == $user->id){{'selected'}}@endif >{{ $user->name }}</option>
                      @endforeach
                  </select>
                </div>

                 
                @endif
                {{-- <div class="form-group col-md-6">
                  <label for="company_name" class="form-control-label">Department</label>
                  <select class="department form-control" name="department_type" id="department_type" data-id="{{$ticket->id}}" data-old="{{ $ticket->department_types->department }}" data-ticket="{{$ticket->ticket_number}}">
                      <option value="" selected="" disabled="">Select department</option>
                      @foreach($department as $row)
                      <option value="{{ $row->id }}" data-department="{{ $row->department }}" @if($ticket->department_type == $row->id){{'selected'}}@endif>{{ $row->department }}</option>
                      @endforeach
                  </select>
                </div> --}}
                <div class="form-group col-md-12 mb-2">
                  <label for="company_name" class="form-control-label">Tag</label>
                  <select class="t_tag_id form-control select2 tooltips" name="t_tag_id[]" id="t_tag_id" data-id="{{$ticket->id}}"   data-ticket="{{$ticket->ticket_number}}" data-placeholder="Select Tag" multiple> 
                      @foreach($ticket_tags as $row)
                      <option value="{{ $row->id }}" data-name="{{ $row->title }}" @if(in_array(@$row->id,@$tags_array)) {{ 'selected' }} @endif>{{ $row->title }}</option>
                      @endforeach
                  </select>
                </div>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              Problem Area
            </div>
            <div class="card-body semibold">
                {{ $ticket->problem_area ? $ticket->problem_area->area :'' }}  

                @if($ticket->child_problem_area)
                <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                    {{ $ticket->child_problem_area ? $ticket->child_problem_area->area :'' }}
                @endif
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              Last Activity on this Token
            </div>
            <div class="card-body">
              <p class="card-text last_activity_text">{{ Carbon\Carbon::parse($last_activity->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}</p>
            </div>
          </div>
         
          <div class="card">
            <div class="card-header">
              Tags<span class="label label-pill counter_label">
                
                @if(count($tag_count) > 0)
                  {{ $tag_count }} 
                @endif
              </span>
            </div>
            <div class="card-body">
              <div id="tags">
                 @if($ticket->ticketTags)
                  @foreach($ticket->ticketTags as $row)
                   <button type="button" class="btn btn-sm">{{$row->tags_name ? $row->tags_name->title : '' }}</button> 
                  @endforeach
                @endif 
              </div>
            </div>
          </div>
          {{-- <div class="card">
            <div class="card-header">
              Attachment
              @if($count_attachment > 0) 
              <span class="label label-pill counter_label"data-tooltip="tooltip" data-original-title="This ticket #{{ $ticket->ticket_number }} has {{ $count_attachment}} attachment.">{{ $count_attachment}}
              </span>
               @endif
            </div>
            <div class="card-body">
              @include('admin.manage_tickets.ticket_details_tab.ticket_attachment')  
            </div>
          </div> --}}
        </div>
      </div>
    </div>
</div>

  
@push('scripts')
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>
@js('clipboard/dist/clipboard.min.js')

{{-- For new tab --}}
<script src="{{ asset('/new_tab/js/cbpFWTabs.js') }}"></script>
{{-- For new tab --}}
<script type="text/javascript">
  $(function(){
  [].slice.call( document.querySelectorAll( '.tabs' ) ).forEach( function( el ) {
          new CBPFWTabs( el );
        });


  var clipboard = new ClipboardJS('.copy'); 

        clipboard.on('success', function(e){
           
            new Noty({
                theme:'sunset',
                text: 'Agent problem area link copied to clipboard.',
                type: 'success',
                timeout:1500
            }).show();

        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function(){
        $('.select').select2();
        $('[data-toggle="tooltip"]').tooltip();
        $("input[type='checkbox']").rcSwitcher();
        // $('.table').DataTable();
    });
    $('.modal_view').on('click', function(){
        var link = $(this).data('link');
        modal_call('Level Details',link); //modal_call(title,route);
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

      var on_load_tags = $('.t_tag_id').val(); 
      var ticket_tags = @json($ticket_tags);

     
      $('.t_tag_id').on('change', function(e){ 
          
        var self =$(this);
        var tags = $(this).val();  

         
        var id =  $(this).data('id'); 
        var ticket_number =$(this).data('ticket');  

        var confirm_msg = "add tag "; 
        var from_to = "to "; 

        var temp =  tags.find(function(row){
           return !on_load_tags.includes(row);  
        });

        if(!temp){ 
          var confirm_msg ="remove tag ";
          var from_to = "from "; 
          var temp =  on_load_tags.find(function(row){
           return !tags.includes(row); 

           });
        } 
        
        var changed_tag = ticket_tags.find(function(row){ 
          return row.id == temp; 
        });


        if(changed_tag && changed_tag.title){
          var changed =confirm_msg+"\""+changed_tag.title+"\" "+from_to+""; 
        }else{
          var changed ="";
        } 
        

        urll = "{{ url('admin/admins/manage-tickets/ticket_tags')}}";  

        swal({
              title: "Are you sure?", 
              text: "Do you want to "+changed+" this token #"+ticket_number+"?",
              type: "warning",
              showCancelButton: true,
              confirmButtonClass: "btn btn-md btn-danger",
              cancelButtonClass: 'btn btn-md btn-light',
              confirmButtonText: "Yes"
            }, function(isConfirm){

                 if(isConfirm) {

                  var form_data ={
                    '_token':"{{ csrf_token()}}",
                    'ticket_id':id,
                    'tags':tags
                  }

                  on_load_tags = tags;

                     $.ajax({ 
                        method:'POST',
                        data:form_data,
                        url:urll,
                        success: function(data){
                           pop_up_msg(" #"+ticket_number+" token tag successfully updated "); 
                           window.location.reload();
                        },
                        error: function(data){
                            
                            pop_up_msg("Something went wrong!");
                        }
                    });
                 }else{ 
                  
                  $('.t_tag_id').val(on_load_tags).trigger('change');   
                 } 
              }); 
          });


      $('.assigned_to').on('change', function(e){ 
                
               var asign = $(this).val();  
               var id =  $(this).data('uid');
               var ticket_number =$(this).data('ticket');  
               var name = ($(this).find(':selected').data("name")); 
               
               urll = "{{ url('admin/admins/manage-tickets/assign')}}/"+id+"/"+asign;
               var msg_success = " #"+ticket_number+" token assigned \""+name+"\" Successfully.";
               var msg_error = 'Something went wrong!';

                swal({
                    title: "Are you sure?", 
                    text: "Do you want to assign token #"+ticket_number+" to "+name+"?", 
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

    
       //Status schanges confirmation
    $('.status-dropdown').on('click', function(event){

        event.preventDefault();
        let url=$(this).attr('href');
        var ticket_number = $(this).data('ticket'); 

        swal({
            title: "Are you sure?", 
            text: "Do you want to close this token #"+ticket_number+"?",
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
              text: "Do you want to start working on the token #"+ticket_number+"?",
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
              text: "Do you want to finish working on the token #"+ticket_number+"?",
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
                          window.location.href = "{{route('admin.manage-tickets.index')}}";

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
              text: "Do you want to close token #"+ticket_number+" ?",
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
                          window.location.href = "{{route('admin.manage-tickets.index')}}";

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


      ///////XXXXXXXXXXXXXXXXXXXXXXXX///// 
        $('.ticket_status').on('change', function(){ 

            var self = $(this);  
            let value =$(this).val();   

            var form_data={
                 _token: "{{ csrf_token() }}",
                'ticket_id':{{ $ticket->id }}, 
                'status':value
            } 

        $.post("{{ route('admin.ajax-post', ['name'=>'ticket_status_update']) }}", form_data).done(function(res){           

               if(res.msg) var msg=res.msg
                else msg="Status Updated Successfuly!."  
                pop_up_msg(msg);
                window.location.reload();

            }).fail(function(error){

                let msg='Sorry!, form submission failed try again later.';

                if(error.responseJSON.msg){
                    msg=error.responseJSON.msg;
                }

                pop_up_msg(msg, 'error');
                

                self.prop('checked', false);

                if(value=='fixed'){
                  $("input[name="+div+"][value=fixed]").prop('checked', true);
                  
                }else{
                  $("input[name="+div+"][value=close]").prop('checked', true);
                   
                }

            }); 

        }); 


      //   $('.priority').on('change', function(e){ 

      //    var asign = $(this).val(); 
      //    var id =  $(this).data('id'); 
      //    var ticket_number =$(this).data('ticket');
      //    var priority =($(this).find(':selected').data("priority")); 
      //    var old_priority = $(this).data('old');

      //    urll = "{{ url('admin/admins/manage-tickets/priority')}}/"+id+"/"+asign;
      //    var msg_success = " #"+ticket_number+" changed priority  from \""+old_priority+"\" to \""+priority+"\"";
      //    var msg_error = 'Something went wrong!';
        
      //   swal({
      //         title: "Are you sure?", 
      //         text: "Do you want to change the priority from \""+old_priority+"\" to \""+priority+"\"?",
      //         type: "warning",
      //         showCancelButton: true,
      //         confirmButtonClass: "btn btn-md btn-danger",
      //         cancelButtonClass: 'btn btn-md btn-light',
      //         confirmButtonText: "Yes"
      //       }, function(isConfirm){

      //            if(isConfirm) {
      //                $.ajax({
      //                   url:urll,
      //                   success: function(data){
      //                      notify('success',msg_success);
      //                      window.location.reload();
      //                   },
      //                   error: function(data){
      //                       notify('error',msg_error);
      //                   }
      //               });
      //            }

      //       });

      // });


        $('.product_id').on('change', function(e){ 

         var asign = $(this).val(); 
         var id =  $(this).data('id'); 
         var product =($(this).find(':selected').data("product")); 
         var old_product = $(this).data('old');

         urll = "{{ url('admin/admins/manage-tickets/product')}}/"+id+"/"+asign;
         var msg_success = "Product change from \""+old_product+"\" to \""+product+"\"";
         var msg_error = 'Something went wrong!';
        
        swal({
              title: "Are you sure?", 
              text: "Do you want to change the product from \""+old_product+"\" to \""+product+"\"?",
              type: "warning",
              showCancelButton: true,
              confirmButtonClass: "btn btn-md btn-danger",
              cancelButtonClass: 'btn btn-md btn-light',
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


     $('.department').on('change', function(e){  

         var asign = $(this).val(); 
         var id =  $(this).data('id'); 
         var ticket_number =$(this).data('ticket');
         var department =($(this).find(':selected').data("department"));

         var old_department = $(this).data('old'); 

         urll = "{{ url('admin/admins/manage-tickets/department')}}/"+id+"/"+asign;
         var msg_success =" #"+ticket_number+" ticket changed department  from \""+old_department+"\" to \""+department+"\"";
         var msg_error = 'Something went wrong!';
        
        swal({
              title: "Are you sure?", 
              text: "Do you want to change the department from \""+old_department+"\" to \""+department+"\"?",
              type: "warning",
              showCancelButton: true,
              confirmButtonClass: "btn btn-md btn-danger",
              cancelButtonClass: 'btn btn-md btn-light',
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

    });
    
</script>

@include('admin.elements.info_modal')
@endpush
@endsection
