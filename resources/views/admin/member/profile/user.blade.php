@if($company_details->agents->count()>0)
<div class="tbl_header_btn_div">
	<div class="left">
		
	</div>

</div>
<table class="table table-bordered table-striped" id="tab_tbl">
    <thead>
    	<tr>
            <th class="text-center">SL</th>
            <th>Name</th>
            <th>Office</th>
            <th>Role</th>
            <th>Created</th>
            <th>Email</th>
            <th class="text-center">Status</th>
            <th>Last Login </th>
           
        </tr>
    </thead>
    <tbody>
    	@foreach($company_details->agents()->where('type', '!=', 2)->orderBy('name','ASC')->get() as $key => $row)
        <tr>
            <td class="text-center">{{ ++$key }}</td>
            <td>
                {{ $row->name }}
                @if(cn($row, 'primary', FALSE))
                <i class="fa fa-shield" aria-hidden="true" data-toggle="tooltip" data-original-title="Super Admin" style="top: 1px;position: relative;margin-left: 3px;"></i>
                @endif
            </td>
            <td>{{ @$row->agent_info->office->name }} </td>
            <td>{{ @$row->agent_role->related_role->name }} </td>
            <td> {{ date('d M Y', strtotime($row->created_at)) }}
            <td>{{ $row->email }}</td>
            <td class="text-center">
            	 @if($row->status == 1) <span class="badge badge-success">Active </span>
            	 @else <span class="badge badge-warning"> Inactive </span>
            	@endif
            </td>
            <td>{{ date('d M Y H:i A',strtotime(@$row->last_login->start_time)) }} </td>
      
        </tr>
        @endforeach
    </tbody>
</table>

@else
<div class="tbl_header_btn_div">
	<div class="left">
		<dt><i class="fa fa-warning text-warning mr-1" style="color: #dc3545 !important;"></i> No User Available.</dt>
	</div>
	<div class="right">
		{{-- <button class="btn btn-info btn-rounded subagent_user_create" data-link="{{ url('agent/subagents/users/create') }}/{{$company_details->id}}" type="button" aria-haspopup="true" aria-expanded="false">
       <i class="fa fa-plus"></i> Add
    </button> --}}
    <button class="btn btn-info btn-rounded open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'add_company_user', 'company_id'=>$company_details->id]) }}" data-title="Add Member User" type="button" aria-haspopup="true" aria-expanded="false">
       <i class="fa fa-plus"></i> Add
    </button>
	</div>
</div>
@endif