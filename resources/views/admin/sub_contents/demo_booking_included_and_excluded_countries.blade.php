@extends('admin.sub_contents.base')

@section('main')

<div class="form-row">
	<div class="form-group col-md-4">

		<label class="mb-2" for="">Include Or Exclude Countries</label>

		<div class="pretty p-default p-curve">
			<input type="radio" name="is_included" value="1" @if(isset($is_included) && $is_included) checked="checked" @endif/>
			<div class="state p-success-o">
				<label>Include</label>
			</div>
		</div>

		<div class="pretty p-default p-curve">
			<input type="radio" name="is_included" value="0" @if(isset($is_included) && !$is_included) checked="checked" @endif/>
			<div class="state p-danger-o">
				<label>Exclude</label>
			</div>
		</div>

	</div>

	<div class="form-group col-md-6">
		<label for="countries">
			Select Countries
		</label>
		<select name="countries[]" id="countries" multiple="">
		@foreach($countries as $id=>$name)
			<option value="{{ $id }}" @if($demo_booking_available_countries->contains($id)) selected="selected" @endif>{{ $name }}</option>
		@endforeach
		</select>
	</div>

	<div class="form-group col-md-1">
		<button id="btn_reset" type="button" class="btn btn-info btn-block btn-sm mt-4">Reset</button>	
	</div>

	<div class="form-group col-md-1">
		<button type="submit" class="btn btn-primary btn-block btn-sm mt-4">Save</button>	
	</div>

</div>

<script>
$(function(){

	$('#countries').select2();

	$('#btn_reset').on('click', function(){

		var url="{{ route('admin.sub-content', ['name'=>'demo_booking_included_and_excluded_countries']) }}";
		var admin_id=$('#admin_id').val();

		url=url+'?admin_id='+admin_id;

		fetch_sub_content(
			'#demo_booking_included_and_excluded_countries',
			url
		);

	});

});
</script>
@endsection