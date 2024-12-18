<template>
    <section>
        <div class="modal fade bd-example-modal-lg show" style="display: block; padding-right: 17px;">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-body wait-me">
                        <div class="card card-height">
                            <div class="box-white" id="print-section">
                                <div class="row first_part">

                                    <div class="col-lg-2 text-left">
                                        <img :src="base_url+'/assets/custom/img/sams1.png'" class="img-responsive">
                                    </div>
                                    <div class="col-lg-10 text-right">
                                        <i title="Close" class="fa fa-times mt-3 hand" @click="closeModal()"></i>
                                        <br>
                                        <template v-if="invoice && invoice.company">    
                                            <span class="inv_for">Invoice for {{invoice.company.name}}</span>
                                        </template>
                                    </div>
                                </div>

                                <div class="row second_part">
                                    <div class="col-lg-6">
                                        <dl class="mb-2">
                                            <dd>Invoice No.</dd>
                                            <dt v-if="invoice">#{{ invoice.invoice_no }}</dt>
                                        </dl>
                                        <dl class="mb-2">
                                            <dd>Invoice Date</dd>
                                            <dt>
                                                <template v-if="invoice">
                                                    {{ formatDate(invoice.invoice_date) }}
                                                </template>
                                                <template v-else>--</template>
                                            </dt>
                                        </dl>
                                        <template v-if="invoice && invoice.payment_status=='Paid'">
                                        <dl class="mb-2">
                                            <dd>Payment Date</dd>
                                            <dt>
                                                <template v-if="invoice.payment_date">
                                                    {{ formatDate(invoice.payment_date) }}
                                                </template>
                                                <template v-else>--</template>
                                            </dt>
                                        </dl>
                                        <dl class="mb-2">
                                            <dd>Payment Method</dd>
                                            <dt>
                                                <template v-if="invoice.payment_method">
                                                    {{ invoice.payment_method }}
                                                </template>
                                                <template v-else>--</template>
                                            </dt>
                                        </dl>
                                        <dl class="mb-2">
                                            <dd>Transaction ID</dd>
                                            <dt>
                                                <template v-if="invoice.transaction_id">
                                                    {{ invoice.transaction_id }}
                                                </template>
                                                <template v-else>--</template>
                                            </dt>
                                        </dl>
                                        </template>

                                        <dl>
                                            <dd>Product Type</dd>
                                            <dt>
                                                <template v-if="invoice && invoice.invoice_type=='Package'">
                                                    Subscription
                                                </template>
                                                <template v-else-if="invoice && invoice.invoice_type=='Addon'">
                                                    {{ invoice.invoice_type }}
                                                    <template v-if="invoice && invoice.addon_type">
                                                        {{ invoice.addon_type }}
                                                    </template>    
                                                </template>
                                            </dt>
                                        </dl>
                                    </div>
                                    <div class="col-lg-6 right">
                                        <span v-if="invoice && invoice.payment_status" style="text-transform: uppercase;">{{ invoice.payment_status }}</span>
                                        <h3 v-if="invoice">£{{ float2(invoice.grand_total - invoice.adjustment_amount) }}</h3>
                                    </div>
                                </div>

                                <div class="row third_part">
                                    <div class="col-lg-12">

                                        <table class="table">

                                            <thead v-if="invoice && invoice.payment_status =='Paid'">
                                                <tr>
                                                    <td style="border: none;width: 40%">
                                                        From
                                                        <template v-if="invoice.start_date">
                                                            {{ formatDate(invoice.start_date) }}
                                                        </template>
                                                        <template v-else>--</template>
                                                        to
                                                        <template v-if="invoice.end_date">
                                                            {{ formatDate(invoice.end_date) }}
                                                        </template>
                                                        <template v-else>--</template>
                                                    </td>
                                                    <td style="width: 20%">&nbsp;</td>
                                                    <td style="width: 20%">&nbsp;</td>
                                                    <td style="width: 20%">&nbsp;</td>
                                                </tr>
                                            </thead>

                                            <tbody v-if="invoice && invoice.package && invoice.package.package_type=='Spacial'">
                                                <tr>
                                                    <th>Particular</th>
                                                    <th style="width: 20%" class="text-center">
                                                    </th>
                                                    <th style="width: 20%" class="text-right">
                                                    </th>
                                                    <th style="width: 20%" class="text-right">Total</th>
                                                </tr>

                                                <tr>
                                                    <td style="width: 40%">
                                                        {{ cn(invoice, 'package.name', 'N/A') }}
                                                    </td>
                                                    <td style="width: 20%" class="text-center">
                                                    </td>
                                                    <td style="width: 20%" class="text-right">
                                                    </td>
                                                    <th style="width: 20%" class="text-right" v-if="invoice">£{{ float2(invoice.grand_total) }}</th>
                                                </tr>
                                            </tbody>

                                            <tbody v-if="invoice && invoice.invoice_details">

                                                <tr>
                                                    <th>Particular</th>
                                                    <th class="text-center">
                                                        Pricing Period
                                                    </th>
                                                    <th class="text-center">
                                                        Quantity
                                                    </th>
                                                    <th class="text-right">
                                                        Price
                                                    </th>
                                                    <th class="text-right">Total</th>
                                                </tr>

                                                <tr v-for="(row, index) in invoice.invoice_details" :key="row.id">

                                                    <td>
                                                        <template v-if="row.type=='Package'">
                                                            {{ cn(invoice, 'package.name', 'N/A') }}
                                                        </template>
                                                        <template v-else-if="row.type=='Extra'">
                                                            Additional
                                                        </template>
                                                        <template v-else>
                                                            {{ row.type }}
                                                        </template>
                                                        <template v-if="invoice.invoice_type == 'Addon'">
                                                            (Additional)
                                                        </template>
                                                    </td>

                                                    <td class="text-center">
                                                        {{ cn(invoice, 'pricing_period_data.name', 'N/A') }}
                                                    </td>

                                                    <td class="text-center">

                                                        {{ row.unit }}
                                                        <template v-if="row.type=='Package' || row.type=='Extra' || row.type=='User'">
                                                            Users
                                                        </template> 
                                                        <template v-else>
                                                            {{row.type}}
                                                        </template>
                                                    </td>

                                                    <td class="text-right">
                                                        £{{ float2(row.unit_price) }}
                                                        <template v-if="row.type=='Package' || row.type=='Extra' || row.type=='User'">
                                                            /User
                                                        </template> 
                                                    </td>
                                                    <th class="text-right">£{{ float2(row.amount) }}</th>
                                                </tr>
                                            </tbody>
                                            
                                            <!-- <tbody style="border-bottom: 1px solid #d8e2e7;"> 
                                                <tr>
                                                    <td style="width: 80%"  class="text-right" colspan="3">Total: </td>
                                                    <th style="width: 20%" class="text-right">£{{ float2(invoice_total(invoice)) }}</th>
                                                </tr>
                                                <tr>
                                                    <td style="width: 80%" class="text-right" colspan="3">Pricing Periods: </td>
                                                    <th style="width: 20%" class="text-right">{{ cn(invoice, 'pricing_period_data.name', 'N/A') }}</th>
                                                </tr>
                                            </tbody> -->

                                            <tfoot> 
                                                <template v-if="'Spacial'!=cn(invoice, 'package.package_type', null)">
                                                <tr>
                                                    <td style="width: 80%"  class="text-right" colspan="3">Sub Total: </td>
                                                    <th></th>
                                                    <th style="width: 20%" class="text-right" v-if="invoice">£{{ float2(invoice.net_total) }}</th>
                                                </tr>
                                                <tr>
                                                    <td style="width: 80%" class="text-right" colspan="3">Discount (-): </td>
                                                    <th></th>
                                                    <th style="width: 20%" class="text-right" v-if="invoice">£{{ float2(invoice.discount) }}</th>
                                                </tr>
                                                </template>

                                                <tr v-if="invoice && invoice.adjustment_amount">
                                                    <td style="width: 80%" class="text-right" colspan="3">Adjustment (-): </td>
                                                    <th></th>
                                                    <th style="width: 20%" class="text-right">£{{ float2(invoice.adjustment_amount) }}</th>
                                                </tr>

                                                <tr v-if="invoice && invoice.vat_amount > 0">
                                                    <td style="width: 80%" class="text-right" colspan="3">20% VAT (+): </td>
                                                    <th></th>
                                                    <th style="width: 20%" class="text-right">£{{ float2(invoice.vat_amount) }}</th>
                                                </tr>

                                                <tr>
                                                    <td style="width: 80%" class="text-right" colspan="3">
                                                        <span style="color:green" v-if="invoice && invoice.payment_status == 'Paid'">Paid Amount:</span>
                                                        <span v-else>Payable Amount:</span>
                                                    </td>
                                                    <th></th>
                                                    <th style="width: 20%" class="text-right" v-if="invoice">£{{ float2(invoice.grand_total - invoice.adjustment_amount) }}</th>
                                                </tr>

                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <div class="row fourth_part mt-3">
                                    <div class="col-lg-6">
                                        <span>SAMS Global Solutions Ltd.</span><br>
                                        <span>269 Glossop Road</span><br>
                                        <span>Sheffield S10 2HB</span><br>
                                        <span>United Kingdom</span><br>
                                        <span>sales@samscrm.co.uk</span>
                                    </div>
                                    <div class="col-lg-6 text-right" v-if="invoice && invoice.company">
                                        <span>{{ invoice.company.name }}</span>
                                        <br>
                                        <span>{{ invoice.company.address }}</span>
                                        <br>
                                        <span>{{ invoice.company.city }}</span>
                                        <br>
                                        <span v-if="invoice.company && invoice.company.company_country">
                                            {{ invoice.company.company_country.name }}
                                        </span>
                                        <br>
                                        <span>{{ invoice.company.business_email }}</span>
                                    </div>
                                </div>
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
    props: ['base_url', 'api_token', 'invoiceId'],
    data(){
        return{
            invoice: null
        }
    },
    created(){
		this.setup_urls()
		this.ajax_headers_setup()
	},
	mounted(){
	   this.fetch_invoice();
    },
    methods:{
        fetch_invoice(){
            var ref=this;
            var jq=ref.jq();
            ref.wait_me('.wait-me')
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_invoice');
            var qstr = {
                invoice_id: ref.invoiceId
            }
            jq.get(url, qstr, function(res){
                ref.invoice = res.data.invoice
                ref.wait_me('.wait-me', 'hide')
            }).fail(function(err){
                ref.alert(ref.err_msg(err), 'error');
                ref.wait_me('.wait-me', 'hide')
            });
        },
        invoice_total: function(invoice){
            if (invoice && invoice.invoice_details) {
                let total=0;
                
                invoice.invoice_details.forEach(item=>{
                    total=total+(item.unit * item.unit_price);
                });
                return total;
            }
        },
        closeModal(){
            this.$emit('modalClose', true)
        },
        formatDate(value) {
            var d = new Date(value),
                month = '' + (d.getMonth() + 1),
                day = '' + d.getDate(),
                year = d.getFullYear();

            if (month.length < 2) 
                month = '0' + month;
            if (day.length < 2) 
                day = '0' + day;

            // return [day, month, year].join('-');

            return new Date(value).toLocaleString('utc',{month:'short', year:'numeric',day: 'numeric'});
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
    .card-height{
        height: 500px; 
        overflow-y: scroll;
        margin-bottom: 20px !important;
    }
    .first_part img{
        width: 60px;
    }
    .second_part{
        border-bottom: 1px solid #d8e2e7;
        padding: 25px 0;
    }
    .second_part dl dd{
        margin-left: 0;
        font-size: 13px;
    }
    .second_part dl dt{
        font-size: 13px;
    }
    .second_part .right{
        align-self: center;
        text-align: right;
    }
    .second_part .right span{
        font-size: larger;
        font-weight: 600;
    }
    .second_part .right dd{
        margin-left: 0;
        font-size: 13px;
    }
    .second_part .right h3{
        font-weight: 600;
        margin: 15px 0;
    }
    .fa-times{
        font-size: 20px !important;
        color: #cbc2c2 !important;
    }
</style>