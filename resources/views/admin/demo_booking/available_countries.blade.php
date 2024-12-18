@extends('admin.layouts.admin')

@push('css-head')

<style>
	.control-panel .page-content {
		padding-right: 16px;
	}
</style>
@endpush

@section('content')
<div class="page-content">
	<div class="container-fluid">

  {{-- <header class="section-header">
      <div class="tbl">
          <div class="tbl-row">
              <div class="tbl-cell">
                  <h2>Admins</h2>
                  <div class="subtitle">All admins list</div>
              </div>
          </div>
      </div>
    </header> --}}

    <section class="card">
    	<div class="card-header">
    		Available Countries
    	</div>
    	<div class="card-body">

    		<form id="demo_booking_available_country_form" action="{{ url()->current() }}" method="POST">

    			{{ csrf_field() }}

	    		<div class="row">
	    			<div class="col-md-3 form-group">
	    				<label for="admin_id">Select Admin</label>
	    				<select class="form-control" name="admin_id" id="admin_id">
	    					<option value="" disabled="" selected="">Select Admin</option>
	    				@foreach($admins as $id=>$name)
	    					<option value="{{ $id }}">{{ $name }}</option>
	    				@endforeach
	    				</select>
	    			</div>
	    			<div class="col" id="demo_booking_included_and_excluded_countries"></div>
	    		</div>

    		</form>       		

    	</div>
    </section>

  </div><!--.container-fluid-->
</div><!--.page-content-->
@endsection

@push('scripts')

<script>
$(function(){

	$('#admin_id').on('change', function(){

		var url="{{ route('admin.sub-content', ['name'=>'demo_booking_included_and_excluded_countries']) }}";
		var admin_id=$(this).val();

		url=url+'?admin_id='+admin_id;

		fetch_sub_content(
			'#demo_booking_included_and_excluded_countries',
			url
		);

	});

	$('#demo_booking_available_country_form').on('submit', function(e){

		e.preventDefault();

		var self=$(this);

		ajax_form(self, function(){

		});

	});

});
</script>
@endpush

