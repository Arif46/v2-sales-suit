@extends('admin.modal_pages.base') 
@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
    {{ csrf_field() }}
    <input type="hidden" name="invoice_id" value="{{ $invoice_id }}">
     

    <div class="box-white">
        <div class="row">
            <div class="col">
                <h6 class="text-center">
                    @fa('fa-info-circle text-info fa-3x')<br>
                    Are you sure?<br>
                </h6>
            </div>
        </div> 
    </div>

    <div class="row mb-3">
        <div class="col"></div>
        <div class="col">
            <button type="button" class="btn btn-inline btn-secondary btn-block" data-dismiss="modal">
                No
            </button>
        </div>
        <div class="col">
            <button type="submit" class="btn btn-inline btn-warning btn-block btn-submit">                      
                Yes
            </button>
        </div>
        <div class="col"></div>
    </div>

</form>
 
 <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

<script>
$(function(){

    $('#modal_page_footer').hide();
    $('#countries_table').DataTable(); 
});
</script>
@endsection