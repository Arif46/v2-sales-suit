<div class="card p-3" style="color: rgb(253 137 22); background: #eefee5;border-width: 1px; border-radius: .25rem; background: #f6f8fa !important; border-color: #ff7f00 #b7b4d4 #b7b4d4 #ff7f00;">
  <div class="row">
    <div class="col-sm-4" style="display: grid;">
      <span style="color: #333;text-transform: uppercase;font-size: smaller;">Lead ID</span>
     {{--  <strong style="font-size: 11px;text-transform: uppercase;">{{ $sales_details->lead_ref_no }}</strong> --}}
      <dt style="margin-top: 4px;"> @if($sales_details->lead_ref_no) {{ $sales_details->lead_ref_no }} @else <span class="text-danger">N/A</span> @endif </dt>
    </div>
    {{-- <div class="col-sm-4" style="display: grid;"> --}}
      {{-- <span style="color: #333;text-transform: uppercase;font-size: smaller;">File NO</span>
      <strong style="font-size: 11px;text-transform: uppercase;">
      @if($lead->file_number) {{ $lead->file_number }} @else <span class="text-danger">N/A</span> @endif </strong>
      <dt style="margin-top: 4px;">@if($lead->file_number) {{ $lead->file_number }} @else <span class="text-danger">N/A</span> @endif</dt> --}}
   {{--  </div> --}}
    <div class="col-sm-6" style="display: grid;">
      <span style="color: #333;text-transform: uppercase;font-size: smaller;">Status</span> 
     
      <dt style="text-transform: uppercase;display: flex;margin-top: 4px;"> 
       @if(isset($priority_images[$sales_details->agent_priority]))
          <img src="{{ asset('/assets/custom/img/status_icon/'.$priority_images[$sales_details->agent_priority])}}" alt="Fast Track" data-toggle="tooltip" title="{{ $sales_details->agent_priority }}" data-placement="top" style="height: 14px; margin-right: 2px;" />  
        @endif 
        {{ $sales_details->agent_priority }} 
      </dt>
      {{--  @if(agent_has_permission('lead_edit')) --}}
      <div class="btn-group" style="position: initial;">
        <input type="hidden" name="id" value="{{ $sales_details->id }}">
        <button type="button" class="add_new mr-1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-pencil"></i></button>
        <div class="dropdown-menu">
          <a class="dropdown-item agency_priority_options" data-priority="Priority" data-id ="{{ $sales_details->id }}">Highest Priority</a>
          <a class="dropdown-item agency_priority_options" data-priority="Regular" data-id ="{{ $sales_details->id }}">Regular</a>
          <a class="dropdown-item agency_priority_options" data-priority="Potential" data-id ="{{ $sales_details->id }}">Potential</a>
          <a class="dropdown-item agency_priority_options" data-priority="Future Lead" data-id ="{{ $sales_details->id }}">Future Lead</a>
          <a class="dropdown-item agency_priority_options" data-priority="Not Perspective" data-id ="{{ $sales_details->id }}">Not Perspective</a>
           
        </div>
      </div>
      {{-- @endif --}}
    </div>
  </div>
</div>


<div class="card p-3">
    <div class="info-palate mt-0" style="border-bottom: .5px dashed #e3e8ec; padding-bottom: 10px;"> 
      <div id="title_design_div_new">
        <div class="left">
         <span class="badge badge-primary" id="enroll_badge">Contact Information</span>
        </div>
        <div class="right" style="float: right; margin-top: -23px;" >
          <div class="add_new_n btn_primary_info_edit" data-title="Edit Personal Info" title="Edit Personal Info">
            <span><i class="fa fa-pencil"></i></span>
          </div>
        </div>
      </div> 

      <div class="load_primary_information"></div>
      <script type="text/javascript">
        $(function(){ 

            $('.load_primary_information').empty();
            fetch_sub_content('.load_primary_information' , "{{ route('admin.sub-content', ['name'=>'full_profile_primary_information', 'id'=>$sales_details->id]) }}"); 

            $('.load_primary_information').empty();
            $(document).on('click', '.btn_primary_info_edit', function(){
              $('.load_primary_information').empty();
              fetch_sub_content('.load_primary_information' , "{{ route('admin.sub-content', ['name'=>'primary_info_edit', 'id'=>$sales_details->id]) }}");
            });
        });
      </script>

      {{-- <dl style="position: relative;">
        @if($lead->given_name || $lead->family_name || $lead->dob)
          @if($lead->given_name)
            <dd>Given Name</dd>
            <dt>{{ $lead->given_name }}</dt>
          @endif
          @if($lead->family_name)
            <dd>Family Name</dd>
            <dt>{{ $lead->family_name }}</dt>
          @endif
          @if($lead->dob)
            <dd>Date Of Birth</dd>
            <dt>
              {{date('d M Y',strtotime($lead->dob))}} @php $date = new DateTime($lead->dob); $now = new DateTime(); $interval = $now->diff($date); $age_year=$interval->y; $age_month=$interval->m; @endphp ({{ $age_year }} Years {{ $age_month }} Months) 
            </dt>
          @endif
        @else
          <dt><i class="fa fa-warning text-warning mr-1"></i> No Primary Information Found.<small class="personal_info_edit_dd text-info ml-2" data-link="{{url('agent/leads/edit-pi/'.$lead->id)}}" style="cursor: pointer;">Add New</small></dt>
        @endif
      </dl> --}}



    </div>
    </div> 

    <script type="text/javascript">
      
      $(function(){
        fetch_sub_content(
          '#load_primary_information',
          "{{ route('admin.sub-content', ['name'=>'full_profile_primary_information', 'id'=>$sales_details->id]) }}"
        );


        $('.agency_priority_options').on('click', function(){

        var self =$(this);  
        var form_data={
          _token: "{{ csrf_token() }}",
          id: self.data('id'),
          priority: self.data('priority')
        }

        //alert(form_data);

        $.post("{{ route('admin.ajax-post', ['name'=>'agency_priority_options']) }}", form_data).done(function(res){

          if(res.msg) var msg=res.msg
          else msg="Status Updated Successfuly!."

          pop_up_msg(msg, 'success', function(){
            //window.location.reload();
          });
          
        }).fail(function(error){

          pop_up_msg(
            'Sorry!, request submission failed.',
            'error'
          );

        });

      });

      });
    </script>