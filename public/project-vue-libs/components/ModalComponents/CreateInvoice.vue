<template>
    <section>
        <div class="modal fade bd-example-modal-lg show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h6 class="modal-title" id="modalCenterTitle">
                            Create New Invoice
                            <span class="color-red">*</span>
                        </h6>
                        <i class="fa fa-times" title="Close" @click="closeModal"></i>
                    </div>
                    <div class="modal-body wait-me">
                        <div class="card card-height">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <treeselect v-model="invoice.company_id" placeholder="Select Company" :options="companies" />
                                </div>
                                <div class="col-md-6 form-group">
                                    <treeselect @input="fetch_package()" v-model="invoice.package_id" placeholder="Select Package" :options="packages" />
                                </div>
                            </div>
                            <div class="row" v-if="packageObj">
                                <div class="col-md-8">
                                    <div class="card">
                                        <table class="table table-responsive">
                                            <thead>
                                                <tr>
                                                    <td>Package Name</td>
                                                    <td>Minimum Of Users</td>
                                                    <td>Per User Price</td>
                                                    <td>Package Price (Monthly)</td>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>{{packageObj.name}}</td>
                                                    <td>
                                                        <template v-if="packageObj && packageObj.package_type == 'Spacial'">
                                                            <input type="number" @input="total_calculate()" v-model="invoice.num_of_user" class="form-control form-control-sm text-center">
                                                        </template>
                                                        <template v-else>{{packageObj.num_of_user}}</template>
                                                    </td>
                                                    <td>
                                                        <template v-if="packageObj && packageObj.package_type == 'Spacial'">
                                                            N/A
                                                        </template>
                                                        <template v-else>£{{packageObj.per_user_price}}</template>
                                                    </td>
                                                    <td>
                                                        <template v-if="packageObj && packageObj.package_type == 'Spacial'">
                                                            N/A
                                                        </template>
                                                        <template v-else>£{{packageObj.price}}</template>
                                                    </td>
                                                </tr>
                                                <tr v-if="packageObj && packageObj.package_type !='Spacial'">
                                                    <td colspan="1"></td>
                                                    <td colspan="2">
                                                        <div style="display: flex;width: 100%;margin-top: 5px;">
                                                            <div style="width: 40%;">
                                                                <span class="mr-2" style="font-size: 14px;">Total Users :</span>
                                                            </div>
                                                            <div style="width: 60%;">
                                                                <div class="form-group">
                                                                    <input class="form-control form-control-sm text-center" type="number" @input="total_calculate()" v-model="invoice.num_of_user">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td colspan="1"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <div class="mt-3" v-if="pricing_periods.length">
                                            <table class="table table-responsive">
                                                <thead>
                                                    <!-- <tr v-if="packageobj.package_type == 'Spacial'">

                                                    </tr> -->
                                                    <tr v-for="(row, index) in pricing_periods" :key="index">
                                                        <td>
                                                            <input type="radio" @change="total_calculate" class="checkbox" :id="'checkbox'+index" :value="row.value" v-model="invoice.pricing_period">
                                                        </td>
                                                        <td>
                                                            {{row.name}}
                                                        </td>
                                                        <td>
                                                            <template v-if="row.value == 6 && ((((packageObj.price * packageObj.semi_annually_discount)/100)*100/packageObj.price) > 0)">
                                                                £{{(packageObj.price - (packageObj.price * packageObj.semi_annually_discount)/100)}}/mo <br>
                                                                <del>£{{packageObj.price}}/mo</del><br>
                                                                <span>On Sale (Save {{(((packageObj.price * packageObj.semi_annually_discount)/100)*100/packageObj.price)}}%)</span>
                                                            </template>
                                                            <template v-else-if="row.value == 12 && ((((packageObj.price * packageObj.annually_discount)/100)*100/packageObj.price) > 0)">
                                                                £{{(packageObj.price - (packageObj.price * packageObj.annually_discount)/100)}}/mo <br>
                                                                <del>£{{packageObj.price}}/mo</del><br>
                                                                <span>On Sale (Save {{(((packageObj.price * packageObj.annually_discount)/100)*100/packageObj.price)}}%)</span>
                                                            </template>
                                                            <template v-else>
                                                                £{{packageObj.price}}/mo
                                                            </template>
                                                            
                                                        </td>
                                                    </tr>
                                                </thead>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <h3>Order Summary</h3>
                                        <table class="table table-responsive">
                                            <thead>
                                                <tr>
                                                    <td>
                                                        {{packageObj.name}}
                                                    </td>
                                                    <td>
                                                        £{{total}}
                                                        <!-- {{invoice.pricing_period * packageObj.num_of_user * packageObj.per_user_price}} -->
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Total Users</td>
                                                    <td>{{packageObj.num_of_user}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Email</td>
                                                    <td>{{packageObj.num_of_email}}</td>
                                                </tr>
                                                <tr>
                                                    <td>Discount</td>
                                                    <td>
                                                        <template v-if="packageObj.package_type == 'Spacial'">
                                                            N/A
                                                        </template>
                                                        <template v-else>
                                                            £{{discount}}
                                                        </template>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Special Discount</td>
                                                    <td>
                                                        <template v-if="packageObj.package_type=='Spacial'">
                                                            N/A
                                                        </template>
                                                        <template v-else>
                                                            <input type="number" @input="total_calculate" v-model="invoice.special_discount" class="form-control form-control-sm text-center">
                                                        </template>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Payable Amount</td>
                                                    <td>
                                                        £{{grand_total}}
                                                    </td>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button @click="closeModal" type="button" class="btn btn-secondary btn-xs mr-2">
                                Close
                            </button>
                            <button type="button" @click="store_invoice" class="btn btn-primary btn-xs">Submit</button>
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
    props: ['base_url', 'api_token'],
    components:{
        Treeselect
    },
    data(){
        return{
            companies: [],
            packages: [],
            packageObj: null,
            pricing_periods: [],
            invoice: {
                company_id: null,
                package_id: null,
                num_of_user: 0,
                pricing_period: 12,
                special_discount: 0
            },
            discount: 0,
            total: 0,
            grand_total: 0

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
            ref.wait_me('.wait-me')
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_create_invoice_init_data');
            jq.get(url, function(res){
                ref.companies = res.data.companies
                ref.packages = res.data.packages
                ref.wait_me('.wait-me', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.wait-me', 'hide')
            });
        },
        fetch_package(){
            var ref=this;
            var jq=ref.jq();
            ref.wait_me('.wait-me')
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_package');
            jq.get(url,{package_id: ref.invoice.package_id}, function(res){
                ref.packageObj = res.data.package
                ref.invoice.num_of_user = res.data.package.num_of_user
                ref.pricing_periods = res.data.pricing_periods
                ref.total_calculate()
                ref.wait_me('.wait-me', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.wait-me', 'hide')
            });
        },
        store_invoice(){
            var ref=this;
            var jq=ref.jq();
            ref.wait_me('.wait-me')
            var url=ref.apiUrl('api/v1/admin/ajax/create_billing_invoice');

            jq.post(url, ref.invoice, function(res){
                ref.alert(res.msg);
                ref.$emit('modalClose', true)
                ref.wait_me('.wait-me', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.wait-me', 'hide')
            });
        },
        closeModal(){
            this.$emit('modalClose', true)
        },
        total_calculate(){
            var ref = this
            ref.grand_total = 0
            ref.total = parseFloat(ref.invoice.pricing_period) * parseInt(ref.invoice.num_of_user || 0 ) * parseFloat(ref.packageObj.per_user_price)
            ref.discount = ref.total * parseFloat(ref.packageObj.semi_annually_discount)/100
            if(ref.invoice.pricing_period >= 6 && ref.invoice.pricing_period < 12) {
                ref.grand_total = (ref.total - ref.discount) - parseFloat(ref.invoice.special_discount) || 0
            }else if(ref.invoice.pricing_period >= 12){
                ref.grand_total = (ref.total - ref.discount) - parseFloat(ref.invoice.special_discount) || 0
            }else{
                ref.discount = 0
                ref.grand_total = ref.total
            }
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