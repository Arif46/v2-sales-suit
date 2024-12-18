@extends('admin.layouts.admin')

@push('meta-tag')
<meta name='base-url' content="{{ url('/') }}">
<meta name='api-token' content="{{ $api_token }}">
@endpush

@section('content')
<div class="page-content" id="sales-admin-campaign" v-cloak>
	<div class="container-fluid">
		<div class="form-row">

			<div class="col" id="marketing-suit-mails" v-if="show_mail_list">

				<div class="card">

				  <div class="card-header">

				  	<div class="row">
				  		<div class="col">
				  			Campaigns
				  		</div>
				    
					    <div class="col text-right">
					    	<span v-bind:class="show_new_email_form?'badge-info':'badge-sams'" v-on:click="toggle_new_email_form()" class="badge badge-pill hand">
					    		New Campaign
					    	</span>
					    </div>

					  </div>

				  </div>

				  <div class="card-body table-responsive p-0">
				  	<table class="table table-sm table-striped table-bordered table-hover">
				  		<thead>
				  			<tr>
				  				<th class="text-center">SL#</th>
				  				<th>Campaign Name</th>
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
				  				<td v-html="row.campaign_name"></td>
				  				<td v-html="row.subject"></td>
				  				<td class="text-center">
				  					<span class="badge badge-sams badge-pill" v-html="row.total_receiver">
				  					</span>
				  					<!-- <span v-on:click="show_receiver_list(row)" class="badge badge-sams badge-pill hand">
				  						<i class="fa fa-bars" aria-hidden="true"></i>
				  					</span> -->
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

									<button v-if="!row.sent_at" class="btn btn-sm btn-primary-outline" v-on:click="edit_batch_email(row)">
				  						<i class="fa fa-pencil" aria-hidden="true"></i>
				  					</button>

				  					<a class="btn btn-sm btn-primary-outline" v-bind:href="url('admin/email-campaign/'+row.id+'/sales-sample-eamil')" target="_blank">
				  						<i class="fa fa-envelope-o" aria-hidden="true"></i>
				  					</a>

				  					<button v-if="!row.sent_at" class="btn btn-sm btn-danger-outline" v-on:click="delete_batch_email(row)">
				  						<i class="fa fa-trash-o" aria-hidden="true"></i>
				  					</button>

				  				</td>
				  			</tr>

				  			<tr v-if="!batch_emails">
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

			<div class="col" v-if="show_new_email_form">

				<div class="form-row">

					{{-- Form subject section --}}
					<div class="col">
						<div class="card">

						  <div class="card-header">

						  	<div class="row">
						  		<div class="col">
						  			<span v-show="!forms.simple_mail.id">New Campaign</span>
						  			<span v-show="forms.simple_mail.id">Edit Campaign</span>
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
							  				Campaign Name
							  				<span class="text-danger">*</span>
							  			</label>
							  			<input type="text" class="form-control form-control-sm" v-model='forms.simple_mail.campaign_name' placeholder="Campaign Name">
							  		</div>
							  	</div>
							  	<div class="row mt-2">
							  		<div class="col form-group">
							  			<label class="list-label" for="label">
							  				Subject
							  			</label>
							  			<input type="text" class="form-control form-control-sm" v-model='forms.simple_mail.subject' placeholder="Email subject">
							  		</div>
							  	</div>
                                <div class="row mt-2">
							  		<div class="col-12 form-group">
							  			<label class="list-label" for="label">
							  				Import File
							  			</label>
							  			<input type="file" class="form-control form-control-sm" v-on:change="import_file($event)">
							  		</div>
									<div class="col-12">
										<span class="btn-warning" style="font-size:12px; font-weight:500; padding: 2px 4px;color: #FFF;">
											Sample file download link : &nbsp;
											<a href="{{ url(asset('static/example_excel.xlsx'))}}" download="sample_download.xlsx">
												<i class="fa fa-download"></i>
											</a>
										</span>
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
						  			<vue-editor v-model="row.txt" :editor-toolbar="editor_tools1"/>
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

						  			<i v-if="forms.simple_mail && forms.simple_mail.sections" class="fa fa-minus-circle fa-lg text-danger hand" aria-hidden="true" v-on:click="remove_body_sections()"></i>

						  			<i class="fa fa-plus-circle fa-lg text-info hand" aria-hidden="true" v-on:click="add_body_sections()"></i>

						  			<button v-if="forms.simple_mail && forms.simple_mail.sections" type="button" class="btn btn-sm btn-warning-outline btn-rounded mt-1" style="height: 25px;padding-top: 0px;" v-bind:disabled="disable_submit" v-on:click="send_simple_mail(true)">
						  				<i class="fa fa-floppy-o" aria-hidden="true"></i>
						  				Save as draft
						  			</button>

						  			<button v-if="forms.simple_mail && forms.simple_mail.sections" type="button" class="btn btn-sm btn-primary-outline btn-rounded mt-1" style="height: 25px;padding-top: 0px;"  v-on:click="send_simple_mail(false)" v-bind:disabled="disable_submit">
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


</div> {{-- End of sales-admin-campaign --}}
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
		name: 'sales-admin-campaign',
		el: "#sales-admin-campaign",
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
						campaign_name:'',
						subject:'',
                        email_file:[],
						sections:[]
					}
				},
				disable_submit:false,
				batch_emails:[],
				editor_tools1:[
					["bold", "italic", "underline"],
      				[{ list: "ordered" }, { list: "bullet" }]
				],
				flags:{
					saving:false,
					sending:false
				},
				mail_sample_body:''
			};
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
				simple_mail.sections=[];

			},
			toggle_new_email_form:function(){

				var ref=this;
				// ref.show_new_email_form=!ref.show_new_email_form;

				if(ref.show_new_email_form){
					ref.reset_simple_mail();
					ref.show_mail_list=true;
					ref.show_new_email_form = false;
				}else{
					ref.reset_simple_mail();
					ref.show_mail_list=false;
					ref.show_new_email_form = true;
				}

				// if(!ref.show_new_email_form){
				// 	ref.reset_simple_mail();
				// 	ref.show_mail_list=true;
				// }

			},
			bind_class:function(truthCheck, ifTrue='active', ifFalse='disbaled'){
				if(truthCheck) return ifTrue;
				return ifFalse;
			},
			send_simple_mail:function(save_as_draft=false){

				var ref=this;
				var form_data=ref.forms.simple_mail;
				form_data.save_as_draft=save_as_draft;

				var url=ref.url('api/v1/admin/ajax/sales_admin_batch_email');

				if(save_as_draft){

					ref.disable_submit=true;						

					$.post(url, form_data, function(res){

						// pop_up_msg(res.msg, 'success', function(){
						// 	ref.disable_submit=false;
						// 	// ref.toggle_new_email_form();
						// 	// ref.fetch_batch_emails();
						// });

                        if (res.data.batch_email && res.data.batch_email.id) {
                            ref.import_email_file(res.data.batch_email.id, save_as_draft)
                        }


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

								if (res.data.batch_email && res.data.batch_email.id) {
									ref.import_email_file(res.data.batch_email.id, save_as_draft)
								}

								// pop_up_msg(res.msg, 'success', function(){
								// 	ref.disable_submit=false;
								// 	ref.toggle_new_email_form();
								// 	ref.fetch_batch_emails();
								// });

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
				var url=ref.url('api/v1/admin/ajax/sales_admin_batch_mail_list');

				$.get(url, function(res){

					ref.batch_emails=res.data.batch_emails;

				}).fail(function(err){
					pop_up_msg(err_msg(err), 'error');
				});

			},
			delete_batch_email:function(row){

				var ref=this;
				var url=ref.url('api/v1/admin/ajax/sales_admin_batch_email');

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

				var url=ref.url('api/v1/admin/ajax/sales_admin_resend_batch_email')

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

				var url=ref.url('api/v1/admin/ajax/sales_admin_upload_batch_email_img');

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
			edit_batch_email:function(batch_emails_row){

				//console.log(batch_emails_row);

				var ref=this;
				var form=ref.forms.simple_mail;
				var url=ref.url('api/v1/admin/ajax/sales_admin_batch_email_sections');

				var qstr={
					batch_email_id: batch_emails_row.id
				}

				$.get(url, qstr, function(res){	
                    
                    ref.forms.simple_mail.id = res.data.batch_email.id
                    ref.forms.simple_mail.campaign_name = res.data.batch_email.campaign_name
                    ref.forms.simple_mail.subject = res.data.batch_email.subject
					
					ref.forms.simple_mail.sections = res.data.email_sections
                    ref.show_mail_list=false;
					ref.show_new_email_form=true;

				}).fail(function(err){
					pop_up_msg(err_msg(err), 'error');
				});	

			},
            import_file:function(ev){
                var ref=this;

				var file=ev.target.files[0];
				ref.email_file = file;
            },
            import_email_file:function(id, save_as_draft){
                var ref=this;
				var url=ref.url('api/v1/admin/ajax/import_sales_admin_batch_email');

                var form_data = new FormData();

                form_data.append('id', id);
                form_data.append('save_as_draft', save_as_draft);
                form_data.append('import_data', ref.email_file);

                $.ajax({
                    type: "POST",
                    url: url,
                    data: form_data,
                    processData: false,
                    contentType: false,
                }).done(function (res) {
					
                    pop_up_msg(res.msg, 'success', function(){
                    	ref.disable_submit=false;
                    	ref.toggle_new_email_form();
                    	ref.fetch_batch_emails();
                    });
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
			ref.fetch_batch_emails();

		}
	});

});
</script>
@endpush