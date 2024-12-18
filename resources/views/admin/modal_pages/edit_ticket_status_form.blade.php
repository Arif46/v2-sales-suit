@extends('admin.modal_pages.base') 

@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST">
    {{ csrf_field() }}
    <div class="bg-white">
        <div class="form-row">
            <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
               <div class="col-lg-10 input_form ml-5">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="status">
                        Status
                    </label>
                    <select class="form-control select" name="status" id="status">
                        <option disabled="" selected="" value="">Choose One..</option>
                        <option value="initiate" @if($ticket->status=='initiate'){{'selected'}}@endif>Initiate</option>
                        <option value="in_process" @if($ticket->status=='in_process'){{'selected'}}@endif>In process</option>
                        <option value="completed" @if($ticket->status=='completed'){{'selected'}}@endif>Completed</option>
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
                Ok
            </button>
        </div>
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