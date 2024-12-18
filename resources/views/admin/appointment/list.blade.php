@extends('admin.layouts.admin')

@push('css-head')

<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tabs.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tabstyles.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tab_customized.css') }}" />
<script src="{{ asset('/new_tab/js/modernizr.custom.js') }}"></script>

<style>

	.control-panel .page-content {
		padding-right: 16px;
	}

	.pagination{
		display: flex;
	}

.select2-container--classic .select2-results__option--highlighted[aria-selected] {
    background-color: #3875d7;
    color: #4298f1 !important;
}

</style>

@css('select2/dist/css/select2.min.css')

@endpush

@section('content')
<div class="page-content" style="padding-top: 90px;">
	<div class="container-fluid">

	    <div class="row">
	      <div class="col-md-12">
	        <div class="tab_box">
	          <div class="tabs tabcustom tabs-style-tzoid">
	            <nav>
	              <ul>
	                <li class="{{ active([route('admin.appointments', ['tab'=>'overdue_and_today']), route('admin.appointments')], 'tab-current') }}">
	                  <a href="{{ route('admin.appointments', ['tab'=>'overdue_and_today']) }}" class="icon icon-overdue_today">
	                    <span>Overdue & Today</span>
	                    @if($overdue->isNotEmpty())
	                    <span class="label label-pill counter_label mr-2">
	                      {{ $overdue->count() }}
	                    </span>
	                    @endif
	                  </a>
	                </li>

	                <li class="{{ active(route('admin.appointments', ['tab'=>'upcoming']), 'tab-current') }}">
	                  <a href="{{ route('admin.appointments', ['tab'=>'upcoming']) }}" class="icon icon-upcoming">
	                    <span>Upcoming</span>
	                    @if($upcoming->isNotEmpty())
	                    <span class="label label-pill counter_label mr-2">
	                      {{ $upcoming->count() }}
	                    </span>
	                    @endif
	                  </a>
	                </li>

	                <li class="{{ active(route('admin.appointments', ['tab'=>'archived']), 'tab-current') }}">
	                  <a href="{{ route('admin.appointments', ['tab'=>'archived']) }}" class="icon icon-user">
	                    <span>Archived</span>
	                    @if($archived->isNotEmpty())
	                    <span class="label label-pill counter_label mr-2">
	                      {{ $archived->count() }}
	                    </span>
	                    @endif
	                  </a>
	                </li>

	              </ul>
	            </nav>
	            <div class="content-wrap">

	              <section id="section-tzoid-12" class="content-current">
	              	<div class="box-white p-0" style="float: none; min-height: 100vh;">

						<div class="row mb-2">
							<div class="col">
								<small>
									{{ convert_title_case($tab) }} appintment list
								</small>
							</div>
							<div class="col text-right">
								<button type="button" class="btn btn-info btn-sm btn-success p-0 pr-1 pl-1 open_modal_page" style="height: 1.6rem;" data-title="Create Appointment" data-url="{{ route('open.modal-page', ['name'=>'add_edit_admin_appointment', 'auth_admin_id'=>$auth_admin->id]) }}">
									Create Appointment
								</button>
							</div>
						</div>

						<div class="row">
							<div class="col">
								<div class="table-responsive">
									<table class="table table-bordered table-hover table-sm">
										<thead>
											<tr>
												<th>#</th>
												<th>Appointment Type</th>
												<th>Scheduled On</th>
												<th>Duration</th>
												{{-- <th>Summary</th> --}}
												<th>Assigned On</th>
												<th class="text-center">Status</th>
												<th class="text-center">Created On</th>
												<th>Action</th>
											</tr>
										</thead>
										@if($list->isEmpty())
										<tbody>
											<td colspan="8" class="text-center">
												<strong>
													<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
													No appointment available
												</strong>
											</td>
										</tbody>
										@else
										<tbody>
										@foreach($list as $index=>$row)
										<tr>
											<td>{{ $page_sl->sl($index) }}</td>
											<td>
												{{ $row->module_type }}
											</td>
											<td>
												<span class="badge badge-pill badge-sams">
												{{ convert_tz($row->timezone, $admin_timezone, $row->start_datetime)->format('d M Y g:i A') }}
												</span>
											</td>
											<td>
												<small>
												{{ $row->length }} Minutes
												</small>
											</td>

											{{-- <td>
												{{ $row->summary }}
											</td> --}}

											<td>
												{{ $row->assigned->name }}
											</td>
											<td class="text-center">
												<div class="open_modal_page hand" data-title="Change Appointment Status" data-url="{{ route('open.modal-page', ['name'=>"change_admin_appointment_status", 'appointment_id'=>$row->id, 'auth_admin_id'=>$auth_admin->id]) }}">
												@if($row->status=="Pending")
												<span class="badge badge-warning badge-pill">
													Pending
												</span>
												@elseif($row->status=="Confirmed")
												<span class="badge badge-success badge-pill">
													Confirmed
												</span>
												@elseif($row->status=="Attended")
												<span class="badge badge-success badge-pill">
													Attended
												</span>									@elseif($row->status=="Canceled")
												<span class="badge badge-danger badge-pill">
													Canceled
												</span>
												@elseif($row->status=="Declined")
												<span class="badge badge-danger badge-pill">
													Declined
												</span>
												@endif
												</div>
											</td>
											<td class="text-center">
												<span class="badge badge-sams badge-pill tooltips" title="By: {{ $row->added_by_data->name }}">
													{{ now()->parse($row->created_at)->format('d M Y') }}
												</span>
											</td>
											<td>
												@if($row->module_type=="Demo Booking" && cn($row, 'demo_booking', NULL))
												<div class="tabledit-toolbar btn-toolbar" style="justify-content: center;">
						                      <div class="btn-group btn-group-sm" style="float: none;">
						                       	<a href="{{ route('admin.demo-booking.list-details', $row->demo_booking->id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;" data-original-title="Details">
						                          <span class="fa fa-search mr-1"></span>
						                        </a>
						                      </div>
						                   	</div>
						                   	@else
						                   	<div class="tabledit-toolbar btn-toolbar" style="justify-content: center;">
						                      <div class="btn-group btn-group-sm" style="float: none;">
						                       	<a href="{{ route('admin.appointment-details', $row->id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;" data-original-title="Details">
						                          <span class="fa fa-search mr-1"></span>
						                        </a>
						                      </div>
						                   	</div>
						                   	@endif
											</td>
										</tr>
										@endforeach
										</tbody>
										@endif
									</table>

									<div class="text-center custom_pagaination float-left">

									{{ $list->links() }}

									</div>

								</div>
							</div>
						</div>

	            	</div>
	              </section>

	              {{-- <section id="section-tzoid-21">
	                Upcoming
	              </section>

	              <section id="section-tzoid-31">
	                Archived
	              </section> --}}

	            </div>
	          </div>
	        </div>
	      </div>
	    </div>

	</div>
</div>
@endsection

@push('scripts')
	@js('select2/dist/js/select2.min.js')
@endpush