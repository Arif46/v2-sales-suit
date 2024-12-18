<style type="text/css">
  
/*  bhoechie tab */

div.bhoechie-tab-container {
    z-index: 1;
}
div.bhoechie-tab-container {
    z-index: 10;
    background-color: #ffffff;
    padding: 0 !important;
    border-radius: 4px;
    -moz-border-radius: 4px;
    /* border: 1px solid #ddd; */
    background-clip: padding-box;
    opacity: 0.97;
    filter: alpha(opacity=97);
}
div.bhoechie-tab-menu{
  padding-right: 0;
  padding-left: 0;
  padding-bottom: 0;
}
div.bhoechie-tab-menu div.list-group{
  margin-bottom: 0;
}
div.bhoechie-tab-menu div.list-group .nav-item>a{
  margin-bottom: 0;
  color: rgb(98, 95, 139);
}
div.bhoechie-tab-menu div.list-group .nav-item>a .glyphicon,
div.bhoechie-tab-menu div.list-group .nav-item>a .fa {
  color: #5A55A3;
}
div.bhoechie-tab-menu div.list-group .nav-item>a:first-child{
  border-top-right-radius: 0;
  -moz-border-top-right-radius: 0;
}
div.bhoechie-tab-menu div.list-group .nav-item>a:last-child{
  border-bottom-right-radius: 0;
  -moz-border-bottom-right-radius: 0;
}
div.bhoechie-tab-menu div.list-group .nav-item>a.active,
div.bhoechie-tab-menu div.list-group .nav-item>a.active .glyphicon,
div.bhoechie-tab-menu div.list-group .nav-item>a.active .fa{
  background-color: #eef2f4;
  background-image: #5A55A3;
  color: #ff7f00;
  font-weight: bolder;
}
/*div.bhoechie-tab-menu div.list-group .nav-item>a.active:after{
  content: '';
  position: absolute;
  left: 100%;
  top: 50%;
  margin-top: -13px;
  border-left: 0;
  border-bottom: 13px solid transparent;
  border-top: 13px solid transparent;
  border-left: 10px solid #2e58a6;
}*/

div.bhoechie-tab-content{
  background-color: #eef2f4;
  border: 1px solid #eeeeee; 
  padding-left: 0;
  padding-top: 5px;
  padding-bottom: 5px;
}

div.bhoechie-tab div.bhoechie-tab-content:not(.active){
  display: none;
}

/*New Style*/
.list_group_item{
  padding: 9px 9px !important;
  width: 40px;
  border: 1px solid #fff;
  border-top: 1px solid #f2f3f5;
  border-left: 1px solid #f2f3f5;
}
.list_group_item h4{
  margin-bottom: 0;
  font-size: 11px;
}
.list_group_item span{
  font-size: 11px;
}
div.bhoechie-tab-container{
  display: flex;
}
/*.info_middle{
  display: inherit;
    font-size: smaller;
    text-align-last: center;
    margin-top: 35%;
}*/
div.bhoechie-tab-menu{
  background: #eef2f4;
}
.scroll_design{
  padding: 0;
    height: 191px;
    overflow-y: auto;
    overflow-x: hidden;
    /*border: 1px solid #f2f3f5;*/
    background: #eef2f4;
}
 

.tab_add_btn {
    position: inherit;
    color: #625f8b;
    cursor: pointer;
    float: right;
    margin-right: 5px;
    margin-bottom: 5px;
}
.tab_add_btn:hover{
  color: #ff7f00;
  transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
}
.bhoechie-tab-container{
  width: 100%;
}
.bhoechie-tab-menu{
  width: 13%;
}
.bhoechie-tab{
  width: 87%;
}
.list_group_item.active{
  border-bottom: 1px solid #eef2f4 !important;
  border-top: 1px solid #eef2f4 !important;
  border-left: 1px solid #eef2f4 !important;
  border-right: 1px solid #eef2f4;
}
/*.list-group-item:last-child{
  border-bottom: 1px solid #f2f3f5 !important;
}*/
.bhoechie-tab-menu .list-group .nav-item:last-child{
  border-bottom: 1px solid #f2f3f5 !important;
}
div.bhoechie-tab-menu div.list-group .nav-item>a .glyphicon, div.bhoechie-tab-menu div.list-group .nav-item>a .fa{
  color: #5A55A3;
}
#enr_crm_edit_btn{
  position: relative;
    top: 5px;
    right: 3px;
    font-size: smaller;
    cursor: pointer;
    color: #a2a2a2;
}
#enr_crm_edit_btn:hover{
  color: #ff7f00 !important;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
}
#enr_urm_edit_btn{
  position: relative;
    top: 5px;
    right: 3px;
    font-size: smaller;
    cursor: pointer;
    color: #a2a2a2;
}
#enr_urm_edit_btn:hover{
  color: #ff7f00 !important;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
}
.div_height {
    height: 188px;
    position: relative 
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
div.bhoechie-tab-menu div.list-group .empty_nav>a.active, div.bhoechie-tab-menu div.list-group .empty_nav>a.active .glyphicon, div.bhoechie-tab-menu div.list-group .empty_nav>a.active .fa{
  background: #fff;
  cursor: auto;
}

.access_text{
    color: #9b9b9b;
 }
 .access_text:hover{
    color: #00a8ff;
 }

 .single_remark .left {
    width: 90% !important;
}

.single_remark .right {
    width: 10%;
    text-align-last: right;
}

.single_remark {
  display: flex;
  width: 100%;
  }
</style>
@php
$this_user = Auth::guard('applyuser')->user();
@endphp
<div class="container">
  <div class="row">
        <div class="{{-- col-lg-12 col-md-12 col-sm-6 col-xs-6  --}}bhoechie-tab-container">
            <div class="{{-- col-lg-3 col-md-3 col-sm-3 col-xs-3  --}}bhoechie-tab-menu">
              <div class="list-group nav" role="tablist">
                <li class="nav-item">
                <a href="#agency_remarks{{$row->id}}" class="list-group-item active text-center nav-link list_group_item" role="tab" data-toggle="tab">
                  <h4 class="fa fa-comments" data-toggle="tooltip" data-original-title="Remarks"></h4>{{-- <br/><span>Remarks</span> --}}
                </a>
                </li>
                <li class="nav-item">
                <a href="#agency_comms{{$row->id}}" class="list-group-item text-center nav-link list_group_item" role="tab" data-toggle="tab">
                  <h4 class="glyphicon glyphicon-transfer" data-toggle="tooltip" data-original-title="COMMS"></h4>{{-- <br/><span>COMMS</span> --}}
                </a>
                </li>
                 <li class="nav-item">
                <a href="#agency_task{{$row->id}}" class="list-group-item text-center nav-link list_group_item" role="tab" data-toggle="tab">
                  <h4 class="fa fa-tasks" data-toggle="tooltip" data-original-title="Task"></h4>{{-- <br/><span>Task</span> --}}
                </a>
                </li>
                 <li class="nav-item">
                <a href="#agency_activity{{$row->id}}" class="list-group-item text-center nav-link list_group_item" role="tab" data-toggle="tab">
                  <h4 class="fa fa-sliders" data-toggle="tooltip" data-original-title="Activity"></h4>{{-- <br/><span>Activity</span> --}}
                </a>
                </li>
                 
              </div>
            </div>
            <div class="{{-- col-lg-9 col-md-9 col-sm-9 col-xs-9  --}}bhoechie-tab pl-1 pr-1 custom_blue_scroll scroll_design enrollment_tab" style="background: #eef2f4;">
                
          <!-- Remarks section --> 
            <div class="bhoechie-tab-content active div_height" id="agency_remarks{{$row->id}}">
                  <i class="fa fa-plus remarks_enroll tab_add_btn open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'agency_remarks','id'=>$row->id ]) }}" data-toggle="tooltip" data-title="Agency Remarks" data-original-title="Add New"></i>

              @if(count($row->remarks_all)>0) 
                  @foreach($row->remarks_all as $remark)
                 <div class="box-typical-footer crm_activity pull-right" style="text-align: justify; display: flex;">
                  <div class="single_remark" style="background: '#f9f9f9'; padding: 5px 7px; border: none; border-radius: 4px; margin-bottom: 15px;">
                  <div class="left">
                   <h3 style="font-size: 11px !important; font-weight: bold !important; color: black; margin-bottom: 8px;">
                  {{@$remark->admin->name}}
                
                    <small class="text-muted" style="display: inline-block; font-size: smaller; margin-left: 3px;">
                      <span class="text-muted" style="font-size: 10px;">
                        {{ date('d M Y', strtotime(@$remark->created_at))}} <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> {{ date('H:i A', strtotime(@$remark->created_at))}}
                      </span>
                    </small>
                  </h3>
                  <span style="color: #343434;font-weight: 400; font-size: 12.2px;">
                    {{@$remark->remarks}}
                  </span>
                </div>
                <div class="right">
                  <br>
                  <div class="dropdown">
                          <button class="btn btn-white dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false" style="background: transparent;border: none;"><i class="fa fa-ellipsis-v"></i></button>
                          <div class="dropdown-menu" style="padding: 10px; position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;" x-placement="bottom-start">
                            <ul>
                              <li>
                                <div class="checkbox pin_check remarks_pin" data-id="{{ $remark->id }}" style="padding-top: 6px;display: flex;cursor: pointer;">
                                   <input type="checkbox" id="pin-{{$remark->id}}" data-id="{{$remark->id}}" class="update_pin hidden" @if($remark->pin_status == 1){{'value=on checked=checked'}}@else{{'value=off'}}@endif> <i class="fa fa-thumb-tack enroll_pin @if($remark->pin_status == 0){{'fa-rotate-45'}}@endif"></i>
                                  <span class="ml-2" style="color: #86888a;font-weight: 600;">Pin</span>
                                </div>
                              </li>
                        <li>
                          <span class="enrollment_remarks_edit open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'edit_agency_remarks','id'=>$remark->id ]) }}" style="display: flex;cursor: pointer;" data-title="Edit Agency Remarks"> <i class="fa fa-edit mr-1" style="padding-top: 3px;"></i> Edit</span>
                        </li>
                        <li>
                          <span class="agency_remarks_delete" style="border: 0px;cursor: pointer;display: flex;" data-link="{{ url('admin/sales-suits/remarks/delete') }}/{{$remark->id}}"><i class="fa fa-trash mr-1" style="padding-top: 2px;"></i> Delete</span>
                        </li>
                        
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              </div>
              @endforeach
              @else
                <span class="info_middle text-danger">No Remark available</span>
                @endif
        </div>
          <!-- End Remarks section -->

        <!-- COMMS section -->
        <div class="bhoechie-tab-content div_height" id="agency_comms{{$row->id}}">
           <i class="fa fa-plus remarks_enroll tab_add_btn open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'add_agency_comms','id'=>$row->id ]) }}" data-toggle="tooltip" data-title="Add COOMS" data-original-title="Add New"></i>

          @if(!empty($row->agency_comms) && $row->agency_comms->count()>0)
            @foreach($row->agency_comms as $comms)
            <div class="box-typical-footer crm_activity" style="text-align: justify;">
              
              <span style="font-weight: 600;">{{$comms->remarks}}</span>
              <div style="position: relative;">
              <span style="position: absolute;top: 3px;"> 
              </span>
                <span>
                @if($comms->type=='Incoming')
                <label class="label label-success" style="font-size: 9px;font-weight:600;padding: 4px 8px;">IN </label>
                @else
                <label class="label label-primary" style="font-size: 9px;font-weight:600;padding: 4px 8px;">OUT </label>
                @endif
                <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>

                <label style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;" class="label">{{@$comms->channel->name}}</label>
              
              <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>

              @if(cn($comms, 'purpose.title', FALSE))
              <label style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;" class="label">{{ $comms->purpose->title }}</label>
              <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
              @endif    

              <span class="text-muted2" style="font-size:12px;font-weight:400;">{{@$comms->added_by_data->name}} </span>
              <span class="text-muted2" style="margin-left: 5px;font-size:10px;font-weight:400;"><i class="fa fa-circle" style="display: inline;font-size: 3px;color: #d4d1d1"></i> {{ date('d M Y', strtotime(@$comms->created_at))}} </span>
              <span class="text-muted2" style="margin-left: 5px;font-size:10px;font-weight:400;"><i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> {{ date('H:i A', strtotime(@$comms->created_at))}} </span>
              </span>
              
              <span style="float:right;padding-right: 3px;cursor: pointer;" class="crm_edit_btn open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'edit_agency_comms','id'=>$comms->id ]) }}" data-toggle="tooltip" data-title="Edit COMMS" data-placement="top"><i class="fa fa-edit"></i>
              </span>
              </div>
            </div>
            @endforeach
            @else
              <p class="text-center content_middle text-bold"><i class="fa fa-warning"></i> No COMMS Available</p>
            @endif 
          </div> 

          <!-- Task section -->
        <div class="bhoechie-tab-content div_height" id="agency_task{{$row->id}}">
           <i class="fa fa-plus remarks_enroll tab_add_btn open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'add_agency_task','id'=>$row->id ]) }}" data-toggle="tooltip" data-title="Add Task" data-original-title="Add New"></i>
          
          @if(!empty(@$row->agency_task) && @$row->agency_task->count()>0) 
            <ul class="dashed_list">
            @foreach($row->agency_task as $t_task) 
            <div class="box-typical-footer crm_activity" style="text-align: justify;">
              <li>
                <a class="open_modal_page view_agency_task" data-title="View Task" data-title1="{{ $t_task->title }}" data-url="{{ route('admin.modal-get', ['name'=>'view_agency_task','id'=>$t_task->id ]) }}" style="padding:0px 0px !important;">
                  {{-- <a class="modal_view" data-title="View Task" data-title1="{{ $t_task->title }}" data-link="{{ url('admin/sales-suits/task/view_tasks') }}/{{ $t_task->id }}" style="padding:0px 0px !important;"> --}}
                  {{ @$t_task->title }}</a><br>
                   <span class="text-muted">

                  @if($t_task->task_status)
                  <span class="label" style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;">                
                    @if($t_task->task_status==1)
                    Pending
                    @elseif($t_task->task_status==2)
                    In Process
                    @elseif($t_task->task_status==3)
                    Paused
                    @elseif($t_task->task_status==4)
                    Completed
                    @else
                    N/A
                    @endif
                  </span>
                  <i class="fa fa-circle sep_dot"></i>
                  @endif

                  {{ dDate($t_task->task_date, 'd M Y') }}
                   <i class="fa fa-circle sep_dot"></i>
                  {{ @$t_task->tasktype->name }}

                  @if($t_task->responsible_person_data()->exists())
                    <i class="fa fa-circle sep_dot"></i>
                    <a class="modal_view" data-title1="{{ $t_task->title }}" data-link="{{ url('admin/members/view_tasks') }}/{{ $t_task->id }}" style="padding:0px 5px !important;">
                    {{ cn($t_task, 'responsible_person_data.name', 'Unavailable') }}
                    </a>
                  @endif

                  @if($t_task->priority==1) 
                    <i class="fa fa-circle sep_dot"></i>
                    <i class="fa fa-star" style="color:#fdad2a;"></i>  
                  @endif
                </span>
              </li>
              </div>
            @endforeach 
            </ul> 
          @else
          <p class="text-center text-bold content_middle"><i class="fa fa-warning"></i> No Task Found</p>
          @endif 

          </div> 
        <!-- Activity section -->  
        <div class="bhoechie-tab-content div_height" id="agency_activity{{$row->id}}">
            @php 
              $applyuser_agency_activity = model('AdminCrudOperation')::where('module_id',$row->id)->where('creator_type','admin')->where('module_type','Sales Suits')->orderBy('id','DESC')->get(); 
            @endphp
          @if(count($applyuser_agency_activity)>0)
          @foreach($applyuser_agency_activity as $row)
            <div class="single_remark" style="background: '#f9f9f9'; padding: 5px 7px; border: none; border-radius: 4px; margin-bottom: 15px;">
            <div class="left">
              <h3 style="font-size: 11px !important; font-weight: bold !important; color: black; margin-bottom: 8px;">
                {{@$row->activity_user->name}}
                <small class="text-muted" style="display: inline-block; font-size: smaller;">
                  <i class="fa fa-clock-o ml-1" data-toggle="tooltip" data-title="{{ date('d M Y', strtotime(@$row->created_at))}} . {{ date('H:i A', strtotime(@$row->created_at))}}" style="display: inline;font-size: larger;vertical-align: text-top;color: #b8b8b8;"></i>
                </small>
              </h3>
              <span style="color: #343434;font-weight: 400; font-size: 12.2px;">
                <strong style="font-size: 12px;">{{$row->module_type}}</strong> @if($row->summary != ''){{'('.@$row->summary.')'}}@endif <strong style="font-size: 12px;">{{@$row->action_type}}</strong>
              </span>
            </div>
            <div class="right">

            </div>
          </div>
          @endforeach
          @else
          <span class="info_middle text-danger">No Activity available</span>
          @endif 
        </div> 
          
        </div>
      </div>
    </div>
</div>


<script type="text/javascript">
  $(document).ready(function() {
      $("div.bhoechie-tab-menu>div.list-group>a").click(function(e) {
          e.preventDefault();
          $(this).siblings('a.active').removeClass("active");
          $(this).addClass("active");
          var index = $(this).index();
          $("div.bhoechie-tab>div.bhoechie-tab-content").removeClass("active");
          $("div.bhoechie-tab>div.bhoechie-tab-content").eq(index).addClass("active");
      });
  });
</script>

<script type="text/javascript">
  $('.stop_propagation').on('click', function(event){
    event.stopPropagation();
});  
</script>

  