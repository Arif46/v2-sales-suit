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

    <div class="box-white">
        <input type="hidden" name="permission_id" value="{{ $permission->id }}">
        
        <div class="row">
            <div class="col">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="name">
                        Guard Name
                        <span class="color-red">*</span>
                    </label>
                    <select class="form-control" name="guard_name" id="guard_name_id">
                        <option disabled="" selected="" value="">Choose One..</option>
                        <option value="admin" @if($permission->guard_name=='admin') {{ 'selected'}} @endif>Admin</option>
                        <option value="agent" @if($permission->guard_name=='agent') {{ 'selected'}} @endif>Agent</option>
                        <option value="applyuser" @if($permission->guard_name=='applyuser') {{ 'selected'}} @endif>Applyuser</option> 
                    </select>
                </fieldset> 
            </div>
        </div>
         <div class="row">
            <div class="col">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="name">
                        Name
                        <span class="color-red">*</span>
                    </label>
                   <input class="form-control" name="name" value="{{ $permission->name }}" placeholder="" required="" autocomplete="off"> 
                </fieldset>  
            </div>
        </div>


        @if($permission->parent_id !=0)
         <div class="row">
            <div class="col">
                <fieldset class="form-group">
                    <label class="form-label semibold" for="parent_id">
                        Parent
                    </label>
                    <select class="form-control" name="parent_id" id="parent_id">
                        <option disabled="" selected="" value="">Choose One..</option>
                        @foreach($parent as $row)
                            <option value="{{$row->id}}" @if($row->id == $permission->parent_id) selected @endif>{{ $row->name }}</option>
                        @endforeach
                    </select>
                </fieldset>  
            </div>
        </div>
        @else
        @endif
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
    $('#countries_table').DataTable(); 
});

  
</script>

<script type="text/javascript"> 
    $(function(){ 

        $('#guard_name_id').change(function(){ 

            var self=$(this); 
            var id = $(this).val(); 
            var url="{{ route('admin.parent-permission')}}";   

            if(id){  
            
            $.get(url, {guard_name_id:id}).done(function(res){  

                $("#parent_id").empty();
                  
                  $("#parent_id").append('<option value="">Select One..</option>');
                  res.data.parent_permission.forEach(function(row){
                     $("#parent_id").append('<option value="'+row.id+'">'+row.name+'</option>');
                  }) 
                }) 
                
            }else{
                $("#parent_id").empty(); 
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