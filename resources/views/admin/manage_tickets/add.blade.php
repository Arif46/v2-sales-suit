@extends('admin.layouts.admin')

@section('content')
@push('css-head') 
@endpush
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Create Ticket</h3>
                        <ol class="breadcrumb breadcrumb-simple">Ticket
                            <li>
                                <a href="{{ route('admin.manage-tickets.index') }}">Ticket List</a>
                            </li>
                            <li class="active">Create New</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>

        <div class="box-typical box-typical-padding">
            @if (count($errors) > 0)
                <div class="alert alert-danger alert-no-border alert-txt-colored alert-close alert-dismissible fade show" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                    <strong>Whoops!</strong> There were some problems with your input.
                    <ul>
                      @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                      @endforeach
                    </ul>
                </div>
            @endif
            {!!Form::open(array('route'=>'admin.manage-tickets.store','method'=>'POST','enctype'=>'multipart/form-data'))!!}
                <div class="row"> 
                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="subject">
                               Title
                                <span class="color-red">*</span>
                            </label>
                            <input class="form-control" name="subject" placeholder=""> 
                            
                        </fieldset> 
                    </div>

                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="product_id">
                                Product Name
                                 <span class="color-red">*</span>
                            </label>
                            
                            <select class="form-control" name="product_id">
                                <option disabled="" selected="" value="">Choose One..</option>
                                @foreach($products as $row)
                                    <option value="{{$row->id}}">{{ $row->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="department_type">
                                Department
                                 <span class="color-red">*</span>
                            </label>
                            
                            <select id="department_id"  class="form-control" name="department_type">
                                <option disabled="" selected="" value="">Choose One..</option>
                                @foreach($department_type as $row)
                                    <option value="{{$row->id}}">{{ $row->department }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div> 

                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="assigned_to">
                                Assign To
                            </label>
                            <select id="assigned_to" class="form-control" name="assigned_to">
                                <option disabled="" selected="" value="">Choose One..</option>
                                {{-- @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $row->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach --}}
                            </select>
                        </fieldset>
                    </div> 

                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="assisting">
                               Assisting
                            </label>
                            <select id="assisting" class="form-control" name="assisting">
                                <option disabled="" selected="" value="">Choose One..</option>
                                {{-- @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ $row->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach --}}
                            </select>
                        </fieldset>
                    </div>

                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="description">
                               Description
                                <span class="color-red"></span>
                            </label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                            
                        </fieldset> 
                    </div>

                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="priority">
                                Priority
                            </label>
                            <select class="form-control" name="priority">
                                <option disabled="" selected="" value="">Choose One..</option>
                                @foreach($priority as $row)
                                    <option value="{{$row->id}}">
                                        {{ $row->name }}
                                    </option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>

                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="status">
                                Status
                            </label>
                            <select class="form-control form-control-sm" name="status" id="status"> 
                                    <option value="initiate">Initiate</option>
                                    <option value="in_process">In process</option>
                                    <option value="completed">Completed</option>
                                    <option value="closed">Closed</option>
                                </select>
                        </fieldset>
                    </div>

                    <div class="col-lg-12">
                        <fieldset class="form-group">
                            <label class="form-label semibold" for="attachment">
                                Upload Attachmen <span class="text-danger" style="font-size: 12px; font-weight: bold;">( Drag & Drop images or click to upload )</span>
                            </label>
                                                
                            <div class="input-group">
                              <div class="input-group-addon"><i class="fa fa-paperclip"></i></div>
                               <input id="attachment" class="form-control mr-1" type="file" name="attachment[]" accept="image/*" multiple="" placeholder="Drag & Drop your file">
                            </div> 
                        </fieldset>
                    </div>  
                    
                    {{-- <div class="row px-3" id="image_preview">
                            </div> --}}
                </div><!--.row-->
                <div class="row">
                    <div class="col-lg-12">
                        <a href="{{ url('admin/products/create') }}" class="btn btn-inline btn-secondary pull-left">
                            <span class="btn-icon"> 
                                <i class="fa fa-refresh"></i>
                            </span>
                            Refresh
                        </a>
                        <button type="submit" class="btn btn-inline btn-success pull-right">
                            <span class="btn-icon"> 
                                <i class="fa fa-save"></i>
                            </span>
                            Submit
                        </button>
                    </div>
                </div>
            {!! Form::close() !!}
        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content-->
@push('scripts')

<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>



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

                $("#assisting").empty();
                $("#assisting").append('<option value="">Select One..</option>');
                $.each(res,function(key,value){
                    console.log(value);
                    $("#assisting").append('<option value="'+value+'">'+key+'</option>');
                });
         
            }else{
               $("#assigned_to").empty();
               $("#assisting").empty();
            }
           }
        });
    }else{
        $("#assigned_to").empty();
        $("#assisting").empty();
     
    }   
   });
</script>

<script type="text/javascript">
  $("#attachment").change(function(){
  // $('#image_preview').html("");
  console.log(document.getElementById("attachment").files);
   var total_file=document.getElementById("attachment").files.length;
   for(var i=0;i<total_file;i++)
   {
    $('#image_preview').append(
      '<div class="col-md-3 parent_div" style="border:2px solid #eee;padding: 3px;background:#ecd6d6;min-width:190px;">'+
        '<div class="image_div" style="cursor: pointer;position:relative;">'+
          '<img style="width: 80px;height: 80px;" src="'+URL.createObjectURL(event.target.files[i])+'" alt="">'+
          '<span class="btn btn-sm btn-danger remove_div" style="position:absolute;top:3px;right:7px;padding:3px;"><i class="icon-trash" style="font-size:16px;"></i></span>'+
        '</div>'+
      '</div>');
   }

  $('#image_preview').delegate('.remove_div', 'click', function () {
    $(this).parent().parent().remove();
  });


  });

</script>
@endpush
@endsection