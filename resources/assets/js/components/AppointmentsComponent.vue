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
.table.table-sm td{
	border-top: 1px solid #e9ecef;
	font-size: 13px;
	font-weight: 600;
}
.table.table-sm tr{
	border-left: 1px solid #e9ecef;
	border-right: 1px solid #e9ecef;
}
.table.table-sm tr:first-child{
	border: none;
}
.table.table-sm th{
	border-top-color: #fff !important;
	font-weight: 600;
	font-size: 14px;
}
.table.table-sm tr:last-child{
	border-bottom: 1px solid #e9ecef;
}
.fa-circle{
	font-size: 8px;
	color: #d1d0d8;
}
.waiting_time_30{
	background: antiquewhite;
	border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
}
.waiting_time_30 span{
	color: crimson;
	font-size: small;
}
.waiting_time_20{
	background: #ffe3ba;
	border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
}
.waiting_time_20 span{
	color: #e38700;
	font-size: small;
}
.waiting_time_5{
	background: aliceblue;
	border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
}
.waiting_time_5 span{
	color: lightseagreen;
	font-size: small;
}
.waiting_time_not_arrived{
	background: #d1f2ff;
	border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
}
.waiting_time_not_arrived span{
	color: #00a8ff;
	font-size: small;
}
.status_arrived, .status_cancelled, .status_awaiting, .status_rescheduled{
	padding: 2px 7px;
    box-shadow: 2px 4px 5px #ebe9ea !important; 
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    border-bottom-left-radius: 12px;
    border-bottom-right-radius: 12px;
}
.status_arrived strong{
	color: #46c35f;
}
.status_cancelled strong{
	color: skyblue;
}
.status_awaiting strong{
	color: darkgray;
}
.status_rescheduled strong{
	color: darkorange;
}
.table a{
	border-bottom: none;
}
.btn_div {
    float: left;
    width: 100%;
    background: rgb(255, 255, 255);
    padding: 0px;
}
.single_btn{
    display: inline-block;
}
.single_btn .btn{
    font-weight: 400;
    font-size: smaller;
    padding: 5px 13px;
    border: solid 1px #d6e2e8;
    color: #3a3a3a;
    background: #fff;
    margin-top: 0 !important;
}
.single_btn .btn:hover{
    color: #00a8ff;
}
.active_anc{
    background: aliceblue !important;
    color: #00a8ff !important;
    border: 1px solid #00a8ff;
}
.single_btn .active_btn{
	color: #00a8ff;
}
.search_filter_box .form-group {
    margin-right: 8px;
    width: 14%;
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

						<!-- <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
						  <button type="button" class="btn btn-primary-outline">
						  	Last Month
						  </button>
						  <button type="button" class="btn btn-primary">
						  	Last Week
						  </button>
						  <button type="button" class="btn btn-primary-outline">
						  	Today
						  </button>
						</div> -->

						<div class="row mt-4">
        <div class="col">
            <div class="top_application">
               <div class="app-content">
                <div class="search_filter_box d-flex">
                    <fieldset class="form-group">
                        <label class="form-label semibold">
                            Service
                        </label>
                        <select id="service" v-model="general_search.service" class="form-control">
                            <option value="">Choose One</option>
                            <option :value="{id: service.id, name: service.name}" v-for="service in resource.services">{{service.name}}</option>
                        </select>
                    </fieldset>
                    <fieldset class="form-group">
                        <label class="form-label semibold">
                            Counsellor
                        </label>
                        <select id="service" v-model="general_search.counsellor" class="form-control">
                            <option value="">Choose One</option>
                            <option :value="{id: counsellor.id, name: counsellor.name}" v-for="counsellor in resource.counsellor">{{counsellor.name}}</option>
                        </select>
                    </fieldset>
                    <fieldset class="form-group">
                        <label class="form-label semibold">
                            Status
                        </label>
                        <select v-model="general_search.status" class="form-control">
                            <option selected="" disabled="" value="">Choose One</option>
                            <option value="Checked-In">Checked-In</option>
                            <option value="Pending">Awaiting</option>
                           
                        </select>
                    </fieldset>
                    <fieldset class="form-group">
                        <label class="form-label">
                            Date
                        </label>

                        <div class="input-group dateNicon">
                            <flat-pickr v-model="general_search.date"
                                :config="flat_config"
                                class="form-control picDateCond" 
                                placeholder="From"           
                            ></flat-pickr>
                        </div>
                    </fieldset>
                    <fieldset class="form-group">
                        <label class="form-label semibold">
                            Time Range
                            <span class="color-red">*</span>
                        </label>
                        
                        <flat-pickr
							:config="time_pickr_config"
							class="form-control form-control-sm" 
							placeholder="__:__" 
							v-model="general_search.timestart"             
						></flat-pickr>
                    </fieldset>
                    <fieldset class="form-group">
                    	<label class="form-label semibold" style="color: #fff !important;">
                            To
                        </label>
                        <flat-pickr
							:config="time_pickr_config"
							class="form-control form-control-sm" 
							placeholder="__:__" 
							v-model="general_search.timeend"             
						></flat-pickr>
                    </fieldset>

                    <fieldset class="form-group mt-3 mr-3 text-right">
                      
                        <span class="btn btn-inline btn-info btn-sm ladda-button applyBtn" data-style="expand-right" data-size="s" style="border: none; background: #00a8ff !important; line-height: normal;border-radius: 40px;" v-on:click="general_search_click()">
                            <span class="ladda-label">Search</span>
                            <span class="ladda-spinner"></span>
                        </span>
                        <a title="Clear Search Result" v-on:click="general_search_clear()">
                            <strong>Clear</strong>
                        </a>

                    </fieldset>

                </div>
                </div>
            </div>
        </div>
        
    </div>



						<div class="btn_div">
	                        <div class="single_btn">
	                            <button type="button" :class="'btn btn-inline '+ active(general_appointment_at=='today' ,'active_btn')" @click="change_general_appointment_position('today')">Today</button>
	                        </div>
	                        <div class="single_btn">
	                            <button type="button"  :class="'btn btn-inline '+ active(general_appointment_at=='next_week' ,'active_btn')" @click="change_general_appointment_position('next_week')">Next Week</button>
	                        </div>
	                        <div class="single_btn">
	                            <button type="button"  :class="'btn btn-inline '+ active(general_appointment_at=='next_month' ,'active_btn')" @click="change_general_appointment_position('next_month')">Next Month</button>
	                        </div>
	                    </div> 

						<div class="table-responsive mt-3">
							<table class="table table-hover table-sm">
								<tbody>
								<tr>
									<th width="1">SL</th>
									<th class="text-center">Appointment Ref.</th>
									<th>Client Information</th>
									<th class="text-center">Contact No</th>
									<th class="text-center">Email</th>
									<th class="text-center">Appointment Time</th>
									<th class="text-center">Waiting Time</th>
									<th class="text-center">Status</th>
									<th class="text-center">Action</th>
								</tr>

								<tr v-if="!row_exists(cn(resource, 'general_appointments.data', []))">
									<td class="text-center" colspan="9">
										<strong>
											<i class="fa fa-exclamation-triangle text-warning fa-lg" aria-hidden="true"></i>
											No Appointment Available.
										</strong>
									</td>
								</tr>

								<tr v-else v-for="(row, index) in resource.general_appointments.data">
									<td v-html="page_current_sl(resource.general_appointments.from, index)"></td>
									<td v-html="cn(row, 'appointment_number', '-')" class="text-center"></td>
									<td>
										<div class="row">
											<div class="col-lg-2" style="align-self: center;">
												<img id="blah" :src="urls.lead_image+cn(row, 'lead.image', '_')" alt="Lead Image" data-toggle="tooltip" data-placement="top" class="circle_img" style="width: 35px; height: 35px; border-radius: 40px; margin-top: 2px;" @error="no_img">
											</div>
											<div class="col-lg-10">
												<span v-html="cn(row, 'lead.given_name', '')" :title="cn(row, 'lead.id', '')"></span>
												<span v-html="cn(row, 'lead.family_name', '')"></span><br>
												<span style="color: rgb(105, 105, 105);font-size: 13px;font-weight: 300;">

													<!-- City
													<i class="fa fa-circle"></i> -->
													<span v-if="cn(row, 'lead.city', null)">
														{{ row.lead.city }}
														<i class="fa fa-circle"></i>
													</span>
													<span v-if="cn(row, 'service.name', null)">
														{{ row.service.name }}
														<i class="fa fa-circle"></i>
													</span>

													<span v-if="row.length">
														{{ row.length }} Mins
													</span>

												</span>
											</div>
										</div>
									</td>
									<td>
										<span v-if="cn(row, 'lead.lead_contact.mobile_country.calling_code', false)" v-html="'+'+row.lead.lead_contact.mobile_country.calling_code"></span>
										<span v-if="cn(row, 'lead.lead_contact.mobile', false)" v-html="row.lead.lead_contact.mobile"></span>
									</td>
									<td v-html="" class="text-center"></td>
									<td v-html="moment(row.start_datetime).format('LT')" class="text-center"></td>

									<td class="text-center">
										<div v-if="row.waiting_time" class="waiting_time_20">
											<span>{{ row.waiting_time }}</span>
										</div>								

										<div v-else-if="!row.attended_at" class="waiting_time_not_arrived">
											<span>Not Arrived</span>
										</div>
									</td>

									<td>
										<div v-if="row.status=='Attended'" class="status_arrived">
											<strong><i class="fa fa-check-circle-o mr-1"></i>Attended</strong>
										</div>
										<div v-else-if="row.status=='Confirmed'" class="status_cancelled">
											<strong><i class="fa fa-check-circle-o mr-1"></i>Confirmed</strong>
										</div>
										<div v-else-if="row.status=='Pending'" class="status_awaiting">
											<strong><i class="fa fa-exclamation-circle mr-1"></i>Pending</strong>
										</div>
										<div  v-else-if="row.status=='Checked-In'" class="status_rescheduled">
											<strong><i class="fa fa-refresh mr-1"></i>Checked-In</strong>
										</div>
									</td>
									<td class="text-center">
										<div class="btn-group widget-menu">
											<i class="fa fa-ellipsis-v fa-lg text-secondary hand" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="transform: rotate(-90deg)"></i>
											<div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end">
												<a class="dropdown-item" @click="open_appointment_detail_modal(row.id)">
													<i class="fa fa-list-alt" aria-hidden="true"></i>
													View
												</a>
												<!-- <a class="dropdown-item" href="#">
													<i class="fa fa-pencil-square" aria-hidden="true"></i>
													Edit
												</a> -->
											</div>
										</div>
									</td>
								</tr>

								</tbody>
							</table>

						</div>

						<div class="mt-3" v-if="row_exists(cn(resource, 'general_appointments.data', []))">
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

						<!-- <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
						  <button type="button" class="btn btn-primary-outline">
						  	Last Month
						  </button>
						  <button type="button" class="btn btn-primary">
						  	Last Week
						  </button>
						  <button type="button" class="btn btn-primary-outline">
						  	Today
						  </button>
						</div> -->

						<div class="row mt-4">
        <div class="col">
            <div class="top_application">
               <div class="app-content">
                <div class="search_filter_box d-flex">
                    <fieldset class="form-group">
                        <label class="form-label semibold">
                            Service
                        </label>
                        <select id="service" v-model="event_search.service" class="form-control">
                            <option value="">Choose One</option>
                            <option :value="{id: service.id, name: service.name}" v-for="service in resource.services">{{service.name}}</option>
                        </select>
                    </fieldset>
                    <fieldset class="form-group">
                        <label class="form-label semibold">
                            Counsellor
                        </label>
                        <select id="service" v-model="event_search.counsellor" class="form-control">
                            <option value="">Choose One</option>
                            <option :value="{id: counsellor.id, name: counsellor.name}" v-for="counsellor in resource.counsellor">{{counsellor.name}}</option>
                        </select>
                    </fieldset>
                    <fieldset class="form-group">
                        <label class="form-label semibold">
                            Status
                        </label>
                        <select v-model="event_search.status" class="form-control">
                            <option selected="" disabled="" value="">Choose One</option>
                            <option value="Checked-In">Checked-In</option>
                            <option value="Pending">Awaiting</option>
                           
                        </select>
                    </fieldset>
                    <fieldset class="form-group">
                        <label class="form-label">
                            Date
                        </label>

                        <div class="input-group dateNicon">
                            <flat-pickr v-model="event_search.date"
                                :config="flat_config"
                                class="form-control picDateCond" 
                                placeholder="From"           
                            ></flat-pickr>
                        </div>
                    </fieldset>
                    <fieldset class="form-group">
                        <label class="form-label semibold">
                            Time Range
                            <span class="color-red">*</span>
                        </label>
                        
                        <flat-pickr
							:config="time_pickr_config"
							class="form-control form-control-sm" 
							placeholder="__:__" 
							v-model="event_search.timestart"             
						></flat-pickr>
                    </fieldset>
                    <fieldset class="form-group">
                    	<label class="form-label semibold" style="color: #fff !important;">
                            To
                        </label>
                        <flat-pickr
							:config="time_pickr_config"
							class="form-control form-control-sm" 
							placeholder="__:__" 
							v-model="event_search.timeend"             
						></flat-pickr>
                    </fieldset>

                    <fieldset class="form-group mt-3 mr-3 text-right">
                      
                        <span class="btn btn-inline btn-info btn-sm ladda-button applyBtn" data-style="expand-right" data-size="s" style="border: none; background: #00a8ff !important; line-height: normal;border-radius: 40px;" v-on:click="event_search_click()">
                            <span class="ladda-label">Search</span>
                            <span class="ladda-spinner"></span>
                        </span>
                        <a title="Clear Search Result" v-on:click="event_search_clear()">
                            <strong>Clear</strong>
                        </a>

                    </fieldset>

                </div>
                </div>
            </div>
        </div>
        
    </div>

						<div class="btn_div">
	                        <div class="single_btn">
	                            <button type="button" :class="'btn btn-inline '+ active(event_appointment_at=='today' ,'active_btn')" @click="change_event_appointment_position('today')">Today</button>
	                        </div>
	                        <div class="single_btn">
	                            <button type="button"  :class="'btn btn-inline '+ active(event_appointment_at=='next_week' ,'active_btn')" @click="change_event_appointment_position('next_week')">Next Week</button>
	                        </div>
	                        <div class="single_btn">
	                            <button type="button"  :class="'btn btn-inline '+ active(event_appointment_at=='next_month' ,'active_btn')" @click="change_event_appointment_position('next_month')">Next Month</button>
	                        </div>
	                    </div> 

						<div class="table-responsive mt-3">
							<table class="table table-hover table-sm">
								<tbody>
								<tr>
									<th width="1">SL</th>
									<th class="text-center">Appointment Ref.</th>
									<th>Client Information</th>
									<th>Contact No</th>
									<th>Appointment Time</th>
									<th>Arrived At</th>
									<th class="text-center">Status</th>
									<th class="text-center">Action</th>
								</tr>

								<tr v-if="!row_exists(cn(resource, 'event_appointments.data', []))">
									<td class="text-center" colspan="8">
										<strong>
											<i class="fa fa-exclamation-triangle text-warning fa-lg" aria-hidden="true"></i>
											No Appointment Available.
										</strong>
									</td>
								</tr>

								<tr v-else v-for="(row, index) in resource.event_appointments.data">
									<td v-html="page_current_sl(resource.event_appointments.from, index)"></td>
									<td v-html="cn(row, 'appointment_number', '-')" class="text-center"></td>
									<td>
										<div class="row">
											<div class="col-lg-2" style="align-self: center;">
												<img id="blah" :src="urls.avatar" alt="Picture"  class="circle_img" style="width: 35px; height: 35px; border-radius: 40px; margin-top: 2px;"/>
											</div>
											<div class="col-lg-10">
												<span v-html="cn(row, 'event_query.given_name', '')"></span>
												<span v-html="cn(row, 'event_query.family_name', '')"></span><br>

												<!-- <span style="color: rgb(153, 153, 153);font-size: 13px;font-weight: 300;">City <i class="fa fa-circle"></i> Service <i class="fa fa-circle"></i> 20 Mins</span> -->

												<!-- City
												<i class="fa fa-circle"></i> -->
												<span v-if="cn(row, 'service.name', null)" style="color: rgb(153, 153, 153);font-size: 13px;font-weight: 300;">
													{{ row.service.name }}
													<i class="fa fa-circle"></i>
												</span>

												<span v-if="row.length" style="color: rgb(153, 153, 153);font-size: 13px;font-weight: 300;">
													{{ row.length }} Mins
												</span>

											</div>
										</div>
									</td>
									<td>
										<span v-if="cn(row, 'event_query.mobile_country.calling_code', false)" v-html="'+'+row.event_query.mobile_country.calling_code"></span>
										<span v-if="cn(row, 'event_query.mobile', false)" v-html="row.event_query.mobile"></span>
									</td>
									<td v-html="moment(row.start_datetime).format('LT')" class="text-center"></td>

									<td class="text-center">

										<div v-if="row.waiting_time" class="waiting_time_20">
											<span>{{ row.waiting_time }}</span>
										</div>								

										<div v-else-if="!row.attended_at" class="waiting_time_not_arrived">
											<span>Not Arrived</span>
										</div>

									</td>

									<td>
										<div v-if="row.status=='Attended'" class="status_arrived">
											<strong><i class="fa fa-check-circle-o mr-1"></i>Attended</strong>
										</div>
										<div v-else-if="row.status=='Confirmed'" class="status_cancelled">
											<strong><i class="fa fa-check-circle-o mr-1"></i>Confirmed</strong>
										</div>
										<div v-else-if="row.status=='Pending'" class="status_awaiting">
											<strong><i class="fa fa-exclamation-circle mr-1"></i>Pending</strong>
										</div>
										<div  v-else-if="row.status=='Checked-In'" class="status_rescheduled">
											<strong><i class="fa fa-refresh mr-1"></i>Checked-In</strong>
										</div>
									</td>

									<td class="text-center">
										<div class="btn-group widget-menu">
											<i class="fa fa-ellipsis-v fa-lg text-secondary hand" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="transform: rotate(-90deg)"></i>
											<div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end">
												<a class="dropdown-item" @click="open_event_query_appointment_detail_modal(row.id)">
													<i class="fa fa-list-alt" aria-hidden="true"></i>
													View
												</a>
											</div>
										</div>
									</td>
								</tr>

								</tbody>
							</table>

						</div>

						<div class="mt-3" v-if="row_exists(cn(resource, 'event_appointments.data', []))">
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

	<event-query-appointment-detail :urls="urls" ref="event_query_appointment_modal"></event-query-appointment-detail>
	<appointment-detail :urls="urls" ref="appointment_modal"></appointment-detail>

</div>
</template>

<script>

	import EventQueryAppointmentDetail from './event_queries_detail/EventQueryAppointmentDetailComponent.vue';
	import AppointmentDetail from './appointments/AppointmentDetailComponent.vue';

    export default {
    	props:['baseUrl'],
		components: {
			EventQueryAppointmentDetail,
			AppointmentDetail
		},
    	data:function(){
    		return {
    			resource:{
    				general_appointments:[],
					event_appointments:[],
    			},
    			general_search:{
    				date:'',
                    service:'',
                    timestart:'',
                    timeend:'',
                    status:'',
                    counsellor:''
    			},
    			event_search:{
    				date:'',
                    service:'',
                    timestart:'',
                    timeend:'',
                    status:'',
                    counsellor:''
    			},
    			urls:{},
    			general_appointment_at:'today',
    			event_appointment_at:'today',
    			time_pickr_config:{
		            enableTime: true,
		            noCalendar: true,
		            dateFormat: "h:iK",
		        }
    			
    		}
    	},
    	methods:{
    		reset_data:function(){
    			
    			var ref=this;

    			ref.fetch_remote(ref.baseUrl+"/agent/appointments/get/general_appointment_list", function(res){
    				ref.resource.general_appointments=res.data;
    			}, {
    				appointment_at: ref.general_appointment_at
    			});

    			ref.fetch_remote(ref.baseUrl+"/agent/appointments/get/event_appointment_list", function(res){
    				ref.resource.event_appointments=res.data;
    			}, {
    				appointment_at: ref.event_appointment_at
    			});

    		},
    		get_counsellor:function(){
    			
    			var ref=this;

    			ref.fetch_remote(ref.baseUrl+"/agent/appointments/get_counsellor", function(res){
    				ref.resource.counsellor=res.data;
    			})

    		},
    		get_service:function(){
    			
    			var ref=this;

    			ref.fetch_remote(ref.baseUrl+"/agent/appointments/get_service", function(res){
    				ref.resource.services=res.data;
    			})

    		},
    		lead_img_url:function(name){
    			return this.baseUrl+'/uploads/lead_images/'+name;
    		},
            page_current_sl:function(from, index){

            	return from+index;

            },
            paginate_general_appointments:function(args=null){

            	var ref=this;
            	var data={
            		appointment_at: ref.general_appointment_at,
            		service: ref.general_search.service.id,
            		counsellor: ref.general_search.counsellor.id,
            		status: ref.general_search.status,
            		date: ref.general_search.date,
            		timestart: ref.general_search.timestart,
            		timeend: ref.general_search.timeend
            	}

            	ref.laravel_pagination(
            		ref.resource.general_appointments,
            		args,
            		data,
            		function(res){
            			ref.resource.general_appointments=res.data;
            		}
            	);

            },
            paginate_event_appointments:function(args=null){

            	var ref=this;

            	var data={
            		appointment_at: ref.event_appointment_at,
            		service: ref.event_search.service.id,
            		counsellor: ref.event_search.counsellor.id,
            		status: ref.event_search.status,
            		date: ref.event_search.date,
            		timestart: ref.event_search.timestart,
            		timeend: ref.event_search.timeend
            	}

            	ref.laravel_pagination(
            		ref.resource.event_appointments,
            		args,
            		data,
            		function(res){
            			ref.resource.event_appointments=res.data;
            		}
            	);

            },
			no_img:function(event){
				event.target.src=this.urls.no_img;
			},
			diff_in_minutes:function(start, end=null){

				if(end) var end_time=moment(end);
				else var end_time=moment();

				if(start){
					var start_time=moment(start);
					var duration=moment.duration(end_time.diff(start_time));
					return duration.minutes();
				}

				return 0;

			},
			open_event_query_appointment_detail_modal:function(appointment_id){
				var ref=this;
				ref.$refs.event_query_appointment_modal.open(appointment_id);
			},
			open_appointment_detail_modal:function(appointment_id){
				var ref=this;
				ref.$refs.appointment_modal.open(appointment_id);
			},
			change_general_appointment_position:function(position='today'){

				var ref=this;
				ref.general_search.date=''

				ref.general_appointment_at=position;
				ref.paginate_general_appointments();

			},
			change_event_appointment_position:function(position='today'){

				var ref=this;
				ref.event_search.date=''

				ref.event_appointment_at=position;
				ref.paginate_event_appointments();

			},
			general_search_click(){

				var ref=this;
				

				if(ref.general_search.date){
					ref.general_appointment_at=''
				}else{
					ref.general_appointment_at='today'
				}

				ref.paginate_general_appointments();

			},
			general_search_clear(){
				var ref=this;
				ref.general_search.date=''
				ref.general_search.service=''
				ref.general_search.status=''
				ref.general_search.counsellor=''
				ref.general_search.timestart=''
				ref.general_search.timeend=''
				ref.change_general_appointment_position('today')
			},
			event_search_click(){

				var ref=this;
				

				if(ref.event_search.date){
					ref.event_appointment_at=''
				}else{
					ref.event_appointment_at='today'
				}

				ref.paginate_event_appointments();

			},
			event_search_clear(){
				var ref=this;
				ref.event_search.date=''
				ref.event_search.service=''
				ref.event_search.status=''
				ref.event_search.counsellor=''
				ref.event_search.timestart=''
				ref.event_search.timeend=''
				ref.change_event_appointment_position('today')
			}
    	},
    	mounted(){

    		var ref=this;
    		ref.get_service();
    		ref.get_counsellor();

      		$('#event_query_appointment_detail_modal').on('hidden.bs.modal', function (e){
      			var current_page=ref.resource.event_appointments.current_page;
        		ref.paginate_event_appointments(current_page);
      		});

      		$('#appointment_detail_modal').on('hidden.bs.modal', function (e){
      			var current_page=ref.resource.general_appointments.current_page;
        		ref.paginate_general_appointments(current_page);
      		});

    	},
    	created(){

    		var ref=this;

			ref.fetch_remote(ref.baseUrl+"/agent/ajax-get/urls", function(res){
				ref.apiUrls=res.data;
			});

    		ref.reset_data();

    	}
    }
</script>
