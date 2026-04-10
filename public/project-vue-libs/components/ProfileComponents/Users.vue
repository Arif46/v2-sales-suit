<template>
    <section>
        <div id="tabs-1" class="tab_content_visible tab_single_data com-office-tab">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="row">
                            <div class="col-md-12">
                                <!-- <div class="content_header">
                                    <div class="left">
                                        <i class="fa fa-user" aria-hidden="true" style="padding: 7px 9px;"></i>
                                    </div>
                                    <div class="right">
                                        <span class="main_title">User List</span>
                                    </div>
                                </div> -->

                                <span class="badge counter_item">
                                    User Limit
                                    
                                    <span class="badge ml-1" v-if="companyCurPkg == 'Trial'">-</span>
                                    <span class="badge ml-1" v-else>{{ cn(user_limit, 'num_of_user', '-') }}</span>
                                </span>
                                <span class="badge counter_item" style="cursor:pointer;" @click="getUsers('active')">
                                    Active User
                                    <span class="badge ml-1" v-if="active_user">{{ active_user }}</span>
                                    <span class="badge ml-1" v-if="!active_user">-</span>
                                </span>
                                <span class="badge counter_item" style="cursor:pointer;" @click="getUsers('inactive')">
                                    InActive User
                                    <span class="badge ml-1" v-if="inactive_user">{{ inactive_user }}</span>
                                    <span class="badge ml-1" v-if="!inactive_user">-</span>
                                </span>
                                <span class="badge counter_item" style="cursor:pointer;" @click="getUsers('all')">
                                    Total User
                                    <span class="badge ml-1" v-if="total_user">{{ total_user }}</span>
                                    <span class="badge ml-1" v-if="!total_user">-</span>
                                </span>
                            </div>
                            <!-- <div class="col-md-5" v-if="table_show">
                                <div style="display: flex; justify-content: flex-end;" @click="table_show = !table_show">
                                    <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> 
                                        <i class="fa fa-minus"></i> 
                                    </span>
                                    <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
                                </div>
                            </div> -->
                        </div>

                        <div class="row mt-2 mb-4" v-if="offices && offices.length">
                            <div class="col-md-12">
                                <div class="office_counter">
                                    <ul>
                                        <li v-for="(office, office_index) in offices" :key="office_index">
                                            {{ office.name }}: <strong>{{ cn(office,'related_agents','-')  }}</strong>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        
                        <div>
                            <div id="table-wrapper">
                                <div id="table-scroll" class="scroll_bar">
                                    <table class="table table-bordered list_table user-tab">
                                        <thead>
                                            <tr>
                                                <th class="text-center">SL</th>
                                                <th>Name</th>
                                                <th>Role</th>
                                                <!-- <th>Created By</th> -->
                                                <th>Office</th>
                                                <th class="text-center">Status</th>
                                                <th>Last Login</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row, index) in agents" :key="index">
                                                <td class="text-center">{{index+1}}</td>
                                                <td>
                                                    <strong class="text_bold">{{row.name}}</strong>
                                                    <i v-if="row.primary == 1" class="fa fa-shield tooltips" title="Super Admin" style="top: 1px;position: relative;margin-left: 3px;"></i>
                                                    <span v-if="row.email">
                                                        <br>
                                                        {{row.email}}
                                                    </span>
                                                    <span v-if="row.agent_info && row.agent_info.office" style="text-transform: capitalize; font-size: 12px; color: #868e96;">
                                                        <br>
                                                        {{row.agent_info.office.name}}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span v-if="row.agent_role && row.agent_role.related_role">{{row.agent_role.related_role.name}}</span>
                                                </td>
                                                <td>
                                                    <ul class="office_ul" v-for="(office_item, office_index) in row.agent_office" :key="office_index">
                                                        <li v-if="office_item && office_item.office">
                                                            {{++office_index}}. {{ office_item.office.name }}
                                                        </li>
                                                    </ul>

                                                    <!-- <div v-for="(office_item, office_index) in row.agent_office" :key="office_index">
                                                        <span class="d-block badge badge-secondary badge-sm mb-1" v-if="office_item && office_item.office">{{ office_item.office.name }}</span>
                                                    </div>

                                                    <span v-if="row.agent_office.length == 0">N/A</span> -->
                                                    <!-- {{dDate(row.created_at)}}, {{dTime(row.created_at)}} -->
                                                </td>
                                                <td class="text-center">
                                                    <span v-if="row.status == 1" class="label_badge_radius" style="background: #e7f3ea !important; color: #0ba52e;">
                                                        Active
                                                    </span>
                                                    <span v-else class="label_badge_radius" style="background: red !important; color: #fff">
                                                        Inactive
                                                    </span>
                                                </td>
                                                <td>
                                                    <span v-if="row.last_login_datetime">
                                                        {{dDate(row.last_login_datetime.start_time)}}, {{dTime(row.last_login_datetime.start_time)}}
                                                    </span>
                                                    <span v-else>N/A</span>
                                                </td>
                                                <td>
                                                    <div class="dropdown action_dropdown vanish_btn tooltips" @click="visibleEditModal(row)">
                                                        <i class="fa fa-pencil dropdown-toggle" style="padding: 7px 8px !important;"></i>
                                                    </div>
                                                    <!-- <div class="dropdown action_dropdown vanish_btn tooltips ml-1" @click="deleteConfirmation(row)">
                                                        <i class="fa fa-trash dropdown-toggle" style="padding: 7px 8px !important;"></i>
                                                    </div> -->
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div v-if="agents && agents.length == 0" class="alert mb-1 no_info_radius" role="alert">
                                <span>No User available.</span>
                            </div>
                        </div>
                        <!-- <div class="alert mb-1 no_info_radius" role="alert">
                            <span>No User available.</span>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
        <user-edit
            v-if="modal_show"
            :api_token="api_token"
            :base_url="base_url"
            :company_id="company_id"
            :user="user"
            @modalClose="closeModal"
            @getUsers="getUsers"
        />
    </section>
</template>

<script>
import UserEdit from '../ModalComponents/UserEdit.vue'
import Swal from 'sweetalert2'
export default {
    props: ['base_url', 'api_token', 'company_id', 'companyCurPkg'],
    components:{
        UserEdit
    },
    data(){
        return{
            table_show: false,
            agents: [],
            offices: [],
            new_office_arry:[],
            user_limit: null,
			total_user: null,
			inactive_user: null,
			active_user: null,
            modal_show: false,
            user: null
        }
    },
    created(){
        this.setup_urls()
		this.ajax_headers_setup()
    },
    mounted(){
        this.getOffices()
        this.getUsers()
    },
    methods: {
        sortArrays(arrays) {
            if (this.agents.length > 0) {
                return _.orderBy(arrays, 'name', 'asc');
            }else{
                return [];
            }
        },
        getOffices(){
            var ref=this;
            ref.wait_me('.com-office-tab')
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_company_offices');
            var qstr = {
                company_id: ref.company_id
            }
            jq.get(url, qstr, function(res){

                ref.offices = res.data.offices
                // console.log(res.data.offices);
                // res.data.data

            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            }).always(function() {
                ref.wait_me('.com-office-tab', 'hide')
            });
        },
        getUsers(val){
            var ref=this;
            ref.wait_me('.user-tab')
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_agents');
            let user_type = 'active';
            if (val != undefined) {
                user_type = val;
            }
            
            var qstr = {
                company_id: ref.company_id,
                filter_type: user_type
            }
            jq.get(url, qstr, function(res){

                ref.agents = res.data.agents
                ref.user_limit = res.data.user_limit
                ref.total_user = res.data.total_user
                ref.inactive_user = res.data.inactive_user
                ref.active_user = res.data.active_user
                
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            }).always(function() {
                ref.wait_me('.user-tab', 'hide')
            });
        },
        visibleTable(row){
            var ref = this
            ref.getUsers(row)
            ref.agents = []
            ref.table_show = true
        },
        table_visibility(){
            var ref = this
            ref.getOffices();
            ref.table_show = !ref.table_show
        },
        visibleEditModal(user){
            console.log(user);
            var ref = this
            ref.user = user;
            ref.modal_show = true;
        },
        closeModal(){
            var ref = this
            ref.modal_show = false
        },
        deleteConfirmation: async function (row) {

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
                },
                buttonsStyling: false
            })

            swalWithBootstrapButtons.fire({
                title: 'Are you sure to delete User?',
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
                    this.delete_user(row)
                }
            })
        },
        delete_user(row){
            var ref=this;
            ref.wait_me('.user-tab')
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/delete_user');
            
            var qstr = {
                company_id: row.company_id,
                id: row.id
            }
            jq.post(url, qstr, function(res){
                window.location.reload();
                ref.alert(res.msg, 'success');
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            }).always(function() {
                ref.wait_me('.user-tab', 'hide')
            });
            
        }
    }
}
</script>

<style scoped>
    .tab-height{
        height: 550px;
        overflow-y: scroll;
        overflow-x: hidden;
    }
    /* .list_table tbody tr td {
        padding: 0px 5px 0px !important;
    } */
    .table td {
        height: auto;
    }
    /* .list_table thead tr th{
        padding: 2px;
    } */

    .counter_item {
        background: none !important;
        font-size: 13px !important;
        font-weight: 500;
        padding: 0.5rem 0.2rem !important;
        color: rgb(52, 52, 52) !important;
    }
    .counter_item .badge {
        background: rgb(46, 17, 83);
        font-weight: 300;
        font-size: 10px !important;
        border-radius: 5px;
        padding: 3px 6px !important;
        letter-spacing: 0.5px;
    }
    .office_counter{
        display: flex;
        flex-direction: row;
        background-color: #f5f4fd;
        justify-content: flex-start;
        align-items: center;
        padding: 10px;
        border-bottom: 2px solid #e8edef;
        border-top: 2px solid #e8edef;
        padding-bottom: 0; 
    }
    .office_counter ul{
        list-style: none;
/*         text-align: center; */
    }
    .office_counter ul li{
        justify-content: center;
        align-items: center;
        background: #fff;
        padding: 5px 10px;
        line-height: 1.4;
        border: solid 1px #d8e2e7;
        border-radius: 0.25rem;
        width: max-content;
        letter-spacing: 0.2px;
        margin: 0 10px 10px 0;
        display: inline-block;
        font-size: 12px;
    }
    .office_counter ul li strong{
        font-weight: 600;
    }
    /* .office_ul{
        list-style-type: decimal;
        margin-left: 10px;
    } */
</style>