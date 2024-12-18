<template>
<div class="form-row mt-3 ml-1 mr-1">
	<div class="col">
		<div class="form-row">
			<div class="col form-group">
				<textarea rows="6" class="form-control" v-model="form.remarks.remarks"></textarea>
			</div>
		</div>
		<div class="form-row">
			<div class="col form-group text-right">
				<button type="button" class="btn btn-sm btn-warning" @click="reset_form()">
					<i class="fa fa-refresh"></i>
					Reset
				</button>
				<button type="button" class="btn btn-sm btn-secondary" @click="save_remarks()">
					<i class="fa fa-save"></i>
					Submit
				</button>
			</div>
		</div>
	</div>
	<div class="col">
		<div class="form-row">
			<div class="col text-right">
				<strong class="mt-2 d-block">Search:</strong>
			</div>
			<div class="col">
				<input type="text" class="form-control form-control-sm" placeholder="Search Remarks" v-model="event_query_reamrks_search_term">
			</div>
		</div>
		<div class="form-row mt-2">
			<div class="col table-responsive">
				<table class="table table-sm table-bordered">
					<thead>
						<tr>
							<th width="10%" class="text-center">#</th>
							<th width="80%">Remarks</th>
							<th width="10%">Action</th>
						</tr>
					</thead>
					<tbody>
						<template v-if="row_exists(filtered_event_query_reamrks)">
						<tr v-for="(row, index) in filtered_event_query_reamrks">
				            <td class="text-center" v-html="index+1"></td>
				            <td>
				              <span v-html="row.remarks"></span>
				              <span class="text-muted">
				              	<template v-if="cn(row, 'creator', null)">
				              	{{ row.creator.name }}
				              	<i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
				              	</template>
				              	{{ dFormat(row.created_at) }}
				              	<i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
				              	{{ dFormat(row.created_at, 'LT') }}
				              </span>
				            </td>
				            
				            <td class="text-center">
				              	<div class="dropdown">
				                  	<button class="btn btn-white dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></button>
									<div class="dropdown-menu" style="padding: 5px;">
										<ul>
										  	<li class="hand" v-if="row.pin_status"  @click="change_pin_status(row, 0)">
										    	<span>
										        	<i class="fa fa-thumb-tack text-primary"></i>
										        	Pin
										     	</span>
										   	</li>
										  	<li class="hand" v-else @click="change_pin_status(row, 1)">
										    	<span>
										        	<i class="fa fa-thumb-tack fa-rotate-45"></i>
										        	Pin
										     	</span>
										   	</li>
										  	<li class="hand" @click="edit_remarks(row)">
										    	<span>
										    		<i class="fa fa-edit text-info"></i>
										    		Edit
										    	</span>
										  	</li>
										  	<li class="hand" @click="delete_remarks(row)">
										    	<span>
										    		<i class="fa fa-trash-o text-danger"></i>
										    		Delete
										    	</span>
										  	</li>				                      
										</ul>
									</div>
				                </div>
				            </td>
						</tr>
						</template>
						<template v-else>
						<tr>
							<td class="text-center" colspan="3">
								<strong>
									<i class="fa fa-exclamation-circle fa-lg text-warning" aria-hidden="true"></i>
									Found No Remarks.
								</strong>
							</td>
						</tr>
						</template>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
</template>

<script>
    export default {
    	props:['baseUrl', 'eventQueryId'],
    	data:function(){
    		return {
    			event_query_remarks:[],
    			form:{
    				remarks:{}
    			},
    			event_query_reamrks_search_term:''
    		};
    	},
		methods:{
			reset_data:function(){

				var ref=this;

				ref.fetch_remote(ref.baseUrl+'/agent/event-queries/get/event_query_remarks', function(res){

					ref.event_query_remarks=res.data.event_query_remarks;

				},{
					event_query_id: ref.eventQueryId
				});

			},
			reset_form:function(){

				this.form.remarks={
					id:'',
					event_query_id:'',
					remarks:''
				}

			},
			save_remarks:function(){

				var ref=this;

				ref.form.remarks.event_query_id=ref.eventQueryId;

				ref.submit_form(ref.baseUrl+'/agent/event-queries/post/event_query_remarks', ref.form.remarks, function(res){
					ref.event_query_remarks=res.data.event_query_remarks;
					ref.reset_form();
				});

			},
			edit_remarks:function(row){

				this.form.remarks={
					id: row.id,
					event_query_id: row.event_query_id,
					remarks: row.remarks
				};

			},
			delete_remarks:function(row){

				var ref=this;

		        swal({
		          title: "Delete event query remarks?",
		          text: "Press Yes to confirm, Press No to cancel.",
		          type: "warning",
		          showCancelButton: true,
		          confirmButtonClass: "btn-danger",
		          confirmButtonText: "Yes",
		          cancelButtonText: "No"
		        },
		        function(isConfirm){

		          if(isConfirm){

					var data={
						id: row.id,
						event_query_id: row.event_query_id
					}

					ref.submit_form(ref.baseUrl+'/agent/event-queries/post/delete_event_query_remarks', data, function(res){
						ref.event_query_remarks=res.data.event_query_remarks;
					});

		          }

		        });

			},
			change_pin_status(row, status=1){

				var ref=this;
				var data={
					id: row.id,
					pin_status: status
				}

				ref.submit_form(ref.baseUrl+'/agent/event-queries/post/change_event_query_remarks_pin_status', data, function(res){
					ref.event_query_remarks=res.data.event_query_remarks;
				});

			}
		},
		computed:{

			filtered_event_query_reamrks:function(){

				var ref=this;

				if(ref.event_query_reamrks_search_term){

					var temp=ref.event_query_remarks.filter(function(row){

						return row.remarks.toLowerCase().includes(
							ref.event_query_reamrks_search_term.toLowerCase()
						);

					});

					return temp;

				}else return ref.event_query_remarks;

			}

		},
        mounted(){

        	var ref=this;

        },
        created(){

        	this.reset_form();
        	this.reset_data();

        }
    }
</script>
