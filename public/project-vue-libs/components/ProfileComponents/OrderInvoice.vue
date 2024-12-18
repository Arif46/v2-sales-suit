<template>
    <section>
        <div>
            <div class="invoice">
                <div class="card">
                    <div class="row mb-3">
                        <div class="col-md-7">
                            <!-- <div class="content_header">
                                <div class="left">
                                <i class="fa fa-file-text" aria-hidden="true" style="padding: 7px 9px;"></i>
                                </div>
                                <div class="right">
                                <span class="main_title">Invoice List</span>
                                </div>
                            </div> -->
                        </div>
                        <div class="col-md-5">
                            <!-- <div style="display: flex; justify-content: flex-end;">
                                <button type="button" @click="visible_modal()" class="btn pull-right submit_button ml-3">
                                    Add New
                                </button>
                                <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
                            </div> -->
                        </div>
                        <div class="col-md-12 mt-3">
                            <div id="table-wrapper">
                                <div id="table-scroll" class="scroll_bar">
                                    <table class="table table-bordered list_table">
                                        <thead>
                                            <tr>
                                                <th class="text-center">SL</th>
                                                <th class="text-center">Invoice No.</th>
                                                <th class="text-center">Package</th>
                                                <th class="text-center">Invoice Date</th>
                                                <th class="text-right">Amount</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row, index) in due_invoices" :key="index">
                                                <td class="text-center">
                                                    {{index+1}}
                                                </td>
                                                <td class="text-center">
                                                    {{row.invoice_no}}
                                                </td>
                                                <td class="text-center">
                                                    <span v-if="row.package" class="label_badge_radius" style="background: #d0f1d0;color: #055205; margin-bottom: 1px;">
                                                        {{row.package.name}}
                                                    </span>
                                                    <!-- <span class="label_badge_radius" style="background: #d1d1ff;color: #0000b3; margin-bottom: 1px;">
                                                        Enterprise
                                                    </span> -->
                                                    <br>
                                                    <template v-if="row.pricing_period_data">
                                                        {{row.pricing_period_data.name}}
                                                    </template>
                                                </td>
                                                <td class="text-center">
                                                    {{formatDate(row.invoice_date)}}
                                                </td>
                                                <td class="text-right">
                                                    £{{row.grand_total}}
                                                </td>
                                                <td class="text-center">
                                                    <div class="dropdown action_dropdown tooltips open_modal_page" title="View" data-url="#" data-title="Invoice Details">
                                                        <i @click="show_modal(row.id)" class="fa fa-file-text dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 7px;"></i>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr v-if="due_invoices && due_invoices.length == 0">
                                                <td colspan="6" class="text-center text-danger">
                                                    No Due invoice available.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <span style="font-size: 18px; color: #868e96; display: block; margin: 30px 0 10px;">Paid Invoice</span>
                            <div id="table-wrapper">
                                <div id="table-scroll" class="scroll_bar">
                                    <table class="table table-bordered list_table">
                                        <thead>
                                            <tr>
                                                <th class="text-center">SL</th>
                                                <th class="text-center">Invoice No.</th>
                                                <th class="text-center">Package</th>
                                                <th class="text-center">Invoice Date</th>
                                                <th class="text-right">Amount</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(row, index) in paid_invoices" :key="index">
                                                <td class="text-center">
                                                    {{index+1}}
                                                </td>
                                                <td class="text-center">
                                                    {{row.invoice_no}}<br/>
                                                    <span>
                                                        From
                                                        <template v-if="row.start_date">
                                                            {{ formatDate(row.start_date) }} {{row.id}}
                                                        </template>
                                                        <template v-else>--</template>
                                                        <template v-if="row.end_date">
                                                            to
                                                            {{ formatDate(row.end_date) }}
                                                        </template>
                                                        <template v-else>--</template>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span v-if="row.package" class="label_badge_radius" style="background: #d0f1d0;color: #055205; margin-bottom: 1px;">
                                                        {{row.package.name}}
                                                    </span>

                                                    <span v-if="row.invoice_type=='Addon'"  class="label_badge_radius" style="background: #dedbf1;color: #055205; margin-bottom: 1px;margin-left: 2px;">
                                                        {{row.invoice_type}}
                                                    </span>

                                                    <br/>

                                                    <span v-if="row.invoice_details.length">
                                                        <i title="User" class="fa fa-user mr-1 tooltips"></i>
                                                        <!-- {{row.package.num_of_user}} -->
                                                        {{count_user(row.invoice_details)}}
                                                    </span>
                                                    <span>
                                                        <i title="Email" class="fa fa-envelope-o mr-1 tooltips"></i>
                                                        <!-- {{row.package.num_of_email}} -->
                                                        {{count_email(row.invoice_details)}}
                                                    </span>

                                                    <!-- <span class="label_badge_radius" style="background: #d1d1ff;color: #0000b3; margin-bottom: 1px;">
                                                        Enterprise
                                                    </span> -->

                                                    <br>
                                                    <template v-if="row.pricing_period_data">
                                                        {{row.pricing_period_data.name}}
                                                    </template>
                                                </td>
                                                <td class="text-center">
                                                    {{formatDate(row.invoice_date)}}<br/>
                                                    <i title="Payment Date" class="fa fa-calendar mr-1 tooltips"></i>{{ formatDate(row.payment_date) }}
                                                </td>
                                                <td class="text-right">
                                                    £{{row.grand_total}}
                                                </td>
                                                <td class="text-center">
                                                    <div class="dropdown action_dropdown tooltips open_modal_page" title="View" data-url="#" data-title="Invoice Details">
                                                        <i @click="show_modal(row.id)" class="fa fa-file-text dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 7px;"></i>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr  v-if="paid_invoices && paid_invoices.length == 0">
                                                <td colspan="6" class="text-center text-danger">
                                                    No Paid invoice available.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <invoice-details 
            v-if="view_invoice" 
            :base_url="base_url" 
			:api_token="api_token"
            :invoiceId="invoice_id"
            @modalClose="show_modal"
        />
        <create-invoice 
            v-if="view_create_invoice" 
            :base_url="base_url" 
			:api_token="api_token"
            @modalClose="visible_modal"
        />
    </section>
</template>

<script>
import InvoiceDetails from '../ModalComponents/InvoiceDetails.vue'
import CreateInvoice from '../ModalComponents/CreateInvoice.vue'
import moment from 'moment';
export default {
    props: ['base_url', 'api_token', 'company_id'],
    components: { InvoiceDetails, CreateInvoice },
    data(){
        return{
            table_index: 1,
            view_create_invoice: false,
            view_invoice: false,
            invoice_id: null,
            due_invoices: null,
            paid_invoices: null
        }
    },
    created(){
        this.setup_urls()
		this.ajax_headers_setup()
    },
    mounted(){
        this.getInvoices()
    },
    methods:{
        view_table(val){
            this.table_index = val
        },
        show_modal(id){
            var ref = this
            ref.invoice_id = id
            ref.view_invoice = !ref.view_invoice
        },
        visible_modal(){
            var ref = this
            ref.view_create_invoice = !ref.view_create_invoice
        },
        getInvoices(){
            var ref=this;
            ref.wait_me('.invoice')
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_invoices');
            var qstr = {
                company_id: ref.company_id
            }
            jq.get(url, qstr, function(res){
                ref.due_invoices = res.data.due_invoices;
                ref.paid_invoices = res.data.paid_invoices;
                ref.complete_token_count = res.data.complete_token_count;
                // ref.alert(res.msg)
                ref.wait_me('.invoice', 'hide')
            }).fail(function(err){
                ref.wait_me('.invoice', 'hide')
                ref.alert(ref.err_msg(err), 'error');
            });
        },
        count_user(users){
            var total = 0;
            users.map((item) => {
                total += item.num_of_user
            })

            return total;
        },
        count_email(users){
            var total = 0;
            users.map((item) => {
                total += item.num_of_email
            })

            return total;
        },
        get_date(value){
            if (value != null) {
                return moment(value).format('DD MMM YYYY');
                
            }else{
                return '';
            }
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

<style>

</style>