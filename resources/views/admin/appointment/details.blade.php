@extends('admin.layouts.admin')

@push('css-head')
<style>

	.control-panel .page-content {
		padding-right: 16px;
	}

	.list-label{
		display: block;
		font-size: 12px;
		color: lightslategray;
		font-weight: 400;
		font-family: 'Proxima Nova', sans-serif;
	}

	.list-text{
		display: block;
		font-size: 12px;
		color: black;
		font-weight: 400;
		font-family: 'Proxima Nova', sans-serif;
	}

.select2-container--classic .select2-results__option--highlighted[aria-selected] {
    background-color: #3875d7;
    color: #4298f1 !important;
}

</style>

{{-- <link rel="stylesheet" href="{{ asset('assets/custom/select2/css/select2.css') }}"> --}}
<link rel="stylesheet" href="{{ asset('assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">

@css('select2/dist/css/select2.min.css')

@endpush

@section('content')
<div class="page-content">
	<div class="container-fluid">

		<section class="card mb-2">
			<div class="card-header">
				<div class="row">
					<div class="col">
					Appointment Details
					</div>
					<div class="col text-right">
						Status:
						<span class="open_modal_page ml-1" data-title="Change Appointment Status" data-url="{{ route('open.modal-page', ['name'=>"change_admin_appointment_status", 'appointment_id'=>$appointment->id, 'auth_admin_id'=>$auth_admin->id]) }}">

							@if($appointment->status=="Pending")
							<span class="appointment-status badge badge-warning badge-pill hand">
								Pending
							</span>
							@elseif($appointment->status=="Confirmed")
							<span class="appointment-status badge badge-success badge-pill hand">
								Confirmed
							</span>
							@elseif($appointment->status=="Attended")
							<span class="appointment-status badge badge-success badge-pill hand">
								Attended
							</span>
							@elseif($appointment->status=="Canceled")
							<span class="appointment-status badge badge-danger badge-pill hand">
								Canceled
							</span>
							@elseif($appointment->status=="Declined")
							<span class="appointment-status badge badge-danger badge-pill hand">
								Declined
							</span>
							@endif

						</span>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="row">
					<div class="col">
						<div class="row">
							<div class="col">
								<h3 id="btn-create-appointment" class="badge badge-success badge-pill hand open_modal_page" data-title="Edit Appointment" data-url="{{ route('open.modal-page', ['name'=>'add_edit_admin_appointment', 'id'=>$appointment->id, 'auth_admin_id'=>$auth_admin->id]) }}">
									Edit Appointment
								</h3>
							</div>
						</div>
						<div class="row">
							<div class="col">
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
											{{ convert_tz($appointment->timezone, $timezone, $appointment->start_datetime)->format('d M Y, g:i A') }} (Local time)
										</span>
									</div>
									<div class="col">
										<span class="list-label">End Time</span>
										<span class="list-text">
											{{ convert_tz($appointment->timezone, $timezone, $appointment->end_datetime)->format('d M Y, g:i A') }} (Local time)
										</span>
									</div>

									<div class="col">
										<span class="list-label">Duration</span>
										<span class="list-text">
											{{ $appointment->length }} Minutes
										</span>
									</div>

									{{-- <div class="col">
										<span class="list-label">Appointment Status</span>
										<span class="list-text open_modal_page" data-title="Change Appointment Status" data-url="{{ route('open.modal-page', ['name'=>"change_admin_appointment_status", 'appointment_id'=>$appointment->id, 'auth_admin_id'=>$auth_admin->id]) }}">

											@if($appointment->status=="Pending")
											<span class="appointment-status badge badge-warning badge-pill hand">
												Pending
											</span>
											@elseif($appointment->status=="Confirmed")
											<span class="appointment-status badge badge-success badge-pill hand">
												Confirmed
											</span>
											@elseif($appointment->status=="Canceled")
											<span class="appointment-status badge badge-danger badge-pill hand">
												Canceled
											</span>
											@endif

										</span>

									</div> --}}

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

									<div class="col">
										<span class="list-label">Meeting URL</span>
										<span class="list-text">
											<a target="_blank" href="{{ $appointment->resource }}">{{ $appointment->resource }}</a>
											
										</span>
									</div>

								</div>

							</div>
						</div>
					</div>
				</div>
			</div>

			@if($super_admin)
			<div class="card-footer text-right">
    			<span class="badge badge-pill badge-danger hand btn-delete-appointment" data-id="{{ $appointment->id }}">
    				Delete Appointment
    			</span>
  			</div>
  			@endif
  			
		</section>

		@if($appointment->clients->isNotEmpty())
		<section class="card mb-2">
			<div class="card-header">
				Client list
			</div>
			<div class="card-body p-0">
				<div class="table-responsive">
						<table class="table table-hover">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th>Client</th>
									<th>Scheduled At</th>
									<th class="text-center">
										Client Status
									</th>
									<th class="text-center">
										Client's Decision
									</th>
									<th class="text-center">Emailed</th>
								</tr>
							</thead>
							<tbody>
								@foreach($appointment->clients as $key=>$client)
								<tr>
									<td class="text-center">{{ $key+1 }}</td>
									<td>
										<span class="d-block">
											{{ $client->name }}
										</span>
										<span class="badge badge-secondary badge-pill tooltips" title="Email Address">{{ $client->email_address }}</span>
									</td>
									<td>
										<img src="{{ flag_url($client->country->iso_3166_2) }}" class="rounded-circle tooltips" height="16" title="{{ $client->country->name }}">
										{{-- @php
										$country_timezone=countries_timezone($client->country->iso_3166_2);
										@endphp --}}
										{{ convert_tz($appointment->timezone, $client->timezone, $appointment->start_datetime)->format('d M Y') }}
									at {{ convert_tz($appointment->timezone, $client->timezone, $appointment->start_datetime)->format('g:i A') }} Local time.
									</td>
									<td class="text-center">
									@if($client->appointment_status=='Pending')
										<span class="badge badge-warning badge-pill hand open_modal_page" data-url="{{ route('open.modal-page', ['name'=>'change_admin_client_appointment_status', 'client_id'=>$client->id, 'api_token'=>$auth_admin->api_token]) }}" data-title="Change client appointment status">
											Pending
										</span>
									@elseif($client->appointment_status=="Confirmed")
										<span class="badge badge-success badge-pill hand open_modal_page" data-url="{{ route('open.modal-page', ['name'=>'change_admin_client_appointment_status', 'client_id'=>$client->id, 'api_token'=>$auth_admin->api_token]) }}" data-title="Change client appointment status">
											Confirmed
										</span>
									@elseif($client->appointment_status=="Canceled")
										<span class="badge badge-danger badge-pill hand open_modal_page" data-url="{{ route('open.modal-page', ['name'=>'change_admin_client_appointment_status', 'client_id'=>$client->id, 'api_token'=>$auth_admin->api_token]) }}" data-title="Change client appointment status">
											Canceled
										</span>
									@elseif($client->appointment_status=="No Show")
										<span class="badge badge-danger badge-pill hand open_modal_page" data-url="{{ route('open.modal-page', ['name'=>'change_admin_client_appointment_status', 'client_id'=>$client->id, 'api_token'=>$auth_admin->api_token]) }}" data-title="Change client appointment status">
											No Show
										</span>
									@elseif($client->appointment_status=="Rescheduled")
										<span class="badge badge-info badge-pill hand open_modal_page" data-url="{{ route('open.modal-page', ['name'=>'change_admin_client_appointment_status', 'client_id'=>$client->id, 'api_token'=>$auth_admin->api_token]) }}" data-title="Change client appointment status">
											Rescheduled
										</span>
									@endif
									</td>

									<td class="text-center">
									@if($client->client_status=='Pending')
										<span class="client-status badge badge-warning badge-pill">
											Pending
										</span>
									@elseif($client->client_status=="Confirmed")
										<span class="client-status badge badge-success badge-pill">
											Confirmed
										</span>
									@elseif($client->client_status=="Canceled")
										<span class="client-status badge badge-danger badge-pill">
											Canceled
										</span>
									@endif
									</td>

									<td class="text-center">
										<span class="badge badge-info badge-pill hand resend-email" data-client-id="{{ $client->id }}">
											<span class="email-counter">{{ $client->emailed }}</span> times
										</span>
									</td>
								</tr>
								@endforeach
							</tbody>
						</table>
					</div>
			</div>
		</section>
		@endif

		<div class="form-row">
			<div class="col">
				<section class="card mb-2">
					<div class="card-header">
						Email Log
					</div>
					<div class="card-body p-0">
						<div class="table-responsive">
								<table class="table table-hover table-sm">
									<thead>
										<tr>
											<th class="text-center">#</th>
											<th>Description</th>
											<th>Created At</th>
										</tr>
									</thead>
									<tbody>
									@forelse($email_logs as $key=>$row)
										<tr>
									    <td>{{ $key+1 }}</td>
									    <td>{{ $row->description }}</td>
									    <td>
									    	<span class="badge badge-pill badge-sams tooltips" @if($row->creator) title="By: {{ $row->creator->name }}" @endif>
									    	{{ dDate($row->created_at) }}
									    	</span>
									    </td>
									   </tr>
									@empty
										<tr>
											<td colspan="3" class="text-center">
												<strong>
													<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
													Found no email status log.
												</strong>
											</td>
										</tr>
									@endforelse
									</tbody>
								</table>
							</div>
					</div>
				</section>
			</div>
			<div class="col">
				<section class="card mb-2">
					<div class="card-header">
						Appointment Log
					</div>
					<div class="card-body p-0">
						<div class="table-responsive">
								<table class="table table-hover table-sm">
									<thead>
										<tr>
											<th class="text-center">#</th>
											<th>Description</th>
											<th>Created At</th>
										</tr>
									</thead>
									<tbody>
									@forelse($status_changed_logs as $key=>$row)
										<tr>
									    <td>{{ $key+1 }}</td>
									    <td>{{ $row->description }}</td>
									    <td>
									    	<span class="badge badge-pill badge-sams tooltips" @if($row->creator) title="By: {{ $row->creator->name }}" @endif>
									    	{{ dDate($row->created_at) }}
									    	</span>
									    </td>
									   </tr>
									@empty
										<tr>
											<td colspan="3" class="text-center">
												<strong>
													<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
													Found no appointment status log.
												</strong>
											</td>
										</tr>
									@endforelse
									</tbody>
								</table>
							</div>
					</div>
				</section>
			</div>
		</div>

	</div>
</div>
@endsection

@push('scripts')

{{-- <script src="{{ asset('assets/custom/select2/js/select2.full.min.js') }}"></script> --}}

<script src="{{ asset('assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>

@js('select2/dist/js/select2.min.js')

<script>
$(function(){

	$('.resend-email').on('click', function(){

		var self=$(this);

		var form_data={
			client_id: self.data('clientId'),
			api_token: "{{ $auth_admin->api_token }}"
		};

		var url="{{ route('api.v1.admin.post-ajax', ['name'=>'resend_appointment_client_email']) }}";

	    swal({
	      title: "To resend appointment notification email.",
	      text: "Press Yes to confirm or No to cancel.",
	      type: "warning",
	      showCancelButton: true,
	      confirmButtonClass: "btn-info",
	      confirmButtonText: "Yes",
	      cancelButtonText: "No",
	      closeOnConfirm: true,
	      closeOnCancel: true
	    }, function(isConfirm){

	      if(isConfirm){

	        $.post(url, form_data).done(function(res){

	        	pop_up_msg(res.msg, 'success', function(){
	        		window.location.reload();
	        	});	        	

	        }).fail(function(error){

	            pop_up_msg(err_msg(error), 'error');

	        });

	      }

	    });

	});

	$('.btn-delete-appointment').on('click', function(){

		var self=$(this);

		swal({
		  title: "Are you sure?",
		  text: "All data related to this appointment will be deleted. Press Yes to confirm or No to cancel.",
		  type: "warning",
		  showCancelButton: true,
		  confirmButtonClass: "btn-danger",
		  confirmButtonText: "Yes",
		  cancelButtonText: "No"
		},
		function(isConfirm){

		  if(isConfirm){

		  	var form_data={
		  		id: self.data('id'),
		  		api_token: "{{ auth_user('admin')->api_token }}"
		  	};

		  	$.post("{{ route('api.v1.admin.post-ajax', ['name'=>'delete_appointment']) }}", form_data, function(res){

		  		pop_up_msg(res.msg, 'success', function(){

		  			window.location.href="{{ route('admin.appointments') }}";

		  		});

		  	}).fail(function(err){

		  		pop_up_msg(res_msg(err), 'error');

		  	});
		    
		  }

		});

	});


}); //End of jquery
</script>
@endpush