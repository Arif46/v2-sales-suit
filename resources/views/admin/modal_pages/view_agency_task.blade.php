@extends('admin.modal_pages.base') 
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/pages/messenger.min.css') }}">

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
    padding: 6px 0px 6px 0px;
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
    margin-bottom: 10px !important;
}
.activity{
    font-size: 12px !important;
    border-bottom: .5px dashed #e3e8ec;
    text-align: justify;
    padding: 7px 0px !important;
}
.activity:last-child{
    border-bottom: 0;
}

.icon-colored {
    background: #e5f6fe;
    line-height: 1.0;
    padding: 4px 5px;
    color: #1ca5f8;
    cursor: pointer;
    border-radius: 4px;
    box-shadow: 0px 1px 4px #6c6c6d;
    border-radius: 100%;
    font-size: 13px;
    -webkit-transition: all .9s;
    transition: all .9s;
    margin-top: 30%;
}

/*.box-white {
    background-color: white;
    padding: 10px;
    border-radius: 5px;
}*/

.box-white {
    background: #fff;
    border-radius: 3px;
    padding: 15px 20px;
    font-size: 13px;
}
</style>
@section('main')
<div class="row">
    <div class="col-md-8">
        {{-- task description --}}
        @if($task->description)
            <div class="box-white">
                <div class="row">
                    <div class="col-md-6">
                        <small class="text-muted"> 
                            Task Description
                        </small>
                    </div>
                    <div class="col-md-6">
                        <div class="text-right mb-2">
                            @if($task->priority==1)
                                <span class="badge badge-success">HIGH</span>
                            @else
                                <span class="badge badge-warning">LOW</span>
                            @endif
                        </div>
                    </div>
                </div>
                <small class="text-small">{{ $task->description }}</small>
            </div>
        @else
            <div class="box-white">
                <div class="text-right mb-2">
                    @if($task->priority==1)
                        <span class="badge badge-success">HIGH</span>
                    @else
                        <span class="badge badge-warning">LOW</span>
                    @endif
                </div>
            </div>
        @endif
        @if(count(@$task->task_activity_last)>0)
            @php 
                $start  = new \Carbon\Carbon($task->task_activity_last->start_time);
                if (@$task->task_activity_last->end_time == NULL) {
                    $end    = new \Carbon\Carbon();
                }else {
                    $end    = new \Carbon\Carbon($task->task_activity_last->end_time);
                }
                $c_time = $end->diffInMinutes($start);
            @endphp
           
        @endif
        <div class="box-white text-center">
            @if($task->task_status == 1)
            <button name="status" class="btn btn-sm btn-success" data-svalue="2" data-id="{{$task->id}}" data-toggle="tooltip" title="Start" data-placement="top"> Start</button>
            @elseif($task->task_status == 2)
            <small class="float-left"><b class="text-muted d-inline">Start Time :</b> 
                {{--$start->format('d M Y H:i A')--}}
                {{date('d M Y h:i A', strtotime($start))}}
            </small>
            <small class="float-right"><b class="text-muted d-inline">Waste Time :</b> {{$task->task_activity_last->task_time}} Minuets</small>
            <br/><br/>
            <button name="status" class="btn btn-sm btn-warning" data-svalue="3" data-id="{{$task->id}}" data-toggle="tooltip" title="Pause" data-placement="top"> Pause </button>
            
            <button name="status" class="btn btn-sm btn-danger" data-svalue="4" data-id="{{$task->id}}" data-toggle="tooltip" title="End" data-placement="top"> Finish </button>
            
            @elseif($task->task_status == 3)
            <small class="float-left"><b class="text-muted d-inline">Start Time :</b> 
                {{date('d M Y h:i A', strtotime($start))}}
            </small>
            <small class="float-right"><b class="text-muted d-inline">Waste Time :</b> {{ $task->task_activity_last->task_time}} Minuets</small>
            <br/><br/>
            <button name="status" class="btn btn-sm btn-success" data-svalue="2" data-id="{{$task->id}}" data-toggle="tooltip" title="Start" data-placement="top"> Start </button>
            @elseif($task->task_status == 4)
            <small class="float-left"><b class="text-muted d-inline">Start Time :</b> 
                {{date('d M Y h:i A', strtotime($start))}}
            </small>
            <small class="float-right"><b class="text-muted d-inline">Finish Time: </b> 
                {{date('d M Y h:i A', strtotime($end))}}
            </small>
            <br>
            <small class="text-center label label-success"><b class="text-muted d-inline">Waste Time :</b> {{ $task->task_activity_last->task_time}} Minuets</small>
            @endif
        </div>
        
        {{--/ task_status --}}

        {{-- task_remarks_store --}}
        <form>
        <div class="box-white">
            <input type="hidden" name="task_id" id="task_id" value="{{$task->id}}">
            <textarea rows="3" class="form-control write-something" id="task_remarks" name="remarks" placeholder="Comments..." required="" style="min-height: 80px; max-height: 80px; "></textarea>
            <div class="box-typical-footer" style="padding: 0px;border:0px;">
                <div class="tbl">
                    <div class="tbl-row">
                        <div class="tbl-cell" style="border:0px !important">
                            <div class="checkbox" style="color: #7a7a7a;">
                                <input type="checkbox" id="form_pin" name="pin_remarks" value="off" class="hidden">
                                 <i class="fa fa-thumb-tack fa-rotate-45" id="form_icon" style="padding: 5px"></i>
                            </div>
                        </div>
                        <div class="tbl-cell tbl-cell-action" style="border:0px !important">
                            <span class="btn btn-primary btn-sm pull-right" id="remarks_submit">Save</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>
        {{-- /task_remarks_store --}}

        <div class="box-white scrollable">
            <h6>Comments</h6>
            <div class="messenger-dialog-area" style="padding: 0;max-height: 250px;
    overflow-x: auto;">
                <div class="messenger-message-container">
                    <div style="width: 100%;" id="comment_div">
                            
                    </div>
                </div>
            </div>            
        </div>               
    </div>

    <div class="col-md-4" style="padding-left: 0px">
        <div class="box-white">
            <div class="row">
                <div class="col-6">
                    @if($task->task_status == 1)
                        <span class="label label-warning label-lg" >Pending</span>
                        @elseif($task->task_status == 2)
                        <span class="label label-info label-lg">In Process</span>
                        @elseif($task->task_status == 3)
                        <span class="label label-danger label-lg" style="background: rgb(206, 116, 118);">Paused</span>
                        @elseif($task->task_status == 4)
                        <span class="label label-success label-lg">Completed</span> 
                    @endif
                </div>
                @if($task->added_by == $admin_id)
                <div class="col-6 text-right">
                    <span data-link="{{ route('admin.modal-get', ['name'=>'edit_agency_task','id'=>$task->id ]) }}" class="btn btn-sm icon-colored edit_agency_task" data-toggle="tooltip" title="Edit Task" data-original-title="Edit Task">
                        <span class="fa fa-edit"></span>
                    </span>

                    {{-- <span data-url="{{ route('admin.modal-get', ['name'=>'edit_agency_task','id'=>$task->id ]) }}" class="btn btn-sm icon-colored open_modal_page" data-toggle="tooltip" title="Edit Task" data-original-title="Edit Task">
                        <span class="fa fa-edit"></span>
                    </span> --}}

                   {{--  <span data-link="{{ url('admin/sales-suits/edit_tasks') }}/{{ $task->id }}" class="btn btn-sm icon-colored edit_tasks" data-toggle="tooltip" title="Edit Task" data-original-title="Edit Task">
                        <span class="fa fa-edit"></span>
                    </span> --}}
                </div>
                @endif
            </div>
            <ul class="list-block list-dashed">
                <li>
                    <small class="text-muted">Deadline</small>
                    <?php
                        if($task->date){
                         
                            $deadline=date('d M Y', strtotime($task->date));
                            $now= Carbon\Carbon::now();

                            echo $deadline.' ';
                            if($task->task_status<4){

                            $result=$now->diffInDays($deadline,false);
                            if($result<0)
                                echo '<p class="text-danger">'.(-1)*$result.' days over'.'</p>';
                            else if($result>0) 
                                echo '<p class="text-success">'.$result.' days remaining'.'</p>';
                            else 
                            {
                                
                                echo '<p class="text-warning"> Today</p>';
                            }
                            }
                          

                        }
                    ?>
                </li>
                <li>
                    <small class="text-muted"> Created by</small> 
                    {{ $task->added_by_data->name }} 
                    <p> {{ date('d M Y', strtotime($task->created_at)) }} </p>
                </li>
                <li>
                    <small class="text-muted"> Responsible person</small>
                        @if($task->responsible_person_data)
                            {{ $task->responsible_person_data->name }} <br/>
                        @else
                        <p>N/A</p>
                        @endif
                </li>
            </ul>
        </div>        
        {{-- Activity Logs --}}
        @if($acivities->count()>0)
            <div class="box-white">
                <b class="text-muted">Activity Log</b>
                 @foreach($acivities as $row)
                    <div class="activity" style="text-align: justify;">
                        <b>{{$row->module_type}}</b> @if($row->summary != ''){{'('.@$row->summary.')'}}@endif <b>{{@$row->action_type}}</b>
                        <br/>
                        {{@$row->login_data->admin_data->name}} <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> 

                        {{date('d M Y', strtotime(@$row->created_at))}}
                        <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> 
                        {{date('h:i A', strtotime(@$row->created_at))}}
                    </div>
                 @endforeach 
            </div>
        @endif
         {{-- /Activity Logs --}}
    <input type="hidden" id="base" value="{{url('/')}}">
    </div>
</div>
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script> 
<script type="text/javascript">
    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip();
        get_comments();

        $("button[name='status']").on("click", function () { 
            var id = $(this).data("id");            
            var sval = $(this).data("svalue");          
            var urll="{{ url('admin/sales-suits/taskStatusUpdate') }}/"+sval+"/"+id;
            var msg_success = 'Status Updated Successfully.';
            var msg_error = 'Something went wrong!';
            $.ajax({
                url:urll,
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

    function get_comments(){
        var host = $('#base').val();
        var task_id = $('#task_id').val();
        $('#comment_div').load(host + '/admin/sales-suits/get_taskComment/'+task_id);
    }

     $('.edit_agency_task').on('click', function(){ 
      $('#modal_page').modal('hide'); 
      var link = $(this).data('link');
      modal_call('Update Task',link); //modal_call(title,route);
      
    });
    
  
    $('#form_icon').on('click', function () {
        var check = $(this).closest('.checkbox').find('.hidden').val();
        if (check == 'on') {
            $(this).closest('.checkbox').find('.hidden').attr('checked', false);
            $(this).closest('.checkbox').find('.hidden').val('off');
            $(this).addClass('fa-rotate-45');
        } else{
            $(this).closest('.checkbox').find('.hidden').attr('checked', true);
            $(this).closest('.checkbox').find('.hidden').val('on');
            $(this).removeClass('fa-rotate-45');
        }
    });

    $('#remarks_submit').on('click', function(){
        var host = $('#base').val();
        var remarks = $('#task_remarks').val();
        var pin_remarks = $('#form_pin').val();
        var task_id = $('#task_id').val();
        var token = '{{csrf_token()}}';

        var msg_success = 'Updated Successfully.';
        var msg_error = 'Something went wrong!';
        $.ajax({
            type: "POST",
            url: host+'/admin/sales-suits/store_tasks_comment',
            data: { _token:token, remarks:remarks, pin_remarks:pin_remarks, task_id:task_id },
            success: function( msg ) {
                if(msg = 'success'){
                    notify('success',msg_success);
                    get_comments();
                    $('#task_remarks').val('');
                    document.getElementById("remarks_reset").reset();
                    //$('#remarks_text').val('');
                    //get_remarks();
                }else{
                    notify('error',msg_error);
                }
            }
        });
    });
    
</script> 

@if ($message = Session::get('success'))
        <script type="text/javascript">
            $(document).ready(function () {
                var msg = "{{ $message }}";
                notify('success', msg);
            });
        </script>
    @endif 
@endsection