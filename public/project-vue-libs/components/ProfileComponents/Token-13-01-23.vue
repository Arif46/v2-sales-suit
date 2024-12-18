<template>
    <section>
        <div>
            <div class="token">
                <div class="card">
                    <div class="row mb-3">
                        <div class="col-md-7">
                        <div class="content_header">
                            <div class="left">
                            <i class="fa fa-life-ring" aria-hidden="true" style="padding: 7px 8px;"></i>
                            </div>
                            <div class="right">
                            <span class="main_title">Support Token List</span>
                            </div>
                        </div>
                        </div>
                        <div class="col-md-5">
                            <!-- <div style="display: flex; justify-content: flex-end;">
                                <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
                            </div> -->
                        </div>
                        <div class="col-md-12 mt-3">
                        <div class="panel-body">
                            <ul class="nav nav-tabs custom_boots_tab" role="tablist">
                                <li class="nav-item">
                                    <a href="javascript:void()" @click="view_token(1)" role="tab" data-toggle="tab"
                                    class="nav-link active"> Open Token </a>
                                </li>
                                <!-- <li class="nav-item">
                                    <a href="javascript:void()" @click="view_token(2)" role="tab" data-toggle="tab"
                                    class="nav-link"> Completed Token </a>
                                </li> -->
                            </ul>
                            <div class="tab-content py-3">
                                <div v-if="table_index == 1">
                                    <table class="table table-bordered list_table">
                                        <thead>
                                            <tr>
                                                <th class="text-center">SL</th>
                                                <th style="width: 65% !important;" class="text-center">Token Ref.</th>
                                                <th class="text-center">Status</th> 
                                                <!-- <th class="text-center">Action</th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row, index) in open_token" :key="index">
                                                <td class="text-center">
                                                    {{index+1}}
                                                </td>
                                                <td class="text-left">
                                                    <span class="label_badge_radius" style="background: #faebd7; color: #bf006f;">
                                                        #{{row.ticket_number}}
                                                    </span>
                                                    <br>
                                                    {{row.description.slice(0, 100)+'...'}}
                                                </td>
                                                <td class="text-center">
                                                    <span v-if="row.status == 'open'" class="label_badge_radius" style="background: #faebd7; color: #bf006f;">Open</span>
                                                    <span v-if="row.status == 'assigned'" class="label_badge_radius" style="background: #fdf9c5; color: #dbb232;">Assigned</span>
                                                    <span v-if="row.status == 'in_process'" class="label_badge_radius" style="background: #fde8bf; color: #d77e34;">Working</span>
                                                    <!-- <span class="label_badge_radius" style="background: #d7e9c8; color: #17a546;">Fixed</span> -->
                                                </td>
                                                <!-- <td class="text-center">
                                                    <div @click="tokenDetails(row.id)" class="dropdown action_dropdown tooltips" title="View">
                                                        <i class="fa fa-search dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 7px;"></i>
                                                    </div>
                                                </td> -->
                                            </tr>
                                        </tbody>
                                    </table>
                                    <!-- <div class="alert mb-1 no_info_radius" role="alert">
                                        <span>No Active Token available.</span>
                                    </div> -->
                                </div>
                                <!-- <div v-if="table_index == 2"> -->
                                    <!-- <table class="table table-bordered list_table">
                                        <thead>
                                            <tr>
                                                <th class="text-center">SL</th>
                                                <th class="text-center">Token Ref.</th>
                                                <th class="text-center">Status</th> 
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row, index) in complete_token" :key="index">
                                                <td class="text-center">
                                                    {{index+1}}
                                                </td>
                                                <td class="text-center">
                                                    {{row.ticket_number}}
                                                </td>
                                                <td class="text-center">
                                                    <span v-if="row.status == 'fixed'" class="label_badge_radius" style="background: #d7e9c8; color: #17a546;">Fixed</span>
                                                    <span v-if="row.status == 'close'" class="label_badge_radius" style="background: #d7e9c8; color: #17a546;">Closed</span>
                                                </td>
                                                <td class="text-center">
                                                    <div @click="tokenDetails(row.id)" class="dropdown action_dropdown tooltips" title="View">
                                                        <i class="fa fa-search dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 7px;"></i>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table> -->
                                    <!-- <div class="alert mb-1 no_info_radius" role="alert">
                                        <span>No Archive Token available.</span>
                                    </div> -->
                                <!-- </div> -->
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <token-details 
            v-if="modal_show"
            :base_url="base_url"
            :api_token="api_token"
            :token_id="token_id"
            @modalClose="closeModal"
        />
    </section>
</template>

<script>
import TokenDetails from '../ModalComponents/TokenDetails.vue'
export default {
    props: ['base_url', 'api_token', 'company_id'],
    components:{
        TokenDetails
    },
    data(){
        return{
            modal_show: false,
            table_index: 1,
            token_id: null,
            open_token: null,
            complete_token: null,
        }
    },
    created(){
        this.setup_urls()
		this.ajax_headers_setup()
    },
    mounted(){
        this.getToken()
    },
    methods: {
        view_token(val) {
            this.table_index = val
        },
        closeModal(){
            var ref = this
            ref.modal_show = false
        },
        tokenDetails(id){
            var ref = this
            ref.token_id = id
            ref.modal_show = true
        },
        getToken(){
            var ref=this;
            ref.wait_me('.token')
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_token');
            var qstr = {
                company_id: ref.company_id
            }
            jq.get(url, qstr, function(res){
                ref.open_token = res.data.open_token
                ref.complete_token = res.data.complete_token
                // ref.alert(res.msg)
                ref.wait_me('.token', 'hide')
            }).fail(function(err){
                ref.wait_me('.token', 'hide')
                ref.alert(ref.err_msg(err), 'error');
            });
        }
    }
}
</script>

<style>

</style>