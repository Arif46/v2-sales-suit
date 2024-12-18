@extends('admin.modal_pages.base')
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
	{{ csrf_field() }}
	<div class="box-white">
        <div class="form-row">
            <input type="hidden" name="company_id" value="{{ $company_id }}">
            <div class="col-lg-6 input_form">
                <fieldset class="form-group">
                     <label class="form-label semibold" for="start_date">
                      Start Date
                        <span class="color-red">*</span>
                    </label> 
                    <input type="text" class="form-control start_date" id="start_date" name="start_date"  required="" autocomplete="off">
                </fieldset> 
            </div>
            <div class="col-lg-6 input_form">
                <fieldset class="form-group">
                     <label class="form-label semibold" for="end_date">
                      End Date
                        <span class="color-red">*</span>
                    </label> 
                    <input type="text" class="form-control end_date" id="end_date" name="end_date"  required="" autocomplete="off">
                </fieldset> 
            </div> 
            <div class="col-lg-6 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="tier">
                        Tier
                        <span class="color-red">*</span>
                    </label>
                    <select class="form-control select" name="tier" id="tier">
                        <option disabled="" selected="" value="">Choose One..</option>
                        <option value="tier1">Tier 1</option>
                        <option value="tier2">Tier 2</option>
                        <option value="tier3">Tier 3</option>
                    </select>
                </fieldset>
            </div>
            <div class="col-lg-6 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="file">
                        File
                    </label>
                    <input type="file" class="form-control" id="file" name="file">
                </fieldset>
            </div>
            <div class="col-lg-12 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="territory">
                        Territory
                    </label>
                    <select name="territory[]" id="territory" class="form-control select2" multiple="">
                        @foreach($countries as $row)
                        <option value="{{$row->name}}">{{$row->name}}</option>
                        @endforeach
                    </select>
                </fieldset>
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
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>
<script>
$(function(){
    $('.select2').select2();
	$('#modal_page_footer').hide();

    var end_date=$(".end_date").flatpickr({
        dateFormat:"d M Y"
    });

    $(".start_date").flatpickr({
        dateFormat:"d M Y",
        onChange: function(selectedDates, dateStr, instance){

            end_date.config.minDate=dateStr;

        }
    });

});
</script>
@endsection