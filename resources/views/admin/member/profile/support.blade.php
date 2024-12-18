<style type="text/css">
	.content_part .title{
		font-size: 12px; 
		font-weight: 600; 
		color: rgb(98, 95, 139);
	}
	.content_part .card{
		background: #f0f5f6;
    	min-height: 250px;
    	padding: 10px;
    	border-radius: 5px;
	}
	.content_part .col-md-6{
		padding: 0 2px;
	}

	.part_body{
        margin-top: 15px;
        height: 274px;
    }
    .content_part{
        padding-bottom: 0 !important;
    }

    .blue_scroll::-webkit-scrollbar-track { 
	  background-color: #f0f5f6;
	}

	.blue_scroll::-webkit-scrollbar {
	  width: 5px;
	  background-color: #f0f5f6;
	}

	.blue_scroll::-webkit-scrollbar-thumb { 
	  background-color: #00a8ff;
	}
</style>
<div class="row py-3 content_part">
	<div class="col-md-12 pl-1">
		<h3 style="font-size: 13px; font-weight: bold; margin-bottom: 10px; color: rgb(98, 95, 139);">Token Details</h3>
	</div>
	<div class="col-md-6">
		<div class="card">
			<div class="title"><i class="fa fa-bell mr-2"></i>Open Token</div>
			<div class="part_body blue_scroll" style="padding: 10px;height:275px;overflow-y: auto;overflow-x: hidden;border:1px solid #f2f3f5;">

				<table class="table table-bordered table-striped" id="tab_tbl">
			    <thead>
			    	<tr>
			            <th class="text-center">SL</th>
			            <th>Token Ref.</th>
			            <th class="text-center">Status</th> 
			            <th class="text-center">Action</th>
			        </tr>
			    </thead>
			    <tbody>
			    	@if($company_details->open_token)
			    	@foreach($company_details->open_token as $key=>$row)
			        <tr>
			            <td class="text-center">{{ ++$key }} </td>
			            <td>#{{ $row->ticket_number }}</td>
			            <td class="text-center">

			            	@if($row->status=="open")
                         		<label class="label label-success" style="background: #00a8ff;padding: .70em .4em;font-size: 10px;font-weight: 400;">Open</label> 
		                    @endif
		                    @if($row->status =="assigned")
		                         <label class="label label-success" style="background: #adb7be;padding: .70em .4em;font-size: 10px;font-weight: 400;">Assigned</label>
		                    @endif
		                    @if($row->status =="in_process")
		                       <label class="label label-success" style="background: darkorange;padding: .70em .4em;font-size: 10px;font-weight: 400;">Working</label>
		                        
		                    @endif 
			             </td>
			            <td class="text-center">
			            	<a href="{{ route('admin.tickets-details', $row->id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;">
                             <span class="fa fa-search mr-1"></span>
                           </a> 
                      
			            </td>  
			        </tr>
			        @endforeach
			        @endif
			    </tbody>
			</table>

			</div>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card">
			<div class="title"><i class="fa fa-check mr-2"></i>Completed</div>
			@if($complete_token_count >= 5)
			<div class="text-danger">Showing 5 out of {{ @$complete_token_count }}</div>
			@endif
			<div class="part_body">
				<table class="table table-bordered table-striped" id="tab_tbl">
			    <thead>
			    	<tr>
			            <th class="text-center">SL</th>
			            <th>Token Ref.</th>
			            <th class="text-center">Status</th> 
			            <th class="text-center">Action</th>
			        </tr>
			    </thead>
			    <tbody>
			    	@if($company_details->complete_token)
			    	@foreach($company_details->complete_token as $key=>$row)
			        <tr>
			            <td class="text-center">{{ ++$key }} </td>
			            <td>#{{ $row->ticket_number }}</td>
			            <td class="text-center"> 
			            	@if($row->status=="fixed")
                         		<label class="label label-success" style="background: #46c35f;padding: .70em .4em;font-size: 10px;font-weight: 400;">Fixed</label>
		                    @endif
		                    @if($row->status =="close")
		                         <label class="label label-danger" style="background: #adb7be;padding: .70em .4em;font-size: 10px;font-weight: 400;">Closed</label>
		                    @endif
			            	 
			             </td>
			            <td class="text-center">
			            	<a href="{{ route('admin.tickets-details', $row->id) }}" class="tooltips" target="_blank" data-toggle="tooltip" title="Details" style="color: #c3c3c3;font-size: 16px;border-bottom: 1px solid #fff;">
                             <span class="fa fa-search mr-1"></span>
                           </a> 
                      
			            </td>  
			        </tr>
			        @endforeach
			        @endif
			    </tbody>
			</table>
			</div>
		</div>
	</div>
</div>