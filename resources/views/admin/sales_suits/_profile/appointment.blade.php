<section class="box-typical box-typical-dashboard panel panel-default">
  <header class="box-typical-header">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-title" id="table_header"> 
            <h3 style="padding-left: 10px;font-size: 13px !important; font-weight: bold !important;color: #625f8b;"><i class="fa fa-tasks"></i> Appointment</h3>
            
            <i class="fa fa-plus remarks_enroll  open_modal_page plus_icon" data-title="Create Appointment" data-url="{{ route('open.modal-page', ['name'=>'add_sales_admin_appointment', 'sales_id'=>$sales_details->id, 'auth_admin_id'=>$auth_admin->id]) }}" data-toggle="tooltip" ></i>
            
        </div>
    </div>
  </header>

  <div class="box-typical-body panel-body custom_blue_scroll" style="background: #fff; height: 272px; overflow-y: auto;overflow-x: hidden;">
    @if( @$sales_details->appointment->count()>0) 
        <ul class="dashed_list">
        @foreach($sales_details->appointment as $row) 
        <div class="box-typical-footer crm_activity" style="text-align: justify;">
          <li>
            <span class="text-muted">
              {{ $row->assigned->name }}
            </span>  
          
            <span class="badge badge-pill badge-sams">
            {{ convert_tz($row->timezone, $admin_timezone, $row->start_datetime)->format('d M Y g:i A') }}
            </span>
              
              <small>
              {{ $row->length }} Minutes
              </small>
             
              <span class="open_modal_page hand"  data-title="Change Appointment Status" data-url="{{ route('open.modal-page', ['name'=>"change_admin_appointment_status", 'appointment_id'=>$row->id, 'auth_admin_id'=>$auth_admin->id]) }}">
                  @if($row->status=="Pending")
                  <span class="badge badge-warning badge-pill">
                    Pending
                  </span>
                  @elseif($row->status=="Confirmed")
                  <span class="badge badge-success badge-pill">
                    Confirmed
                  </span>
                  @elseif($row->status=="Attended")
                  <span class="badge badge-success badge-pill">
                    Attended
                  </span>
                  @elseif($row->status=="Canceled")
                  <span class="badge badge-danger badge-pill">
                    Canceled
                  </span>
                  @elseif($row->status=="Declined")
                  <span class="badge badge-danger badge-pill">
                    Declined
                  </span>
                  @endif
              </span> 
             
          </li>
          </div>
        @endforeach 
        </ul> 
      @else
      <p class="text-center text-bold content_middle"><i class="fa fa-warning"></i> No Appointment Found</p>
      @endif   
  </div>
</section>