<template>
    <section>
        <div class="card">
            <div class="title_radius" style="border-radius: .45rem;">
                COMMS
                <div @click="modal_show = !modal_show" class="dropdown action_dropdown tooltips tab_add_btn" title="Add New" style="position: absolute; top: 6px; right: 10px;">
                    <i class="fa fa-plus dropdown-toggle" type="button" style="padding: 4px 5px; border: 1px solid;"></i>
                </div>
            </div>
            <div class="radius_content scroll_bar">
                <div class="single_radius_item" v-for="(row, index) in comms" :key="index">
                    <div class="left">
                        <!-- <strong v-if="row.company">{{row.company.name}}</strong> -->
                        <strong v-if="row.added_by_data">{{row.added_by_data.name}}</strong>
                        
                        &bull;
                        <small style="color: rgb(134, 142, 150); font-size: 12px !important;">{{dDate(row.created_at)}} &bull; {{dTime(row.created_at)}}</small>
                        <br>
                        <span>{{row.remarks}}</span>
                        <br>

                       <!--  <span style="color: #868e96;">Purpose : {{row.purpose.name}} </span> -->
                        
                        <!-- <span v-if="row.purpose" class="label_badge_radius tooltips" title="Incoming" style="background: #e7f3ea; color: #0ba52e;">
                            {{row.purpose.name}}
                        </span> -->
                        <!-- <br> -->
                        <!-- <span style="color: #868e96;">  Channel : {{row.channel.name}}</span> -->

                        <span class="label_badge_radius">{{ row.purpose.name }}</span>
                        <span class="mx-1" v-if="row.channel">&bull;</span>
                        <span v-if="row.channel" class="label_badge_radius tooltips" title="Incoming" style="background: #e7f3ea; color: #0ba52e;">
                            {{row.channel.name}}
                        </span>
                        
                    </div>
                    <div class="right">
                        <div @click="editComms(row.id)" class="dropdown action_dropdown vanish_btn tooltips" title="Edit" style="float: right; margin-top: -3px;">
                            <i class="fa fa-pencil dropdown-toggle" type="button" style="padding: 4px 5px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <add-comms 
            v-if="modal_show"
            :api_token="api_token"
            :base_url="base_url"
            :company_id="company_id"
            :comms_id="comms_id"
            @modalClose="closeModal"
            @fetchComms="fetch_comms"
        />
    </section>
</template>

<script>
import AddComms from '../ModalComponents/AddComms.vue'
export default {
    props: ['base_url', 'api_token', 'company_id'],
    components:{
        AddComms
    },
    data(){
        return{
            modal_show: false,
            comms: null,
            comms_id: null
        }
    },
    created(){
		this.setup_urls()
		this.ajax_headers_setup()
    },
	mounted(){
        this.fetch_comms();
    },
    methods:{
        fetch_comms: function(){
            var ref=this;
            var jq=ref.jq();

            var url=ref.apiUrl('api/v1/admin/ajax/fetch_comms_data');
            var qstr = {
                company_id: this.company_id
            }
            jq.get(url, qstr, function(res){
                ref.comms = res.data.comms
                // console.log('company_details',ref.company_details);

            }).fail(function(err){

                ref.alert(ref.err_msg(err), 'error');

            });
        },
        closeModal(){
            var ref = this
            ref.comms_id = null
            ref.modal_show = false
        },
        editComms(id){
            var ref = this
            ref.comms_id = id
            ref.modal_show = true 
        }
    }
}
</script>

<style>

</style>