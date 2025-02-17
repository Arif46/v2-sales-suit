<template>
    <section>
        <div class="settings">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="row mb-3">
                            <!-- <div class="col-md-7">
                                <div class="content_header">
                                    <div class="left">
                                        <i class="fa fa-line-chart" aria-hidden="true" style="padding: 7px;"></i>
                                    </div>
                                    <div class="right">
                                        <span class="main_title">Training</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div style="display: flex; justify-content: flex-end;">
                                    <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
                                </div>
                            </div> -->
                            <div class="col-md-6">
                                <span class="text-black d-block mb-1" style="font-size: 15px;"> Initial Setup Status Updated </span>
                                <div class="d-inline-flex">
                                    <span class="btn submit_button mb-2 mr-3">Approved</span>
                                    <input type="checkbox" class="mr-2" @click="changeApprovalStatus(1)" style="width: 18px;margin-top: -6px;" v-model="approval_status" id="checked-1">
                                    <span style="margin-top: 5px;font-size: 15px;" class="mr-3">Yes</span>
                                    <input type="checkbox" class="mr-2" @click="changeApprovalStatus(0)" style="width: 18px;margin-top: -6px;" v-model="approval_status_inactive" id="checked-2">
                                    <span style="margin-top: 5px;font-size: 15px;">No</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span class="text-black d-block mb-1" style="font-size: 15px;"> Company Preference </span>
                                
                                <div class="d-inline-flex mt-2">
                                    <input type="checkbox" class="mr-2" @click="changePreferenceStatus(1)" style="width: 18px;margin-top: -6px;" v-model="apply_preference_status_1" id="checked-1">
                                    <span style="margin-top: -3px;font-size: 15px;" class="mr-3">CRM</span>
                                    <input type="checkbox" class="mr-2" @click="changePreferenceStatus(2)" style="width: 18px;margin-top: -6px;" v-model="apply_preference_status_2" id="checked-2">
                                    <span style="margin-top: -3px;font-size: 15px;margin-right: 15px;">Apply Portal</span>
                                    <input type="checkbox" class="mr-2" @click="changePreferenceStatus(3)" style="width: 18px;margin-top: -6px;" v-model="apply_preference_status_3" id="checked-3">
                                    <span style="margin-top: -3px;font-size: 15px;">Both</span>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div id="table-wrapper">
                                    <div id="table-scroll" class="scroll_bar">
                                        <table class="table table-bordered list_table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">SL</th>
                                                    <th>Name</th>
                                                    <th class="text-center">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-center">
                                                        1
                                                    </td>
                                                    <td>
                                                        Overall Setup
                                                    </td>
                                                    <td class="text-center">
                                                        {{ setup_statuses ? setup_statuses.overall_setup_status ? 'Yes' : 'No' : '' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">
                                                        2
                                                    </td>
                                                    <td>
                                                        Apply Preference
                                                    </td>
                                                    <td class="text-center">
                                                        {{ setup_statuses ? setup_statuses.apply_preference_setup_status ? 'Yes' : 'No' : '' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">
                                                        3
                                                    </td>
                                                    <td>
                                                        Office Setup
                                                    </td>
                                                    <td class="text-center">
                                                        {{ setup_statuses ? setup_statuses.office_setup_status ? 'Yes' : 'No' : '' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">
                                                        4
                                                    </td>
                                                    <td>
                                                        User Setup
                                                    </td>
                                                    <td class="text-center">
                                                        {{ setup_statuses ? setup_statuses.user_setup_status ? 'Yes' : 'No' : '' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">
                                                        5
                                                    </td>
                                                    <td>
                                                        Market Country
                                                    </td>
                                                    <td class="text-center">
                                                        {{ setup_statuses ? setup_statuses.market_country_setup_status ? 'Yes' : 'No' : '' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">
                                                        6
                                                    </td>
                                                    <td>
                                                        Institute Setup
                                                    </td>
                                                    <td class="text-center">
                                                        {{ setup_statuses ? setup_statuses.institute_setup_status ? 'Yes' : 'No' : '' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">
                                                        6
                                                    </td>
                                                    <td>
                                                        Institute Group Setup
                                                    </td>
                                                    <td class="text-center">
                                                        {{ setup_statuses ? setup_statuses.institute_group_setup_status ? 'Yes' : 'No' : '' }}
                                                    </td>
                                                </tr>

                                                <tr v-if="!setup_statuses">
                                                    <td colspan="3" class="text-center text-danger">
                                                        No Institute available.
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mt-5">
                                <div class="row">
                                    <div class="col-md-6">
                                        <span class="text-black d-block mb-1" style="font-size: 15px; font-weight: bold;"> Roles List </span>
                                    </div>
                                    <div class="col-md-6 text-right" style="align-self: flex-end;">
                                        <button type="button" @click="visible_modal()" class="btn btn-rounded submit_button">Add New</button>
                                    </div>
                                </div>
                               
                                <div id="table-wrapper" class="mt-2">
                                    <div id="table-scroll" class="scroll_bar">
                                        <table class="table table-bordered list_table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">SL</th>
                                                    <th>Role Name</th>
                                                    <th style="text-align: center;">Status</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(item, i) in roles_data" :key="i">
                                                    <td class="text-center">{{i+1}}</td>
                                                    <td>{{item.name}}</td>
                                                    <td class="text-center">
                                                        <!-- @if(in_array($row->id, $company_roles)) {{ 'checked' }} @endif data-id="{{ $row->id }}" -->
                                                        <input type="checkbox" :checked="item.checked" @change="change_role_status(item.id)">
                                                        <span>
                                                            {{item.checked == true ? 'Yes' : 'No'}}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="dropdown action_dropdown vanish_btn tooltips" title="More" style="margin-top: -3px;">
                                                            <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
                                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

                                                            <a href="javascript:void();" @click="editRole(item, 'edit')" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

                                                            <a href="javascript:void();" @click="editRole(item, 'view')" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>View</a> 
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div> 
                            </div>

                            <!-- <div class="col-md-12 mt-2">
                                <div class="v_offc_switch">
                                    <div
                                        class="pretty p-switch p-fill"
                                    >
                                        <input
                                        type="checkbox"
                                        id="checkbox_walk_in"
                                        class="walk-in-status"
                                        v-model="white_labling" @click="changeWhiteLabling(white_labling)"
                                        />
                                        <div class="state p-success">
                                        <label for="">&nbsp;</label>
                                        </div>
                                    </div>
                                    <small
                                        class="pretty p-default p-curve"
                                        style="font-size: 12px !important"
                                    >
                                    </small>
                                </div>
                                <label
                                    style="margin-left: 37px; margin-top: -16px; display: block;"
                                >
                                    Has Whitelabling
                                </label>
                            </div> -->
                            <!-- <div class="row mt-2"  style="background-color: none !important;"> -->
                                <div class="col-12 mt-3">
                                    <div style="background-color: #dedbf1;" class="p-3">
                                        <div>
                                            <div class="v_offc_switch">
                                                <div
                                                    class="pretty p-switch p-fill"
                                                >
                                                    <input
                                                    type="checkbox"
                                                    id="checkbox_walk_in"
                                                    class="walk-in-status"
                                                    v-model="white_labling" @click="changeWhiteLabling(white_labling)"
                                                    />
                                                    <div class="state p-success">
                                                    <label for="">&nbsp;</label>
                                                    </div>
                                                </div>
                                                <small
                                                    class="pretty p-default p-curve"
                                                    style="font-size: 12px !important"
                                                >
                                                </small>
                                            </div>
                                            <label
                                                style="margin-left: 37px; margin-top: -16px; display: block;"
                                            >
                                                Has Whitelabling
                                            </label>
                                        </div>
                                        <div class="card card-height mt-3 mb-0" v-if="white_labling">
                                            <div class="row">
                                                <div class="col-12 form-group">
                                                    <label for="remarks">Q Form URL</label>
                                                    <input v-model="form.q_form_url" class="form-control" placeholder="Q Form URL"/>
                                                </div>
                                                <div class="col-12 form-group">
                                                    <label for="remarks">Subagent Portal Url</label>
                                                    <input v-model="form.subagent_portal_url" class="form-control" placeholder="Subagent Portal URL"/>
                                                </div>
                                                <div class="col-12 form-group">
                                                    <label for="remarks">Student Portal URL</label>
                                                    <input v-model="form.student_portal_url" class="form-control" placeholder="Student Portal URL"/>
                                                </div>
                                                <div class="col-12 form-group">
                                                    <label for="remarks">Student Event Registration URL</label>
                                                    <input v-model="form.student_event_reg_url" class="form-control" placeholder="Student Event Registration URL"/>
                                                </div>
                                                <div class="col-12 form-group">
                                                    <label for="remarks">Event Delegate Portal URL</label>
                                                    <input v-model="form.event_delegate_url" class="form-control" placeholder="Event Delegate Portal URL"/>
                                                </div>
                                                
                                            </div>
                                        </div>
                                        <div class="text-right" v-if="white_labling">
                                            <!-- <button @click="closeModal" type="button" class="btn btn-secondary btn-xs mr-2">
                                                Close
                                            </button> -->
                                            <button type="button" @click="storeWhiteLabling" class="btn submit_button btn-xs mt-3">Save</button>
                                        </div>
                                    </div>
                                </div>
                                
                            <!-- </div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <add-roles 
            v-if="modal_view" 
            :base_url="base_url"
            :api_token="api_token" 
            :company_id="company_id"
            :roleId="role_id"
            :status="modal_status"
            @modalClose="visible_modal"
            @getCompanyRoles="getCompanyRoles"
        />

        
    </section>
</template>

<script>
import Swal from 'sweetalert2';
import AddRoles from '../ModalComponents/AddRoles.vue';

export default {
    props: ['base_url', 'api_token', 'company_id'],
    components:{
        AddRoles
    },
    data(){
        return{
            visible_role:true,
            modal_view: false,
            setup_statuses: null,
            approval_status: null,
            approval_status_inactive: null,
            apply_preference_status_1: null,
            apply_preference_status_2: null,
            apply_preference_status_3: null,
            company_data: null,
            roles_data:null,
            role_id:null,
            modal_status: null,
            white_labling: 0,
            white_labling_status: null,
            form: {
                q_form_url: null,
                subagent_portal_url: null,
                student_portal_url: null,
                student_event_reg_url:null,
                event_delegate_url:null
            },
        }
    },
    created(){
        this.setup_urls()
		this.ajax_headers_setup()
    },
    mounted(){
        this.getCompanyInitStatuses()
        this.getCompanyRoles()
    },
    methods:{
        visible_modal(){ 
            this.role_id = null
            this.modal_view = !this.modal_view
        },
        getCompanyInitStatuses(){

            var ref=this;
            ref.wait_me('.settings')
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/company_initial_setup_statuses');
            var qstr = {
                company_id: ref.company_id
            }
            jq.get(url, qstr, function(res){
                ref.setup_statuses = res.data.setup_statuses;
                
                if (res.data.company && res.data.company.approval_status == 'Approved') {
                    ref.approval_status = 'Approved'
                    
                }else if(res.data.company && res.data.company.approval_status == 'Declined'){
                    
                    ref.approval_status_inactive = 'Declined'
                }else{
                    ref.approval_status = null
                    ref.approval_status_inactive = null
                }

                ref.company_data = res.data.company
                ref.white_labling = res.data.company.has_white_labelling;

                ref.form.q_form_url = ref.cn(res, 'data.company.white_labling.q_form_url', '');
                ref.form.subagent_portal_url = ref.cn(res, 'data.company.white_labling.subagent_portal_url', '');
                ref.form.student_portal_url = ref.cn(res, 'data.company.white_labling.student_portal_url', ''); 
                ref.form.student_event_reg_url = ref.cn(res, 'data.company.white_labling.student_event_reg_url', ''); 
                ref.form.event_delegate_url = ref.cn(res, 'data.company.white_labling.event_delegate_url', ''); 

                ref.cn(ref.company_data,'apply_preference_status',null) == 1 ?  ref.apply_preference_status_1 = 1 :
                ref.cn(ref.company_data,'apply_preference_status',null) == 2 ?  ref.apply_preference_status_2 = 2 :
                ref.cn(ref.company_data,'apply_preference_status',null) == 3 ?  ref.apply_preference_status_3 = 3 : null

                // ref.apply_preference_status = res.data.company.apply_preference_status

                ref.wait_me('.settings', 'hide')
            }).fail(function(err){
                ref.wait_me('.settings', 'hide')
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        storeWhiteLabling(){
            let ref=this;
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/store_company_white_labling');
            var qstr = {
                company_id: this.company_data.id,
                q_form_url: this.form.q_form_url,
                subagent_portal_url: this.form.subagent_portal_url,
                student_url: this.form.student_portal_url,
                student_event_reg_url: this.form.student_event_reg_url,
                event_delegate_url: this.form.event_delegate_url 
            }

            jq.post(url, qstr, function(res){
                // ref.getCompanyInitStatuses();
                // ref.white_labling = ref.white_labling_status
                ref.alert(res.msg);
                // ref.wait_me('.settings', 'hide')
            }).fail(function(err){
                // ref.wait_me('.settings', 'hide')
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        changeWhiteLabling(val){
            if(val == 1){
                this.white_labling_status = 0;
            }else{
                this.white_labling_status = 1;
            }

            // alert(this.white_labling_status);
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
                },
                buttonsStyling: false
            })

            let ref=this;

            let data = null;

            swalWithBootstrapButtons.fire({
                title: 'Are you sure to change?',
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

                    // alert(this.white_labling_status+'---'+this.company_id);
                    // ref.wait_me('.settings')
                    var jq=ref.jq();
                    var url=ref.apiUrl('api/v1/admin/ajax/change_company_white_labling');
                    var qstr = {
                        company_id: ref.company_id,
                        labling_status: ref.white_labling_status
                    }

                    jq.get(url, qstr, function(res){
                        // ref.getCompanyInitStatuses();
                        ref.white_labling = ref.white_labling_status
                        ref.alert(res.msg);
                        // ref.wait_me('.settings', 'hide')
                    }).fail(function(err){
                        // ref.wait_me('.settings', 'hide')
                        ref.alert(ref.err_msg(err), 'error');
                    });
                }else if(result.isDismissed){
                    
                    ref.white_labling = val
                    console.log(ref.white_labling);
                }
            })
        },
        changeApprovalStatus(val){
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
                },
                buttonsStyling: false
            })

            let ref=this;

            let data = null;

            if (val == 1) {
                data = 'approved';
            }else{
                data = 'disapproved'
            }

            swalWithBootstrapButtons.fire({
                title: 'Are you sure to '+data+'?',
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
                    // ref.wait_me('.settings')
                    var jq=ref.jq();
                    var url=ref.apiUrl('api/v1/admin/ajax/change_company_approval_status');
                    var qstr = {
                        company_id: ref.company_id,
                        approval_status: val
                    }
                    jq.get(url, qstr, function(res){
                        ref.getCompanyInitStatuses();
                        ref.alert(res.msg);
                        // ref.wait_me('.settings', 'hide')
                    }).fail(function(err){
                        // ref.wait_me('.settings', 'hide')
                        ref.alert(ref.err_msg(err), 'error');
                    });
                }else if(result.isDismissed){
                    if (val == 1) {
                        ref.approval_status = null
                    }else{
                        ref.approval_status_inactive = null
                    }
                }
            })
            
        },
        changePreferenceStatus(val){
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
                },
                buttonsStyling: false
            })

            let ref=this;

            let data = null;

            if (val == 1) {
                data = 'approved';
            }else{
                data = 'disapproved'
            }

            swalWithBootstrapButtons.fire({
                title: 'Are you sure to change?',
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
                    // ref.wait_me('.settings')
                    var jq=ref.jq();
                    var url=ref.apiUrl('api/v1/admin/ajax/change_company_preference_status');
                    var qstr = {
                        company_id: ref.company_id,
                        apply_preference_status: val
                    }
                    jq.post(url, qstr, function(res){
                        ref.getCompanyInitStatuses();
                        ref.alert(res.msg);
                        // ref.wait_me('.settings', 'hide')
                    }).fail(function(err){
                        // ref.wait_me('.settings', 'hide')
                        ref.alert(ref.err_msg(err), 'error');
                    });
                }else if(result.isDismissed){
                    if (val == 1) {
                        ref.apply_preference_status_1 = ref.cn(ref.company_data,'apply_preference_status',null) == 1 ? 1 : null;
                    }

                    if(val == 2){
                        ref.apply_preference_status_2 = ref.cn(ref.company_data,'apply_preference_status',null) == 2 ? 2 : null;
                    }

                    if(val == 3){
                        ref.apply_preference_status_3 = ref.cn(ref.company_data,'apply_preference_status',null) == 3 ? 3 : null;
                    }
                }
            })
        },

        getCompanyRoles(){
            var ref=this; 
            var jq=ref.jq();
            ref.wait_me('.wait-me')
            var url=ref.apiUrl('api/v1/admin/ajax/get_company_role_list'); 
            var qstr = {
                company_id: ref.company_id
            }
            jq.get(url, qstr,function(res){   
                // console.log(res.data.roles_data); 
                
                var company_roles = res.data.company_roles
                ref.roles_data = res.data.roles  
                if(ref.roles_data.length){
                    ref.roles_data = ref.roles_data.map(item => {
                        if(company_roles.includes(item.id)) item.checked = true;
                        else item.checked = false;
                        return item;
                    })
                }
                ref.wait_me('.wait-me', 'hide')
            }).fail(function(err){ 
                ref.wait_me('.wait-me', 'hide')
            });
        },
        viewRole(){

        },
        editRole(role, status){
            var ref = this
            ref.role_id = role.id
            ref.modal_status = status
            this.modal_view = !this.modal_view
        },
        change_role_status(id){
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
                },
                buttonsStyling: false
            })

            let ref=this;

            swalWithBootstrapButtons.fire({
                title: 'Are you sure to change?',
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
                    // ref.wait_me('.settings')
                    var jq=ref.jq();
                    var url=ref.apiUrl('api/v1/admin/ajax/change_agent_role_status');
                    var qstr = {
                        role_id: id,
                        company_id: ref.company_id,
                    }
                    jq.post(url, qstr, function(res){
                        ref.getCompanyRoles();
                        ref.alert(res.msg);
                    }).fail(function(err){
                        ref.alert(ref.err_msg(err), 'error');
                    });
                }else if(result.isDismissed){
                    ref.roles_data = [];
                    ref.getCompanyRoles();
                }
            })
        }
    }
}
</script>

<style>
    .v_offc_switch .pretty.p-switch.p-fill input:checked~.state.p-success:before {
        background-color: #2e1153!important;
    }
    .v_offc_switch .pretty.p-switch input:checked~.state.p-success:before{
      border-color: #2e1153!important;;
    }
</style>