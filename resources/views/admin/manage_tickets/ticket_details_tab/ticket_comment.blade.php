@if(!empty($comments))   
<div class="row">
  <div class="col-md-12">
    @foreach($comments as $comment) 
    @if($comment->creator_type =='agent')
    <div class="ticket_single_comment" style="background-color:#ecf3f1">
      <div class="creator_info">
        <div class="left">
          <img src="{{ url('/assets/custom/img/sams1.png')}}" alt="International Education Counselling Centre (IECC)" style="max-width: 50px; height: 22px;" onerror="this.src='{{ url('/assets/custom/img/sams1.png')}}'">
          {{-- @if($comment->comment_by_agent->attachment_id)
          <img src="{{ aws_media_url($comment->comment_by_agent->attachment_id) }}" class="img-responsive">
          @else
          <img src="{{ asset('images/test/12.jpg') }}" class="img-responsive">
          @endif --}}
        </div>
        <div class="right">
          <dl> 
            <dt>SAMS GLOBAL</dt>
            {{-- <dt> {{ $comment->comment_by_agent ? $comment->comment_by_agent->name :''}}</dt> --}}
            <dd>{{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</dd>
          </dl>
        </div>
      </div>
      <div class="ticket_comment_text">
        {{ $comment->comment }}
      </div>
      <div class="ticket_comment_text">
        @if($comment->attachment)
        <a href="{{ url('admin/download-media/'.$comment->attachment.'/ticket_attachment') }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $comment->comment_by_agent ? $comment->comment_by_agent->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}"><i class="fa fa-paperclip mr-1"></i>Attachment</a>
        @endif
      </div>
    </div>
    @elseif($comment->creator_type =='admin') 
    <div class="ticket_single_comment">
      <div class="creator_info">
        <div class="left">
          @if($comment->comment_by_admin->attachment_id)
          <img src="{{ aws_media_url($comment->comment_by_admin->attachment_id) }}" class="img-responsive">
          @else
          <img src="{{ asset('images/test/12.jpg') }}" class="img-responsive">
          @endif
        </div>
        <div class="right">
          <dl>
            <dt> {{ $comment->comment_by_admin ? $comment->comment_by_admin->name :''}}</dt>
            <dd>{{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</dd>
          </dl>
        </div>
      </div>
      <div class="ticket_comment_text">
        {{ $comment->comment }}
      </div>
      <div class="ticket_comment_text">
       @if($comment->attachment)
        <a href="{{ url('admin/download-media/'.$comment->attachment.'/ticket_attachment') }}" class="tooltips" target="_blank" data-tooltip="tooltip" title="{{ $comment->comment_by_admin ? $comment->comment_by_admin->name : '' }} sent this attachment  {{ Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}"><i class="fa fa-paperclip mr-1"></i>Attachment</a>
        @endif
    </div>
  </div>

    @endif
    @endforeach  
  </div>
</div>

@endif