@extends('admin.modal_pages.base') 
@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
    {{ csrf_field() }}
    <input type="hidden" name="company_id" value="{{ $company_details->id }}">
     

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
                NO
            </button>
        </div>
        <div class="col">
            <button type="submit" class="btn btn-inline btn-warning btn-block">                      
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

@if ($message = Session::get('success'))
        <script type="text/javascript">
            $(document).ready(function () {
                var msg = "{{ $message }}";
                notify('success', msg);
            });
        </script>
    @endif 
@endsection