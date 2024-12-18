@extends('admin.modal_pages.base')
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
	{{ csrf_field() }}
	<div class="box-white">
        <div class="form-row">
            <input type="hidden" name="id" value="{{ $agreement->id }}">
            <div class="col-lg-6 input_form">
                <fieldset class="form-group">
                     <label class="form-label semibold" for="start_date">
                      Start Date
                        <span class="color-red">*</span>
                    </label> 
                    <input type="text" class="form-control start_date" id="start_date" name="start_date"  required="" autocomplete="off" value="{{ fDate($agreement->start_date, 'd M Y') }}">
                </fieldset> 
            </div>
            <div class="col-lg-6 input_form">
                <fieldset class="form-group">
                     <label class="form-label semibold" for="end_date">
                      End Date
                        <span class="color-red">*</span>
                    </label> 
                    <input type="text" class="form-control end_date" id="end_date" name="end_date"  required="" autocomplete="off"  value="{{ fDate($agreement->end_date, 'd M Y') }}">
                </fieldset> 
            </div> 
            <div class="col-lg-6 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="tier">
                        Tier
                        <span class="color-red">*</span>
                    </label>
                    <select class="form-control select" name="tier" required="">
                        <option disabled="" selected="" value="">Choose One..</option>
                        <option value="tier1" @if($agreement->tier =='tier1') selected @endif>Tier 1</option>
                        <option value="tier2" @if($agreement->tier =='tier2') selected @endif>Tier 2</option>
                        <option value="tier3" @if($agreement->tier =='tier3') selected @endif>Tier 3</option>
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
                        <option value="{{$row->name}}" @if(in_array($row->name, json_decode($agreement->territory,true))) selected @endif>{{$row->name}}</option>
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
    $('#countries_table').DataTable();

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