<template>
    <section>
        <div class="destination">
            <div class="card">
                <div class="row mb-3">
                    <div class="col-md-7">
                        <!-- <div class="content_header">
                            <div class="left">
                            <i class="fa fa-flag" aria-hidden="true" style="padding: 7px 8px;"></i>
                            </div>
                            <div class="right">
                            <span class="main_title">Destination List</span>
                            </div>
                        </div> -->
                    </div>
                    <div class="col-md-5">
                        <div style="display: flex; justify-content: flex-end;">
                            <button type="button" @click="visible_modal()" class="btn pull-right submit_button ml-3">
                                Add New
                            </button>
                            <!-- <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span> -->
                        </div>
                    </div>
                </div>
                <div id="table-wrapper">
                    <div id="table-scroll" class="scroll_bar">
                        <table class="table table-bordered list_table">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th>Country</th>
                                    <th class="text-center">University</th>
                                    <th class="text-center">College</th>
                                    <th class="text-center">Pathway</th>
                                    <!-- <th>SAMS Apply</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row, index) in mkc" :key="index">
                                    <td class="text-center">{{index+1}}</td>
                                    <td>
                                        <div class="img_and_content_flex_box">
                                            <div class="left">
                                                <img class="rounded-circle img-fluid tooltips" :src="'/assets/img/flags/1x1/'+row.iso_3166_2.toLowerCase()+'.svg'" :title="row.name"></img>
                                                <!-- <img src=".svg" class="img-fluid"> -->
                                            </div>
                                            <div class="right">
                                                {{row.name}}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        {{result['uni'][row.id]}}
                                    </td>
                                    <td class="text-center">
                                        {{result['college'][row.id]}}
                                    </td>
                                    <td class="text-center">
                                        {{result['pathway'][row.id]}}
                                    </td>
                                    <!-- <td></td> -->
                                </tr>
                            </tbody>
                        </table>
                        <!-- <div class="alert mb-1 no_info_radius" role="alert">
                            <span>No Destination available.</span>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
        <add-destination 
            v-if="modal_view" 
            :base_url="base_url"
            :api_token="api_token" 
            :company_id="company_id"
            @modalClose="visible_modal"
        />
    </section>
</template>

<script>
import AddDestination from '../ModalComponents/AddDestination.vue';
export default {
    props: ['base_url', 'api_token', 'company_id'],
    components:{
        AddDestination
    },
    data(){
        return{
            modal_view: false,
            mkc: null,
			result: null,
        }
    },
    created(){
		this.setup_urls()
		this.ajax_headers_setup()
	},
    mounted(){
        this.fetch_destinations()
    },
    methods:{
        visible_modal(){
            this.modal_view = !this.modal_view
        },
        fetch_destinations(val){
            var ref=this;
            ref.wait_me('.destination')
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_destination');
            var qstr = {
                company_id: ref.company_id
            }
            jq.get(url, qstr, function(res){
                ref.mkc = res.data.mkc
                ref.result = res.data.result
                ref.wait_me('.destination', 'hide')
            }).fail(function(err){
                ref.wait_me('.destination', 'hide')
                ref.alert(ref.err_msg(err), 'error');
            });
        },
    }
}
</script>

<style>

</style>