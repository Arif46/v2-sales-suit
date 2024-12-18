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
    {{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> --}}
    <link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">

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

    .btn-outline {
        background-color: transparent;
        color: inherit;
        transition: all .5s;
   }

   .icon-color {color: #ba7115}
  .list-group-item-ticket {
    position: relative;
    display: block;
    /* padding: .75rem 0rem; */
    margin-bottom: -6px;
    background-color: #fff;
    /* border: 1px solid rgba(0,0,0,.125); */
}

 
.description {
  padding:0px;
}

.description-content {
  /*margin: 5px 0;*/
  margin-top: -50px;
  padding: 5px;
  font-size:16px;
  /*background-color: #eee;*/
}



.form-horizontal .form-group {
    margin-right:0px;
    margin-left: 0px;
}

.status_btn{
    width:100px;
    font-weight:bold; 
    background: #278027;
    font-size: 15px;
    text-transform: uppercase;
}

.attachment_border{
    border-color:#dddddd; 
}

.control-panel-container .control-panel-toggle.open {
    display: none;
}

.btn-color{
  background-color: #008000;
}

.btn-color:hover {
    color: #008000;
    background-color: #fff;
    border-color: #008000; /*set the color you want here*/
}

.badge-warning {
    color: #fff;
    background-color: #f11212;
}

.img-circle{
  border-radius: 50%;
}

/*.border-success-400 {
    border-color: red;
}*/

.list-feed-item:last-child {
    padding-bottom: 0;
}

/*.badge{
    color: #fff;
    background-color: #f11212;
}*/

.btn-circle {
    width: 70px;
    height: 70px;
    padding: 10px 16px;
    border-radius: 35px;
    font-size: 24px;
    line-height: 1.33;;
    background-color: #337ab7;
    border-color: #2e6da4;
    color: #fff;
}

/* Steps */
.step {
  position: relative;
  min-height: 1em;
  color: gray;
}
.step + .step {
  margin-top: 1.5em
}
.step > div:first-child {
  position: static;
  height: 0;
}
.step > div:not(:first-child) {
  margin-left: 1.5em;
  padding-left: 1em;
}
.step.step-active {
  color: #4285f4
}
.step.step-active .circle {
  background-color: #4285f4;
}

/* Circle */
.circle {
  background: gray;
  position: relative;
  width: 1.8em;
  height: 1.8em;
  line-height: 1.8em;
  border-radius: 100%;
  color: #fff;
  text-align: center;
  box-shadow: 0 0 0 3px #fff;
}

/* Vertical Line */
.circle:after {
  content: ' ';
  position: absolute;
  display: block;
  top: 1px;
  right: 50%;
  bottom: 1px;
  left: 50%;
  height: 100%;
  width: 1px;
  transform: scale(1, 2);
  transform-origin: 50% -100%;
  /*background-color: rgba(0, 0, 0, 0.25);*/
  background-color: rgba(255,0,0,0.3);

  z-index: -1;
}
.step:last-child .circle:after {
  display: none
}

/* Stepper Titles */
.title {
  line-height: 1.5em;
  font-weight: bold;
  color: #000;
}

.time{ 
  color: #000; 
}
 
.caption {
  font-size: 0.8em;
}

.btn-info2{
  background-color: #0a4e56 !important;
  color: #fff !important;
  border-color:#0a4e56 !important; 
}

.btn-info2:hover{
  color: #0a4e56 !important;
  background-color: #fff !important;
  border-color: #0a4e56 !important; 
}

select:hover{
  border-color: #17a2b8 !important; 
}

.select2-container--default .select2-selection--multiple .select2-selection__choice{
    padding-right: 0;
    font-size: x-small;
    min-width: 77px;
  }

  .select2-container--arrow .select2-selection--multiple .select2-selection__choice__remove, .select2-container--default .select2-selection--multiple .select2-selection__choice__remove, .select2-container--white .select2-selection--multiple .select2-selection__choice__remove{
    font-size: medium;
  }

  .assigned_user{
    background-color: #dddddd;
    border-radius: 5px;
    color: black; 
  }

}
  

</style>

@endpush 

<div class="page-content pr-0">
  <div style="padding-bottom:10px;">
    <p style="font-size:24px; font-weight:500">{{ $ticket->subject }}</p>
  </div>
    
    <div class="container" style="background-color: #fff;">   
      <section class="ticket_panel">
        <div class="panel panel-warning">
              <div class="panel-body">
                  <div class="row"> 
                      <div class="col-md-12">  
                          <div class="col"> 
                              <ul class="list-group fa-padding mt-4">
                                  <li class="list-group-item-ticket">
                                      <div class="media"> 
                                         
                                          <div class="media-body">
                                              {{-- <strong>{{ $ticket->subject }}</strong>   --}}

                                              @if($ticket->requester_id)
                                                @if($ticket->created_by_requester->attachment_id)
                                                  <img class="rounded-circle tooltips" src="{{ aws_media_url($ticket->created_by_requester->attachment_id) }}"  data-toggle="tooltip" title="Created By {{$ticket->created_by_requester ? $ticket->created_by_requester->name :''}}"  width="40px" height="40px" alt="Creator">
                                                @else
                                                 <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="{{$ticket->created_by_requester ? $ticket->created_by_requester->name :''}}">
                                              @endif

                                              @else

                                               @if($ticket->created_by_admin->attachment_id)
                                                <img class="rounded-circle tooltips" src="{{ aws_media_url($ticket->created_by_admin->attachment_id) }}"  data-toggle="tooltip" title="Created By {{$ticket->created_by_admin ? $ticket->created_by_admin->name :''}}"  width="40px" height="40px" alt="Creator">
                                                @else
                                                <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="Created By {{$ticket->created_by_admin ? $ticket->created_by_admin->name :''}}">
                                                @endif 
                                                @endif

                                                {{-- @if($ticket->assigned->activity_user)
                                                <img class="rounded-circle tooltips" src="{{ media_url($ticket->assigned->activity_user->attachment_id) }}"  data-toggle="tooltip" title="Assigned By {{$ticket->assigned->activity_user ? $ticket->assigned->activity_user->name :''}}"  width="40px" height="40px" alt="Creator">
                                                @else
                                                <img class="rounded-circle tooltips" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="40px" height="40px" data-toggle="tooltip" title="Assigned By {{$ticket->assigned->activity_user ? $ticket->assigned->activity_user->name :''}}">
                                                @endif --}}

                                              <p class="info ml-5" style="margin-top:-30px;">ID: <a title="ID: {{ $ticket->ticket_number }}" href="{{ route('manage-tickets-details', $ticket->id) }}">
                                                  <strong>#{{ $ticket->ticket_number}}</strong>
                                              </a> 

                                                  <span class="ml-5">
                                                      <i class="fa fa-calendar" aria-hidden="true"></i> 
                                                      {{ date('M d, Y', strtotime($ticket->created_at))}}
                                                      {{ date('H:i A', strtotime($ticket->created_at))}}

                                                  </span>


                                                  @if($ticket->assigned_user) 
                                                  <span class="ml-4"> 
                                                      <span class="assigned_user p-1" data-toggle="tooltip"  title="{{ $ticket->assigned_user ? $ticket->assigned_user->name :''}}  is working on this ticket #{{ $ticket->ticket_number}} ">{{ $ticket->assigned_user ? $ticket->assigned_user->name :''}}</span> 
                                                  </span>
                                                  @endif

                                                 {{--  <span class="p-2 ml-5">
                                                  <select class="product_id p-1 select tooltips" name="product_id" id="product_id" data-id="{{$ticket->id}}" data-old="{{ $ticket->ticket_product->name }}" data-toggle="tooltip"  title="Product" style=" border-radius:20px; border-color:#0a4e56;">
                                                      <option value="" selected="" disabled="">Select product</option>
                                                      @foreach($products as $product)
                                                      <option value="{{ $product->id }}" data-product="{{ $product->name }}" @if($ticket->product_id == $product->id){{'selected'}}@endif>{{ $product->name }}</option>
                                                      @endforeach
                                                  </select>
                                                </span> --}}
                                               
                                                <span class="p-2 ml-4">
                                                  <select class="priority p-1 tooltips" name="priority" id="priority" data-id="{{$ticket->id}}" data-old="{{ $ticket->ticket_priority->name }}" data-ticket="{{$ticket->ticket_number}}" data-toggle="tooltip"  title="Priority" style=" border-radius:20px; border-color:#0a4e56; width:120px; "> 
                                                      @foreach($priority as $row)
                                                      <option value="{{ $row->id }}" data-priority="{{ $row->name }}" @if($ticket->priority == $row->id){{'selected'}}@endif>{{ $row->name }}</option>
                                                      @endforeach
                                                  </select>
                                                </span>

                                                 <span class="p-2 ml-4" style="width:50px;">
                                                  <select class="department p-1 tooltips" name="department_type" id="department_type" data-id="{{$ticket->id}}" data-old="{{ $ticket->department_types->department }}" data-ticket="{{$ticket->ticket_number}}"data-toggle="tooltip"  title="Department" style=" border-radius:20px; border-color:#0a4e56; width:120px;">
                                                      <option value="" selected="" disabled="">Select department</option>
                                                      @foreach($department as $row)
                                                      <option value="{{ $row->id }}" data-department="{{ $row->department }}" @if($ticket->department_type == $row->id){{'selected'}}@endif>{{ $row->department }}</option>
                                                      @endforeach
                                                  </select>
                                                </span>  
                                                
                                                  @if($ticket->status =='open')
                                                      <span class="label label-secondary font-weight-bold text-uppercase text-dark ml-3 p-2 tooltips" data-toggle="tooltip"  title="The status of this ticket #{{$ticket->ticket_number}} open.">Open</span> 
                                                  @elseif($ticket->status =='assigned')
                                                      <span class="label label-secondary font-weight-bold text-uppercase text-dark ml-3 p-2 tooltips" data-toggle="tooltip"  title="The status of this ticket #{{$ticket->ticket_number}} assigned.">Assigned</span>    
                                                  @elseif($ticket->status =='in_process')
                                                      <span class="label label-secondary font-weight-bold text-uppercase text-dark ml-3 p-2 tooltips" data-toggle="tooltip"  title="The status of this ticket #{{$ticket->ticket_number}} is working.">Working</span> 
                                                  @elseif($ticket->status =='fixed')
                                                      <span class="label label-secondary font-weight-bold text-uppercase text-dark ml-3 p-2 tooltips" data-toggle="tooltip"  title="The status of this ticket #{{$ticket->ticket_number}} finish.">Fixed</span> 
                                                  @elseif($ticket->status =='close')
                                                      <span class="label label-secondary font-weight-bold text-uppercase text-dark ml-3 p-2 tooltips" data-toggle="tooltip"  title="The status of this ticket #{{$ticket->ticket_number}} close.">Close</span> 
                                                  @endif

                                                   <div class="pull-right mr-3" style="margin-top:-45px;">  
                                                    <div class="col list-group-item-tickets">
                                                      @if(Auth::guard('admin')->user()->id ==$ticket->assigned_to)
                                                        @if($ticket->status=="assigned")
                                                        <span class="number mt-2"> 
                                                            <button class="btn btn-sm btn-info2 btn-rounded ticket_start tooltips" value="in_process" data-id="{{$ticket->id}}" data-ticket="{{ $ticket->ticket_number }}" data-toggle="tooltip"  title="Start working on this ticket">Start</button> 
                                                         </span>
                                                         @endif
                                                         @if($ticket->status=="in_process")
                                                         <span class="number  mt-2">
                                                            <button class="btn btn-sm btn-info2 btn-rounded  ticket_finish tooltips" value="fixed" data-id="{{$ticket->id}}" data-ticket="{{$ticket->ticket_number}}" data-toggle="tooltip" title="Finished this ticket now.">Finish</button>
                                                         </span>
                                                         @endif
                                                        @endif
                                                         

                                                         @if($ticket->status =='fixed') 
                                                              <div class="dropdown">
                                                                 <button class="btn btn-sm btn-rounded dropdown-toggle btn-info2 tooltips" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-toggle="tooltip" title="Close or Reopen this ticket">Close</button>
                                                                  <div class="dropdown-menu" aria-labelledby="dropdownMenuButton"> 
                                                                  <a class="dropdown-item status-dropdown" data-ticket="{{$ticket->ticket_number}}" href="{{ route('ticket-close-status-update', ['ticket_id'=>$ticket->id]) }}"><div><span><i class="fa fa-close"></i></span><span class="drop_text"> Close</span></div></a> 
                                                                  <a class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$ticket->id])}}" data-title="Reopen Ticket #{{$ticket->ticket_number}}"><div><span><i class="fa fa-pencil-square-o"></i></span><span class="drop_text"> Reopen</span></div></a>
                                                                  </div>
                                                              </div>  
                                                          @endif

                                                        {{-- @if(Auth::guard('admin')->user()->type==1)
                                                         <div class="pretty p-default mr-0">
                                                              <input class="ticket_status" type="radio" name="ticket_status" value="close" @if($ticket->status=="close") checked="checked" @endif/>
                                                              <div class="state p-danger">
                                                                  <label>Close</label>
                                                              </div>
                                                         </div>
                                                         @else
                                                        <div class="pretty p-default mr-0">
                                                          <input class="ticket_status" type="radio" name="ticket_status" value="fixed" @if($ticket->status=="fixed") checked="checked" @endif/>
                                                          <div class="state p-primary">
                                                              <label>Fixed</label>
                                                          </div>
                                                        </div>
                                                        @endif --}} 
                                                    </div>  
                                                  </div> 
                                          </div>
                                      </div>
                                  </li>
                              </ul> 
                              <div class="row">
                                <span class="ml-3 mt-1" style="color: rgb(253 137 22) !important;">Last activity on this ticket :  {{ Carbon\Carbon::parse($last_activity->created_at)->diffForHumans() }} </span>
                              </div>

                             <hr class="attachment_border">
                               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-top:-50px;">
                                  <span class="p-2 ml-3">
                                    <label>Select Tags</label>
                                    <select class="t_tag_id p-1 select2 tooltips" name="t_tag_id[]" id="t_tag_id" data-id="{{$ticket->id}}"   data-ticket="{{$ticket->ticket_number}}" data-toggle="tooltip"  title="Tags" style=" border-radius:20px; border-color:#0a4e56;" multiple> 
                                        @foreach($ticket_tags as $row)
                                        <option value="{{ $row->id }}" data-name="{{ $row->title }}" @if(in_array(@$row->id,@$tags_array)) {{ 'selected' }} @endif>{{ $row->title }}</option>
                                        @endforeach
                                    </select>
                                  </span>
                                </div>
                          </div>{{--end::col-6--}}
                         <hr class="attachment_border">
                          <br> 
                          @if($ticket->description)
                           <div class="description"> 
                              <div class="description-content">
                                <p class="text-justify" style="font-size:18px;">
                                  {{ $ticket->description }} 
                                </p> 
                              </div>
                           </div> <!-- End of description --> 
                            <hr class="attachment_border">
                          @endif  
                      </div>

                       @if($ticket->media > 0)
                      <div class="container"> 
                         @if($count_attachment > 0)
                          <span class="badge badge-pill badge-danger pull-right tooltips" style="margin-top:-25px;" data-tooltip="tooltip" data-original-title="This ticket #{{ $ticket->ticket_number }} has {{ $count_attachment}} attachment.">{{ $count_attachment}}</span>
                          @endif
                          <div class="d-flex"> 
                                  <div class="col-md-3">
                                       @php
                                          // $count =1;
                                          $img_count =0;

                                          $comment_ids = model('TicketComment')::where('ticket_id',$ticket->id)->whereNotNull('attachment')->pluck('attachment')->toArray();

                                       @endphp
                                       @foreach($ticket->media()->whereNotIn('id',$comment_ids)->get() as $key=>$row) 
                                        <?php if($img_count == 5) break; ?>
                                         <ul>
                                             <li> 
                                                @if($row->attachment_by->created_by_requester)
                                                   <a href="{{ aws_media_url($row->id) }}" target="_blank"><i class="fa fa-paperclip ml-1"></i> <span class="ml-3 font-weight-bold tooltips" data-tooltip="tooltip" title="{{ $row->attachment_by ? $row->attachment_by->created_by_requester->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}" >Attachment {{-- {{sprintf('%02d', $count++)}} --}} </span></a> 
                                                
                                                 @else 
                                                  <a href="{{ aws_media_url($row->id) }}" target="_blank"><i class="fa fa-paperclip ml-1"></i> <span class="ml-3 font-weight-bold tooltips" data-tooltip="tooltip" title="{{ $row->attachment_by ? $row->attachment_by->created_by_admin->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}" >Attachment {{-- {{sprintf('%02d', $count++)}} --}} </span></a>  
                                                 @endif
                                             </li>
                                         </ul>

                                         <?php $img_count++; ?>
                                           
                                       @endforeach 
                                  </div>

                                  <div class="col-md-3">
                                       @php
                                       $comment_ids = model('TicketComment')::where('ticket_id',$ticket->id)->whereNotNull('attachment')->pluck('attachment')->toArray();
                                          // $count =6;  
                                       @endphp

                                       @foreach($ticket->media()->whereNotIn('id',$comment_ids)->get() as $key=>$row)
                                        @if($key==5 || $key==6 || $key==7 || $key==8 || $key==9 || $key==10)
                                        
                                         <ul>
                                             <li>
                                                 @if($row->attachment_by->created_by_requester)
                                                   <a href="{{ aws_media_url($row->id) }}" target="_blank"><i class="fa fa-paperclip ml-1"></i> <span class="ml-3 font-weight-bold tooltips" data-tooltip="tooltip" title="{{ $row->attachment_by ? $row->attachment_by->created_by_requester->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}" >Attachment {{-- {{sprintf('%02d', $count++)}} --}} </span></a> 
                                                
                                                 @else 
                                                  <a href="{{ aws_media_url($row->id) }}" target="_blank"><i class="fa fa-paperclip ml-1"></i> <span class="ml-3 font-weight-bold tooltips" data-tooltip="tooltip" title="{{ $row->attachment_by ? $row->attachment_by->created_by_admin->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}" >Attachment {{-- {{sprintf('%02d', $count++)}} --}} </span></a>  
                                                 @endif 
                                             </li>
                                         </ul> 

                                         @endif
                                           
                                       @endforeach 
                                  </div>
                               @endif
                              @if($comments)
                              <div class="col-md-3">
                                   @php
                                   // $count =1;
                                   $img_count =0;
                                   @endphp
                                      @foreach($comments as $key=> $comment)
                                         @if($comment->attachment) 
                                         <?php if($img_count ==5) break;  ?>
                                              <ul>
                                                 <li>
                                                     <a href="{{ aws_media_url($comment->attachment) }}" target="_blank"><i class="fa fa-paperclip ml-1"></i> <span class="ml-3  font-weight-bold tooltips" data-tooltip="tooltip" title="{{$comment->comment_by_admin ? $comment->comment_by_admin->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }} ">Attachment {{-- {{sprintf('%02d', $count++)}} --}} </span></a> 
                                                 </li>
                                              </ul>
                                              <?php $img_count++; ?>
                                         @endif
                                      @endforeach 
                              </div>
                              <div class="col-md-3">
                                   @php
                                   // $count =6;
                                   @endphp
                                      @foreach($comments as $key=>$comment)
                                         @if($comment->attachment) 
                                            @if($key==6 || $key==7 || $key==8 || $key==9 || $key==10)
                                              <ul>
                                                 <li>
                                                     <a href="{{ aws_media_url($comment->attachment) }}" target="_blank"><i class="fa fa-paperclip ml-1"></i> <span class="ml-3  font-weight-bold tooltips" data-tooltip="tooltip" title="{{$comment->comment_by_admin ? $comment->comment_by_admin->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }} ">Attachment {{-- {{sprintf('%02d', $count++)}} --}} </span></a> 
                                                 </li>
                                              </ul>
                                            @endif
                                         @endif
                                      @endforeach 
                              </div>
                             
                          </div>
                          <br>
                          {{-- <hr class="attachment_border"> --}}
                      </div> 

                       @endif 
                  </div>{{-- end::row --}}
                 

              </div> 
        </div>  
       </section>  
  </div><!--.container-fluid-->
</div><!--.page-content--> 
<span class="btn-circle pull-right mr-1 mb-3 hand open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'ticket_comment','ticket_id'=>$ticket->id])}}" data-title="Add a Comment to Ticket #{{ $ticket->ticket_number}}" style="position: fixed; z-index: 1; right: 0; margin-top: -100px;"><i class="fa fa-2x fa-plus"></i></span>
{{-- comment_list --}}


<div class="page-content pr-0" style="margin-top:-100px;">
    <div class="container" style="background-color: #fff;">   
      <section class="ticket_panel" style="margin-left:-13px;">  
              <div class="col" style="float:left;"> 
                <div class="row">
                    <div class="col p-5" style="background-color: #fff; overflow: auto;height:300px;"> 
                      <h5>Activity Log</h5>

                      @if($activity_logs > 0)
                      @foreach($activity_logs as $row)
                      
                      <div class="step step-active">
                        <div>
                          <div class="circle">
                            <i class="fa fa-calendar-check-o"></i>
                          </div>
                        </div>
                        <div>
                          <div class="title">
                            {{ $row->activity_user->name }}<span class="text-info">
                            {{ $row->summary }}
                          </span>
                          </div>
                        </div>
                        <div>
                          <div class="time">
                            {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}
                            {{-- {{ date('d-M-Y h:i A', strtotime($row->created_at)) }} --}} 
                          </div>
                        </div> 
                      </div> 
                      @endforeach
                      @endif  
                    </div>
                    <div class="col" style="overflow: auto;height:300px;"> 
                      @if($comments > 0)
                      @foreach($comments as $comment)    
                        @if($comment->created_by==1 )
                       <section class="comment_list"> 
                          <div class="p-2" style="background-color:#ffffff;">
                              <div class="panel-body"> 
                                  <div class="pull-left">
                                     @if($comment->comment_by_admin->attachment_id)
                                      <a href="#">
                                        <img class="media-object img-circle" src="{{ aws_media_url($comment->comment_by_admin->attachment_id) }}" width="50px" height="50px" style="margin-left:5px; margin-top:2px;">
                                      </a>
                                      @else
                                        <img class="media-object img-circle" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="50px" height="50px" style="margin-left:5px; margin-top:2px;">
                                      @endif 
                                  </div>
                                  <h4>
                                    <a href="#" style="text-decoration:none;" class="ml-2 mt-5">
                                      <strong class="text-dark font-weight-bold" style="font-size:18px;">
                                        {{ $comment->comment_by_admin->name }}
                                      </strong>  
                                        <a href="#" style="text-decoration:none; color:grey; font-size:13px;"><i class="fa fa-clock-o" aria-hidden="true"></i> 
                                          {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }} 
                                        </a> 
                                    </a> 
                                    {{--<small class="pull-right">
                                        <small>
                                          <a href="#" style="text-decoration:none; color:grey;"><i><i class="fa fa-clock-o" aria-hidden="true"></i> 
                                           {{ date("d M, Y", strtotime($comment->created_at))}}
                                           {{ date("H:i A", strtotime($comment->created_at))}}</i></a>
                                      </small>
                                    </small> --}}
                                  </h4>
                                  <hr>
                                <div class="post-content" style="margin-top:-20px">
                                    <p class="text-justify ml-2"> {{ $comment->comment }}</p> 
                                </div> 
                            </div>
                          </div> 
                          <div class="mt-2"></div> 
                      </section> 
                      @else
                      <section class="comment_list mt-2"> 
                        <div class="p-2" style="background-color:#f3dfe2;">
                            <div class="panel-body"> 
                                <div class="pull-left">
                                   @if($comment->comment_by_admin->attachment_id)
                                    <a href="#">
                                        <img class="media-object img-circle" src="{{ aws_media_url($comment->comment_by_admin->attachment_id) }}" width="50px" height="50px" style="margin-left:5px; margin-top:2px;">
                                    </a>
                                    @else
                                      <img class="media-object img-circle" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="50px" height="50px" style="margin-left:5px; margin-top:2px;">
                                    @endif 
                                </div>
                                <h4>
                                  <a href="#" style="text-decoration:none;" class="ml-2 mt-5">
                                    <strong class="text-dark font-weight-bold" style="font-size:18px;">{{ $comment->comment_by_admin->name }}</strong> 
                                      <a href="#" style="text-decoration:none; color:grey; font-size:13px;"><i class="fa fa-clock-o" aria-hidden="true"></i> 
                                       {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }} 
                                      </a> 
                                  </a>  
                                </h4>
                                <hr>
                                <div class="post-content" style="margin-top:20px;">
                                  <p class="text-justify ml-2">{{ $comment->comment }}</p> 
                                </div> 
                          </div>
                        </div> 
                        <div class="mt-2"></div> 
                      </section>
                       @endif
                      @endforeach 
                      @endif 
                    </div><!--col 2-->
                </div>
              </div> 
       </section>  
  </div><!--.container-fluid-->
</div><!--.page-content--> 
<div style="margin-top:350px;"></div>

  
@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
  {{--  <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
    <script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>
   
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
                  text: "Do you want to "+changed+" this ticket #"+ticket_number+"?",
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
                               pop_up_msg(" #"+ticket_number+" ticket tag successfully updated "); 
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

        
           //Status schanges confirmation
        $('.status-dropdown').on('click', function(event){

            event.preventDefault();
            let url=$(this).attr('href');
            var ticket_number = $(this).data('ticket'); 

            swal({
                title: "Are you sure?", 
                text: "Do you want to close this ticket #"+ticket_number+"?",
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
                  text: "Do you want to start working on the ticket #"+ticket_number+"?",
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
                  text: "Do you want to finish working on the ticket #"+ticket_number+"?",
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
                  text: "Do you want to close ticket #"+ticket_number+" ?",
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


            $('.priority').on('change', function(e){ 

             var asign = $(this).val(); 
             var id =  $(this).data('id'); 
             var ticket_number =$(this).data('ticket');
             var priority =($(this).find(':selected').data("priority")); 
             var old_priority = $(this).data('old');

             urll = "{{ url('admin/admins/manage-tickets/priority')}}/"+id+"/"+asign;
             var msg_success = " #"+ticket_number+" changed priority  from \""+old_priority+"\" to \""+priority+"\"";
             var msg_error = 'Something went wrong!';
            
            swal({
                  title: "Are you sure?", 
                  text: "Do you want to change the priority from \""+old_priority+"\" to \""+priority+"\"?",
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

    <script type="text/javascript">
       
    </script>
    @include('admin.elements.info_modal')
@endpush
@endsection
