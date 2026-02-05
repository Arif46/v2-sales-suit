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
					<div class="alert alert-danger text-danger expiry_alert d-flex" role="alert" v-if="company_current_pkg == 'Expired'">
						<div class="text-left" style="width: 65%">
							This account was expired on <strong>{{ dDate(company_details.expired_date ) }} </strong>
						</div>
						<div class="pull-right d-flex">
							<input type="text" v-model="coupon" class="form-control form-control-sm" placeholder="Enter Coupon">
							<button type="button" @click="check_coupon" class="btn submit_button ml-2 mt-1">Submit</button>
						</div>
					</div>

					<div class="card top_box_card" :class="company_current_pkg != 'Paid' ? 'paid_back' : ''">

						<div class="row" v-if='last_invoice && last_invoice.payment_status == "Due"'>
							<div class="col-md-12">
								<div class="due_invoice">
									<div class="right">
										<div class="due_details">
											<div class="first">
												<small class="text-muted">Payment Status</small>
												<span class="label_badge_radius"
													style="background: rgb(239, 197, 201) !important; color: rgb(222, 21, 40); border: 1px solid #fff; font-weight: 600;"
													v-if="last_invoice && last_invoice.payment_status">{{last_invoice.payment_status}}</span>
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
										</div>
									</div>
								</div>
							</div>
						</div>

						<span v-if="company_current_pkg != 'Trial'" class="premium_badge">Paid Account</span>

						<div class="top_counter_box">
							<div
								class="single_box d-block"
								:class="
									company_current_pkg == 'Enterprise' ? 'enterprize_pkg'
									: company_current_pkg == 'Pro' ? 'pro_pkg'
									: company_current_pkg == 'Micro' ? 'micro_pkg '
									: company_current_pkg == 'Trial' ? 'trail_pkg'
									: company_current_pkg == 'Apply' ? 'apply_pkg'
									: company_current_pkg == 'Expired' ? 'expired_pkg'
									: ''
								"
							>
								<div class="package_box">
									<span class="d-block" style="color: #868e96;">Package</span>
									<span class="p_name d-block quicksand" v-html="company_current_pkg"></span>
								</div>
							</div>

							<div class="single_box">
								<strong>Email Limit</strong>
								<div class="counter_text">
									<strong>{{total_sent_mail}}</strong>
									<span v-if="company_details && company_details.package && company_current_pkg != 'Trial'">{{cn(user_limit,'num_of_email',0)}}</span>
									<span v-else>6000</span>
								</div>
							</div>

							<div class="single_box">
								<strong>Storage Limit</strong>
								<div class="counter_text">
									<strong>{{total_used.toFixed()}} GB</strong>
									<span v-if="company_details && company_details.package && company_current_pkg != 'Trial'">{{company_details.package.num_of_storage}} GB</span>
									<span v-else>2GB</span>
								</div>
							</div>

							<div class="single_box">
								<strong>Active User</strong>
								<div class="counter_text">
									<strong v-if="total_user != 0">{{total_user}}</strong>
									<span v-if="cn(user_limit,'num_of_user','') != 0 && company_current_pkg != 'Trial'">{{user_limit.num_of_user}}</span>
									<span v-else-if="company_current_pkg == 'Trial'">N/A</span>
									<span v-else>N/A</span>
								</div>
							</div>

							<div class="single_box d-block single-box-width" v-if="company_details && company_details.expired_date" style="position: relative;">
								<div class="package_box" style="width: inherit;">
									<span class="d-block" style="color: #868e96;">Expire Date</span>
									<span class="p_name d-block quicksand" style="font-weight: 600;">{{ dDate(company_details.expired_date ) }}</span>
								</div>

								<div class="dropdown action_dropdown vanish_btn tooltips"
									@click="open_expire_extension_model"
									style="position: absolute; top: 0px; right: 0px;"
									data-original-title="Edit Date"
								>
									<i type="button" class="fa fa-pencil dropdown-toggle" style="padding: 4px 5px;"></i>
								</div>
							</div>

							<div class="single_box d-block single-box-width" v-if="company_details && company_details.requested_date" style="position: relative;">
								<div class="package_box" style="width: inherit;">
									<span class="d-block" style="color: #868e96;">Requested Date</span>
									<span class="p_name d-block quicksand" style="font-weight: 600;">{{ dDate(company_details.requested_date ) }}</span>
								</div>

								<div class="dropdown action_dropdown vanish_btn tooltips"
									@click="approveRequestedDate(company_details.id)"
									style="position: absolute; top: 0px; right: 0px;"
									data-original-title="Approve Request"
								>
									<i type="button" class="fa fa-check dropdown-toggle" style="padding: 4px 5px;"></i>
								</div>
								<div class="dropdown action_dropdown vanish_btn tooltips"
									@click="open_requested_reason_info_modal(company_details)"
									style="position: absolute; bottom: 0px; right: 0px;"
									data-original-title="View Summary"
								>
									<i type="button" class="fa fa-info dropdown-toggle" style="padding: 4px 7px;"></i>
								</div>
							</div>

						</div>
					</div>

					<div class="card top_box_card">
						<div v-if="company_details && company_details.company_leads_statistics && company_details.total_leads_updated_at">
							<span style="color: #868e96; margin-bottom: 3px;">Leads added last 6 months</span>

							<span v-if="company_details && company_details.total_leads_updated_at" style="color: #868e96; margin-bottom: 3px;">
								(Last updated at: {{ dDate(company_details.total_leads_updated_at) }})
							</span>

							<div class="month_counter_box" v-if="cn(company_details, 'company_leads_statistics.length', null)">
								<div class="month_counter" v-for="(row, index) in company_details.company_leads_statistics" :key="index">
									<div class="left">{{ toMonthName(row.month) }}</div>
									<div class="right">{{row.total_leads}}</div>
								</div>
							</div>
							<span v-else style="color: #dc3545; margin-bottom: 3px;display: block;">No Lead added</span>
						</div>
						<span v-else style="color: #dc3545; margin-bottom: 3px;display: block;">No Lead added</span>
					</div>

					<div class="row">
						<div class="col-md-12">
							<remarks v-if="company_details"
								:base_url="base_url"
								:api_token="api_token"
								:company_id="company_details.id"
							/>
						</div>
					</div>

					<div class="row">
						<div class="col-lg-12 pro_all_content_part">
							<div class="navbar mt-0">
								<ul class="tab_ul">
									<li class="agreemnt_tab_li" :class="tab == 1 ? 'current_tab' : ''" @click="show_tab(1)">
										<a href="javascript:void(0)">
											<i class="fa fa-user d-block"></i>
											<small>Users</small>
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="user_tab_li" :class="tab == 2 ? 'current_tab' : ''" @click="show_tab(2)">
										<a href="javascript:void(0)">
											<i class="fa fa-flag d-block"></i>
											<small>Destinations</small>
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="invoice_tab_li" :class="tab == 3 ? 'current_tab' : ''" @click="show_tab(3)">
										<a href="javascript:void(0)">
											<i class="fa fa-building-o d-block"></i>
											<small>Offices</small>
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="invoice_tab_li" @click="show_tab(4)" :class="tab == 4 ? 'current_tab' : ''">
										<a href="javascript:void(0)">
											<i class="fa fa-file-text d-block"></i>
											<small>Invoices</small>
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="invoice_tab_li" @click="show_tab(5)" :class="tab == 5 ? 'current_tab' : ''">
										<a href="javascript:void(0)">
											<i class="bx bx-support d-block"></i>
											<small>Token</small>
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="invoice_tab_li"  @click="show_tab(6)" :class="tab == 6 ? 'current_tab' : ''">
										<a href="javascript:void(0)">
											<i class="fa fa-university d-block"></i>
											<small>Req Institute</small>
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="invoice_tab_li" @click="show_tab(7)" :class="tab == 7 ? 'current_tab' : ''">
										<a href="javascript:void(0)">
											<i class="fa fa-cog d-block"></i>
											<small>Settings</small>
										</a>
									</li>
								</ul>
								<ul class="tab_ul">
									<li class="invoice_tab_li" @click="show_tab(8)" :class="tab == 8 ? 'current_tab' : ''">
										<a href="javascript:void(0)">
											<i class="fa fa-line-chart d-block"></i>
											<small>Trainings</small>
										</a>
									</li>
								</ul>
							</div>

							<div id="tab_data">
								<users
									v-if="company_details && tab == 1"
									:base_url="base_url"
									:api_token="api_token"
									:auth_admin="auth_admin"
									:company_id="company_details.id"
									:companyCurPkg="company_current_pkg"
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

			<div v-if="show_expire_extension_model" class="modal fade show" style="display: block; padding-right: 17px;">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<h6 class="modal-title" id="modalCenterTitle1">
								Requested Date
							</h6>
							<i class="fa fa-times hand" title="Close" @click="close_expire_extension_model()"></i>
						</div>

						<div class="modal-body requested-date-form">
							<div class="card card-height mb-3">
								<div class="box-white">
									<div class="row">
										<div class="col-md-12 form-group">
											<label class="form-label semibold" style="font-size: 12px; margin-bottom: 6px;">
												Requested Date
												<span class="color-red">*</span>
											</label>

											<flat-pickr
												v-model="form.requested_date.date"
												:config="flatpickr"
												class="form-control"
												placeholder="Select Request Date"
											/>

										</div>
										<div class="col-md-12 form-group mt-2">
											<label class="form-label semibold" style="font-size: 12px; margin-bottom: 6px;">
												Requested Reason
												<span class="color-red">*</span>
											</label>
											<textarea
												v-model="form.requested_reason"
												class="form-control"
												rows="3"
												placeholder="Enter requested reason"
											></textarea>
										</div>
									</div>
								</div>
							</div>

							<div class="text-right">
								<button @click="close_expire_extension_model()" type="button" class="btn btn-secondary btn-xs mr-2">
									Close
								</button>
								<button type="button" @click="submit_requested_date()" class="btn btn-primary btn-xs">Submit</button>
							</div>
						</div>

					</div>
				</div>
			</div>

			<div v-if="view_requested_extension_model" class="modal fade show" style="display: block; padding-right: 17px;">
				<div class="modal-dialog">
					<div class="modal-content">
						<div class="modal-header">
							<h6 class="modal-title" id="modalCenterTitle1">
								Requested Information Summary
							</h6>
							<i class="fa fa-times hand" title="Close" @click="close_requested_reason_info_model()"></i>
						</div>

						<div class="modal-body requested-date-form">
							<div class="card border-0 shadow-sm">
							<div class="card-body pt-3">
								<div class="row g-3">

								<!-- Requested Date -->
								<div class="col-md-12">
									<div class="p-3 rounded-3 bg-light border">
									<div class="d-flex align-items-center justify-content-between">
										<small class="text-muted fw-semibold">Requested Date</small>
										<small class="text-muted"><i class="fa fa-calendar"></i></small>
									</div>
									<div class="mt-1 fw-bold text-dark">
										{{ viewCompanyDetails.requested_date ? dDate(viewCompanyDetails.requested_date) : '—' }}
									</div>
									</div>
								</div>

								<!-- Requested Reason -->
								<div class="col-md-12">
									<div class="p-3 rounded-3 bg-light border">
									<div class="d-flex align-items-center justify-content-between">
										<small class="text-muted fw-semibold">Requested Reason</small>
										<small class="text-muted"><i class="fa fa-info-circle"></i></small>
									</div>
									<div class="mt-1 text-dark" style="line-height: 1.6;">
										{{ viewCompanyDetails.requested_reason ? viewCompanyDetails.requested_reason : '—' }}
									</div>
									</div>
								</div>

								<!-- Requested By -->
								<div class="col-md-12">
									<div class="p-3 rounded-3 bg-light border">
									<div class="d-flex align-items-center justify-content-between">
										<small class="text-muted fw-semibold">Requested By</small>
										<small class="text-muted"><i class="fa fa-user"></i></small>
									</div>

									<div class="mt-2">
										<span class="badge bg-white border text-dark px-3 py-2">
										{{ viewCompanyDetails.creator_requested_id ? getCreatorRequestedName(viewCompanyDetails.creator_requested_id) : '—' }}
										</span>
									</div>
									</div>
								</div>

								</div>
							</div>
							</div>

							<div class="text-right">
								<button @click="close_requested_reason_info_model()" type="button" class="btn btn-secondary btn-xs mr-2">
									Close
								</button>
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
import OwnerAndSetting from './ProfileComponents/OwnerAndSetting.vue'
import moment from 'moment'
import Swal from 'sweetalert2'

export default {
	name: 'SamsAdminMemberProfile',
	props: ['base_url', 'api_token', 'profile_id'],
	components: {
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
		OwnerAndSetting
	},
	data() {
		return {
			tab: 1,
			auth_admin: null,
			company_details: null,
			mkc: null,
			users: [],
			last_invoice: null,
			paid_invoices: [],
			institutes: [],
			complete_token_count: null,
			total_sent_mail: 0,
			total_used: 0,
			due_invoice_obj: null,
			logo_url: null,
			user_limit: null,
			total_user: null,
			inactive_user: null,
			active_user: null,
			expired_package: false,
			company_current_pkg: null,
			show_expire_extension_model: false,
			view_requested_extension_model: false,
			requested_date: null,
			form: {
				requested_date: {
					company_id: null,
					date: ''
				},
				requested_reason: ''
			},
			flatpickr: {
				dateFormat: "Y-m-d",
				minDate: "today", 
				disableMobile: true,
			},
			coupon: null,
			viewCompanyDetails: '',
			all_admin_users: []
		}
	},
	created() {
		this.setup_urls()
		this.ajax_headers_setup()
	},
	mounted() {
		this.init_data();
		this.getAllAdminUser()
	},
	methods: {
		show_tab(val) {
			this.tab = val
		},

		init_data: function () {
			var ref = this
			ref.wait_me('.wait-me')
			var jq = ref.jq()

			var url = ref.apiUrl('api/v1/admin/ajax/profile_init_data')
			var qstr = {
				id: ref.hash_id(ref.profile_id, false)[0],
			}

			jq.get(url, qstr, function (res) {
				ref.auth_admin = res.data.auth_admin
				ref.company_details = res.data.company_details

				if (ref.company_details) {
					ref.requested_date = ref.cn(ref.company_details, 'requested_date', null)
				}

				ref.last_invoice = res.data.last_invoice
				ref.logo_url = res.data.logo_url
				ref.user_limit = res.data.user_limit
				ref.total_user = res.data.total_user
				ref.inactive_user = res.data.inactive_user
				ref.active_user = res.data.active_user

				ref.expired_package = res.data.expired_package
				ref.total_sent_mail = res.data.total_sent_mail
				ref.company_current_pkg = res.data.company_current_pkg

				ref.total_used = res.data.users_storage

			}).fail(function (err) {
				ref.alert(ref.err_msg(err), 'error')
			}).always(function () {
				ref.wait_me('.wait-me', 'hide')
			})
		},

		getDuration(start_date, end_date) {
			var start = moment(start_date)
			var end = moment(end_date)
			let duration = 0
			if (end.diff(start, 'seconds')) {
				duration = end.diff(start, 'seconds') + ' ' + 'seconds ago'
			}
			if (end.diff(start, 'minutes')) {
				duration = end.diff(start, 'minutes') + ' ' + 'minutes ago'
			}
			if (end.diff(start, 'hours')) {
				duration = end.diff(start, 'hours') + ' ' + 'hours ago'
			}
			if (end.diff(start, 'days')) {
				duration = end.diff(start, 'days') + ' ' + 'days ago'
			}
			if (end.diff(start, 'months')) {
				duration = end.diff(start, 'months') + ' ' + 'months ago'
			}
			return duration
		},
		getAllAdminUser() {
			let ref = this
			var jq = ref.jq()
			var url = ref.apiUrl('api/v1/admin/ajax/get_all_admin_user')
			jq.get(url, {}, function (res) {
				ref.all_admin_users = res.data.data;
			}).fail(function (err) {
				ref.alert(ref.err_msg(err), 'error')
			})
		},

		getCreatorRequestedName(creatorId) {
			const id = Number(creatorId);
			const admin = this.all_admin_users.find(a => Number(a.id) === id);
			return admin ? admin.name : 'N/A';
		},

		toMonthName: function (monthNumber) {
			const date = new Date()
			date.setMonth(monthNumber - 1)

			return date.toLocaleString('en-US', {
				month: 'short',
			})
		},

		open_expire_extension_model: function () {
			let ref = this

			ref.show_expire_extension_model = true
			ref.form.requested_date.company_id = ref.company_details.id

			// IMPORTANT: bind from company_details (this is what template shows)
			ref.form.requested_date.date = (ref.company_details && ref.company_details.requested_date)
				? ref.company_details.requested_date
				: ''
		},

		close_expire_extension_model: function () {
			let ref = this
			ref.show_expire_extension_model = false
			ref.form.requested_date.company_id = null
			ref.form.requested_date.date = ''
		},

		open_requested_reason_info_modal: function (item) {
			let ref = this
			ref.view_requested_extension_model = true
			ref.viewCompanyDetails = item
		},
		close_requested_reason_info_model: function () {
			let ref = this
			ref.view_requested_extension_model = false
		},
		// ✅ FIXED: no reload needed, update company_details.requested_date reactively
		submit_requested_date: function () {
			let ref = this
			var jq = ref.jq()
			var url = ref.apiUrl('api/v1/admin/ajax/requested_date_form_v2')

			ref.wait_me('.requested-date-form')
			let payload = {
				...ref.form.requested_date,
				requested_reason: ref.form.requested_reason
			}
			jq.post(url, payload, function (res) {
				ref.alert(res.msg)
				if (ref.company_details) {
					ref.$set(ref.company_details, 'requested_date', res.data.requested_date)
				}
				ref.requested_date = res.data.requested_date
				ref.close_expire_extension_model()
			}).fail(function (err) {
				ref.alert(ref.err_msg(err), 'error')
			}).always(function () {
				ref.wait_me('.requested-date-form', 'hide')
			})
		},
		check_coupon: function () {
			let ref = this
			var jq = ref.jq()
			var url = ref.apiUrl('api/v1/admin/ajax/check_coupon')

			var qstr = {
				company_id: ref.company_details.id,
				coupon: ref.coupon
			}

			jq.post(url, qstr, function (res) {
				ref.alert(res.msg)
				// this is NOT a page reload; it's just re-fetching data
				ref.init_data()
			}).fail(function (err) {
				ref.alert(ref.err_msg(err), 'error')
			})
		},

		// ✅ FIXED: no reload needed, clear requested_date instantly
		approveRequestedDate(companyId) {
			const swalWithBootstrapButtons = Swal.mixin({
				customClass: {
					confirmButton: 'btn btn-success',
					cancelButton: 'btn btn-danger'
				},
				buttonsStyling: false
			})

			let ref = this

			swalWithBootstrapButtons.fire({
				title: 'Are you sure?',
				text: 'Do you want to approve this requested date?',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Yes, Approve',
				cancelButtonText: 'No',
				reverseButtons: true,
				customClass: {
					confirmButton: 'btn btn-success ml-3',
					cancelButton: 'btn btn-danger'
				},
			}).then((result) => {
				if (result.isConfirmed) {
					var jq = ref.jq()
					var url = ref.apiUrl('api/v1/admin/ajax/requested_date_approve_successfully')

					ref.wait_me('.requested-date-form')

					var qstr = { company_id: companyId }

					jq.post(url, qstr, function (res) {
						// UI update instantly (no page reload)
						if (ref.company_details) {
							ref.$set(ref.company_details, 'requested_date', null)
						}
						ref.requested_date = null

						// // OPTIONAL: if backend returns updated expired_date, show it immediately
						// if (res && res.data && res.data.expired_date && ref.company_details) {
						// 	ref.$set(ref.company_details, 'expired_date', res.data.expired_date)
						// }

						//ref.alert(res.msg)

						// OPTIONAL: If more fields need refreshing (package, limits, etc):
						ref.init_data()

					}).fail(function (err) {
						ref.alert(ref.err_msg(err), 'error')
					}).always(function () {
						ref.wait_me('.requested-date-form', 'hide')
					})
				} else if (result.isDismissed) {
					console.log('Approval cancelled')
				}
			})
		}
	}
}
</script>

<style scoped>
	.top_counter_box .enterprize_pkg{
		background: #d1d1ff;
		color: #0000b3;
	}
	.top_counter_box .pro_pkg{
		background: #d0f1d0;
		color: #055205;
	}
	.top_counter_box .micro_pkg{
		background: #cbf2ff;
    	color: #017299;
	}
	.top_counter_box .trail_pkg{
		background: #e7d0fd;
    	color: #6019a3;
	}
	.top_counter_box .apply_pkg{
		background: #2e115326;
    	color: #2e1153;
	}
	.top_counter_box .expired_pkg{
		background: #fdd8d8;
    	color: maroon;
	}
	.top_counter_box .single_box:first-child{
		position: relative;
	}
	.top_counter_box .single_box .package_box{
		position: absolute;
		left: 50%;
		top: 50%;
		-webkit-transform: translate(-50%, -50%);
		transform: translate(-50%, -50%);
	}
	.due_invoice{
		background: #f3dadc;
    	color: #de1528;
	}
	.due_invoice .right small {
    	color: #868686 !important;
	}
	.premium_badge{
		border-radius: 0.25rem;
		padding: 1px 10px;
		font-size: 11px;
		font-weight: 400;
		line-height: 1.3;
		letter-spacing: .2px;
		width: fit-content;
		background: #dc3545;
		color: #fff;
		margin-bottom: 10px;
		margin-top: 5px;
	}
	.pro_all_content_part .tab_ul a small {
		background: #dedbf1 !important;
		border-radius: 20px;
		padding: 3px 10px;
		font-size: 10px;
		font-weight: 600;
		line-height: 1.3;
		letter-spacing: .2px;
		width: 80px;
		margin-top: 4px;
		color: #2e1153 !important;
		display: block;
	}
	.pro_all_content_part .navbar {
		padding: 10px;
		background-color: #f6f5fe;
		border-top: 1px solid #d8e2e7;
		border-bottom: 1px solid #d8e2e7;
	}
	.pro_all_content_part .navbar > ul > li {
		height: 45px !important;
		font-size: inherit;
		letter-spacing: auto;
		font-family: 'Proxima Nova', sans-serif;
	}
	.pro_all_content_part .navbar > ul > li a{
		opacity: inherit;
	}
	.pro_all_content_part .navbar > ul:hover > small{
		background: #2e1153 !important;
		color: #fff !important;
	}
	.pro_all_content_part .navbar .tab_ul .current_tab {
		border-bottom: none;
	}
	.pro_all_content_part .navbar .tab_ul .current_tab a small {
		background: #2e1153 !important;
		color: #fff !important;
	}
	.pro_all_content_part .navbar .tab_ul .current_tab a i {
		color: #2e1153 !important;
	}
	.pro_all_content_part .navbar > ul:hover > li {
		border-bottom: none;
	}
	.pro_all_content_part .navbar > ul > li a i{
		color: darkgray;
		margin-bottom: 4px;
		font-size: 15px;
	}
	.pro_all_content_part #tab_data section {
		min-height: 400px !important;
		background: #fff !important;
		margin-bottom: 20px;
	}
	.list_table .text_bold{
		font-weight: 600;
	}

	.modal.fade.show {
	    transition: .3s;
	    -webkit-backdrop-filter: blur(1px);
	    backdrop-filter: blur(1px);
	    background-color: rgba(1,34,55,.4392156862745098);
	}
	.fa-times {
	    font-size: 20px!important;
	    color: #cbc2c2!important;
	}
	.expiry_alert{
		margin-bottom: 30px;
		font-size: 13px;
		color: #dc3545;
		border-color: #fdd4d5;
	}
	.expiry_alert strong{
		font-weight: 600;
	}
	.paid_back{
		background: #2e1153;
	}
	.quicksand{
		font-family: 'Quicksand', sans-serif;
	}

	.bg-label-primary{
		background: rgba(105, 108, 255, .12) !important;
		color: #696cff !important;
		border: 1px solid rgba(105, 108, 255, .25);
	}
	.card { border-radius: 14px; }
</style>
