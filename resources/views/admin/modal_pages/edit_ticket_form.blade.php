@extends('admin.modal_pages.base') 
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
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
    <div class="box-white">
        <div class="form-row"> 
            <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
            <div class="col-lg-12 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="subject">
                       Subject
                    <span class="color-red">*</span>
                    </label>
                   <input class="form-control" value="{{ $ticket->subject }}" name="subject" placeholder="Add public title" autocomplete="off"> 
                </fieldset> 
            </div>
            <div class="col-lg-6 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="subject">
                      Created By
                    <span class="color-red">*</span>
                    </label>
                   <input disabled="" class="form-control" value="{{ $ticket->created_by_admin->name }}"> 
                </fieldset> 
            </div> 
             <div class="col-lg-6 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="subject" style="margin-top:28px;"> 
                    </label>
                  <input disabled="" class="form-control" value="{{ Carbon\Carbon::parse($ticket->created_at)->diffForHumans()}}">
                </fieldset> 
            </div>

            <div class="col-lg-6 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="priority">
                        Priority
                    </label>
                    <select class="form-control select" name="priority">
                        <option disabled="" selected="" value="">Choose One..</option>
                        @foreach($priority as $row)
                            <option value="{{$row->id}}" @if($ticket->priority == $row->id){{'selected'}}@endif>{{ $row->name }}</option>
                        @endforeach
                    </select>
                </fieldset> 
            </div> 

             <div class="col-lg-6 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="product_id">
                    Product/Service
                        <span class="color-red">*</span>
                    </label>
                
                    <select class="form-control select" name="product_id">
                        <option disabled="" selected="" value="">Choose One..</option>
                        @foreach($products as $row)
                            <option value="{{$row->id}}" @if($ticket->product_id == $row->id){{'selected'}} @endif>{{ $row->name }}</option>
                        @endforeach
                    </select>
                </fieldset> 
            </div> 

             <div class="col-md-6 input_form mt-1">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="department_type">
                        Department
                         <span class="color-red">*</span>
                    </label>
                    
                    <select id="department_id"  class="form-control select" name="department_type">
                        <option disabled="" selected="" value="">Choose One..</option>
                        @foreach($department_type as $row)
                            <option value="{{$row->id}}" @if($ticket->department_type == $row->id){{'selected'}}@endif>{{ $row->department }}</option>
                        @endforeach
                    </select>
                </fieldset> 
            </div> 

            <div class="col-lg-6 input_form mt-1">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="assigned_to">
                        Assign To
                    </label>
                    <select id="assigned_to" class="form-control select" name="assigned_to">
                        <option disabled="" selected="" value="">Choose One..</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @if($ticket->assigned_to == $user->id){{'selected'}}@endif>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </fieldset>
            </div>
            <div class="col-lg-6 input_form mt-1">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="assisting">
                        Assisting
                    </label>
                    <select id="assisting" class="form-control select" name="assisting">
                        <option disabled="" selected="" value="">Choose One..</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @if($ticket->assisting == $user->id){{'selected'}}@endif>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </fieldset>
            </div>
            <div class="col-lg-6 input_form mt-1">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="status">
                        Status
                    </label>
                    <select class="form-control form-control-sm select" name="status" id="status"> 
                        <option value="open" @if($ticket->status=='open'){{'selected'}}@endif>Open</option>
                         <option value="assigned" @if($ticket->status=='assigned'){{'selected'}}@endif>Assigned</option>
                        <option value="fixed" @if($ticket->status=='fixed'){{'selected'}}@endif>Fixed</option>
                       {{--  <option value="close" @if($ticket->status=='close'){{'selected'}}@endif>Close</option> --}}
                    </select>
                </fieldset> 
            </div> 

            <div class="col-lg-12 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="t_tag_id">
                        Ticket Tags
                         <span class="color-red"></span>
                    </label> 
                    <select id="t_tag_id" class="form-control select" name="t_tag_id[]" multiple> 
                        @foreach($tags as $row)
                            <option value="{{$row->id}}" @if(in_array(@$row->id, @$tagsList)) {{ 'selected' }}@endif>{{ $row->title }}</option>
                        @endforeach
                    </select>
                </fieldset> 
            </div>
              
            <div class="col-lg-12 input_form">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="description">
                       Description
                        <span class="color-red"></span>
                    </label>
                    <textarea class="form-control" name="description" rows="8" cols="50"></textarea>
                </fieldset> 
            </div> 

            {{-- <div class="col-lg-12 input_form">
                <fieldset class="form-group">
                   <div class="form-group files color">
                    <label>Upload Your File </label>
                    <input type="file" id="attachment" class="form-control" name="attachment[]" multiple>
                  </div>
                </fieldset> 
            </div>
            <div class="row px-3" id="image_preview">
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
 <script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>

<script>
$(function(){
    $('.select').select2();
    $('#modal_page_footer').hide();  
});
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

    ////////////////////////

    $('#department_id').change(function(){

    var dptID = $(this).val();

    if(dptID){
        $.ajax({
           type:"GET",
           url:"{{route('ticket-assign-to')}}?department_id="+dptID,
           success:function(res){             
            if(res){
                $("#assigned_to").empty();
                $("#assigned_to").append('<option value="">Select One..</option>');
                $.each(res,function(key,value){
                    console.log(value);
                    $("#assigned_to").append('<option value="'+key+'">'+value+'</option>');
                });
         
            }else{
               $("#assigned_to").empty();
            }
           }
        });
    }else{
        $("#assigned_to").empty();
     
    }   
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