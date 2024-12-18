@extends('admin.modal_pages.base') 
<style type="text/css">
 
</style>
@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
    {{ csrf_field() }}
    <input type="hidden" name="id" value="{{ $invoices->id }}">
     

    <div class="box-white">
        <div class="row">
            <div class="col">
                <h4 class="text-center">
                    @fa('fa-info-circle text-danger fa-3x')<br>
                    Are you sure? 
                </h4>
                <h6 class="text-center text-danger"> Do you want to cancel payment status ? </h6>
            </div> 
        </div> 
        <div class="row">
            <div class="col">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="summernote">
                       Reason
                    <span class="color-red">*</span>
                    </label>
                   <textarea class="form-control" name="summary" id="summernotes" rows="5"></textarea> 
                </fieldset>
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