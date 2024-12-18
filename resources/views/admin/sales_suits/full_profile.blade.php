@extends('admin.layouts.admin')

@push('css-head')

    {{-- <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}"> --}}

    {{-- <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}"> --}}

    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">

    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/css/lead_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/css/custom_style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/full_profile.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/subagent/subagent_style.css')}}">

    {{-- <link rel="stylesheet" href="{{ asset('assets/css/lib/datatables-net/datatables.min.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ asset('assets/css/separate/vendor/datatables-net.min.css') }}"> --}}

<style type="text/css">
  #new_comms_drop_header{
    padding-right: 10px;
    border-right: 1.5px solid #e9ecef;
  }
  #new_comms_drop_header .circle-box{
    border: none;
    left: 15% !important;
  }
  #new_comms_drop_header .dropdown-toggle:after{
    display: none;
  }
  #new_comms_drop_header #new_comms_drop{
    margin-left: -126px;
    margin-top: 10px;
  }
  #new_comms_drop{
    margin-left: -65px;
    padding: 0;
    background: #2e58a6;
    border: none;
  }
  #new_comms_drop ul li a{
    font-size: 13px !important;
    font-weight: 300;
    display: block;
  }
  #new_comms_drop ul li a .font-icon{
    font-size: 10px !important;
  }
  #new_comms_drop ul li *{
    color: #fff;
  }
  #new_comms_drop ul li:hover{
    background: #6b6865;
  }
  #new_comms_drop ul li:first-child:hover{
    border-top-left-radius: .25rem;
    border-top-right-radius: .25rem;
  }
  #new_comms_drop ul li:last-child:hover{
    border-bottom-left-radius: .25rem;
    border-bottom-right-radius: .25rem;
  }
  #new_comms_drop ul li{
    padding: 7px 15px;
  }
  #new_comms_drop::after{
    content: '';
    border-bottom: 10px solid #2e58a6;
    border-left: 10px solid transparent;
    border-right: 10px solid transparent;
    position: absolute;
    transition: all 0.7s;
    transform: rotate(0deg);
    top: -7px;
    right: 7px;
  }

  .top_last_box{
    height: 145px;
  }

  .icon_btn{
    padding: 3px 6px;
    color: #2e1153 !important;
    background: #fff;
    border-radius: 4px;
    border: 1px solid #2e1153;
    font-size: .6rem;
  }
  .icon_btn:hover {
    color: #fff !important;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s; 
    background: #2e1153;
    border-color: #2e1153;
  }
  .bottom_dashed_btn {
    cursor: pointer;
    border-bottom: .5px dashed #b8bec3;
  }

  .profile-photo .set_image{
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #2e1153;
    opacity: 0;
    font-size: 20px;
    text-shadow: 0px 1px 3px #e9e9e9;
    position: absolute;
    cursor: pointer;
  }
  .profile-photo .set_image:hover{
    opacity: 1;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    background-color: #fff;
    opacity: 0.5 !important;
    padding: 0 7px;
    border-radius: 25px;
    border: 1px solid;
  }
  .profile-photo{
    position: absolute;
  }
  .profile-photo .img_form{
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #2e1153;
    font-size: 20px;
    text-shadow: 0px 1px 3px #e9e9e9;
    position: absolute;
    cursor: pointer;
    background-color: #fff;
    opacity: 0.5 !important;
    padding: 0 7px;
    border-radius: 25px;
    border: 1px solid;
  }
  
  #gradient_background .list-inline{
    display: inline-block !important;
    line-height: 14px;
  }
  #gradient_background .list-inline .rate{
    border: none !important;
    padding: 0 !important;
    height: auto !important;
  }
  #gradient_background .list-inline .rate:not(:checked) > label {
    font-size:20px !important;
  }  
  
 
  .notification_icon_new, .create_reminder_icon{
    color:#625f8b;
    border-radius:50%;
    padding:3px;
    font-size:20px;
    width:32px;
    height:32px;
    margin-top:-1px;
    margin-right:-7px;
    cursor: default;
    border: 1px solid #2e58a6;
    cursor: pointer !important;
  }
  .notification_icon_new:hover, .create_reminder_icon:hover{
    color: #ff7f00 !important;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    border: 1px solid #ff7f00;
  }

  #enroll_badge {
    border-color: transparent;
    background-color: rgba(11, 1, 70, 0.2);
    color: rgba(11, 1, 70, 1);
    padding: .5rem .7rem !important;
    border-radius: 30px;
    font-size: 14px !important;
}

.add_new_n:hover {
    background: #2e58a6;
    color: #ff7f00 !important;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
}

.box-typical-header {
    background: #ffffff !important;  
    border-left: none;
    border-top: none;
    border-right: none;
    border-bottom: 1px dotted #dddddd !important;
}

.plus_icon{
    float: right;
    margin-top: -17px;
    margin-right: 10px;
}

.info_middle {
    margin: 0;
    position: absolute;
    top: 50%;
    left: 50%;
    margin-right: -50%;
    transform: translate(-50%, -50%);
    font-size: 12px;
}

.single_remark {
    display: flex;
    width: 100%;
}

.single_remark .right {
    width: 10%;
    text-align-last: right;
    float: right;
     
}

.single_remark .left {
    width: 90% !important;
}


  
</style>
@endpush

@section('content')

<div class="page-content">
  <div class="container-fluid">
      <div class="content" style="font-size: 12px;">
          <div class="animated fadeIn"> 
           <div class="row">
             <div class="col-lg-12">
              @include('admin.sales_suits._profile.top_profile')
            </div>

            <div class="col-lg-12">
            <div class="row">
              <div class="col-lg-3">
                @include('admin.sales_suits._profile.left_profile')
              </div>
               <div class="col-lg-9">
                <div class="row pl-3" style="width: 100%;">
                    <div class="col-xl-4 dahsboard-column"> 
                      @include('admin.sales_suits._profile.comms') 
                    </div>
                    <div class="col-xl-4 dahsboard-column"> 
                      @include('admin.sales_suits._profile.task') 
                    </div>
                    <div class="col-xl-4 dahsboard-column"> 
                      @include('admin.sales_suits._profile.remarks') 
                    </div>
                    <div class="col-xl-4 dahsboard-column"> 
                      @include('admin.sales_suits._profile.appointment') 
                    </div>

                    <div class="col-xl-4 dahsboard-column"> 
                      @include('admin.sales_suits._profile.tags') 
                    </div>
               </div>
            </div>
          </div><!--.col-lg-12-->
           </div> 
          </div> 
      </div>  
  </div><!--.container-fluid-->
</div><!--.page-content-->

@endsection

@push('scripts')

<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>

{{-- <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script> --}}
{{-- <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}

<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

<script type="text/javascript">
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
        // $("input[type='checkbox']").rcSwitcher();
        //$('.table').DataTable();
        // data tables
        /*var table = $('.table').DataTable( {
            pageLength : 50,
            lengthMenu: [[50, 150, 200, -1], [50, 150, 200, 'All']]
          } );*/
        // data table
        $("body").removeClass("control-panel control-panel-compact");
    });
 

</script>

<script type="text/javascript">
    $('.form-delete').click(function(e){
        e.preventDefault();
        $form = $(this);
        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this data!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Yes, delete!",
            cancelButtonText: "No, cancel!",
            closeOnConfirm: false,
            closeOnCancel: false
        });
        $('button.confirm').on('click',function(){
            $form.submit();
        });
    });
</script>

<script>
$(function(){

   

   $('.remarks_pin').click(function(e){

     e.preventDefault();
     var remark_id = $(this).data('id'); 

    if(remark_id){

    var url="{{ url('admin/sales-suits/remarks/remarks_pin') }}/"+remark_id;

    $.ajax({
          url: url,
          success: function(data){
            notify('success', 'Updated Successfully.');
            location.reload();
          },
          error: function(data){
            notify('error', 'Something went wrong!');
          }
        });

    }

});

$('.agency_remarks_delete').click(function (e) {
        e.preventDefault();
        var link = $(this).data('link');
        var msg_success = 'Delete Successfully.';
        var msg_error = 'Something went wrong!';
        swal({
            title: "Are you sure?",
            text: "You will not be able to recover this data!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Yes, delete!",
            cancelButtonText: "No, cancel!",
            closeOnConfirm: false,
            closeOnCancel: false
        });
        $('button.confirm').on('click', function () {
            $.ajax({
                url:link,
                success: function(data){
                   notify('success',msg_success);
                   location.reload();
                },
                error: function (data) {
                    notify('error',msg_error);
                }
            });
        });
    });

 function change_btn(thiss){
     $('#savepic').hide();
     $('#inppic').hide();
     $('#'+thiss).show();
  }

  function change_state(va){
     $('#state').val(va);
  }

  $('body').on('click','.set_image',function(){
     $('#imgInp').click();
  });
  function readURL(input) {
     if (input.files && input.files[0]) {
         var reader = new FileReader();
         reader.onload = function(e) {
             $('#blah').attr('src', e.target.result);
         }
         reader.readAsDataURL(input.files[0]);
             change_btn('savepic');
         change_state('saving');
     }
  }
  $("#imgInp").change(function() {
     readURL(this);
  });
  $('body').on('click','.img_form',function(){
     $('#lead_img_form').submit();
  });
    

});
</script>

@if ($message = Session::get('success'))
<script type="text/javascript">
    $(document).ready(function(){
        var msg = "{{ $message }}";
        notify('success',msg);
    });
</script>
@endif
@include('admin.elements.info_modal')
@include('agent.elements.input_modal') 

@endpush