@if($activity_logs)  
<div class="row">
  <div class="col-md-12"> 
    @foreach($activity_logs as $row) 
    <div class="ticket_single_activity">
      <dl> 
        @if($row->creator_type=='agent')
        <dt>{{ $row->activity_user_agent ? $row->activity_user_agent->name :'' }}
          {{-- <img class="tooltips" data-toggle="tooltip" title="{{ $row->token->company ? $row->token->company->name :'' }}" src="{{ url('/assets/custom/img/sams1.png')}}" alt="International Education Counselling Centre (IECC)" style="max-width: 50px; height: 22px;" onerror="this.src='{{ url('/assets/custom/img/sams1.png')}}'"> --}}  {{ $row->summary }}</dt>
        @elseif($row->creator_type=='admin')
        <dt>{{ $row->activity_user ? $row->activity_user->name :'' }} {{ $row->summary }}</dt>
        @endif
        <dd class="mt-1"> {{ Carbon\Carbon::parse($row->created_at)->diffForHumans() }}</dd>
      </dl>
    </div>
    @endforeach  
  </div>
</div>

@endif