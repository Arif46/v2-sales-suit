<style type="text/css">
    .my_list .dropdown-toggle, .my_list .btn.dropdown-toggle{
        padding: 3px 5px !important;
    }
    .box-typical-header{
        border: none;
    }
    .box_2nd{
        border-bottom-color: #fff !important;
        margin: 3px 5px;
    }
    #enrollment_action_btn .show{
        top: 5px !important;
    }
    #course_verification_btn .show{
        top: 5px !important;
    }
    .add_child_enrollment:hover{
        color: #00a8ff !important;
    }
    .crate_chain:hover{
        color: #00a8ff !important;
    }
    .delete_enroll_btn:hover{
        color: #00a8ff !important;
    }

    .enrollment_tab .tab-pane{
        height: 149px !important;
    }

    .enroll-appointment:hover,.enroll-notify:hover,.enroll-task:hover,.call-start:hover{
        color: #00a8ff;
    }
    .box_2nd{
        margin: 0px;
    }
    .icon-box{
        padding: 0px;
    }
    .lg_icon{
        font-size: 14px;
    }
    .tabs-section-nav .nav-link.active .nav-link-in{
        padding-bottom: 8px;
    }
    .collapsed_div:after {  
        font-family: 'FontAwesome';
        content: "\f068";
        float: left;
        background: gray;
        color: #fff;
        font-size: 10px;
        border-radius: 50%;
        padding: 0px 3px;
        margin-top: 3px;
        margin-right: 5px;
    }
    .collapsed_div.collapsed:after {
        content: "\f067"; 
    }

    #add_progression_div{
      position: relative;
      margin-bottom: 25px;
      margin-top: 14px;
      /*margin-left: 7px;*/
      z-index: 1;
    }
    #add_progression_div_title{
     padding: 6px 12px;
    border: 1px solid lightgray;
    z-index: 1;
    background: #fff;
    border-radius: 3px;
    }

    #add_progression_div_line{
      border-bottom: 1px solid lightgray;
     width: 100%;
     position: ;
    margin-top: -10px;
     overflow: hidden;
        z-index: -3;
    }

    /*.add_req{
        color: #FFC107;
    }*/
    .add_req:hover, .app_req:hover{
        color: #00a8ff !important;
    }

    .action_btn{
        position: absolute;
        top: -5px;
        background: #fff;
        border: 1px solid #2e58a6;
        padding: 3.3px 0px 1px 0px;
        z-index: 1;
        border-radius: 50%;
        font-size: 10px;
        cursor: pointer;
        right: 25px;
        height: 20px;
        width: 20px;
    }
    .action_btn .fa-pencil{
        font-size: 10px;
    }
    .email_btn{
        position: absolute;
        right: 5px;
        top: 3px;
        background: #fff;
        border: 1px solid #2e58a6;
        padding: 3px 0px 0px 0px;
        z-index: 1;
        border-radius: 50%;
        font-size: 10px;
        cursor: pointer;
        height: 20px;
        width: 20px;
    }
    .create_comms_btn{
        position: absolute;
        right: 35px;
        top: 3px;
        background: #fff;
        border: 1px solid #2e58a6;
        padding: 1.5px 0px 1px 0px;
        z-index: 1;
        border-radius: 50%;
        cursor: pointer;
        height: 20px;
        width: 20px;
    }
    .create_comms_btn .glyphicon-transfer{
        font-size: 11px !important;
        top: -2px;
    }
    .doc_btn{
        position: absolute;
        right: 54px;
        top: 5px;
        background: #fff;
        border: 1px solid #2e58a6;
        padding: 0.1px 0px 0px 4px;
        z-index: 1;
        border-radius: 50%;
        cursor: pointer;
        height: 20px;
        width: 20px;
    }
    .req_btn{
        position: absolute;
        right: 75px;
        top: 5px;
        background: #fff;
        border: 1px solid #2e58a6;
        padding: 0px 0px 0px 3.5px;
        z-index: 1;
        border-radius: 50%;
        cursor: pointer;
        height: 20px;
        width: 20px;
    }
    .action_btn:hover, .email_btn:hover, .create_comms_btn:hover, .doc_btn:hover, .req_btn:hover{
        background: #2e58a6;
    }
    .req_btn .fa-warning:hover{
        /*color: #fff !important;*/
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .req_btn .fa-warning{
        color: #FFC107 !important;
    }
    .doc_btn .lg_icon_active:hover{
        /*color: #fff !important;*/
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .doc_btn .lg_icon_active{
        color: #00a8ff !important;
    }
    .doc_btn .lg_icon:hover{
        /*color: #fff !important;*/
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .doc_btn .lg_icon{
        color: #adb7be !important;
    }
    .create_comms_btn .glyphicon-transfer:hover{
        /*color: #fff !important;*/
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .action_btn .fa-pencil:hover{
        /*color: #fff !important;*/
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .email_btn .fa-envelope:hover{
        /*color: #fff !important;*/
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .dropdown.dropdown-typical a.dropdown-toggle:after{
        display: none;
    }

    #enroll_badge {
        border-color: transparent;
        background-color: rgba(11, 1, 70, 0.2);
        color: rgba(11, 1, 70, 1);
        padding: .5rem .7rem !important;
        border-radius: 30px;
        font-size: 14px !important;
    }

    .action_btn .fa-plus:hover {
        /*color: #fff !important;*/
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    }
    .action_btn .fa-list-ul:hover {
        color: #fff !important;
    }

    .action_btn .fa-plus {
        color: #625f8b !important;
    }
    .doc_btn .lg_icon_active{
        color: #625f8b !important;
    }
    .create_comms_btn .glyphicon-transfer{
        color: #625f8b !important;
    }
    .action_btn .fa-pencil{
        color: #625f8b !important;
    }
    .email_btn .fa-envelope{
        color: #625f8b !important;
    }
    #add_progression_div_title{
     padding: 6px 12px;
    border: 1px solid lightgray;
    z-index: 1;
    background: linear-gradient(90deg, rgba(183,180,212,1) 0%, rgba(183,180,212,1) 0%, #fff 75%);
    border-radius: 3px;
    }
    .verrify_popup_edit_btn{
        float: right;
        cursor: pointer;
    }


    
    
</style> 

<div class="row">
    {{-- <div class="box-title" style="width: 98%;">
        <div class="row">
            <div class="col-md-6">
                <div class="top_heading" style="margin-left: 20px;">
                    <h5 class="tab_title" style="color: #f79322;">Sales Agency Information</h5>
                </div>
            </div>
            <div class="col-md-6 text-right">
                <button class="btn btn-sm btn_sales_agent open_modal_page" data-title="Add New Agency" data-url="{{ route('admin.modal-get', ['name'=>'add_new_sales_agent']) }}">
                 Add Agency
                </button>
            </div>
        </div>
    </div> --}}

   
    @if(count($new_agent)>0)
    <div class="col-lg-12 col-md-12">
        <section class="box-typical" style="background: none; margin-bottom: 0;">
            <div class="enrollments"> 
                @foreach($new_agent as $key=>$row) 
                <div class="enrollment-box" style="background: #fff; margin-top: 10px; padding: 5px 20px 15px; border-radius: 3px;">
                    <div class="row">
                        <div class="col-md-8 pr-0 pl-0">
                            <div style="border: 1px solid #f2f3f5;">
                            <div class="box-typical-header" style="background: #fff;border:0px;border-bottom: .5px dashed #e3e8ec;">
                                <div class="tbl-row enrollment_header">
                                    <div class="tbl-cell tbl-cell-action-bordered" style="padding:5px !important;width: 6%;">  
                                         @if(!empty($row->country)) 
                                            <img class="img-responsive" style="height: 30px; border-radius: 50%; width: 30px; margin-top:-30px;" src="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row->country['iso_3166_2']).'.svg' }}" alt="Flag" data-toggle="tooltip" title="{{$row->country['name']}}" data-placement="top"> @else N/A @endif  
                                    </div>
                                    <div class="tbl-cell tbl-cell-action-bordered text-left" style="padding:5px !important; width: 44%;">
                                        <b>{{ $row->agency_name }}</b> &nbsp; <span>
                                        <br/>
                                        <div class="review-block-description">
                                        {{ @$row->main_contact_person }} ,
                                        {{ @$row->designation }}
                                        <br/>
                                        @if(@$row->phone)
                                        <i class="fa fa-phone" style="color: #625f8b;margin-right: 5px;"></i>
                                        + {{ $row->phone}} @endif


                                        @if($row->email) &nbsp; <i class="fa fa-envelope" style="color: #625f8b;margin-right: 5px;"></i>{{ @$row->email }} @endif

                                       {{--  @if($row->website)            
                                        <span class="badge badge-success" title="{{ $row->website }}">{{ $row->website }}</span>
                                        @endif --}}



                                         <br>
                                        @if($row->website) <i class="fa fa-globe" style="color: #625f8b;margin-right: 5px;"></i>{{ $row->website }} 
                                        @endif
                                      </div>
                                        
                                    </div>
                                  
                                    <div class="tbl-cell tbl-cell-action-bordered text-left" style="padding:5px !important; width: 50%; ">
                                        <small class="text-muted text-left" style="margin-left: 205px; margin-top: -28px;">Status</small>

                                        <input type="hidden" name="id" value="{{ $row->id }}">
                                        <div class="btn-group text-left" style="position: initial;">
                                            <button type="button" class="add_new" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="right:70px; top: 9px;"><i class="fa fa-pencil"></i></button>
                                            <div class="dropdown-menu">
                                              <span class="dropdown-item agency_priority_options hand" data-priority="Priority" data-id ="{{ $row->id }}">Priority</span>
                                              <span class="dropdown-item agency_priority_options hand" data-priority="Regular" data-id ="{{ $row->id }}">Regular</span>
                                              {{-- <span class="dropdown-item agency_priority_options hand" data-priority="Potential">Potential</span>
                                              <span class="dropdown-item agency_priority_options hand" data-priority="Not Perspective">Not Perspective</span>
                                              <span class="dropdown-item agency_priority_options hand" data-priority="Future Lead">Future Lead</span> --}}
                                            </div>
                                          </div>

                                          <span style="margin-left: 200px; margin-top: 4px;">
                                            @if(isset($priority_images[$row->agent_priority]))
                                            <img src="{{ asset('/assets/custom/img/status_icon/'.$priority_images[$row->agent_priority])}}" data-toggle="tooltip" title="{{ $row->agent_priority }}" data-placement="top" style="height: 14px; margin-right: 2px;" />
                                            @endif

                                            <b class="text-uppercase">{{ $row->agent_priority }}</b>
                                        </span>
                                         
                                    </div>
                                   
                                </div>
                            </div>
                            <div class="box-typical-header border_2" style="background: #fff;border:0px;border-bottom: .5px dashed #e3e8ec; height: 80px;">
                                <div class="tbl-row"> 
                                    <div class="tbl-cell tbl-cell-action-bordered text-left" style="width: 40%;position: relative;top: 4px; border-right: .5px dashed #e3e8ec;">
                                        <small class="text-muted" style="font-size: smaller; margin-left:40px;">Created On : 
                                        <strong>{{ date('d M Y', strtotime(@$row->created_at))}} . {{ date('H:i A', strtotime(@$row->created_at))}} </strong>  
                                        </small> 

                                        <small class="text-muted" style="font-size: smaller; margin-left:40px;">Created By :  
                                        <strong>{{ cn($row, 'added_by.name','')}} </strong>  
                                        </small><br>
                                    </div>
                                     
                                    <div class="tbl-cell tbl-cell-action-bordered text-left" style="width: 60%;">
                                        @php
                                           $pending_task = model('CommsTask')::where('sales_lead_id', $row->id)->where('task_status',1)->orderBy('id','DESC')->first();
                                        @endphp
                                        @if(!empty(@$pending_task)) 
                                            <ul class="dashed_list">  
                                            <div class="box-typical-footer" style="text-align: justify;">
                                              <li>
                                                <a class="open_modal_page view_agency_task" data-title="View Task" data-title1="{{ $pending_task->title }}" data-url="{{ route('admin.modal-get', ['name'=>'view_agency_task','id'=>$pending_task->id ]) }}" style="padding:0px 0px !important;"> 
                                                  {{ @$pending_task->title }}</a><br>
                                                   <span class="text-muted">

                                                 
                                                  <span class="label" style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;">  
                                                        Pending 
                                                  </span>
                                                  <i class="fa fa-circle sep_dot"></i>
                                                  

                                                  {{ dDate($pending_task->task_date, 'd M Y') }}
                                                   <i class="fa fa-circle sep_dot"></i>
                                                  {{ @$pending_task->tasktype->name }}

                                                  @if($pending_task->responsible_person_data()->exists())
                                                    <i class="fa fa-circle sep_dot"></i>
                                                    <a class="modal_view" data-title1="{{ $row->pending_task->title }}" data-link="{{ url('admin/members/view_tasks') }}/{{ $pending_task->id }}" style="padding:0px 5px !important;">
                                                    {{ cn($pending_task, 'responsible_person_data.name', 'Unavailable') }}
                                                    </a>
                                                  @endif

                                                  @if($pending_task->priority==1) 
                                                    <i class="fa fa-circle sep_dot"></i>
                                                    <i class="fa fa-star" style="color:#fdad2a;"></i>  
                                                  @endif
                                                </span>
                                              </li>
                                              </div> 
                                            </ul>
                                            @else
                                            <p class="text-center text-bold"><i class="fa fa-warning"></i> No Task Found</p>
        
                                          @endif 
                                    </div>  
                                </div> 
                            </div>

                      
                        @if($row->last_activity)
                            <div class="last_activity" style="margin-left: 40px;">
                                 @foreach($row->last_activity as $activity)
                                  @if($loop->last)
                                 <h3 style="font-size: 11px !important; font-weight: bold !important; color: black; margin-bottom: 8px;">
                                    {{@$activity->activity_user->name}}
                                    <small class="text-muted" style="display: inline-block; font-size: smaller;">
                                      <span class="text-danger font-weight-bold ml-2"> {{ Carbon\Carbon::parse($activity->created_at)->setTimezone(admin_local_tz())->diffForHumans() }}</span>
                                    </small>
                                  </h3>
                                  <span style="color: #343434;font-weight: 400; font-size: 12.2px;">
                                    <strong style="font-size: 12px;">@if($activity->summary != ''){{ @$activity->summary }}@endif</strong>   
                                  </span>
                                   @endif
                                   @endforeach 
                            </div>
                        @endif  
                    </div> 
                       <div class="box-typical-header box_2nd" style="height: auto;">
                            <div class="tbl-row" style="width: 100%; padding: 5px 0px">
                            <ul class="d-flex my_list float-right" style="height: 25px;"> 
                                
                                <li style="width: 20px;padding-top: 8px;">
                                    <div class="dropdown bordered_dropdown_design"> 
                                            <span class="action_btn open_modal_page"  data-toggle="tooltip" data-title="Edit Sales Agency " data-original-title="Edit" data-url="{{ route('admin.modal-get', ['name'=>'edit_new_sales_agent', 'agency_id'=>$row->id])}}" >
                                                <i class="fa fa-pencil ml-1"></i>
                                              </span>
                                        
                                        
                                        {{-- <ul class="dropdown-menu" id="edit_delete_drop_menu_allign" style="padding: 10px;">
                                            <li class="mt-1">
                                            <span class="enroll-edit dropdown_link" data-link="{{ route('modal-get', ['name'=>'sams_apply_enrollment_edit', 'enrollment_id'=>$row->id]) }}" title="Edit Enrollment"> <i class="font-icon font-icon-pencil mr-1"></i> Edit</span>
                                            </li>
                                        </ul> --}}
                                    </div>
                                </li>
                                
                            </ul>
                        </div>
                    </div>
                        </div>
                        <div class="col-lg-4 col-lg-push-4 col-md-12 pr-0">
                            <section class="box-typical enrollment_tab" style="margin: 0px; border: 1px solid #f2f3f5;">
                                @include('admin.sales_suits.right_tab')
                            </section>
                        </div> 
                    </div>
                </div>
                <br>
                @endforeach 
            </div> 
        </section>
         {{ $new_agent->appends(request()->input())->links() }}
    </div>
    @endif
    
</div>  

@if ($message = Session::get('success'))
<script type="text/javascript">
  $(document).ready(function(){
     var msg = "{{ $message }}";
     notify('success',msg);
  });
</script>
@endif @if ($error = Session::get('error'))
<script type="text/javascript">
  $(document).ready(function(){
     var msg = "{{ $error }}";
     notify('error',msg);
  });
</script>
@endif
<script>
    $(function(){ 

    $('.agency_priority_options').on('click', function(){

        var self =$(this);  
        var form_data={
          _token: "{{ csrf_token() }}",
          id: self.data('id'),
          priority: self.data('priority')
        }

        //alert(form_data);

        $.post("{{ route('admin.ajax-post', ['name'=>'agency_priority_options']) }}", form_data).done(function(res){

          if(res.msg) var msg=res.msg
          else msg="Status Updated Successfuly!."

          pop_up_msg(msg, 'success', function(){
            //window.location.reload();
          });
          
        }).fail(function(error){

          pop_up_msg(
            'Sorry!, request submission failed.',
            'error'
          );

        });

      });


$('.remarks_pin').click(function(e){

     e.preventDefault();
     var remark_id = $(this).data('id'); 

    if(remark_id){

    var url="{{ url('admin/sales-suits/remarks/remarks_pin') }}/"+remark_id;

    $.ajax({
          url: url,
          success: function(data){
            notify('success', 'Updated Successfully.');
            location.reload();
          },
          error: function(data){
            notify('error', 'Something went wrong!');
          }
        });

    }

});

$('.agency_remarks_delete').click(function (e) {
        e.preventDefault();
        var link = $(this).data('link');
        var msg_success = 'Updated Successfully.';
        var msg_error = 'Something went wrong!';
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
        $('button.confirm').on('click', function () {
            $.ajax({
                url:link,
                success: function(data){
                   notify('success',msg_success);
                   location.reload();
                },
                error: function (data) {
                    notify('error',msg_error);
                }
            });
        });
    });

});
 
</script>