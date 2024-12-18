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
	.content_part .col-md-4{
		padding: 0 2px;
	}

	.part_body{
        margin-top: 15px;
        height: 274px;
    }
    .content_part{
        padding-bottom: 0 !important;
    }
    .part_body dl dt{
        font-size: 12px;
        margin-bottom: 10px;
        font-weight: 600;
    }
</style>
<div class="row py-3 content_part">
	<div class="col-md-12 pl-1">
		<h3 style="font-size: 13px; font-weight: bold; margin-bottom: 10px; color: rgb(98, 95, 139);">Stats Information</h3>
	</div>
	<div class="col-md-4">
		<div class="card">
			<div class="title"><i class="fa fa-bell mr-2"></i>Statistics</div>
			<div class="part_body">
			<table class="table table-bordered table-striped" id="tab_tbl">
			    <thead>
			    	<tr>
			            <th class="text-center">SL</th>
			            <th>Market Country</th>
			            <th>University</th>
			            <th>Lead</th>
			        </tr>
			    </thead>
			    <tbody>
			   @foreach($mkc as $key=>$row)
            <tr>
                <td class="text-center">{{ ++$key }}</td>
                <td class="text-left">
                    <img class="img-responsive" height="20px" src="{{flag_url(cn($row,'iso_3166_2','#'))}}"  title="{{ $row->name }}" data-placement="top" aria-describedby="tooltip33676" onerror="this.src='{{ no_img() }}'" style="width: 20px;border-radius: 40px;"> &nbsp; &nbsp; {{ $row->name }}
                </td>
               
                <td class="text-center">{{ $result['uni'][$row->id] }}</td>
                <td class="text-center">{{  $result['enr'][$row->id] }}</td>
                
            </tr>
            @endforeach
			    </tbody>
			</table>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="card">
			<div class="title"><i class="fa fa-check mr-2"></i>Product wise user access</div>
			<div class="part_body">
				<dl>
					<dt>Q Form</dt>
					<dt>Student Web Portal</dt>
					<dt>Subagent Portal</dt>
					<dt>Student Mobile App</dt>
				</dl>
			</div>
		</div>
	</div>
	<div class="col-md-4">
		<div class="card">
			<div class="title"><i class="fa fa-check mr-2"></i>Others</div>
			<div class="part_body">
				<dl>
					<dt>Total Events</dt>
					<dt>Total Appointments</dt>
					<dt>Total Tasks</dt>
					<dt>Total Reminder</dt>
				</dl>
			</div>
		</div>
	</div>
</div>