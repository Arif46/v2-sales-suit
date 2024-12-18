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
    {{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> --}}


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
   .list-group-item-ticket {
    position: relative;
    display: block;
    padding: .75rem 0rem;
    margin-bottom: -1px;
    background-color: #fff;

    /* border: 1px solid rgba(0,0,0,.125); */
}

 
.description {
  padding: 10px;
}

.description-content {
  margin: 10px 0;
  padding: 5px;
  font-size:16px;
  /*background-color: #eee;*/
}

/*.files input {
    outline: 2px dashed #92b0b3;
    outline-offset: -10px;
    -webkit-transition: outline-offset .15s ease-in-out, background-color .15s linear;
    transition: outline-offset .15s ease-in-out, background-color .15s linear;
    padding: 120px 0px 85px 14%;
    text-align: center !important;
    margin: 0;
    width: 100% !important;
}
.files input:focus{     outline: 2px dashed #92b0b3;  outline-offset: -10px;
    -webkit-transition: outline-offset .15s ease-in-out, background-color .15s linear;
    transition: outline-offset .15s ease-in-out, background-color .15s linear; border:1px solid #92b0b3;
 }
.files{ position:relative}
.files:after {
    pointer-events: none;
    position: absolute;
    top: 60px;
    left: 80px;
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
}*/

.form-horizontal .form-group {
    margin-right:0px;
    margin-left: 0px;
}

.status_btn{
    width:100px;
    font-weight:bold; 
    background: #278027;
    font-size: 15px;
    text-transform: uppercase;
}

.attachment_border{
    border-color:#dddddd;
}

.control-panel-container .control-panel-toggle.open {
    display: none;
}

.btn-color{
  background-color: #008000;
}

.btn-color:hover {
    color: #008000;
    background-color: #fff;
    border-color: #008000; /*set the color you want here*/
}

.badge-warning {
    color: #fff;
    background-color: #f11212;
}

.img-circle{
  border-radius: 50%;
}
 

</style>

@endpush 
<div class="page-content pr-0">
    <div class="container" style="background-color: #fff;">   
      <section class="ticket_panel">
        <div class="panel panel-warning">
              <div class="panel-body">
                  <div class="row"> 
                      <div class="col-md-12"> 
                        <span class="badge badge-warning pull-right mr-1 hand open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'ticket_comment','ticket_id'=>$ticket->id])}}" data-title="Add a Comment" style="position: fixed; z-index: 1; right: 0;"><i class="fa fa-4x fa-plus"></i></span>
                          <div class="col"> 
                              <ul class="list-group fa-padding mt-4">
                                  <li class="list-group-item-ticket">
                                      <div class="media">
                                          <i class="fa fa-file-o pull-left fa-3x icon-color"></i>
                                          <div class="media-body">
                                              <strong>{{ $ticket->subject }}</strong> 

                                              <div class="pull-right">  
                                                  <div class="col list-group-item-tickets">
                                                      @if($ticket->status=="assigned" && Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1 )
                                                      <span class="number pull-right mt-2">
                                                          <button class="btn btn-md btn-color ticket_start" value="in_process" data-id="{{$ticket->id}}" data-ticket="{{$ticket->ticket_number}}">Start this task</button> 
                                                       </span>
                                                       @endif
                                                       @if($ticket->status=="in_process" && Auth::guard('admin')->user()->type ==4 && Auth::guard('admin')->user()->is_supervisor !=1)
                                                       <span class="number pull-right mt-2">
                                                          <button class="btn btn-md btn-color  ticket_finish" value="fixed" data-id="{{$ticket->id}}" data-ticket="{{$ticket->ticket_number}}">Finish this task</button>
                                                       </span>
                                                       @endif
                                                       {{-- @if(Auth::guard('admin')->user()->type==1)
                                                          @if($ticket->status=="fixed")
                                                              <span class="number pull-right mt-2">
                                                                  <button class="btn btn-md btn-color ticket_close" value="close" data-id="{{$ticket->id}}" data-ticket="{{$ticket->ticket_number}}">Close this task</button>
                                                              </span>
                                                          @endif
                                                       @endif --}}

                                                       @if(Auth::guard('admin')->user()->type ==1 && $ticket->status =='fixed') 
                                                            <div class="dropdown mr-5">
                                                               <button class="btn btn-md btn-danger btn-outline dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Close/Reopen</button>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton"> 
                                                                 <a class="dropdown-item status-dropdown" data-ticket="{{$ticket->ticket_number}}" href="{{ route('ticket-close-status-update', ['ticket_id'=>$ticket->id]) }}">Close</a> 
                                                                  <a class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get',['name'=>'reopen_ticket','ticket_id'=>$ticket->id])}}" data-title="Reopen Ticket">Reopen</a>
                                                                </div>
                                                            </div>  
                                                        @endif

                                                      {{-- @if(Auth::guard('admin')->user()->type==1)
                                                       <div class="pretty p-default mr-0">
                                                            <input class="ticket_status" type="radio" name="ticket_status" value="close" @if($ticket->status=="close") checked="checked" @endif/>
                                                            <div class="state p-danger">
                                                                <label>Close</label>
                                                            </div>
                                                       </div>
                                                       @else
                                                      <div class="pretty p-default mr-0">
                                                        <input class="ticket_status" type="radio" name="ticket_status" value="fixed" @if($ticket->status=="fixed") checked="checked" @endif/>
                                                        <div class="state p-primary">
                                                            <label>Fixed</label>
                                                        </div>
                                                      </div>
                                                      @endif --}}

                                                   
                                                  </div>  
                                              </div>{{--end::col-6--}} 

                                              <p class="info">ID: <a title="ID: {{ $ticket->ticket_number }}" ref="{{ route('manage-tickets-details', $ticket->id) }}">
                                                  <strong>{{ $ticket->ticket_number}}</strong>
                                              </a> 

                                                  <span class="ml-5">
                                                      <i class="fa fa-calendar" aria-hidden="true"></i> 
                                                      {{ date('M d, Y', strtotime($ticket->created_at))}}
                                                      {{ date('H:i A', strtotime($ticket->created_at))}}

                                                  </span>

                                                  <span class="text-info ml-5"> {{ $ticket->ticket_product ? $ticket->ticket_product->name :''}}</span> 
                                                
                                                  @if($ticket->status =='open')
                                                      <span class="label label-secondary font-weight-bold text-uppercase text-dark ml-3">Open</span> 
                                                  @elseif($ticket->status =='assigned')
                                                      <span class="label label-secondary font-weight-bold text-uppercase text-dark ml-3">Assigned</span>    
                                                  @elseif($ticket->status =='in_process')
                                                      <span class="label label-secondary font-weight-bold text-uppercase text-dark ml-3">Working</span> 
                                                  @elseif($ticket->status =='fixed')
                                                      <span class="label label-secondary font-weight-bold text-uppercase text-dark ml-3">Fixed</span>  
                                                  @endif 
                                               
                                          </div>
                                      </div>
                                  </li>
                              </ul> 
                          </div>{{--end::col-6--}}
                         <hr class="attachment_border">
                      </div>

                      <div class="container">
                          <div class="d-flex">
                               @if($ticket->media)
                                  <div class="col-md-6">
                                       @php
                                          $count =1;
                                       @endphp
                                       @foreach($ticket->media as $row) 
                                         <ul>
                                             <li>
                                                 <a href="{{ media_url($row->id) }}" target="_blank"><i class="fa fa-paperclip ml-1"></i> <span class="ml-3 font-weight-bold">Attachment {{sprintf('%02d', $count++)}} </span></a> 
                                             </li>
                                         </ul>
                                           
                                       @endforeach 
                                  </div>
                               @endif
                              @if($comments)
                              <div class="col-md-6">
                                   @php
                                   $count =1;
                                   @endphp
                                      @foreach($comments as $key=> $comment)
                                         @if($comment->attachment) 
                                              <ul>
                                                 <li>
                                                     <a href="{{ media_url($comment->attachment) }}" target="_blank"><i class="fa fa-paperclip ml-1"></i> <span class="ml-3  font-weight-bold">Attachment {{sprintf('%02d', $count++)}} </span></a> 
                                                 </li>
                                              </ul>
                                         @endif
                                      @endforeach 
                              </div>
                              @endif
                          </div>
                          <hr class="attachment_border">
                      </div>  
                  </div>{{-- end::row --}}
                  <br> 
                  @if($ticket->description)
                   <div class="description"> 
                      <div class="description-content"><p class="">{{ $ticket->description }}</p></div>
                   </div> <!-- End of description --> 
                  @endif 
              </div> 
        </div>  
      </section>    
  </div><!--.container-fluid-->
</div><!--.page-content--> 

{{-- comment_list --}}
@foreach($comments as $comment)    
  @if($comment->created_by==1)
  <div class="page-content" style="margin-top:-100px;"> 
      <section class="comment_list"> 
          <div class="p-2" style="background-color:#ffffff;">
              <div class="panel-body"> 
                  <div class="pull-left">
                     @if($comment->comment_by_admin->attachment_id)
                      <a href="#">
                        <img class="media-object img-circle" src="{{ media_url($comment->comment_by_admin->attachment_id) }}" width="50px" height="50px" style="margin-left:5px; margin-top:2px;">
                      </a>
                      @else
                        <img class="media-object img-circle" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="50px" height="50px" style="margin-left:5px; margin-top:2px;">
                      @endif 
                  </div>
                  <h4>
                    <a href="#" style="text-decoration:none;" class="ml-2 mt-5">
                      <strong class="text-dark font-weight-bold" style="font-size:18px;">
                        {{ $comment->comment_by_admin->name }}
                      </strong>  
                        <a href="#" style="text-decoration:none; color:grey; font-size:13px;"><i class="fa fa-clock-o" aria-hidden="true"></i> 
                          {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }} 
                        </a> 
                    </a> 
                    {{--<small class="pull-right">
                        <small>
                          <a href="#" style="text-decoration:none; color:grey;"><i><i class="fa fa-clock-o" aria-hidden="true"></i> 
                           {{ date("d M, Y", strtotime($comment->created_at))}}
                           {{ date("H:i A", strtotime($comment->created_at))}}</i></a>
                      </small>
                    </small> --}}
                  </h4>
                  <hr>
                <div class="post-content">
                    <p class="text-justify ml-2"> {{ $comment->comment }}</p> 
                </div> 
            </div>
          </div>  
      </section>  
  </div>{{-- page-content --}}
  <div style="margin-top:-100px;">
  @else
  <div class="page-content" style="margin-top:-100px;"> 
      <section class="comment_list"> 
          <div class="p-2" style="background-color:#f3dfe2;">
              <div class="panel-body"> 
                  <div class="pull-left">
                     @if($comment->comment_by_admin->attachment_id)
                      <a href="#">
                          <img class="media-object img-circle" src="{{ media_url($comment->comment_by_admin->attachment_id) }}" width="50px" height="50px" style="margin-left:5px; margin-top:2px;">
                      </a>
                      @else
                        <img class="media-object img-circle" src="https://lut.im/7JCpw12uUT/mY0Mb78SvSIcjvkf.png" width="50px" height="50px" style="margin-left:5px; margin-top:2px;">
                      @endif 
                  </div>
                  <h4>
                    <a href="#" style="text-decoration:none;" class="ml-2 mt-5">
                      <strong class="text-dark font-weight-bold" style="font-size:18px;">{{ $comment->comment_by_admin->name }}</strong> 
                        <a href="#" style="text-decoration:none; color:grey; font-size:13px;"><i class="fa fa-clock-o" aria-hidden="true"></i> 
                         {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }} 
                        </a> 
                    </a> 
                    {{-- <small class="pull-right">
                        <small>
                          <a href="#" style="text-decoration:none; color:grey;"><i><i class="fa fa-clock-o" aria-hidden="true"></i> 
                           {{ date("d M, Y", strtotime($comment->created_at))}}
                           {{ date("H:i A", strtotime($comment->created_at))}}</i></a>
                      </small>
                    </small> --}}
                  </h4>
                  <hr>
                  <div class="post-content">
                    <p class="text-justify ml-2">{{ $comment->comment }}</p> 
                  </div> 
            </div>
          </div>  
      </section>  
  </div>{{-- page-content --}}
  @endif
@endforeach  


@push('scripts')
    <script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
  {{--  <script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script> --}}
    <script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
    <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
  {{-- <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> --}}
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
                text: "The Ticket #"+ticket_number+" is resolved and close it ?",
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
                  text: "Do you want to close Ticket #"+ticket_number+" ?",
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
                              window.location.href = "{{route('admin.manage-tickets.index')}}";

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


          ///////XXXXXXXXXXXXXXXXXXXXXXXX///// 
            $('.ticket_status').on('change', function(){ 

                var self = $(this);  
                let value =$(this).val();   

                var form_data={
                     _token: "{{ csrf_token() }}",
                    'ticket_id':{{ $ticket->id }}, 
                    'status':value
                } 

            $.post("{{ route('admin.ajax-post', ['name'=>'ticket_status_update']) }}", form_data).done(function(res){           

                   if(res.msg) var msg=res.msg
                    else msg="Status Updated Successfuly!."  
                    pop_up_msg(msg);
                    window.location.reload();

                }).fail(function(error){

                    let msg='Sorry!, form submission failed try again later.';

                    if(error.responseJSON.msg){
                        msg=error.responseJSON.msg;
                    }

                    pop_up_msg(msg, 'error');
                    

                    self.prop('checked', false);

                    if(value=='fixed'){
                      $("input[name="+div+"][value=fixed]").prop('checked', true);
                      
                    }else{
                      $("input[name="+div+"][value=close]").prop('checked', true);
                       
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