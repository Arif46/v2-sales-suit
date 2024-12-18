<template>
    <section>
        <div class="card wait-me" style="min-height: 640px;">
            <div class="part_1">
                <div class="company_box">
                    <div class="pro_img_box" style="position: relative;">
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

                    <div class="basic_info_box">
                        <span class="user_name quicksand mb-1" v-if="companyDetails">{{companyDetails.name}}</span>
                        <div class="dropdown action_dropdown hand">
                            <span class="user_designation" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                        
                        <div class="etc_info">
                            <div v-if="director_contacts">
                                <span v-if="director_contacts && (cn(director_contacts,'contact_country.calling_code',null) || cn(director_contacts,'contact_country.contact',null))">
                                    <i class="fa fa-phone mr-1"></i>
                                    + {{ cn(director_contacts,'contact_country.calling_code','') }} {{ director_contacts.contact}}
                                </span>
                                &bull;
                                <span v-if="director">
                                    <i class="fa fa-envelope-o mr-1"></i>
                                    {{director.email}}
                                </span>
                                <span v-if="companyDetails && companyDetails.website">
                                    <br>
                                    <i class="fa fa-globe mr-1"></i>
                                    {{companyDetails.website}}
                                </span>
                            </div>
                            
                            <span class="join_date" v-if="companyDetails">
                                Registration Date: <strong>{{dDate(companyDetails.created_at)}}</strong>
                            </span>
                        </div>
                    </div>
                </div>

                <div @click="visibleModal" class="dropdown action_dropdown vanish_btn tooltips" title="Edit Company Info" style="position: absolute; top: 0; right: 0;" aria-describedby="tooltip379489">
                    <i class="fa fa-pencil dropdown-toggle" type="button" style="padding: 4px 5px;"></i>
                </div>

            </div>

            <div class="part_2">
                <dl v-if="companyDetails && companyDetails.company_country">
                    <dd>Address</dd>
                    <dt>{{companyDetails.city}}, {{companyDetails.company_country.name}}</dt>
                </dl>
            </div>

            <div class="part_2 owner_box">
                <div class="part_title quicksand">
                    Ownership
                </div>
                <div class="etc_info" style="padding-bottom: 0; border-bottom: none; margin-top: 10px;">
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
                    <span v-if="director_contacts && director_contacts.contact_country && (cn(director_contacts,'contact_country.calling_code',null) || director_contacts.contact)">
                        <i class="fa fa-phone mr-1 tooltips" title="Contact"></i>
                        + {{ cn(director_contacts,'contact_country.calling_code','') }} {{ director_contacts.contact}} 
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

            <div class="account_manager_part">
                <span v-if="auth_admin.type == 1" class="title">Account Manager sdf</span>
                <div class="d-flex" style="justify-content: center;">
                    <div class="account_manager mr-2">
                        <div class="img_text_div" v-if="companyDetails && companyDetails.supervisor" :title="companyDetails.supervisor.admin_data.name" >
                            {{ getFirstCharacters(companyDetails.supervisor.admin_data.name) }}
                        </div>
                        <span v-if="companyDetails && companyDetails.assistances.length">
                            <div class="img_text_div"  v-for="(row, index) in companyDetails.assistances" :key="index" v-if="row && row.admin_data" :title="row.admin_data.name" >
                                {{ getFirstCharacters(row.admin_data.name) }}
                            </div>
                        </span>
                        
                        <!-- <div class="photo tooltips" title="Manager Name">
                            <img :src="base_url+'/assets/img/photo-92-2.jpg'" alt="Account Manager">
                        </div>
                        <div class="photo tooltips" title="Manager Name">
                            <img :src="base_url+'/assets/img/photo-92-2.jpg'" alt="Account Manager">
                        </div> -->
                        <div @click="modal_show = !modal_show" class="dropdown action_dropdown vanish_btn tooltips" title="Add New Manager" aria-describedby="tooltip379489">
                            <i class="fa fa-plus dropdown-toggle" type="button"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- <div class="account_manager_part">
                <span v-if="auth_admin.type == 1" class="title">Account Manager</span>
                <div class="d-flex" style="justify-content: center;">
                    <div class="account_manager mr-2" v-if="companyDetails && companyDetails.supervisor">
                        <div class="photo tooltips" :title="companyDetails.supervisor.name">
                            <img src="https://via.placeholder.com/150" alt="Account Manager">
                        </div>
                        <div @click="modal_show = !modal_show" class="dropdown action_dropdown vanish_btn tooltips" title="Add New Manager" aria-describedby="tooltip379489">
                            <i class="fa fa-plus dropdown-toggle" type="button"></i>
                        </div>
                    </div>
                </div>
                <div @click="modal_show = !modal_show" class="dropdown action_dropdown vanish_btn tooltips" title="Add New Manager" style="position: absolute; top: 0; right: 0;" aria-describedby="tooltip379489">
                    <i class="fa fa-plus dropdown-toggle" type="button" style="padding: 4px 5px; font-size: .71rem;"></i>
                </div>
            </div> -->

        </div>

        <div class="card">

            <div class="part_3">
                <div class="part_title quicksand">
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

            <div class="part_3 mt-4">
                <div class="part_title quicksand">
                    SAMS Apply Services
                </div>
                <div class="single_stats_row mt-3" role="alert">
                    <span class="title">SAMS Apply Services Activated:</span> 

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

            <div class="part_3 mt-4">
                <div class="part_title quicksand">
                    Lead Statistics
                </div>
                <table v-if="statistics && statistics.length" class="table table-bordered list_table mt-2">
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
                <span v-else style="color: #dc3545; margin-bottom: 3px;display: block;">No Lead added</span>
            </div>

        </div>

        <div v-if="modal_show" class="modal fade show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modalCenterTitle">
                            Add New Manager
                            <span class="color-red">*</span>
                        </h6>
                        <i class="fa fa-times" title="Close" @click="closeModal"></i>
                    </div>
                    <div class="modal-body">
                        <div class="card" style="margin-bottom:3px">
                            <div class="box-white" id="print-section">
                                <div class="row">
                                    <div class="col-md-12" style="margin-bottom:5px">
                                    Supervisor
                                    </div><br/>
                                    <div class="col-md-8">
                                    <div class="form-group">
                                        <treeselect v-model="supervisor_id" placeholder="Select Supervisor" :options="supervisors" />
                                    </div>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="button" @click="createSupervisor" class="btn btn-primary btn-xs">Update</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card" style="margin-bottom:3px">
                            <div class="box-white">
                                <div class="row">
                                    <div class="col-md-12" style="margin-bottom:5px">
                                    Add New Assistance
                                    </div>
                                    <div class="col-md-7">
                                    <div class="form-group">
                                        <treeselect v-model="assistance_id" placeholder="Select Assistance" :options="supervisors" />
                                    </div>
                                    </div>
                                    <div class="col-md-5">
                                        <button type="button" @click="createAssistances()" class="btn btn-primary btn-xs">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card" style="margin-bottom:3px" v-if="assistances.length">
                            <div class="box-white" id="print-section">
                                <div class="row">
                                    <div class="col-md-12">
                                    Assistances
                                    </div>
                                </div>
                                <br/>
                                <div class="row" v-for="(row, index) in assistances" :kye="index">
                                    <div class="col-md-7">
                                    <div class="form-group">
                                        <treeselect v-model="row.admin_id" placeholder="Select Supervisor" :options="supervisors" />
                                    </div>
                                    </div>
                                    <div class="col-md-5">
                                        <button type="button" @click="updateAssistances(row.id)" class="btn btn-primary btn-xs">Update</button>
                                        <button @click="deleteAssistancesConfirm(row.id)" type="button" class="btn btn-secondary btn-xs ml-2">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button @click="closeModal" type="button" class="btn btn-secondary btn-xs mr-2">
                                Close
                            </button>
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
import Swal from 'sweetalert2'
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
            assistance_id: null,
            assistance_id: null,
            assistances: [],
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
        this.supervisor_id=this.cn(this.companyDetails, 'supervisor.admin_id', null);
        this.assistances=this.cn(this.companyDetails, 'assistances', []);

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
        getFirstCharacters(str){
            let result = [];

            str.split(' ').map(word => word.charAt(0) != '' ? result.push(word.charAt(0)) : '');
            
            return result.join("");
        },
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
        updateAssistances(ass_id){
            var ref=this;
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/update_assistances');
            var supervisor_data = ref.assistances.find(item => item.id==ass_id);
            var qstr = {
                id: ass_id,
                supervisor_id: supervisor_data ? supervisor_data.admin_id:''
            }
            jq.post(url, qstr, function(res){
                ref.alert(res.msg);
                ref.$emit('initData', true)
                // ref.modal_show = !ref.modal_show
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        createAssistances(){
            var ref=this;
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/create_assistances');
            var qstr = {
                company_id: ref.companyDetails.id,
                supervisor_id: ref.assistance_id
            }
            jq.post(url, qstr, function(res){
                ref.alert(res.msg);
                ref.$emit('initData', true)
                ref.assistance_id=null
                ref.profile_init_data()
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        deleteAssistances(ass_id){
            var ref=this;
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/delete_assistances');
            var supervisor_data = ref.assistances.find(item => item.id==ass_id);
            var qstr = {
                id: ass_id
            }
            jq.post(url, qstr, function(res){
                ref.alert(res.msg);
                ref.$emit('initData', true)
                ref.profile_init_data()
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        deleteAssistancesConfirm: async function (ass_id) {

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Are you sure to delete remarks?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                reverseButtons: true,
                customClass: {
                confirmButton: 'btn btn-success ml-3',
                cancelButton: 'btn btn-danger'
                },
            }).then((result) => {
                if (result.isConfirmed) {
                this.deleteAssistances(ass_id)
                }
            })
        },
        closeModal(){
            this.modal_show = !this.modal_show;

            this.supervisor_id=this.cn(this.companyDetails, 'supervisor.admin_id', null);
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
        profile_init_data(){
            var ref=this;
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/profile_init_data');
            var qstr = {
                id: ref.companyDetails.id
            }
            
            jq.get(url, qstr, function(res){
            console.log(res.data.company_details);
                ref.assistances=ref.cn(res.data.company_details, 'assistances', []);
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
    .pro_img_box:hover .fa-camera{
        display: block;
        font-size: 25px;
        background: transparent;
        opacity: .3;
        top: 0;
        border-radius: 20px;
        cursor: pointer;
        border-radius: 50%;
    }
    .vue-image-crop-upload{
        background: rgba(0, 0, 0, 0.3);
    }
    .owner_box{
        /*border-top: 0.5px dashed #e3e8ec;*/
        padding-top: 15px;
        background: #f5f4fd;
        padding: 16px;
        border-radius: .25rem;
    }

    .account_manager_part .action_dropdown .dropdown-toggle{
        padding: 0;
        font-size: 0.71rem;
        width: 25px;
        height: 24px;
        text-align: center;
        line-height: 23px;
        margin-top: 1px;
    }
    .user_profile .account_manager_part{
        text-align: center;
    }
    .img_text_div {
        width: 27px;
        height: 25px;
        border-radius: 40px;
        background: #dedbf1;
        font-size: 10px;
        font-weight: 500;
        text-align: center;
        border: 1px solid #dedbf1;
        line-height: 22px;
        display: inline-flex;
        justify-content: center;
        margin-right: 5px;
        margin-bottom: 5px;
        font-size: 12px;
    }
    .quicksand{
        font-family: 'Quicksand', sans-serif;
    }
</style>