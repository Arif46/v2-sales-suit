@extends('admin.modal_pages.base')

@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
	{{ csrf_field() }}
	<div class="box-white">
        <div class="form-row">
            <input type="hidden" name="company_id" value="{{ $company->id }}">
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
    $('#countries_table').DataTable();

    $(".date").flatpickr({
        'dateFormat': 'd M Y'
    });

});
</script>
@endsection