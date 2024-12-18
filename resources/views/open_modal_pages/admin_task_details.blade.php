<style type="text/css">
    .fa-thumb-tack{
        cursor: pointer;
        color: #00a8ff;
}
.fa-rotate-45 {
        color: #707070 !important;
        -webkit-transform: rotate(45deg);
        -moz-transform: rotate(45deg);
        -ms-transform: rotate(45deg);
        -o-transform: rotate(45deg);
        transform: rotate(45deg);
}
.remark{
    width: 100%;
    float: left;
    min-height: 20px;
    border-bottom: .5px dashed #ddd;
    font-size: 13px;
    padding: 12px 0px 6px 0px;
}
.remark:last-child{
    border-bottom: 0px;
}
.remark .fa{
    float: right;
    width: auto;
    padding-right: 2px;

}
.remark_content{
    background: none !important;
    padding: 0 !important;
    float: left;
    width: 90%;
    margin-top: -5px;
    font-size: 12px;
    font-weight: 400;
}
.remark_content ul{
    display: inline-flex;
}
.remark_content ul li{
    margin-right: 10px;
}
.list-dashed{
    font-size: 12px;
}
.list-dashed li{
    border-bottom: .5px dashed #e6e5e5;
    line-height: 15px;
}
.list-dashed li:last-child{
    border-bottom: 0;
}
.list-dashed li small{
    font-size: 14px;
    line-height: 23px
}
.list-dashed li p{
        margin-bottom: 6px;
}
.label-lg{
        padding: 6px 10px !important;
    font-size: 16px !important;
    font-weight: 600 !important;
}
.img_circle{
    border-radius: 100%
}
small.text-muted{
    font-size: 13px;
}
.box-white{
    margin-bottom: 10px;
}
.activity{
    font-size: 12px !important;
    border-bottom: .5px dashed #e3e8ec;
    text-align: justify;
    padding: 7px 0px !important;
    font-weight: 400;
}
.activity:last-child{
    border-bottom: 0;
}

.review-block-title {
    font-size: 15px;
    font-weight: 700;
    }

.info_middle {
    margin: 0;
    position: absolute;
    top: 50%;
    left: 50%;
    margin-right: -50%;
    transform: translate(-50%, -50%);
    font-size: 12px;
}
.custom_blue_scroll::-webkit-scrollbar {
  width: 5px;
}

.custom_blue_scroll::-webkit-scrollbar-track {
  background: none; 
}
 
.custom_blue_scroll::-webkit-scrollbar-thumb {
  background: #00a8ff; 
}

.custom_blue_scroll::-webkit-scrollbar-thumb:hover {
  background: #00a8ff; 
}
.icon-colored{
    padding: 4px !important;
}

.icon-colored-new{
        background: #fff !important;
    border: 1px solid #2e58a6 !important;
    padding: 3px 5px !important;
    z-index: 1 !important;
    border-radius: 50% !important;
    font-size: 10px !important;
    cursor: pointer !important;
    color: #2e58a6;
    width: 20px;
    height: 20px;
}
.icon-colored-new:hover{
    background: #2e58a6 !important;
    color: #ff7f00 !important;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s !important;
}
.table thead tr th{
  border-bottom: none;
  padding-top: 6px;
  padding-bottom: 5px;
  background: #f6f8fa;
  font-size: 12px;
  font-weight: 700;
  color: rgb(98, 95, 139);
}
.table tbody tr td{
  font-size: 12px;
  color: rgb(98, 95, 139);
  padding: 1px 10px;
}


.download_btn{
  color: #c3c3c3;
  cursor: pointer;
  font-size: 12px;
  margin-left: 5px;
}
.download_btn:hover{
  color: #ff7f00 !important;
  transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
}

.applyBtn {
    background-color: #2e58a6 !important;
    border-width: 1px !important;
    border-color: #2e58a6 !important;
    color: #fff !important;
    border-radius: 30px !important;
    padding: 0px 12px !important;
    height: 24px !important;
}
.applyBtn:hover {
    background-color: #fff !important;
    border-color: #2e58a6 !important;
    color: #2e58a6 !important;
}
</style>

<div class="row">
    <div class="col-md-8">

        <div class="card p-3 mb-3" style="color: rgb(253 137 22);border-width: 1px; border-radius: .25rem; background: #fff !important; border-color: #ff7f00 #b7b4d4 #b7b4d4 #ff7f00;position: relative;">
          
          {{-- <div class="box-white" style="border-bottom: .5px dashed #e3e8ec;margin-bottom: 15px;padding: 0px 0 20px;">
            <div style="text-align-last: end; position: absolute; right: 5px;">
                @if($admin_task->priority ==1)
                <img src="{{ asset('assets/img/fire_icon.PNG') }}" class="img-responsive" style="width: 14px;margin-top: 0px;margin-left: -2px;" data-toggle="tooltip" data-original-title="Important">
                <span style="font-size: 12px;color: red;margin-right: 10px; font-weight: 600;">Important</span>
                @endif              
            </div>
         </div> --}}

        @if($admin_task->description)
            <div class="box-white mb-0" style="/*border-top: .5px dashed #e3e8ec;margin-top: 15px;*/padding: 0px 0 0;">

                <div style="text-align-last: end; position: absolute; right: 5px;">
                    {{-- @if(is_null(@$admin_task->lead_id)) --}}
                    @if($admin_task->priority ==1)
                    <img src="{{ asset('assets/img/fire_icon.PNG') }}" class="img-responsive" style="width: 14px;margin-top: 0px;margin-left: -2px;" data-toggle="tooltip" data-original-title="Important">
                    <span style="font-size: 12px;color: red;margin-right: 10px; font-weight: 600;">Important</span>
                    @endif
                  {{-- @endif --}}
                  
                </div>

                <small class="text-muted"> Task Description</small>
                <small class="text-small">{{ $admin_task->description }}</small>
            </div>
        @endif


        @if($sub_tasks->isNotEmpty())
        <div class="box-white" style="border-top: .5px dashed #e3e8ec;margin-top: 15px;padding: 15px 0 0;">
            <span style="font-size: 12px; font-weight: 700; color: rgb(253 137 22);">Sub Task List</span>
            <div class="table-responsive mt-2">
            <table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">#</th>
                        <th>What to do</th>
                        <th class="text-center" width="10%">Weight</th>
                        <th class="text-center" width="10%">Status</th>
                    </tr>
                </thead>
                <tbody>
                  @foreach($sub_tasks as $key => $chl)
                    <tr>
                        <td class="text-center">{{ ++$key }}</td>
                        <td>{{ $chl->title }}</td>
                        <td class="text-right">{{ $chl->weight }}</td>
                        <td class="text-center">
                          @if($chl->subtask_status==1)
                            <i class="btn-sub-task-status fa fa-check-circle text-success fa-lg hand tooltips" aria-hidden="true" title="{{ $chl->editor->name }}" data-id="{{ $chl->id }}" data-status="1"></i>
                          @else
                            <i class="btn-sub-task-status fa fa-check-circle text-secondary fa-lg hand tooltips" @if($chl->editor) title="{{ $chl->editor->name }}" @endif aria-hidden="true" data-id="{{ $chl->id }}" data-status="0"></i>
                          @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
        </div>
        @endif
        <div class="box-white" style="border-top: .5px dashed #e3e8ec;margin-top: 15px;padding: 15px 0 0;">
            <span style="font-size: 12px;color: #343434;font-weight: 600;"><i class="fa fa-calendar-check-o" style="color: #908f8f;" data-toggle="tooltip" data-title="Deadline"></i>
            <?php
                    if($admin_task->task_date_time){
                     
                        $deadline=date('d M Y', strtotime($admin_task->task_date_time));
                        $admin_task_date=date('H:i A', strtotime($admin_task->task_date_time));
                        $now= Carbon\Carbon::now();

                        if($admin_task->task_status!='Finish'){

                        $result=diff_in_days($now, $deadline);

                        if($result<0){

                             echo '<span style="color: #d73535;">'. $deadline.' '. '</span>';
                        echo '<i class="fa fa-clock-o mx-1" style="color: #908f8f;font-size:13px;" data-toggle="tooltip" data-title="Time"></i>';
                        echo '<span style="color: #d73535;">'. $admin_task_date.' '. '</span>';
                            echo '<p class="text-danger mb-0" style="display: inline;">'.'<span style="background: #d73535;color: #fff;border-radius: 10px;padding: 1px 5px;margin-right: 5px;font-size: 10px;">Overdue</span>'.(-1)*$result.' days over'.'</p>';

                        }else if($result>1) {

                        echo '<span style="color: #2a5232;">'. $deadline.' '. '</span>';
                        echo '<i class="fa fa-clock-o mx-1" style="color: #908f8f;font-size:13px;" data-toggle="tooltip" data-title="Time"></i>';
                        echo '<span style="color: #2a5232;">'. $admin_task_date.' '. '</span>';

                        echo '<p class="text-success" style="display: inline;">'.$result.' days remaining'.'</p>';
                        }
                        else if($result==1) {

                        echo '<span style="color: #2a5232;">'. $deadline.' '. '</span>';
                        echo '<i class="fa fa-clock-o mx-1" style="color: #908f8f;font-size:13px;" data-toggle="tooltip" data-title="Time"></i>';
                        echo '<span style="color: #2a5232;">'. $admin_task_date.' '. '</span>';

                        echo '<p class="text-success" style="display: inline;"> Tomorrow</p>';
                        }                            
                        else 
                        {
                        echo '<span style="color: #1a1717;">'. $deadline.' '. '</span>';
                        echo '<i class="fa fa-clock-o mx-1" style="color: #908f8f;font-size:13px;" data-toggle="tooltip" data-title="Time"></i>';
                        echo '<span style="color: #1a1717;">'. $admin_task_date.' '. '</span>';
                        }
                        }
                      

                    }
                ?>
        </span>
        </div>
        </div>

        <div class="box-white" style="background: #d8e2e7; padding: 0; margin-bottom: 15px;">

            @if($admin_task->task_status == 'Created')
                <span class="label label-warning label-sm" style="padding: 4px 6px;font-size: small;font-weight: 400;">Pending</span>
            @elseif($admin_task->task_status == 'Start')
                <span class="label label-info label-sm" style="padding: 4px 6px;font-size: small;font-weight: 400;">In Process</span>
            @elseif($admin_task->task_status == 'Pause')
                <span class="label label-danger label-sm" style="background: rgb(206, 116, 118);padding: 4px 6px;font-size: small;font-weight: 400;">Paused</span>
            @elseif($admin_task->task_status == 'Finish')
                <span class="label label-success label-sm" style="padding: 4px 6px;font-size: small;font-weight: 400;">Completed</span> 
            @endif

             @if($admin_task->task_category)
              <span class="label tooltips" style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;border: 1px solid #2e58a6;" title="Task Type">
                {{ $admin_task->task_category->name }}
              </span>
            @endif

            {{-- @if($admin_task->added_by == $agent_id || $agent_role->role_id<4)
                <a href="{{ url('agent/tasks/edit') }}/{{ $admin_task->id }}" class="btn btn-sm icon-colored-new" data-toggle="tooltip" title="Edit Task" data-original-title="Edit Task" style="">
                    <span class="fa fa-pencil"></span>
                </a>
            @endif --}}
            
            <div style="float: right;">

                <button id="accept_task" class="btn btn-sm btn-default mr-1" data-task-id="{{$admin_task->id}}" data-toggle="tooltip" title="Accept" data-placement="top" style="height: min-content;padding: 0 5px;font-weight: 400;font-size: small;">
                  Accept
                </button>

                <button id="accept_task_loading" class="btn btn-sm btn-default mr-1" data-toggle="tooltip" title="Accept" data-placement="top" style="height: min-content;padding: 0 5px;font-weight: 400;font-size: small;">
                  Accept
                  <i class="fa fa-refresh fa-spin"></i>
                </button>

                <span id="accepted_task" class="btn btn-sm btn-success mr-1" data-toggle="tooltip" title="Accepted" data-placement="top" style="height: min-content;padding: 0 5px;font-weight: 400;font-size: small;">
                  Accepted
                </span>

                <button class="btn btn-sm btn-success btn_task_status task_status_start" data-svalue="Start" data-id="{{$admin_task->id}}" data-toggle="tooltip" title="Start" data-placement="top" style="height: min-content;padding: 0 5px;font-weight: 400;font-size: small;"> Start</button>

                <button class="btn btn-sm btn-warning btn_task_status task_status_pause" data-svalue="Pause" data-id="{{$admin_task->id}}" data-toggle="tooltip" title="Pause" data-placement="top" style="height: min-content;padding: 0 5px;font-weight: 400;font-size: small;"> Pause</button>

                <button class="btn btn-sm btn-info btn_task_status task_status_finish" data-svalue="Finish" data-id="{{$admin_task->id}}" data-toggle="tooltip" title="Finish this Task" data-placement="top" style="height: min-content;padding: 0 5px;font-weight: 400;font-size: small;"> Finish</button>

                <button class="btn btn-sm btn-info btn_task_status task_status_completed" data-toggle="tooltip" title="Task Completed" data-placement="top" style="height: min-content;padding: 0 5px;font-weight: 400;font-size: small;"> Completed</button>

                {{-- 1=created, 2=start, 3=Pause, 4=Finish --}}

            </div>
        </div>
        
        

        <div class="box-white">

            <div class="" style="padding: 10px;height: 380px; border: solid 1px rgba(197, 214, 222, .7); border-radius: .25rem !important;background: #f2f3f5;">
                {{-- {!!Form::open(array('route'=>'task_remarks_store','method'=>'POST','id'=>'remarks_reset'))!!}  --}}
                <div style="padding: 10px 0 15px;" id="add_task_comment">
                    <div style="display: flex; width: 100%;">
                        <div style="width: 85%;">
                            <input type="text" class="form-control write-something" placeholder="Add a comment" style="border: solid 1px rgba(197, 214, 222, .7);background: #fff;" v-model="remarks">
                        </div>
                        <div style="width: 15%; display: flex; padding-top: 3px;padding-left: 8px;">
                            <span class="btn btn-sm pull-right applyBtn" id="remarks_submit" style="height: fit-content;" v-on:click="add_task_comment()">Save</span>
                        </div>
                    </div>
                </div>
                {{-- {!! Form::close()!!} --}}
              <div class="tabs tabs-task-details-modal tabs-style-tzoid">
                <nav>
                  <ul>
                    <li>
                      <a href="#section-tzoid-1" class="icon icon-comment">
                        <span>Comments</span>
                        @if($task_remarks->isNotEmpty())
                        <span class="label label-pill counter_label">{{ $task_remarks->count() }}</span>
                        @endif
                      </a>
                    </li>
                    <li>
                      <a href="#section-tzoid-2" class="icon icon-user">
                        <span>Activity Log</span>
                      </a>
                    </li>
                  </ul>
                </nav>
                <div class="content-wrap">
                  <section id="section-tzoid-1">
                    <div class="row">
                      <div class="col-md-12" style="padding: 0 5px;">
                        <div class="custom_blue_scroll" style="background: #fff; height: 222px; overflow-y: auto;overflow-x: hidden;">
                          
                          <div class="messenger-dialog-area" style="padding: 0;max-height: 250px;overflow-x: auto;">
                            <div class="messenger-message-container">

                                <div style="width: 100%" id="admin_task_comments">

                                    <div v-for="(row, index) in admin_task_remarks" class="comments_div">
                                        <div v-show="!row.edit" class="remark">
                                            <i class="fa fa-edit edit_remarks_div" style="margin-right:7px;" v-on:click="edit_row(row)"></i>

                                            <i v-if="row.pin_status==0" name="pin_update" class="fa fa-thumb-tack fa-rotate-45" style="margin-right:7px;" v-on:click="toggle_pin(row)"></i>
                                            <i v-else-if="row.pin_status==1" name="pin_update" class="fa fa-thumb-tack" style="margin-right:7px;" v-on:click="toggle_pin(row)"></i>

                                            <div class="remark_content"> 
                                                <p class="remarks_text mb-0" style="font-weight: 600;" v-html="row.remarks"></p>
                                                <span style="font-size: 12px;">
                                                @{{ row.creator.name }}
                                                <i class="fa fa-circle" style="display: contents;font-size: 3px;color:#d4d1d1"></i> 

                                                @{{ dDate(row.created_at) }}
                                                <i class="fa fa-circle" style="display: contents;font-size: 3px;color:#d4d1d1"></i> @{{ dDate(row.created_at, 'LT') }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="update_remarks_div mb-1" v-show='row.edit'>
                                            <textarea rows="2" class="form-control write-something edit_remarks"  name="remarks" placeholder="Comments..." required="" style="min-height: 50px; max-height: 50px;margin-top:5px;margin-bottom:5px;" v-model="row.remarks">}</textarea>
                                            <span>
                                                <span v-on:click="close_edit_row(row)" class="badge badge-danger badge-pill float-right ml-1 mb-1 hand">close</span>
                                                <span class="badge badge-info badge-pill float-right hand mb-1" v-on:click="update_remarks(row)">Update</span>
                                            </span>
                                        </div>

                                    </div>
                                    <span v-show="admin_task_remarks.length==0" class="info_middle text-danger">No Comment available</span>

                                </div>
                                {{-- End of  id="admin_task_comments" --}}

                            </div>
                        </div>

                        </div>
                      </div>
                    </div>
                  </section>
                  <section id="section-tzoid-2">
                    <div class="row">
                      <div class="col-md-12" style="padding: 0 5px;">
                        <div class="custom_blue_scroll" style="background: #fff; height: 222px; overflow-y: auto;overflow-x: hidden;">
                          @if($task_logs->isNotEmpty())
                          @foreach($task_logs as $row)
                            <div class="activity" style="text-align: justify;">
                                <b>{{$row->module_type}}</b> @if($row->summary != ''){{'('.@$row->summary.')'}}@endif <b>{{@$row->action_type}}</b>
                                <br/>
                                {{ $row->creator->name }} <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> 

                                {{ dDate($row->created_at) }}
                                <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> 
                                {{ dDate($row->created_at, 'g:i A') }}
                            </div>
                         @endforeach
                         @else
                         <span class="info_middle text-danger">No Activity Log available</span>
                         @endif
                        </div>
                      </div>
                    </div>
                  </section>
                </div>
              </div>
            </div>
        </div>
                    
    </div>

    <div class="col-md-4" style="padding-left: 0px">
        <div class="box-white" style="border: 1px solid gray;border-width: 1px;border-radius: .25rem;background: #f6f8fa !important;border-color: #ff7f00 #b7b4d4 #b7b4d4 #ff7f00; padding-bottom: 7px;">
            @if($responsible_person->isNotEmpty())
            <fieldset class="form-group mb-2">
                @foreach($responsible_person as $row)
                <div class="mt-2" style="display: flex;width: 100%;">
                    <div style="width: 16%; align-self: center;">
                        <img class="img-responsive img_circle"  style="height: 27px; width: 27px; border-radius: 5px; border: 1px solid #2e58a6;" src="{{ asset('/assets/img/avatar-2-64.png')}}" alt="User Image" data-toggle="tooltip" title="{{ $row->admin->name }} " data-placement="top">
                    </div>
                    <div style="width: 84%;line-height: 1;padding-top: 2px;">
                        <label class="form-label semibold" for="funding_status" style="font-size: 12px; color: #9b9b9b; margin-bottom: 0;">
                            Responsible
                        </label>
                      <span style="font-size: 12px; font-weight: 700; color: rgb(253 137 22);">{{ $row->admin->name }}</span>
                    </div>
                  </div>
                  @endforeach
            </fieldset>
            @endif
            @if($assisting->isNotEmpty())
            <fieldset class="form-group mb-2">
                @foreach($assisting as $row) 
                <div class="mt-2" style="display: flex;width: 100%;">
                    <div style="width: 16%; align-self: center;">
                        <img class="img-responsive img_circle"  style="height: 27px; width: 27px; border-radius: 5px; border: 1px solid #2e58a6;" src="{{ asset('/assets/img/avatar-2-64.png')}}" alt="User Image" data-toggle="tooltip" title="{{ $row->admin->name }}" data-placement="top">
                    </div>
                    <div style="width: 84%;line-height: 1;padding-top: 2px;">
                        <label class="form-label semibold" for="funding_status" style="font-size: 12px; color: #9b9b9b; margin-bottom: 0;">
                            Assisting
                        </label>
                      <span style="font-size: 12px; font-weight: 700; color: rgb(253 137 22);">{{ $row->admin->name }}</span>
                    </div>
                  </div>
                  @endforeach
            </fieldset>
            @endif
            @if($following->isNotEmpty())
            <fieldset class="form-group mb-2" style="border-top: .5px dashed #e3e8ec; padding-top: 5px;">
                @foreach($following as $row) 
                <div class="mt-2" style="display: flex;width: 100%;">
                    <div style="width: 16%; align-self: center;">
                        <img class="img-responsive img_circle"  style="height: 27px; width: 27px; border-radius: 5px; border: 1px solid #2e58a6;" src="{{ asset('/assets/img/avatar-2-64.png')}}" alt="User Image" data-toggle="tooltip" title="{{ $row->admin->name }}" data-placement="top">
                    </div>
                    <div style="width: 84%;line-height: 1;padding-top: 2px;">
                        <label class="form-label semibold" for="funding_status" style="font-size: 12px; color: #9b9b9b; margin-bottom: 0;">
                            Following
                        </label>
                      <span style="font-size: 12px; font-weight: 700; color: rgb(253 137 22);">{{ $row->admin->name }}</span>
                    </div>
                  </div>
                  @endforeach
            </fieldset>
            @endif
            
        </div>
        <div class="box-white">
            <fieldset class="form-group mb-0">
                <div style="display: flex;width: 100%;">
                    <div style="width: 16%; align-self: center;">
                        <img class="img-responsive img-circle"  style="height: 27px; width: 27px; border-radius: 5px; border: 1px solid #2e58a6;" src="#" alt="Picture" data-toggle="tooltip" title="{{-- {{$row->added_by_data->name}} --}} Created By" data-placement="top" onerror="this.src='{{ no_img() }}';">
                    </div>
                    <div style="width: 84%;line-height: 1;padding-top: 2px;">
                        <label class="form-label semibold" for="funding_status" style="font-size: 12px; color: #9b9b9b; margin-bottom: 0;">
                            Created By
                        </label>
                      <span style="font-size: 12px; font-weight: 700; color: rgb(253 137 22);">{{ $admin_task->creator->name }}
                      <span class="text-muted" data-toggle="tooltip" data-original-title="Created On" style="padding-top: 0; font-size: 10px !important; margin-top: 2px;">
                        {{ dDate($admin_task->created_at) }} , {{ dDate($admin_task->created_at, 'g:i A') }}
                      </span></span>
                    </div>
                  </div>
            </fieldset>
        </div>

        @if($admin_task->task_file)
        <div class="box-white">
            <fieldset class="form-group mb-0">
                <label class="form-label semibold" for="funding_status" style="font-size: 12px;color: #333 !important;font-weight: 700;">
                    Attachment
                </label>
                    <span style="font-size: 13px;">Attachment available</span>
                    <a class="download_btn" data-toggle="tooltip" title="Download" data-placement="top" href="{{ route('admin.download-media', ['id'=>$admin_task->task_file]) }}"> <i class="fa fa-download"></i> 
                    </a>            
            </fieldset>
        </div>
        @endif
         {{-- /Activity Logs --}}
    <input type="hidden" id="base" value="{{url('/')}}">
    </div>
</div>

<script type="text/javascript">
$(function(){

    $('tooltips').tooltip();

    $('#modal_page_footer').hide();

    [].slice.call( document.querySelectorAll( '.tabs-task-details-modal' ) ).forEach( function( el ) {
          new CBPFWTabs( el );
    });

  $('.btn_task_status').hide();

  var task_status="{{ $admin_task->task_status ?? 'Created' }}";
  var task_accepted={{ $admin_task->accepted ?? 0 }};
  if(task_status=='Created' && task_accepted==1){
    $('.task_status_start').show();
  }else{
    $('.task_status_start').hide();
  }

  if(task_status=='Start'){
    $('.task_status_pause, .task_status_finish').show();
  }else if(task_status=='Pause'){
    $('.task_status_start').show();
  }else if(task_status=='Finish'){
    $('.task_status_completed').show();
  }

  $('.btn_task_status').on('click', function(){

    var self=$(this);
    var task_status=self.data('svalue');

    if(!task_status) return false;

    swal({
      title: "Are you sure you want to change task status?",
      text: "Press Yes to confirm and No to Cancel.",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes",
      cancelButtonText: "No"
    }, function(isConfirm){

      if(isConfirm && task_status){

        var form_data={
          api_token: "{{ $api_token }}",
          task_id: self.data('id'),
          task_status: task_status
        }

        $.post("{{ route('api.v1.admin.post-ajax', ['name'=>'update_admin_task_status']) }}",
          form_data
        ).done(function(res){

          pop_up_msg(res.msg, 'success', function(){

            window.location.reload();
                        
          });

        }).fail(function(error){

            pop_up_msg(err_msg(error), 'error');

        });

      }

    });

  });

  $('#accept_task, #accept_task_loading, #accepted_task').hide();

  var accepted_task={{ $admin_task->accepted }};

  if(accepted_task) $('#accepted_task').show();
  else $('#accept_task').show();

  $('#accept_task').on('click', function(){

    var task_id=$(this).data('taskId');

    swal({
      title: "Are you sure you want to accept this task?",
      text: "Press Yes to confirm and No to Cancel.",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes",
      cancelButtonText: "No"
    }, function(isConfirm){

      if(isConfirm){

        form_data={
          api_token: "{{ $api_token}}",
          task_id: task_id
        }

        $('#accept_task').hide();
        $('#accept_task_loading').show();

        $.post("{{ route('api.v1.admin.post-ajax', ['name'=>'accept_admin_viewed_task']) }}",
          form_data
        ).done(function(res){

          pop_up_msg(res.msg, 'success', function(){

              $('#accepted_task').show();
              $('#accept_task_loading').hide();
              $('.task_status_start').show();
              
          });

        }).fail(function(err){

            pop_up_msg(err_msg(err), 'error', function(){

              $('#accept_task').show();
              $('#accept_task_loading').hide();
              $('.task_status_start').hide();

            });

        });

      }

    });

  });

  $('[data-toggle="tooltip"]').tooltip();

  $("i[name='pin_update']").on("click", function () { 
      var host = $('#base').val();
      var task_id = $('#task_id').val();
      var id = $(this).data("id"); 
      var pin_val = $(this).data("pin_value"); 

      if (pin_val == 1) {
          $("#"+id).addClass('fa-rotate-45');
          $("#"+id).data("pin_value",0);
      }
      else{
          $("#"+id).removeClass('fa-rotate-45');
          $("#"+id).data("pin_value",1);
      }
      var urll="{{ url('agent/tasks/remarks/pin_update') }}/"+pin_val+"/"+id;
      var msg_success = 'Status Updated Successfully.';
      var msg_error = 'Something went wrong!';
      $.ajax({
          url:urll,
          success: function(data){
             notify('success',msg_success);
            $('#comment_div').load(host + '/agent/tasks/get_comment/'+task_id);
          },
          error: function (data) {
              notify('error',msg_error);
          }
      });
  });

  $('.update_btn_div').on('click', function(){ 
      var task_id = $('#task_id').val();
      var host = $('#base').val();
      var remarks = $(this).closest('div[class*="comments_div"]').find('.edit_remarks').val();
      var remarks_id = $(this).closest('div[class*="comments_div"]').find('.remarks_id').val();
      var urll ="{{ url('agent/tasks/task_comment_update')}}/"+remarks_id+"/"+remarks;
      var msg_success = 'Updated Successfully.';
      var msg_error = 'Something went wrong!';
      $.ajax({
          url:urll,
          success: function(data){
             notify('success',msg_success);
             $('#comment_div').load(host + '/agent/tasks/get_comment/'+task_id);
          },
          error: function (data) {
              notify('error',msg_error);
          }
      });
  });

  var add_task_comment=new Vue({
    el: "#add_task_comment",
    data:function(){
        return {
            remarks:''
        };
    },
    methods:{
        add_task_comment:function(){

            var ref=this;

            var data={
                admin_task_id: "{{ $admin_task->id }}",
                remarks: ref.remarks,
                api_token: "{{ $api_token }}"
            };

            $.post("{{ route('api.v1.admin.post-ajax', ['name'=>'add_admin_task_remarks']) }}", data, function(res){

                pop_up_msg(res.msg, 'success',function(){
                    ref.remarks='';
                    admin_task_comment.fetch_remarks();
                });

            }).fail(function(err){

                pop_up_msg(err_msg(err), 'error');

            });

        }
    }
  });

  var admin_task_comment=new Vue({
    el: "#admin_task_comments",
    data: function(){
        return {
            admin_task_remarks:[]
        }
    },
    methods:{
        dDate:function(dt, format="DD MMM YYYY"){
            return moment(dt).format(format);
        },
        edit_row:function(row){
            row.edit=true;
        },
        close_edit_row:function(row){
            row.remarks=row.temp_remarks;
            row.edit=false;
        },
        update_remarks:function(row){

            var data={
                remarks: row,
                api_token: "{{ $api_token }}"
            }

            $.post("{{ route('api.v1.admin.post-ajax', ['name'=>'update_admin_task_remarks']) }}", data, function(res){

                pop_up_msg(res.msg, 'success',function(){
                    row.temp_remarks=row.remarks;
                    row.edit=false;
                });

            }).fail(function(err){

                pop_up_msg(err_msg(err), 'error');

            });

        },
        toggle_pin:function(row){

            if(row.pin_status==0){
                row.pin_status=1;
            }else if(row.pin_status==1){
                row.pin_status=0;
            }

            var data={
                remarks: row,
                api_token: "{{ $api_token }}"
            }

            $.post("{{ route('api.v1.admin.post-ajax', ['name'=>'toggle_admin_remarks_pin']) }}", data, function(res){

                pop_up_msg(res.msg, 'success',function(){
                    row.temp_remarks=row.remarks;
                    row.edit=false;
                });

            }).fail(function(err){

                pop_up_msg(err_msg(err), 'error');

            });

        },
        fetch_remarks:function(){

            var ref=this;

            var data={
                admin_task_id: "{{ $admin_task->id }}",
                api_token: "{{ $api_token }}"
            }

            $.get("{{ route('api.v1.admin.get-ajax', ['name'=>'admin_task_remarks']) }}", data, function(res){
                ref.admin_task_remarks=res.data.admin_task_remarks;
            }).fail(function(err){

                pop_up_msg(err_msg(err), 'error');

            });

        }
    },
    mounted:function(){

        this.fetch_remarks();

    }

  });

  $('.btn-sub-task-status').on('click', function(){

    var self=$(this);

    var data={
      id: self.data('id'),
      status: self.data('status'),
      api_token: "{{ $api_token }}"
    };

    self.removeClass('fa-check-circle').addClass('fa-refresh fa-spin');

    var url="{{ route('api.v1.admin.post-ajax', ['name'=>'update_admin_subtask_status']) }}";

    $.post(url, data, function(res){

      pop_up_msg(res.msg);

      var status=res.data.status;
      var editor=res.data.editor;

      self.data('status', status);

      if(status){
        self.removeClass('text-secondary').addClass('text-success');
      }else{
        self.removeClass('text-success').addClass('text-secondary');
      }

      if(editor){
        self.attr('title', editor);
      }

    }).fail(function(err){

      pop_up_msg(err_msg(err), 'error');

    }).always(function(){
      self.removeClass('fa-refresh fa-spin').addClass('fa-check-circle');
    });

  });
        
}); //End of jquery   
</script>