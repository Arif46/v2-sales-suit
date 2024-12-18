@extends('admin.modal_pages.base') 
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
<style type="text/css">

</style>

@section('main')
<form id="agency_comms" class="ajax-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="box-white">
      <input type="hidden" name="id" value="{{ $sales_agency->id}}">
      <fieldset class="form-group">
          <label for="user" class="form-label semibold">
          Please select a Channel <span class="color-red">*</span>
          </label>
          <select class="form-control" name="channel" id="channel" data-validation="required" required="">
            <option selected="" disabled="" value="">Choose One</option>
            @foreach($channels as $row)
            <option data-photo="{{ asset('/uploads/crm_chanel_images/logo').'/'.$row->logo }}" value="{{$row->id}}">{{$row->name}}</option>
            @endforeach
          </select>
      </fieldset>
      <fieldset class="form-group">
          <label for="type" class="form-label semibold">
          Type <span class="color-red">*</span>
          </label>
          <select class="form-control" name="type" id="type" data-validation="required" required="">
            <option selected="" disabled="" value="">Choose One</option>
            <option value="Incoming">Incoming</option>
            <option value="Outgoing">Outgoing</option>
          </select>
      </fieldset>
      <fieldset class="form-group">
        <label class="form-label semibold" for="type">
        Purpose <span class="color-red">*</span>
        </label>
        <select class="form-control" name="purpose" id="purpose" data-validation="required" required="">
          <option disabled="" selected="" value="">Choose One</option>
          @foreach($purposes as $row)
          <option value="{{ $row->id }}">{{ $row->name }}</option>
          @endforeach
        </select>
      </fieldset>

      <fieldset class="form-group">
        <label class="form-label semibold" for="remark">
        Remarks </label>
        <textarea class="form-control" name="remark" id="remark" rows='2' placeholder="Remarks"></textarea>
      </fieldset>
       
    </div>

    <div class="row">
        <div class="col text-right">
            <button type="button" class="btn btn-inline btn-secondary" data-dismiss="modal">
                Cancel
            </button>
            <button type="submit" class="btn btn-inline btn-primary btn-submit">    
                Save <i class="fa fa-refresh fa-spin d-none" aria-hidden="true"></i>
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

      $('#agnt_remarks').on('click', function(){
        var check = $('#agent_pin').val();
        if(check == 'on'){
            $('#agent_pin').attr('checked',false);
            $('#agent_pin').val('off');
            $('#agent_pin_icon').addClass('fa-rotate-45');
        }else{
            $('#agent_pin').attr('checked',true);
            $('#agent_pin').val('on');
            $('#agent_pin_icon').removeClass('fa-rotate-45');
        }
        
      });

      $('#agency_comms').on('submit', function(e){  
        e.preventDefault(); 
        $('.fa-spin').removeClass('d-none');  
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