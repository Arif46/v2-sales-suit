<style type="text/css">
	#dd-header-add{
		background: #2e58a6;
		padding: 4px 10px;
	    font-size: 13px;
	    font-weight: 500;
	    letter-spacing: 0.2px;
	}
	#dd-header-add:after{
		display: inherit;
	}
	#dd-header-add .fa-plus{
		font-size: smaller;
	}
	.dropdown-menu.show{
		margin-left: -82px;
	}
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
	.content_part .col-md-3{
		padding: 0 2px;
	}
	.if_content .col-md-3{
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
<div class="row">
	<div class="col-md-10 mt-2">
		
	</div>
	<div class="col-md-2 text-right mt-2">
		<div class="dropdown">
			<button class="btn dropdown-toggle btn-info btn-rounded" id="dd-header-add" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
               <i class="fa fa-plus"></i> Create
            </button>
            <div class="dropdown-menu" aria-labelledby="dd-header-add">
                <span class="dropdown-item newComms cursor-pointer" data-link="{{ url('admin/members/add_coms') }}/{{$company_details->id}}">New COMMS</span>
                {{-- <a class="dropdown-item" href="#">New Appointment</a>
                @if(Auth::guard('admin')->user()->can('appointment_create'))
                <a class="dropdown-item" href="{{url('admin/appointments/create')}}">New Appointment</a>
                @endif --}}
                <a class="dropdown-item newTasks cursor-pointer" data-link="{{ url('admin/members/add_tasks') }}/{{$company_details->id}}">New Task</a>
               {{--  <a class="dropdown-item" href="#">New Reminder</a> --}}
            </div>
		</div>
	</div>
	<div class="col-md-12">

		<div class="row py-3 content_part">
			<div class="col-md-6">
				<div class="card">
					<div class="title"><i class="glyphicon glyphicon-transfer mr-2"></i>COMMS</div>
					<div class="part_body commsList">

					</div>
				</div>
			</div>
		{{-- 	<div class="col-md-3">
				<div class="card">
					<div class="title"><i class="fa fa-calendar mr-2"></i>Appointment</div>
					<div class="part_body">

					</div>
				</div>
			</div> --}}
			<div class="col-md-6">
				<div class="card">
					<div class="title"><i class="fa fa-tasks mr-2"></i>Task</div>
					<div class="part_body tasksList">

					</div>
				</div>
			</div>
		{{-- 	<div class="col-md-3">
				<div class="card">
					<div class="title"><i class="fa fa-bell-o mr-2"></i>Reminder</div>
					<div class="part_body">

					</div>
				</div>
			</div> --}}
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		get_coms();
		get_tasks();
	});

	function get_coms(){
		$('.commsList').load('{{ url('/') }}'+'/admin/members/get_coms/'+'{{ $company_details->id }}');
	}

	function get_tasks(){
		$('.tasksList').load('{{ url('/') }}'+'/admin/members/get_tasks/'+'{{ $company_details->id }}');
	}

	$('.newComms').on('click', function(){
	    var link = $(this).data('link');
	    modal_input('New COMMS',link);
	});

	$('.newTasks').on('click', function(){
	    var link = $(this).data('link');
	    modal_input('New Tasks',link);
	});
</script>