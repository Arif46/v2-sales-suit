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

    .btn-outline {
        background-color: transparent;
        color: inherit;
        transition: all .5s;
   }

   .icon-color {color: #ba7115}

 .btn-danger{
    background-color:#F35A3D;
    box-shadow: 0px 3px 0px 0px darken(#F35A3D,10%);

    &:hover {
      background-color: lighten(#F35A3D,2%);
    }
    
    &:active{
      background-color: darken(#F35A3D,2%) !important;
      box-shadow: 0px 1px 0px 0px #F35A3D;
    }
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
                           <span class="badge badge-danger" style="background: #2e58a6; font-weight: 600; font-size: 11px !important; border-radius: 5px; padding: 3px 6px !important; margin-left:30px;">{{ $avg_time }}</span>  Hours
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
                        <span class="badge badge-info badge-pill pull-right open_modal_page mr-5 hand" data-url="{{ route('admin.modal-get',['name'=>'add_ticket_form'])}}" data-title="Create Ticket"><i class="fa fa-plus"></i> Create new</span>
                    </div>
                </div>
            </div>
        </header>
        <section class="student_list"> 
             <div class="row"> 
                <div class="col-md-12">
                    @foreach($tickets as $key => $row) 
                        <ul class="list-group fa-padding mt-4">
                            <li class="list-group-item">
                                <div class="media">
                                    <i class="fa fa-file-o pull-left fa-3x icon-color"></i>
                                    <div class="media-body">
                                        <strong>{{$row->subject}}</strong>
                                        <span class="number pull-right mr-2 mt-4">
                                            <a class="btn btn-md btn-outline text-info" title="Ticket NO: {{ $row->ticket_number }}" href="{{ route('tickets-details', $row->id) }}">Details</a> 

                                         </span>

                                         @if($row->status=="open" || $row->status=="assigned" )
                                          <span class="number pull-right mr-2 mt-4">
                                            <button class="btn btn-md btn-danger ticket_start" value="in_process" data-id="{{$row->id}}" data-ticket="{{$row->ticket_number}}">Start</button> 
                                         </span>
                                         @endif
                                         @if($row->status=="in_process")
                                         <span class="number pull-right mr-2 mt-4">
                                            <button class="btn btn-md btn-danger ticket_finish" value="fixed" data-id="{{$row->id}}" data-ticket="{{$row->ticket_number}}">Finish</button> 
                                         </span>
                                         @endif


                                         
                                        <p class="info mt-4">ID: <a title="Ticket NO: {{ $row->ticket_number }}" ref="{{ route('manage-tickets-details', $row->id) }}">
                                          <strong>{{ $row->ticket_number}}</strong>
                                        </a> 

                                            <span class="ml-4">
                                                <i class="fa fa-calendar" aria-hidden="true"></i> 
                                                {{ Carbon\Carbon::parse($row->created_at)->diffForHumans()}}
                                               {{--  {{ date('M d, Y', strtotime($row->created_at))}}
                                                {{ date('H:i A', strtotime($row->created_at))}} --}}

                                            </span>

                                            <span class="badge badge-info ml-4"> {{ $row->ticket_product ? $row->ticket_product->name :''}}</span>
                                            <span class="ml-4">
                                               @if($row->status =='open')
                                                <span class="label label-secondary font-weight-bold text-uppercase text-dark ml-3">Open</span>
                                              @elseif($row->status =='fixed')
                                                <span class="label label-secondary font-weight-bold text-uppercase text-dark ml-3">Finish</span>  
                                              @endif
                                              
                                            </span> 
                                    </div>
                                </div>
                            </li>
                        </ul> 
                    @endforeach 
                </div>
            </div>

                <br/>
                <div class="text-center pagaination float-left">
                   {{--  {{ $tickets->appends(request()->all())->links() }} --}}
                </div> 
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
                  text: "Do you want to start this \""+ticket_number+"\"?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-sm btn-danger",
                  cancelButtonClass: 'btn btn-sm btn-light',
                  confirmButtonText: "Yes, Change"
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
                  text: "Do you want to finish this \""+ticket_number+"\"?",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonClass: "btn btn-sm btn-danger",
                  cancelButtonClass: 'btn btn-sm btn-light',
                  confirmButtonText: "Yes, Change"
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
 
             

        });
        
    </script>

    <script type="text/javascript">
       
    </script>
    @include('admin.elements.info_modal')
@endpush
@endsection