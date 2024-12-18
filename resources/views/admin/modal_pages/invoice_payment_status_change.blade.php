@extends('admin.modal_pages.base')
{{-- <link rel="stylesheet" href="{{ asset('assets/custom/datepicker/jquery-ui.css') }}"> --}}

@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
    {{ csrf_field() }}
    <div class="box-white">
        <div class="form-row">
            <input type="hidden" name="id" value="{{ $invoices->id }}">
            <div class="col-lg-8 input_form">
                <fieldset class="form-group">
                     <label class="form-label semibold">
                      Payment Date
                        <span class="color-red">*</span>
                    </label> 
                    <input type="text" class="form-control date" id="date" name="payment_date"  required="" autocomplete="off">
                </fieldset>

                <fieldset class="form-group">
                     <label class="form-label semibold">
                      Payment Method
                        <span class="color-red">*</span>
                    </label> 
                    <select name="payment_method" class="form-control form-control-sm">
                        <option disabled="" selected="" value="">Choose one..</option> 
                        <option value="Cash">Cash</option> 
                        <option value="Credit Card">Credit Card</option> 
                        <option value="Bank Transfer">Bank Transfer</option> 
                        <option value="St Com">St Com</option> 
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

 {{-- <script src="{{ asset('/assets/custom/datepicker/jquery-ui.js') }}"></script> --}}
 <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

<script>
$(function(){

    $('#modal_page_footer').hide(); 

     $('.date').flatpickr({
        dateFormat: 'd M Y',
        minDate: "today"
    });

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