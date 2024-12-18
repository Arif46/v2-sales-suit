<div class="box-white">
  <div class="row">
    <div class="col">

      <form id="add_edit_admin_task" action="{{ route('api.v1.admin.post-ajax', ['name'=>'add_edit_admin_task']) }}" method="POST">

        <input  id="api_token" type="hidden" name="api_token" value="{{ $api_token }}"/>
        <input type="hidden" name="id" value="{{ $admin_task->id }}"/>

        <div class="form-row">

          <div class="col form-group">
            <label class="form-label semibold">
              Task Title<span class="color-red">*</span>
            </label>
            <input type="text" class="form-control" name="title" placeholder="Things to do" maxlength="60" value="{{ $admin_task->title }}"/>
          </div>

        </div>

        <div class="form-row">

          <div class="col-md-3 form-group">
            <label class="form-label semibold">
              Start Date <span class="color-red">*</span>
            </label>
            <input type="text" class="form-control start_date" name="start_date" id="start_date" autocomplete="off" placeholder="Select Date" value="{{ fDate($admin_task->start_date_time, 'd M Y') }}"/>
          </div>

          <div class="col-md-3 form-group">
            <label class="form-label semibold">
              Start Time <span class="color-red">*</span>
            </label>
            <select class="form-control" name="start_time" >
              <option value="" disabled="" selected=""> Select Time </option>

              @foreach($task_times as $time)
              <option value='{{ $time }}' @if($time==fDate($admin_task->start_date_time, 'h:i A')) selected="selected" @endif>{{ $time }}</option>
              @endforeach

            </select>
          </div>

          <div class="col-md-3 form-group">
            <label class="form-label semibold">
              End Date <span class="color-red">*</span>
            </label>
            <input type="text" class="form-control task_deadline" name="deadline" id="date" autocomplete="off" placeholder="Select Date" value="{{ fDate($admin_task->task_date_time, 'd M Y') }}"/>
          </div>

          <div class="col-md-3 form-group">
            <label class="form-label semibold">
              End Time <span class="color-red">*</span>
            </label>
            <select class="form-control" name="time" >
              <option value="" disabled="" selected=""> Select Time </option>

              @foreach($task_times as $time)
              <option value='{{ $time }}' @if($time==fDate($admin_task->task_date_time, 'h:i A')) selected="selected" @endif>{{ $time }}</option>
              @endforeach

            </select>
          </div>

        </div>

        <div class="form-row">
          <div class="col form-group">
            <label class="form-label semibold">
              Task Description <span class="color-red">*</span>
            </label>
            <textarea rows="4" class="form-control fixed_height_desc" name="description" placeholder="Description">{{ $admin_task->description }}</textarea>
          </div>
        </div>

        <div class="form-row">

          <div class="col-md-5 form-group">
            <label class="form-label semibold" for="taskcategory">
              Task Category <span class="color-red">*</span>
            </label>
            <select class="form-control" name="taskcategory" id="taskcategory">
              <option selected="" disabled="">Choose one..</option>
              @foreach($task_categories as $row)
              <option value="{{ $row->id }}" @if($admin_task->task_category_id==$row->id) selected="selected" @endif>{{ $row->name }}</option>
              @endforeach
            </select>
          </div>

          {{-- <div class="col-md-3 form-group" id="get_time">
            <label class="form-label semibold">
              Task Time<span class="color-red">*</span>
            </label>
            <div class="input-group">
              <input type="text" class="form-control" name="task_end_time" autocomplete="off" style="height: 31px;" value="{{ $admin_task->task_end }}" />
            </div>
          </div> --}}

          <div class="col-md-5 form-group">
            <label for="user" class="form-label semibold">
              Responsible Person <span class="color-red">*</span>
            </label>
            <select id="user" name="responsible_person[]" placeholder="Responsible Person" class="form-control select2" multiple>
            @foreach($users as $id=>$name)
            <option value="{{ $id }}" @if($responsible_person_ids->contains($id)) selected="selected" @endif>{{ $name }}</option>
            @endforeach
            </select>
          </div>

          <div class="col-md-2 form-group">

            <div class="pretty p-default p-curve" style="margin-top: 36px;">
              <input type="checkbox" name="important" value="1" @if($admin_task->priority) checked="checked" @endif>
              <div class="state p-primary-o">
                <label>
                  <span style="color: #9b9b9b; font-size: 12px;">Important</span>
                </label>
              </div>
            </div>

          </div>

        </div>

        <div id="advanced_task">

          <div class="form-row">

            <div class="col form-group">
              <label for="assisting" class="form-label semibold">
                Assisting
              </label>
              <select multiple id="assisting" name="assisting[]" class="form-control select2">
              @foreach($users as $id=>$name)
                <option value="{{ $id }}" @if($assisting_person_ids->contains($id)) selected="selected" @endif>{{ $name }}</option>
              @endforeach
              </select>
            </div>

            <div class="col form-group">
              <label for="following" class="form-label semibold">
              Following </label>
              <select multiple id="following" name="following[]" class="form-control select2">
                @foreach($users as $id=>$name)
                <option value="{{ $id }}" @if($following_person_ids->contains($id)) selected="selected" @endif>{{ $name }}</option>
                @endforeach
              </select>
            </div>

          </div>

          <div class="form-row">
            <div class="col-md-6 form-group">
              <label class="form-label semibold" for="taskfile">
                Task Attachment
              </label>

              <input type="file" class="form-control-file" name="taskfile" id="taskfile"/>
            </div>
          </div>

          <div class="form-row">
            <div class="col form-group">
              <label class="form-label semibold">
                Sub Tasks
              </label>
            </div>
            <div class="col text-right">
              <button type="button" id="add_sub_task" class="btn btn-sm btn-info">
                <i class="fa fa-plus"></i>
              </button>
            </div>
          </div>

          <div class="form-row">
            <table class="table table-bordered tbl-items">
              <tbody class="sub_task_placeholder">
              @foreach($sub_tasks as $key=>$row)
              <tr>
                <td class="no text-center">{{ $key+1 }}</td>
                <td>
                  <input type="hidden" name="sub_tasks[{{$key}}][id]" value="{{ $row->id }}"/>
                  <input type="text" name="sub_tasks[{{ $key }}][title]" class="form-control" placeholder="Sub Task Title" value="{{ $row->title }}">
                </td>

                <td width="70">
                  <input type="text" name="sub_tasks[{{ $key }}][weight]" class="form-control text-right" value="{{ $row->weight }}">
                </td>

                <td class="text-center">
                  @if($row->subtask_status==1)
                    <i class="btn-sub-task-status fa fa-check-circle text-success fa-lg hand tooltips" aria-hidden="true" title="{{ $row->editor->name }}" data-id="{{ $row->id }}" data-status="1"></i>
                  @else
                    <i class="btn-sub-task-status fa fa-check-circle text-secondary fa-lg hand tooltips" @if($row->editor) title="{{ $row->editor->name }}" @endif aria-hidden="true" data-id="{{ $row->id }}" data-status="0"></i>
                  @endif
                </td>

                <td class="text-center">
                  <span class="btn btn-sm btn-danger remove_sub_task">
                    <i class="fa fa-trash"></i></span>
                </td>

              </tr>
              @endforeach
              </tbody>                
            </table>
          </div>

        </div>

        <div class="form-row mt-2">
          <div class="col">
            <button type="button" class="btn btn-sm btn-info" id="toggle_advanced_task">
              Advanced
            </button>
          </div>
          <div class="col text-right">
            <button type="submit" class="btn btn-sm btn-primary">
              Submit
            </button>
          </div>
        </div>

      </form>
    </div>
  </div>
</div>




<script>
$(function(){

  $('#modal_page_footer').hide();

  $('.task_deadline, .start_date').flatpickr({
    dateFormat: 'd M Y',
    minDate: 'today'
  });

  $('.select2').select2();

  $('#advanced_task').css("display", "none");

  $('#toggle_advanced_task').on('click', function(){

    var self=$(this);

    var text=self.html().trim();

    if(text=='Advanced') text='Primary';
    else text='Advanced';

    $('#toggle_advanced_task').html(text);
    $('#advanced_task').toggle();

  });

  /*----New Code----*/

  $('.more_task').css("display", "none");

  $('#advanced').on('click', function(){

    $(this).text(function(i, text){
      return text === "Advanced" ? "Primary" : "Advanced";
    });

    $(".more_task").toggle();

  });

  
  $('#taskcategory').on('change', function(){

    $("input[name='task_end_time']").val('');

    var category_id=$('#taskcategory option:selected').val();    
    var task_categories=@json($task_categories);

    var task_category=task_categories.find(function(row){

      return category_id==row.id;

    });

    if(task_category){
      $("input[name='task_end_time']").val(task_category.task_time);
    }

  });

  $('#add_sub_task').click(function(){

    var sl=($('.sub_task_placeholder tr').length - 0)+1;

    var tr='<tr><td class="no text-center">'+sl+'</td>';
    tr+='<td><input type="text" name="sub_tasks['+sl+'][title]" class="form-control" placeholder="Sub Task Title"></td>';
    tr+='<td width="70"><input type="text" name="sub_tasks['+sl+'][weight]" class="form-control text-right" value="0"></td>';
    tr+='<td class="text-center"></td>';
    tr+='<td class="text-center"><span class="btn btn-sm btn-danger remove_sub_task"><i class="fa fa-trash"></i></span></td></tr>';

    $('.sub_task_placeholder').append(tr);

  });

  $('.sub_task_placeholder').on('click', '.remove_sub_task', function(){
    $(this).parent().parent().remove();
  });

  $('#add_edit_admin_task').on('submit', function(ev){

    ev.preventDefault();

    ajax_form(this, function(){
      window.location.reload();
    });

  });

  $('.btn-sub-task-status').on('click', function(){

    var self=$(this);

    var data={
      id: self.data('id'),
      status: self.data('status'),
      api_token: $('#api_token').val()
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

});
</script>