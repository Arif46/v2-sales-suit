<div class="box-typical-footer">
@if(!empty(@$comms_tasks) && @$comms_tasks->count()>0) 
  <ul class="dashed_list">
  @foreach($comms_tasks as $t_task)
    <li>
      <a class="modal_view" data-title1="{{ $t_task->title }}" data-link="{{ url('admin/members/view_tasks') }}/{{ $t_task->id }}" style="padding:0px 0px !important;">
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
  @endforeach 
  </ul>
@else
<p class="text-center text-bold content_middle"><i class="fa fa-warning"></i> No Task Found</p>
@endif
</div>

<script type="text/javascript">
  $('.modal_view').on('click', function(){
      var link = $(this).data('link');
      modal_call('Task Details',link);
  });
</script>