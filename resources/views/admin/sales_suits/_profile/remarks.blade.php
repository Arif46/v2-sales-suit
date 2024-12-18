<section class="box-typical box-typical-dashboard panel panel-default">
  <header class="box-typical-header">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-title" id="table_header"> 
            <h3 style="padding-left: 10px;font-size: 13px !important; font-weight: bold !important;color: #625f8b;"><i class="fa fa-comments"></i> REMARKS</h3>

            <i class="fa fa-plus remarks_enroll plus_icon open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'agency_remarks','id'=>$sales_details->id ]) }}" data-toggle="tooltip" data-title="Agency Remarks" data-original-title="Add New" aria-describedby="tooltip421276"></i>
            
        </div>
    </div>
  </header>
  <div class="box-typical-body panel-body custom_blue_scroll" style="background: #fff; height: 272px; overflow-y: auto;overflow-x: hidden;">
        @if(count($sales_details->remarks_all)>0) 
          @foreach($sales_details->remarks_all as $remark)
         <div class="box-typical-footer crm_activity pull-right" style="text-align: justify; display: flex;">
          <div class="single_remark" style="background: '#f9f9f9'; padding: 5px 7px; border: none; border-radius: 4px; margin-bottom: 15px;">
          <div class="left">
           <h3 style="font-size: 11px !important; font-weight: bold !important; color: black; margin-bottom: 8px;">
          {{@$remark->admin->name}}
        
            <small class="text-muted" style="display: inline-block; font-size: smaller; margin-left: 3px;">
              <span class="text-muted" style="font-size: 10px;">
                {{ date('d M Y', strtotime(@$remark->created_at))}} <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> {{ date('H:i A', strtotime(@$remark->created_at))}}
              </span>
            </small>
          </h3>
          <span style="color: #343434;font-weight: 400; font-size: 12.2px;">
            {{@$remark->remarks}}
          </span>
        </div>
        <div class="right">
          <br>
          <div class="dropdown">
                  <button class="btn btn-white dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false" style="background: transparent;border: none;"><i class="fa fa-ellipsis-v"></i></button>
                  <div class="dropdown-menu" style="padding: 10px; position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;" x-placement="bottom-start">
                    <ul>
                      <li>
                        <div class="checkbox pin_check remarks_pin" data-id="{{ $remark->id }}" style="padding-top: 6px;display: flex;cursor: pointer;">
                           <input type="checkbox" id="pin-{{$remark->id}}" data-id="{{$remark->id}}" class="update_pin hidden" @if($remark->pin_status == 1){{'value=on checked=checked'}}@else{{'value=off'}}@endif> <i class="fa fa-thumb-tack enroll_pin @if($remark->pin_status == 0){{'fa-rotate-45'}}@endif"></i>
                          <span class="ml-2" style="color: #86888a;font-weight: 600;">Pin</span>
                        </div>
                      </li>
                <li>
                  <span class="enrollment_remarks_edit open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'edit_agency_remarks','id'=>$remark->id ]) }}" style="display: flex;cursor: pointer;" data-title="Edit Agency Remarks"> <i class="fa fa-edit mr-1" style="padding-top: 3px;"></i> Edit</span>
                </li>
                <li>
                  <span class="agency_remarks_delete" style="border: 0px;cursor: pointer;display: flex;" data-link="{{ url('admin/sales-suits/remarks/delete') }}/{{$remark->id}}"><i class="fa fa-trash mr-1" style="padding-top: 2px;"></i> Delete</span>
                </li>
                
              </ul>
            </div>
          </div>
        </div>
      </div>
      </div>
      @endforeach
      @else
        <span class="info_middle text-danger">No Remark available</span>
        @endif        
               
  </div>
</section>