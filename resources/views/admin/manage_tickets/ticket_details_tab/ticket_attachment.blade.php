@if($ticket->media) 
@php
  // $count =1;
  $img_count =0;

  $comment_ids = model('TicketComment')::where('ticket_id',$ticket->id)->whereNotNull('attachment')->pluck('attachment')->toArray();

@endphp

@foreach($ticket->media()->whereNotIn('id',$comment_ids)->get() as $key=>$row)  
<ul> 
	<li>
		@if($row->attachment_by->created_by_requester)

			<a href="{{ aws_media_url($row->id) }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $row->attachment_by ? $row->attachment_by->created_by_requester->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}"><i class="fa fa-paperclip mr-1"></i>Attachment</a>

		@elseif($row->attachment_by->created_by_admin) 

			<a href="{{ aws_media_url($row->id) }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $row->attachment_by ? $row->attachment_by->created_by_admin->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}"><i class="fa fa-paperclip mr-1"></i>Attachment</a>

		@elseif($row->attachment_by->creator_agent) 

			<a href="{{ aws_media_url($row->id) }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $row->attachment_by ? $row->attachment_by->creator_agent->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}"><i class="fa fa-paperclip mr-1"></i>Attachment</a>
		@endif
    </li>  
</ul> 
@endforeach
@endif

@if($comments)
  @php
	// $count =1;
	$img_count =0;
	@endphp
	  @foreach($comments as $key=> $comment)
	    @if($comment->attachment) 
		<ul> 
			<li>
				@if($comment->created_by_requester)

					<a href="{{ aws_media_url($comment->attachment) }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $comment->created_by_requester ? $comment->created_by_requester->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}"><i class="fa fa-paperclip mr-1"></i>Attachment</a>

				@elseif($comment->comment_by_admin) 

					<a href="{{ aws_media_url($comment->attachment) }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $comment->comment_by_admin ? $comment->comment_by_admin->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}"><i class="fa fa-paperclip mr-1"></i>Attachment</a>

				@elseif($comment->comment_by_agent) 

					<a href="{{ aws_media_url($comment->attachment) }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $comment->comment_by_agent ? $comment->comment_by_agent->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}"><i class="fa fa-paperclip mr-1"></i>Attachment</a>
				@endif
		    </li>  
		</ul> 
     @endif
@endforeach
@endif