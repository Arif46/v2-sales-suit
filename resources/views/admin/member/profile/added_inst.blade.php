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
	<div class="col-md-12 pl-1">
		<h3 style="font-size: 13px; font-weight: bold; margin-bottom: 10px; color: rgb(98, 95, 139);">Requested Institutes List</h3>
	</div>
	<div class="col-md-6">
		<div class="card">
			<div class="title"><i class="fa fa-bell mr-2"></i>Pending List</div>
			<div class="part_body">
			<table class="table table-bordered table-striped" id="tab_tbl">
			    <thead>
			    	<tr>
			            <th class="text-center">SL</th>
			            <th>Country</th>
			            <th>Uni Name</th>
			            <th>Type</th>
			            <th>Date</th>
			            
			            <th class="text-center">Status</th>
			        </tr>
			    </thead>
			    <tbody>
			    	@if($added_uni->where('status',0)->count()>0)
			    	@foreach($added_uni as $key=>$row)
			        <tr>
			            <td class="text-center">{{ ++$key }} </td>
			            <td>{{ $row->country->name }}</td>
			            <td>{{$row->name}}</td>
			            <td>{{ $row->uni_type }}</td>
			            <td> {{ date('d-m-Y', strtotime(@$row->created_at)) }}</td>
			           

			            <td>
			            	<span class="badge badge-warning">Pending</span>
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
			<div class="title"><i class="fa fa-check mr-2"></i>Approved List</div>
			<div class="part_body">
			<table class="table table-bordered table-striped" id="tab_tbl">
			    <thead>
			    	<tr>
			            <th class="text-center">SL</th>
			            <th>Country</th>
			            <th>Uni Name</th>
			            <th>Type</th>
			            <th>Date</th>
			           
			            <th class="text-center">Status</th>
			        </tr>
			    </thead>
			    <tbody>
			        <tr>
			            @if($added_uni->where('status',1)->count()>0)
			    	@foreach($added_uni as $key=>$row)
			        <tr>
			            <td class="text-center">{{ ++$key }} </td>
			            <td>{{ $row->country->name }}</td>
			            <td>{{$row->name}}</td>
			            <td>{{ $row->uni_type }}</td>
			            <td> {{ date('d-m-Y', strtotime(@$row->created_at)) }}</td>
			           

			            <td>
			            	<span class="badge badge-success">Approved</span>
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