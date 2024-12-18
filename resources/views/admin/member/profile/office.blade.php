@if($company_details->offices->count()>0)
<div class="tbl_header_btn_div">
	<div class="left">
		
	</div>
	<div class="right">
		{{-- <button class="btn btn-info btn-rounded office_add" data-link="{{ url('admin/member/add_office') }}/{{ $company_details->id }}" type="button" aria-haspopup="true" aria-expanded="false">
       <i class="fa fa-plus"></i> Add
    </button> --}}

	</div>
</div>
<table class="table table-bordered table-striped" id="tab_tbl">
    <thead>
    	<tr>
            <th class="text-center">SL</th>
            <th>Office Name</th>
            <th>Country</th>
            <th>Email</th>
            <th>Address</th>
            <th>Hours </th>
            <th>Total Mail Sent </th>
           
        </tr>
    </thead>
    <tbody>
    	@foreach($company_details->offices as $key=>$row)
        <tr>
            <td class="text-center">{{ ++$key }}</td>
            <td>{{ $row->name }} <br/>
            	@if($row->officetype=='Branch Office')
            	<span class="badge badge-info"> Branch</span>
            	@elseif($row->officetype=='Head Office')
            	<span class="badge badge-success"> Head Office</span> 
            	@endif
            </td>
            <td>
            	<img class="img-responsive" src="{{flag_url(cn($row,'country.iso_3166_2','#'))}}" alt="{{ $row->country->full_name }}"  title="" data-placement="top" aria-describedby="tooltip33676" onerror="this.src='{{no_img()}}'" style="width: 20px;height: 14px;margin-right: 3px;">
				{{ $row->country->name }}
            </td>
            <td>{{ $row->email }}</td>
            <td>{{ $row->address }}</td>
            <td>
            	@php 
            	$office_start = json_decode($row->working_hour,true)['start'];
            	$office_end = json_decode($row->working_hour,true)['end'];
            	@endphp
            	{{@$office_start}} to {{@$office_end}}
			</td>
            <td>
                @php 

                $total_mail_sent = model('MailCounter')::where('office_id', $row->id )->sum('email_sent'); 
                @endphp

                {{ @$total_mail_sent }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@else
<div class="tbl_header_btn_div">
	<div class="left">
		<dt><i class="fa fa-warning text-warning mr-1" style="color: #dc3545 !important;"></i> No Office Available.</dt>
	</div>
	<div class="right" style="width: 10%;text-align: right;">
		<button class="btn btn-info btn-rounded office_add" data-link="{{ url('agent/subagents/office/add') }}/{{ $subagent->id }}" type="button" aria-haspopup="true" aria-expanded="false">
       <i class="fa fa-plus"></i> Add
    </button>
	</div>
</div>
@endif