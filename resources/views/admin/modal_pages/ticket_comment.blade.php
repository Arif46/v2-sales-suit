@extends('admin.modal_pages.base') 
 
<style type="text/css">

.form-label{
    font-family: 'Proxima Nova', sans-serif;
    font-size: 12px;
}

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
    <div class="box-white">
        <div class="form-row"> 
            <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
            <div class="col-lg-12 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="subject">
                       Add Comments
                    <span class="color-red">*</span>
                    </label>
                   <textarea class="form-control" name="comment" id="summernotes" rows="5"></textarea> 
                </fieldset> 
            </div>  
            <div class="col-lg-12 input_form">
                <fieldset class="form-group">
                   <div class="form-group files1 color1">
                    <label class="form-label semibold">Upload Your File </label>
                    <input type="file" id="attachment" class="form-control" name="attachment">
                  </div>
                </fieldset> 
            </div>
           {{-- <div class="row px-3" id="image_preview">
             </div> --}} 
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

  
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script> 

<script>
    $(function(){ 
        $('#modal_page_footer').hide();  
    });

    // $(document).ready(function() {
    //     $('#summernote').summernote({ 
    //         height: 100,
    //         focus: true, 
    //       });
    // });
</script>

<script type="text/javascript"> 
    $(function(){ 
        $("#attachment").change(function(){ 
          console.log(document.getElementById("attachment").files);
           var total_file=document.getElementById("attachment").files.length;
           for(var i=0;i<total_file;i++)
           {
            $('#image_preview').append(
              '<div class="col-md-3 parent_div" style="border:2px solid #eee;padding: 3px;background:#ecd6d6;min-width:190px;">'+
                '<div class="image_div" style="cursor: pointer;position:relative;">'+
                  '<img style="width: 80px;height: 120px;" src="'+URL.createObjectURL(event.target.files[i])+'" alt="">'+
                  '<span class="btn btn-sm btn-danger remove_div" style="position:absolute;top:3px;right:7px;padding:3px;"><i class="fa fa-trash" style="font-size:16px;"></i></span>'+
                '</div>'+
              '</div>');
            }

            $('#image_preview').delegate('.remove_div', 'click', function () {
                $(this).parent().parent().remove();
            }); 
        }); 
    });  
</script>

@if($message = Session::get('success'))
        <script type="text/javascript">
            $(document).ready(function () {
                var msg = "{{ $message }}";
                notify('success', msg);
            });
        </script>
@endif 
@endsection