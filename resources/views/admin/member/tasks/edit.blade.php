{!!Form::model($task,['method'=>'PETCH','route'=>['admin.admin_member_update_tasks',$task->id]])!!}
  <div class="box-typical" style="text-align: justify; width: 100%; float: left; padding: 10px;">
		<div class="row" style="border-radius: 0 0 3px 3px;">
    <div class="col-lg-6 col-md-12 col-sm-6 col-xs-12 ">
      <fieldset class="form-group">
        <label class="form-label semibold">
        Task Title<span class="color-red">*</span>
        </label>
        <input type="text" class="form-control" name="title" placeholder="Things to do" data-validation="required" value="{{$task->title}}" maxlength="60" required="">
      </fieldset>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
      <fieldset class="form-group">
        <label class="form-label semibold">
        Due Date <span class="color-red">*</span>
        </label>
        <input type="text" class="form-control date" name="deadline" id="date" required="" value="{{$task->date}}" autocomplete="off">
      </fieldset>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 ">
      <fieldset class="form-group">
        <label class="form-label semibold">
        Time {{$time}} <span class="color-red">*</span>
        </label>
        <select class="form-control" name="time" required>
          <option value="" disabled="" selected=""> Select Time </option>
          @foreach($task_times as $key=>$value)
          <option value="{{ $value }}" @if($task->time == $value){{ 'selected' }}@endif>{{ $value }}</option>
          @endforeach
        </select>
      </fieldset>
    </div>
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <fieldset class="form-group">
        <label class="form-label semibold">
        Task Description <span class="color-red">*</span> </label>
        <textarea rows="4" class="form-control fixed_height_desc" name="description" placeholder="Description" data-validation="required" required="">{{$task->description}}</textarea>
      </fieldset>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
      <fieldset class="form-group">
        <label class="form-label semibold" for="task_type">
        Task Type <span class="color-red">*</span></label>
        <select class="form-control" name="task_type" id="task_type" data-validation="required" required="">
          <option selected="" disabled="">Choose one..</option>
          @foreach ($taskType as $row)
          <option value="{{ $row->id }}" @if($task->task_type == $row->id){{ 'selected' }}@endif>{{ $row->name }}</option>
          @endforeach
        </select>
      </fieldset>
    </div>

    <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
      <fieldset class="form-group">
        <label for="user" class="form-label semibold">
        Responsible Person </label>
        <select id="responsible_person" name="responsible_person" placeholder="Responsible Person" class="form-control">
          @foreach($admins as $row)
          <option value="{{$row->id}}" @if($task->responsible_person == $row->id){{ 'selected' }}@endif>{{$row->name}}</option>
          @endforeach
        </select>
      </fieldset>
    </div>
    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
      <fieldset class="form-group">
        <label for="check-toggle-2" class="form-label semibold">Priority</label>
        <div class="checkbox-toggle">
          <input name="important" type="checkbox" id="check-toggle-2" title="Important" @if($task->priority==1){{'checked'}}@endif value="{{$task->priority}}"/>
          <label for="check-toggle-2" style="color: fff;">&nbsp;</label>
        </div>
      </fieldset>
    </div>  
  </div>
</div>
{!! Form::close() !!}

<script type="text/javascript">
  $(document).ready(function() {
    var dateToday= new Date();
     $('.date').daterangepicker({             
      "singleDatePicker": true,
      "showDropdowns": true,
      "minDate": dateToday,
      "autoUpdateInput": false,
      "autoApply": true,

    }, function (start_date) {
      $('.date').val(start_date.format('DD-MM-YYYY'));
    });
  });
  // date picker     
</script>