<template>
    <section>
        <div class="modal fade bd-example-modal-lg show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modalCenterTitle">
                            <template>
                                Update User
                            </template>
                            <span class="color-red">*</span>
                        </h6>
                        <i class="fa fa-times hand fa-lg text-secondary" title="Close" @click="closeModal"></i>
                    </div>
                    <div class="modal-body comms">
                        <div class="card card-height">
                            <div class="row">
                                <div class="col-6 form-group">
                                    <span class="d-block">Name: <strong>{{user.name}}</strong></span>
                                    <span class="d-block">Email: <strong>{{user.email}}</strong></span>
                                    <!-- <span class="d-block">Office: <strong>{{cn(user,'agent_info.office.name','N/A')}}</strong></span> -->
                                    <span class="d-block">Role: <strong>{{cn(user,'agent_role.related_role.name','N/A')}}</strong></span>
                                    <span class="d-block">Status: <strong>{{user.status == 1 ? 'Active' : 'Inactive'}}</strong></span>
                                </div>

                                <div class="form-row col-md-6">
                                    <div class="col-12 form-group">
                                        <label for="type">Role<span class="text-red">*</span></label>
                                        <treeselect v-model="user_data.role_id" placeholder="Choose Role" :options="roles" />
                                    </div>

                                    <div class="col-12 form-group">
                                        <input id="pin_remarks" v-model="user_data.is_primary" type="checkbox" class="checkbox">
                                        <label for="pin_remarks" class="d-inline ml-1">Is Primary</label>
                                    </div>
                                </div>

                            </div>
                            <div class="text-right">
                                <button @click="closeModal" type="button" class="btn btn-secondary btn-xs mr-2">
                                    Close
                                </button>
                                <button type="button" @click="update_user" class="btn btn-primary btn-xs">Submit</button>
                            </div>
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
    props: ['base_url', 'api_token','company_id','user'],
    components:{
        Treeselect
    },
    data(){
        return{
            user_data:{
                agent_id: null,
                role_id: null,
                is_primary: null
            },
            roles:[]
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
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_roles');

            var qstr={
                company_id: ref.company_id
            }

            jq.get(url,qstr, function(res){
                // ref.roles = res.data.roles
                

                if (res.data.roles.length > 0 && res.data.company_roles.length > 0) {
                    ref.roles = res.data.roles
                    res.data.company_roles.map(item => {

                        if(![1,2,3,4].includes(item.id)){
                            ref.roles.push(item);
                        }
                    })
                }
                console.log(ref.roles);
                ref.wait_me('.comms', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.comms', 'hide')
            });
        },
        update_user(){
            var ref=this;
            var jq=ref.jq();
            ref.wait_me('.comms')
            var url=ref.apiUrl('api/v1/admin/ajax/update_user_data');

            ref.user_data.company_id = ref.company_id
            ref.user_data.agent_id = ref.user.id

            jq.post(url, ref.user_data, function(res){
                ref.alert(res.msg);
                ref.$emit('getUsers', 'active')
                ref.$emit('modalClose', true)
                ref.wait_me('.comms', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.comms', 'hide')
            });
        },
        closeModal(){
            var ref = this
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