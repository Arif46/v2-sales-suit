@extends('admin.sub_contents.base')

@section('main')

<form id="add_edit_demo_booking_appointment" action="{{ route('admin.ajax-post', ['name'=>'add_edit_demo_booking_appointment']) }}" method="POST">

	{{ csrf_field() }}

	<input type="hidden" name="id" value="{{ $appointment->id }}"/>
	<input type="hidden" name="demo_booking_id" value="{{ $demo_booking->id }}"/>
	<input name="type" type="hidden" value="Outbound"/>

	<div class="form-row">
		<div class="col">
		@if($appointment->id)
		<p>Edit demo booking appointment</p>
		@else
		<p>Create demo booking appointment</p>
		@endif
		</div>
	</div>

{{-- <div class="form-row">
	<div class="col form-group">

		<label class="list-label" for="preference">Preference</label>
		<textarea name="preference" id="preference" rows="2" class="form-control" placeholder="(Optional)">{{ $appointment->preference }}</textarea>

	</div>
</div> --}}

<div class="form-row">

	<div class="col-md-4 form-group">
		<label for="user" class="list-label">
			Assigned to
    	<span class="color-red">*</span>
    </label>

    <select id="user" name="user" class="form-control form-control-sm" required="">
        <option selected="" disabled="" value="">Choose One</option>
        @foreach($admins as $row)
        <option value="{{$row->id}}" @if($appointment->assigned_to==$row->id) selected="selected" @elseif($admin && $admin->id==$row->id) selected="selected"  @endif>{{$row->name}}</option>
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

    <input id="date" name="date" class="form-control form-control-sm" required="" readonly="" value="{{ fDate($demo_booking->booking_date_time, 'd M Y') }}"/>

	</div>

	<div class="col form-group">
		<label for="start_time" class="list-label">
			Start Time
    	<span class="color-red">*</span>
    </label>

    <input id="start_time" name="start_time" class="form-control form-control-sm" required="" readonly="" value="{{ utc_to_local($admin_timezone, $demo_booking->booking_date_time, 'g:i A')  }}"/>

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

  {{-- <div class="col form-group">
      <label for="user" class="list-label">
          Type
          <span class="color-red">*</span>
      </label>
      <select id="type" name="type" class="form-control form-control-sm" required="">
          <option value="Inbound">Inbound</option>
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
	    <input type="text" class="form-control form-control-sm" name="resource" required="" placeholder="Meeting link URL" value="{{ $appointment->resource }}" />
	</div>

	{{-- <div class="col form-group" style="margin-top: 22px;">
		<div class="pretty p-switch p-fill">
			<input type="checkbox" name="auto_email" value="1" @if($appointment->auto_email) checked="checked" @endif/>
				<div class="state p-success">
					<label>
						<span class="list-label">Auto Email</span>
					</label>
        </div>
    </div>		
	</div> --}}

</div>

<div class="form-row">
	<div class="col text-right">
		<button type="button" class="btn btn-secondary btn-sm btn-cancel">
			Cancel
		</button>
		<button type="submit" class="btn btn-primary btn-sm btn-submit">
			Save
		</button>
	</div>
</div>
</form>

<script>
$(function(){

	$('.btn-cancel').on('click', function(){

		$('#btn-create-appointment').closest('.row').show();
		$('.delete-button-row').show();

		$('#demo_booking_appointment_placeholder').empty();

		var url="{{ route('admin.sub-content', ['name'=>'demo_booking_appointment_details', 'booking_id'=>$demo_booking->id]) }}";

		fetch_sub_content(
			'#demo_booking_appointment_placeholder',
			url
		);

	});

	$('#add_edit_demo_booking_appointment').on('submit', function(ev){

		ev.preventDefault();
		var form=this;
		ajax_form(form, function(){

			/*$('#btn-create-appointment').closest('.row').show();
			$('#demo_booking_appointment_placeholder').empty();

			var url="{{ route('admin.sub-content', ['name'=>'demo_booking_appointment_details', 'booking_id'=>$demo_booking->id]) }}";

			fetch_sub_content(
				'#demo_booking_appointment_placeholder',
				url
			);*/

			window.location.reload();

		});

	});

});
</script>
@endsection