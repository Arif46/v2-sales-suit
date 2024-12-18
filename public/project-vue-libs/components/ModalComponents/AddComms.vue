<template>
    <section>
        <div class="modal fade bd-example-modal-lg show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modalCenterTitle">
                            <template v-if="comms.id != null">
                                Update Comms
                            </template>
                            <template v-else>
                                Create New Comms
                            </template>
                            <span class="color-red">*</span>
                        </h6>
                        <i class="fa fa-times hand fa-lg text-secondary" title="Close" @click="closeModal"></i>
                    </div>
                    <div class="modal-body comms">
                        <div class="card card-height">
                            <div class="row">
                                <div class="col-4 form-group">
                                    <label for="channel">Channel <span class="text-red">*</span></label>
                                    <treeselect v-model="comms.channel_id" placeholder="Select Channel" :options="channels" />
                                </div>
                                <div class="col-4 form-group">
                                    <label for="type">Type <span class="text-red">*</span></label>
                                    <treeselect v-model="comms.type" placeholder="Choose Type" :options="types" />
                                </div>
                                <div class="col-4 form-group">
                                    <label for="purpose">Purpose <span class="text-red">*</span></label>
                                    <treeselect v-model="comms.purpose_id" placeholder="Select Purpose" :options="purposes" />
                                </div>
                                <div class="col-12 form-group">
                                    <label for="remarks">Remarks <span class="text-red">*</span></label>
                                    <textarea v-model="comms.remarks" class="form-control" placeholder="Write Remarks" cols="10" rows="5"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button @click="closeModal" type="button" class="btn btn-secondary btn-xs mr-2">
                                Close
                            </button>
                            <button type="button" @click="store_comms" class="btn btn-primary btn-xs">Submit</button>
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

export default {
    props: ['base_url', 'api_token', 'company_id', 'comms_id'],
    components:{
        Treeselect
    },
    data(){
        return{
            channels: [],
            purposes: [],
            types: [
                {
                    id: 'Incoming',
                    label: 'Incoming'
                },
                {
                    id: 'Outgoing',
                    label: 'Outgoing'
                }
            ],
            comms: {
                id: null,
                channel_id: null,
                purpose_id: null,
                company_id: this.company_id,
                type: null,
                remarks: ""
            }

        }
    },
    created(){
		this.setup_urls()
		this.ajax_headers_setup()
	},
	mounted(){
	   this.fetch_init_data();
    },
    methods:{
        fetch_init_data(){
            var ref=this;
            var jq=ref.jq();
            ref.wait_me('.comms')
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_comms_init_data');
            var qstr = {
                comms_id: ref.comms_id
            }
            jq.get(url, qstr, function(res){
                ref.channels = res.data.channels
                ref.purposes = res.data.purposes
                if (res.data.company_comms != null) {
                    ref.comms = res.data.company_comms
                }
                ref.wait_me('.comms', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.comms', 'hide')
            });
        },
        store_comms(){
            var ref=this;
            var jq=ref.jq();
            ref.wait_me('.comms')
            var url=ref.apiUrl('api/v1/admin/ajax/create_or_update_company_comms');

            jq.post(url, ref.comms, function(res){
                ref.alert(res.msg);
                ref.$emit('fetchComms', true)
                ref.$emit('modalClose', true)
                ref.wait_me('.comms', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.comms', 'hide')
            });
        },
        closeModal(){
            var ref = this
            ref.comms.id = null
            ref.$emit('modalClose', true)
        },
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
    .remove-input-data{
        position: absolute;
        top: 11px;
        right: 25px;
        color: #8e9fa7;
    }
    .btn.btn-secondary{
        padding: 3px 10px !important;
    }
    .btn.btn-primary{
        padding: 3px 10px !important;
    }
    .card{
        margin-bottom: 17px !important;
    }
    .fa-times{
        font-size: 20px !important;
        color: #cbc2c2 !important;
    }
</style>