@extends('admin.layouts.admin')

@push('meta-tag')
<meta name='base-url' content="{{ url('/') }}">
<meta name='api-token' content="{{ $api_token }}">
@endpush

@section('content')
<div class="page-content" id="marketing-suits" v-cloak>
	<div class="container-fluid">
		<div class="form-row">

			<div class="col" id="marketing-suit-mails" v-show="show_mail_list">

				<div class="card">

				  <div class="card-header">

				  	<div class="row">
				  		<div class="col">
				  			Newsletter
				  		</div>
				    
					    <div class="col text-right">
					    	<span v-bind:class="show_new_email_form?'badge-info':'badge-sams'" v-on:click="toggle_new_email_form()" class="badge badge-pill hand">
					    		New email campaign
					    	</span>
					    </div>

					  </div>

				  </div>

				  <div class="card-body table-responsive p-0">
				  	<table class="table table-sm table-striped table-bordered table-hover">
				  		<thead>
				  			<tr>
				  				<th class="text-center">#</th>
				  				<th>Subject</th>
				  				<th class="text-center">Receivers</th>
				  				<th class="text-center">Draft At</th>
				  				<th class="text-center">Sent At</th>
				  				<th width="125" class="text-center">Actions</th>
				  			</tr>
				  		</thead>

				  		<tbody>
				  			<tr v-for="(row, key) in batch_emails">
				  				<td class="text-center" v-html="key+1" ></td>
				  				<td v-html="row.subject"></td>
				  				<td class="text-right">
				  					<span class="badge badge-sams badge-pill" v-html="row.total_receiver">
				  					</span>
				  					<span v-on:click="show_receiver_list(row)" class="badge badge-sams badge-pill hand">
				  						<i class="fa fa-bars" aria-hidden="true"></i>
				  					</span>
				  				</td>
				  				<td class="text-center">
				  					<span v-show="row.draft_at" v-html="dDate(row.draft_at)"></span>
				  					<span v-if="row.draft_at && !row.sent_at" class="badge badge-sams badge-pill hand" v-on:click="resend_batch_email(row)">
				  						Send Mail
				  						<i class="fa fa-envelope-o" aria-hidden="true"></i>
				  					</span>
				  				</td>
				  				<td class="text-center">

				  					<span v-show="row.sent_at" v-html="dDate(row.sent_at)"></span>

				  					<span v-if="row.sent_at" class="badge badge-sams badge-pill hand" v-on:click="resend_batch_email(row)">
				  						Resend Mail
				  						<i class="fa fa-envelope-o" aria-hidden="true"></i>
				  					</span>

				  				</td>

				  				<td class="text-center">

									<button class="btn btn-sm btn-primary-outline" v-on:click="edit_batch_email(row)">
				  						<i class="fa fa-pencil" aria-hidden="true"></i>
				  					</button>

				  					<a class="btn btn-sm btn-primary-outline" style="margin-top: 2px;" v-bind:href="url('admin/newsletter/'+row.id+'/sample')" target="_blank">
				  						<i class="fa fa-envelope-o" aria-hidden="true"></i>
				  					</a>

				  					<button class="btn btn-sm btn-danger-outline" v-on:click="delete_batch_email(row)">
				  						<i class="fa fa-trash-o" aria-hidden="true"></i>
				  					</button>

				  				</td>
				  			</tr>

				  			<tr v-if="!batch_emails.length">
				  				<td colspan="6" class="text-center">
				  					<strong>
				  						<i class="fa fa-exclamation-triangle text-warning" aria-hidden="true"></i>
				  						Found no batch email
				  					</strong>
				  				</td>
				  			</tr>

				  		</tbody>
				  	</table>
				  </div>

				</div>

			</div>

			<div class="col" v-show="show_new_email_form">

				<div class="form-row">

					{{-- Form subject section --}}
					<div class="col">
						<div class="card">

						  <div class="card-header">

						  	<div class="row">
						  		<div class="col">
						  			<span v-show="!forms.simple_mail.id">New email campaign</span>
						  			<span v-show="forms.simple_mail.id">Edit email campaign</span>
						  		</div>
						  		<div class="col text-right">
							    	<span v-on:click="toggle_new_email_form()" class="badge badge-pill badge-sams hand">
							    		Go Back
							    	</span>
						  		</div>
							  </div>

						  </div>

						  <div class="card-body">

						  	<div class="simple-email-form">

							  	<div class="row mt-2">
							  		<div class="col form-group">
							  			<label class="list-label" for="label">
							  				Subject
							  				<span class="text-danger">*</span>
							  			</label>
							  			<input type="text" class="form-control form-control-sm" v-model='forms.simple_mail.subject' placeholder="Email subject">
							  		</div>
							  	</div>

							  	<div class="row mt-2">
							  		<div class="col form-group">
							  			<label class="list-label" for="label">
							  				Select Country
							  				{{-- <span class="text-danger">*</span> --}}
							  			</label>
							  			<select class="form-control form-control-sm" v-model='forms.simple_mail.country' placeholder="Select Country" v-on:change="count_users()">
							  				<option value="" selected="">Select Country</option>
							  				<option v-for="(row, index) in countries" v-bind:key="index" v-bind:value="row.code" v-html="row.label"></option>
							  			</select>
							  		</div>
							  	</div>

							  	<div class="row mt-2">
							  		<div class="col form-group">
							  			<label class="list-label" for="label">
							  				Filter By Company Status
							  				{{-- <span class="text-danger">*</span> --}}
							  			</label>
							  			<select class="form-control form-control-sm" v-model='forms.simple_mail.company_status' placeholder="Select Status" v-on:change="count_users()">
							  				<option value="" selected="">Select Company Status</option>
							  				<option v-for="(row, index) in company_statuses" v-bind:key="index" v-bind:value="row.code" v-html="row.label"></option>
							  			</select>
							  		</div>
							  	</div>

							  	<div class="row">
							  		<div class="col form-group">
							  			<label class="list-label d-inline">
							  				Send To <span class="text-danger">*</span>:
							  			</label>

							  			<button v-bind:class="bind_class(send_to=='members_admin', 'btn-primary', 'btn-primary-outline')" type="button" class="btn btn-sm  btn-rounded mt-1" style="height: 25px;padding-top: 0px;"  v-on:click="set_email_send_to('members_admin')">
							  				Admins
							  				<small class="badge badge-secondary badge-pill" v-html="member_users.admin"></small>
							  			</button>

							  			<button v-bind:class="bind_class(send_to=='members_user', 'btn-primary', 'btn-primary-outline')" type="button" class="btn btn-sm  btn-rounded mt-1" style="height: 25px;padding-top: 0px;"  v-on:click="set_email_send_to('members_user')">
							  				Users
							  				<small class="badge badge-secondary badge-pill" v-html="member_users.user"></small>
							  			</button>

							  			<button v-bind:class="bind_class(send_to=='members_all_user', 'btn-primary', 'btn-primary-outline')" type="button" class="btn btn-sm  btn-rounded mt-1" style="height: 25px;padding-top: 0px;"  v-on:click="set_email_send_to('members_all_user')">
							  				Both
							  				<small class="badge badge-secondary badge-pill"  v-html="member_users.all_user"></small>
							  			</button>

							  			{{--<button v-bind:class="bind_class(send_to=='email_subscribers', 'btn-primary', 'btn-primary-outline')" type="button" class="btn btn-sm  btn-rounded mt-1" style="height: 25px;padding-top: 0px;"  v-on:click="set_email_send_to('email_subscribers')">
							  				Subscribers
							  				<small class="badge badge-secondary badge-pill"  v-html="member_users.email_subscribers"></small>
							  			</button>--}}

							  		</div>
							  	</div>

							  	<div class="row" v-show="forms.simple_mail.send_to">
							  		<div class="col form-group">
							  			<label class="list-label d-inline">
							  				Receiver List:
							  			</label>
							  			<button type="button" class="btn btn-sm btn-secondary-outline btn-rounded mt-1" style="height: 25px;padding-top: 0px;" v-on:click="show_member_users()">
							  				<i class="fa fa-bars" aria-hidden="true"></i>
							  				Show List
							  			</button>
							  		</div>
							  	</div>

						  	</div> {{--End of simple email--}}

						  </div>

						</div>
					</div>
					{{-- End of for subject section --}}

					<div class="col">

						{{-- Repeat body row --}}

						<div class="card mb-2" v-for="(row, key) in forms.simple_mail.sections" v-bind:key="key">

						  <div class="card-body">
						  	<div class="form-row">
						  		<div class="col form-group">
						  			<input class="form-control form-control-sm" type="text" placeholder="Section title" v-model="row.title"/>
						  		</div>
						  	</div>

						  	<div v-if="row.img_url" class="form-row mb-3">
						  		<div class="col">
						  			<img v-bind:src="row.img_url" class="img-fluid"/>
						  		</div>
						  	</div>

						  	<div class="form-row">
						  		<div class="col form-group">
						  			<input class="form-control-file" type="file" placeholder="Add image" v-on:change="attach_image($event, row)"/>
						  		</div>
						  	</div>
						  	<div class="form-row">
						  		<div class="col form-group" style="height: auto;">
						  			<label for="">
						  				Body Text <span class="text-danger">*</span>
						  			</label>
						  			{{-- <textarea class="form-control" rows="4"></textarea> --}}
						  			<vue-editor v-model="row.txt" :editor-toolbar="editor_tools"/>
						  		</div>
						  	</div>
						  	<div class="form-row">
						  		<div class="col form-group">
						  			<input class="form-control form-control-sm" type="text" placeholder="Button text" v-model="row.btn"/>
						  		</div>
						  	</div>
						  	<div class="form-row">
						  		<div class="col form-group">
						  			<input class="form-control form-control-sm" type="text" placeholder="Button URL" v-model="row.url"/>
						  		</div>
						  	</div>
						  </div>

						</div>

						{{-- End of Repeat body row--}}

						<div class="card">

						  <div class="card-header">

						  	<div class="form-row">
						  		<div class="col-md-4">
						  			Email body section
						  		</div>
						  		<div class="col text-right">

						  			<i v-if="forms.simple_mail.sections.length" class="fa fa-minus-circle fa-lg text-danger hand" aria-hidden="true" v-on:click="remove_body_sections()"></i>

						  			<i class="fa fa-plus-circle fa-lg text-info hand" aria-hidden="true" v-on:click="add_body_sections()"></i>

						  			<button v-if="forms.simple_mail.sections.length" type="button" class="btn btn-sm btn-warning-outline btn-rounded mt-1" style="height: 25px;padding-top: 0px;" v-bind:disabled="disable_submit" v-on:click="send_simple_mail(true)">
						  				<i class="fa fa-floppy-o" aria-hidden="true"></i>
						  				Save as draft
						  			</button>

						  			<button v-if="forms.simple_mail.sections.length" type="button" class="btn btn-sm btn-primary-outline btn-rounded mt-1" style="height: 25px;padding-top: 0px;"  v-on:click="send_simple_mail(false)" v-bind:disabled="disable_submit">
						  				<i class="fa fa-paper-plane-o" aria-hidden="true"></i>
						  				Send Mail
						  			</button>

						  		</div>
						  	</div>

						  </div>

						  {{-- <div class="card-body">

						  </div> --}}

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
		padding-right: 0px;
		padding-left: 240px;
		padding-top: 80px;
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

</style>

<link rel="stylesheet" href="{{ asset('assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">

{{-- @css('vue-select/dist/vue-select.css') --}}

<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

@endpush

@push('scripts')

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
		data:function(){
			return {
				base_url: '',
				api_token: '',
				show_mail_list:true,
				show_new_email_form: false,
				show_mail_sample:false,
				forms:{
					simple_mail:{
						id:'',
						subject: '',
						send_to:'',
						country:'',
						company_status:'',
						sections:[]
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
				]
			};// End of data return
		},
		methods:{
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

				var ref=this;
				var form_data=ref.forms.simple_mail;
				form_data.save_as_draft=save_as_draft;

				var url=ref.url('api/v1/admin/ajax/send_simple_batch_email');

				if(save_as_draft){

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
				var url=ref.url('api/v1/admin/ajax/batch_mail_list');

				$.get(url, function(res){

					ref.batch_emails=res.data.batch_emails;

				}).fail(function(err){
					pop_up_msg(err_msg(err), 'error');
				});

			},
			delete_batch_email:function(row){

				var ref=this;
				var url=ref.url('api/v1/admin/ajax/delete_batch_email');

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
			remove_body_sections:function(){
				this.forms.simple_mail.sections.pop();
			},
			attach_image:function(ev, row){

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
				    row.img_id=res.data.media_id;
				    row.img_url=res.data.img_url;
				    pop_up_msg(res.msg);
				  }
				}).fail(function(err){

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
				var url=ref.url('api/v1/admin/ajax/batch_email_sections');

				var qstr={
					batch_email_id: batch_emails_row.id
				}

				$.get(url, qstr, function(res){			
					
					form.id=batch_emails_row.id;
					form.subject=batch_emails_row.subject;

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

					var filter_query=JSON.parse(batch_emails_row.filter_query);

					if(filter_query && filter_query.company_status){
						form.company_status=filter_query.company_status;
					}

					ref.count_users();

				}).fail(function(err){
					pop_up_msg(err_msg(err), 'error');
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

			ref.fetch_countries();
			ref.count_users();
			ref.fetch_batch_emails();

		}
	});

});
</script>
@endpush