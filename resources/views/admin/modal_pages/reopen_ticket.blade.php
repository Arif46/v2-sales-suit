@extends('admin.modal_pages.base') 
<style type="text/css">
    .files input {
    outline: 2px dashed #92b0b3;
    outline-offset: -10px;
    -webkit-transition: outline-offset .15s ease-in-out, background-color .15s linear;
    transition: outline-offset .15s ease-in-out, background-color .15s linear;
    padding: 120px 0px 85px 35%;
    text-align: center !important;
    margin: 0;
    width: 100% !important;
}
.files input:focus{     outline: 2px dashed #92b0b3;  outline-offset: -10px;
    -webkit-transition: outline-offset .15s ease-in-out, background-color .15s linear;
    transition: outline-offset .15s ease-in-out, background-color .15s linear; border:1px solid #92b0b3;
 }
.files{ position:relative}
.files:after {  pointer-events: none;
    position: absolute;
    top: 60px;
    left: 0;
    width: 50px;
    right: 0;
    height: 56px;
    content: "";
    background-image: url(https://image.flaticon.com/icons/png/128/109/109612.png);
    display: block;
    margin: 0 auto;
    background-size: 100%;
    background-repeat: no-repeat;
}
.color input{ background-color:#f1f1f1;}
.files:before {
    position: absolute;
    bottom: 10px;
    left: 0;  pointer-events: none;
    width: 100%;
    right: 0;
    height: 57px;
    content: " or drag it here. ";
    display: block;
    margin: 0 auto;
    color: #2ea591;
    font-weight: 600;
    text-transform: capitalize;
    text-align: center;
}
</style>
@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
     

    <div class="box-white">
        <div class="row">
            <div class="col">
                <h4 class="text-center">
                    @fa('fa-info-circle text-danger fa-3x')<br>
                    Are you sure? 
                </h4>
                <h6 class="text-center text-danger"> Do you want to reopen Token #{{ $ticket->ticket_number}}</h6>
            </div> 
        </div> 
        <div class="row">
            <div class="col">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="summernote">
                       Add Comments
                    <span class="color-red">*</span>
                    </label>
                   <textarea class="form-control" name="comment" id="summernotes" rows="5"></textarea> 
                </fieldset>
            </div>
        </div>
         <div class="row">
            <div class="col">
                <fieldset class="form-group"> 
                   <div class="form-group files1 color1">
                    <label class="form-label semibold">Upload Your File </label>
                    <input type="file" id="attachment" class="form-control" accept="file_extension|audio/*|video/*|image/*" name="attachment[]" multiple>
                  </div> 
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
    $('#countries_table').DataTable(); 
});

 // $(document).ready(function() {
 //        $('#summernote').summernote({ 
 //            height: 100,
 //            focus: true, 
 //          });
 //    });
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