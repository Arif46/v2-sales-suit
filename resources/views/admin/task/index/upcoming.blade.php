<div class="list_tbl_back">
  <table class="table table-bordered table-responsive list_table">
    <thead>
      <tr style="width: 100%;">
        <th class="text-center" style="width:4%">SL</th>
        <th style="width:26%">Things To Do</th>
        <th style="width:12%">Deadline</th>
        <th style="width:12%">Created By</th>
        <th style="width:15%">Assigned To </th>
        {{-- <th style="width:10%">Module</th> --}}
        <th style="width:12%">Activity</th>
        {{--<th>Comments</th> --}}  
        <th class="text-center" style="width:8%">Status</th>
        <th class="text-center" style="width:8%">Options</th>
      </tr>
    </thead>
    
    <tbody>
    @if($upcoming->isNotEmpty())
    @foreach($upcoming as $key => $row)

    @php
    $c_date=date('Y m d', strtotime($row->task_date_time));
    $t_date =  date('Y m d');
    @endphp
    <tr>
      <td class="text-center">{{ ++$key }}</td>
      <td>
        <strong class="title_hover open_modal_page hand" data-title="{{ $row->title }}" data-url="{{ route('open.modal-page', ['name'=>'admin_task_details', 'id'=>$row->id, 'api_token'=>$auth_admin->api_token]) }}">{{ $row->title }}
        </strong>
        @if($row->priority==1) 
        <i class="fa fa-star-o tooltips" title="Important" style="color: #dc3545;"></i>
        {{-- <img src="{{ asset('assets/img/fire_icon.PNG') }}" class="img-responsive" style="width: 14px;margin-top: -2.4px;margin-left: -2px;" data-toggle="tooltip" data-original-title="Important"> --}}
        @endif

        <br/>

        <span>

          @if(cn($row, 'task_category.name', NULL))
          <span style="font-size: 12px; color: rgb(134, 142, 150);">{{ $row->task_category->name }}</span>
          {{-- <label class="label" style="margin-bottom: 2px; background: rgb(105 213 252); color: #fff; font-size: 10px;">
            {{ $row->task_category->name }}
          </label> --}}
          @endif

          @if($row->task_file)
          &bull;
          <i class="fa fa-paperclip" style="color: #868e96;"></i> 
          {{-- <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
          <i class="fa fa-paperclip"></i>  --}}
          @endif

          @if($row->sub_tasks->isNotEmpty())
          &bull;
          <label class="label" style="padding: 0; background: #f6f8fa; cursor: pointer; margin-left: 2px;">
            <label class="label" style="background: #a49ca7; padding: 2px 7px; border-top-right-radius: 0; border-bottom-right-radius: 0; cursor: pointer;">
              To Do
            </label>
            <label class="label" style="background: #fff; padding: 1px 7px;  font-weight: 600; border-top-left-radius: 0; border-bottom-left-radius: 0;border: 1px solid #ceccda; position: relative; left: -3px; cursor: pointer; color: #a49ca7; ">
              {{ $row->sub_tasks->count() }} 
            </label>
          </label>
          @endif

        </span>

      </td>

      <td>

      @php
      $diff=diff_in_days(now(), $row->task_date_time);
      @endphp

      {{ dDate($row->task_date_time) }}

      @if($diff > 1)
        <p class="text-success mb-0" style="font-size: 12px;">
          {{ $diff }} days remaining
        </p>
      @elseif($diff==1)
        {{-- <p class="text-danger mb-0" style="font-size: 10px;"><span style="background: #fdad2a;color: #fff;border-radius: 10px;padding: 1px 5px;margin-right: 5px;font-size: 10px;">Tomorrow</span></p> --}}
      @elseif($diff==0)
      {{-- <p class="text-danger mb-0" style="font-size: 10px;">
      <span style="background: green;color: #fff;border-radius: 10px;padding: 1px 5px;margin-right: 5px;font-size: 10px;">Today</span>
      </p> --}}
      @elseif($diff < 0)
      <p class="text-danger mb-0" style="font-size: 12px;"><span style="background: #d73535;color: #fff;border-radius: 10px;padding: 1px 5px;margin-right: 5px;font-size: 10px;">Overdue</span>{{ abs($diff) }} days over</p>
      @endif

      </td>

      <td>
        <div style="display: flex;width: 100%;">
          <div style="width: 25px; align-self: center;">
            <img class="img-responsive img-circle"  style="height: 20px;width: 20px;border-radius: 100%;" src="#" alt="Picture" data-toggle="tooltip" title="Created By" data-placement="top" onerror="this.src='{{ no_img() }}';">
          </div>
          <div style="width: calc(100% - 25px);">
            <span>{{$row->creator->name}}</span>
            <span data-toggle="tooltip" data-original-title="Created On" style="font-size: 12px; color: rgb(134, 142, 150); display: block;">
              {{ dDate($row->created_at)  }} , {{ dDate($row->created_at, 'g:i A') }}
            </span>
          </div>
        </div>
      </td>

      <td>

        @foreach($row->responsible_person as $assigned_admin)
        <div style="display: flex;width: 100%;">
          <div style="width: 25px; align-self: center;">

            <img id="blah" class="circle_img tooltips" src="#" alt="Picture" title="Responsable" style="width: 20px; height: 20px;border-radius: 100%;"  onerror="this.src='{{ no_img() }}';"/>

          </div>
          <div style="width: calc(100% - 25px); text-align: left; align-self: center;">
            <span>{{ cn($assigned_admin, 'admin.name', 'N/A') }}</span>
          </div>
        </div>
        @endforeach


        @if($row->assisting->isNotEmpty())
        {{-- <i class="fa fa-angle-right ml-1"></i> --}}
        <i class="fa fa-angle-right" data-toggle="tooltip" data-original-title="Following" style="font-size: 15px;top: 3px;position: relative;color: #625f9d;margin-left: 5px;margin-right: 5px;"></i>
        @foreach($row->assisting as $assisting) 
        <img class="img-responsive img-circle"  style="height: 20px;width: 20px;border-radius: 100%;" src="#" alt="Picture" data-toggle="tooltip" title="{{ $assisting->admin->name }}" data-placement="top" onerror="this.src='{{ no_img() }}';">
        @endforeach
        @endif
      </td>

      <td>
        <span class="text-muted">
          @if($row->remark_count->isNotEmpty())
          <span class="badge badge-success mr-1" style="background: rgb(46 17 83); font-weight: 200; font-size: 10px !important; border-radius: 5px; padding: 3px 6px !important;">{{ $row->remark_count->count() }}</span>
          {{-- <span class="badge badge-info" style="background: #2e58a6;">{{ $row->remark_count->count() }}
          </span> --}}

          <span style="font-size: 12px; color: rgb(134, 142, 150);">
            {{ dDate($row->last_remark->created_at) }} , {{ dDate($row->last_remark->created_at, 'g:i A') }}
          </span>
          @endif
        </span>
      </td>

      <td class="text-center">
        @if($row->task_status == 'Created')
        <span class="label_badge_radius" style="background: #fff0d6 !important; color: #fdad2a;">Pending</span>
        @elseif($row->task_status == 'Start')
        <span class="label_badge_radius" style="background: rgb(222 244 255) !important; color: rgb(0, 168, 255); white-space: nowrap;">In Process</span>
        @elseif($row->task_status == 'Pause')
        <span class="label_badge_radius" style="background: rgb(235 232 232) !important; color: rgb(206, 116, 118);">Paused</span>
        @elseif($row->task_status == 'Finish')
        <span class="label_badge_radius" style="background: #e7f3ea !important; color: #0ba52e;">Completed</span>
        @endif

        {{-- @if($row->task_status == 'Created')
        <span class="label label-warning">Pending</span>
        @elseif($row->task_status == 'Start')
        <span class="label label-info">In Process</span>
        @elseif($row->task_status == 'Pause')
        <span class="label label-danger" style="background: rgb(206, 116, 118);">Paused</span>
        @elseif($row->task_status == 'Finish')
        <span class="label label-success">Completed</span>
        @endif --}}

      </td>

      <td class="text-center">
        <div class="round_btn_groups">
          <a href="javascript:void(0)" style="border-bottom: none;">
            <div class="dropdown action_dropdown tooltips open_modal_page" data-url="{{ route('open.modal-page', ['name'=>'add_edit_admin_task', 'id'=>$row->id, 'api_token'=>$auth_admin->api_token]) }}" title="Edit">
                <i class="fa fa-pencil dropdown-toggle" type="button" style="font-size: 0.71rem; padding: 4px 5px;"></i>
            </div>
          </a>
            
            <div class="dropdown action_dropdown tooltips form-delete" data-task-id="{{ $row->id }}" title="Delete">
                <i class="fa fa-trash dropdown-toggle" type="button" style="font-size: 0.71rem; padding: 4px 6px;"></i>
            </div>
        </div>

        {{-- <div class="tabledit-toolbar btn-toolbar" style="justify-content: center;">
          <div class="btn-group btn-group-sm" style="float: none;">
            <a href="javascript:void(0)" class="dropdown-item pr-1 open_modal_page" data-url="{{ route('open.modal-page', ['name'=>'add_edit_admin_task', 'id'=>$row->id, 'api_token'=>$auth_admin->api_token]) }}" style="border: 0px">
              <span class="fa fa-pencil new_edit_btn"></span>
            </a>

            <div class="hand dropdown-item form-delete pl-1" data-task-id="{{ $row->id }}">
              <span class="fa fa-trash new_delete_btn"></span>
            </div>

            
          </div>
        </div> --}}


      </td>

    </tr>
    @endforeach  
    @else
    <tr>
      <td colspan="8" class="text-center">
        <span class="text-danger">No Task available</span>
      </td>
    </tr>
    @endif
    </tbody>   
  </table>
</div>
