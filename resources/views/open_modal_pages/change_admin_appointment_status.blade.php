<form id="change_admin_appointment_status" action="{{ route('api.v1.admin.post-ajax', ['name'=>'change_admin_appointment_status']) }}" method="POST">

	<input type="hidden" name="api_token" value="{{ $auth_admin->api_token }}" />
	<input type="hidden" name="id" value="{{ $appointment->id }}"/>

	<div class="box-white">

		<div class="form-row">
			<div class="col">

				<div class="pretty p-default p-curve">
		        	<input type="radio" name="appointment_status" value="Pending" @if($appointment->status=='Pending') checked="checked" @endif/>
	        		<div class="state p-warning-o">
	            		<label>Pending</label>
	        		</div>
		    	</div>

		    	<div class="pretty p-default p-curve">
			        <input type="radio" name="appointment_status" value="Confirmed" @if($appointment->status=='Confirmed') checked="checked" @endif/>
			        <div class="state p-success-o">
			            <label>Confirmed</label>
			        </div>
			    </div>

			    {{-- <div class="pretty p-default p-curve">
			        <input type="radio" name="appointment_status" value="Attended" @if($appointment->status=='Attended') checked="checked" @endif/>
			        <div class="state p-success-o">
			            <label>Attended</label>
			        </div>
			    </div> --}}

			    {{-- <div class="pretty p-default p-curve">
			        <input type="radio" name="appointment_status" value="No Show"  @if($appointment->status=='No Show') checked="checked" @endif/>
			        <div class="state p-danger-o">
			            <label>No Show</label>
			        </div>
			    </div> --}}

			    {{-- <div class="pretty p-default p-curve">
			        <input type="radio" name="appointment_status" value="Declined" @if($appointment->status=='Declined') checked="checked" @endif/>
			        <div class="state p-danger-o">
			            <label>Declined</label>
			        </div>
			    </div> --}}

			    <div class="pretty p-default p-curve">
			        <input type="radio" name="appointment_status" value="Canceled" @if($appointment->status=='Canceled') checked="checked" @endif/>
			        <div class="state p-danger-o">
			            <label>Canceled</label>
			        </div>
			    </div>

			    <div class="pretty p-default p-curve">
			        <input type="radio" name="appointment_status" value="Rescheduled"/>
			        <div class="state p-info-o">
			            <label>Rescheduled</label>
			        </div>
			    </div>
			</div>
		</div>

	</div>

	<div id="rescheduled_form" class="box-white mt-2" style="display: none;">

		<div class="form-row">

			<div class="col-md-4 form-group">
				<label for="user" class="list-label">
					Assigned to
		    	<span class="color-red">*</span>
		    </label>

		    <select id="user" name="user" class="form-control form-control-sm" required="">
		        <option selected="" disabled="" value="">Choose One</option>
		        @foreach($admins as $row)
		        <option value="{{$row->id}}" @if($appointment->assigned_to==$row->id) selected="selected" @elseif($auth_admin && $auth_admin->id==$row->id) selected="selected"  @endif>{{$row->name}}</option>
		        @endforeach
		    </select>

			</div>

		</div>

		<div class="form-row">

			<div class="col form-group">
				<label for="date" class="list-label">
					Date
		    	<span class="color-red">*</span>
		    </label>

		    <input id="date" name="date" class="form-control form-control-sm" required="" value="{{ fDate($appointment->start_datetime, 'd M Y') }}"/>

			</div>

			<div class="col form-group">
				<label for="start_time" class="list-label">
					Start Time
		    	<span class="color-red">*</span>
		    </label>

		    <input id="start_time" name="start_time" class="form-control form-control-sm" required="" value="{{ fDate($appointment->start_datetime, 'g:i A') }}"/>

			</div>

			<div class="col form-group">
			 <label class="list-label">
			      Length
			      <span class="color-red">*</span>
			  </label>
			  <select id="length" name="length" class="form-control form-control-sm" required="">
			      <option disabled="" selected="" value="">Choose One...</option>
			      @foreach($length as $row)
			      <option value="{{ $row }}" @if($appointment->length==$row) selected="selected" @endif>{{ $row }} minutes</option>
			      @endforeach
			  </select>
			</div>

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
			    <input type="text" class="form-control form-control-sm" name="resource" required="" placeholder="Meeting link URL" value="{{ $appointment->resource }}" />
			</div>

		</div>

	</div>

	<div class="row">
		<div class="col text-right">
	        <button type="button" class="btn btn-inline btn-sm btn-secondary" data-dismiss="modal">
	            Cancel
	        </button>
            <button type="submit" class="btn btn-inline btn-sm btn-primary btn-submit mr-0">    
                Save
            </button>
		</div>
	</div>

</form>

<script>
$(function(){

	$('#modal_page_footer').hide();

	$("input[name='appointment_status']").on('change', function(){

		var self=$(this);

		var status=self.val();

		if(status=='Rescheduled') $('#rescheduled_form').show();
		else $('#rescheduled_form').hide();

	});

	$('#date').flatpickr({
		dateFormat: 'd M Y',
		minDate: "today"
	});

	$('#start_time').flatpickr({
		enableTime: true,
		noCalendar: true,
		dateFormat: 'G:i K'
	});

	$('#change_admin_appointment_status').on('submit', function(ev){

		ev.preventDefault();

		ajax_form(this, function(){
			window.location.reload();
		});

	});

});
</script>