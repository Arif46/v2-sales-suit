<style>
.list-label{
	display: block;
	font-size: 12px;
	color: lightslategray;
	font-weight: 400;
	font-family: 'Proxima Nova', sans-serif;
}

.list-text{
	font-size: 12px;
	color: black;
	font-weight: 400;
	font-family: 'Proxima Nova', sans-serif;
}
</style>

<form id="add_sales_admin_appointment" action="{{ route('api.v1.admin.post-ajax', ['name'=>'add_sales_admin_appointment']) }}" method="POST">

	<input type="hidden" name="api_token" value="{{ $auth_admin->api_token }}" /> 
	<input type="hidden" name="sales_suite_id" value="{{ $sales_agency->id}}">

	<div class="box-white">

		<div class="form-row">

			<div class="col form-group">
				<label for="user" class="list-label">
					Service
					<span class="color-red">*</span>
				</label>

				<select id="service" name="service" class="form-control form-control-sm">
					<option selected="" disabled="" value="">Choose One</option>
					@foreach($services as $row)
					<option value="{{$row->id}}">{{$row->name}}</option>
					@endforeach
				</select>

			</div>

			<div class="col form-group">
				<label for="user" class="list-label">
					Assigned to
					<span class="color-red">*</span>
				</label>

				<select id="user" name="user" class="form-control form-control-sm">
					<option selected="" disabled="" value="">Choose One</option>
					@foreach($admins as $row)
					<option value="{{$row->id}}">{{$row->name}}</option>
					@endforeach
				</select>

			</div>

		</div>

		<div class="form-row">

			<div class="col-md-3 form-group">
				<label for="date" class="list-label">
					Date
					<span class="color-red">*</span>
				</label>

				<input id="date" name="date" class="form-control form-control-sm" placeholder="Select date" />

			</div>

			<div class="col form-group">

				<label for="" class="list-label">
					Start Time
					<span class="color-red">*</span>
					<small>(Select Hour:Minute AM/PM under {{ $timezone }} timezone)</small>
				</label>

				<div class="form-row">

					<div class="col">
						<select class="form-control form-control-sm" id="hour" name="hour">
							<option value="" disabled="" selected="">Hour</option>
						@foreach($hours as $hour)
							<option value="{{ $hour }}">{{ $hour }}</option>
						@endforeach
						</select>
					</div>

					<div class="col">
						<select class="form-control form-control-sm" id="minute" name="minute">
							<option value="" disabled="" selected="">Minute</option>
						@foreach($minutes as $minute)
							<option value="{{ $minute }}">{{ $minute }}</option>
						@endforeach
						</select>
					</div>

					<div class="col">
						<select class="form-control form-control-sm" id="am_pm" name="am_pm">
							<option value="" disabled="" selected="">AM/PM</option>
						@foreach($am_pm as $value)
							<option value="{{ $value }}">{{ $value }}</option>
						@endforeach
						</select>
					</div>

				</div>
			</div>

			{{-- <div class="col form-group">
				<label for="start_time" class="list-label">
					Start Time
					<span class="color-red">*</span>
				</label>

				<input id="start_time" name="start_time" class="form-control form-control-sm" required="" value="{{ fDate($appointment->start_datetime, 'g:i A') }}" placeholder="Select start time" />

			</div> --}}

			<div class="col-md-3 form-group">
				<label class="list-label">
					Length
					<span class="color-red">*</span>
				</label>
				<select id="length" name="length" class="form-control form-control-sm">
					<option disabled="" selected="" value="">Choose One...</option>
					@foreach($length as $row)
					<option value="{{ $row }}">{{ $row }} minutes</option>
					@endforeach
				</select>
			</div>

			{{-- <div class="col form-group">
				<label for="user" class="list-label">
					Type
					<span class="color-red">*</span>
				</label>
				<select id="type" name="type" class="form-control form-control-sm" required="">
					<option value="Inbound">Inbound</option>
					<option value="Outbound">Outbound</option>
				</select>
			</div> --}}

		</div>

		<div class="form-row">
			<div class="col form-group">
				<label class="list-label">
					<span id="type_detail">
						Meeting URL/Place
						<span class="color-red">*</span>

						<small>i.e. https://meet.google.com/qbb-turw-twc</small>
					</span>

				</label>
				<input type="text" class="form-control form-control-sm" name="resource" placeholder="Meeting link URL"/>
			</div>

		</div>

		<div class="form-row">

			<div class="col form-group">

				<label class="list-label" for="summary">Summary</label>
				<textarea name="summary" id="summary" rows="2" class="form-control" placeholder="(Optional)"></textarea>

			</div>
			
		</div> 

	<div class="row mt-2">
		<div class="col text-right">
			<button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
			<button type="submit" class="btn btn-sm btn-primary">Save <i class="fa fa-refresh fa-spin d-none" aria-hidden="true"></i></button>
		</div>
	</div>
	
</form>
 

<script>
$(function(){

	$('#date').flatpickr({
		dateFormat: 'd M Y',
		minDate: "today"
	});

	$('#start_time').flatpickr({
		enableTime: true,
		noCalendar: true,
		dateFormat: 'G:i K'
	});

	$('#modal_page_footer').hide();

	$('#add_sales_admin_appointment').on('submit', function(ev){

		ev.preventDefault();
		$('.fa-spin').removeClass('d-none'); 

		ajax_form(this, function(){
			window.location.reload();
		});

	});

	 
 

});
</script>