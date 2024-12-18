@extends('admin.layouts.base')

@push('title', 'TASK EMPLOYEE VIEW')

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

<div class="page-content pr-0">
  <div class="container-fluid">

    <div class="row">
      <div class="col">
        <div class="tab_box">
          <div class="tabs tabcustom tabs-style-tzoid">
            <nav>
              <ul>
                <li>
                  <a href="{{ route('admin.tasks-report') }}" class="icon icon-overdue_today">
                    <span>Task Report View</span>
                  </a>
                </li>
                <li class="tab-current">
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
                        <span style="font-size: 1rem;color: rgb(98, 95, 139); margin-left: 10px;"><strong>Task Overview</strong></span>
                      </div>
                    </div>         
                  </div>

                  <div class="card-body p-0">
                      <table class="table table-striped table-bordered dataTable no-footer table-sm table-hover">
                        <thead>
                          <tr>
                            <th class="text-center">Assigned On</th>
                            @foreach($dates as $date)
                            <td class="text-center">
                              <small>
                              {{ $date->format('d M Y') }}
                              </small>
                            </td>
                            @endforeach
                          </tr>
                        </thead>
                        @if($overview_matrix)
                        @foreach($overview_matrix as $row)
                        <tbody>
                        @foreach($row['tasks'] as $task_key=>$inner_row)
                          <tr class="tooltips hand open_modal_page" title="{{ $inner_row['task']->title }}" data-title="{{ $inner_row['task']->title }}" data-url="{{ route('open.modal-page', ['name'=>'admin_task_details', 'id'=>$inner_row['task']->id, 'api_token'=>$auth_admin->api_token]) }}">
                            @if($task_key==0)
                            <td rowspan="{{ count($row['tasks']) }}">
                              {{ $row['admin']->name }}
                            </td>
                            @endif
                            @foreach($dates as $date_key=>$date)
                            @if($inner_row['col_start'] <= $date_key && $inner_row['col_end'] >= $date_key)
                            <td class="{{ $inner_row['bg_color'] }}"></td>
                            @else
                            <td></td>
                            @endif
                            @endforeach
                          </tr>
                        @endforeach
                        </tbody>
                        @endforeach
                        @else
                        <tbody>
                          <tr>
                            <td class="text-center" colspan="11">
                              <strong>
                                <i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
                                Found no task related assigned admin.
                              </strong>
                            </td>
                          </tr>
                        </tbody>
                        @endif

                      </table>

                      </div> {{-- End of card body --}}

                    </div> {{-- End of card --}}
                  </div>
                </div>
              </section>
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