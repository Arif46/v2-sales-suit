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
                                {{ $avg_time }} 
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
                        <span class="badge badge-info badge-pill pull-right open_modal_page mr-5 hand" data-url="{{ route('admin.modal-get',['name'=>'add_ticket_form'])}}" data-title="Create Ticket"><i class="fa fa-plus"></i> Create new</span>
                    </div>
                </div>
            </div>
        </header>
        <section class="student_list">
            <div class="bordered-box">
                <div class="inner-box box-1" style="color: rgb(98, 95, 139);">Ticket ID</div>
                <div class="inner-box box-2 text-left" title="Assigned" style="color: rgb(98, 95, 139);">
                    Title
                </div>
                <div class="inner-box box-3" style="color: rgb(98, 95, 139);">Product</div>
                <div class="inner-box box-4 text-center" style="color: rgb(98, 95, 139);">Status</div>
                <div class="inner-box box-5" style="color: rgb(98, 95, 139);">Assign To</div>
                <div class="inner-box box-10" style="color: rgb(98, 95, 139);">Assisting</div>
                <div class="inner-box box-6" class="width-5" style="color: rgb(98, 95, 139);">Start</div>
                <div class="inner-box box-7" style="color: rgb(98, 95, 139);">End</div>
                <div class="inner-box box-8" style="color: rgb(98, 95, 139);">Duration</div> 
                <div class="inner-box box-9" style="color: rgb(98, 95, 139);">Action</div> 
            </div>
                @foreach($tickets as $key => $row)
                <div class="bottom-box">
                    <div class="bordered-box">
                        <div class="inner-box box-1">
                            <div style="float: left; width: 100%;color: rgb(98, 95, 139);">
                            <a title="Ticket NO: {{ $row->ticket_number }}" href="{{ route('manage-tickets-details', $row->id) }}">{{ $row->ticket_number }}</a>
                            
                            @if($row->ticket_priority)
                            <div>
                                <input type="color" disabled value="{{ $row->ticket_priority->color }}" style="border-color:#ffffff;" title="{{ $row->ticket_priority->name}}">
                                 
                            </div>
                            @endif
                            
                            @if($row->creator_agent)
                            <div>
                                <span>{{ $row->creator_agent->name }}</span>
                            </div>
                            @endif 
                        </div>
                        </div>
                         <div class="inner-box box-2 text-left">
                             {{ $row->subject }}
                         </div>
                          <div class="inner-box box-3 text-left"> 
                                <select class="form-control form-control-sm product_id" name="product_id" id="product_id" data-id="{{$row->id}}" data-ticket="{{ $row->ticket_number }}">
                                    <option value="" selected="" disabled="">Not Assigned</option>
                                    @foreach($products as $product)
                                    <option value="{{ $product->id }}" @if($row->product_id == $product->id){{'selected'}}@endif >{{ $product->name }}</option>
                                    @endforeach
                                </select>
                          </div>
                          <div class="inner-box box-4 text-left">
                                <select class="form-control form-control-sm status" name="status" id="status" data-id="{{$row->id}}" data-ticket="{{$row->ticket_number}}"> 
                                    <option value="open" @if($row->status=='open'){{'selected'}}@endif>Open</option>
                                    <option value="assigned" @if($row->status=='assigned'){{'selected'}}@endif>Assigned</option>
                                    <option value="in-process" @if($row->status=='in-process'){{'selected'}}@endif>Working</option>
                                    <option value="fixed" @if($row->status=='fixed'){{'selected'}}@endif>Fixed</option> 
                                    <option value="close" @if($row->status=='close'){{'selected'}}@endif>Close</option>
                                </select>
                          </div>
                          <div class="inner-box box-5">
                                <select class="form-control form-control-sm assigned_to" name="assigned_to" id="assigned_to" data-uid="{{$row->id}}" data-ticket="{{$row->ticket_number}}">
                                    <option value="" selected="" disabled="">Not Assigned</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}" @if($row->assigned_to == $user->id){{'selected'}}@endif >{{ $user->name }}</option>
                                    @endforeach
                                </select>
                          </div>
                          <div class="inner-box box-10">
                                <select class="form-control form-control-sm assisting" name="assisting" id="assisting" data-uid="{{$row->id}}" data-ticket="{{$row->ticket_number}}">
                                    <option value="" selected="" disabled="">Not Assigned</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}" @if($row->assisting == $user->id){{'selected'}}@endif >{{ $user->name }}</option>
                                    @endforeach
                                </select>
                          </div>
                          <div class="inner-box box-6">
                                @if($row->start_time)
                                    {{ date('h:i A', strtotime($row->start_time))}}
                                @else
                                   
                                @endif 
                          </div>
                          <div class="inner-box box-7">
                                @if($row->end_time)
                                    {{ date('h:i A', strtotime($row->end_time))}}
                                @else
                                   
                                @endif
                          </div>
                            <div class="inner-box box-8">
                                 @php
                                    $start = \Carbon\Carbon::parse($row->start_time);
                                    $end = \Carbon\Carbon::parse($row->end_time); 
                                    $duration = $end->diff($start)->format('%H:%I:%S');  
                                @endphp

                                @if($row->start_time !='' && $row->end_time !='') 
                                    {{ $duration }}
                                @endif
                            </div>

                          <div class="inner-box box-9 text-left"> 
                              <a href="{{ route('tickets-details', $row->id) }}" target="_blank" data-toggle="tooltip" title="" data-original-title="View" style="color: #c3c3c3;font-size: large;border-bottom: 1px solid #fff;">
                                <span class="fa fa-search mr-1"></span>
                            </a>

                              <span data-url="{{ route('admin.modal-get', ['name'=>'edit_ticket_form','ticket_id'=>$row->id])}}" data-title="{{ 'Edit Ticket No : '. $row->ticket_number }}" class="open_modal_page action_btn mr-1" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-pencil"> </i></span>

                              {!! Form::model($packages, ['method' => 'delete', 'route' => ['delete_ticket', $row->id], 'class' =>'q_remark_btn form-delete', 'data-toggle' => 'tooltip','title' => 'Delete']) !!}
                              {!! Form::hidden('id', $row->id) !!}
                                  <span class="fa fa-trash"></span>
                              {!! Form::close() !!}
                          </div> 
                    </div>
                </div>
                @endforeach 

                <br/>
                <div class="text-center pagaination float-left">
                    {{ $tickets->appends(request()->all())->links() }}
                </div>
                 {{-- <td class="text-center"><a href="{{ url(asset('/uploads/files/ticket_attachment/'.$row->ticket_attachment_file->attachment)) }}" target="_blank" alt="Attachment File" style="border-bottom: none;"><i class="fa fa-paperclip"></i></a></td> --}} 
        </section> 
    </div><!--.container-fluid-->
</div><!--.page-content-->

<div class="control-panel-container">
    <ul>
        <li class="add">
            <div class="control-item-header">
                <a href="#" class="icon-toggle no-caret">
                    <span class="icon fa fa-plus"></span>
                </a>
            </div>
        </li>
    </ul>
    <a class="control-panel-toggle">
        <span class="fa fa-angle-double-left"></span>
    </a>
</div>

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

            $('.product_id').on('change', function(e){ 

               var asign = $(this).val(); 
               var id =  $(this).data('id'); 
               var ticket_number = $(this).data('ticket'); 
               urll = "{{ url('admin/admins/manage-tickets/product')}}/"+id+"/"+asign;
               var msg_success = 'Product updated Successfully.';
               var msg_error = 'Something went wrong!';

                swal({
                    title: "Are you sure?", 
                    text: "Do you want to change this \""+ticket_number+"\" product?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-sm btn-danger",
                    cancelButtonClass: 'btn btn-sm btn-light',
                    confirmButtonText: "Yes, Change Product"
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
                    text: "Do you want to change this \""+ticket_number+"\" assigned to?", 
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-sm btn-danger",
                    cancelButtonClass: 'btn btn-sm btn-info',
                    confirmButtonText: "Yes, Change Assigned To"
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
                    text: "Do you want to change this \""+ticket_number+"\" assisting?", 
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-sm btn-danger",
                    cancelButtonClass: 'btn btn-sm btn-light',
                    confirmButtonText: "Yes,Change Assisting"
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
                    text: "Do you want to change this \""+ticket_number+"\" status?", 
                    // \""+item.product_name+"\". 
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn btn-sm btn-danger",
                    cancelButtonClass: 'btn btn-sm btn-light',
                    confirmButtonText: "Yes, Change Status"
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

        });
        
    </script>

    <script type="text/javascript">
       
    </script>
    @include('admin.elements.info_modal')
@endpush
@endsection