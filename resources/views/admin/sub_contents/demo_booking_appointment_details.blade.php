@extends('admin.sub_contents.base')

@section('main')
@if(empty($appointment))

<div class="row">
	<div class="col">
		<p>
			<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i> Found no appointment for this demo booking.
		</p>
	</div>	
</div>

@else

<div class="form-row">
	<div class="col">
		<span class="list-label">Appointment Type</span>
		<span class="list-text">{{ $appointment->module_type }}</span>
	</div>
	{{-- <div class="col">
		<span class="list-label">Preference</span>
		<span class="list-text">
			{{ $appointment->preference ?? 'Not Specified' }}
		</span>
	</div> --}}
	<div class="col">
		<span class="list-label">Assigned To</span>
		<span class="list-text">
			{{ cn($appointment, 'assigned.name', 'Not Specified') }}
		</span>
	</div>

	{{-- <div class="col">
		<span class="list-label">Type</span>
		<span class="list-text">
			{{ $appointment->type ?? 'Not Specified' }}
		</span>
	</div> --}}

	<div class="col">
		<span class="list-label">Added By</span>
		<span class="list-text">
			{{ cn($appointment, 'added_by_data.name', 'Not Specified') }}
		</span>
	</div>

</div>

<div class="form-row mt-2">

	<div class="col">
		<span class="list-label">Start Time</span>
		<span class="list-text">
			{{ utc_to_local($admin_timezone, $appointment->start_datetime) }}
		</span>
	</div>
	<div class="col">
		<span class="list-label">End Time</span>
		<span class="list-text">
			{{ utc_to_local($admin_timezone, $appointment->end_datetime) }}
		</span>
	</div>

	<div class="col">
		<span class="list-label">Duration</span>
		<span class="list-text">
			{{ $appointment->length }} Minutes
		</span>
	</div>

</div>

<div class="form-row mt-2">

	{{-- <div class="col-md-3">
		<span class="list-label">Auto Email</span>
		@if($appointment->auto_email)
		<span class="badge badge-success badge-pill">
			Yes
		</span>
		@else
		<span class="badge badge-danger badge-pill">
			No
		</span>
		@endif
	</div> --}}

	<div class="col-md-4">
		<span class="list-label">Appointment Status</span>
		<span class="list-text open_dynamic_modal" data-title="Change Appointment Status" data-url="{{ route('admin.modal-get', ['name'=>"change_demo_appointment_status", 'appointment_id'=>$appointment->id]) }}">

			@if($appointment->status=="Pending")
			<span class="appointment-status badge badge-warning badge-pill hand">
				Pending
			</span>
			@elseif($appointment->status=="Attended")
			<span class="appointment-status badge badge-success badge-pill hand">
				Attended
			</span>
			@elseif($appointment->status=="Confirmed")
			<span class="appointment-status badge badge-success badge-pill hand">
				Confirmed
			</span>
			@elseif($appointment->status=="No Show")
			<span class="appointment-status badge badge-danger badge-pill hand">
				No Show
			</span>
			@elseif($appointment->status=="Declined")
			<span class="appointment-status badge badge-danger badge-pill hand">
				Declined
			</span>
			@elseif($appointment->status=="Canceled")
			<span class="appointment-status badge badge-danger badge-pill hand">
				Canceled
			</span>
			@elseif($appointment->status=="Rescheduled")
			<span class="appointment-status badge badge-warning badge-pill hand">
				Rescheduled
			</span>
			@endif

		</span>

	</div>

	<div class="col">
		<span class="list-label">Meeting URL</span>
		<span class="list-text">
			{{ $appointment->resource }}
		</span>
	</div>

</div>

@endif
@endsection