<dl style="position: relative;">
  @if($sales_details->main_contact_person || $sales_details->designation || $sales_details->phone)
    @if($sales_details->main_contact_person)
      <dd>Name</dd>
      <dt>{{ $sales_details->main_contact_person }}</dt>
    @endif
    @if($sales_details->family_name)
      <dd>Designation</dd>
      <dt>{{ $sales_details->designation }}</dt>
    @endif

    @if($sales_details->phone)
      <dd>Phone</dd>
      <dt>+ {{ $sales_details->contact_country->calling_code }} {{ $sales_details->phone }}</dt> 
    @endif
     
    @if($sales_details->email)
      <dd>Email</dd>
      <dt>{{ $sales_details->email }}</dt>
    @endif
     
  @else
    {{--
    <dt><i class="fa fa-warning text-warning mr-1"></i> No Primary Information Found.<small class="personal_info_edit text-info ml-2" data-link="{{url('agent/leads/edit-pi/'.$lead->id)}}" style="cursor: pointer;">Add New</small></dt>
    --}}
    <dt><i class="fa fa-warning text-warning mr-1"></i> No Primary Information Found.<small class="btn_primary_info_edit text-info ml-2" style="cursor: pointer;">Add New</small></dt>
  @endif
</dl>

