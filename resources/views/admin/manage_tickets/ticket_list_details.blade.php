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

<link rel="stylesheet" href="{{ asset('/assets/custom//css/token_details.css')}}">

<style type="text/css">
  .last_activity_box .last_activity_area {
      background: #f2f3f5;
      padding: 15px;
      color: #827770;
      font-size: 13px;
      font-weight: 500;
      border-radius: 0.25rem;
  }
  .last_activity_text {
      color: rgb(253 137 22);
  }
  .assigned_box{
    color: #dbb232;
    background: #f2f3f5;
    padding: 5px 10px;
    font-size: 14px;
    font-weight: 500;
    width: 100%;
    border-radius: 0.25rem;
    margin-top: 15px;
  }
  .token_details_right_part .tag_box .card-header .comment_counter {
    margin-bottom: 2px;
    color: #2e1153;
    font-size: 12px;
    padding: 1px 8px 0;
    border-radius: 50px;
    background-color: #fefefe;
    margin-left: 10px;
    font-weight: 700;
    top: -1px;
    position: relative;
    border: 1px solid #2e1153;
}
#tags .btn {
    border: solid 1px #c9cdce;
    background: #ffffff;
    color: #404040;
    font-weight: 500;
    font-size: 12px;
    padding: 1px 5px 0px;
    margin-right: 5px;
    margin-bottom: 5px;
}

  .action_box .form-control-label {
        font-size: 12px;
        font-weight: 500;
        color: #9b9b9b;
        margin-bottom: 3px;
      }
    .action_box select.form-control:not([size]):not([multiple]) {
        height: calc(25px + 2px);
        font-size: 13px;
        padding: 0 10px;
      }
      .action_box .select2-results__option[aria-selected] {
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
    /*.select2-container--default .select2-selection--multiple .select2-selection__choice{
      background-color: #2e1153;
      border: 1px solid #2e1153;
    }*/

    .token_id .btn-group{
      float: right;
      margin-right: 10px;
    }
    .token_id .btn-group .fa-close:hover, .token_id .ticket_finish .fa-check:hover, .token_id .ticket_start .fa-play:hover{
      color: #ff7f00 !important;
      transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
      border-color: #ff7f00;
    }
    .token_id .btn-group .dropdown-menu.show{
      padding: 10px;
    }
    .token_id .ticket_finish, .token_id .ticket_start{
      float: right;
      padding: 6px;
      background: #f2f3f5;
      border-color: #f2f3f5;
    }

    .source_url{
      margin-top: 15px;
      font-size: 14px;
      font-weight: 400;
      cursor: cell;
    }

   
.token_info_box .franchise_title_box div {
    position: absolute;
    top: 50%;
    left: 50%;
    margin-right: -50%;
    transform: translate(-50%, -50%);
}
.token_info_box .token_number_box .franchise_title_box {
    width: 30%;
    margin-right: 15px;
}

.token_info_box .franchise_title_box {
    background: #0c610c;
    padding: 5px;
    text-align: center;
    margin: 5px 0 20px;
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    letter-spacing: 0.3px;
    border-radius: .25rem;
    position: relative;
}

.token_info_box .token_number_box .franchise_token_id {
    width: 70%;
}

.token_info_box .franchise_token_id {
    background: #f2f3f5;
    padding: 5px;
    text-align: center;
    margin: 5px 0 20px;
    font-size: 30px;
    font-weight: 700;
    color: #0c610c;
    letter-spacing: 0.3px;
    border-radius: .25rem;
}

.token_info_box .franchise_title_box_status {
    color: #fff;
    letter-spacing: .4px;
    background: #0c610c;
    padding: 7px 10px;
    font-size: 12px;
    font-weight: 500;
    text-align: center;
    border-radius: 0.25rem;
    margin: 20px 0 15px;
}

.comment_box .comment_form .franchise_btn {
    border: 1px solid #0c610c !important;
    padding: 8px 16px;
}

.comment_form_right .franchise_btn {
    padding: 7px 15px;
    background: #0c610c;
    border: none;
}

.comment_box .comment_form .franchise_btn:hover {
    background-color: #fff !important;
    border: 1px solid #0c610c !important;
    color: #0c610c !important;
    padding: 8px 16px;
}

.franchise_btn {
    -webkit-border-radius: 3px;
    border-radius: 3px;
    border: solid 1px #00a8ff;
    background: #00a8ff;
    color: #fff;
    font-weight: 600;
}


.comment_box .comment_form .applyuser_btn {
    border: 1px solid #da7f18 !important;
    padding: 8px 16px;
}

.comment_form_right .applyuser_btn {
    padding: 7px 15px;
    background: #da7f18;
    border: none;
}

.comment_box .comment_form .applyuser_btn:hover {
    background-color: #fff !important;
    border: 1px solid #da7f18 !important;
    color: #da7f18 !important;
    padding: 8px 16px;
}

.applyuser_btn {
    -webkit-border-radius: 3px;
    border-radius: 3px;
    border: solid 1px #00a8ff;
    background: #00a8ff;
    color: #fff;
    font-weight: 600;
}


.token_info_box .applyuser_title_box div {
    position: absolute;
    top: 50%;
    left: 50%;
    margin-right: -50%;
    transform: translate(-50%, -50%);
}
.token_info_box .token_number_box .applyuser_title_box {
    width: 30%;
    margin-right: 15px;
}

.token_info_box .applyuser_title_box {
    background: #da7f18;
    padding: 5px;
    text-align: center;
    margin: 5px 0 20px;
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    letter-spacing: 0.3px;
    border-radius: .25rem;
    position: relative;
}

.token_info_box .token_number_box .applyuser_token_id {
    width: 70%;
}

.token_info_box .applyuser_token_id {
    background: #f2f3f5;
    padding: 5px;
    text-align: center;
    margin: 5px 0 20px;
    font-size: 30px;
    font-weight: 700;
    color: #da7f18;
    letter-spacing: 0.3px;
    border-radius: .25rem;
}

.token_info_box .applyuser_title_box_status {
    color: #fff;
    letter-spacing: .4px;
    background: #da7f18;
    padding: 7px 10px;
    font-size: 12px;
    font-weight: 500;
    text-align: center;
    border-radius: 0.25rem;
    margin: 20px 0 15px;
}

 
.comment_box .single_comment_admin .user_info_outer .apply_user_info, .comment_box .single_comment_user .user_info_outer .apply_user_info {
    background: #da7f18;
    border-radius: 50px;
    color: #fff;
    align-self: center;
    padding: 10px;
    font-size: 13px;
    align-items: center;
    display: flex;
}

.comment_box .single_comment_user .user_info_outer .apply_user_info {
    margin-right: 45px;
}

.comment_box .single_comment_admin .user_info_outer .apply_user_info img, .comment_box .single_comment_user .user_info_outer .apply_user_info img {
    width: 30px;
    border-radius: 40px;
    height: 30px;
    margin-right: 12px !important;
}

.comment_box .single_comment_admin .user_info_outer .apply_user_info {
    margin-left: 45px;
}


.comment_box .single_comment_admin .user_info_outer .franchise_user_info, .comment_box .single_comment_user .user_info_outer .franchise_user_info {
    background: #0c610c;
    border-radius: 50px;
    color: #fff;
    align-self: center;
    padding: 10px;
    font-size: 13px;
    align-items: center;
    display: flex;
}

.comment_box .single_comment_user .user_info_outer .franchise_user_info {
    margin-right: 45px;
}

.comment_box .single_comment_admin .user_info_outer .franchise_user_info img, .comment_box .single_comment_user .user_info_outer .franchise_user_info img {
    width: 30px;
    border-radius: 40px;
    height: 30px;
    margin-right: 12px !important;
}

.comment_box .single_comment_admin .user_info_outer .franchise_user_info {
    margin-left: 45px;
}

.comment_box .comment_form #comment_closed:hover {
      background-color: #e90341 !important;
      border: 1px solid #e90341 !important;
      color: #f2f0f6 !important;
      padding: 8px 16px;
  }

 
</style>

@endpush 

<div class="page-content pr-0">
    <div class="container-fluid">   
      <div class="row">
        <div class="col-md-8 token_details_left_part">
          <div class="card issue_box">
            <div class="card-header">
              <h3><i class="fa fa-exclamation-circle mr-2" aria-hidden="true"></i>Issue</h3>
            </div>
            <div class="card-body">
              <p class="ticket_description">
                {{ $ticket->description }}
              </p>
              <div class="attachments">
                @if($ticket->media)
                @php
                // $count =1;
                $img_count =0;

                $comment_ids = model('TicketComment')::where('ticket_id',$ticket->id)->whereNotNull('attachment')->pluck('attachment')->toArray();

                @endphp
                @foreach($ticket->media()->whereNotIn('id',$comment_ids)->get() as $key=>$row) 
                <?php if($img_count == 10) break; ?> 

                @if($row->attachment_by->created_by_requester)
                <a href="{{ tmp_aws_media($row) }}" class="tooltips" target="_blank" data-tooltip="tooltip">
                  <div class="attachment">
                    <i class="fa fa-paperclip mr-1"></i>
                    Attachment
                  </div>
                </a>
                @elseif($row->attachment_by->created_by_admin) 
                <a href="{{ tmp_aws_media($row) }}" class="tooltips" target="_blank" data-tooltip="tooltip">
                  <div class="attachment">
                    <i class="fa fa-paperclip mr-1"></i>
                    Attachment
                  </div>
                </a>
                @elseif($row->attachment_by->creator_agent) 
                <a href="{{ tmp_aws_media($row) }}" class="tooltips" target="_blank" data-tooltip="tooltip">
                  <div class="attachment">
                    <i class="fa fa-paperclip mr-1"></i>
                    Attachment
                  </div>
                </a> 

                @elseif($row->attachment_by->creator_applyuser) 
                <a href="{{ tmp_aws_media($row) }}" class="tooltips" target="_blank" data-tooltip="tooltip">
                  <div class="attachment">
                    <i class="fa fa-paperclip mr-1"></i>
                    Attachment
                  </div>
                </a>

                @elseif($row->attachment_by->creator_franchise) 
                <a href="{{ tmp_aws_media($row) }}" class="tooltips" target="_blank" data-tooltip="tooltip">
                  <div class="attachment">
                    <i class="fa fa-paperclip mr-1"></i>
                    Attachment
                  </div>
                </a>
                @endif
                <?php $img_count++; ?>
                @endforeach 
                @endif
              </div>
              <div class="source_url">
                <span class="copy" data-clipboard-text="{{ $ticket->source_url }}">{{ $ticket->source_url }}</span>
              </div>
            </div>
          </div>
          <div class="card action_box">
            <div class="card-header">
              <h3><i class="fa fa-wrench mr-2" aria-hidden="true"></i>Instant Action</h3>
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
               {{--  @if(Auth::guard('admin')->user()->type ==1 || Auth::guard('admin')->user()->is_supervisor ==1) --}}
                @if(Auth::guard('admin')->user()->can('token_active:154') && Auth::guard('admin')->user()->is_supervisor ==1)
                <div class="form-group col-md-6">
                  <label for="company_name" class="form-control-label">Status</label>
                  <div class="dropdown">
                    <button class="btn btn-sm btn-default btn-outline dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #ffffff !important; color: #272727 !important; padding:2px 15px; width: 100%;text-align-last: justify;">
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
                      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="color: #272727;width: 100%;"> 
                        <a class="dropdown-item ticket_start" value="in_process" data-id="{{ $ticket->id }}" data-ticket="{{ $ticket->ticket_number }}" data-toggle="tooltip"  title="Start working on this {{ $token }}">Working</a> 
                        <a class="dropdown-item ticket_finish" value="fixed" data-id="{{ $ticket->id }}" data-ticket="{{ $ticket->ticket_number }}" data-toggle="tooltip" title="Finished this {{ $token }} now.">Fixed</a> 
                        <a class="dropdown-item status-dropdown" data-ticket="{{$ticket->ticket_number}}" href="{{ route('admin.ticket-close-status-update', ['ticket_id'=>$ticket->id]) }}" data-toggle="tooltip" title="Close this {{ $token }} now.">Close</a>
                        <a class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$ticket->id])}}" data-toggle="tooltip" data-title="Reopen Token #{{ $ticket->ticket_number}}">Reopen</a>
                      </div>
                  </div>
                   
                </div>
                <div class="form-group col-md-6">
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
                      @if($ticket_tags)
                      @foreach($ticket_tags as $row)
                      <option value="{{ $row->id }}" data-name="{{ $row->title }}" @if(in_array(@$row->id,@$tags_array)) {{ 'selected' }} @endif>{{ $row->title }}</option>
                      @endforeach
                      @endif
                  </select>
                </div>
              </div>
            </div>
          </div>
          <div class="card comment_box">
            <div class="card-header">
              <h3><i class="fa fa-comment-o mr-2" aria-hidden="true"></i>Comment
                @if($total_comment)
                <label class="label comment_counter">{{ $total_comment }}</label>
                @endif
              </h3>
            </div>
            <div class="card-body">
              {!!Form::open(array('route'=>'admin.token_comment_store','method'=>'POST','enctype'=>'multipart/form-data'))!!}
              <div class="comment_form">
                <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                <div class="comment_form_left">
                  <textarea class="form-control" name="comment" placeholder="Add a reply" required="" @if($ticket->status =='close') readonly  @endif></textarea>
                </div>
                <div class="comment_form_middle">
                  <div class="file-upload">
                      <label for="upload" class="file-upload__label" data-toggle="tooltip" data-original-title="Add a Attachment"><i class="fa fa-plus"></i></label>
                      <input id="upload" class="file-upload__input" type="file" name="attachment" id="attachment" @if($ticket->status =='close') disabled="disabled"  @endif>
                  </div>
                </div>
                <div class="comment_form_right">
                  <button class="@if($ticket->creator_franchise_id !='')franchise_btn @elseif($ticket->creator_applyuser_id !='')applyuser_btn @else btn @endif btn-submit" type="submit" data-toggle="tooltip" data-original-title="Submit"  @if($ticket->status =='close') disabled="disabled" id="comment_closed"  @endif><i class="fa fa-caret-right" aria-hidden="true"></i></button>
                </div>
              </div>
               {!! Form::close() !!} 
              

              @if(!empty($comments))  

              @foreach($comments as $comment) 
              @if($comment->creator_type =='agent')
              <div class="single_comment_user">
                <div class="user_info_outer">
                  <div class="@if($comment->ticket->creator_franchise_id !='') franchise_user_info @else user_info @endif">
                    
                    <img src="{{ url('/assets/custom/img/sams1.png')}}" class="img-responsive mr-1" alt="International Education Counselling Centre (IECC)" onerror="this.src='{{ url('/assets/custom/img/sams1.png')}}'">
                    
                   {{--  <span class="name">SAMS GLOBAL</span> --}}
                    <span class="name">{{ cn($comment, 'ticket.company.name' , '') }}</span>
                  </div>
                  <span class="text-muted">{{ Carbon\Carbon::parse($comment->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}</span>
                </div>
                <div class="comment_info_outer">
                  <div class="comment_info">
                    <p>{{ $comment->comment }}</p>
                  </div>
                  <div class="attachments">
                    @if($comment->attachment)
                    <a href="{{ tmp_aws_media($comment->comment_media) }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $comment->comment_by_agent ? $comment->comment_by_agent->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($comment->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}">
                      <div class="attachment">
                        <i class="fa fa-paperclip"></i>
                      </div>
                    </a>
                    @endif
                  </div>
                </div>
              </div>

              @elseif($comment->creator_type =='applyuser')
              <div class="single_comment_user">
                <div class="user_info_outer">
                  <div class="apply_user_info">
                    
                    {{-- <img src="{{ url('/assets/custom/img/sams1.png')}}" class="img-responsive mr-1" alt="International Education Counselling Centre (IECC)" onerror="this.src='{{ url('/assets/custom/img/sams1.png')}}'">
                    
                    <span class="name">SAMS GLOBAL</span> --}}
                     <img src="{{ asset('images/test/12.jpg') }}" class="img-responsive">
                    <span class="name">{{ $comment->comment_by_applyuser ? $comment->comment_by_applyuser->name :''}}</span>
                  </div>
                  <span class="text-muted">{{ Carbon\Carbon::parse($comment->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}</span>
                </div>
                <div class="comment_info_outer">
                  <div class="comment_info">
                    <p>{{ $comment->comment }}</p>
                  </div>
                  <div class="attachments">
                    @if($comment->attachment)
                    <a href="{{ tmp_aws_media($comment->comment_media) }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $comment->comment_by_applyuser ? $comment->comment_by_applyuser->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($comment->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}">
                      <div class="attachment">
                        <i class="fa fa-paperclip"></i>
                      </div>
                    </a>
                    @endif
                  </div>
                </div>
              </div>

              @elseif($comment->creator_type =='franchise')
              <div class="single_comment_user">
                <div class="user_info_outer">
                  <div class="franchise_user_info">
                    <img src="{{ asset('images/test/12.jpg') }}" class="img-responsive">
                    <span class="name">{{ $comment->comment_by_franchise ? $comment->comment_by_franchise->name :''}}</span>
                    
                    {{-- <img src="{{ url('/assets/custom/img/sams1.png')}}" class="img-responsive mr-1" alt="International Education Counselling Centre (IECC)" onerror="this.src='{{ url('/assets/custom/img/sams1.png')}}'">
                    
                    <span class="name">SAMS Global</span> --}}
                  </div>
                  <span class="text-muted">{{ Carbon\Carbon::parse($comment->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}</span>
                </div>
                <div class="comment_info_outer">
                  <div class="comment_info">
                    <p>{{ $comment->comment }}</p>
                  </div>
                  <div class="attachments">
                    @if($comment->attachment)
                    <a href="{{ tmp_aws_media($comment->comment_media) }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $comment->comment_by_franchise ? $comment->comment_by_franchise->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($comment->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}">
                      <div class="attachment">
                        <i class="fa fa-paperclip"></i>
                      </div>
                    </a>
                    @endif
                  </div>
                </div>
              </div>
              @elseif($comment->creator_type =='admin') 
              <div class="single_comment_admin">
                <div class="comment_info_outer">
                  <div class="comment_info">
                    <p>{{ $comment->comment }}</p>
                  </div>
                  <div class="attachments">
                    @if($comment->attachment)
                    <a href="{{ tmp_aws_media($comment->comment_media) }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $comment->comment_by_admin ? $comment->comment_by_admin->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($comment->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}">
                      <div class="attachment">
                        <i class="fa fa-paperclip"></i>
                      </div>
                    </a>
                    @endif
                  </div>
                </div>
                <div class="user_info_outer">
                  <div class="@if($comment->ticket->creator_applyuser_id !='') apply_user_info @elseif($comment->ticket->creator_franchise_id !='') franchise_user_info @else user_info @endif">
                    @if($comment->comment_by_admin->attachment_id)
                    <img src="{{ aws_media_url($comment->comment_by_admin->attachment_id) }}" class="img-responsive mr-1">
                    @else
                    <img src="{{ asset('images/test/12.jpg') }}" class="img-responsive">
                    @endif
                    <span class="name">{{ $comment->comment_by_admin ? $comment->comment_by_admin->name :''}}</span>
                  </div>
                  <span class="text-muted">{{ Carbon\Carbon::parse($comment->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}</span>
                </div>
              </div>
              @endif
              @endforeach
              @endif
            </div>
          </div>
        </div>
        
        <div class="col-md-4 token_details_right_part">
          <div class="card token_info_box">
            <div class="card-body">
              <div class="token_number_box">
                <div class="@if($ticket->creator_franchise_id !='')franchise_title_box @elseif($ticket->creator_applyuser_id !='')applyuser_title_box @else title_box @endif">
                  <div>Token</div>
                </div>
                <div class="@if($ticket->creator_franchise_id !='')franchise_token_id @elseif($ticket->creator_applyuser_id !='')applyuser_token_id @else token_id @endif"> 
                    @if($ticket->creator_agent) 
                       #{{'C'}}{{ $ticket->ticket_number }}  
                    @endif 
                    @if($ticket->creator_applyuser) 
                       #{{'A'}}{{ $ticket->ticket_number }} 
                        
                    @endif 
                    @if($ticket->creator_franchise) 
                       #{{'F'}}{{ $ticket->ticket_number }}  
                    @endif

                    @if($ticket->created_by_admin)
                        <strong> 
                            #AD{{ $ticket->ticket_number }} 
                        </strong> 
                    @endif
                  @if(Auth::guard('admin')->user()->id ==$ticket->assigned_to) 
                @if($ticket->status =="assigned")
                  <span class="btn btn-sm ticket_start" value="in_process" data-id="{{ $ticket->id }}" data-ticket="{{ $ticket->ticket_number }}" data-toggle="tooltip"  title="Start working on this {{ $token }}">
                      <i class="fa fa-play" aria-hidden="true" style="color: #c3c3c3;font-size: x-large;"></i>
                  </span>
                @endif
                  @if($ticket->status =="in_process") 
                  <span class="btn btn-sm ticket_finish" value="fixed" data-id="{{ $ticket->id }}" data-ticket="{{ $ticket->ticket_number }}" data-toggle="tooltip" title="Finished this {{ $token }} now.">
                      <span class="fa fa-check" style="color: #c3c3c3;font-size: x-large;"></span>
                  </span>
                @endif
              @endif

              @if($ticket->status =='fixed')
                <div class="btn-group">
                    <span data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fa fa-close" data-toggle="tooltip" data-original-title="Close or Reopen this token" style="color: #c3c3c3;cursor: pointer;"></i>
                    </span>
                    <div class="dropdown-menu">
                      <ul>
                        <li>
                          <a class="status-dropdown" data-ticket="{{$ticket->ticket_number}}" href="{{ route('admin.ticket-close-status-update', ['ticket_id'=>$ticket->id]) }}"><i class="fa fa-circle mr-1"></i>Close</a>
                        </li>
                        <li>
                          <a class="open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$ticket->id])}}" data-title="Reopen Token #{{ $ticket->ticket_number}}"><i class="fa fa-circle mr-1"></i>Reopen</a>
                        </li>
                      </ul>
                    </div>
                  </div>
                  @endif
                </div>
              </div>
              <div class="creator_infos">
                <div class="left">
                  <div class="icon_box mb-2 m-0"><span class="font-icon font-icon-user" data-toggle="tooltip" data-original-title="Created By"></span></div>
                  @if($ticket->creator_franchise_id)
                  <div class="icon_box mb-2 m-0"><span class="font-icon font-icon-home" data-toggle="tooltip" data-original-title="Company"></span></div>
                  @endif
                  <div class="icon_box m-0"><i class="fa fa-calendar" aria-hidden="true" data-toggle="tooltip" data-original-title="Created On"></i></div>
                </div>
                <div class="right">
                  <div class="content_box mb-2">
                    @if($ticket->requester_id)
                      {{$ticket->created_by_requester ? $ticket->created_by_requester->name :''}}
                    @elseif($ticket->creator_agent_id)
                      {{-- {{ $ticket->creator_agent ? $ticket->creator_agent->name :''}} --}}
                      {{ cn($ticket, 'company.name', '') }}
                    @elseif($ticket->creator_applyuser_id)
                      {{ $ticket->creator_applyuser ? $ticket->creator_applyuser->name :''}}
                     @elseif($ticket->creator_franchise_id)
                      {{ $ticket->creator_franchise ? $ticket->creator_franchise->name :''}}  
                    @else
                      {{$ticket->created_by_admin ? $ticket->created_by_admin->name :''}}
                    @endif
                  </div>
                  @if($ticket->creator_franchise_id)
                  <div class="content_box mb-2"> 
                      {{ $ticket->company ? $ticket->company->name :''}}   
                  </div>
                    @endif 
                
                  <div class="content_box">
                    {{ utc_to_local(admin_local_tz(), $ticket->created_at, 'M d, Y')}}
                      {{ utc_to_local(admin_local_tz(), $ticket->created_at, 'g:i A')}}
                  </div>
                </div>
              </div>
              <div class="@if($ticket->creator_franchise_id !='')franchise_title_box_status @elseif($ticket->creator_applyuser_id !='')applyuser_title_box_status @else title_box_status @endif">Status</div>
              <div class="status_btns">
                @if($ticket->status =='open')
                <button type="button" class="btn status_open" data-toggle="tooltip" title="The status of this {{ $token }} #{{$ticket->ticket_number}} open.">Open</button>
                @else
                <button type="button" class="btn status_deactive">Open</button>
                @endif
                @if($ticket->status =='assigned')
                <button type="button" class="btn status_assigned" data-toggle="tooltip" title="The status of this {{ $token }} #{{$ticket->ticket_number}} assigned.">Assigned</button>
                @else
                <button type="button" class="btn status_deactive">Assigned</button>
                @endif
                @if($ticket->status =='in_process')
                <button type="button" class="btn status_working" data-toggle="tooltip" title="The status of this {{ $token }} #{{$ticket->ticket_number}} is working.">Working</button>
                @else
                <button type="button" class="btn status_deactive">Working</button>
                @endif
                @if($ticket->status =='fixed')
                <button type="button" class="btn status_fixed" data-toggle="tooltip" title="The status of this {{ $token }} #{{$ticket->ticket_number}} finish.">Fixed</button>
                @else
                <button type="button" class="btn status_deactive">Fixed</button>
                @endif
              </div>
              @if($ticket->status =='close')
              <div class="status_close_btn">
                This Token is closed now
              </div>
              @endif
              <div class="assigned_box">
                @if($ticket->assigned_user)
                <span>Assign To: </span><strong data-toggle="tooltip"  title="{{ $ticket->assigned_user ? $ticket->assigned_user->name :''}}  is working on this {{ $token }} #{{ $ticket->ticket_number}}">{{ $ticket->assigned_user ? $ticket->assigned_user->name :''}}</strong>
                @else
                <span>Nobody is Assigned in this Token</span>
                @endif
              </div>
            </div>
          </div>
          <div class="card problem_area_box">
            <div class="card-header">
              <h3><i class="fa fa-question-circle mr-2" aria-hidden="true"></i>Problem Area</h3>
            </div>
            <div class="card-body">
              <div class="problem_area">
                <strong>{{ $ticket->problem_area ? $ticket->problem_area->area :'' }}  </strong> 
                @if($ticket->child_problem_area)
                <i class="fa fa-long-arrow-right" aria-hidden="true"></i> <strong>{{ $ticket->child_problem_area ? $ticket->child_problem_area->area :'' }}</strong>
                @endif
              </div>
            </div>
          </div>
          <div class="card last_activity_box">
            <div class="card-header">
              <h3><i class="fa fa-calendar-o mr-2" aria-hidden="true"></i>Last Activity on this Token</h3>
            </div>
            <div class="card-body">
              <div class="last_activity_area">
                <strong class="last_activity_text">{{ Carbon\Carbon::parse($last_activity->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}</strong>
              </div>
            </div>
          </div>
          <div class="card activity_log_box">
            <div class="card-header">
              <h3><i class="fa fa-history mr-2" aria-hidden="true"></i>Activity Log</h3>
            </div>
            <div class="card-body pr-0">
              <div class="activity_logs">
                @if($activity_logs)  
                @foreach($activity_logs as $row) 
                <div class="single_activity_log">
                  @if($row->creator_type=='agent')
                    <strong>{{ $row->activity_user_agent ? $row->activity_user_agent->name :'' }}</strong> {{ $row->summary }}
                  @elseif($row->creator_type=='applyuser')
                    <strong>{{ cn($row, 'activity_user_applyuser.name', '') }}</strong> {{ $row->summary }} 
                  @elseif($row->creator_type=='franchise')
                    <strong>{{ $row->activity_user_franchise ? $row->activity_user_franchise->name :'' }}</strong> {{ $row->summary }} 

                  @elseif($row->creator_type=='admin')
                    <strong>{{ $row->activity_user ? $row->activity_user->name :'' }}</strong> {{ $row->summary }}
                  @endif
                  <span class="text-muted text-right">
                    {{ Carbon\Carbon::parse($row->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}
                   {{--  {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }} --}}</span>
                </div>
                @endforeach
                @endif
              </div>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3><i class="fa fa-inbox mr-2" aria-hidden="true"></i>Summary</h3>
            </div>
            <div class="card-body pr-0">
              @include('admin.manage_tickets.ticket_details_tab.summery_log')
            </div>
          </div>
          <div class="card tag_box">
            <div class="card-header">
              <h3>
                <i class="fa fa-tags mr-2" aria-hidden="true"></i>
                Tags
                @if(is_array($tag_count) > 0)
                <label class="label comment_counter">{{ $tag_count }}</label>
                @endif
              </h3>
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
