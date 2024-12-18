  <style type="text/css">
    .summary_tbl{
      font-size: 12px;
    }
    .summary_tbl th, .summary_tbl td{
      font-size: 12px;
      height: 15px;
      padding: 5px;
      border-top: 1px solid #ddd;
      line-height: 20px;
    }
    .summary_tbl th{
      color: #827770;
    }
  </style>
<div class="row">
  <div class="col-md-12"> 
    <table class="table summary_tbl">
  <thead>
    <tr>
      <th scope="col"></th>
      <th scope="col" class="text-center">Duration</th>
      
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Creation</th>
      <td class="text-center">
         @if($create_time->created_at) 
           {{'0'}}
         @endif
      </td>
       
    </tr>
    <tr>
      <th scope="row">Allocation</th>
      <td class="text-center">
         @if($assign_time_duration) 
            @if($assign_time_duration->d > 0)
              {{ $assign_time_duration->d }} 
                @if($assign_time_duration->d > 0 && $assign_time_duration->d <= 1) 
                 {{'day'}} 
                @else
                 {{'days'}}
                @endif
            @else
              @if($assign_time_duration->h > 0 && $assign_time_duration->h <= 1) 
                {{ $assign_time_duration->h }} hour
              @elseif($assign_time_duration->h > 1) 
                {{ $assign_time_duration->h }} hours
              @endif
               @if($assign_time_duration->i > 0) 
                {{ $assign_time_duration->i}} minutes 
              @endif
               @if($assign_time_duration->s > 0) 
                {{ $assign_time_duration->s }} seconds
              @endif 
            @endif 
         @else
          {{'0'}}
        @endif
      </td>
       
    </tr>
    <tr>
      <th scope="row">Initiation</th>
      <td class="text-center">
         @if($start_time_duration)
            @if($start_time_duration->d > 0)
              {{ $start_time_duration->d }} 
              @if($start_time_duration->d > 0 && $start_time_duration->d <= 1) 
                 {{'day'}} 
                @else
                 {{'days'}}
                @endif
            @else
              @if($start_time_duration->h > 0  && $start_time_duration->h <= 1) 
                {{ $start_time_duration->h }} hour
              @elseif($start_time_duration->h > 1 ) 
                {{ $start_time_duration->h }} hours
              @endif

               @if($start_time_duration->i > 0) 
                {{ $start_time_duration->i}} minutes 
              @endif
               @if($start_time_duration->s > 0) 
                {{ $start_time_duration->s }} seconds
              @endif 
            @endif 
         @else
          {{'0'}}
        @endif
      </td>
      
    </tr>
    <tr>
      <th scope="row">Fulfilment</th>
      <td class="text-center">
         @if($fixed_time_duration)
            @if($fixed_time_duration->d > 0)
               {{ $fixed_time_duration->d }} 
               @if($fixed_time_duration->d > 0 && $fixed_time_duration->d <= 1) 
                 {{'day'}} 
               @else
                 {{'days'}}
               @endif
            @else
              @if($fixed_time_duration->h > 0 && $fixed_time_duration->h <= 1) 
                {{ $fixed_time_duration->h }} hour
              @elseif($fixed_time_duration->h > 1) 
                {{ $fixed_time_duration->h }} hours
              @endif
               @if($fixed_time_duration->i > 0) 
                {{ $fixed_time_duration->i}} minutes 
              @endif
               @if($fixed_time_duration->s > 0) 
                {{ $fixed_time_duration->s }} seconds
              @endif 
            @endif 
         @else
          {{'0'}}
        @endif
      </td> 
    </tr>
  {{--   <tr>
      <th scope="row">Reopen</th>
      <td>
         @if($reopen_time->created_at)
          {{ $reopen_time->created_at->diffForHumans()}}
         @else
          {{'0:00'}}
        @endif
      </td> 
    </tr> --}}
    <tr>
      <th scope="row">Confirmation</th>
      <td class="text-center">
        @if($close_time_duration)
            @if($close_time_duration->d > 0)
              {{ $close_time_duration->d }} 
               @if($close_time_duration->d > 0 && $close_time_duration->d <= 1) 
                 {{'day'}} 
               @else
                 {{'days'}}
               @endif
            @else
              @if($close_time_duration->h > 0 && $close_time_duration->h <= 1) 
                {{ $close_time_duration->h }} hour
              @elseif($close_time_duration->h > 1) 
                {{ $close_time_duration->h }} hours
              @endif
               @if($close_time_duration->i > 0) 
                {{ $close_time_duration->i}} minutes 
              @endif
               @if($close_time_duration->s > 0) 
                {{ $close_time_duration->s }} seconds
              @endif
            @endif 
        @else
          {{'0'}}
        @endif

      </td> 
    </tr>

    <tr>
      <th scope="row">Total</th>
      <td class="text-center">
         {{-- {{ $total_time_calculation }}  --}}

      </td> 
    </tr>
  </tbody>
</table>

  </div>
</div> 
 