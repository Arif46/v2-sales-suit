 <section class="box-typical box-typical-dashboard panel panel-default">
  <header class="box-typical-header">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-title" id="table_header"> 
            <h3 style="padding-left: 10px;font-size: 13px !important; font-weight: bold !important;color: #625f8b;"><span class="glyphicon glyphicon-transfer"></span> COMMS</h3>
            <span>
              
              <i class="fa fa-plus remarks_enroll open_modal_page plus_icon" data-url="{{ route('admin.modal-get', ['name'=>'add_agency_comms','id'=>$sales_details->id ]) }}" data-toggle="tooltip" data-title="ADD COOMS" data-original-title="Add New"></i>
            </span> 
            
        </div>
    </div>
  </header>
  <div class="box-typical-body panel-body custom_blue_scroll" style="background: #fff; height: 272px; overflow-y: auto;overflow-x: hidden;">
   @if(!empty($sales_details->agency_comms) && $sales_details->agency_comms->count()>0)
        @foreach($sales_details->agency_comms as $comms)
        <div class="box-typical-footer crm_activity" style="text-align: justify;">
          
          <span style="font-weight: 600;">{{$comms->remarks}}</span>
          <div style="position: relative;">
          <span style="position: absolute;top: 3px;"> 
          </span>
            <span>
            @if($comms->type=='Incoming')
            <label class="label label-success" style="font-size: 9px;font-weight:600;padding: 4px 8px;">IN </label>
            @else
            <label class="label label-primary" style="font-size: 9px;font-weight:600;padding: 4px 8px;">OUT </label>
            @endif
            <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>

            <label style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;" class="label">{{@$comms->channel->name}}</label>
          
          <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>

          @if(cn($comms, 'purpose.title', FALSE))
          <label style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;" class="label">{{ $comms->purpose->title }}</label>
          <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
          @endif    

          <span class="text-muted2" style="font-size:12px;font-weight:400;">{{@$comms->added_by_data->name}} </span>
          <span class="text-muted2" style="margin-left: 5px;font-size:10px;font-weight:400;"><i class="fa fa-circle" style="display: inline;font-size: 3px;color: #d4d1d1"></i> {{ date('d M Y', strtotime(@$comms->created_at))}} </span>
          <span class="text-muted2" style="margin-left: 5px;font-size:10px;font-weight:400;"><i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> {{ date('H:i A', strtotime(@$comms->created_at))}} </span>
          </span>
          
          <span style="float:right;padding-right: 3px;cursor: pointer;" class="crm_edit_btn open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'edit_agency_comms','id'=>$comms->id ]) }}" data-toggle="tooltip" data-title="Edit COMMS" data-placement="top"><i class="fa fa-edit"></i>
          </span>
          </div>
        </div>
        @endforeach
        @else
          <p class="text-center content_middle text-bold"><i class="fa fa-warning"></i> No COMMS Available</p>
        @endif  
  </div>
</section>