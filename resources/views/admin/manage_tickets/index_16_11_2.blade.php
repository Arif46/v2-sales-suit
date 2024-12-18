@extends('admin.layouts.admin')

@section('content')
@push('css-head')
   {{--  <link rel="stylesheet" href="{{ asset('/assets/css/lib/datatables-net/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/datatables-net.min.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/subagent/subagent_style.css') }}">

<style type="text/css">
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

  
    .inner-box {
        display: flex;
        align-items: center; 
    }
 
    
    /*.inner-box.box-4,.inner-box.box-3,.inner-box.box-7{
        display: flex;
        align-items: center;
        text-align: center;
    }*/
    .inner-box .fa:first-child{
        margin-left: 0px;
    }

    .box-1{width: 15% !important;justify-content: center;}
    .box-2{width: 20% !important;justify-content: center;}
    .box-3{width: 20% !important;justify-content: center;}
    .box-4{width: 16% !important;justify-content: center;}
    .box-5{width: 22% !important;justify-content: center;}
    .box-6{width: 10%;justify-content: center;}
    .box-7{width: 10%;justify-content: center;}
    .box-8{width: 10%;justify-content: center;}  
    .box-9{width: 14%;justify-content: left;}
    .box-10{width:22% !important;justify-content: center;}  
     
    #align_middle {line-height: 52px;text-align: center;}

    select.form-control:not([size]):not([multiple]) {
        height: calc(29px + 3px);
        font-size: small;
    }

    .box-white .upper_box_title{
        margin-bottom: 0px;
        font-size: 1rem;
        font-weight: 600;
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
  font-family: 'Helvetica', 'Arial', sans-serif;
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

/*.btn-danger.btn-outline {
    color: #d9534f;
}

.btn-danger.btn-outline:hover {
    color: #fff;
}*/
</style>
@endpush
<div class="page-content">
    <div class="container-fluid">
        <div class="col" style="float:left;">
            <div class="row">
                <div class="col"> 
                   <div class="alert alert-info alert-dismissible fade show" role="alert" style="width:150px; height: 100px;"> 
                       <div style="margin-top:20px; color:#767676; margin-left:30px;">
                            <strong>Total Open</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $open_new }}</span> 
                       </div> 
                     
                  </div>
                </div>

                <div class="col"> 
                   <div class="alert alert-warning alert-dismissible fade show" role="alert" style="width:150px; height: 100px;"> 
                       <div style="margin-top:20px; color:#767676; margin-left:26px;">
                            <strong>Total Closed</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $closed }}</span> 
                       </div> 
                     
                  </div>
                </div>
                <div class="col"> 
                   <div class="alert alert-info alert-dismissible fade show" role="alert" style="width:150px; height: 100px;"> 
                       <div style="margin-top:20px; color:#767676; margin-left:26px;">
                            <strong>Total Fixed</strong>
                       </div>
                       <div class="mt-2 ml-4">
                            <span class="badge badge-info" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $fixed }}</span> 
                       </div> 
                     
                  </div>
                </div>
                <div class="col">
                     <div class="alert alert-success alert-dismissible fade show" role="alert" style="width:150px; height: 100px;"> 
                       <div style="margin-top:20px; color:#767676; margin-left:12px;" >
                            <strong>Total Unassigned</strong>
                       </div>
                       <div class="mt-2 ml-4">
                        <span class="badge badge-success" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:26px;">{{ $unassigned }}</span> 
                       </div> 
                     
                  </div>
                </div>
                <div class="col">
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
                </div> 
            </div> 
        </div>
        
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell"> 
                        <span class="badge badge-primary" style="background: none !important;font-size: 18px !important; font-weight: 700; padding: .5rem 0.2rem !important; color: rgb(253 137 22) !important;">Ticket List</span>
                    </div>
                    <div class="tbl-cell">
                        {{-- <a href="{{ route('admin.manage-tickets.create') }}" class="bdge badge-pill badge-info pull-right mr-5">Create new </a> --}}
                       {{--  @if(Auth::guard('admin')->user()->type== 1 || Auth::guard('admin')->user()->is_supervisor== 1) --}}
                        <span class="badge badge-info badge-pill pull-right open_modal_page mr-5 hand" data-url="{{ route('admin.modal-get',['name'=>'add_ticket_form'])}}" data-title="Create Ticket"><i class="fa fa-plus"></i> Create New</span>
                       {{--  @endif --}}
                    </div>
                </div>
            </div>
        </header>
        <section class="ticket_list">
          <table class="spacing-table">
            <thead>
              <tr>
                  <th width="7%"></th>
                  <th class="text-center" width="40%" >Subject</th>
                  <th>Ticket</th> 
                   @if(Auth::guard('admin')->user()->type ==1 || Auth::guard('admin')->user()->is_supervisor ==1) 
                  <th>Assign To</th>
                  @endif
                  @if(Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1)
                  <th></th> 
                  @endif
                  @if(Auth::guard('admin')->user()->type ==1 || Auth::guard('admin')->user()->is_supervisor ==1) 
                  <th></th>
                  @endif
                  <th class="text-center">Status</th>
                  <th class="text-center">Action</th>
              </tr>
            </thead> 
            
            <tbody>
                @if(!count($tickets)) 
                <tr>
                  <td colspan="6" class="text-center">
                    <span class="text-center text-danger">No data available !</span>
                  </td> 
                </tr>
                   
                @elseif(count($tickets) > 0)
               @foreach($tickets as $key => $row)
                @if(Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1 && $row->status !='fixed' &&  $row->status !="close")
              <tr>
                  <td width="7%">
                    @if($row->created_by_admin->attachment_id)
                    <img class="rounded-circle" src="{{ media_url($row->created_by_admin->attachment_id) }}" width="50px" height="50px" alt="Creator">
                    @else
                    <img class="rounded-circle" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="50px" height="50px">
                    @endif
                  </td>
                  <td width="40%"> {{ $row->subject }}</td>
                  <td class="text-center">#{{ $row->ticket_number }}</td>
                   
                  <td class="text-center">
                    
                  </td> 
                   
                  <td>
                     @if($row->status =="assigned")
                     <span class="number pull-right">
                        <button class="btn btn-md btn-color ticket_start" value="in_process" data-id="{{$row->id}}" data-ticket="{{ $row->ticket_number }}">Start this ticket</button> 
                     </span>
                      @endif

                      @if($row->status =="in_process")

                      <span class="number pull-right mt-2">
                        <button class="btn btn-md btn-color  ticket_finish" value="fixed" data-id="{{ $row->id }}" data-ticket="{{ $row->ticket_number }}">Finish this ticket</button>
                     </span>
                      @endif
                  </td>  
                  <td>
                       @if($row->status =="open")
                       <span class="badge badge-danger">Open</span>
                       @endif
                        @if($row->status =="assigned")
                       <span class="badge badge-danger">Assigned</span>
                       @endif
                        @if($row->status =="in_process")
                       <span class="badge badge-danger">Working</span>
                       @endif
                  </td>  
                  <td>
                      <a href="{{ route('tickets-details', $row->id) }}" target="_blank" data-toggle="tooltip" title="" data-original-title="Details" style="color: #c3c3c3;font-size: large;border-bottom: 1px solid #fff;">
                        <span class="fa fa-search mr-1"></span>
                    </a> 
                  </td>
              </tr>
              @endif


              @if(Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor ==1 && $row->status !='fixed' &&  $row->status !="close")
              <tr>
                  <td width="7%">
                    @if($row->created_by_admin->attachment_id)
                    <img class="rounded-circle" src="{{ media_url($row->created_by_admin->attachment_id) }}" width="50px" height="50px" alt="Creator">
                    @else
                    <img class="rounded-circle" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="50px" height="50px">
                    @endif
                  </td>
                  <td> {{ $row->subject }}</td>
                  <td class="text-center">#{{ $row->ticket_number }}</td>
                   @if(Auth::guard('admin')->user()->type==1 || Auth::guard('admin')->user()->is_supervisor==1)
                  <td class="text-center">
                    <select class="form-control form-control-sm status" name="status" id="status" data-id="{{$row->id}}" data-ticket="{{$row->ticket_number}}"> 
                        <option value="open" @if($row->status=='open'){{'selected'}}@endif>Open</option>
                        <option value="assigned" @if($row->status=='assigned'){{'selected'}}@endif>Assigned</option>
                        <option value="in_process" @if($row->status=='in_process'){{'selected'}}@endif>Working</option>
                        <option value="fixed" @if($row->status=='fixed'){{'selected'}}@endif>Fixed</option> 
                       {{--  <option value="close" @if($row->status=='close'){{'selected'}}@endif>Close</option> --}}
                    </select>
                  </td>
                  <td class="text-center">
                    <select class="form-control form-control-sm assigned_to" name="assigned_to" id="assigned_to" data-uid="{{$row->id}}" data-ticket="{{$row->ticket_number}}">
                        <option value="" selected="" disabled="">Not Assigned</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" @if($row->assigned_to == $user->id){{'selected'}}@endif >{{ $user->name }}</option>
                        @endforeach
                    </select>
                  </td>
                  @endif
                   
                  <td>
                     @if(Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1 && $row->status =="assigned")
                     <span class="number pull-right">
                        <button class="btn btn-md btn-color ticket_start" value="in_process" data-id="{{$row->id}}" data-ticket="{{ $row->ticket_number }}">Start this ticket</button> 
                     </span>
                      @endif

                      @if(Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1 && $row->status =="in_process")

                      <span class="number pull-right mt-2">
                        <button class="btn btn-md btn-color  ticket_finish" value="fixed" data-id="{{ $row->id }}" data-ticket="{{ $row->ticket_number }}">Finish this ticket</button>
                     </span>
                      @endif
                  </td> 
                  
                  <td>
                      
                  </td> 
                 
                  <td>
                      <a href="{{ route('tickets-details', $row->id) }}" target="_blank" data-toggle="tooltip" title="" data-original-title="Details" style="color: #c3c3c3;font-size: large;border-bottom: 1px solid #fff;">
                        <span class="fa fa-search mr-1"></span>
                    </a>
                     @if(Auth::guard('admin')->user()->type ==1 || Auth::guard('admin')->user()->is_supervisor ==1)
                      <span data-url="{{ route('admin.modal-get', ['name'=>'edit_ticket_form','ticket_id'=>$row->id])}}" data-title="{{ 'Edit Ticket No : '. $row->ticket_number }}" class="open_modal_page action_btn mr-1" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-pencil"> </i></span>
                      @endif

                      {{-- {!! Form::model($packages, ['method' => 'delete', 'route' => ['delete_ticket', $row->id], 'class' =>'q_remark_btn form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
                      {!! Form::hidden('id', $row->id) !!}
                          <span class="fa fa-trash"></span>
                      {!! Form::close() !!} --}}
                  </td>
              </tr>
              @endif


              @if(Auth::guard('admin')->user()->type ==1 && $row->status !="close")
              <tr>
                  <td width="7%">
                    @if($row->created_by_admin->attachment_id)
                    <img class="rounded-circle" src="{{ media_url($row->created_by_admin->attachment_id) }}" width="50px" height="50px" alt="Creator">
                    @else
                    <img class="rounded-circle" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="50px" height="50px">
                    @endif
                  </td>
                  <td> {{ $row->subject }}</td>
                  <td class="text-center">#{{ $row->ticket_number }}</td>
                   @if(Auth::guard('admin')->user()->type==1 || Auth::guard('admin')->user()->is_supervisor==1)
                  <td class="text-center">
                    <select class="form-control form-control-sm status" name="status" id="status" data-id="{{$row->id}}" data-ticket="{{$row->ticket_number}}"> 
                        <option value="open" @if($row->status=='open'){{'selected'}}@endif>Open</option>
                        <option value="assigned" @if($row->status=='assigned'){{'selected'}}@endif>Assigned</option>
                        <option value="in_process" @if($row->status=='in_process'){{'selected'}}@endif>Working</option>
                        <option value="fixed" @if($row->status=='fixed'){{'selected'}}@endif>Fixed</option> 
                       {{--  <option value="close" @if($row->status=='close'){{'selected'}}@endif>Close</option> --}}
                    </select>
                  </td>
                  <td class="text-center">
                    <select class="form-control form-control-sm assigned_to" name="assigned_to" id="assigned_to" data-uid="{{$row->id}}" data-ticket="{{$row->ticket_number}}">
                        <option value="" selected="" disabled="">Not Assigned</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}" @if($row->assigned_to == $user->id){{'selected'}}@endif >{{ $user->name }}</option>
                        @endforeach
                    </select>
                  </td>
                  @endif
                   
                  <td>
                     @if(Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1 && $row->status =="assigned")
                     <span class="number pull-right">
                        <button class="btn btn-md btn-color ticket_start" value="in_process" data-id="{{$row->id}}" data-ticket="{{ $row->ticket_number }}">Start this ticket</button> 
                     </span>
                      @endif

                      @if(Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1 && $row->status =="in_process")

                      <span class="number pull-right mt-2">
                        <button class="btn btn-md btn-color  ticket_finish" value="fixed" data-id="{{ $row->id }}" data-ticket="{{ $row->ticket_number }}">Finish this ticket</button>
                     </span>
                      @endif
                  </td> 
                  @if(Auth::guard('admin')->user()->type ==1 && $row->status =='fixed') 
                  <td>
                      <div class="dropdown mr-5">
                         <button class="btn btn-md btn-danger btn-outline dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Close/Reopen</button>
                          <div class="dropdown-menu" aria-labelledby="dropdownMenuButton"> 
                           <a class="dropdown-item status-dropdown" data-ticket="{{$row->ticket_number}}" href="{{ route('ticket-close-status-update', ['ticket_id'=>$row->id]) }}">Close</a> 
                            <a class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$row->id])}}" data-title="Reopen Ticket">Reopen</a>
                          </div>
                      </div> 
                  </td>
                  @endif
                 
                  <td>
                      <a href="{{ route('tickets-details', $row->id) }}" target="_blank" data-toggle="tooltip" title="" data-original-title="Details" style="color: #c3c3c3;font-size: large;border-bottom: 1px solid #fff;">
                        <span class="fa fa-search mr-1"></span>
                    </a>
                     @if(Auth::guard('admin')->user()->type ==1 || Auth::guard('admin')->user()->is_supervisor ==1)
                      <span data-url="{{ route('admin.modal-get', ['name'=>'edit_ticket_form','ticket_id'=>$row->id])}}" data-title="{{ 'Edit Ticket No : '. $row->ticket_number }}" class="open_modal_page action_btn mr-1" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-pencil"> </i></span>
                      @endif

                      {{-- {!! Form::model($packages, ['method' => 'delete', 'route' => ['delete_ticket', $row->id], 'class' =>'q_remark_btn form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
                      {!! Form::hidden('id', $row->id) !!}
                          <span class="fa fa-trash"></span>
                      {!! Form::close() !!} --}}
                  </td>
              </tr>
              @endif
              @endforeach 
            </tbody>
            @endif
          </table>
        </section>  
    </div><!--.container-fluid-->
</div><!--.page-content--> 
 
@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
   {{--  <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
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
                text: "Do you want to change Ticket #"+ticket_number+" ?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn btn-sm btn-danger",
                cancelButtonClass: 'btn btn-sm btn-light',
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
                    text: "Do you want to change Ticket #"+ticket_number+" ?",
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
               var ticket_number = $(this).data('ticket');
               urll = "{{ url('admin/admins/manage-tickets/assign')}}/"+id+"/"+asign;
               var msg_success = 'Assigned Successfully.';
               var msg_error = 'Something went wrong!';

                swal({
                    title: "Are you sure?", 
                    text: "Do you want to change Ticket #"+ticket_number+" ?", 
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-sm btn-danger",
                    cancelButtonClass: 'btn btn-sm btn-info',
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
                    text: "Do you want to change Ticket #"+ticket_number+" ?", 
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
                    text: "Do you want to change Ticket #"+ticket_number+" ?", 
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
              var value =$(this).val();

              var ticket_number =$(this).data('ticket');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id,
                'status':value
             }  
             swal({
                  title: "Are you sure?", 
                  text: "Do you want to start Ticket #"+ticket_number+" ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-sm btn-danger",
                  cancelButtonClass: 'btn btn-sm btn-light',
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
              var value =$(this).val();

              var ticket_number =$(this).data('ticket');

              var form_data={
                _token:"{{ csrf_token() }}",
                'id':id,
                'status':value
             }  
             swal({
                  title: "Are you sure?", 
                  text: "Do you want to finish Ticket #"+ticket_number+" ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-sm btn-danger",
                  cancelButtonClass: 'btn btn-sm btn-light',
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
                  text: "The Ticket #"+ticket_number+" is resolved and close it ?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-sm btn-danger",
                  cancelButtonClass: 'btn btn-sm btn-light',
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