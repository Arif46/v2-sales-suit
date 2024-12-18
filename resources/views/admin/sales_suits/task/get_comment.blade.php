@foreach($get_comment as $data)

<div class="comments_div">
    <div class="remark">
        <i class="fa fa-edit edit_remarks_div" data-toggle="tooltip" title="" data-placement="top" data-original-title="Edit"  style="margin-right:7px;"></i> 
        <i name="pin_update" class="fa fa-thumb-tack @if($data->pin_status == 0){{'fa-rotate-45'}}@endif" id="{{$data->id}}" data-id="{{$data->id}}" data-pin_value="{{$data->pin_status}}" style="margin-right:7px;"></i>
        <div class="remark_content"> 
            <b class="remarks_text">{{$data->remarks}}</b><br/>
            <ul>
                <li>
                    <small>{{$data->admin_task->name}}</small>
                </li>
                <li>
                    <small>{{$data->created_at->format('d M Y')}}</small>
                </li>
            </ul>

        </div>
    </div>
    <div class="update_remarks_div hidden">
        <textarea rows="2" class="form-control write-something edit_remarks"  name="remarks" placeholder="Comments..." required="" style="min-height: 50px; max-height: 50px;margin-top:5px;margin-bottom:5px;">{{$data->remarks}}</textarea>
        <input type="hidden" name="r_id" class="remarks_id" value="{{$data->id}}">
        <span>
            <span class="btn btn-sm btn-danger float-right close_remarks_div" style="margin-left: 4px;">close</span>
            <span class="btn btn-sm btn-primary float-right update_btn_div">Update</span>
        </span>
    </div>
</div>
<input type="hidden" id="base" value="{{url('/')}}">
@endforeach
<script type="text/javascript">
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
        var urll="{{ url('admin/sales-suits/taskComment/pin_update') }}/"+pin_val+"/"+id;
        var msg_success = 'Status Updated Successfully.';
        var msg_error = 'Something went wrong!';
        $.ajax({
            url:urll,
            success: function(data){
            notify('success',msg_success);
              get_comments();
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
        var urll ="{{ url('admin/sales-suits/task_comment_update')}}/"+remarks_id+"/"+remarks;
        var msg_success = 'Updated Successfully.';
        var msg_error = 'Something went wrong!';
        $.ajax({
            url:urll,
            success: function(data){
               notify('success',msg_success);
               get_comments();
            },
            error: function (data) {
                notify('error',msg_error);
            }
        });
    });
    
    $('.close_remarks_div').on('click', function(){
        $(this).parents('.comments_div').children('.remark').removeClass('hidden'); 
        $(this).parents('.comments_div').children('.update_remarks_div').addClass('hidden'); 
    });
    
    $('.edit_remarks_div').on('click', function(){
        $(this).parents('.comments_div').children('.remark').addClass('hidden'); 
        $(this).parents('.comments_div').children('.update_remarks_div').removeClass('hidden'); 
    });
</script>