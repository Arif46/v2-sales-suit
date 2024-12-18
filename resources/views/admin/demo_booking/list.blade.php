@extends('admin.layouts.admin')

@push('title')
BOOKING LIST
@endpush

@push('css-head')
<style>

	.control-panel .page-content {
		padding-right: 16px;
	}

	.pagination{
		display: flex;
		margin: 0px !important;
	}

</style>
@endpush

@section('content')
<div class="page-content">
	<div class="container-fluid">

		<section class="card">
			<div class="card-header">
				Demo Booking List
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-bordered table-hover table-sm">
						<thead>
							<tr>
								<th>#</th>
								<th>Name</th>
								<th>Booking Time</th>
								<th>Scheduled At</th>
								<th>Booking Status</th>
								<th>Demo Req At</th>
								<th>Action</th>
							</tr>
						</thead>

							@if($list->isNotEmpty())
							<tbody>
							@foreach($list as $index=>$row)
								<tr>
								<td>{{ $page_sl->sl($index) }}</td>
								<td>
									{{ $row->first_name }} {{ $row->last_name }}<br>
									<small class="badge badge-pill badge-sams tooltips" title="Company Name">
										{{ $row->company_name }}
									</small>
										{{-- <small class="badge badge-secondary">
											{{ $row->email }}
										</small> --}}
									</td>
									<td>
										@php
										$booking_from_country=model('Country')::where([
											'iso_3166_2'=>get_country_from_timezone(
												$row->timezone, 'country_code'
											)
										])->first();

										//$booking_country_tz=countries_timezone($row->country->iso_3166_2);

										@endphp

										<small>
											<img src="{{ flag_url($row->country->iso_3166_2) }}" class="rounded-circle tooltips" height="20" title="{{ $row->country->name }}">
											<span class="tooltips hand" title="Admin Local Time">
											{{ convert_tz('UTC', $admin_timezone, $row->booking_date_time)->format('d M Y') }}
											at {{ convert_tz('UTC', $admin_timezone, $row->booking_date_time)->format('g:i A') }}
											</span>
											<br>
											<img src="{{ flag_url($booking_from_country->iso_3166_2) }}" class="rounded-circle tooltips" height="20" title="{{ $booking_from_country->name }}">
											<strong>
												({{ $carbon->parse($row->booking_date_time_local)->format('d M Y') }}
												at {{ $carbon->parse($row->booking_date_time_local)->format('g:i A') }} Client's local time)
											</strong>
										</small>
									</td>

									<td>
										@if($row->appointment)
										@php
										$assigned_admin=cn($row, 'appointment.assigned_user', NULL);
										$country_timezone=countries_timezone($row->country->iso_3166_2);
										@endphp

										<small>
											{{-- {{ $carbon->createFromFormat('Y-m-d H:i:s', $row->appointment->start_datetime, $country_timezone)->format('d M Y') }}
											at {{ $carbon->createFromFormat('Y-m-d H:i:s', $row->appointment->start_datetime, $country_timezone)->format('g:i A') }} --}}

											<span class="badge badge-sams badge-pill tooltips" title="{{ $carbon->createFromFormat('Y-m-d H:i:s', $row->appointment->start_datetime, cn($row, 'appointment.timezone', 'UTC'))->setTimezone(cn($assigned_admin, 'last_logged_timezone', 'UTC'))->format('d M Y') }}
												at {{ $carbon->createFromFormat('Y-m-d H:i:s', $row->appointment->start_datetime, cn($row, 'appointment.timezone', 'UTC'))->setTimezone(cn($assigned_admin, 'last_logged_timezone', 'UTC'))->format('g:i A') }}">
												<i class="fa fa-clock-o" aria-hidden="true"></i>
											</span>

											@if($super_admin && cn($row, 'appointment.added_by_data.name', NULL) && cn($row, 'appointment.added_by_data.name', NULL))
											<span class="badge badge-sams badge-pill tooltips" title="Assigned by {{ $row->appointment->added_by_data->name }}">
												{{ $row->appointment->assigned_user->name }}
											</span>

											@php
											$appoint_status=cn($row, 'appointment.status', NULL)
											@endphp

											@if($appoint_status)
											@if($appoint_status=='Pending')
											<span class="badge badge-warning badge-pill tooltips" title="Appointment Status">Pending</span>
											@elseif($appoint_status=='Attended')
											<span class="badge badge-success badge-pill tooltips" title="Appointment Status">Attended</span>
											@elseif($appoint_status=='Confirmed')
											<span class="badge badge-success badge-pill tooltips" title="Appointment Status">Confirmed</span>
											@elseif($appoint_status=='No Show')
											<span class="badge badge-danger badge-pill tooltips" title="Appointment Status">No Show</span>
											@elseif($appoint_status=='Declined')
											<span class="badge badge-danger badge-pill tooltips" title="Appointment Status">Declined</span>
											@elseif($appoint_status=='Rescheduled')
											<span class="badge badge-warning badge-pill tooltips" title="Appointment Status">Rescheduled</span>
											@endif
											@endif

											@endif 
											{{-- End of super admin check --}}

											<br>
											<strong>
												({{ $carbon->createFromFormat('Y-m-d H:i:s', $row->appointment->start_datetime, cn($row, 'appointment.timezone', 'UTC'))->setTimezone($row->timezone)->format('d M Y') }}
												at {{ $carbon->createFromFormat('Y-m-d H:i:s', $row->appointment->start_datetime, cn($row, 'appointment.timezone', 'UTC'))->setTimezone($row->timezone)->format('g:i A') }} Client's local time)
											</strong>
										</small>
										@endif										
									</td>

									<td class="text-center">
										@if($row->status=="pending")
										<span class="badge badge-warning badge-pill">
											Pending
										</span>
										@elseif($row->status=="confirmed")
										<span class="badge badge-success badge-pill">
											Confirmed
										</span>
										@elseif($row->status=='Attended')
										<span class="badge badge-success badge-pill">
											Attended
										</span>
										@elseif($row->status=="Canceled")
										<span class="appointment-status badge badge-danger badge-pill hand">
											Canceled
										</span>
										@elseif($row->status=="Declined")
										<span class="badge badge-danger badge-pill">
											Declined
										</span>
										@endif
									</td>
									<td>
										<span class="badge badge-sams badge-pill">
											{{ now()->parse($row->created_at)->format('d M Y') }}
										</span>
									</td>
									<td>
										<div class="tabledit-toolbar btn-toolbar" style="justify-content: center;">
											<div class="btn-group btn-group-sm" style="float: none;">
												<a href="{{ route('admin.demo-booking.list-details', $row->id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;" data-original-title="Details">
													<span class="fa fa-search mr-1"></span>
												</a>
											</div>
										</div>
									</td>
								</tr>
								@endforeach
							</tbody>
							@else
							<tbody>
								<tr>
									<td colspan="7" class="text-center">
										<strong>
										<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
										No demo booking available.
										</strong>
									</td>
								</tr>
							</tbody>
							@endif
						</table>

					</div>
				</div>
				<div class="card-footer" style="min-height: 40px;">
					<div class="text-center custom_pagaination float-left">
						{{ $list->links() }}
					</div>
				</div>
			</section>
		</div>
	</div>
	@endsection