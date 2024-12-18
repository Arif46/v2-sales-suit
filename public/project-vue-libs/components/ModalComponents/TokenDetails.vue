<template>
    <section>
        <div class="modal fade show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modalCenterTitle">
                            Token Details
                        </h6>
                        <i class="fa fa-times" title="Close" @click="closeModal"></i>
                    </div>
                    <div class="modal-body card-height comms">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <strong>
                                            <i class="fa fa-exclamation-circle mr-2" aria-hidden="true"></i>
                                            Issue
                                        </strong>
                                    </div>
                                    <div class="card-body left-card-body">
                                        <p class="ticket_description" v-if="ticket">
                                            {{ ticket.description }}
                                        </p>
                                        <div class="row">
                                            <div class="col-md-3 attachments attachments-width" v-for="(row, index) in aws_medias" :key="index">
                                                <a v-if="row.attachment_by && row.attachment_by.created_by_requester" :href="row.media_url" class="tooltips" target="_blank" data-tooltip="tooltip">
                                                    <div class="attachment">
                                                        <i class="fa fa-paperclip mr-1"></i>
                                                        Attachment
                                                    </div>
                                                </a> 
                                                <a v-if="row.attachment_by && row.attachment_by.created_by_admin" :href="row.media_url" class="tooltips" target="_blank" data-tooltip="tooltip">
                                                    <div class="attachment">
                                                        <i class="fa fa-paperclip mr-1"></i>
                                                        Attachment
                                                    </div>
                                                </a> 
                                                <a v-if="row.attachment_by && row.attachment_by.creator_agent" :href="row.media_url" class="tooltips" target="_blank" data-tooltip="tooltip">
                                                    <div class="attachment">
                                                        <i class="fa fa-paperclip mr-1"></i>
                                                        Attachment
                                                    </div>
                                                </a>  
                                                <a v-if="row.attachment_by && row.attachment_by.creator_applyuser" :href="row.media_url" class="tooltips" target="_blank" data-tooltip="tooltip">
                                                    <div class="attachment">
                                                        <i class="fa fa-paperclip mr-1"></i>
                                                        Attachment
                                                    </div>
                                                </a> 
                                                <a v-if="row.attachment_by && row.attachment_by.creator_franchise" :href="row.media_url" class="tooltips" target="_blank" data-tooltip="tooltip">
                                                    <div class="attachment">
                                                        <i class="fa fa-paperclip mr-1"></i>
                                                        Attachment
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="source_url">
                                            <span class="copy" id="copy" v-if="ticket" @click="copyLink(ticket.source_url)">{{ ticket.source_url }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card action_box">
                                    <div class="card-header">
                                        <strong>
                                            <i class="fa fa-wrench mr-2" aria-hidden="true"></i>
                                            Instant Action
                                        </strong>
                                    </div>
                                    <div class="card-body left-card-body">
                                        <div class="row" v-if="auth_admin && auth_admin_permission && auth_admin.is_supervisor ==1">
                                            <div class="form-group col-md-12">
                                                <label for="company_name" class="form-control-label">Status</label>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-default btn-outline dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background-color: #ffffff !important; color: #272727 !important; padding:2px 15px; width: 100%;text-align-last: justify;">
                                                        <span v-if="ticket && ticket.status == 'open'" class="text-dark">Open </span>
                                                        <span v-if="ticket && ticket.status == 'assigned'" class="text-dark">Assigned </span>  
                                                        <span v-if="ticket && ticket.status == 'in_process'" class="text-dark">Working </span> 
                                                        <span v-if="ticket && ticket.status == 'fixed'" class="text-dark">Fixed </span> 
                                                        <span v-if="ticket && ticket.status == 'close'" class="text-dark">Close </span>
                                                    </button>
                                                    <!-- <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="color: #272727;width: 100%;"> 
                                                        <a class="dropdown-item ticket_start" value="in_process" data-id="{{ ticket.id }}" data-ticket="{{ ticket.ticket_number }}" data-toggle="tooltip"  title="Start working on this {{ token }}">Working</a> 
                                                        <a class="dropdown-item ticket_finish" value="fixed" data-id="{{ $ticket->id }}" data-ticket="{{ $ticket->ticket_number }}" data-toggle="tooltip" title="Finished this {{ $token }} now.">Fixed</a> 
                                                        <a class="dropdown-item status-dropdown" data-ticket="{{$ticket->ticket_number}}" href="{{ route('admin.ticket-close-status-update', ['ticket_id'=>$ticket->id]) }}" data-toggle="tooltip" title="Close this {{ $token }} now.">Close</a>
                                                        <a class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$ticket->id])}}" data-toggle="tooltip" data-title="Reopen Token #{{ $ticket->ticket_number}}">Reopen</a>
                                                    </div> -->
                                                </div>
                                            
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="company_name" class="form-control-label">Assigned</label>
                                                <treeselect v-model="user_id" placeholder="Select User" :options="users" />
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-12 mb-2">
                                                <label for="company_name" class="form-control-label">Tag</label>
                                                <treeselect v-model="tag_id" @select="tagSelect" @deselect="tagDeselect" multiple placeholder="Select Tag" :options="ticket_tags" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card comment_box">
                                    <div class="card-header">
                                        <strong><i class="fa fa-comment-o mr-2" aria-hidden="true"></i>
                                            Comment
                                            <label v-if="total_comment" class="label comment_counter">{{ total_comment }}</label>
                                        </strong>
                                    </div>
                                    <div class="card-body left-card-body">
                                        <div class="comment_form">
                                            <!-- <input type="hidden" name="ticket_id" value="{{ $ticket->id }}"> -->
                                            <div class="comment_form_left">
                                                <textarea class="form-control" v-model="comment" name="comment" placeholder="Add a reply" required=""></textarea>
                                            </div>
                                            <div class="form-group mt-3">
                                                <label for="upload" class="file-upload__label" data-toggle="tooltip" data-original-title="Add a Attachment">
                                                    <!-- <i class="fa fa-plus"></i> -->
                                                </label>
                                                <input id="upload" class="form-control" @change="changeAttachment" type="file" name="attachment">
                                            </div>
                                            <div class="comment_form_right text-right">
                                                <!-- <button class="@if($ticket->creator_franchise_id !='')franchise_btn @elseif($ticket->creator_applyuser_id !='')applyuser_btn @else btn @endif btn-submit" type="submit" data-toggle="tooltip" data-original-title="Submit"><i class="fa fa-caret-right" aria-hidden="true"></i></button> -->
                                                <button type="button" class="btn btn-primary" @click="store_comments">
                                                    <!-- <i class="fa fa-caret-right" aria-hidden="true"></i> -->
                                                    submit
                                                </button>
                                            </div>
                                        </div> 
                                        <div v-for="(comment, index) in comments" :key="index">
                                            <div class="single_comment_user" v-if="comment && comment.creator_type =='agent'">
                                                
                                                <div class="comment_info_outer">
                                                    <div class="comment_info">
                                                        <p>{{ comment.comment }}</p>
                                                    </div>
                                                    <div class="attachments">
                                                        <a v-if="comment && comment.attachment" :href="comment.media_url" class="tooltips" target="_blank" :title="(comment.comment_by_agent ? comment.comment_by_agent.name : '')+' sent this attachment '+(dDateTime(comment.created_at))">
                                                            <div class="attachment">
                                                                <i class="fa fa-paperclip"></i>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="user_info_outer">
                                                    <div class="user_info">
                                                        <img :src="comment.media_url" class="img-responsive mr-1" alt="International Education Counselling Centre (IECC)">
                                                        
                                                        <span class="name" v-if="ticket && ticket.company">{{ ticket.company.name }}</span>
                                                    </div>
                                                    <span class="text-muted text-center" v-if="comment">{{ dNow(comment.created_at) }}</span>
                                                </div>
                                            </div>

                                            <div class="single_comment_user" v-if="comment && comment.creator_type =='applyuser'">
                                                
                                                <div class="comment_info_outer">
                                                    <div class="comment_info">
                                                        <p>{{ comment.comment }}</p>
                                                    </div>
                                                    <div class="attachments">
                                                        <a v-if="comment && comment.attachment" :href="comment.media_url" class="tooltips" target="_blank" :title="(comment.comment_by_applyuser ? comment.comment_by_applyuser.name : '' )+' sent this attachment '+(dDateTime(comment.created_at))">
                                                            <div class="attachment">
                                                                <i class="fa fa-paperclip"></i>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="user_info_outer">
                                                    <div class="user_info">                  
                                                        <img :src="comment.media_url" class="img-responsive">
                                                        <span class="name">{{ comment.comment_by_applyuser ? comment.comment_by_applyuser.name :''}}</span>
                                                    </div>
                                                    <span class="text-muted text-center" v-if="comment">{{ dNow(comment.created_at) }}</span>
                                                </div>
                                            </div>

                                            <div class="single_comment_user" v-if="comment && comment.creator_type =='franchise'">
                                                
                                                <div class="comment_info_outer">
                                                    <div class="comment_info">
                                                        <p>{{ comment.comment }}</p>
                                                    </div>
                                                    <div class="attachments">
                                                        <a v-if="comment && comment.attachment" :href="comment.media_url" class="tooltips" target="_blank" :title="(comment.comment_by_franchise ? comment.comment_by_franchise.name : '')+' sent this attachment '+(dDateTime(comment.created_at))">
                                                            <div class="attachment">
                                                                <i class="fa fa-paperclip"></i>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="user_info_outer">
                                                    <div class="user_info">
                                                        <img :src="comment.media_url" class="img-responsive">
                                                        <span class="name">{{ comment.comment_by_franchise ? comment.comment_by_franchise.name :''}}</span>
                                                        
                                                    </div>
                                                    <span class="text-muted text-center" v-if="comment">{{ dNow(comment.created_at) }}</span>
                                                </div>
                                            </div>

                                            <div class="single_comment_admin" v-if="comment && comment.creator_type =='admin'">
                                                <div class="comment_info_outer">
                                                    <div class="comment_info">
                                                        <p>{{ comment.comment }}</p>
                                                    </div>
                                                    <div class="attachments">
                                                        <a v-if="comment && comment.attachment" :href="comment.media_url" class="tooltips" target="_blank" :title="(comment.comment_by_admin ? comment.comment_by_admin.name : '')+' sent this attachment '+(dDateTime(comment.created_at))">
                                                            <div class="attachment">
                                                                <i class="fa fa-paperclip"></i>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="user_info_outer">
                                                    <div class="user_info">
                                                        <img v-if="comment && comment.comment_by_admin && comment.comment_by_admin.attachment_id" :src="comment.media_url" class="img-responsive mr-1">
                                                        <img v-else src="#" class="img-responsive">
                                                        <span class="name">{{ comment.comment_by_admin ? comment.comment_by_admin.name :''}}</span>
                                                    </div>
                                                    <span class="text-muted text-center" v-if="comment">{{ dNow(comment.created_at) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card token_info_box">
                                    <div class="card-body">
                                        <div class="token_number_box">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <button type="button" class="btn token-btn">Token</button>
                                                </div>
                                                <div class="col-md-8 ticket-number"> 
                                                    <template v-if="ticket && ticket.creator_agent_id">
                                                        #{{'C'}}{{ ticket.ticket_number }}  
                                                    </template>
                                                    <template v-if="ticket && ticket.creator_applyuser_id">
                                                        #{{'A'}}{{ ticket.ticket_number }}  
                                                    </template>
                                                    <template v-if="ticket && ticket.creator_franchise_id">
                                                        #{{'F'}}{{ ticket.ticket_number }}  
                                                    </template>
                                                    <template v-if="ticket && ticket.created_admin_id">
                                                        #AD{{ ticket.ticket_number }}  
                                                    </template> 
                                                    <template v-if="auth_admin && ticket && auth_admin.id == ticket.assigned_to">
                                                        <span v-if="ticket && ticket.status == 'assigned'" class="btn btn-sm ticket_start" value="in_process">
                                                            <i class="fa fa-play" aria-hidden="true" style="color: #c3c3c3;font-size: x-large;"></i>
                                                        </span>
                                                        <span v-if="ticket && ticket.status == 'in_process'" class="btn btn-sm ticket_finish" value="fixed">
                                                            <span class="fa fa-check" style="color: #c3c3c3;font-size: x-large;"></span>
                                                        </span>
                                                    </template>
                                                    <div class="btn-group" v-if="ticket && ticket.status == 'fixed'">
                                                        <span data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-close" data-toggle="tooltip" data-original-title="Close or Reopen this token" style="color: #c3c3c3;cursor: pointer;"></i>
                                                        </span>
                                                        <div class="dropdown-menu">
                                                            <ul>
                                                                <li>
                                                                    <a class="status-dropdown" href="javascript:void()"><i class="fa fa-circle mr-1"></i>Close</a>
                                                                </li>
                                                                <li>
                                                                    <a class="open_modal_page" href="javascript:void()"><i class="fa fa-circle mr-1"></i>Reopen</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row creator_infos">
                                            <div class="col-md-4">
                                                <div class="icon_box mb-2 m-0 text-right">
                                                    <span class="font-icon font-icon-user" data-toggle="tooltip" data-original-title="Created By"></span>
                                                </div>
                                                <div v-if="ticket && ticket.creator_franchise_id" class="icon_box mb-2 m-0 text-right">
                                                    <span class="font-icon font-icon-home" data-toggle="tooltip" data-original-title="Company"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="content_box mb-2 right-content-bg">
                                                    <template v-if="ticket && ticket.requester_id && ticket.created_by_requester">
                                                        {{ticket.created_by_requester.name}}
                                                    </template>
                                                    <template v-else-if="ticket && ticket.creator_agent_id && ticket.company">
                                                        {{ticket.company.name}}
                                                    </template>
                                                    <template v-else-if="ticket && ticket.creator_applyuser_id && ticket.creator_applyuser">
                                                        {{ticket.creator_applyuser.name}}
                                                    </template>
                                                    <template v-else-if="ticket && ticket.creator_franchise_id && ticket.creator_franchise">
                                                        {{ticket.creator_franchise.name}}
                                                    </template>
                                                    <template v-else-if="ticket && ticket.created_by_admin">
                                                        {{ticket.created_by_admin.name}}
                                                    </template>
                                                </div>
                                                <div class="content_box mb-2 right-content-bg" v-if="ticket && ticket.company && ticket.creator_franchise_id"> 
                                                    {{ ticket.company.name }}   
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row creator_infos">
                                            <div class="col-md-4">
                                                <div class="icon_box m-0 text-right"><i class="fa fa-calendar" aria-hidden="true" data-toggle="tooltip" data-original-title="Created On"></i></div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="content_box right-content-bg" v-if="ticket">
                                                    {{dDateTime(ticket.created_at)}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="title_box_status">Status</div>
                                        <div class="status_btns mt-3 mb-3">
                                            <button v-if="ticket && ticket.status == 'open'" type="button" class="btn btn-light btn-xs">Open</button>
                                            <button v-else type="button" class="btn status_deactive">Open</button>
                                            
                                            <button v-if="ticket && ticket.status == 'assigned'" type="button" class="btn btn-light btn-xs">Assigned</button>
                                            <button v-else type="button" class="btn status_deactive">Assigned</button>
                                            
                                            <button v-if="ticket && ticket.status == 'in_process'" type="button" class="btn btn-light btn-xs">Working</button>
                                            <button v-else type="button" class="btn status_deactive">Working</button>
                                            
                                            <button v-if="ticket && ticket.status == 'fixed'" type="button" class="btn btn-light btn-xs">Fixed</button>
                                            <button v-else type="button" class="btn status_deactive">Fixed</button>
                                            
                                        </div>
                                        <div class="status_close_btn" v-if="ticket && ticket.status == 'close'">
                                            This Token is closed now
                                        </div>
                                        <div class="assigned_box">
                                            <span v-if="ticket && ticket.assigned_user">
                                                Assign To: 
                                                <strong>{{ ticket.assigned_user.name }}</strong>
                                            </span>
                                            <span v-else>Nobody is Assigned in this Token</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="card problem_area_box">
                                    <div class="card-header">
                                        <strong><i class="fa fa-question-circle mr-2" aria-hidden="true"></i>Problem Area</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="problem_area right-content-bg" v-if="ticket && ticket.problem_area">
                                            <strong>{{ ticket.problem_area.area }}  </strong> 
                                            <i v-if="ticket.child_problem_area" class="fa fa-long-arrow-right" aria-hidden="true"></i> 
                                            <strong v-if="ticket && ticket.child_problem_area">{{ ticket.child_problem_area.area }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="card last_activity_box">
                                    <div class="card-header">
                                        <strong><i class="fa fa-calendar-o mr-2" aria-hidden="true"></i>Last Activity on this Token</strong>
                                    </div>
                                    <div class="card-body">
                                        <div class="last_activity_area right-content-bg">
                                            <strong class="last_activity_text" v-if="last_activity">{{ dNow(last_activity.created_at) }}</strong>
                                        </div>
                                    </div>
                                </div>
                                <div class="card activity_log_box">
                                    <div class="card-header">
                                        <strong><i class="fa fa-history mr-2" aria-hidden="true"></i>Activity Log</strong>
                                    </div>
                                    <div class="card-body pr-0">
                                        <div class="activity_logs">
                                            <div class="single_activity_log right-content-bg" v-for="(row, index) in activity_logs" :key="index">
                                                <template v-if="row.creator_type == 'agent' && row.activity_user_agent">
                                                    <strong>{{ row.activity_user_agent.name }}</strong> 
                                                    {{ row.summary }}
                                                </template>
                                                <template v-if="row.creator_type == 'applyuser' && row.activity_user_applyuser">
                                                    <strong>{{ row.activity_user_applyuser.name }}</strong> 
                                                    {{ row.summary }} 
                                                </template>
                                                <template v-if="row.creator_type == 'franchise' && row.activity_user_franchise">
                                                    <strong>{{ row.activity_user_franchise.name }}</strong> 
                                                    {{ row.summary }} 
                                                </template>
                                                <template v-if="row.creator_type == 'admin' && row.activity_user">
                                                    <strong>{{ row.activity_user.name }}</strong> 
                                                    {{ row.summary }}
                                                </template>
                                               <span class="text-muted text-right" v-if="row">{{dNow(row.created_at)}}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-header">
                                        <strong><i class="fa fa-inbox mr-2" aria-hidden="true"></i>Summary</strong>
                                    </div>
                                    <div class="card-body pr-0">
                                        <div class="row">
                                            <div class="col-md-12"> 
                                                <table class="table summary_tbl">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col"></th>
                                                            <th scope="col" class="text-center">Duration</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <th scope="row">Creation</th>
                                                            <td class="text-center" v-if="create_time && create_time.created_at">
                                                                {{'0'}}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Allocation</th>
                                                            <td class="text-center">
                                                                <template v-if="assign_time_duration">
                                                                    <template v-if="assign_time_duration && assign_time_duration.d > 0">
                                                                        {{ assign_time_duration.d }}
                                                                        <template v-if="assign_time_duration.d > 0 && assign_time_duration.d <= 1">
                                                                            {{'day'}} 
                                                                        </template>
                                                                        <template v-else>
                                                                            {{'days'}}
                                                                        </template>
                                                                    </template>
                                                                    <template v-else>
                                                                        <template v-if="assign_time_duration.h > 0 && assign_time_duration.h <= 1">
                                                                            {{ assign_time_duration.h }} hour
                                                                        </template>
                                                                        <template v-else-if="assign_time_duration.h > 1">
                                                                            {{ assign_time_duration.h }} hour
                                                                        </template>
                                                                        <template v-if="assign_time_duration.i > 0">
                                                                            {{ assign_time_duration.i }} minutes
                                                                        </template>
                                                                        <template v-if="assign_time_duration.s > 0">
                                                                            {{ assign_time_duration.s }} seconds
                                                                        </template>
                                                                    </template>
                                                                </template>
                                                                <template v-else>
                                                                    {{'0'}}
                                                                </template>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Initiation</th>
                                                            <td class="text-center">
                                                                <template v-if="start_time_duration">
                                                                    <template v-if="start_time_duration && start_time_duration.d > 0">
                                                                        {{ start_time_duration.d }} 
                                                                        <template v-if="start_time_duration.d > 0 && start_time_duration.d <= 1">
                                                                            {{'day'}}
                                                                        </template>
                                                                        <template v-else>
                                                                            {{'days'}}
                                                                        </template>
                                                                    </template>
                                                                    <template v-else>
                                                                        <template v-if="start_time_duration.h > 0  && start_time_duration.h <= 1">
                                                                            {{ start_time_duration.h }} hour
                                                                        </template>
                                                                        <template v-if="start_time_duration.h > 1">
                                                                            {{ start_time_duration.h }} hour
                                                                        </template>

                                                                        <template v-if="start_time_duration.i > 0">
                                                                            {{ start_time_duration.i }} minutes
                                                                        </template>
                                                                        <template v-if="start_time_duration.s > 1">
                                                                            {{ start_time_duration.s }} seconds
                                                                        </template>
                                                                    </template>
                                                                </template>
                                                                <template v-else>
                                                                    {{0}}
                                                                </template>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Fulfilment</th>
                                                            <td class="text-center">
                                                                <template v-if="fixed_time_duration">
                                                                    <template v-if="fixed_time_duration.d > '00'">
                                                                        {{ fixed_time_duration.d }}  
                                                                        <template v-if="fixed_time_duration.d > 0 && fixed_time_duration.d <= 1">
                                                                            {{'day'}}
                                                                        </template>
                                                                        <template v-else>
                                                                            {{'days'}}
                                                                        </template>
                                                                    </template>
                                                                    <template v-else>
                                                                        <template v-if="fixed_time_duration.h > 0 && fixed_time_duration.h <= 1">
                                                                            {{ fixed_time_duration.h }} hour
                                                                        </template>
                                                                        <template v-if="fixed_time_duration.h > 1">
                                                                            {{ fixed_time_duration.h }} hour
                                                                        </template>

                                                                        <template v-if="fixed_time_duration.i > 0">
                                                                            {{ fixed_time_duration.i }} minutes
                                                                        </template>
                                                                        <template v-if="fixed_time_duration.s > 1">
                                                                            {{ fixed_time_duration.s }} seconds
                                                                        </template>
                                                                    </template>
                                                                </template>
                                                                <template v-else>
                                                                    {{0}}
                                                                </template>
                                                            </td> 
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Confirmation</th>
                                                            <td class="text-center">
                                                                <template v-if="close_time_duration">
                                                                    <template v-if="close_time_duration.d > '00'">
                                                                        {{ close_time_duration.d }}  
                                                                        <template v-if="close_time_duration.d > 0 && close_time_duration.d <= 1">
                                                                            {{'day'}}
                                                                        </template>
                                                                        <template v-else>
                                                                            {{'days'}}
                                                                        </template>
                                                                    </template>
                                                                    <template v-else>
                                                                        <template v-if="close_time_duration.h > 0 && close_time_duration.h <= 1">
                                                                            {{ close_time_duration.h }} hour
                                                                        </template>
                                                                        <template v-if="close_time_duration.h > 1">
                                                                            {{ close_time_duration.h }} hour
                                                                        </template>

                                                                        <template v-if="close_time_duration.i > 0">
                                                                            {{ close_time_duration.i }} minutes
                                                                        </template>
                                                                        <template v-if="close_time_duration.s > 1">
                                                                            {{ close_time_duration.s }} seconds
                                                                        </template>
                                                                    </template>
                                                                </template>
                                                                <template v-else>
                                                                    {{0}}
                                                                </template>
                                                            </td> 
                                                        </tr>

                                                        <tr>
                                                            <th scope="row">Total</th>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                                <div class="card tag_box">
                                    <div class="card-header">
                                    <strong>
                                        <i class="fa fa-tags mr-2" aria-hidden="true"></i>
                                        Tags
                                        <label v-if="tag_count" class="label comment_counter">{{ tag_count }}</label>
                                    </strong>
                                    </div>
                                    <div class="card-body">
                                    <div id="tags" v-if="ticket && ticket.ticketTags">
                                        <button v-for="(row, index) in ticket.ticketTags" :key="index" type="button" class="btn btn-sm">{{ row.tags_name.title }}</button> 
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="text-right">
                            <button @click="closeModal" type="button" class="btn btn-secondary btn-xs mr-2">
                                Close
                            </button>
                            <button type="button" @click="store_comms" class="btn btn-primary btn-xs">Submit</button>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import Treeselect from '@riophae/vue-treeselect'
import '@riophae/vue-treeselect/dist/vue-treeselect.css'
import Swal from 'sweetalert2'

export default {
    props: ['base_url', 'api_token', 'token_id'],
    components:{
        Treeselect
    },
    data(){
        return{
            auth_admin: null,
            auth_admin_permission: null,
            ticket: null,
            users: null,
            ticket_tags: null,
            comments: null,
            total_comments: null,
            user_id: null,
            tag_id: null,
            tag_count: null,
            activity_logs: [],
            last_activity: null,
            assign_time_duration: null,
            start_time_duration: null,
            fixed_time_duration: null,
            close_time_duration: null,
            create_time: null,
            comment: "",
            attachment: "",
            aws_medias: null,
            tags: []
        }
    },
    created(){
		this.setup_urls()
		this.ajax_headers_setup()
	},
	mounted(){
	   this.fetch_init_data();
    },
    methods:{
        tagSelect: async function (node) {

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Are you sure?',
                text: 'Do you want to add tag '+node.label+' to this #'+this.ticket.ticket_number,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                reverseButtons: true,
                customClass: {
                confirmButton: 'btn btn-success ml-3',
                cancelButton: 'btn btn-danger'
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    var ref = this
                    ref.tags.push(node.id)
                    ref.update_tags()
                }
            })
        },
        tagDeselect: async function (node) {

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Are you sure?',
                text: 'Do you want to remove tag '+node.label+' from this #'+this.ticket.ticket_number,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                reverseButtons: true,
                customClass: {
                confirmButton: 'btn btn-success ml-3',
                cancelButton: 'btn btn-danger'
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    var ref = this
                    var tag_index = ref.tags.indexOf(node.id);
                    ref.tags.splice(tag_index, 1)
                    ref.update_tags()
                }
            })
        },
        update_tags(){
            var ref=this;
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/ticket_tag_update');

            jq.post(url, {ticket_id: ref.ticket.id, tags: ref.tags}, function(res){
                ref.alert(res.msg);
                ref.fetch_init_data()
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        fetch_init_data(){
            var ref=this;
            var jq=ref.jq();
            ref.wait_me('.comms')
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_token_details');
            var qstr = {
                token_id: ref.token_id
            }
            jq.get(url, qstr, function(res){
                ref.auth_admin = res.data.auth_admin
                ref.auth_admin_permission = res.data.auth_admin_permission
                ref.ticket = res.data.ticket
                ref.users = res.data.users
                ref.ticket_tags = res.data.ticket_tags
                ref.comments = res.data.comments
                ref.total_comments = res.data.total_comments
                ref.tag_count = res.data.tag_count
                ref.activity_logs = res.data.activity_logs
                ref.last_activity = res.data.last_activity
                ref.assign_time_duration = res.data.assign_time_duration
                ref.start_time_duration = res.data.start_time_duration
                ref.fixed_time_duration = res.data.fixed_time_duration
                ref.close_time_duration = res.data.close_time_duration
                ref.create_time = res.data.create_time
                ref.aws_medias = res.data.aws_medias
                ref.tag_id = []
                ref.tag_id = res.data.ticket.ticket_tags.map(ele => {
                    return ele.t_tag_id
                })
                ref.tags = ref.tag_id
                ref.wait_me('.comms', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.comms', 'hide')
            });
        },
        store_comms(){
            var ref=this;
            var jq=ref.jq();
            ref.wait_me('.comms')
            var url=ref.apiUrl('api/v1/admin/ajax/create_or_update_company_comms');

            jq.post(url, ref.comms, function(res){
                ref.alert(res.msg);
                ref.$emit('fetchComms', true)
                ref.$emit('modalClose', true)
                ref.wait_me('.comms', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.comms', 'hide')
            });
        },
        closeModal(){
            var ref = this
            // ref.comms.id = null
            ref.$emit('modalClose', true)
        },
        changeAttachment(event){
            this.attachment = event.target.files[0]
        },
        store_comments(){
            var ref=this;
            var jq=ref.jq();
            let formData = new FormData();
            formData.append('attachment', ref.attachment);
            formData.append('comment', ref.comment);
            formData.append('token_id', ref.token_id);
            ref.wait_me('.comment_form')

            jq.ajax({
                url: ref.base_url+'/api/v1/admin/ajax/comment_store',
                data: formData,
                type: "POST",
                contentType: false,
                processData: false,
                success: function(res) {
                    ref.alert(res.msg);
                    ref.fetch_init_data();
                    ref.wait_me('.comment_form', 'hide')
                },
                error: function(err) {
                    ref.alert(ref.err_msg(err), 'error');
                    ref.wait_me('.comment_form', 'hide')
                }
            })
            
        }
    }
}
</script>

<style scoped>
    .modal.fade.show {
        transition: .3s;
        backdrop-filter: blur(1px);
        background-color: #01223770;
    }

    .card-height{
        height: 450px !important;
        overflow-y: scroll;
        overflow-x: hidden;
    }
    .remove-input-data{
        position: absolute;
        top: 11px;
        right: 25px;
        color: #8e9fa7;
    }
    .btn.btn-secondary{
        padding: 3px 10px !important;
    }
    .btn.btn-primary{
        padding: 3px 10px !important;
    }
    .card{
        margin-bottom: 17px !important;
    }
    .fa-times{
        font-size: 20px !important;
        color: #cbc2c2 !important;
    }
    .modal-lg{
        max-width: 1200px !important;
    }
    .left-card-body{
        padding: 1.25rem 0 !important;
    }
    .status_deactive{
        font-size: 14px !important;
        background: none !important;
        border: 1px solid #ebe0e0 !important;
        color: #ddd !important;
        margin-right: 5px !important;
        padding: 5px 10px !important;
    }
    .ticket-number{
        background: #f2f3f5;
        padding: 5px;
        text-align: center;
        margin: 0px 0 20px;
        font-size: 30px;
        font-weight: 700;
        color: #2E115C;
        letter-spacing: 0.3px;
        border-radius: 0.25rem;
    }
    .token-btn{
        padding: 15px 20px!important;
        background: #2e1153 !important;
    }
    .right-content-bg{
        background: #f2f3f5;
        padding: 5px;
        text-align: center;
        margin: 0px 0 20px;
        /* font-size: 30px; */
        /* font-weight: 700; */
        color: #2E115C;
        letter-spacing: 0.3px;
        border-radius: 0.25rem;
    }
    .title_box_status{
        color: #fff;
        letter-spacing: .4px;
        background: #2e1153;
        padding: 7px 10px;
        font-size: 12px;
        font-weight: 500;
        text-align: center;
        border-radius: 0.25rem;
        margin: 20px 0 15px;
    }
    .status_close_btn {
        color: #2e1153;
        letter-spacing: .3px;
        background: #ccc;
        padding: 5px 10px;
        font-size: 14px;
        font-weight: 700;
        text-align: center;
        border-radius: 0.25rem;
        margin: 20px 0 15px;
    }
    .assigned_box {
        color: #dbb232;
        background: #f2f3f5;
        padding: 5px 10px;
        font-size: 14px;
        font-weight: 500;
        width: 100%;
        border-radius: 0.25rem;
        margin-top: 15px;
    }
    .single_comment_admin{
        background: #f2f3f5;
        margin: 15px 0;
        padding: 15px;
        display: flex;
        width: 100%;
    }
    .comment_info_outer{
        width: 68%;
    }
    .comment_info{
        text-align: left;
    }
    .comment_box .single_comment_admin .comment_info_outer .comment_info:before {
        left: 99%;
        border-left: 35px solid #fff;
    }
    .comment_box .single_comment_admin .comment_info_outer .comment_info:before, .comment_box .single_comment_user .comment_info_outer .comment_info:before {
        content: "";
        position: absolute;
        top: 0;
        width: 0;
        height: 0;
        border-top: 15px solid transparent;
        border-bottom: 15px solid transparent;
    }
    .comment_box .single_comment_admin .user_info_outer, .comment_box .single_comment_user .user_info_outer {
        width: 32%;
    }
    .comment_box .single_comment_admin .user_info_outer .user_info {
        margin-left: 45px;
    }
    .comment_box .single_comment_admin .comment_info_outer .comment_info, .comment_box .single_comment_user .comment_info_outer .comment_info {
        /* height: 55px; */
        background: white;
        position: relative;
        -moz-border-radius: 10px;
        -webkit-border-radius: 10px;
        border-radius: 5px;
        padding: 15px;
    }
    .comment_box .single_comment_admin .user_info_outer .user_info .name, .comment_box .single_comment_user .user_info_outer .user_info .name {
        line-height: 16px;
    }
    .comment_box .single_comment_admin .user_info_outer, .comment_box .single_comment_user .user_info_outer {
        width: 32%;
    }
    .comment_box .single_comment_admin .user_info_outer .user_info {
        margin-left: 45px;
    }
    .comment_box .single_comment_admin .user_info_outer .user_info, .comment_box .single_comment_user .user_info_outer .user_info {
        background: #2e1153;
        border-radius: 50px;
        color: #fff;
        align-self: center;
        padding: 10px;
        font-size: 13px;
        align-items: center;
        display: flex;
    }
    .comment_box .single_comment_admin .user_info_outer .user_info img, .comment_box .single_comment_user .user_info_outer .user_info img {
        width: 30px;
        border-radius: 40px;
        height: 30px;
        margin-right: 12px !important;
    }
    .attachment {
        padding: 2px 7px;
        margin-left: 5px;
    }
    .attachment {
        border: 1.5px solid #b6b4ca;
        width: fit-content;
        border-radius: 4px;
        color: #625f8b;
        font-size: 13px;
        display: inline-block;
        margin-top: 8px;
    }
    .attachment:hover {
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
        border-color: #ff7f00;
    }
    .attachments-width{
        max-width: 18% !important;
    }
    .btn.btn-primary{
        padding: 3px 10px!important;
    }
    .card-header {
        padding: 0.75rem 0 !important;
    }
</style>