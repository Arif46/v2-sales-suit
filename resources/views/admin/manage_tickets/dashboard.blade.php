@push('title') Token Dashbord || @endpush
@extends('admin.layouts.admin')

@section('content')
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/subagent/subagent_style.css') }}">

<style type="text/css">

    body{
      font-family: 'Proxima Nova', sans-serif;
    }
    .pagination {
       display: inline-flex;
    }
    .pagination li{ 
        padding: 3px 7px;
    }
    .pagination li.active{
        background: #00a8ff; 
        color: #fff;
        border-radius: 3px;
    }
 

    select.form-control:not([size]):not([multiple]) {
        height: calc(29px + 3px);
        font-size: small;
    } 

    .q_remark_btn {
        padding: 5px;
        border: 1px solid #333;
        float: right;padding: 5px;
        background: #fff;
        border: 1px solid skyblue;
        padding: 3px 5px 1px 5px;
        z-index: 1;
        border-radius: 50%;
        font-size: 10px;
        cursor: pointer;
    }

    .action_btn {  
        background: #fff;
        border: 1px solid skyblue;
        padding: 3px 5px 1px 5px;
        z-index: 1;
        border-radius: 50%;
        font-size: 10px;
        cursor: pointer; 
        height: 20px;
        width: 20px;  
    }

.spacing-table { 
  font-size: 15px;
  border-collapse: separate;
  table-layout: fixed;
  width: 100%;
  border-spacing: 0 5px; /* this is the ultimate fix */
}
.spacing-table th {
  text-align: left;
  padding: 5px 15px;
  background-color: #dfdfdf;
}
.spacing-table td {
  border-width: 3px 0;
  /*width: 50%;*/
  border-color: #dddddd;
  border-style:1px solid;
  background-color: #fff;
  color: #000;
  padding: 5px 15px;
}
.spacing-table td:first-child {
  border-left-width: 3px;
  /*border-radius: 5px 0 0 5px;*/
}
.spacing-table td:last-child {
  border-right-width: 3px;
  /*border-radius: 0 5px 5px 0;*/
}
.spacing-table thead {
  display: table;
  table-layout: fixed;
  width: 100%;
}
.spacing-table tbody {
  display: table;
  table-layout: fixed;
  width: 100%;
  border-spacing: 0 10px;
}

.btn-color{
  background-color: #008000;
}

.btn-color:hover {
    color: #008000;
    background-color: #fff;
    border-color: #008000; /*set the color you want here*/
}

.btn-info2{
  background-color: #0a4e56 !important;
  color: #fff !important;
  border-color:#0a4e56 !important; 
}

.btn-ticket{ 
  background-color: #2e58a6 !important;
  color: #fff !important;
  border-color:#2e58a6 !important;
} 

.btn-ticket:hover{
  color: #2e58a6 !important;
  background-color: #fff !important;
  border-color: #2e58a6 !important; 
}
 

.btn-ticket-rounded{ 
  border-radius:25px;
}

.btn-info2:hover{
  color: #0a4e56 !important;
  background-color: #fff !important;
  border-color: #0a4e56 !important; 
}

.btn.dropdown-toggle:after {
    top: 2px;
    position: static;
}

.text-left {
    text-align: left !important;
}

.spacing-table tr th{
  font-weight: bold;
    font-size: 12px;
    border: 1px solid #e9ecef;
    border-bottom: 0;
    background-color: #f6f8fa;
    padding: 6px 10px;
}
.spacing-table tr td{
  font-size: 13px;
  border: 1px solid #e9ecef;
}
.btn.close_drop:after {
  display: none;
}
  .btn.close_drop{
    padding: 0;
  border: none;
  background: none;
  }
  .btn.close_drop:focus{
    background: #fff;
  }
  .priority{
    padding:5px 8px; 
    color:#ffffff;
    font-size: 10px;
    border-radius:4px; 
    text-transform: uppercase;
  }
</style>
@endpush
<div class="page-content" style="padding-top: 150px;">
    <div class="container-fluid">

       <header class="section-header p-0">
            <div class="tbl ml-2">
                <div class="tbl-row">
                    <div class="tbl-cell"> 
                        <h2 style="font-size: 1rem;color: rgb(98, 95, 139);"><strong>Token Summery</strong></h2>
                    </div> 
                </div>
            </div>
        </header>
        <div class="col mt-5">
            <div class="row">
                <div class="col"> 
                   <div class="alert alert-info alert-dismissible fade show" role="alert" style="width:150px; height: 100px;"> 
                    @if(Auth::guard('admin')->user()->is_supervisor !=1) 
                      <div style="margin-top:20px; color:#767676; margin-left:43px;">
                            <strong>Open</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ '--' }}</span> 
                       </div> 
                   
                    @else
                    <a href="{{ route('admin.manage-tickets.status_wise_token_list',  ['open'=>'open'])}}">
                      <div style="margin-top:20px; color:#767676; margin-left:43px;">
                            <strong>Open</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $open }}</span> 
                       </div> 
                    </a>

                    @endif 
                  </div>
                </div>

                <div class="col">
                     <div class="alert alert-success alert-dismissible fade show" role="alert" style="width:150px; height: 100px;">
                      @if(Auth::guard('admin')->user()->is_supervisor !=1)
                     <a href="{{ route('admin.manage-tickets.status_wise_token_list',  ['assigned'=>'assigned'])}}"> 
                       <div style="margin-top:20px; color:#767676; margin-left:36px;" >
                            <strong>Assigned</strong>
                       </div>
                       <div class="mt-2 ml-4">
                        <span class="badge badge-success" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $user_wise_assigned_total }}</span> 
                       </div> 
                     </a>

                     @else 
                      <a href="{{ route('admin.manage-tickets.status_wise_token_list',  ['assigned'=>'assigned'])}}"> 
                       <div style="margin-top:20px; color:#767676; margin-left:36px;" >
                            <strong>Assigned</strong>
                       </div>
                       <div class="mt-2 ml-4">
                        <span class="badge badge-success" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $assigned }}</span> 
                       </div> 
                     </a>

                     @endif
                     
                  </div>
                </div>

                <div class="col"> 
                   <div class="alert alert-warning alert-dismissible fade show" role="alert" style="width:150px; height: 100px;">
                     @if(Auth::guard('admin')->user() && Auth::guard('admin')->user()->is_supervisor !=1)
                    <a href="{{ route('admin.manage-tickets.status_wise_token_list',  ['working'=>'working'])}}"> 
                        <div style="margin-top:20px; color:#767676; margin-left:36px;">
                            <strong>Working</strong>
                        </div>
                       <div class="mt-2 ml-4">
                          <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $user_wise_start_total }}</span> 
                       </div>
                    </a>
                    @else
                    <a href="{{ route('admin.manage-tickets.status_wise_token_list',  ['working'=>'working'])}}"> 
                        <div style="margin-top:20px; color:#767676; margin-left:36px;">
                            <strong>Working</strong>
                        </div>
                       <div class="mt-2 ml-4">
                          <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $working }}</span> 
                       </div>
                    </a>
                    @endif  
                  </div>
                </div>
                <div class="col"> 
                   <div class="alert alert-info alert-dismissible fade show" role="alert" style="width:150px; height: 100px;">
                    @if(Auth::guard('admin')->user()->is_supervisor !=1)
                    <a href="{{ route('admin.manage-tickets.status_wise_token_list',  ['fixed'=>'fixed_and_close'])}}">  
                       <div style="margin-top:20px; color:#767676; margin-left:42px;">
                            <strong>Fixed</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $user_wise_fixed_close_total }}</span> 
                       </div> 
                     </a>
                     @else
                     <a href="{{ route('admin.manage-tickets.status_wise_token_list',  ['fixed'=>'fixed_and_close'])}}">  
                       <div style="margin-top:20px; color:#767676; margin-left:42px;">
                            <strong>Fixed</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $fixed_close_total }}</span> 
                       </div> 
                     </a>
                     @endif
                     
                  </div>
                </div>

                <div class="col"> 
                   <div class="alert alert-danger alert-dismissible fade show" role="alert" style="width:150px; height: 100px;">

                     @if(Auth::guard('admin')->user()->is_supervisor !=1)
                     <a href="{{ route('admin.manage-tickets.status_wise_token_list',  ['reopened'=>'reopened'])}}">  
                       <div style="margin-top:20px; color:#767676; margin-left:26px;">
                            <strong>Reopened</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $user_wise_reopen_total }}</span> 
                       </div> 
                     </a>
                     @else

                     <a href="{{ route('admin.manage-tickets.status_wise_token_list',  ['reopened'=>'reopened'])}}">  
                       <div style="margin-top:20px; color:#767676; margin-left:26px;">
                            <strong>Reopened</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $reopen }}</span> 
                       </div> 
                     </a>

                     @endif
                     
                  </div>
                </div>
                
               {{--  <div class="col">
                     <div class="alert alert-danger alert-dismissible fade show" role="alert" style="width:150px; height: 100px;"> 
                       <div style="margin-top:20px; color:#767676; margin-left:20px;" >
                            <strong>Average Time</strong>
                       </div>
                       <div class="mt-2 ml-3"> 
                           <span class="badge badge-danger" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:30px;">
                              @if($avg_time > 0 )
                                {{ @$avg_time }} 
                              @else
                                {{ '0'}}
                              @endif
                         </span>  Hours
                       </div> 
                     
                  </div>
                </div> --}} 
            </div>  
        </div>
        <div class="clearfix"></div> 
        <div class="col-lg-12 mt-5">
          <section class="">
            <div class="">
              @if($user_last_activity->isNotEmpty())
              <table id="" class="display table table-striped table-bordered" cellspacing="0" width="100%" style="font-size:12px;">
                <thead>
                <tr>   
                  <th width="40%">Activity</th>
                  <th width="10%">Last Activity</th>  
                </tr>
                </thead>
                <tbody>
                  @if(Auth::guard('admin')->user()->is_supervisor !=1)
                  @foreach($user_last_activity_user_wise as $key=>$row)
                    <tr> 
                        <td class="text-left font-weight-bold">
                            @if($row->creator_type=='agent')
                              {{ $row->activity_user_agent ? $row->activity_user_agent->name :'' }} {{@$row->summary }}
                            @elseif($row->creator_type=='applyuser')
                              {{ $row->activity_user_applyuser ? $row->activity_user_applyuser->name :'' }} {{ $row->summary }}
                            @elseif($row->creator_type=='admin')
                              {{ $row->activity_user ? $row->activity_user->name :'' }} {{ $row->summary }}
                            @elseif($row->creator_type=='franchise')
                              {{ $row->activity_user_franchise ? $row->activity_user_franchise->name :'' }} {{ $row->summary }}
                            @endif
                        </td>   
                        <td class="text-left"> 
                          {{ Carbon\Carbon::parse($row->created_at)->setTimezone(admin_local_tz())->diffForHumans() }} 
                        </td> 
                        
                    </tr>
                    @endforeach
                    @else
                    @foreach($user_last_activity as $key=>$row)
                    <tr> 
                        <td class="text-left font-weight-bold">
                            @if($row->creator_type=='agent')
                              {{ $row->activity_user_agent ? $row->activity_user_agent->name :'' }} {{@$row->summary }}
                            @elseif($row->creator_type=='applyuser')
                              {{ $row->activity_user_applyuser ? $row->activity_user_applyuser->name :'' }} {{ $row->summary }}
                            @elseif($row->creator_type=='admin')
                              {{ $row->activity_user ? $row->activity_user->name :'' }} {{ $row->summary }}
                            @elseif($row->creator_type=='franchise')
                              {{ $row->activity_user_franchise ? $row->activity_user_franchise->name :'' }} {{ $row->summary }}
                            @endif
                        </td>   
                        <td class="text-left"> 
                          {{ Carbon\Carbon::parse($row->created_at)->setTimezone(admin_local_tz())->diffForHumans() }} 
                        </td> 
                        
                    </tr>
                    @endforeach
                    @endif
                </tbody> 
              </table>
              @endif
            </div>
          </section>
        </div>  
       
    </div><!--.container-fluid-->
</div><!--.page-content--> 
 
@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
   {{--  <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

     <script type="text/javascript">
       setTimeout(function(){
           location.reload();
       },300000); // 10000 milliseconds means 10 seconds.
    </script>
    
    <script type="text/javascript">
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
            $("input[type='checkbox']").rcSwitcher();
            // $('.table').DataTable();


        });
        $('.modal_view').on('click', function(){
            var link = $(this).data('link');
            modal_call('Level Details',link); //modal_call(title,route);
        });

        $("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
                var id = $(this).data('id');
                var urll="{{ url('admin/default-remarks/status') }}/"+id;
                var msg_success = 'Status Updated Successfully.';
                var msg_error = 'Something went wrong!';
                $.ajax({
                    url:urll,
                    success: function(data){
                       notify('success',msg_success);
                    },
                    error: function (data) {
                        notify('error',msg_error);
                    }
                });
            },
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
    @if ($message = Session::get('success'))
    <script type="text/javascript">
        $(document).ready(function(){
            var msg = "{{ $message }}";
            notify('success',msg);
        });
    </script>
    @endif

    <script type="text/javascript">
        $(function(){

          //Status schanges confirmation
        $('.status-dropdown').on('click', function(event){

            event.preventDefault();
            let url=$(this).attr('href');
            var ticket_number = $(this).data('ticket'); 

            swal({
                title: "Are you sure?", 
                text: "Do you want to close ticket #"+ticket_number+" ?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn btn-md btn-danger",
                cancelButtonClass: 'btn btn-md btn-light',
                confirmButtonText: "Yes"
            }, function(isConfirm){

                if(isConfirm) window.location.href=url;

            });

        });
        //End of status change confirmation

            $('.product_id').on('change', function(e){ 

               var asign = $(this).val(); 
               var id =  $(this).data('id'); 
               var ticket_number = $(this).data('ticket'); 
               urll = "{{ url('admin/admins/manage-tickets/product')}}/"+id+"/"+asign;
               var msg_success = 'Product updated Successfully.';
               var msg_error = 'Something went wrong!';

                swal({
                    title: "Are you sure?", 
                    text: "Do you want to change ticket #"+ticket_number+" ?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-sm btn-danger",
                    cancelButtonClass: 'btn btn-sm btn-light',
                    confirmButtonText: "Yes"
                }, function(isConfirm){

                     if(isConfirm) {
                         $.ajax({
                            url:urll,
                            success: function(data){
                               notify('success',msg_success);
                               window.location.reload();
                            },
                            error: function(data){
                                notify('error',msg_error);
                            }
                        });
                     }

                });
               

            });

            $('.assigned_to').on('change', function(e){ 
                
               var asign = $(this).val();  
               var id =  $(this).data('uid');
               var ticket_number =$(this).data('ticket');  
               var name = ($(this).find(':selected').data("name")); 
               
               urll = "{{ url('admin/admins/manage-tickets/assign')}}/"+id+"/"+asign;
               var msg_success = " #"+ticket_number+" ticket assigned \""+name+"\" Successfully.";
               var msg_error = 'Something went wrong!';

                swal({
                    title: "Are you sure?", 
                    text: "Do you want to assign ticket #"+ticket_number+" to "+name+"?", 
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-md btn-danger",
                    cancelButtonClass: 'btn btn-md btn-info',
                    confirmButtonText: "Yes"
                }, function(isConfirm){

                    if(isConfirm) {
                        $.ajax({ 
                            url:urll,
                            success: function(data){
                                notify('success',msg_success);
                                window.location.reload();
                            },
                            error: function(data){
                                notify('error',msg_error);
                            }
                             
                        });
                    }

                }); 
            }); 

            $('.assisting').on('change', function(e){ 
                
               var asign = $(this).val();  
               var id =  $(this).data('uid');
               var ticket_number =$(this).data('ticket');
               urll = "{{ url('admin/admins/manage-tickets/assisting')}}/"+id+"/"+asign;
               var msg_success = 'Assigned Successfully.';
               var msg_error = 'Something went wrong!';

                swal({
                    title: "Are you sure?", 
                    text: "Do you want to change ticket #"+ticket_number+" ?", 
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-sm btn-danger",
                    cancelButtonClass: 'btn btn-sm btn-light',
                    confirmButtonText: "Yes"
                }, function(isConfirm){

                    if(isConfirm) {
                        $.ajax({ 
                            url:urll,
                            success: function(data){
                                notify('success',msg_success);
                                window.location.reload();
                            },
                            error: function(data){
                                notify('error',msg_error);
                            }
                             
                        });
                    }

                }); 
            }); 


            $('.status').on('change', function(e){
               var asign = $(this).val(); 
               var id =  $(this).data('id');
               var ticket_number = $(this).data('ticket');
               urll = "{{ url('admin/admins/manage-tickets/status')}}/"+id+"/"+asign;
               var msg_success = 'Status changed Successfully.';
               var msg_error = 'Something went wrong!';

                swal({
                    title: "Are you sure?", 
                    text: "Do you want to change ticket #"+ticket_number+" ?", 
                    // \""+item.product_name+"\". 
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-sm btn-danger",
                    cancelButtonClass: 'btn btn-sm btn-light',
                    confirmButtonText: "Yes"
                }, function(isConfirm){

                    if(isConfirm){
                        $.ajax({
                            url:urll,
                            success: function(data){
                               notify('success',msg_success);
                               window.location.reload();
                            },
                            error: function(data){
                                notify('error',msg_error);
                            }
                        });
                    }

                }); 

            });

              // Ticket status change on in-process

          $('.ticket_start').on('click', function(e){ 

              var self =$(this); 
              var id =$(this).data('id');
              //var value =$(this).val(); 

              var ticket_number =$(this).data('ticket');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id,
                //'status':value
             }  
             swal({
                  title: "Are you sure?", 
                  text: "Do you want to start working on the ticket #"+ticket_number+" ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-md btn-danger",
                  cancelButtonClass: 'btn btn-md btn-light',
                  confirmButtonText: "Yes"
                }, function(isConfirm){

                     if(isConfirm) {
                         $.post("{{ route('admin.ajax-post', ['name'=>'ticket_start_update'])}}" ,form_data).done(function(res){ 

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


          // Ticket status change on finish

          $('.ticket_finish').on('click', function(e){ 

              var self =$(this); 
              
              var id =$(this).data('id');
              //var value =$(this).val();

              var ticket_number =$(this).data('ticket');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id,
                //'status':value
             }  
             swal({
                  title: "Are you sure?", 
                  text: "Do you want to finish working on the ticket #"+ticket_number+" ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-md btn-danger",
                  cancelButtonClass: 'btn btn-md btn-light',
                  confirmButtonText: "Yes"
                }, function(isConfirm){

                     if(isConfirm) {
                         $.post("{{ route('admin.ajax-post', ['name'=>'ticket_finish_update'])}}" ,form_data).done(function(res){ 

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

          


          // Ticket status change on close

          $('.ticket_close').on('click', function(e){ 

              var self =$(this); 
              
              var id =$(this).data('id');
              var value =$(this).val();

              var ticket_number =$(this).data('ticket');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id,
                'status':value
             }  
             swal({
                  title: "Are you sure?", 
                  text: "The ticket #"+ticket_number+" is resolved and close it ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-md btn-danger",
                  cancelButtonClass: 'btn btn-md btn-light',
                  confirmButtonText: "Yes"
                }, function(isConfirm){

                     if(isConfirm) {
                         $.post("{{ route('admin.ajax-post', ['name'=>'ticket_close_update'])}}" ,form_data).done(function(res){ 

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

        });
        
    </script>

    <script type="text/javascript">
       
    </script>
    @include('admin.elements.info_modal')
@endpush
@endsection
