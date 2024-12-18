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
</style>
<div class="row py-3 content_part">
	<div class="col-md-6 pl-1">
		<h3 style="font-size: 13px; font-weight: bold; margin-bottom: 10px; color: rgb(98, 95, 139);">Invoice and Order History</h3>
	</div>
	<div class="col-md-6 text-right mb-2">
		<button class="btn btn-info btn-rounded mr-2 open_modal_page" id="dd-header-add" data-title="Create New Invoice" data-url="{{ route('admin.modal-get', ['name'=>'create_billing_invoice']) }}">
           <i class="fa fa-plus"></i> Create Invoice
        </button>
	</div>
	<div class="col-md-6">
		<div class="card">
			<div class="title"><i class="fa fa-file mr-2"></i>Due Invoices</div>
			<div class="part_body">
				<div class="row">
		            <div class="col-md-12">
		                <table class="display table table-striped table-bordered" cellspacing="0" width="100%">
		                    <thead>
		                        <tr>
		                            <th>#</th>
		                            <th>Invoice No.</th>
		                            <th>Package Name</th>
		                            <th>Pricing Periods</th>
		                            <th>Invoice Date</th>
		                            <th>Payment Status</th>
		                            <th>Amount</th>
		                            <th>Options</th>
		                        </tr>
		                    </thead>
		                    <tbody>
		                        @foreach($due_invoices as $key => $row)
		                        <tr>
		                            <td class="table-check text-center">
		                                {{++$key}}
		                            </td>
		                            <td>
		                                #{{$row->invoice_no}}
		                            </td>
		                            <td>
		                                {{$row->package->name}}
		                            </td>
		                            <td>
		                                {{$row->pricing_period_data->name}}
		                            </td>
		                            <td class="color-blue-grey-lighter">
		                                @if(!empty($row->invoice_date))
		                                {{date('d M Y',strtotime($row->invoice_date))}}
		                                @else
		                                --
		                                @endif
		                            </td>
		                            <td class="text-center">
		                                @if($row->payment_status=='Paid')
		                                <label class="label label-success" style="padding: 3px 6px;height: 16px;font-size: 12px;font-weight: 500;">{{$row->payment_status}}</label>
		                                @else
		                                <label class="label label-info" style="padding: 3px 6px;height: 16px;font-size: 12px;font-weight: 500;">{{$row->payment_status}}</label>
		                                @endif
		                            </td>
		                            <td class="table-icon-cell text-right">
		                                £{{round($row->grand_total)}}
		                            </td>
		                            <td class="table-icon-cell text-center">

		                                <div class="tabledit-toolbar btn-toolbar" style="justify-content: center;">
		                                   <div class="btn-group btn-group-sm" style="float: none;">
		                                        <a href="#" class="dropdown-item pr-1 open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'sams_invoice_details', 'invoice_id'=>$row->id]) }}" data-title="Invoice Details" data-toggle="tooltip" title="View" style="border: 0px">
		                                          <span class="fa fa-eye new_action_btn"></span>
		                                        </a>
		                                    </div>
		                               </div>
		                            </td>
		                        </tr>
		                        @endforeach
		                    </tbody>
		                </table>
		            </div>
		        </div>
			</div>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card">
			<div class="title"><i class="fa fa-first-order mr-2"></i>Paid Invoices</div>
			<div class="part_body">
				<div class="row">
		            <div class="col-md-12">
		                <table class="display table table-striped table-bordered" cellspacing="0" width="100%">
		                    <thead>
		                        <tr>
		                            <th>#</th>
		                            <th>Invoice No.</th>
		                            <th>Package Name</th>
		                            <th>Pricing Periods</th>
		                            <th>Payment Date</th>
		                            <th>Payment Status</th>
		                            <th>Amount</th>
		                            <th>Options</th>
		                        </tr>
		                    </thead>
		                    <tbody>
		                        @foreach($paid_invoices as $key => $row)
		                        <tr>
		                            <td class="table-check text-center">
		                                {{++$key}}
		                            </td>
		                            <td>
		                                #{{$row->invoice_no}}
		                            </td>
		                            <td>
		                                {{$row->package->name}}
		                            </td>
		                            <td>
		                                {{$row->pricing_period_data->name}}
		                            </td>
		                            <td class="color-blue-grey-lighter">
		                                @if(!empty($row->payment_date))
		                                {{date('d M Y',strtotime($row->payment_date))}}
		                                @else
		                                --
		                                @endif
		                            </td>
		                            <td class="text-center">
		                                @if($row->payment_status=='Paid')
		                                <label class="label label-success" style="padding: 3px 6px;height: 16px;font-size: 12px;font-weight: 500;">{{$row->payment_status}}</label>
		                                @else
		                                <label class="label label-info" style="padding: 3px 6px;height: 16px;font-size: 12px;font-weight: 500;">{{$row->payment_status}}</label>
		                                @endif
		                            </td>
		                            <td class="table-icon-cell text-right">
		                                £{{round($row->grand_total)}}
		                            </td>
		                            <td class="table-icon-cell text-center">

		                                <div class="tabledit-toolbar btn-toolbar" style="justify-content: center;">
		                                   <div class="btn-group btn-group-sm" style="float: none;">
		                                        <a href="#" class="dropdown-item pr-1 open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'sams_invoice_details', 'invoice_id'=>$row->id]) }}" data-title="Invoice Details" data-toggle="tooltip" title="View" style="border: 0px">
		                                          <span class="fa fa-eye new_action_btn"></span>
		                                        </a>
		                                    </div>
		                               </div>
		                            </td>
		                        </tr>
		                        @endforeach
		                    </tbody>
		                </table>
		            </div>
		        </div>

			</div>
		</div>
	</div>
</div>