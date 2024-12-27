@extends('admin.layouts.admin')

@push('title', 'TASK REPORT VIEW')

@push('css')

{{-- For new tab --}}
<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tabs.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tabstyles.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tab_customized.css') }}" />
<script src="{{ asset('/new_tab/js/modernizr.custom.js') }}"></script>
{{-- For new tab --}}

<style>

  .page-content{
    padding-top: 80px;
    padding-right: 0px;
    padding-bottom: : 0px;
  }

  .with-side-menu .page-content {
      padding-left: 240px;
  }

</style>
@endpush

@section('content')

<div class="page-content pr-3" style="padding-top: 90px;">

      @include('admin.task.sub_menu_nav')

  <div class="container-fluid">
    <div class="row">
      <div class="col">
        <div class="tab_box">
          <div class="tabs tabcustom tabs-style-tzoid">
            <nav>
              <ul>
                <li class="tab-current">
                  <a href="{{ route('admin.tasks-report') }}" class="icon icon-overdue_today">
                    <span>Task Report View</span>
                  </a>
                </li>
                <li>
                  <a href="{{ route('admin.tasks-overview') }}" class="icon icon-user">
                    <span>Task Employee View</span>
                  </a>
                </li>
              </ul>
            </nav>
            <div class="content-wrap">
              <section class="content-current">
                <div class="card mb-0">
                  <div class="card-header p-2">
                    <div class="row">
                      <div class="col-md-5 mt-2">
                        <span style="font-size: 1rem;color: rgb(98, 95, 139); margin-left: 10px;"><strong>Task Report</strong></span>
                      </div>
                    </div>         
                  </div>

                  <div class="card-body p-0">
                    <table class="table table-striped table-bordered dataTable no-footer table-sm table-hover">
                      <thead>
                        <tr>
                          <th class="text-center">#</th>
                          <th>Name</th>
                          <th class="text-center">Priority</th>
                          <th class="text-center">Status</th>
                          <th class="text-center">Deadline</th>
                          <th class="text-center">Assigned On</th>
                          <th class="text-center">Assisting</th>
                          <th class="text-center">Following</th>
                          <th class="text-center">Completion</th>
                          <th class="text-center">Last Remarks</th>
                        </tr>
                      </thead>

                      <tbody>
                      @if($list->isNotEmpty())
                        @foreach($list as $key => $row)
                        <tr>
                          <td class="text-center">{{ $page_sl->sl($key) }}</td>
                          <td>
                            <span class="hand open_modal_page"  data-title="{{ $row->title }}" data-url="{{ route('open.modal-page', ['name'=>'admin_task_details', 'id'=>$row->id, 'api_token'=>$auth_admin->api_token]) }}">
                              {{ $row->title }}
                            </span>
                          </td>
                          <td class="text-center">
                          @if($row->priority)
                            <i class="fa fa-check-circle text-success" aria-hidden="true"></i>
                          @else
                            <i class="fa fa-check-circle text-secondary" aria-hidden="true"></i>
                          @endif
                          </td>
                          <td class="text-center">
                            @if($row->task_status=='Start')
                            <span class="badge badge-pill badge-sams">
                              In Process
                            </span>
                            @elseif($row->task_status=='Finish')
                            <span class="badge badge-pill badge-sams">
                              Finished
                            </span>
                            @else
                            <span class="badge badge-pill badge-sams">
                              {{ $row->task_status }}
                            </span>
                            @endif
                          </td>
                          <td class="text-center">
                            {{ dDate($row->task_date_time) }}
                          </td>
                          <td>
                            @foreach($row->responsible_person as $assigned_admin)
                            <div class="form-row">
                              <div class="col">
                                <img class="circle_img" src="#" alt="Picture" style="width: 15px; height: 15px;border-radius: 100%;"  onerror="this.src='{{ no_img() }}';"/>
                                <small>{{ cn($assigned_admin, 'admin.name', 'N/A') }}</small>
                              </div>
                            </div>
                            @endforeach
                          </td>
                          <td>
                            @foreach($row->assisting as $assisting)
                            <div class="form-row">
                              <div class="col">
                                <img class="circle_img" src="#" alt="Picture" style="width: 15px; height: 15px;border-radius: 100%;"  onerror="this.src='{{ no_img() }}';"/>
                                <small>{{ cn($assisting, 'admin.name', 'N/A') }}</small>
                              </div>
                            </div>
                            @endforeach
                          </td>
                          <td>
                            @foreach($row->following as $following)
                            <div class="form-row">
                              <div class="col">
                                <img class="circle_img" src="#" alt="Picture" style="width: 15px; height: 15px;border-radius: 100%;"  onerror="this.src='{{ no_img() }}';"/>
                                <small>{{ cn($following, 'admin.name', 'N/A') }}</small>
                              </div>
                            </div>
                            @endforeach
                          </td>

                          <td class="text-center">
                          @if($row->sub_tasks->isEmpty())
                            @php
                              $task_completion=($row->task_status=='Finish'?100:0);
                            @endphp
                          @else
                            @php
                              $total_sub_tasks=$row->sub_tasks->sum('weight');

                              if($total_sub_tasks){

                                $completed_sub_tasks=$row->sub_tasks->where('subtask_status', 1)->sum('weight');
                                $task_completion=round(($completed_sub_tasks/$total_sub_tasks)*100);

                              }else $task_completion=0;
                            @endphp
                          @endif

                          <small>{{ $task_completion }}%</small>

                          <div class="progress">
                            <span class="progress-bar" style="width: {{ $task_completion }}%;"></span>
                          </div>                 
                          </td>

                          <td>
                            {{ $row->last_remark->remarks ?? '' }}
                          </td>

                        </tr>
                        @endforeach
                      @else
                      <tr>
                        <td class="text-center" colspan="10">
                          <strong>
                            <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                            Found no task
                          </strong>
                        </td>
                      </tr>
                      @endif
                      </tbody>

                        </table>
                      </div> {{-- End of card body --}}

                      <div class="card-footer">
                        <div class="text-center custom_pagaination float-left m-0">
                          {{ $list->appends(request()->all())->links('pagination::default') }}
                        </div>                      
                      </div>

                    </div> {{-- End of card --}}
              </section>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('js')
  @js('vue/dist/vue.js')
  @js('moment/min/moment.min.js')
  {{-- For new tab --}}
  <script src="{{ asset('/new_tab/js/cbpFWTabs.js') }}"></script>
  {{-- For new tab --}}
@endpush