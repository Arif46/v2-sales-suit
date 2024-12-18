@extends('admin.modal_pages.base')

@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
	{{ csrf_field() }}
	<div class="box-white">

        <input type="hidden" name="id" value="{{ $package_addon->id }}">
        
        <div class="form-row">

            <div class="col-md-4 form-group">
                <label class="form-label semibold" for="package_id">
                  Select Package Type
                    <span class="color-red">*</span>
                </label> 

                <select class="form-control form-control-sm" name="package_id" id="package_id">
                    <option value="" disabled="" selected="">Select Package</option>
                @foreach($packages as $key=>$value)
                    <option value="{{ $key }}" @if($package_addon->package_id==$key) selected="" @endif>{{ $value }}</option>
                @endforeach
                </select>
            </div>

            <div class="col-md-4 form-group">
                <label class="form-label semibold" for="unit_type">
                  Select Unit Type
                    <span class="color-red">*</span>
                </label> 

                <select class="form-control form-control-sm" name="unit_type" id="unit_type">
                    <option value="" disabled="" selected="">Select Unit Type</option>
                @foreach($unit_types as $key=>$value)
                    <option value="{{ $key }}" @if($package_addon->unit_type==$key) selected="" @endif>{{ $value }}</option>
                @endforeach
                </select>
            </div>

            <div class="col-md-4 form-group">
                <label class="form-label semibold" for="unit_quantity">
                    Unit Quantity
                    <span class="color-red">*</span>
                </label>
                <input type="text" class="form-control form-control-sm" id="unit_quantity" name="unit_quantity" placeholder="Unit Quantity" value="{{ $package_addon->unit_quantity }}" />
            </div>

        </div>

        <div class="form-row">

            <div class="col form-group">
                <label class="form-label semibold" for="feature_type">
                    Feature Type
                    <span class="color-red">*</span>
                </label> 

                <select class="form-control form-control-sm" name="feature_type" id="feature_type">
                    <option value="" disabled="" selected="">Select Feature Type</option>
                @foreach($feature_types as $key=>$value)
                    <option value="{{ $key }}" @if($package_addon->feature_type==$key) selected="" @endif>{{ $value }}</option>
                @endforeach
                </select>
            </div>

            <div class="col form-group">
                <label class="form-label semibold" for="feature_price">
                    Feature Price
                    <span class="color-red">*</span>
                </label>
                <input type="text" class="form-control form-control-sm" id="feature_price" name="feature_price" placeholder="Feature Price" value="{{ $package_addon->feature_price }}"/>
            </div>

        </div>

        <div class="form-row">

            <div class="col-md-4 form-group">
                <label class="form-label semibold" for="additional_user">
                    Additional User
                </label>
                <input type="text" class="form-control form-control-sm" id="additional_user" name="additional_user" placeholder="Additional User" value="{{ $package_addon->additional_user }}"/>
            </div>

            <div class="col-md-4 form-group">
                <label class="form-label semibold" for="additional_email">
                    Additional Email
                </label>
                <input type="text" class="form-control form-control-sm" id="additional_email" name="additional_email" placeholder="Additional Email" value="{{ $package_addon->additional_email }}"/>
            </div>

            <div class="col-md-4 form-group">
                <label class="form-label semibold" for="additional_storage">
                    Additional Storage (In GB)
                </label>
                <input type="text" class="form-control form-control-sm" id="additional_storage" name="additional_storage" placeholder="Additional Storage" value="{{ $package_addon->additional_storage }}"/>
            </div>

        </div>

	</div>

	<div class="row">
		<div class="col text-right">
	        <button type="button" class="btn btn-inline btn-secondary" data-dismiss="modal">
	            Cancel
	        </button>
            <button type="submit" class="btn btn-inline btn-primary btn-submit">    
                Save
            </button>
		</div>
	</div>

</form>

<script>
$(function(){

	$('#modal_page_footer').hide();

    $(".date").flatpickr({
        'dateFormat': 'd M Y'
    });

    $("#unit_quantity, #additional_user, #additional_email, #additional_storage").inputmask('numeric');

    $("#feature_price").inputmask('currency');

});
</script>
@endsection