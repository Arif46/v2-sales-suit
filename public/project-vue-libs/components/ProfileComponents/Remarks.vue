<template>
    <section>
        <div class="card card-min-height">
            <!-- <div class="title_radius">
                Remarks
                <div @click="modal_show = !modal_show" class="dropdown action_dropdown tooltips tab_add_btn" title="Add New" style="position: absolute; top: 6px; right: 10px;">
                    <i class="fa fa-plus dropdown-toggle" type="button" style="padding: 4px 5px; border: 1px solid;"></i>
                </div>
            </div> -->
            
            <div class="remarks_add_title_top">
               <div class="left">
                  <input type="text" class="form-control" name="" v-model="remarksObj.remarks" placeholder="Add a Note ..." required="" style="height: 50px;">
               </div>
               <div class="right">
                  <button type="button" class="btn submit_button" @click="createRemarks"><i class="fa fa-save" aria-hidden="true"></i></button>
               </div>
            </div>
            <div class="radius_content scroll_bar" v-if="remarks.length">
                <div class="single_radius_item" v-for="(row, index) in remarks" :key="index">
                    <div class="left">
                        <span>{{row.remarks}}</span>
                        <br>
                        <strong v-if="row.admin">{{row.admin.name}}</strong>
                        &bull;

                        <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">
                            <!-- 18 Aug 2022, 06:01 AM -->
                            {{dDate(row.created_at)}} &bull; {{dTime(row.created_at)}}
                        </small>
                    </div>
                    <div class="right">
                        <div class="dropdown action_dropdown vanish_btn tooltips" title="More" style="float: right; margin-top: -3px;">
                            <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

                            <a href="javascript:void();" @click="pinRemarks(row, true)" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
                                <template v-if="row.editable === 1">
                                    <a href="javascript:void();" @click="editRemarks(row)" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

                                    <a href="javascript:void();" @click="removeRemarks(row)" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="modal_show" class="modal fade show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modalCenterTitle">
                            <template v-if="remarksObj.id">
                                Update Remarks
                            </template>
                            <template v-else>
                                Add New Remarks
                            </template>
                            <span class="color-red">*</span>
                        </h6>
                        <i class="fa fa-times fa-lg text-secondary hand" title="Close" @click="closeModal"></i>
                    </div>
                    <div class="modal-body remarks-loading">
                        <div class="card card-height">
                            <div class="box-white" id="print-section">
                                <div class="row">
                                    <div class="col-12 form-group">
                                        <textarea class="form-control" v-model="remarksObj.remarks" placeholder="Write Remarks..." cols="10" rows="5"></textarea>
                                    </div>
                                    <div class="col-12 form-group">
                                        <input id="pin_remarks" type="checkbox" class="checkbox">
                                        <label class="d-inline ml-1" for="pin_remarks">Pin Remarks</label>                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button @click="closeModal" type="button" class="btn btn-secondary btn-xs mr-2">
                                Close
                            </button>
                            <button type="button" @click="createRemarks" class="btn btn-primary btn-xs">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import Swal from 'sweetalert2'

export default {
    props: ['base_url', 'api_token', 'company_id'],
    data(){
        return{
            modal_show: false,
            remarks: [],
            remarksObj:{
                id: null,
                company_id: null,
                remarks: "",
                pin_remarks: false
            }
        }
    },
    created(){
		this.setup_urls()
		this.ajax_headers_setup()
    },
	mounted(){
        this.fetch_remarks();
    },
    methods:{
        fetch_remarks: function(){
            var ref=this;
            var jq=ref.jq();

            var url=ref.apiUrl('api/v1/admin/ajax/fetch_remarks_data');
            var qstr = {
                company_id: this.company_id
            }
            jq.get(url, qstr, function(res){
                ref.remarks = res.data.remarks
                // console.log('company_details',ref.company_details);

            }).fail(function(err){

                ref.alert(ref.err_msg(err), 'error');

            });
        },
        createRemarks(){
            var ref=this;
            ref.wait_me('.remarks-loading')
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/store_or_update_remarks');

            ref.remarksObj.company_id = ref.company_id

            jq.post(url, ref.remarksObj, function(res){
                ref.fetch_remarks()
                ref.alert(res.msg);
                ref.modal_show = false
                ref.wait_me('remarks-loading', 'hide')

                ref.remarksObj.remarks = "";
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('remarks-loading', 'hide')
            });
        },
        removeRemarks: async function (row) {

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
                this.deleteRemarks(row)
                }
            })
        },
        deleteRemarks(row){
            var ref=this;
            ref.wait_me('.remarks-loading')
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/delete_remarks');

            jq.post(url, {id: row.id}, function(res){
                ref.fetch_remarks()
                ref.alert(res.msg);
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        closeModal(){
            var ref = this
            ref.remarksObj.id = null
            ref.remarksObj.company_id = null
            ref.remarksObj.remarks = ""
            ref.modal_show = !ref.modal_show
        },
        editRemarks(row){
            var ref = this
            ref.remarksObj.id = row.id
            ref.remarksObj.company_id = row.company_id
            ref.remarksObj.remarks = row.remarks
            ref.remarksObj.pin_remarks = row.pin_status
            ref.modal_show = !ref.modal_show
        },
        pinRemarks(row, val){
            var ref = this
            ref.remarksObj.id = row.id
            ref.remarksObj.remarks = row.remarks
            ref.pin_remarks = val
            ref.createRemarks()
        }
    }
}
</script>

<style scoped>
    .card-min-height{
        min-height: 362px !important;
    }
    .modal.fade.show {
        transition: .3s;
        backdrop-filter: blur(1px);
        background-color: #01223770;
        /* overflow-y: scroll; */
    }

    .remarks_add_title_top{
        display: flex;
        width: 100%;
        background: #dedbf1;
        border-radius: .45rem;
        align-items: center;
        padding: 2px;
        margin-bottom: 10px;
    }
    .remarks_add_title_top .left{
        width: calc(100% - 40px);
    }
    .remarks_add_title_top .right{
        align-self: center;
        width: 40px;
        text-align: center;
    }
    .remarks_add_title_top .left .form-control{
        border: 1px solid rgb(216, 226, 231);
        background: rgb(255, 255, 255);
        padding: 6px 0.75rem !important;
        border-radius: .45rem;
        font-size: 13px;
    }
    .remarks_add_title_top .right .submit_button{
        padding: 0 8px;
    }
</style>