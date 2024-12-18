<style>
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
</style>

<form id="add_edit_admin_appointment" action="{{ route('api.v1.admin.post-ajax', ['name'=>'add_edit_admin_appointment']) }}" method="POST">

	<input type="hidden" name="api_token" value="{{ $auth_admin->api_token }}" />
	<input type="hidden" name="id" value="{{ $appointment->id }}"/>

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
					<option value="{{$row->id}}" @if($appointment->service_id==$row->id) selected="selected" @endif>{{$row->name}}</option>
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
					<option value="{{$row->id}}" @if($appointment->assigned_to==$row->id) selected="selected" @elseif($auth_admin && $auth_admin->id==$row->id) selected="selected"  @endif>{{$row->name}}</option>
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

				<input id="date" name="date" class="form-control form-control-sm"  value="{{ fDate($appointment->start_datetime, 'd M Y') }}" placeholder="Select date" />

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
							<option value="{{ $hour }}" @if(fDate($appointment->start_datetime, 'g')==$hour) selected="selected" @endif>{{ $hour }}</option>
						@endforeach
						</select>
					</div>

					<div class="col">
						<select class="form-control form-control-sm" id="minute" name="minute">
							<option value="" disabled="" selected="">Minute</option>
						@foreach($minutes as $minute)
							<option value="{{ $minute }}" @if(fDate($appointment->start_datetime, 'i')==$minute) selected="selected" @endif>{{ $minute }}</option>
						@endforeach
						</select>
					</div>

					<div class="col">
						<select class="form-control form-control-sm" id="am_pm" name="am_pm">
							<option value="" disabled="" selected="">AM/PM</option>
						@foreach($am_pm as $value)
							<option value="{{ $value }}" @if(fDate($appointment->start_datetime, 'A')==$value) selected="selected" @endif>{{ $value }}</option>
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
					<option value="{{ $row }}" @if($appointment->length==$row) selected="selected" @endif>{{ $row }} minutes</option>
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
						Meeting URL
						<span class="color-red">*</span>

						<small>i.e. https://meet.google.com/qbb-turw-twc</small>
					</span>

				</label>
				<input type="text" class="form-control form-control-sm" name="resource" placeholder="Meeting link URL" value="{{ $appointment->resource }}" />
			</div>

		</div>

		<div class="form-row">

			<div class="col form-group">

				<label class="list-label" for="summary">Summary</label>
				<textarea name="summary" id="summary" rows="2" class="form-control" placeholder="(Optional)">{{ $appointment->summary }}</textarea>

			</div>
			
		</div>

		<div class="form-row">
			<div class="col">
				<div class="table-responsive">
					<table class="table table-sm table-hover table-bordered">
						<thead>
							<tr>
								<th>Name</th>
								<th>Email</th>
								<th>Country</th>
								<th width="25px" class="text-right">
									<button type="button" id="btn-add-client" class="btn btn-info btn-block btn-sm" title="Add Client">
										<i class="fa fa-plus" aria-hidden="true"></i>
									</button>
								</th>
							</tr>
						</thead>
						<tbody id="clients-placeholder">
						@if($appointment->clients->isNotEmpty())
						@foreach($appointment->clients as $key=>$client)
							<tr class="form-tr">
								<td>

									<input type="hidden" name="clients[{{ $key }}][id]" value="{{ $client->id }}"/>

									<input type="text" class="form-control form-control-sm" placeholder="Client Name" name="clients[{{ $key }}][name]" value="{{ $client->name }}" />

								</td>
								<td>
									<input type="text" class="form-control form-control-sm" placeholder="Email" name="clients[{{ $key }}][email]"  value="{{ $client->email_address }}"/>
								</td>
								<td>
									<select name="clients[{{ $key }}][country_id]" class="form-control form-control-sm select2">
										<option disabled="" selected="" value="">Choose One...</option>
										@foreach($countries as $id=>$name)
										<option value="{{ $id }}" @if($client->country_id==$id) selected="selected" @endif>{{ $name }}</option>
										@endforeach
									</select>
								</td>
								<td>
									<button type="button" class="btn btn-danger btn-block btn-sm btn-remove-client" title="Remove Client">
										<i class="fa fa-times" aria-hidden="true"></i>
									</button>
								</td>
							</tr>
						@endforeach
						@else
							<tr class="empty-form-tr">
								<td class="text-center" colspan="4">
									<strong>
									<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
									Client list is empty
									</strong>
								</td>
							</tr>
						@endif
						</tbody>
					</table>
				</div>
			</div>
		</div>

	</div>


	<div class="row mt-2">
		<div class="col text-right">
			<button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
			<button type="submit" class="btn btn-sm btn-primary">Save</button>
		</div>
	</div>
	
</form>

<table class="d-none">
	<tbody id="client-form-row">
		<tr class="form-tr">
			<td>
				<input type="text" class="form-control form-control-sm" placeholder="Client Name" name="name" />
			</td>
			<td>
				<input type="text" class="form-control form-control-sm" placeholder="Email" name="email" />
			</td>
			<td>
				<select name="country_id" class="form-control form-control-sm select2">
					<option disabled="" selected="" value="">Choose One...</option>
					@foreach($countries as $id=>$name)
					<option value="{{ $id }}">{{ $name }}</option>
					@endforeach
				</select>
			</td>
			<td>
				<button type="button" class="btn btn-danger btn-block btn-sm btn-remove-client" title="Remove Client">
					<i class="fa fa-times" aria-hidden="true"></i>
				</button>
			</td>
		</tr>
	</tbody>
	<tbody id="empty-client-form-row">
		<tr class="empty-form-tr">
			<td class="text-center" colspan="4">
				<strong>
				<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
				Client list is empty
				</strong>
			</td>
		</tr>
	</tbody>
</table>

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

	$('#add_edit_admin_appointment').on('submit', function(ev){

		ev.preventDefault();

		ajax_form(this, function(){
			window.location.reload();
		});

	});

	$('#clients-placeholder .select2').select2({
	  theme: "classic"
	});

	var index=$('#clients-placeholder').find('.form-tr').length;

	$('#btn-add-client').on('click', function(){

		$('#clients-placeholder').find('.empty-form-tr').remove();

		var row=$('#client-form-row').html();
		row=$(row);

		row.find("input[name='name']").attr('name', 'clients['+index+'][name]');
		row.find("input[name='email']").attr('name', 'clients['+index+'][email]');
		
		row.find("select[name='country_id']").attr(
			'name', 'clients['+index+'][country_id]'
		);

		$('#clients-placeholder').append(row.clone());

		$('#clients-placeholder').find('.select2').select2({
		  theme: "classic"
		});

		index++;

	});

	$('#clients-placeholder').on('click', '.btn-remove-client', function(){

		var self=$(this);
		self.closest('.form-tr').remove();

		var row_index=$('#clients-placeholder').find('.form-tr').length;

		if(!row_index){

			var row=$('#empty-client-form-row').html();
			$('#clients-placeholder').html(row);

		}

	});

});
</script>