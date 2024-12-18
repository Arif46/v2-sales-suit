@extends('admin.modal_pages.base')

@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
	{{ csrf_field() }}
	<div class="box-white">
                <div class="form-row">
                    <input type="hidden" name="company_id" value="{{ $company_id }}">
                    <div class="col-lg-6 input_form">
                        <fieldset class="form-group">
                            <label class="custom-form-label" for="name">
                                Full Name
                                <span class="color-red">*</span>
                            </label>
                            <input type="text" class="form-control required" name="name" placeholder="Name" required="">
                        </fieldset>
                        
                        <fieldset class="form-group">
                            <label class="custom-form-label" for="password">
                                Password
                                <span class="color-red">*</span>
                            </label>
                            <input type="password" class="form-control required" name="password" placeholder="Password" id="password" required="">
                        </fieldset>
                    </div>
                    <div class="col-lg-6 col-md-6 input_form">
                        <fieldset class="form-group">
                            <label class="custom-form-label" for="email">
                                Email
                                <span class="color-red">*</span>
                            </label>
                            <input type="email" class="form-control required" name="email" placeholder="Email" required="">
                        </fieldset>
                        <fieldset class="form-group">
                            <label class="custom-form-label" for="password_confirmation">
                                Confirm Password
                                <span class="color-red">*</span>
                                <span class="light">
                                    <i class="fa fa-lightbulb-o" aria-hidden="true"></i>
                                </span>
                            </label>
                            <input type="password" class="form-control required" name="password_confirmation" placeholder="Confirm Password" id="password_confirmation" required="">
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

<script>
$(function(){

	$('#modal_page_footer').hide();
    $('#countries_table').DataTable();

});
</script>
@endsection