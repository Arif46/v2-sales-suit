@if(!empty($company_comms) && $company_comms->count()>0)
  @foreach($company_comms as $row)
  <div class="box-typical-footer crm_activity" style="text-align: justify;">
    {{-- <span style="position: relative;">
    <img data-toggle="tooltip" title="{{@$row->channel->name}}" data-placement="top" alt="pic" src="{{ asset('/uploads/crm_chanel_images/logo').'/'.@$row->channel->logo }}" style="height: 14px;width: 14px;">
    @if($row->type=='Incoming') <label class="label label-success" style="width: 10px;height: 10px;border-radius: 50%;position: absolute;top: 3px;margin-left: 3px;"> </label> @else <label class="label label-primary" style="width: 10px;height: 10px;border-radius: 50%;position: absolute;top: 3px;margin-left: 3px;"> </label> @endif </span><br/> --}}
    <span style="font-weight: 600;">{{$row->remarks}}</span>
    <div style="position: relative;">
    <span style="position: absolute;top: 3px;">
      {{-- @if($row->type=='Incoming')
      <label class="label label-success" style="width: 10px;height: 10px;border-radius: 50%;"> </label>
      @else
      <label class="label label-primary" style="width: 10px;height: 10px;border-radius: 50%;"> </label>
      @endif --}}

    </span>
      <span>
      @if($row->type=='Incoming')
      <label class="label label-success" style="font-size: 9px;font-weight:600;padding: 4px 8px;">IN </label>
      @else
      <label class="label label-primary" style="font-size: 9px;font-weight:600;padding: 4px 8px;">OUT </label>
      @endif
      <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>

      <label style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;" class="label">{{@$row->channel->name}}</label>
    
    <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>

    @if(cn($row, 'purpose.title', FALSE))
    <label style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;" class="label">{{ $row->purpose->title }}</label>
    <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
    @endif    

    <span class="text-muted2" style="font-size:12px;font-weight:400;">{{@$row->added_by_data->name}} </span>
    <span class="text-muted2" style="margin-left: 5px;font-size:10px;font-weight:400;"><i class="fa fa-circle" style="display: inline;font-size: 3px;color: #d4d1d1"></i> {{ date('d M Y', strtotime(@$row->created_at))}} </span>
    <span class="text-muted2" style="margin-left: 5px;font-size:10px;font-weight:400;"><i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> {{ date('H:i A', strtotime(@$row->created_at))}} </span>
    </span>
    
    <span style="float:right;padding-right: 3px;cursor: pointer;" class="crm_edit_btn" data-link="{{ url('admin/members/edit_coms') }}/{{ $row->id }}" data-toggle="tooltip" title="Edit" data-placement="top"><i class="fa fa-edit"></i>
    </span>
    </div>
  </div>
  @endforeach
  @else
    <p class="text-center content_middle text-bold"><i class="fa fa-warning"></i> No COMMS Available</p>
  @endif


<script type="text/javascript">
  $('.crm_edit_btn').on('click', function(){
      var link = $(this).data('link');
      modal_input('New COMMS',link);
  });
</script>