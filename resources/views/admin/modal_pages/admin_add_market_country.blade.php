@extends('admin.modal_pages.base')

@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
	{{ csrf_field() }}
	<input type="hidden" name="company_id" value="{{ $company->id }}">
	<div class="box-white mb-2">

        <div class="table-responsive">
            <table id="countries_table" class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th>Country Name</th>
                        <th class="text-center" width="10%">Add</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($countries as $key=>$row)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>
                            <img src="{{ flag_url($row->iso_3166_2) }}" height="24" class="rounded-circle" onerror="this.src='{{ no_img() }}'">
                            {{ $row->name }}
                        </td>
                        <td>
                            <small class="pretty p-switch p-fill">
                                <input type="checkbox" name="country_ids[]" value="{{ $row->id }}" @if(in_array($row->id, $market_country_ids)) checked @endif/>
                                <div class="state p-success">
                                    <label></label>
                                </div>
                            </small>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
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