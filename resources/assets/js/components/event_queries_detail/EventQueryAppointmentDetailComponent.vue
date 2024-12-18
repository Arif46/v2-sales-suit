<style type="text/css">
	dd{
    margin-left: 0;
    margin-bottom: 0;
    color: lightslategray;
    margin: 0px;
}
#stats_div dd, dt{
    margin-bottom: 3px;
}
dl{
	margin-bottom: 10px;
}
</style>
<template>
    <vue-modal modal-id="event_query_appointment_detail_modal" :modal-title="'Event Query Appointment Ref: '+cn(appointment_detail, 'appointment_number')">
		<div class="form-row" style="font-size: 12px;">
			<div class="col-md-8">
				
				<div class="row">
					<div class="col">
						<div class="white-box">

							<div class="row">
								<div class="col">
									<dl>
										<dd>Name</dd>
										<dt>
											<span v-html="cn(appointment_detail, 'event_query.given_name', '')"></span>
											<span v-html="cn(appointment_detail, 'event_query.family_name', '')"></span>
										</dt>
									</dl>
								</div>
								<div class="col">
									<dl>
										<dd>Email</dd>
										<dt>
											<span v-html="cn(appointment_detail, 'event_query.email')"></span>
										</dt>
									</dl>
								</div>
							</div>

							<div class="row">
								<div class="col">
									<dl>
										<dd>Mobile</dd>
										<dt>
											<span v-if="cn(appointment_detail, 'event_query.mobile_country.calling_code', false)" v-html="'+'+appointment_detail.event_query.mobile_country.calling_code"></span>
											<span v-html="cn(appointment_detail, 'event_query.mobile')"></span>
										</dt>
									</dl>
								</div>
								<div class="col">
									<dl>
										<dd>Nationality</dd>
										<dt>
											<img class="rounded-circle" :src="urls.flag+cn(appointment_detail, 'event_query.nationality.iso_3166_2', '_').toLowerCase()+'.svg'" @error="no_img" height="16"/>
											<span v-html="cn(appointment_detail, 'event_query.nationality.name')"></span>
										</dt>
									</dl>
								</div>
							</div>

						</div>
					</div>
				</div>

				<div class="row mt-3">
					<div class="col">
						<div class="white-box">

							<div class="row">
								<div class="col">
									<dl>
										<dd>University Name</dd>
										<dt>
											<span v-html="cn(appointment_detail, 'event_query_participant.event_participant.related_university.name')"></span>
										</dt>
									</dl>
								</div>
								<div class="col">
									<dl>
										<dd>Course Level</dd>
										<dt>
											<span v-html="cn(appointment_detail, 'event_query.course_level.name')"></span>
										</dt>
									</dl>
								</div>
							</div>

							<div class="row">
								<div class="col">
									<dl>
										<dd>Start Date</dd>
										<dt>
											<span v-html="dFormat(cn(appointment_detail, 'event_query.preferred_intake', null))"></span>
										</dt>
									</dl>
								</div>
								<div class="col">
									<dl>
										<dd>Country</dd>
										<dt>
											<img class="rounded-circle" :src="urls.flag+cn(appointment_detail, 'event_query_participant.event_participant.country_name.iso_3166_2', '_').toLowerCase()+'.svg'" @error="no_img" height="16"/>
											<span v-html="cn(appointment_detail, 'event_query_participant.event_participant.country_name.name')"></span>
										</dt>
									</dl>
								</div>
							</div>

						</div>
					</div>
				</div>

				<div class="row mt-3">
					<div class="col">
						<div class="white-box">

							<div class="row">

								<template v-if="flag.change_prospective">
									<div class="col">
										<div class="row">
											<div class="col form-group">
												<label for="">
													Prospective Status
												</label>
											    <div class="pretty p-default p-curve">
											        <input type="radio" name="prospective_status" v-model="form.prospective_status.prospective_status" :value="1"/>
											        <div class="state p-primary-o">
											            <label>Yes</label>
											        </div>
											    </div>
											    <div class="pretty p-default p-curve">
											        <input type="radio" name="prospective_status" v-model="form.prospective_status.prospective_status" :value="0"/>
											        <div class="state p-primary-o">
											            <label>No</label>
											        </div>
											    </div>
											</div>
										</div>
										<div class="row">
											<div class="col form-group">
												<label for="">Remarks</label>
												<textarea v-model="form.prospective_status.prospective_reason" class="form-control" rows="3"></textarea>
											</div>
										</div>
										<div class="row">
											<div class="col form-group">
												<button class="btn btn-sm" @click="submit_prospective_status()">Save</button>
												<button class="btn btn-sm btn-danger" @click="reset_form()">Cancel</button>
											</div>
										</div>
									</div>
								</template>

								<template v-else>
								<div class="col">
									<dl>
										<dd>
											Status
											<small class="badge badge-primary hand" @click="change_prospective()" style="font-size: 10px !important;padding: 2px 4.5px 3px 4px !important;">
												Change
											</small>
										</dd>
										<dt>
											<span v-html="event_query_prospective_status"></span>
										</dt>
									</dl>
								</div>
								<div class="col">
									<dl>
										<dd>Remarks</dd>
										<dt>
											<span v-html="cn(appointment_detail, 'event_query_participant.prospective_reason')"></span>
										</dt>
									</dl>
								</div>
								</template>

							</div>

						</div>
					</div>
				</div>

				<div class="row mt-3">
					<div class="col">
						<div class="white-box">

							<div class="form-row mb-2" v-if="flag.add_comment">
								<div class="col-md-10">
									<input type="text" class="form-control" placeholder="Add Comment Here..." v-model="form.appointment_remark.remarks" @keyup.enter="submit_appointment_remark()" style="font-size: 13px;padding: 5px .75rem;" />
								</div>
								<div class="col-md-2">
									<button class="btn btn-sm btn-block" @click="submit_appointment_remark()" style="padding: 1px 5px;">Save</button>
								</div>
							</div>

							<div class="row mb-2" v-else>
								<div class="col mt-1">
									<span style="font-weight: 700;">Comments</span>
								</div>
								<div class="col text-right">
									<button class="btn btn-sm" @click="flag.add_comment=true">Add New</button>
								</div>
							</div>

							<div v-for="(row, index) in appointment_detail.remarks" class="row" style="border-top: .5px dashed #ddd;">
								<div class="col-md-8 mt-2">
						            <span v-html="row.remarks"></span>
						            <span class="text-muted pt-0" style="font-size: 12px;">
										<span v-html="cn(row, 'added_by_data.name')"></span>
						           		<i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1;float: none;padding-right: 0;"></i>
						            	<span v-html="dFormat(row.created_at)"></span>
						            	<i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1;float: none;padding-right: 0;"></i>
						            	<span v-html="dFormat(row.created_at, 'LT')"></span>
						            </span>
								</div>
								<div class="col-md-4 mt-2 text-right">
								    <i v-if="row.pin_status" class="fa fa-thumb-tack hand mr-1" @click="change_remark_pin_status(row, false)"></i>
								    <i v-else class="fa fa-thumb-tack fa-rotate-45 hand mr-1" @click="change_remark_pin_status(row, true)"></i>
								    <i class="fa fa-edit hand" @click="edit_remark(row)"></i>
								    <i class="fa fa-trash-o text-danger hand" @click="delete_event_query_appointment_remark(row)"></i> 
								</div>
							</div>

						</div>
					</div>
				</div>

				<div v-if="flag.re_schedule_appointment" class="row mt-3">
					<div class="col">
						<div class="white-box">
							<span style="font-weight: 700;">Re-Schedule Appointment</span>
							<div class="form-row mt-2">
								<div class="col form-group">
									<label>Date</label>
									<flat-pickr
										:config="flat_config"
										class="form-control form-control-sm" 
										placeholder="Select Date" 
										v-model="form.re_schedule_appointment.date"             
									></flat-pickr>
								</div>
								<div class="col form-group">
									<label>Start Time</label>
									<flat-pickr
										:config="time_pickr_config"
										class="form-control form-control-sm" 
										placeholder="Select Birthday" 
										v-model="form.re_schedule_appointment.start_time"             
									></flat-pickr>
								</div>
								<div class="col form-group">
									<label>Length</label>
									<v-select :options="appointment_lenghts" placeholder="Select Country" :reduce="label=>label.code" label="label" v-model="form.re_schedule_appointment.length"></v-select>
								</div>
							</div>
							<div class="form-row">
								<div class="col form-group">
									<button class="btn btn-sm" @click="submit_re_schedule_appointment()">Save</button>
									<button class="btn btn-sm btn-danger" @click="reset_form()">Cancel</button>
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>

			<div class="col-md-4">
				<div class="white-box">
					<div class="row">
						<div class="col">
							<strong class="text-secondary d-block mt-2" style="font-weight: 600;">
								APPOINTMENT INFO
							</strong>
							Status: <span class="text-info" v-html="appointment_detail.status"></span>
							<span v-if="appointment_detail.status=='Pending'" class="badge badge-primary ml-1 hand" @click="change_appointment_status('Confirmed')">Confirm</span>
						</div>
					</div>
					<div class="row mt-2">
						<div class="col">
							<div style="border-top: .5px dashed #ddd;">
								<strong class="text-secondary d-block mt-2" style="font-weight: 600;">
									DATE & TIME
								</strong>
								<strong class="d-block" v-html="dFormat(appointment_detail.date)"></strong>
								<strong v-html="dFormat(appointment_detail.start_datetime, 'LT')"></strong>-<strong v-html="dFormat(appointment_detail.end_datetime, 'LT')"></strong>
							</div>
						</div>
					</div>
					<div class="row mt-2">
						<div class="col">
							<div style="border-top: .5px dashed #ddd;">
								<strong class="text-secondary d-block mt-2" style="font-weight: 600;">
									SERVICE
								</strong>
								<strong class="d-block" v-html="cn(appointment_detail, 'service.name')"></strong>
								<strong v-html="appointment_detail.length+' Mins'"></strong>
							</div>
						</div>
					</div>
					<div class="row mt-2">
						<div class="col">
							<div style="border-top: .5px dashed #ddd;">
								<strong class="text-secondary d-block mt-2" style="font-weight: 600;">
									OTHER INFORMATION
								</strong>
								<span class="text-secondary d-block mt-1">Event Name</span>
								<strong v-html="cn(appointment_detail, 'related_event.title')"></strong>
								<span class="text-secondary d-block mt-1">Created By</span>
								<strong v-html="cn(appointment_detail, 'added_by_data.name')"></strong>
								<span class="text-secondary d-block mt-1">Assigned To</span>
								<strong v-html="cn(appointment_detail, 'assigned.name')"></strong>
							</div>
						</div>
					</div>
					<template v-if="appointment_detail.status!='Attended' && appointment_detail.status!='Checked-In'">		
					<div class="form-row mt-3">
						<div class="col">
							<button class="btn btn-danger btn-sm btn-block" data-dismiss="modal">
								Cancel
							</button>
						</div>
						<div class="col">
							<button class="btn btn-info btn-sm btn-block" @click="re_schedule_appointment()">
								Re-Schedule
							</button>
						</div>
					</div>
					<div class="form-row mt-2">
						<div class="col">
							<button class="btn btn-warning btn-sm btn-block" @click="change_appointment_status('Checked-In')">
								Checked In
							</button>
						</div>
						<div class="col">
							<button class="btn btn-success btn-sm btn-block" @click="change_appointment_status('Attended')">
								Attended
							</button>
						</div>
					</div>
					</template>
					<template v-if="appointment_detail.status=='Checked-In'">		
					<div class="form-row mt-3">
						<div class="col">
							<button class="btn btn-danger btn-sm btn-block" data-dismiss="modal">
								Cancel
							</button>
						</div>
						<div class="col">
							<button class="btn btn-success btn-sm btn-block" @click="change_appointment_status('Attended')">
								Attended
							</button>
						</div>
					</div>
					</template>
				</div>
			</div>

		</div>
    </vue-modal>
</template>

<script>
    export default {
    	props:['urls'],
    	data:function(){
    		return {
    			appointment_id:'',
    			appointment_detail:{},
    			flag:{
    				add_comment:true,
    				change_prospective:false,
    				re_schedule_appointment:false
    			},
    			form:{
    				appointment_remark:{},
    				prospective_status:{},
    				re_schedule_appointment:{}
    			},
    			time_pickr_config:{
		            enableTime: true,
		            noCalendar: true,
		            dateFormat: "h:iK",
		        }
    		};
    	},
		methods:{
			reset_form:function(){

				this.form.appointment_remark={
					id:'',
					appointment_id:'',
					remarks:''
				};

				this.form.prospective_status={
					id:'',
					prospective_status:'',
					prospective_reason:''
				}

				this.form.re_schedule_appointment={
					id:'',
					date:'',
					start_time:'',
					length:''
				}

				this.flag.add_comment=true;
				this.flag.change_prospective=false;
				this.flag.re_schedule_appointment=false;

			},
			open:function(appointment_id){

				var ref=this;
				ref.appointment_id=appointment_id;
				ref.fetch_remote(ref.apiUrls.base+'agent/event-queries/get/appointment_detail', function(res){
					ref.appointment_detail=res.data.appointment_detail;
					$('#event_query_appointment_detail_modal').modal('show');
				}, {
					appointment_id: appointment_id
				});
				
			},
			no_img:function(event){
        		event.target.src=this.urls.no_img;
      		},
      		submit_appointment_remark:function(){

      			var ref=this;

      			ref.form.appointment_remark.appointment_id=ref.appointment_id;

      			ref.submit_form(ref.apiUrls.base+'agent/event-queries/post/appointment_remark', ref.form.appointment_remark, function(res){

      				ref.flag.add_comment=false;
      				ref.reset_form();
      				ref.appointment_detail.remarks=res.data.remarks;

      			});

      		},
      		edit_remark:function(row){

				this.form.appointment_remark.id=row.id;
				this.form.appointment_remark.remarks=row.remarks;
				this.flag.add_comment=true;

      		},
      		change_remark_pin_status:function(row, pin_status=true){

      			var ref=this;

      			var data={
      				id: row.id,
      				pin_status: pin_status
      			};

      			ref.submit_form(ref.apiUrls.base+'agent/event-queries/post/change_remark_pin_status', data, function(res){

      				ref.appointment_detail.remarks=res.data.remarks;

      			});

      		},
      		delete_event_query_appointment_remark:function(row){

		        var ref=this;

		        swal({
		          title: "Delete appointment remark?",
		          text: "Press Yes to confirm, Press No to cancel.",
		          type: "warning",
		          showCancelButton: true,
		          confirmButtonClass: "btn-danger",
		          confirmButtonText: "Yes",
		          cancelButtonText: "No"
		        },
		        function(isConfirm){

		          if(isConfirm){
		            
		            ref.submit_form(ref.apiUrls.base+'agent/event-queries/post/delete_event_query_appointment_remark', {
		              id: row.id
		            }, function(res){
		              ref.appointment_detail.remarks=res.data.remarks;
		            });

		          }

		        });

      		},
      		change_prospective:function(){

      			var ref=this;

      			var event_query_participant=ref.cn(ref, 'appointment_detail.event_query_participant', null);

      			if(event_query_participant){

      				var form=ref.form.prospective_status;

      				form.id=event_query_participant.id;
      				form.prospective_status=event_query_participant.prospective_status;
      				form.prospective_reason=event_query_participant.prospective_reason;

      				ref.flag.change_prospective=true;

      			}else{
      				ref.alert('This appointment does not associated with any event query participant.');
      			}

      		},
      		submit_prospective_status:function(){

      			var ref=this;
      			var form=ref.form.prospective_status;

      			ref.submit_form(ref.apiUrls.base+'agent/event-queries/post/prospective_status', form, function(res){

      				ref.appointment_detail.event_query_participant=res.data.event_query_participant;
      				ref.reset_form();

      			});

      		},
      		re_schedule_appointment:function(){

      			var ref=this;
      			var form=ref.form.re_schedule_appointment;

      			form.id=ref.appointment_detail.id;
      			form.date=ref.appointment_detail.date;
      			form.start_time=ref.appointment_detail.start_time;
      			form.length=ref.appointment_detail.length;

      			ref.flag.re_schedule_appointment=true;

      		},
      		submit_re_schedule_appointment:function(){

      			var ref=this;

      			var form=ref.form.re_schedule_appointment;

      			ref.submit_form(ref.apiUrls.base+'agent/event-queries/post/re_schedule_appointment', form, function(res){

      				ref.appointment_detail.date=res.data.date;
      				ref.appointment_detail.start_time=res.data.start_time;
      				ref.appointment_detail.end_time=res.data.end_time;
      				ref.appointment_detail.start_datetime=res.data.start_datetime;
      				ref.appointment_detail.end_datetime=res.data.end_datetime;
      				ref.appointment_detail.length=res.data.length;
      				ref.reset_form();

      			});

      		},
      		change_appointment_status:function(status='Pending'){

		        var ref=this;

		        swal({
		          title: "Change Appointment Status?",
		          text: "Press Yes to confirm, Press No to cancel.",
		          type: "warning",
		          showCancelButton: true,
		          confirmButtonClass: "btn-danger",
		          confirmButtonText: "Yes",
		          cancelButtonText: "No"
		        },
		        function(isConfirm){

		          if(isConfirm){
		            
		            ref.submit_form(ref.apiUrls.base+'agent/event-queries/post/change_appointment_status', {
		              id: ref.appointment_detail.id,
		              status: status
		            }, function(res){
		              ref.appointment_detail.status=res.data.status;
		            });

		          }

		        });

      		}

		},
		computed:{
			event_query_prospective_status:function(){

				var ref=this;
				//cn(appointment_detail, 'event_query_participant.prospective_status', null);
				var event_query_participant=ref.cn(ref, 'appointment_detail.event_query_participant', null);

				if(event_query_participant){

					var prospective_status=event_query_participant.prospective_status;

					if(prospective_status==null){
						return 'Not Confirmed';
					}else if(prospective_status==0){
						return 'No';
					}else if(prospective_status==1){
						return 'Yes'
					}

				}

				return 'Unavailable';

			},
			appointment_lenghts:function(){

				var data=[];

				for(var i=1; i<=12; i++){

					var min=i*10;

					data.push({
						code: min,
						label: min+' Mins'
					});

				}

				return data;

			}

		},
        mounted(){

        	var ref=this;
			$('#event_query_appointment_detail_modal').on('hidden.bs.modal', function (e){
				ref.appointment_id='';
				ref.appointment_detail={};
			});

        },
        created(){
        	this.reset_form();
        }
    }
</script>
