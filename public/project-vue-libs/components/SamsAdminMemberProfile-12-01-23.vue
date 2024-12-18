<template>
	<div class="page-content pr-0">
		<div class="container-fluid">
			<div class="row user_profile wait-me">
				<div class="col-md-4">
					<company-details v-if="company_details" 
						:base_url="base_url" 
						:api_token="api_token"
						:auth_admin="auth_admin"
						:companyDetails="company_details" 
						:logo_url="logo_url"
						@initData="init_data"
					/>
				</div>
				<div class="col-md-8">
					<div class="card top_box_card">
						<div class="top_counter_box">

							<div class="single_box d-block" v-if="company_current_pkg">
								<span class="d-block mt-2 text-danger">Package</span>
								<span class="p_name d-block mt-2 font-weight-bold" v-html="company_current_pkg"></span>
							</div>

							<div class="single_box">
								<strong>Email Limit</strong>
								<div class="counter_text">
									<strong>{{total_sent_mail}}</strong>
									<span v-if="company_details && company_details.package && company_current_pkg != 'Trial'">{{company_details.package.num_of_email}}</span>
									<span v-else>100</span>
								</div>
							</div>
							
							<div class="single_box">
								<strong>Storage Limit</strong>
								<div class="counter_text">
									<strong>{{total_limit.toFixed()}}</strong>
									<span v-if="company_details && company_details.package && company_current_pkg != 'Trial'">{{company_details.package.num_of_storage}} GB</span>
									<span v-else>1GB</span>
								</div>
							</div>

							<div class="single_box">
								<strong>User Limit</strong>
								<div class="counter_text">
									<strong v-if="user_limit">{{user_limit.num_of_user}}</strong>
									<span v-if="total_user != 0">{{total_user}}</span>
									<span v-else>N/A</span>
								</div>
							</div>

							<div class="single_box d-block single-box-width" v-if="company_details && company_details.expired_date">
								<span class="d-block mt-2 text-danger">Expire Date:</span>
								<!-- <strong class="text-danger">Expire Date: </strong> -->
								<span class="d-block">{{ dDate(company_details.expired_date ) }}</span>
							</div>

						</div>
					</div>

					<div class="card top_box_card">

						<div v-if="company_details && company_details.company_leads_statistics">
							<span style="color: #868e96; margin-bottom: 3px;">Leads added last 6 months</span>

							<span v-if="company_details && company_details.total_leads_updated_at" style="color: #868e96; margin-bottom: 3px;">
								(Last updated at: {{ dDate(company_details.total_leads_updated_at) }})
							</span>

							<div class="month_counter_box" v-if="company_details && company_details.company_leads_statistics">
								
								<div class="month_counter" v-for="(row, index) in company_details.company_leads_statistics" :key="index">
									<div class="left">{{ toMonthName(row.month) }}</div>
									<div class="right">{{row.total_leads}}</div>
								</div>
							</div>
						</div>
						<span v-else style="color: #868e96; margin-bottom: 3px;">No Lead added</span>
					</div>

					<div class="row"  v-if="last_invoice">
						<div class="col-md-12">
							<div class="due_invoice">
								<!-- <div class="left">
									<div class="due_box" v-html="last_invoice.payment_status"></div>
								</div> -->
								<div class="right"> 
									<div class="due_details">
										<div class="first">
											<small class="text-muted">Payment</small>
											<span>{{last_invoice.payment_status}}</span>
										</div>
										<div class="first">
											<small class="text-muted">Invoice No</small>
											<span>{{last_invoice.invoice_no}}</span>
										</div>
										<div class="second">
											<small class="text-muted">Package</small>
											<strong v-if="last_invoice && last_invoice.package">{{last_invoice.package.name}}</strong>
										</div>
										<div class="second">
											<small class="text-muted">Duration</small>
											<strong>{{ last_invoice.pricing_period }} Month</strong>
										</div>
										<div class="third">
											<small class="text-muted">Amount</small>
											<strong>£{{last_invoice.grand_total}}</strong>
										</div>
										<!-- <div class="third">
											<small class="text-muted">Due Date</small>
											<strong>{{dDate(last_invoice.invoice_date)}}</strong>
										</div> -->
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-md-6">
							<remarks v-if="company_details" 
								:base_url="base_url" 
								:api_token="api_token"
								:company_id="company_details.id"
							/>
						</div>
						<div class="col-md-6">
							<comms v-if="company_details" 
								:base_url="base_url" 
								:api_token="api_token"
								:company_id="company_details.id"
							/>
						</div>
					</div>

					<div class="row">
						<div class="col-lg-12 pro_all_content_part">
							<div class="navbar">
								<ul class="tab_ul">
									<li class="agreemnt_tab_li" :class="tab == 1 ? 'current_tab' : ''" @click="show_tab(1)">
										<a href="javascript:void(0)">
											<i class="fa fa-user mr-2 d-block"></i>
											Users
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="user_tab_li" :class="tab == 2 ? 'current_tab' : ''" @click="show_tab(2)">
										<a href="javascript:void(0)">
											<i class="fa fa-flag mr-2 d-block"></i>
											Destinations
										</a>
									</li> 
								</ul>
								<ul class="tab_ul">
									<li class="invoice_tab_li" :class="tab == 3 ? 'current_tab' : ''" @click="show_tab(3)">
										<a href="javascript:void(0)">
											<i class="fa fa-building-o mr-2 d-block"></i>
											Offices
										</a>
									</li>
								</ul>
								<ul class="tab_ul" @click="show_tab(4)" :class="tab == 4 ? 'current_tab' : ''">
									<li class="invoice_tab_li">
										<a href="javascript:void(0)">
											<i class="fa fa-file-text mr-2 d-block"></i>
											Invoices
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="invoice_tab_li" @click="show_tab(5)" :class="tab == 5 ? 'current_tab' : ''">
										<a href="javascript:void(0)">
											<i class="bx bx-support d-block"></i>
											Token
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="invoice_tab_li"  @click="show_tab(6)" :class="tab == 6 ? 'current_tab' : ''">
										<a href="javascript:void(0)">
											<i class="fa fa-university mr-2 d-block"></i>
											Requested Institute
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="invoice_tab_li" @click="show_tab(7)" :class="tab == 7 ? 'current_tab' : ''">
										<a href="javascript:void(0)">
											<i class="fa fa-cog mr-2 d-block"></i>
											Settings
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="invoice_tab_li" @click="show_tab(8)" :class="tab == 8 ? 'current_tab' : ''">
										<a href="javascript:void(0)">
											<i class="fa fa-line-chart mr-2 d-block"></i>
											Demo & Trainings
										</a>
									</li>
								</ul>
							</div>
							<div id="tab_data">
								<users 
									v-if="tab == 1"
									:base_url="base_url" 
									:api_token="api_token"
									:auth_admin="auth_admin"
									:company_id="company_details.id"
								/>
								<destinations
									v-if="tab == 2"
									:base_url="base_url" 
									:api_token="api_token"
									:auth_admin="auth_admin"
									:company_id="company_details.id"
								/>
								<offices
									v-if="tab == 3 && company_details" 
									:base_url="base_url" 
									:api_token="api_token"
									:auth_admin="auth_admin"
									:company_id="company_details.id"
								/>
								<order-invoice
									v-if="tab == 4 && company_details" 
									:base_url="base_url" 
									:api_token="api_token"
									:auth_admin="auth_admin"
									:company_id="company_details.id"
								/>
								<token
									v-if="tab == 5 && company_details" 
									:base_url="base_url" 
									:api_token="api_token"
									:auth_admin="auth_admin"
									:company_id="company_details.id"
								/>
								<requested-institute
									v-if="tab == 6 && institutes" 
									:base_url="base_url"
									:api_token="api_token" 
									:auth_admin="auth_admin"
									:company_id="company_details.id"
								/>								
								<owner-and-setting
									v-if="tab == 7" 
									:base_url="base_url" 
									:api_token="api_token"
									:auth_admin="auth_admin"
									:company_id="company_details.id"
								/>
								<demo-trainings
									v-if="tab == 8" 
									:base_url="base_url" 
									:auth_admin="auth_admin"
								/>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
</template>

<script>
import CompanyDetails from './ProfileComponents/CompanyDetails.vue'
import Remarks from './ProfileComponents/Remarks.vue'
import Comms from './ProfileComponents/Comms.vue'
import Users from './ProfileComponents/Users.vue'
import Destinations from './ProfileComponents/Destinations.vue'
import Offices from './ProfileComponents/Offices.vue'
import OrderInvoice from './ProfileComponents/OrderInvoice.vue'
import Token from './ProfileComponents/Token.vue'
import RequestedInstitute from './ProfileComponents/RequestedInstitute.vue'
import DemoTrainings from './ProfileComponents/DemoTrainings.vue'
// import OwnerAndSetting from './ProfileComponents/OwnerAndSetting.vue'
import moment from 'moment'

export default {
   name: 'SamsAdminMemberProfile',
   props:['base_url', 'api_token', 'profile_id'],
   components:{
		CompanyDetails,
		Remarks,
		Comms,
		Users,
		Destinations,
		Offices,
		OrderInvoice,
		Token,
		RequestedInstitute,
		DemoTrainings,
		// OwnerAndSetting
	},
   data(){
		return{
			tab: 0,
			auth_admin: null,
			company_details: null,
			// director_contacts: null,
			// director: null,
			mkc: null,
			// result: null,
			users: [],
			last_invoice: null,
			paid_invoices: [],
			institutes: [],
			// supervisors: [],
			complete_token_count: null,
			total_sent_mail: 0,
			total_limit: 0,
			due_invoice_obj: null,
			logo_url: null,
			user_limit: null,
			total_user: null,
			expired_package: false,
			company_current_pkg: null
		}
   },
   	created(){
		this.setup_urls()
		this.ajax_headers_setup()
	},
	mounted(){
	   this.init_data();
   },
   methods:{
	show_tab(val){
		this.tab = val
	},
	init_data: function(){
         var ref=this;
		 ref.wait_me('.wait-me')
         var jq=ref.jq();

         var url=ref.apiUrl('api/v1/admin/ajax/profile_init_data');
		 var qstr = {
			id: ref.hash_id(ref.profile_id, false)[0],
		 }
		
         jq.get(url, qstr, function(res){
			ref.auth_admin = res.data.auth_admin
            ref.company_details = res.data.company_details
            // ref.director_contacts = res.data.director_contacts
            // ref.director = res.data.director
            ref.last_invoice = res.data.last_invoice
			// ref.supervisors = res.data.admin_list
			ref.logo_url = res.data.logo_url
			ref.user_limit = res.data.user_limit
			ref.total_user = res.data.total_user
			ref.expired_package = res.data.expired_package
			ref.total_sent_mail = res.data.total_sent_mail
			ref.company_current_pkg = res.data.company_current_pkg
			// res.data.company_details.email_counter.map((ele) => {
			// 	if (ele.email_sent != null) {
			// 		ref.total_sent_mail += parseInt(ele.email_sent)
			// 	}
			// })
			if (res.data.users_storage.length) {
				res.data.users_storage.map((ele) => {
					var data = ele.size/(1024*1024*1024)
					ref.total_limit = parseInt(ref.total_limit) + data
				})
			}
			
         }).fail(function(err){
            ref.alert(ref.err_msg(err), 'error');
         }).always(function(){
			ref.wait_me('.wait-me', 'hide')
		 });
      },
	  getDuration(start_date, end_date){
		var start = moment(start_date)
		var end = moment(end_date)
		let duration = 0
		if (end.diff(start, 'seconds')) {
			duration = end.diff(start, 'seconds')+' '+'seconds ago'
		}
		if(end.diff(start, 'minutes')) {
			duration = end.diff(start, 'minutes')+' '+'minutes ago'
		}
		if (end.diff(start, 'hours')) {
			duration = end.diff(start, 'hours')+' '+'hours ago'
		}
		if (end.diff(start, 'days')) {
			duration = end.diff(start, 'days')+' '+'days ago'
		}
		if (end.diff(start, 'months')) {
			duration = end.diff(start, 'months')+' '+'months ago'
		}
		return  duration;
	  },
		toMonthName: function(monthNumber){

			const date = new Date();
			date.setMonth(monthNumber - 1);

			return date.toLocaleString('en-US', {
				month: 'short',
			});

		}
   }
}
</script>
<style scoped>
	.single-box-width{
		width: 117px !important;
	}
</style>
