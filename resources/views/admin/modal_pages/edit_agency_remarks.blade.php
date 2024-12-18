@extends('admin.modal_pages.base') 
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
<style type="text/css">
.cancel_btn_new {
    background-color: #ffc107 !important;
    border-width: 1px !important;
    border-color: #ffc107 !important;
    color: #fff !important;
    border-radius: 30px !important;
    padding: 4px 12px !important;
    height: 28px;
    display: inline-block;
}

.write-something {
    background: 0 0;
    border: none;
    -webkit-border-radius: 0;
    border-radius: 0;
    padding: 15px;
    color: #343434!important;
    width: 100%;
}

.box-typical {
    font-size: 13px !important;
}

.btn_sales_agent {
    background-color: #00a8ff !important;
    border-width: 1px !important;
    border-color: #00a8ff !important;
    color: #fff !important;
    border-radius: 30px !important;
    padding: 4px 10px !important;
    height: 28px;
    display: inline-block;
}
</style>

@section('main')
<form id="edit_agency_remarks" class="ajax-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="box-white">
      <input type="hidden" name="id" value="{{ $sales_agency->id}}">
      <input type="hidden" name="id" value="{{ $remarks->id}}">

      <textarea rows="4" class="form-control write-something" id="enroll_remarks" name="remarks" placeholder="Remarks..." required="">{{ $remarks->remarks}}</textarea>

      <div class="box-typical-footer">
        <div class="tbl" style="background: none;">
            <div class="tbl-row">
                {{-- <div class="tbl-cell" style="border:none;padding: 0px">
                    <div class="checkbox" style="color: #7a7a7a; cursor: pointer;" id="agnt_remarks">
                        <input type="checkbox" id="agent_pin" name="pin_remarks" class="hidden" value="off">
                        <i class="fa fa-thumb-tack fa-rotate-45" id="agent_pin_icon" style="padding:0px 5px;"></i>
                        Pin this remarks
                    </div>
                    
                </div> --}}
                {{-- <div class="tbl-cell" style="border:none;padding: 0px;width: 20%; text-align: right;"> 
                    <button type="button" class="btn btn-secondary btn-sm mr-2 cancel_btn_new" style="padding: 1px 12px !important; height: 24px; color: #fff !important;" data-dismiss="modal">Clear</button>
                    <button type="submit" class="btn btn-sm btn_sales_agent">Save</button>
                </div> --}}

            </div>
        </div>
    </div> 
    </div>

    <div class="row">
        <div class="col text-right mt-2">
            <button type="button" class="btn btn-secondary btn-sm mr-2 cancel_btn_new" style="padding: 1px 12px !important; height: 24px; color: #fff !important;" data-dismiss="modal">Clear</button>
            <button type="submit" class="btn btn-sm btn_sales_agent">Save <i class="fa fa-refresh fa-spin d-none" aria-hidden="true"></i></button>
        </div>
    </div>

</form>

  
 <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
 <script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>

<script>
$(function(){
    $('.select').select2();
    $('#modal_page_footer').hide(); 

    $('#edit_agency_remarks').on('submit', function(e){  
        e.preventDefault(); 
        $('.fa-spin').removeClass('d-none');  
      }); 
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

    $('#edit_agency_remarks').on('submit', function(e){  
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