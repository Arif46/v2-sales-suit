<template>
    <section>
        <div class="card wait-me">
            <div class="part_1 pt-0">
                <div class="company_box">
                    <div class="left" style="position: relative;">
                        <i class="fa fa-camera fa-stack-1x text-primary" @click="toggleUploadButton"></i>
                        <img :src="logo_url" alt="Logo" @error="err_img">
                        <my-upload 
                            field="avatar"
                            v-if="showUploadComponent"
                            @crop-success="cropSuccess"
                            @crop-upload-success="cropUploadSuccess"
                            @crop-upload-fail="cropUploadFail"
                            v-model="showUploadComponent"
                            :width="50"
                            :height="50"
                            :url="companyLogoUrl"
                            :headers="headers"
                            langType="en"
                            img-format="png">
                        </my-upload>
                    </div>
                    <div class="right">
                        <strong v-if="companyDetails">{{companyDetails.name}}</strong>
                        <br>
                        <span v-if="companyDetails">{{companyDetails.city}}, </span>
                        <span v-if="companyDetails && companyDetails.company_country">{{companyDetails.company_country.name}}</span>
                        <div class="etc_info" v-if="director_contacts">
                            <span v-if="director_contacts && (director_contacts.contact_country.calling_code || director_contacts.contact_country.contact)">
                                <i class="fa fa-phone mr-1 tooltips" title="Contact"></i>
                                + {{ director_contacts.contact_country.calling_code }} {{ director_contacts.contact}}
                            </span>
                            <br>
                            <span v-if="director">
                                <i class="fa fa-envelope-o mr-1 tooltips" title="Email"></i>
                                {{director.email}}
                            </span>
                            <br>
                            <span v-if="companyDetails && companyDetails.website">
                                <i class="fa fa-globe mr-1 tooltips" title="Website"></i>
                                {{companyDetails.website}}
                            </span>
                            <span v-else>
                                <i class="fa fa-globe mr-1 tooltips" title="Website"></i>
                                N/A
                            </span>
                        </div>
                    </div>
                </div>

                <div class="basic_info_box">
                    <div class="etc_info">
                        <span class="join_date" v-if="companyDetails">
                            <i class="fa fa-calendar-plus-o mr-1"></i>
                            Registration Date: <strong>{{dDate(companyDetails.created_at)}}</strong>
                        </span>

                        <!-- <span class="join_date mt-0" v-if="companyDetails && companyDetails.source != 'apply'">
                            <i class="fa fa-calendar-times-o mr-1"></i>
                            Expire Date: 

                            <span v-if="companyDetails && companyDetails.expired_date" class="label_badge_radius package_name" style="background: #f3dadc; color: #de1528;">
                                {{dDate(companyDetails.expired_date)}}
                            </span>

                            <span v-else class="label_badge_radius package_name">N/A</span>
                        </span> -->

                    </div>

                    <div class="options">

                        <!-- <div class="left" v-if="companyDetails && companyDetails.membership > 1">
                            <span class="title">Package</span>
                            <span v-if="companyDetails.package" class="label_badge_radius trail_color ml-1">
                                {{companyDetails.package.name}}
                            </span>
                            <span v-else-if="companyDetails.is_trial==1" class="label_badge_radius trail_color ml-1">
                                Trial
                            </span>
                            <span v-else class="label_badge_radius trail_color ml-1">
                                Expired
                            </span>
                        </div> -->

                        <!-- <div class="right"> -->
                        <div class="left">
                            <span class="title">Status</span>
                            <div class="dropdown action_dropdown ml-1">
                                <span class="label_badge_radius package_name" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background: #dedbf1; color: #2e1153; cursor: pointer;">
                                    {{companyDetails.priority}}
                                    <i class="fa fa-angle-down" aria-hidden="true"></i>
                                </span>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 17px, 0px); will-change: transform; top: 0px; left: 0px; margin-left: -20px;">
                                    <a href="javascript:void();" class="dropdown-item" @click="changeStatus('Highest Priority')">Highest Priority</a>
                                    <a href="javascript:void();" class="dropdown-item" @click="changeStatus('Regular')">Regular</a>
                                    <a href="javascript:void();" class="dropdown-item" @click="changeStatus('Potential')">Potential</a>
                                    <a href="javascript:void();" class="dropdown-item" @click="changeStatus('Not Perspective')">Not Perspective</a>
                                    <a href="javascript:void();" class="dropdown-item" @click="changeStatus('Future Lead')">Future Lead</a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="options" v-if="companyDetails && companyDetails.apply_preference_status != 2">
                        <div>

                            <span class="join_date mt-0">
                                <i class="fa fa-calendar-times-o mr-1"></i>
                                Expire Date: 

                                <span v-if="companyDetails && companyDetails.expired_date" class="label_badge_radius package_name" style="background: #f3dadc; color: #de1528;" v-html="dDate(companyDetails.expired_date)"></span>

                                <span v-else class="label_badge_radius package_name">N/A</span>

                                <i v-if="can_extend_expire_date" class="fa fa-pencil-square-o ml-1 text-info hand" v-on:click="open_expire_extension_model()"></i>

                            </span>

                            <div class="mt-1">
                                <span class="title">Package Type: </span>
                                <span v-if="company_current_pkg" class="label_badge_radius trail_color ml-1">
                                    {{ company_current_pkg }}
                                </span>
                            </div>
                            
                        </div>
                    </div>

                    <div class="account_manager_part">
                        <span v-if="auth_admin.type == 1" class="title">Account Manager</span>
                        <div class="d-flex">
                            <div class="account_manager mr-2" v-if="companyDetails && companyDetails.supervisor">
                                <div class="photo tooltips" :title="companyDetails.supervisor.name">
                                    <img src="https://via.placeholder.com/150" alt="Account Manager">
                                </div>
                                <!-- <div class="photo tooltips" title="Manager Name">
                                    <img :src="base_url+'/assets/img/photo-92-2.jpg'" alt="Account Manager">
                                </div>
                                <div class="photo tooltips" title="Manager Name">
                                    <img :src="base_url+'/assets/img/photo-92-2.jpg'" alt="Account Manager">
                                </div> -->
                            </div>
                        </div>
                        <div @click="modal_show = !modal_show" class="dropdown action_dropdown vanish_btn tooltips" title="Add New Manager" style="position: absolute; top: 0; right: 0;" aria-describedby="tooltip379489">
                            <i class="fa fa-plus dropdown-toggle" type="button" style="padding: 4px 5px; font-size: .71rem;"></i>
                        </div>
                    </div>
                </div>

                <div @click="visibleModal" class="dropdown action_dropdown vanish_btn tooltips" title="Edit Company Info" style="position: absolute; top: 0; right: 0;" aria-describedby="tooltip379489">
                    <i class="fa fa-pencil dropdown-toggle" type="button" style="padding: 4px 5px;"></i>
                </div>
            </div>
        </div>

        <div class="card">
            
            <div class="part_2">
                <div class="part_title">
                    Ownership
                </div>
                <div class="etc_info" style="padding-bottom: 0; border-bottom: none;">
                    <span v-if="director">
                        <i class="fa fa-user mr-1 tooltips" title="Owner Name"></i>
                        {{director.name}}
                    </span>
                    <br>
                    <span>
                        <i class="fa fa-map-marker mr-1 tooltips" title="Address"></i>
                        {{ companyDetails.address }}
                    </span>
                    <br>
                    <span v-if="director_contacts && director_contacts.contact_country && (director_contacts.contact_country.calling_code || director_contacts.contact)">
                        <i class="fa fa-phone mr-1 tooltips" title="Contact"></i>
                        + {{ director_contacts.contact_country.calling_code }} {{ director_contacts.contact}} 
                    </span>
                    <br>
                    <span v-if="director">
                        <i class="fa fa-envelope-o mr-1 tooltips" title="Email"></i>
                        {{ director.email }}
                    </span>
                </div>
                <div class="mt-2">
                    <span style="color: #868e96;">Company Staff Size: </span> {{ companyDetails.company_size }}
                </div>

                <!-- <div class="dropdown action_dropdown vanish_btn tooltips" title="Edit Ownership Info" style="position: absolute; top: 12px; right: 10px;" aria-describedby="tooltip379489">
                    <i class="fa fa-pencil dropdown-toggle" type="button" style="padding: 4px 5px;"></i>
                </div> -->
            </div>

            <div class="part_3">
                <div class="part_title">
                    Stats
                </div>
                <div class="single_stats_row mt-3" role="alert">
                    <span class="title">Q Form:</span> 
                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;" v-html="cn(ls_map, 'q_form', '-')"></span>
                </div>
                <div class="single_stats_row mt-3" role="alert">
                    <span class="title">Total Leads:</span> 
                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;"  v-html="cn(ls_map, 'total_leads', '-')"></span>
                </div>
                <div class="single_stats_row mt-3" role="alert">
                    <span class="title">Student Web Portal:</span> 
                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;"  v-html="cn(ls_map, 'student_portal', '-')"></span>
                </div>
                <div class="single_stats_row mt-3" role="alert">
                    <span class="title">Sub-Agents:</span> 
                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;"  v-html="cn(ls_map, 'sub_agent', '-')"></span>
                </div>
                <!-- <div class="single_stats_row mt-3" role="alert" style="border-bottom: none;">
                    <span class="title">Subagent Portal:</span> 
                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;"  v-html="cn(ls_map, 'sub_agent_portal', 0)"></span>
                </div> -->
                <div class="single_stats_row mt-3" role="alert" style="border-bottom: none;">
                    <span class="title">Referral:</span> 
                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;"  v-html="cn(ls_map, 'referrals', '-')"></span>
                </div>
            </div>

            <div class="part_3">
                <div class="part_title">
                    Apply Information
                </div>
                <div class="single_stats_row mt-3" role="alert">
                    <span class="title">SAMS Apply Services:</span> 

                    <span v-if="companyDetails && companyDetails.apply_preference_status == 1" class="label_badge_radius" style="background: #f3dadc; color: #de1528;">No</span>
                    <span v-if="companyDetails && (companyDetails.apply_preference_status == 2 || companyDetails.apply_preference_status == 3)" class="label_badge_radius" style="background: rgb(231, 243, 234); color: rgb(11, 165, 46);">Yes</span>
                </div>
                <div class="single_stats_row mt-3" role="alert">

                    <span class="title">Apply Agreement:</span> 
                    <span v-if="aaa_status == 'Active'" class="label_badge_radius tooltips" title="Expired Date: 01 Apr 2023" style="background: #dcedbf; color: darkolivegreen;" v-html="aaa_status"></span>
                    <span v-else class="label_badge_radius tooltips" title="Expired Date: 01 Apr 2023" style="background: #dcedbf; color: darkolivegreen;">N/A</span>

                </div>

                <div v-if="franchise" class="single_stats_row mt-3" role="alert" style="border-bottom: none;">
                    <span class="title">Regional Office:</span> 
                    <span style="float: right;" v-html="franchise"></span>
                </div>

            </div>

            <div class="part_3" v-if="statistics && statistics.length">
                <div class="part_title">
                    Lead Statistics
                </div>
                <table class="table table-bordered list_table mt-2">
                    <thead>
                        <tr>
                            <th>Country</th>
                            <th class="text-center">University</th>
                            <th class="text-center">Lead</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(row, index) in statistics" :key="index">
                            <td v-if="row.country">{{row.country.name}}</td>
                            <td class="text-center">{{row.total_university}}</td>
                            <td class="text-center">{{row.total_leads}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

        <div v-if="modal_show" class="modal fade show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modalCenterTitle">
                            Add New Supervisor
                            <span class="color-red">*</span>
                        </h6>
                        <i class="fa fa-times" title="Close" @click="closeModal"></i>
                    </div>
                    <div class="modal-body">
                        <div class="card card-height">
                            <div class="box-white" id="print-section">
                                <div class="row">
                                    <div class="form-group">
                                        <treeselect v-model="supervisor_id" placeholder="Select Supervisor" :options="supervisors" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button @click="closeModal" type="button" class="btn btn-secondary btn-xs mr-2">
                                Close
                            </button>
                            <button type="button" @click="createSupervisor" class="btn btn-primary btn-xs">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="profile_modal" class="modal fade show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modalCenterTitle1">
                            Update Profile
                            <span class="color-red">*</span>
                        </h6>
                        <i class="fa fa-times" title="Close" @click="hideModal"></i>
                    </div>
                    <div class="modal-body">
                        <div class="card card-height">
                            <div class="box-white">
                                <div class="row">
                                    <div class="col-md-12 form-group">
                                        <label for="">Company Name <span class="text-red">*</span></label>
                                        <input type="text" v-model="profile_data.name" class="form-control form-control-sm" placeholder="Company Name">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label for="">City <span class="text-red">*</span></label>
                                        <input type="text" v-model="profile_data.city" class="form-control form-control-sm" placeholder="Company City">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="">Country <span class="text-red">*</span></label>
                                        <treeselect v-model="profile_data.country_id" placeholder="Select Country" :options="countries" />
                                    </div>
                                </div>
                                <div class="row">
                                    <label style="margin-left: 15px;" for="">Contact Number <span class="text-red">*</span></label>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <treeselect v-model="profile_data.contact_country_id" placeholder="Select Country" :options="country_codes" /> 
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <input type="number" v-model="profile_data.contact" class="form-control form-control-sm" placeholder="Contact Number">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label for="">Email <span class="text-red">*</span></label>
                                        <input type="email" v-model="profile_data.email" class="form-control form-control-sm" placeholder="Email">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label for="">Website <span class="text-red">*</span></label>
                                        <input type="text" v-model="profile_data.website" class="form-control form-control-sm" placeholder="Website">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button @click="hideModal" type="button" class="btn btn-secondary btn-xs mr-2">
                                Close
                            </button>
                            <button type="button" @click="updateProfile" class="btn btn-primary btn-xs">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="show_expire_extension_model" class="modal fade show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog modal-lg">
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
                                        <label class="form-label semibold">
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

    </section>
</template>

<script>
import Treeselect from '@riophae/vue-treeselect'
import '@riophae/vue-treeselect/dist/vue-treeselect.css'
import myUpload from 'vue-image-crop-upload/upload-2.vue';
import flatPickr from 'vue-flatpickr-component';
import { ReactiveFlags } from 'vue';

export default {
    name: "CompanyDetails",
    props:[
        'base_url',
        'api_token',
        'auth_admin',
        'companyDetails',
        'logo_url'
    ],
    components:{
        Treeselect,
        myUpload,
        flatPickr
    },
    data(){
        return{
            modal_show: false,
            profile_modal: false,
            supervisors: null,
            supervisor_id: null,
            showUploadComponent: false,
            imgDataUrl: "",
            countries: null,
            country_codes: null,
            statistics: [],
            director_contacts: null,
            director: null,
            q_form_total: null,
            total_leads: null,
            sub_agent_total: null,
            student_portal_total: null,
            sub_agent_portal_total: null,
            profile_data:{
                id: null,
                name: "",
                city: "",
                country_id: null,
                contact_country_id: null,
                contact: null,
                email: "",
                website: ""
            },
            ls_map: null,
            aaa_status: 'None',
            franchise: null,
            company_current_pkg: null,
            can_extend_expire_date: false,
            show_expire_extension_model: false,
            requested_date: null,
            flatpickr: {
                dateFormat: 'd M Y',
                minDate: 'today'
            },
            form:{
                requested_date:{
                    company_id: null,
                    date: ''
                }
            }
        }
    },
    created(){
		this.setup_urls()
		this.ajax_headers_setup()
        this.requested_date=this.cn(this.companyDetails, 'requested_date', null);
	},
	mounted(){
        this.init_data()
        this.getLeadStatistics()
    },
    computed: {
        companyLogoUrl: function () {
            return this.base_url+'/api/v1/admin/ajax/upload_company_logo_by_ajax?company_id='+this.companyDetails.id;
        },
        headers: function() {
            var headers={
                'Authorization': 'Bearer '+ this.api_token,
                'Access-Control-Allow-Origin' : '*',
                'App-Url': this.base_url ? this.base_url: '#'
            };
            return headers
        },
    },    
    methods:{
        cropSuccess(imgDataUrl, field){
            this.imgDataUrl = imgDataUrl;
        },
        cropUploadSuccess(jsonData, field){
            this.alert(jsonData.msg);
            this.$emit('initData', true)
            this.toggleUploadButton()
        },
        cropUploadFail(status, field){
            console.log(status);
            console.log('field: ' + field);
        },
        toggleUploadButton() {
            this.showUploadComponent = !this.showUploadComponent;
        },
        changeStatus(val){
            var ref=this;
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/members_priority_options');
            var qstr = {
                company_id: ref.companyDetails.id,
                priority: val
            }
            jq.post(url, qstr, function(res){
                ref.alert(res.msg);
                ref.$emit('initData', true)
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        createSupervisor(){
            var ref=this;
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/add_company_supervisor');
            var qstr = {
                company_id: ref.companyDetails.id,
                supervisor_id: ref.supervisor_id
            }
            jq.post(url, qstr, function(res){
                ref.alert(res.msg);
                ref.$emit('initData', true)
                ref.modal_show = !ref.modal_show
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        closeModal(){
            this.modal_show = !this.modal_show
        },
        init_data(){
            var ref=this;
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/update_profile_init_data');
            var qstr = {
                company_id: ref.companyDetails.id
            }
            
            jq.get(url, qstr, function(res){
                ref.countries = res.data.countries
                ref.supervisors = res.data.admin_list
                ref.director_contacts = res.data.director_contacts
                ref.director = res.data.director;
                ref.ls_map=res.data.ls_map;
                ref.aaa_status=res.data.aaa_status;
                ref.franchise=res.data.franchise;
                ref.company_current_pkg=res.data.company_current_pkg;
                ref.can_extend_expire_date=res.data.can_extend_expire_date;
                
                ref.country_codes = res.data.countries.map((item) => {
                    return {
                        id: item.id,
                        label: item.label+' '+'('+item.calling_code+')'
                    }
                })
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        updateProfile(){
            var ref=this;
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/update_profile');
            
            jq.post(url, ref.profile_data, function(res){
                ref.alert(res.msg);
                ref.$emit('initData', true)
                ref.profile_modal = !ref.profile_modal
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        visibleModal(){
            var ref = this
            if (ref.companyDetails && ref.director_contacts && ref.director) {
                ref.profile_data.id = ref.companyDetails.id
                ref.profile_data.name = ref.companyDetails.name
                ref.profile_data.city = ref.companyDetails.city
                ref.profile_data.country_id = ref.companyDetails.country_id
                ref.profile_data.contact_country_id = ref.director_contacts.contact_country_id
                ref.profile_data.contact = ref.director_contacts.contact
                ref.profile_data.email   = ref.director.email
                ref.profile_data.website = ref.companyDetails.website
                ref.profile_modal = true
            }
        },
        hideModal(){
            var ref = this
            ref.profile_data.name = ""
            ref.profile_data.city = ""
            ref.profile_data.country_id = null
            ref.profile_data.contact_country_id = null
            ref.profile_data.contact = ""
            ref.profile_data.email   = ""
            ref.profile_data.website = ""
            ref.profile_modal = false
        },
        getLeadStatistics(){
            var ref=this;
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/agent_lead_statistics');
            var qstr = {
                company_id: ref.companyDetails.id
            }

            jq.get(url, qstr, function(res){
                ref.statistics = res.data.statistics
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            });
        },
		err_img: function(ev){
			ev.target.src = 'https://via.placeholder.com/150?text=Upload+Logo'
		},
        open_expire_extension_model: function(){

            let ref=this;

            ref.show_expire_extension_model=true;
            ref.form.requested_date.company_id=ref.companyDetails.id;

            if(ref.requested_date){
                ref.form.requested_date.date=ref.dDate(ref.requested_date);
            }else{
                ref.form.requested_date.date='';
            }

            //console.log(ref.form.requested_date.date);
            
        },
        close_expire_extension_model: function(){

            let ref=this;
            ref.show_expire_extension_model=false;
            ref.form.requested_date.company_id=null;
            ref.form.requested_date.date='';

        },
        submit_requested_date: function(){

            let ref=this;

            var jq=ref.jq();

            var url=ref.apiUrl('api/v1/admin/ajax/requested_date_form_v2');

            ref.wait_me('.requested-date-form');

            jq.post(url, ref.form.requested_date, function(res){
                ref.alert(res.msg);                
                ref.requested_date=res.data.requested_date;
                ref.close_expire_extension_model();
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');                
            }).always(function(){
                ref.wait_me('.requested-date-form', 'hide');
            });

        }
    }
}
</script>

<style scoped>
    .modal.fade.show {
        transition: .3s;
        backdrop-filter: blur(1px);
        background-color: #01223770;
        /* overflow-y: scroll; */
    }
    .fa-times{
        font-size: 20px !important;
        color: #cbc2c2 !important;
    }
    .fa-camera{
        display: none;
        font-size: 20px;
        background: #ddd;
        opacity: .3;
        top: 19px;
        border-radius: 20px;
    }
    .left:hover .fa-camera{
        display: block;
        font-size: 20px;
        background: #ddd;
        opacity: .3;
        top: 19px;
        border-radius: 20px;
    }
</style>