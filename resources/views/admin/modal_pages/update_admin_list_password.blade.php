@extends('admin.modal_pages.base')

@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
	{{ csrf_field() }}
	<div class="box-white">
         <input type="hidden" name="admin_id" value="{{ $admin->id }}">

        <div class="form-row"> 
            <div class="form-group col">
                <label for="">New Password</label>
                <input type="password" name="new_password" required="" class="form-control form-control-sm"/>
            </div>
            <div class="form-group col">
                <label for="">Retype Password</label>
                <input type="password" name="confirm_password" required="" class="form-control form-control-sm"/>
            </div>
        </div>

	</div>

	<div class="row">
		<div class="col text-right">
	        <button type="button" class="btn btn-inline btn-secondary" data-dismiss="modal">
	            Cancel
	        </button>
            <button type="submit" class="btn btn-inline btn-primary btn-submit">    
                Update
            </button>
		</div>
	</div>

</form>

<script>
$(function(){ 
	$('#modal_page_footer').hide(); 
});
</script>
@endsection