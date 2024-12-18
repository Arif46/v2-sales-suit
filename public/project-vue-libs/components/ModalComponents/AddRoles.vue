<template>
    <section v-if="permissions.length">
        <div class="modal fade bd-example-modal-lg show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modalCenterTitle">
                            {{roleId != null ? 'Update' : 'Create'}} Role
                            <span class="color-red">*</span>
                        </h6>
                        <i class="fa fa-times" title="Close" @click="closeModal"></i>
                    </div>
                    <div class="modal-body processing" style="height:470px;overflow-y: scroll;">
                        <div class="role_add" style="padding: 10px 15px; margin: 10px 15px 15px; border-radius: 0.25rem; background: #fff;">
                            <section class="card card-default mb-3" style="border: 1px solid #d8e2e7 !important;">
                                <div class="row" style="padding: 10px 20px;">
                                    <div class="col-lg-12">
                                        <fieldset class="form-group">
                                            <label class="form-label semibold" for="role_name" style="font-size:12px;">
                                                Role Name <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control" :readonly="status == 'view' ? true : false" v-model="role_name" id="role_name" placeholder="Name" style="font-size:13px;">
                                        </fieldset>
                                    </div>
                                </div>
                            </section>
                            
                            <section class="card card-default mb-3" style="border: 1px solid #d8e2e7 !important;" v-for="(row, index) in permissions" :key="index">
                                <header class="card-header border-bottom-0">
                                    <div class="checkbox-bird mb-0" style="display: inline-block;">
                                        <input :disabled="status == 'view' ? true : false" @change="each_permission_select(row, 'parent_select')" type="checkbox" :id="'lead_m'+index" style="font-size:12px;" class="parent" v-model="row.parent_checked" :value="row.id">
                                        <label :for="'lead_m'+index" v-if="row.title"  style="font-size:12px;">
                                            {{ limit_str(row.title,30) }}
                                        </label>
                                        <label :for="'lead_m'+index" style="font-size:12px;" v-else>
                                            {{ limit_str(replace_str(row.name),30) }}
                                        </label>
                                    </div>
                                   
                                    <div class="checkbox pull-right mb-0" v-if="row.child_crm.length && status != 'view'">
                                        <input type="checkbox" :id="'select'+index" style="font-size:12px;" @change="selectAll(row)" v-model="row.select_all">
                                        <label :for="'select'+index">Select all</label>
                                    </div>
                                    
                                </header> 
                                <div class="card-block" style="padding: 10px 20px;"  v-if="row.child_crm.length">
                                    <div class="row">
                                        <div class="col-lg-12 mb-1 mt-1" v-if="row.child_crm_important.length">
                                            <span style="font-size: 14px;font-weight: 600">Important : </span>
                                        </div>
                                        
                                        <div class="col-lg-12" v-if="row.child_crm_important.length" v-for="child in row.child_crm_important" :key="child.id">
                                            <div class="checkbox-bird" style="margin: auto; font-size: 13px">
                                                <input :disabled="status == 'view' ? true : false" @change="each_permission_select(child, 'child_crm_important')" type="checkbox" :id="'crm_important'+child.id" style="font-size:12px;" v-model="child.checked" :value="row.id">
                                                <label :for="'crm_important'+child.id"  style="font-size:12px;" v-if="child.title"> 
                                                    {{ limit_str(child.title,30) }} 
                                                    <span class="text-danger" v-if="child.comment">({{ limit_str(child.comment,100) }}) </span>
                                                </label>
                                                <label :for="'crm_important'+child.id" style="font-size:12px;" v-else> 
                                                    {{ limit_str(replace_str(child.name),30) }}
                                                    <span class="text-danger" v-if="child.comment">({{ limit_str(child.comment,100) }}) </span>
                                                </label> 
                                            </div>
                                        </div>
                                        
                                        <div class="col-lg-12 mb-1 mt-2" v-if="row.child_crm_permissions.length">
                                            <span style="font-size: 14px;font-weight: 600">Permissions : </span>
                                        </div>
                                         
                                        <div class="col-lg-4" v-if="row.child_crm_permissions.length" v-for="child in row.child_crm_permissions" :key="child.id">
                                            <div class="checkbox-bird" style="margin: auto; font-size: 13px">
                                                <input :disabled="status == 'view' ? true : false" @change="each_permission_select(child, 'child_crm_permissions')" type="checkbox" :id="'crm_permissions'+child.id" style="font-size:12px;" v-model="child.checked" :value="row.id">
                                                <label :for="'crm_permissions'+child.id" style="font-size:12px;" v-if="child.title"> 
                                                    {{ limit_str(child.title,30) }} 
                                                </label>
                                                <label :for="'crm_permissions'+child.id" style="font-size:12px;" v-else> 
                                                    {{ limit_str(replace_str(child.name),30) }}
                                                </label>
                                            </div>
                                        </div>
                                         
                                        <div class="col-lg-12 mb-1 mt-2" v-if="row.child_crm_features.length">
                                            <span style="font-size: 14px;font-weight: 600">Features : </span>
                                        </div>
                                         
                                        <div class="col-lg-4" v-if="row.child_crm_features.length" v-for="child in row.child_crm_features" :key="child.id">
                                            <div class="checkbox-bird" style="margin: auto; font-size: 13px">
                                                <input :disabled="status == 'view' ? true : false" @change="each_permission_select(child, 'child_crm_features')" type="checkbox" :id="'crm_features'+child.id" style="font-size:12px;" v-model="child.checked" :value="row.id">
                                                <label :for="'crm_features'+child.id" style="font-size:12px;" v-if="child.title"> 
                                                    {{ limit_str(child.title,30) }} 
                                                </label>
                                                <label :for="'crm_features'+child.id" style="font-size:12px;" v-else> 
                                                    {{ limit_str(replace_str(child.name),30) }}
                                                </label>
                                            </div>
                                        </div> 
                                    </div>
                                </div> 
                            </section> 
                        </div> 
                        <div class="row">
                            <div class="col-md-12 px-4 text-right">
                                <button @click="closeModal" type="button" class="btn btn-secondary btn-xs mr-2">
                                Close
                                </button>
                                <button type="button" @click="store_company_roles" class="btn btn-primary btn-xs">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
export default {
    props: ['base_url', 'api_token', 'company_id','roleId','status'],
    data(){
        return{
            selected: [], 
            permissions: [], 
            permission_arr: [],
            role_name:'',
            selected_permissions:[]
        }
    },
    created(){
		this.setup_urls()
		//this.ajax_headers_setup()
	},
	mounted(){
        this.fetch_permissions();
        if(this.roleId != null) {
            this.edit_permission()
        }
    },
    methods:{ 

        selectAll: function(item) {
            var ref = this;
            // console.log(item.parent_checked);

            ref.permissions = []
            item.parent_checked = item.select_all == true ? true : false;
            ref.permissions = ref.permission_arr.map((ele, key) => {
                if(ele.id == item.id && item.select_all == true){ 

                    ele.child_crm_features.map(child => {
                        child.checked = true;
                    });
                    
                    ele.child_crm_important.map(child => {
                        child.checked = true;
                    });

                    ele.child_crm_permissions.map(child => {
                        child.checked = true;
                    });

                    ref.selected_permissions.push({
                        id:item.id,
                        childs:ele.child_crm
                    })

                }else if(ele.id == item.id && item.select_all == false){ 
                    ele.child_crm_features.map(child => {
                        child.checked = false;
                    });
                    
                    ele.child_crm_important.map(child => {
                        child.checked = false;
                    });

                    ele.child_crm_permissions.map(child => {
                        child.checked = false;
                    });

                    var index = ref.selected_permissions.indexOf(item);
                    ref.selected_permissions.splice(index, 1);
                }
                return ele;
            })
            // console.log(ref.selected_permissions);
        },

        fetch_permissions(){
            var ref=this; 
            var jq=ref.jq();
            ref.wait_me('.processing')
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_permissions'); 
            jq.get(url, function(res){   
                // console.log(res.data.permissions);
                ref.permission_arr = res.data.permissions;
                if(res.data.permissions.length && ref.roleId == null){
                    console.log('asdfsdf',ref.roleId);
                    ref.permissions = ref.permission_arr.map((item, i) => {
                        item.select_all = false;
                        item.parent_checked = false;
                        if(item.child_crm_features.length){
                            item.child_crm_features.map(ele => {
                                ele.checked = false
                            })
                        }

                        if(item.child_crm_important.length){
                            item.child_crm_important.map(child => {
                                child.checked = false;
                            });
                        }

                        if(item.child_crm_permissions.length){
                            item.child_crm_permissions.map(child => {
                                child.checked = false;
                            });
                        }
                       
                        return item;
                    })
                }

                if(ref.roleId){
                    ref.edit_permission();
                }
                
                ref.wait_me('.processing', 'hide')
            }).fail(function(err){ 
                ref.wait_me('.processing', 'hide')
            });
        },

        closeModal(){
            this.$emit('modalClose', true)
        },

        each_permission_select(item, val){
            var ref = this; 
            // console.log(item);
            if(val == 'parent_select' && item.parent_checked == true){
                var data = ref.selected_permissions.find(ele => ele.id == item.id);
                if (data == null) {
                    ref.selected_permissions.push({
                        id: item.id,
                        childs:[]
                    })
                }
            }else{
                var data = ref.selected_permissions.find(ele => ele.id == item.id);
                if (data) {
                    var index = data.indexOf(item);
                    data.splice(index, 1);
                }
            }

            if (item.checked == true) {
                var data = ref.selected_permissions.find(ele => ele.id == item.parent_id);
                if (data == null) {
                    ref.selected_permissions.push({
                        id: null,
                        childs:[item]
                    })
                }else{
                    data.childs.push(item);
                }
            }else{
                var data = ref.selected_permissions.find(ele => ele.id == item.parent_id);
                // console.log('fdgfdgd',data);

                if (data && data.childs.length) {
                    var index = data.childs.indexOf(item);
                    data.childs.splice(index, 1);
                }else{
                    ref.selected_permissions.forEach(ele => {
                        var chd = ele.childs.find(ch => ch.id == item.id);
                        if(chd != null){
                            var index = ele.childs.indexOf(item);
                            ele.childs.splice(index, 1);
                        }

                    })
                }
            }
            // console.log(ref.selected_permissions);
        },
        
        store_company_roles(){
            var ref=this;
            var jq=ref.jq();
            ref.wait_me('.processing')
            var url=ref.apiUrl('api/v1/admin/ajax/company_roles_create');
            // console.log(ref.selected_permissions);
            var selected_ids = [];
            ref.selected_permissions.forEach(ele => {
                ele.id != null ? selected_ids.push(ele.id) : '';
                if(ele.childs.length){
                    ele.childs.forEach(item => {
                        selected_ids.push(item.id);
                    })
                }
            })

            // console.log(selected_ids);

            
            var qstr = {
                permissions: selected_ids,
                company_id: ref.company_id,
                role_name: ref.role_name,
                role_id: ref.roleId
            }

            jq.post(url, qstr , function(res){
                ref.alert(res.msg); 
                ref.$emit('modalClose', true)
                ref.$emit('getCompanyRoles', true);
            }).fail(function(err){
               // ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.processing', 'hide')
            });
        },
        edit_permission(){
            var ref=this; 
            var jq=ref.jq();
            ref.wait_me('.processing')
            var url=ref.apiUrl('api/v1/admin/ajax/edit_permissions'); 

            jq.get(url,{role:ref.roleId}, function(res){   
                ref.role_name = ref.cn(res.data,'role.name','');
                var assigned_permission = res.data.assigned_permission

                if(ref.permission_arr.length){
                    ref.permissions = [];
                    ref.permissions = ref.permission_arr.map((item, key) => {
                        if(assigned_permission.includes(item.id)) item.parent_checked = true;
                        else item.parent_checked = false;

                        ref.each_permission_select(item, 'parent_select');

                        if(item.child_crm_features.length){
                            item.child_crm_features.forEach(el => {
                                if(assigned_permission.includes(el.id)) el.checked = true;
                                else el.checked = false;
                                ref.each_permission_select(el, '');
                            })

                            var data = item.child_crm_features.filter(row => row.checked == false);
                            data == null ? item.select_all = true : false;
                        }

                        if(item.child_crm_important.length){
                            item.child_crm_important.forEach(el => {
                                if(assigned_permission.includes(el.id)) el.checked = true;
                                else el.checked = false;
                                ref.each_permission_select(el, '');
                            })

                            var data = item.child_crm_important.filter(row => row.checked == false);
                            data == null ? item.select_all = true : false;
                        }

                        if(item.child_crm_permissions.length){
                            item.child_crm_permissions.forEach(el => {
                                if(assigned_permission.includes(el.id)) el.checked = true;
                                else el.checked = false;
                                ref.each_permission_select(el, '');
                            })

                            // var data = item.child_crm_permissions.filter(row => row.checked == false);
                            // // console.log('data', data);
                            // if (data == []) item.select_all = true;
                            // else item.select_all = false;
                            // console.log('dafd',item);
                        }
                        return item;
                    })

                    // console.log(ref.permissions);
                }

            }).fail(function(err){ 
                ref.wait_me('.processing', 'hide')
            });
        }
         
    }
}
</script>

<style scoped>
    .role_add .form-label {
        color: #5d5d5d !important;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px !important;
    }
  
    
    .modal.fade.show {
        transition: .3s;
        backdrop-filter: blur(1px);
        background-color: #01223770;
        /* overflow-y: scroll; */
    }
    .remove-input-data{
        position: absolute;
        top: 7px;
        right: 25px;
        color: #8e9fa7;
    }
    .btn.btn-secondary{
        padding: 3px 10px !important;
    }
    .btn.btn-primary{
        padding: 3px 10px !important;
    }
    .card-height{
        height: 400px; 
        overflow-y: scroll;
        margin-bottom: 20px !important;
    }
    .fa-times{
        font-size: 20px !important;
        color: #cbc2c2 !important;
    }
</style>