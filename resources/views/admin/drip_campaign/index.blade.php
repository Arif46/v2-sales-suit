@extends('admin.layouts.admin')
@push('meta-tag')
<meta name='base-url' content="{{ url('/') }}">
<meta name='api-token' content="{{ $api_token }}">
@endpush

@section('content')
<div class="page-content pr-3" id="marketing-suits" v-cloak>
	<div class="container-fluid">
		<div class="row">

			<div class="col" id="marketing-suit-mails" v-show="show_mail_list">

				<div class="row">
					<div class="col-md-5">
						<div class="content_header">
							<div class="left">
								<i aria-hidden="true" class="fa fa-envelope-open" style="padding: 7px 8px;"></i>
							</div>
							<div class="right pl-1">
								<span class="main_title">Email Template</span>
							</div>
						</div>
					</div>
					<div class="col-md-7 text-right" style="display: flex;justify-content: flex-end;">
						<div class="form-group mr-2">
							<select class="form-control form-control-sm" v-model="stage_id">
								<option :value="null" selected disabled hidden>Select Stage</option>
								<option v-for="(item, i) in template_stages" :key="i" :value="item.id" v-html="item.stage_name"></option>
							</select>
						</div>
						<button class="mr-2 btn cancel_button tooltips" style="padding: 0 8px !important;" title="Refresh" v-on:click="(()=>{stage_id = null; fetch_batch_emails()})">
							<i class="fa fa-refresh"></i>
						</button>
						<button type="button" class="btn btn-rounded submit_button mr-2 badge-sams" v-on:click="fetch_batch_emails()">Search</button>
						<button type="submit" class="btn btn-rounded submit_button" v-bind:class="show_new_email_form?'badge-info':'badge-sams'" v-on:click="toggle_new_email_form()">New Template</button>
					</div>
				</div>

				<div class="row mt-3 template-list">
					<div class="col-md-12">
						<div class="list_tbl_back">
							<table class="table table-bordered list_table">
								<thead>
									<tr style="width: 100%">
										<th class="text-center" style="width: 8%">SL</th>
										<th style="width: 52%">Template Name</th>
										<th class="text-center" style="width: 10%">Type</th>
										<th class="text-center" style="width: 10%">Created Time</th>
										<th class="text-center" style="width: 10%">Status</th>
										{{-- <th>Thumbnail Image</th> --}}

										<th class="text-center" style="width: 10%">Actions</th>
									</tr>
								</thead>

								<tbody>
									<tr v-for="(row, key) in batch_emails">
										<td class="text-center" v-html="key+1" ></td>
										<td>
											<span v-html="row.template_name"></span><br>
											<span v-if="row.template_stage != null" title="Stage" class="label_badge_radius" data-toggle="tooltip" v-html="row.template_stage.stage_name"></span>
										</td>
										<td class="text-capitalize text-center">
											<span v-html="row.type" style="background: linear-gradient(to right, rgb(46 17 83 / 19%), rgb(245, 244, 253));padding: 1px 10px;border-radius: 20px;"></span>
										</td>

										<td class="text-center" v-html="dDate(row.created_at)"></td>
										<td class="text-center">
											<span class="channel_drop label_badge_radius grey hand" style="position: relative;padding: 1px 15px 0px 10px !important;" @click="visible_dropdown(row)">
												<span v-html="row.status"></span>
												<div
													class="dropdown yes_no_drop"
													:class="row.status_drop_show ? 'show' : ''"
													style="position: absolute; top: 2px; right: 4px"
												>
													<i
													class="fa fa-caret-down tooltips"
													title=""
													type="button"
													id="dropdownMenuButton"
													style="color: #2e1153"
													></i>
													<div class="dropdown-menu" :class="row.status_drop_show ? 'show' : ''">
													<a
														v-for="(status, i) in status_arr" :key="i"
														class="dropdown-item channel_val"
														@click="template_status_update(row, status)"
														v-html="status.name"
													></a>
													</div>
												</div>
											</span>
										</td>

										{{-- <td>
											<span v-if="!row.img_url" class="text-danger">No Image</span>
											<img v-if="row.img_url"  v-bind:src="row.img_url" style="height: 100px; width: 150px" class="img-fluid"/> <br>
										</td> --}}
										

										<td class="text-center">
											<div class="round_btn_groups">
												<div :class="row.status == 'Active' ? 'disabled_button' : ''" class="dropdown action_dropdown" data-toggle="tooltip" title="Edit" v-on:click="edit_batch_email(row)">
													<i class="fa fa-pencil dropdown-toggle" type="button" style="font-size: 0.71rem; padding: 4px 5px;"></i>
												</div>

												<div :class="row.status == 'Active' ? 'disabled_button' : ''" class="dropdown action_dropdown tooltips" title="Delete" v-on:click="delete_batch_email(row)">
													<i class="fa fa-trash dropdown-toggle" type="button" style="font-size: 0.71rem; padding: 4px 6px;"></i>
												</div>
											</div>
										</td>
									</tr>

									<tr v-if="!batch_emails.length">
										<td colspan="6" class="text-center">
											<strong>
												<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
												Found no email template
											</strong>
										</td>
									</tr>

								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>

			<div class="col template-form" v-show="show_new_email_form">

				<div class="row">
					<div class="col-md-10">
						<div class="content_header">
							<div class="left">
								<i aria-hidden="true" class="fa fa-envelope-open" style="padding: 7px 8px;"></i>
							</div>
							<div class="right pl-1">
								<span class="main_title" v-if="cn(forms.simple_mail, 'id', null)">Edit template</span>
                            	<span class="main_title" v-else>New template</span>
							</div>
						</div>
					</div>
					<div class="col-md-2 text-right">
						<button type="submit" class="btn btn-rounded submit_button" v-on:click="toggle_new_email_form()">Go Back</button>
					</div>
				</div>

				<div class="row mt-3">
					<div class="col-md-6">
						<div class="card bordered_box">
							<div class="form_box">
								<div class="row">
									<div class="col-md-12 form-group">
										<label class="list-label" for="label">
											Stage
											<span class="text-danger">*</span>
										</label>
										<select class="form-control form-control-sm" v-model="forms.simple_mail.stage_id">
											<option :value="null" selected disabled hidden>Select Stage</option>
											<option v-for="(item, i) in template_stages" :key="i" :value="item.id" v-html="item.stage_name"></option>
											
										</select>
										{{-- <input class="form-control form-control-sm" type="text" placeholder="template Name" v-model="forms.simple_mail.template_name"/> --}}
									</div>
									<div class="col-md-12 form-group">
										<label class="list-label" for="label">
											Template Name
											<span class="text-danger">*</span>
										</label>
										<input class="form-control form-control-sm" type="text" placeholder="template Name" v-model="forms.simple_mail.template_name"/>
									</div>
									{{-- <div class="col-4 form-group">
										<label class="list-label" for="label">
												Thumbnail Image
												<span class="text-danger">*</span>
											</label>
										<input class="form-control-file" type="file" placeholder="Add image" v-on:change="thumbnail_image($event, row)" accept="image/*"  />
									</div> --}}
	
									{{-- <div class="col-4" v-if="forms.simple_mail.img_url">
									<img v-bind:src="forms.simple_mail.img_url" class="img-fluid" style="height: 150px" />
									</div> --}}
							  </div>
							</div>
						</div>
					</div>
					<div class="col-md-6 img-upload">
						<div class="card mb-3 bordered_box" v-for="(row, key) in forms.simple_mail.sections" v-bind:key="key">
							<div class="form_box">
								<div class="form-row">
									<div class="col-md-12 text-right">
										<i v-if="forms.simple_mail.sections.length" class="fa fa-times-circle text-danger hand" aria-hidden="true" v-on:click="remove_body_sections(row, key)"></i>
									</div>
									<div class="col-md-12 form-group">
										<input class="form-control form-control-sm" type="text" placeholder="Section title" v-model="row.title"/>
									</div>
									<div v-if="row.img_url" class="col-md-12 form-group">
										<img v-bind:src="row.img_url" class="img-fluid" style="height: 150px" />
									</div>
									<div class="col-md-12 form-group">
										<input class="form-control-file" type="file" placeholder="Add image" v-on:change="attach_image($event, row)" accept="image/*"/>
									</div>
									<div class="col-md-12 form-group">
										<label class="list-label" for="">
											Body Text <span class="text-danger">*</span>
										</label>
										{{-- <textarea class="form-control" rows="4"></textarea> --}}
										<vue-editor v-model="row.txt" :editor-toolbar="editor_tools"/>
									</div>
									<div class="col-md-6 form-group">
										<input class="form-control form-control-sm" type="text" placeholder="Button text" v-model="row.btn"/>
									</div>
									<div class="col-md-6 form-group">
										<input class="form-control form-control-sm" type="text" placeholder="Button URL" v-model="row.url"/>
									</div>
								</div>
							</div>
						</div>

						{{-- End of Repeat body row--}}

						<div class="form-row action_box">
							<div class="col-md-5">
								<h5 class="mb-0">Email Body Section</h5>
							</div>
							<div class="col-md-7 text-right">
								<button type="button" class="btn btn-sm submit_button btn-rounded ml-2" v-on:click="add_body_sections()">
									Add New Section
								</button>
								<button v-if="forms.simple_mail.sections.length" type="button" class="btn btn-sm submit_button btn-rounded ml-2" v-bind:disabled="disable_submit" v-on:click="send_simple_mail(true)">
									Save as Draft
								</button>
							</div>
						</div>
					</div>
				</div>

			</div>

		</div>
	</div>

	<div class="modal fade" id="receiver_list" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
	  <div class="modal-dialog modal-dialog-centered" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	        <h5 class="modal-title" id="exampleModalLongTitle">Receiver List</h5>
	        <button type="button" class="close"  aria-label="Close" v-on:click="close_receivers_modal()">
	          <span aria-hidden="true">&times;</span>
	        </button>
	      </div>
	      <div class="modal-body table-responsive p-0" style="max-height: 80vh; overflow-y: auto;">
	        <table class="table table-xs table-bordered table-hover">
	        	<thead>
	        		<tr>
	        			<th>#</th>
	        			<th>Name</th>
	        			<th>Email Address</th>
	        		</tr>
	        	</thead>
	        	<tbody>
	        		<tr v-for="(row, key) in member_users.list" :key="row.id">
	        			<td v-html="key+1"></td>
	        			<td v-html="row.name"></td>
	        			<td v-html="row.email"></td>
	        		</tr>
	        		<tr v-show="!member_users.list.length">
	        			<td colspan="3" class="text-center">
	        				<strong>
	        					<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
	        					Found no member's user
	        				</strong>
	        			</td>
	        		</tr>
	        	</tbody>
	        </table>
	      </div>

	      {{-- <div class="modal-footer">
	        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
	        <button type="button" class="btn btn-primary">Save changes</button>
	      </div> --}}

	    </div>
	  </div>
	</div>


</div> {{-- End of marketing-suits --}}
@endsection

@push('css-head')
<style>
	
	.control-panel .page-content {
		padding-top: 90px;
	}

	.list-label{
		display: block;
		font-size: 12px;
		color: lightslategray;
		font-weight: 400;
		font-family: 'Proxima Nova', sans-serif;
	}

	.list-text{
		display: block;
		font-size: 12px;
		color: black;
		font-weight: 400;
		font-family: 'Proxima Nova', sans-serif;
	}

	[v-cloak] { display: none; }

	.ql-editor{
		min-height: 70px;
	}

	.content_header {
		display: flex;
		width: 100%;
		line-height: 1.2;
	}
	.content_header .left {
		width: 40px;
		align-self: center;
	}
	.content_header .right {
		width: calc(100% - 40px);
		align-self: center;
	}
	.content_header .right .main_title {
		font-size: 18px;
		font-weight: 600;
		display: block;
	}
	.content_header .left .fa {
		padding: 7px 6px;
		background: #f1f0fb;
		border-color: transparent;
		color: #2e1153;
		border-radius: 100%;
		font-size: 14px;
		border: 1px solid #ceccda;
	}
	.list_table .round_btn_groups .action_dropdown {
		margin: 0 2px;
	}
	.bordered_box {
		border: 6px solid rgb(222, 219, 241);
		border-radius: 0.55rem;
		background-color: rgb(222, 219, 241);
	}
	.form_box {
		background: rgb(255, 255, 255);
		border-radius: 0.55rem;
		padding: 15px;
	}
	.form_box .list-label {
		color: #868e96;
		font-size: 12px;
		margin-bottom: 0.25rem;
	}
	.form-control {
		line-height: 1 !important;
		font-size: 13px;
		padding: 5px 0.75rem !important;
	}
	.quillWrapper .ql-snow.ql-toolbar {
		padding: 5px 10px 3px !important;
		background: #f5f4fd !important;
	}
	.ql-snow.ql-toolbar button svg{
		width: 14px !important;
    	height: 20px !important;
		float: initial !important;
	}
	.ql-snow.ql-toolbar button:hover {
		background-color: #919fa9 !important;
		border-radius: .25rem;
	}
	.ql-snow.ql-toolbar button:hover .ql-stroke {
		stroke: #fff !important;
	}
	.quillWrapper .ql-snow.ql-toolbar .ql-formats {
		margin-bottom: 5px !important;
	}
	.ql-toolbar.ql-snow {
		border: 1px solid #d8e2e7 !important;
		border-radius: 2px !important;
	}
	.ql-container.ql-snow {
		border: solid 1px #d8e2e7 !important;
		border-top: none !important;
		border-bottom-left-radius: 2px !important;
    	border-bottom-right-radius: 2px !important;
	}
	.action_box{
    	align-items: center;
	}

	.channel_drop .dropdown-menu.show{
        margin-left: -55px;
        min-width: auto;
        padding: 0;
        margin-top: 3px;
        text-align-last: left;
    }

    .channel_drop .dropdown-menu.show .dropdown-item {
		background: #dedbf1;
		color: #2e1153;
		font-size: 12px;
		border: none;
	}
	.channel_drop .dropdown-menu.show .dropdown-item:hover {
		background: #2e1153;
		color: #fff !important;
	}
	.channel_drop .dropdown-menu.show .activate {
		background: #2e1153;
		color: #fff;
	}
	.channel_drop .dropdown-menu.show .dropdown-item:first-child {
		border-top-left-radius: .25rem;
		border-top-right-radius: .25rem;
	}
	.channel_drop .dropdown-menu.show .dropdown-item:last-child {
		border-bottom-left-radius: .25rem;
		border-bottom-right-radius: .25rem;
	}
	.disabled_button {
		pointer-events: none !important;
		opacity: 0.6 !important;
		cursor: not-allowed !important;
	}

</style>

<link rel="stylesheet" href="{{ asset('assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">

{{-- @css('vue-select/dist/vue-select.css') --}}

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/waitme@1.19.0/waitMe.js"></script>
<script src="{{ asset('assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
@js('vue/dist/vue.js')
{{-- @js('vue-select/dist/vue-select.js') --}}
@js('moment/min/moment.min.js')

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

@js('vue2-editor/dist/vue2-editor.core.js')

<script>
$(function(){

	var marketing_suits=new Vue({
		name: 'marketing-suits',
		el: "#marketing-suits",
		components: {
			Vue2Editor
			//'v-select': VueSelect.VueSelect
		},
		mounted() {
			// Initialize tooltip when component is first mounted
			this.initTooltips();
		},

		updated() {
			// Re-initialize whenever Vue updates the DOM
			this.$nextTick(() => {
			this.initTooltips();
			});
		},
		data:function(){
			return {
				base_url: '',
				api_token: '',
				show_mail_list:true,
				show_new_email_form: false,
				show_mail_sample:false,
				forms:{
					simple_mail:{
						img_url:'',
			            img_id:'',
            			template_name: '',
						id:'',
						subject: '',
						send_to:'',
						country:'',
						company_status:'',
						sections:[],
						stage_id:null
					}
				},
				member_users:{
					admin: 0,
					user: 0,
					all_user: 0,
					email_subscribers: 0,
					list:[]
				},
				disable_submit:false,
				batch_emails:[],
				editor_tools:[
					["bold", "italic", "underline"],
      				[{ list: "ordered" }, { list: "bullet" }],
      				//[{'align': ['', 'right', 'center', 'justify']}]
		      		//[{ 'align': [] }]
		      		//[{ 'size': ['small', 'normal', 'large', 'huge'] }]
		      		//[{ 'header': [1, 2, 3, 4, 5, 6, false] }]
				],
				flags:{
					saving:false,
					sending:false
				},
				mail_sample_body:'',
				countries:'',
				company_statuses: [
					{code: 'trial', label: 'Trial'},
					{code: 'paid', label: 'Paid'},
					{code: 'incomplete', label: 'Incomplete'},
					{code: 'not_renewed', label: 'Not Renewed'},
					{code: 'expired', label: 'Expired'}
				],
				status_arr:[
					{id:'Draft',name:'Draft'},
					{id:'Active',name:'Active'}
				],
				template_stages:[],
				stage_id:null
			};// End of data return
		},
		methods:{
			initTooltips() {
				// Destroy any old tooltip instances, then re-init
				$('[data-toggle="tooltip"]').tooltip('dispose').tooltip({
					container: 'body'
				});
			},
			dDate:function(date_str){
				return moment(date_str).format('DD MMM YYYY');
			},
			url: function(path){
				return this.base_url+'/'+path;
			},
			reset_simple_mail:function(){

				var simple_mail=this.forms.simple_mail;

				simple_mail.id='';
				simple_mail.subject='';
				simple_mail.send_to='';
				simple_mail.country='';
				simple_mail.company_status=''
				simple_mail.sections=[];
				simple_mail.stage_id=null;
				simple_mail.template_name = null;

			},
			toggle_new_email_form:function(){

				var ref=this;
				ref.show_new_email_form=!ref.show_new_email_form;

				if(ref.show_new_email_form){
					ref.count_users();
					ref.show_mail_list=false;
				}

				if(!ref.show_new_email_form){
					ref.reset_simple_mail();
					ref.show_mail_list=true;
				}

			},
			set_email_send_to:function(selected){

				this.forms.simple_mail.send_to=selected;

			},
			bind_class:function(truthCheck, ifTrue='active', ifFalse='disbaled'){
				if(truthCheck) return ifTrue;
				return ifFalse;
			},
			count_users:function(){

				var ref=this;
				var simple_mail=this.forms.simple_mail;

				var url=this.url('api/v1/admin/ajax/count_member_users');

				$.get(url, simple_mail,function(res){

					ref.member_users=res.data;

				}).fail(function(err){

					pop_up_msg(err_msg(err), 'error');

				});

			}, //End of count_users
			fetch_countries:function(){

				var ref=this;

				var url=this.url('api/v1/admin/ajax/marketing_suits_countries');

				$.get(url, function(res){

					ref.countries=res.data.countries;

				}).fail(function(err){

					pop_up_msg(err_msg(err), 'error');

				});

			}, //End of count_users
			show_member_users:function(){

				var ref=this;
				var url=ref.url('api/v1/admin/ajax/show_member_users');

				var qstr={
					user_type: ref.forms.simple_mail.send_to,
					company_status: ref.forms.simple_mail.company_status,
					country: ref.forms.simple_mail.country
				};

				$.get(url, qstr, function(res){

					ref.member_users.list=res.data.list;
					$('#receiver_list').modal('show');

				}).fail(function(err){
					pop_up_msg(err_msg(err), 'error');
				});				

			},
			close_receivers_modal:function(){

				$('#receiver_list').modal('hide');

			},
			send_simple_mail:function(save_as_draft=false){
				$('.template-form').waitMe({effect : 'facebook', text : 'Please wait...'});
				var ref=this;
				var form_data=ref.forms.simple_mail;
				form_data.save_as_draft=save_as_draft;

				var url=ref.url('api/v1/admin/ajax/drip_email_templete_save');

				if(save_as_draft){

					ref.disable_submit=true;						

					$.post(url, form_data, function(res){

						pop_up_msg(res.msg, 'success', function(){
							ref.disable_submit=false;
							ref.toggle_new_email_form();
							ref.fetch_batch_emails();
						});
						$('.template-form').waitMe("hide");
					}).fail(function(err){
						$('.template-form').waitMe("hide");
						pop_up_msg(err_msg(err), 'error', function(){
							ref.disable_submit=false;
						});

					});

					return 0;

				}

			    swal({
			      title: "To confirm sending this email to all receivers",
			      text: "Press Yes to confirm or No to cancel.",
			      type: "warning",
			      showCancelButton: true,
			      confirmButtonClass: "btn-info",
			      confirmButtonText: "Yes",
			      cancelButtonText: "No",
			      closeOnConfirm: true,
			      closeOnCancel: true
			    }, function(isConfirm){

			      if(isConfirm){

							ref.disable_submit=true;						

							$.post(url, form_data, function(res){

								pop_up_msg(res.msg, 'success', function(){
									ref.disable_submit=false;
									ref.toggle_new_email_form();
									ref.fetch_batch_emails();
								});

							}).fail(function(err){

								pop_up_msg(err_msg(err), 'error', function(){
									ref.disable_submit=false;
								});

							});

			      }

			    }); //End of swal confirmation

			},
			fetch_batch_emails:function(){

				var ref=this;
				$('.template-list').waitMe({effect : 'facebook', text : 'Please wait...'});
				var url=ref.url('api/v1/admin/ajax/drip_template_list');

				$.get(url, {stage_id:ref.stage_id}, function(res){

					ref.batch_emails=res.data.batch_emails;
					ref.template_stages = res.data.template_stages

					ref.batch_emails = ref.batch_emails.map(item => {
						item.status_drop_show = false;
						return item;
					});

					$('.template-list').waitMe("hide");

				}).fail(function(err){
					pop_up_msg(err_msg(err), 'error');
				});

			},
			delete_batch_email:function(row){

				var ref=this;
				var url=ref.url('api/v1/admin/ajax/delete_drip_email_template');

				var form_data={
					batch_email_id: row.id
				};

			    swal({
			      title: "To delete batch email record",
			      text: "Press Yes to confirm or No to cancel.",
			      type: "warning",
			      showCancelButton: true,
			      confirmButtonClass: "btn-info",
			      confirmButtonText: "Yes",
			      cancelButtonText: "No",
			      closeOnConfirm: true,
			      closeOnCancel: true
			    }, function(isConfirm){

					if(isConfirm){

						$.post(url, form_data, function(res){

							pop_up_msg(res.msg, 'success', function(){

								ref.fetch_batch_emails();

							});

						}).fail(function(err){
							pop_up_msg(err_msg(err), 'error');
						});

					}

			    }); //End of swal confirmation

			},
			resend_batch_email:function(row){

				var ref=this;

				var url=ref.url('api/v1/admin/ajax/resend_batch_email')

				form_data={
					batch_email_id: row.id
				};

			    swal({
			    	title: "To send batch email",
			    	text: "Press Yes to confirm or No to cancel.",
			    	type: "warning",
			    	showCancelButton: true,
			    	confirmButtonClass: "btn-info",
			    	confirmButtonText: "Yes",
			    	cancelButtonText: "No",
			    	closeOnConfirm: true,
			    	closeOnCancel: true
			    }, function(isConfirm){

			    	if(isConfirm){

						$.post(url, form_data, function(res){

							pop_up_msg(res.msg, 'success', function(){

								ref.fetch_batch_emails();

							});

						}).fail(function(err){
							pop_up_msg(err_msg(err), 'error');
						});

			    	}

			    }); //End of swal confirmation

			},
			add_body_sections:function(){

				var sections=this.forms.simple_mail.sections;

				sections.push({
					id:'',
					title:'',
					img_url:'',
					img_id:'',
					txt:'',
					btn:'',
					url:''
				});

			},
			remove_body_sections:function(row, key){
				var ref = this;
				var index = ref.forms.simple_mail.sections.indexOf(row);
				if(index != -1) ref.forms.simple_mail.sections.splice(index, 1)
				// this.forms.simple_mail.sections.pop();
			},
			thumbnail_image:function(ev, row){

				var ref=this;

				var file=ev.target.files[0];
				var form_data=new FormData();
				form_data.append('file', file);

				var url=ref.url('api/v1/admin/ajax/upload_batch_email_img');

				$.ajax({
				url: url,
				data: form_data,
				processData: false,
				contentType: false,
				type: 'POST',
				success: function(res){
					ref.forms.simple_mail.img_id=res.data.media_id;
					ref.forms.simple_mail.img_url=res.data.img_url;
					// console.log(ref.forms.simple_mail);
					pop_up_msg(res.msg);
				}
				}).fail(function(err){

				pop_up_msg(err_msg(err), 'error', function(){
					ev.target.value=null;
				});

				});

			},
			attach_image:function(ev, row){

				var ref=this;
				$('.img-upload').waitMe({effect : 'facebook', text : 'Please wait...'});
				var file=ev.target.files[0];
				var form_data=new FormData();
				form_data.append('file', file);

				var url=ref.url('api/v1/admin/ajax/upload_batch_email_img');

				$.ajax({
				  url: url,
				  data: form_data,
				  processData: false,
				  contentType: false,
				  type: 'POST',
				  success: function(res){
					$('.img-upload').waitMe("hide");
				    row.img_id=res.data.media_id;
				    row.img_url=res.data.img_url;
				    pop_up_msg(res.msg);
				  }
				}).fail(function(err){
					$('.img-upload').waitMe("hide");
					pop_up_msg(err_msg(err), 'error', function(){
						ev.target.value=null;
					});

				});

			},
			show_receiver_list:function(batch_emails_row){

				var ref=this;
				var url=ref.url('api/v1/admin/ajax/mail_recevier_list');

				var qstr={
					batch_email_id: batch_emails_row.id
				}

				$.get(url, qstr, function(res){

					ref.member_users.list=res.data.list;
					$('#receiver_list').modal('show');

				}).fail(function(err){
					pop_up_msg(err_msg(err), 'error');
				});	

			},
			edit_batch_email:function(batch_emails_row){

				//console.log(batch_emails_row);

				var ref=this;
				var form=ref.forms.simple_mail;
				var url=ref.url('api/v1/admin/ajax/drip_template_sections');

				var qstr={
					batch_email_id: batch_emails_row.id
				}

				$.get(url, qstr, function(res){			
					
					form.id=batch_emails_row.id;
					form.subject=batch_emails_row.subject;
					form.stage_id=batch_emails_row.stage_id;
					form.template_name=batch_emails_row.template_name;
					form.img_url=batch_emails_row.img_url;

					if(batch_emails_row.country_id){
						form.country=batch_emails_row.country_id;
					}else{
						form.country='';
					}
					
					form.send_to=batch_emails_row.send_to;
					form.sections=res.data.email_sections;

					ref.show_mail_list=false;
					ref.show_new_email_form=true;

					//console.log(batch_emails_row);

					var filter_query= batch_emails_row.filter_query != null ? JSON.parse(batch_emails_row.filter_query) : null;

					if(filter_query && filter_query.company_status){
						form.company_status=filter_query.company_status;
					}

					ref.count_users();

				}).fail(function(err){
					pop_up_msg(err_msg(err), 'error');
				});	

			},
			cn:function(obj, input, if_false=''){

				var elements=input.split('.');

				for(var i = 0; i < elements.length; i++){

				if(!obj || !obj[elements[i]]){

					return if_false;

				}

				obj=obj[elements[i]];
				}

				if(obj) return obj;
				return if_false;

			},
			template_status_update:async function(row, status){
				var ref=this;
				var url=ref.url('api/v1/admin/ajax/drip_email_template_status_change');

				var form_data={
					batch_email_id: row.id,
					status: status.name
				};

			    swal({
			      title: "Are you sure?",
			      text: "To change template status",
			      type: "warning",
			      showCancelButton: true,
			      confirmButtonClass: "btn-info",
			      confirmButtonText: "Yes",
			      cancelButtonText: "No",
			      closeOnConfirm: true,
			      closeOnCancel: true
			    }, function(isConfirm){

					if(isConfirm){

						$.post(url, form_data, function(res){

							pop_up_msg(res.msg, 'success', function(){

								ref.fetch_batch_emails();

							});

						}).fail(function(err){
							pop_up_msg(err_msg(err), 'error');
						});

					}

			    });
			},
			visible_dropdown(row){
				var ref=this;
				ref.batch_emails = ref.batch_emails.map(item => {
					if(item.id == row.id) item.status_drop_show = !item.status_drop_show;
					else item.status_drop_show = false;

					return item;
				});
			}
		},
		computed:{
			send_to: function(){
				return this.forms.simple_mail.send_to;
			}
		},
		created:function(){

			var ref=this;
			
			ref.reset_simple_mail();

		},
		mounted:function(){

			var ref=this;

			ref.base_url=$("meta[name='base-url']").attr('content');
			ref.api_token=$("meta[name='api-token']").attr('content');

		    $.ajaxSetup({
		      headers: {
		        'Authorization': `Bearer ${ref.api_token}`
		      }
		    });

			$('#receiver_list').on('hidden.bs.modal', function(){
			  ref.member_users.list=[];
			});
			ref.stage_id = null;
			ref.fetch_countries();
			ref.count_users();
			ref.fetch_batch_emails();

		}
	});

});
</script>
@endpush