@extends('admin.layouts.admin')

@push('css-head')

<link rel="stylesheet" href="{{ asset('assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">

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

	.box-white{
		background-color: #fff;
		padding: 10px;
		border-radius: 5px;
	}

</style>
@endpush

@section('content')
<div class="page-content">
	<div class="container-fluid">

		<section class="card">
			<div class="card-header">
				{{ $demo_booking->first_name }} {{ $demo_booking->last_name }} ({{ $demo_booking->company_name }})
			</div>
			<div class="card-body">
				<div class="row">
					{{-- First column for booking details --}}
					<div class="col-md-4">
						<div class="form-row">
							<div class="col-md-5">
								<span class="list-label">First Name</span>
								<span class="list-text">{{ $demo_booking->first_name }}</span>
							</div>
							<div class="col">
								<span class="list-label">Last Name</span>
								<span class="list-text">{{ $demo_booking->last_name }}</span>
							</div>
						</div>
						<div class="form-row mt-2">
							<div class="col">
								<span class="list-label">Company Name</span>
								<span class="list-text">{{ $demo_booking->company_name }}</span>
							</div>
						</div>

						<div class="form-row mt-2">

							<div class="col-md-5">
								<span class="list-label">Email</span>
								<span class="list-text">{{ $demo_booking->email }}</span>
							</div>

							<div class="col">
								<span class="list-label">Phone</span>
								<span class="list-text">
									@if(cn($demo_booking, 'phone_country.calling_code', NULL))
									+{{ $demo_booking->phone_country->calling_code }}
									@endif
									{{ $demo_booking->phone }}
								</span>
							</div>

						</div>

						<div class="form-row mt-2">

							<div class="col">
								<span class="list-label">Booking Country</span>
								<span class="list-text">
									<img src="{{ flag_url($demo_booking->country->iso_3166_2) }}" class="rounded-circle tooltips" height="16" title="{{ $demo_booking->country->name }}">
									{{ $demo_booking->country->name }}
								</span>
							</div>
							
						</div>

						<div class="form-row mt-2">
							<div class="col">
								<span class="list-label">Booking Time</span>
								<span class="list-text">
									<div>
										<img src="{{ $auth_admin->avatar?tmp_aws_media($auth_admin->avatar):default_avatar() }}" class="rounded-circle tooltips" height="16" title="{{ $auth_admin->name }}"/>
										<span class="tooltips hand" title="Admin Local Time">
											{{ convert_tz('UTC', $admin_timezone, $demo_booking->booking_date_time)->format('d M Y') }}
											at {{ convert_tz('UTC', $admin_timezone, $demo_booking->booking_date_time)->format('g:i A') }}
										</span>
									</div>

									<div class="mt-1">
									@if($booking_from_country)
									<img src="{{ flag_url($booking_from_country->iso_3166_2) }}" class="rounded-circle tooltips" height="16" title="{{ $booking_from_country->name }}">
									@endif
									<strong>
									{{ $carbon->parse($demo_booking->booking_date_time_local)->format('d M Y') }}
									at {{ $carbon->parse($demo_booking->booking_date_time_local)->format('g:i A') }} Client's local time
									</strong>
									</div>
								</span>
							</div>
						</div>

						<div class="form-row mt-2">
							<div class="col">
								<span class="list-label">Status</span>
								<span class="list-text">
										@if($demo_booking->status=="pending")
										<span class="badge badge-warning badge-pill">
											Pending
										</span>
										@elseif($demo_booking->status=="confirmed")
										<span class="badge badge-success badge-pill">
											Confirmed
										</span>
										@elseif($demo_booking->status=="declined")
										<span class="badge badge-danger badge-pill">
											Declined
										</span>
										@endif
								</span>
							</div>
						</div>

					</div>
					{{-- Second column for appointment details --}}
					<div class="col">
						<div class="row">
							<div class="col">
								<h3 id="btn-create-appointment" class="badge badge-success badge-pill hand">
									Create / Edit Appointment
								</h3>
							</div>
						</div>
						<div class="row">
							<div class="col">
								<div id="demo_booking_appointment_placeholder"></div>
							</div>
						</div>
					</div>
				</div>

				@if($super_admin)
				<div class="row delete-button-row">
					<div class="col text-right">
						<span class="badge badge-pill badge-danger hand btn-delete-demo-booking" data-id="{{ $demo_booking->id }}">
							Delete Demo Booking
						</span>
					</div>
				</div>
				@endif

			</div>
		</section>
	</div>
</div>
@endsection

@push('scripts')

<script src="{{ asset('assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>

<script>
$(function(){

	var url="{{ route('admin.sub-content', ['name'=>'demo_booking_appointment_details', 'booking_id'=>$demo_booking->id]) }}";

	fetch_sub_content(
		'#demo_booking_appointment_placeholder',
		url
	);

	$('#btn-create-appointment').on('click', function(){

		var self=$(this);

		self.closest('.row').hide();
		$('.delete-button-row').hide();

		$('#demo_booking_appointment_placeholder').empty();

		var url="{{ route('admin.sub-content', ['name'=>'demo_booking_appointment_form', 'booking_id'=>$demo_booking->id]) }}";

		fetch_sub_content(
			'#demo_booking_appointment_placeholder',
			url
		);

	});

	$('.btn-delete-demo-booking').on('click', function(){

		var self=$(this);

		swal({
		  title: "Are you sure?",
		  text: "All data related to this demo booking will be deleted. Press Yes to confirm or No to cancel.",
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

		  	$.post("{{ route('api.v1.admin.post-ajax', ['name'=>'delete_demo_booking']) }}", form_data, function(res){

		  		pop_up_msg(res.msg, 'success', function(){

		  			window.location.href="{{ route('admin.demo-booking.list') }}";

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