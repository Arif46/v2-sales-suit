@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<style type="text/css">
    /*ul.pagination {
        margin:10px 15px 25px;
    }

    ul.pagination li {
        display: inline;
        font-size: 12px;
        font-weight: bold;
    }

    ul.pagination li a {

        color: black;
        padding: 10px 15px;
        text-decoration: none;
        transition: background-color .3s;
        border: 1px solid #eceff4;
        border-radius: 50%;
        margin: 5px;
    }

    ul.pagination li a.active {
        background-color: #4CAF50;
        padding: 10px 15px;
        margin: 4px;
        color: white;
        border: 1px solid #eceff4;
        border-radius: 50%;
        cursor: default;
    }

    ul.pagination li.active {
        background: #00a8ff;
        color: #ffffff;
        padding: 10px 15px;
        border-radius: 50%;
        margin: 5px;
    }

    ul.pagination li a:hover {background-color: #eceff4;}

    ul.pagination li.disabled {
        color: #a9a9a9;
        padding: 10px 15px;
        border: 1px solid #eceff4;
        border-radius: 50%;
        margin: 4px;
        cursor: default;
    }
    ul.pagination li span {
        cursor: default;
    }*/

    .search_filter_box {
        width: 100%;
        float: left;
        padding: 15px 15px 15px 15px;
        background: #fbfbfb !important;
        margin-bottom: 15px;
        border-radius: 5px;
    }
    .search_filter_box .form-group {
        margin-right: 8px;
        margin-bottom: 0px;
    }

    .form-control {
        font-size: 13px;
    }
    select.form-control:not([size]):not([multiple]){
        height: 33px !important;
    }

    .applyBtn {
        background-color: #2e58a6 !important;
        border-width: 1px !important;
        border-color: #2e58a6 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 0 12px !important;
        height: 28px;
        margin-bottom: 3px;
    }
    .applyBtn:hover {
        background-color: #fff !important;
        border-color: #2e58a6 !important;
        color: #2e58a6 !important;
    }
    .clear_btn {
        background-color: #ffc107 !important;
        border-width: 1px !important;
        border-color: #ffc107 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 2px 12px !important;
        height: 27px;
        display: inline-block;
        margin-bottom: 3px;
    }
    .clear_btn div {
        position: relative;
        top: 3px;
        font-size: 14px;
        letter-spacing: .5px;
    }

    .clear_btn a{ 
        color: #fff !important; 
    }

    .divTable{
        display: table;
        width: 100%;
    }
    .divTableRow {
        display: table-row;
    }

    .divTableCell{
        font-weight: 500;
        font-size: 12px;
        border: 1px solid #e9ecef;
        border-bottom: 0;
        background-color: #f6f8fa;
        /* padding: 6px 10px; */
    }

    .btn_excel {
        background-color: #dedbf1 !important;
        border-width: 1px !important;
        border-color: #dedbf1 !important;
        color: #2e1153 !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        height: 25px;
    }
    /*.btn_excel:hover {
        background-color: #fff !important;
        border-color: #0e7e77 !important;
        color: #0e7e77 !important;05a8cc
    }

    .excel_icon{
        color: #fff !important;
    }

    .excel_icon:hover{
        color: #05a8cc !important;
    }*/

 /*'''''''''''''''''''''*/

     .filter_top_part {
        background: #dedbf1;
        border-radius: 0.25rem;
        padding: 10px 10px 15px;
    }

    .filter_top_part .form-label {
        color: #5d5d5d !important;
        font-size: 12px;
        font-weight: 600;
    }

    .filter_top_part .form-group {
        margin-bottom: 0;
    }

    .box-white{
     float: unset;
    }

    .counter_part {
          display: flex;
          width: 100%;
      }
      .counter_part .left {
          width: 80%;
      }

      .counter_part .right {
          width: 20%;
      }

      .counter_part .right .cancel_button .fa-refresh {
          padding: 5px 8px;
      }

      .counter_part .right .cancel_button {
          margin-right: 0 !important;
          padding: 0;
          margin-left: 5px;
      }

      .cancel_button {
          background-color: #ffc107;
          border-width: 1px;
          border-color: #ffc107;
          color: #fff;
          border-radius: 30px;
          padding: 0 15px;
          height: 28px;
          font-size: .9rem;
          margin-right: 8px !important;
      }


      .top_btn_part{
        display: flex;
        margin-left: auto;
        width: fit-content;
        top: -12px;
        position: relative;
      }
      .dateNicon input{
        background: #fff !important;
        border-right: none;
    }
    .dateNicon .input-group-addon{
        padding: 0 3px;
        border-left: none;
        background: #fff;
    }
    .list_table .round_btn_groups {
        display: flex;
        justify-content: center;
    }
    .list_table .round_btn_groups .action_dropdown {
        margin: 0 4px;
    }
    .top_part_status_name {
        border-radius: 20px;
        /*padding: 4px 22px 4px 12px;*/
        padding: 1px 22px 1px 10px;
        font-size: 11px;
        font-weight: 400;
        line-height: 1.3;
        letter-spacing: .2px;
        top: 0;
        position: relative;
        width: max-content;
        display: flex;
        margin: 0 auto;
    }
    .top_part_status .dropdown .dropdown-toggle{
      margin-left: 5px;
      cursor: pointer;

      top: 0px !important;
      position: relative;
    }
    .top_part_status .dropdown .dropdown-menu.show{
      margin-left: -55px;
      min-width: auto;
      padding: 0;
      margin-top: 3px;
      text-align-last: left;
    }
    .top_part_status .dropdown .dropdown-menu.show .dropdown-item{
      background: #dedbf1;
      color: #2e1153;
      font-size: 12px;
      border: none;
    }
    .top_part_status .dropdown .dropdown-menu.show .dropdown-item:hover{
      background: #2e1153;
      color: #fff !important;
    }
    .top_part_status .dropdown .dropdown-menu.show .activate{
      background: #2e1153;
      color: #fff;
    }
    .top_part_status .dropdown .dropdown-menu.show .dropdown-item:first-child{
      border-top-left-radius: .25rem;
      border-top-right-radius: .25rem;
    }
    .top_part_status .dropdown .dropdown-menu.show .dropdown-item:last-child{
      border-bottom-left-radius: .25rem;
      border-bottom-right-radius: .25rem;
    }
    .top_part_status .dropdown .dropdown-toggle::after{
      display: none;
    }
    .pagination li {
        min-width: 20px;
        min-height: 20px;
        padding: 3px 10px;
        text-align: center;
        font-size: 14px;
        margin: 0 4px;
        background: #dedbf1;
    }
    .pagination li.active{
        background: #2e1153;
        color: #fff;
    }
    .pagination li:first-child, .pagination li:last-child{
        background: #f5f4fd;
    }
    .pagination{
        display: flex;
        margin: 20px 0 10px !important;
    }

    .submit_button > a{
        color: #fff;
    }

    .submit_button:hover a{
        color: #2e1153;
    }
</style>

<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css') }}">

@endpush
<div class="page-content pr-3" style="padding-top: 90px;">

      @include('admin.invoice.sub_menu_nav')

    <div class="container-fluid">
        <div class="row">

            <div class="col-md-12 text-right">
                <div class="top_btn_part">
                    <button class="btn submit_button">
                        <a href="{{ route('admin.emcamp.email-campaign-list') }}" >
                           Back
                        </a>
                    </button>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.emcamp.import-email') }}" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="card p-2">
                        {{ csrf_field() }}

                        <div class="row">
                            <div class="col-12 form-group">
                                <label class="form-label" for="">Campaign Name <span class="text-red">*</span></label>
                                <input type="text" class="form-control" name="campaign_name" placeholder="Enter Campaign Name">
                            </div>
                            <div class="col-12 form-group">
                                <label class="form-label" for="">Email</label>
                                <input type="Email" class="form-control" name="email" placeholder="Enter Email">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 form-group">
                                <label class="form-label" for="">Import File</label>
                                <input type="file" class="form-control form-control-sm" name="email_data">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-2">
                        {{ csrf_field() }}

                        <div class="row">
                            <div class="col-12 form-group">
                                <label class="form-label" for="">Section Title <span style="color: red">*</span></label>
                                <input type="text" class="form-control form-control-sm" name="section_title" placeholder="Section Title">
                            </div>
                            <div class="col-12 form-group">
                                <label class="form-label" for="">Body Text <span style="color: red">*</span></label>
                                <input type="Email" class="form-control" name="email" placeholder="Enter Email">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 form-group">
                                <label class="form-label" for="">Section Title</label>
                                <input type="text" class="form-control form-control-sm" name="section_title" placeholder="Section Title">
                            </div>
                            <div class="col-12 form-group text-right">
                                <button type="submit" class="btn submit_button ml-2" style="margin-top: 31px;">
                                    Save as Draft
                                </button>
                                <button type="submit" class="btn submit_button ml-2" style="margin-top: 31px;">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div><!--.page-content-->



@push('scripts')
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js') }}"></script>


<script type="text/javascript">
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
<script type="text/javascript">
$(function(){

    // $('#filterBtn').click(function(){
    //     //alert('ok');
    //   if ($('input[value=""]').length > 0) {
    //     //console.log('some fields are empty!')
    //     pop_up_msg('some fields are empty!');
    //     return false; 
    //   }
    // });

    $('.payment_method').on('click', function(e){ 

              var self =$(this); 
              var id =$(this).data('id'); 
              var change_method =$(this).data('sval');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id, 
                'payment_method':change_method, 
             }  
             swal({
                  title: "Are you sure?", 
                  text: "Do you want to change method of payment ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-md btn-danger",
                  cancelButtonClass: 'btn btn-md btn-light',
                  confirmButtonText: "Yes"
                }, function(isConfirm){

                     if(isConfirm) {
                         $.post("{{ route('admin.ajax-post', ['name'=>'payment_method'])}}" ,form_data).done(function(res){ 

                              pop_up_msg(res.msg);
                              window.location.reload();

                        }).fail(function(error){

                              let msg='Sorry!, form submission failed try again later.';

                              if(error.responseJSON.msg){
                                  msg=error.responseJSON.msg;
                              }

                              pop_up_msg(msg, 'error');  
                        }); 
                     } 
                }); 
        });

    $(".date").flatpickr({
        maxDate : "today",
        dateFormat:"d M Y",
    });

    $("#invoice_date,#expire_date,#payment_date,#renewal_date").flatpickr({
        // maxDate : "today",
        dateFormat:"d M Y",
        mode: "range"
    });

    

    // var expired_date_to=$("#date_to").flatpickr({
    //     maxDate : "today",
    //     dateFormat:"d M Y"
    // });

    // $("#date_from").flatpickr({
    //   dateFormat: "d M Y",
    //   maxDate: "today",
    //   onChange:function(selectedDates, dateStr, instance){
    //     expired_date_to.config.minDate=dateStr;
    //     // $(".expired_date_to").flatpickr({
    //     //     dateFormat: "d M Y",
    //     //     minDate: dateStr
    //     // });
    //   }
    // });

});
</script>
@endpush
@endsection