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

<form id="assign_franchise_to_company" action="{{ route('api.v1.admin.post-ajax', ['name'=>'assign_franchise_to_company']) }}" method="POST">

	<input type="hidden" name="api_token" value="{{ $api_token }}" />
	<input type="hidden" name="company_id" value="{{ $company->id }}"/>

	<div class="box-white">

		<div class="form-row">

			<div class="col-8 form-group">
				<label for="user" class="list-label">
					Select Franchise To Assign
					<span class="color-red">*</span>
				</label>

				<select id="franchise" name="franchise" class="form-control form-control-sm select2">
					<option selected="" disabled="" value="">Choose One</option>
					@foreach($franchises as $row)
					<option value="{{$row->id}}" @if($company->franchise_id==$row->id) selected="selected" @endif>{{$row->name}}</option>
					@endforeach
				</select>

			</div>

			<div class="col form-group text-right">
				<div class="mt-3">
					<button type="submit" class="btn btn-sm btn-primary">Assign</button>
					<button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
				</div>
			</div>

		</div>

	</div>


	{{-- <div class="row mt-2">
		<div class="col text-right">
			<button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
			<button type="submit" class="btn btn-sm btn-primary">Save</button>
		</div>
	</div> --}}
	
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

	$('#assign_franchise_to_company').on('submit', function(ev){

		ev.preventDefault();

		ajax_form(this, function(){
			window.location.reload();
		});

	});

	$('.select2').select2({
	  //theme: "classic"
	});

});
</script>