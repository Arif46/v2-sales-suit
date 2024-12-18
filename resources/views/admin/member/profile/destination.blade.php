@if($company_details->market_countries->count()>0)
<div class="tbl_header_btn_div">
	<div class="left">
		{{-- <div style="display: flex;">
        @foreach($company_details->market_countries as $row)
            <div class="country_div" style="padding:0 5px !important;display: flex;margin-right: 10px;">
                 <img class="img-responsive" height="20px" src="{{flag_url(cn($row,'iso_3166_2','#'))}}"  title="{{ $row->name }}" data-placement="top" aria-describedby="tooltip33676" onerror="this.src='{{ no_img() }}'" style="width: 20px;border-radius: 40px;">
                 <span style="font-weight: 400;font-size: small;margin-left: 5px;">{{ $row->name }}</span>
            </div>
        @endforeach
        </div> --}}
        
	</div>

	<div class="right" style="text-align: right;width: 10%;">
		<button class="btn btn-info btn-rounded open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'admin_add_market_country', 'company_id'=>$company_details->id]) }}" type="button" aria-haspopup="true" aria-expanded="false" data-title="Add Market Country">
       <i class="fa fa-plus"></i> Add
    </button>
	</div>
</div>
<div class="tbl_header_btn_div">
    <table class="table table-bordered table-striped mt-0" id="tab_tbl">
        <thead>
            <tr>
                <th class="text-center">SL</th>
                <th class="text-center">Flag</th>
                <th>Country Name</th>
                <th>Total University</th>
                <th>Total College</th>
                <th>Total Pathway</th>
                <th>SAMS Apply</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mkc as $key=>$row)
            <tr>
                <td class="text-center">{{ ++$key }}</td>
                <td class="text-center">
                    <img class="img-responsive" height="20px" src="{{flag_url(cn($row,'iso_3166_2','#'))}}"  title="{{ $row->name }}" data-placement="top" aria-describedby="tooltip33676" onerror="this.src='{{ no_img() }}'" style="width: 20px;border-radius: 40px;">
                </td>
                <td>{{ $row->name }}</td>
                <td class="text-center">{{ $result['uni'][$row->id] }}</td>
                <td class="text-center">{{  $result['college'][$row->id] }}</td>
                <td class="text-center">{{  $result['pathway'][$row->id] }}</td>
                <td class="text-center"> </td>
              
                
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
            

@else
<div class="tbl_header_btn_div">
    <div class="left">
        <dt><i class="fa fa-warning text-warning mr-1" style="color: #dc3545 !important;"></i> No Destination Available.</dt>
    </div>
    <div class="right" style="text-align: right;width: 10%;">
        <button class="btn btn-info btn-rounded open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'admin_add_market_country', 'company_id'=>$company_details->id]) }}" type="button" aria-haspopup="true" aria-expanded="false" data-title="Add Market Country">
       <i class="fa fa-plus"></i> Add
    </button>
    </div>
</div>
@endif

