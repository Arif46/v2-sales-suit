@extends('admin.modal_pages.base') 
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="bg-white">
        <div class="form-row">
            <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
            <div class="col-lg-10 input_form ml-5 mt-3">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="subject">
                       Title
                        <span class="color-red">*</span>
                    </label>
                    <input class="form-control" value="{{ $ticket->subject }}" name="subject" placeholder="Add public title" autocomplete="off"> 
                    
                </fieldset> 
            </div>

            <div class="col-lg-10 input_form ml-5 mt-3">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="subject">
                       Created By
                        <span class="color-red">*</span>
                    </label>
                    <input disabled="" class="form-control" value="{{ $ticket->created_by_admin->name }} on {{ date('d M Y',strtotime($ticket->created_at)) }} , {{ date('h:i A',strtotime($ticket->created_at)) }} , {{ Carbon\Carbon::parse($ticket->created_at)->diffForHumans()}}"> 
                    
                </fieldset> 
            </div>

           {{--  <div class="col-lg-10 input_form ml-5">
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
            <div class="row">
                <div class="col-md-6 input_form ml-5">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="product_id">
                        Product Name
                         <span class="color-red">*</span>
                    </label> 
                    <select class="form-control select" name="product_id">
                        <option disabled="" selected="" value="">Choose One..</option>
                        @foreach($products as $row)
                            <option value="{{$row->id}}" @if($ticket->product_id==$row->id){{'selected'}} @endif>{{ $row->name }}</option>
                        @endforeach
                    </select>
                </fieldset> 
            </div>  --}}
            <div class="col-md-6 input_form ml-5">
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
                
            </div>
            <div class="col-lg-10 input_form ml-5">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="product_id">
                        Product Name
                         <span class="color-red">*</span>
                    </label>
                    
                    <select class="form-control select" name="product_id">
                        <option disabled="" selected="" value="">Choose One..</option>
                        @foreach($products as $row)
                            <option value="{{$row->id}}" @if($ticket->product_id==$row->id){{'selected'}} @endif>{{ $row->name }}</option>
                        @endforeach
                    </select>
                </fieldset> 
            </div> 
            <div class="col-lg-10 input_form ml-5">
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
            <div class="col-lg-10 input_form ml-5">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="assigned_to">
                        Assign To
                    </label>
                    <select id="assigned_to" class="form-control" name="assigned_to">
                        <option disabled="" selected="" value="">Choose One..</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" @if($ticket->assigned_to == $user->id){{'selected'}}@endif>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </fieldset>
            </div>

            <div class="col-lg-10 input_form ml-5">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="assisting">
                        Assisting
                    </label>
                    <select id="assisting" class="form-control" name="assisting">
                        <option disabled="" selected="" value="">Choose One..</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" @if($ticket->assisting == $user->id){{'selected'}}@endif>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </fieldset>
            </div> 
             
            <div class="col-lg-10 input_form ml-5">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="status">
                        Status
                    </label>
                    <select class="form-control form-control-sm select" name="status" id="status"> 
                        <option value="initiate" @if($ticket->status=='initiate'){{'selected'}}@endif>Initiate</option>
                        <option value="in_process" @if($ticket->status=='in_process'){{'selected'}}@endif>In process</option>
                        <option value="completed" @if($ticket->status=='completed'){{'selected'}}@endif>Completed</option>
                        <option value="closed" @if($ticket->status=='closed'){{'selected'}}@endif>Closed</option>
                    </select>
                </fieldset> 
            </div>
            <div class="col-lg-10 input_form ml-5">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="description">
                       Description
                        <span class="color-red"></span>
                    </label>
                    <textarea class="form-control" name="description" rows="3">{{ $ticket->description }}</textarea>
                    
                </fieldset> 
            </div> 
            <div class="col-lg-10 input_form ml-5">
                 <fieldset class="form-group">
                    <label for="attachment" class="control-label mb-1">Upload Attachment <span class="text-danger" style="font-size: 12px; font-weight: bold;">( Drag & Drop images or click to upload )</span></label> 
                        <div class="input-group">
                          <div class="input-group-addon"><i class="fa fa-paperclip"></i></div>
                           <input id="attachment" class="form-control" type="file" name="attachment[]" accept="image/*" multiple="">
                        </div> 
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
  
 <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
 <script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>

<script>
$(function(){
    $('.select').select2();
    $('#modal_page_footer').hide();
      

});
</script>

<script type="text/javascript">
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
                    $("#assigned_to").append('<option value="'+value+'">'+key+'</option>');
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