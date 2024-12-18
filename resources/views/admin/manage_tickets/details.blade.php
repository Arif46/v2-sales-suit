@extends('admin.layouts.admin')

@push('css-head')

<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">

<style type="text/css">

.content {
  margin: 10px auto;  
  width: 100%;
  height: auto;
  background-color: #fff;  
}

.header {
  background-color: #845988;
   padding: 8px 10px;
}

.sitelogo {
    width: 230px;
    margin: 5px 0 0 10px;
}

.summary {
  padding: 10px;  
}

.details-container {
  padding: 10px;  
}

.details-wrapper {
  display: inline-block;
  width: 100%;
  margin: 2px 0;
}

.detail-heading {
  font-weight: bold;
  display: inline-block;  
}

.heading-width {
  width: 20%;
}

.detail-item {
  display: inline-block;
}

.detail-item-width {
  width: 20%;
}

.description {
  padding: 10px;
}

.description-content {
  margin: 10px 0;
  padding: 5px;
  background-color: #eee;
}

.hidden {
  display: none;
}

.links, .internal-cc-list {
  padding: 10px;
}

.links a {
  display: inline-block;
  padding: 10px 0;
  color: #fff;
  text-decoration: none;
  width: 100px;
  text-align: center;
  margin-right: 10px;
}

.link {
  background-color: #b71a8b;
}

.sign-off {
  padding: 10px;
}

.copyrightbar {
  margin-top: 20px;  
  padding: 15px 10px 10px;
  font-size: 11px;
  color: gray;
  border-top: 1px solid #ddd;  
}

.footerlogo {
    float: left;
    margin-top: -8px;
    margin-right: 8px;
    width: 136px;
    height: 25px;
    vertical-align: middle;
}

/*Comment Section*/
.widget .panel-body { padding:0px; }
.widget .list-group { margin-bottom: 0; }
.widget .panel-title { display:inline }
.widget .label-info { float: right; }
.widget li.list-group-item {border-radius: 0;border: 0;border-top: 1px solid #ddd;}
.widget li.list-group-item:hover { background-color: rgba(86,61,124,.1); }
.widget .mic-info { color: #666666;font-size: 11px; }
.widget .action { margin-top:5px; }
.widget .comment-text { font-size: 15px; }
.widget .btn-block { border-top-left-radius:0px;border-top-right-radius:0px; }
.img-circle{
	width: 50px;
}

/*New Style*/
.ticket_number{
	color: #fff;
}
</style>
@endpush

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <header class="section-header">
            <div class="tbl">
                <div class="tbl-row">
                    <div class="tbl-cell">
                        <h3>Ticket Details</h3>
                        <ol class="breadcrumb breadcrumb-simple">
                            <li>
                                <a href="{{ route('admin.manage-tickets.index')}}">Ticket List</a>
                            </li>
                            <li class="active">Details</li>
                        </ol>
                    </div>
                </div>
            </div>
        </header>

        <div class="box-typical box-typical-padding">

            <div class="container">
			  <div class="content">
			    <div class="header">{{-- 
			    <img src="https://partnerportal.imgtec.com/Content/themes/base/images/imagination-logo.png" class="sitelogo" alt="Imagination Technologies" title="Imagination Technologies"> --}}
			    <div class="col-lg-12">
            <div class="d-flex">
            <div class="col-md-6">
              <strong class="ticket_number">Ticket No: {{ $ticket->ticket_number }}</strong>
            </div>
            <div class="col-md-6 text-right ml-3"><span data-url="{{ route('admin.modal-get', ['name'=>'edit_ticket_form','ticket_id'=>$ticket->id])}}" data-title="{{ 'Edit Ticket No : '. $row->ticket_number }}" class="open_modal_page"><i class="fa fa-pencil" style="color: #ffffff;"> </i></span></div>
          </div>
          </div>
          
			  </div> <!-- End of header -->
			    <div class="summary">
			    Ticket was Created by <b><label class="badge badge-info">{{ $ticket->created_by_admin->name }}</label></b> at <b>@if(@$ticket->created_at !=NULL)
          {{ date('d M Y',strtotime($ticket->created_at)) }} , {{ date('h:i A',strtotime($ticket->created_at)) }} , {{ Carbon\Carbon::parse($ticket->created_at)->diffForHumans()}} @endif</b>
			  </div> <!-- End of summary --> 

            <div class="summary"> 
                <div class="">
                  <h4>{{ $ticket->subject }}</h4>
                </div> 
            </div>
			    <div class="details-container">
			      <div class="details-wrapper">
			        <div class="detail-heading heading-width">Product:</div>
              <div class="detail-item detail-item-width">
                    <select class="form-control form-control-sm product_id" name="product_id" id="product_id" data-id="{{$ticket->id}}">
                        <option value="" selected="" disabled="">Not Assigned</option>
                        @foreach($products as $product)
                        <option value="{{ $product->id }}" @if($ticket->product_id == $product->id){{'selected'}}@endif >{{ $product->name }}</option>
                        @endforeach
                    </select>
              </div>
			        <div class="detail-heading heading-width ml-5">Department Type:</div><div class="detail-item detail-item-width">{{ $ticket->department_types ? $ticket->department_types->department :'' }}</div>
			      </div>
			      <div class="details-wrapper mt-3">
               <div class="detail-heading heading-width">Status:</div> 
                   <div class="detail-item detail-item-width">
                      <select class="form-control form-control-sm status" name="status" id="status" data-id="{{$ticket->id}}" style="width:183px;">
                        <option value="initiate" {{ $ticket->status == 'initiate' ? 'selected' : '' }}>Initiate</option>
                        <option value="in_process" {{ $ticket->status == 'in_process' ? 'selected' : '' }}>In process</option>
                        <option value="completed" {{ $ticket->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : '' }}>Closed</option>
                      </select>
                  </div>  
			        <div class="detail-heading heading-width ml-5">Priority:</div>
              <div class="detail-item detail-item-width">
                {{-- {{ $ticket->ticket_priority ? $ticket->ticket_priority->name :'' }} --}}
                <div class="d-flex">
                  <div style="margin-left:-10px;"> 
                    <input type="color" disabled value="{{ $ticket->ticket_priority->color }}" style="border-color:#ffffff; height:35px;">
                  </div>
                  <div class="ml-1">
                      <select class="form-control form-control-sm priority" name="priority" id="priority" data-id="{{$ticket->id}}" style="width:150px;">
                          <option value="" selected="" disabled="">Not Assigned</option>
                          @foreach($priority as $row)
                          <option value="{{ $row->id }}" @if($ticket->priority == $row->id){{'selected'}}@endif > 
                            {{ $row->name }}
                          </option>
                          @endforeach
                      </select>
                  </div>
                </div> 
                
              </div>

              <div class="details-wrapper mt-4">
              <div class="detail-heading heading-width">Assign To:</div>
              <div class="detail-item detail-item-width">
                {{-- {{ $ticket->assigned_user ? $ticket->assigned_user->name :''}} --}}
                <select class="form-control form-control-sm assigned_to" name="assigned_to" id="assigned_to" data-uid="{{$ticket->id}}">
                    <option value="" selected="" disabled="">Not Assigned</option>
                    @foreach($users as $user)
                    <option value="{{ $user->id }}" @if($ticket->assigned_to == $user->id){{'selected'}}@endif >{{ $user->name }}</option>
                    @endforeach
                </select>
              </div> 

              <div class="detail-heading heading-width ml-5">Assisting:</div>
              <div class="detail-item detail-item-width">
                  <select class="form-control form-control-sm assisting" name="assisting" id="assisting" data-uid="{{$ticket->id}}">
                      <option value="" selected="" disabled="">Not Assigned</option>
                      @foreach($users as $user)
                      <option value="{{ $user->id }}" @if($ticket->assisting == $user->id){{'selected'}}@endif >{{ $user->name }}</option>
                      @endforeach
                  </select>
              </div>
			      </div>
			       

             <div class="details-wrapper mt-2"> 
              <div class="detail-heading heading-width">Attachment:</div>
              <div class="detail-item">
                @if($ticket->ticket_attachment_file->attachment)
                <a href="{{ url(asset('/uploads/files/ticket_attachment/'.$ticket->ticket_attachment_file->attachment)) }}" target="_blank" alt="Attachment File" style="border-bottom: none;"><i class="fa fa-paperclip"></i>
                </a>
                @else 
                @endif
              </div> 
            </div>
			    </div> <!-- End of details container -->
			    <div class="description">
			    <div class="detail-heading heading-width">Description</div>
			    <div class="description-content"><p class="p-1">{{ $ticket->description }}</p></div>
			  </div> <!-- End of description -->
			   
			  <div class="copyrightbar">
			      
			    </div>
			  </div> <!-- End of content -->
			</div> <!-- End of container -->

			

		<div id="add-comment" class="mb-5">
        <form action="{{ route('manage-tickets-comment_store', $ticket->id) }}" method="post" class="form-horizontal" id="commentForm" role="form" enctype="multipart/form-data"> 
        	{{ csrf_field() }}
            <div class="form-group">
                <label for="email" class="col-sm-6 control-label mb-1">Add Comments</label>
                <div class="col-sm-10">
                  <textarea class="form-control" name="comment" id="comment" rows="5"></textarea>
                </div>
            </div>
            <div class="form-group">
                <label for="uploadMedia" class="control-label ml-3 mb-1">Upload Attachment <span class="text-danger" style="font-size: 12px; font-weight: bold;">( Drag & Drop image or click to upload )</span> </label>
                <div class="col-sm-10">                    
                    <div class="input-group">
                      <div class="input-group-addon"><i class="fa fa-paperclip"></i></div>
                      <input type="file" class="form-control" name="attachment" id="attachment">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <div class="col-sm-offset-2 col-sm-10">                    
                    <button class="btn btn-success btn-circle text-uppercase" type="submit" id="submitComment"><span class="glyphicon glyphicon-send"></span> Submit comment</button>
                </div>
            </div>            
        </form>
    </div>

		<div class="container">
    <div class="row">
    	@if(count($comments) > 0)
    	<div class="col-md-10">
        <div class="panel panel-default widget">
            <div class="panel-heading">
                <span class="glyphicon glyphicon-comment"></span>
                <h3 class="panel-title">
                    All Comments</h3>
                <span class="label label-info">
                    {{ count($comments) }}</span>
            </div>
            <div class="panel-body" id="comments_div_5">
                <ul class="list-group">
                	@php
                	$comments_5 = $comments->take(5);
                	@endphp
                	@foreach($comments_5 as $comment)
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-md-1">
                                <img src="http://placehold.it/80" class="img-circle img-responsive" alt="" /></div>
                            <div class="col-md-11" style="align-self: center;">
                                <div class="comment-text">
                                    {{ $comment->comment }}
                                    @if($comment->attachment)
                                    <a href="{{ media_url($comment->attachment) }}" target="_blank"><i class="fa fa-paperclip ml-1"></i></a>
                                    @endif
                                </div>
                                <div>
                                    {{-- <a href="http://www.jquery2dotnet.com/2013/10/google-style-login-page-desing-usign.html">
                                        Google Style Login Page Design Using Bootstrap</a> --}}
                                    <div class="mic-info">
                                        By: <a href="#">{{ $comment->ticket->created_by_admin->name }}</a> on 
                                        @if(@$comment->created_at !=NULL)
                                        {{ date('d M Y',strtotime($comment->created_at)) }} , {{ date('h:i A',strtotime($comment->created_at)) }} , {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans()}} @endif
                                    </div>
                                </div>
                                {{-- <div class="action">
                                    <button type="button" class="btn btn-primary btn-sm" title="Edit">
                                        <span class="glyphicon glyphicon-pencil"></span>
                                    </button>
                                    <button type="button" class="btn btn-success btn-sm" title="Approved">
                                        <span class="glyphicon glyphicon-ok"></span>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" title="Delete">
                                        <span class="glyphicon glyphicon-trash"></span>
                                    </button>
                                </div> --}}
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
                {{-- <a href="#" class="btn btn-primary btn-sm btn-block mt-3" role="button" id="more_btn"><span class="glyphicon glyphicon-refresh"></span> More</a> --}}
            </div>

            <div class="panel-body d-none" id="comments_div_all">
                <ul class="list-group">
                	@foreach($comments as $comment)
                    <li class="list-group-item">
                        <div class="row">
                            <div class="col-md-1">
                                <img src="http://placehold.it/80" class="img-circle img-responsive" alt="" /></div>
                            <div class="col-md-11" style="align-self: center;">
                                <div class="comment-text">
                                    {{ $comment->comment }}
                                    @if($comment->attachment)
                                    <a href="{{ media_url($comment->attachment) }}" target="_blank"><i class="fa fa-paperclip ml-1"></i></a>
                                    @endif
                                </div>
                                <div>
                                    {{-- <a href="http://www.jquery2dotnet.com/2013/10/google-style-login-page-desing-usign.html">
                                        Google Style Login Page Design Using Bootstrap</a> --}}
                                    <div class="mic-info">
                                        By: <a href="#">{{ $comment->ticket->creator_agent->name }}</a> on 
                                        @if(@$comment->created_at !=NULL)
                                        {{ date('d M Y',strtotime($comment->created_at)) }} , {{ date('h:i A',strtotime($comment->created_at)) }} , {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans()}} @endif
                                    </div>
                                </div>
                                {{-- <div class="action">
                                    <button type="button" class="btn btn-primary btn-sm" title="Edit">
                                        <span class="glyphicon glyphicon-pencil"></span>
                                    </button>
                                    <button type="button" class="btn btn-success btn-sm" title="Approved">
                                        <span class="glyphicon glyphicon-ok"></span>
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm" title="Delete">
                                        <span class="glyphicon glyphicon-trash"></span>
                                    </button>
                                </div> --}}
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
                <a href="#" class="btn btn-primary btn-sm btn-block mt-3" role="button" id="less_btn"><span class="glyphicon glyphicon-refresh"></span> Less</a>
            </div>
        </div>
        </div>
        @endif
    </div>
</div>

        </div><!--.box-typical-->
    </div><!--.container-fluid-->
</div><!--.page-content-->
@endsection

@push('scripts')
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

<script type="text/javascript">
  $(function(){

    $('.product_id').on('change', function(e){ 
       var asign = $(this).val(); 
       var id =  $(this).data('id');
       urll = "{{ url('admin/admins/manage-tickets/product')}}/"+id+"/"+asign;
       var msg_success = 'Product updated Successfully.';
       var msg_error = 'Something went wrong!';
      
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

    });

    $('.assigned_to').on('change', function(e){ 
                
        var asign = $(this).val();  
        var id =  $(this).data('uid');
        urll = "{{ url('admin/admins/manage-tickets/assign')}}/"+id+"/"+asign;
        var msg_success = 'Assigned Successfully.';
        var msg_error = 'Something went wrong!';
      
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
    });

     $('.assisting').on('change', function(e){ 
                
          var asign = $(this).val();  
          var id =  $(this).data('uid');
          urll = "{{ url('admin/admins/manage-tickets/assisting')}}/"+id+"/"+asign;
          var msg_success = 'Assigned Successfully.';
          var msg_error = 'Something went wrong!';
        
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
      }); 

    $('.status').on('change', function(e){
        var asign = $(this).val(); 
        var id =  $(this).data('id');
        urll = "{{ url('admin/admins/manage-tickets/status')}}/"+id+"/"+asign;
        var msg_success = 'Status changed Successfully.';
        var msg_error = 'Something went wrong!';
        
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

      });

    $('.priority').on('change', function(e){

        var asign = $(this).val(); 
        var id =  $(this).data('id');
        urll = "{{ url('admin/admins/manage-tickets/priority')}}/"+id+"/"+asign;
        var msg_success = 'Priority Updated Successfully.';
        var msg_error = 'Something went wrong!';
        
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
 
	$("#more_btn").click(function(){
	  $("#comments_div_5").hide();
	  $("#comments_div_all").removeClass("d-none");
	});
	$("#less_btn").click(function(){
	  $("#comments_div_5").show();
	  $("#comments_div_all").addClass("d-none");
	});


</script>
@endpush