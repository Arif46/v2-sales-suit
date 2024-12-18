<section class="box-typical box-typical-dashboard panel panel-default">
  <header class="box-typical-header">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-title" id="table_header"> 
            <h3 style="padding-left: 10px;font-size: 13px !important; font-weight: bold !important;color: #625f8b;"><i class="fa fa-tasks"></i> TASK</h3>
            
            <i class="fa fa-plus remarks_enroll  open_modal_page plus_icon" data-url="{{ route('admin.modal-get', ['name'=>'add_agency_task','id'=>$sales_details->id ]) }}" data-toggle="tooltip" data-title="Add Task" data-original-title="Add New"></i>
            
        </div>
    </div>
  </header>

  <div class="box-typical-body panel-body custom_blue_scroll" style="background: #fff; height: 272px; overflow-y: auto;overflow-x: hidden;">
    @if(!empty(@$sales_details->agency_task) && @$sales_details->agency_task->count()>0) 
        <ul class="dashed_list">
        @foreach($sales_details->agency_task as $t_task) 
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
                <a data-toggle="tooltip" data-title="Responsive Person" class="modal_view" data-title1="{{ $t_task->title }}" data-link="{{ url('admin/members/view_tasks') }}/{{ $t_task->id }}" style="padding:0px 5px !important;">
                {{ cn($t_task, 'responsible_person_data.name', 'Unavailable') }}
                </a>
              @endif

              @if($t_task->priority==1) 
                <i class="fa fa-circle sep_dot"></i>
                <i class="fa fa-star" style="color:#fdad2a;"></i>  
              @endif
              <i class="fa fa-circle sep_dot"></i>
              <span data-toggle="tooltip" data-title="Created By">{{ @$t_task->added_by_data->name }}</span>
            </span>
          </li>
          </div>
        @endforeach 
        </ul> 
      @else
      <p class="text-center text-bold content_middle"><i class="fa fa-warning"></i> No Task Found</p>
      @endif   
  </div>
</section>