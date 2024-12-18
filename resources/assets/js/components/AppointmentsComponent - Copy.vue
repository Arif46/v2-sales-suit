<style>
.white-box{
	background: #fff;
	border-radius: 5px;
	padding: 10px;
}

.form-label{
	font-size: 12px;
	font-weight: 600;
}

.appointment_pending_status{
	color: #FA424A; 
}
</style>

<template>
<div>

	<div class="row">
		<div class="col">
			<h6 class="mt-2">
				<strong>Appointment List</strong>
			</h6>
		</div>
		<div class="col text-right">
			<a :href="baseUrl+'/agent/appointments/create'" class="btn btn-primary btn-sm">
				<i class="fa fa-plus"></i>
				Add New
			</a>
		</div>
	</div>

	<div class="row">
		<div class="col">
			<section class="tabs-section">
				<div class="tabs-section-nav tabs-section-nav-icons">
					<div class="tbl">
						<ul class="nav" role="tablist">
							<li class="nav-item">
								<a class="nav-link active" href="#general_appointment" role="tab" data-toggle="tab" aria-expanded="true">
									<span class="nav-link-in">
										<i class="fa fa-address-book fa-lg" aria-hidden="true"></i>
										General Appointment
									</span>
								</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="#event_appointment" role="tab" data-toggle="tab" aria-expanded="false">
									<span class="nav-link-in">
										<i class="fa fa-address-book-o fa-lg" aria-hidden="true"></i>
										Event Appointment
									</span>
								</a>
							</li>
						</ul>
					</div>
				</div><!--.tabs-section-nav-->

				<div class="tab-content">

					<div role="tabpanel" class="tab-pane fade in active show" id="general_appointment" aria-expanded="true">

						<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
						  <button type="button" class="btn btn-primary-outline">
						  	Last Month
						  </button>
						  <button type="button" class="btn btn-primary">
						  	Last Week
						  </button>
						  <button type="button" class="btn btn-primary-outline">
						  	Today
						  </button>
						</div>

						<div class="table-responsive mt-3">
							<table class="table table-bordered table-hover table-sm">
								<tbody>
								<tr>
									<th width="1">
										#
									</th>
									<th>Appointment Number</th>
									<th>Client Information</th>
									<th>Contact No</th>
									<th>Type</th>
									<th>Time</th>
									<th>Waiting Time</th>
									<th>Status</th>
									<th class="text-center">Action</th>
								</tr>

								<tr v-for="(row, index) in resource.general_appointments.data">
									<td v-html="page_current_sl(resource.general_appointments.from, index)"></td>
									<td v-html="row.appointment_number"></td>
									<td>
										<span v-html="cn(row, 'lead.given_name', '')"></span>
										<span v-html="cn(row, 'lead.family_name', '')"></span>
									</td>
									<td>
										<span v-if="cn(row, 'lead.lead_contact.mobile_country.calling_code', false)" v-html="'+'+row.lead.lead_contact.mobile_country.calling_code"></span>
										<span v-if="cn(row, 'lead.lead_contact.mobile', false)" v-html="row.lead.lead_contact.mobile"></span>
									</td>
									<td v-html="row.type"></td>
									<td v-html="moment(row.start_datetime).format('LT')"></td>
									<td></td>
									<td>
										<span v-if="row.status=='Pending'" class="appointment_pending_status">
											<i class="fa fa-map-signs" aria-hidden="true"></i>
											{{ row.status }}
										</span>
									</td>
									<td class="text-center">
										<div class="btn-group widget-menu">
											<i class="fa fa-ellipsis-v fa-lg text-secondary hand" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
											<div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end">
												<a class="dropdown-item" href="#">
													<i class="fa fa-list-alt" aria-hidden="true"></i>
													View
												</a>
												<a class="dropdown-item" href="#">
													<i class="fa fa-pencil-square" aria-hidden="true"></i>
													Edit
												</a>
											</div>
										</div>
									</td>
								</tr>

								</tbody>
							</table>

						</div>

						<div class="mt-3" v-if="resource.general_appointments">
							<button class="btn btn-sm btn-info" v-on:click="paginate_general_appointments('first')">
							  <i class="fa fa-step-backward" aria-hidden="true"></i>
							</button>
							<button class="btn btn-sm btn-info" v-on:click="paginate_general_appointments('previous')" v-bind:disabled="cn(resource.general_appointments, 'prev_page_url', false)==false">
							  <i class="fa fa-play fa-flip-horizontal" aria-hidden="true"></i>
							</button>
							<button class="btn btn-sm btn-info" v-on:click="paginate_general_appointments('next')" v-bind:disabled="cn(resource.general_appointments, 'next_page_url', false)==false">
							  <i class="fa fa-play" aria-hidden="true"></i>
							</button>
							<button class="btn btn-sm btn-info" v-on:click="paginate_general_appointments('last')">
							  <i class="fa fa-step-forward" aria-hidden="true"></i>
							</button>
							<small>
							  Showing from
							  <span v-html="resource.general_appointments.from"></span>
							  to
							  <span v-html="resource.general_appointments.to"></span>
							  of
							  <span v-html="resource.general_appointments.total"></span>
							  items
							</small>
						</div>

					</div><!--.tab-pane-->

					<div role="tabpanel" class="tab-pane fade" id="event_appointment" aria-expanded="false">

						<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
						  <button type="button" class="btn btn-primary-outline">
						  	Last Month
						  </button>
						  <button type="button" class="btn btn-primary">
						  	Last Week
						  </button>
						  <button type="button" class="btn btn-primary-outline">
						  	Today
						  </button>
						</div>

						<div class="table-responsive mt-3">
							<table class="table table-bordered table-hover table-sm">
								<tbody>
								<tr>
									<th width="1">
										#
									</th>
									<th>Appointment Number</th>
									<th>Client Information</th>
									<th>Contact No</th>
									<th>Type</th>
									<th>Time</th>
									<th>Waiting Time</th>
									<th>Status</th>
									<th class="text-center">Action</th>
								</tr>

								<tr v-for="(row, index) in resource.event_appointments.data">
									<td v-html="page_current_sl(resource.event_appointments.from, index)"></td>
									<td v-html="row.appointment_number"></td>
									<td>
										<span v-html="cn(row, 'event_query.given_name', '')"></span>
										<span v-html="cn(row, 'event_query.family_name', '')"></span>
									</td>
									<td>
										<span v-if="cn(row, 'event_query.mobile_country.calling_code', false)" v-html="'+'+row.event_query.mobile_country.calling_code"></span>
										<span v-if="cn(row, 'event_query.mobile', false)" v-html="row.event_query.mobile"></span>
									</td>
									<td v-html="row.type"></td>
									<td v-html="moment(row.start_datetime).format('LT')"></td>
									<td></td>
									<td>
										<span v-if="row.status=='Pending'" class="appointment_pending_status">
											<i class="fa fa-map-signs" aria-hidden="true"></i>
											{{ row.status }}
										</span>
									</td>
									<td class="text-center">
										<div class="btn-group widget-menu">
											<i class="fa fa-ellipsis-v fa-lg text-secondary hand" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
											<div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end">
												<a class="dropdown-item" href="#">
													<i class="fa fa-list-alt" aria-hidden="true"></i>
													View
												</a>
												<a class="dropdown-item" href="#">
													<i class="fa fa-pencil-square" aria-hidden="true"></i>
													Edit
												</a>
											</div>
										</div>
									</td>
								</tr>

								</tbody>
							</table>

						</div>

						<div class="mt-3" v-if="resource.event_appointments">
							<button class="btn btn-sm btn-info" v-on:click="paginate_event_appointments('first')">
							  <i class="fa fa-step-backward" aria-hidden="true"></i>
							</button>
							<button class="btn btn-sm btn-info" v-on:click="paginate_event_appointments('previous')" v-bind:disabled="cn(resource.event_appointments, 'prev_page_url', false)==false">
							  <i class="fa fa-play fa-flip-horizontal" aria-hidden="true"></i>
							</button>
							<button class="btn btn-sm btn-info" v-on:click="paginate_event_appointments('next')" v-bind:disabled="cn(resource.event_appointments, 'next_page_url', false)==false">
							  <i class="fa fa-play" aria-hidden="true"></i>
							</button>
							<button class="btn btn-sm btn-info" v-on:click="paginate_event_appointments('last')">
							  <i class="fa fa-step-forward" aria-hidden="true"></i>
							</button>
							<small>
							  Showing from
							  <span v-html="resource.event_appointments.from"></span>
							  to
							  <span v-html="resource.event_appointments.to"></span>
							  of
							  <span v-html="resource.event_appointments.total"></span>
							  items
							</small>
						</div>
						
					</div><!--.tab-pane-->

				</div><!--.tab-content-->
			</section>
		</div>
	</div>

</div>
</template>

<script>
    export default {
    	props:['baseUrl'],
    	data:function(){
    		return {
    			resource:{
    				general_appointments:[],
					event_appointments:[]
    			}
    		}
    	},
    	methods:{
    		reset_data:function(){
    			
    			var ref=this;

    			ref.fetch_remote(ref.baseUrl+"/agent/appointments/get/general_appointment_list", function(res){
    				ref.resource.general_appointments=res.data;
    			});

    			ref.fetch_remote(ref.baseUrl+"/agent/appointments/get/event_appointment_list", function(res){
    				ref.resource.event_appointments=res.data;
    			});

    		},
    		lead_img_url:function(name){
    			return this.baseUrl+'/uploads/lead_images/'+name;
    		},
            page_current_sl:function(from, index){

            	return from+index;

            },
            paginate_general_appointments:function(args=null){

            	var ref=this;

            	ref.laravel_pagination(
            		ref.resource.general_appointments,
            		args,
            		null,
            		function(res){
            			ref.resource.general_appointments=res.data;
            		}
            	);

            },
            paginate_event_appointments:function(args=null){

            	var ref=this;

            	ref.laravel_pagination(
            		ref.resource.event_appointments,
            		args,
            		null,
            		function(res){
            			ref.resource.event_appointments=res.data;
            		}
            	);

            }
    	},
    	created:function(){
    		var ref=this;
    		ref.reset_data();
    	}
    }
</script>
