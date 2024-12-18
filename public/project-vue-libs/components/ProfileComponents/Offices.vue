<template>
    <section>
        <div class="offices">
            <div class="card">
                <!-- <div class="row mb-3">
                    <div class="col-md-7">
                        <div class="content_header">
                            <div class="left">
                                <i class="fa fa-building-o" aria-hidden="true" style="padding: 7px 9px;"></i>
                            </div>
                            <div class="right">
                                <span class="main_title">Office List</span>
                            </div>
                        </div>
                    </div>
                </div> -->
                <div id="table-wrapper">
                    <div id="table-scroll" class="scroll_bar">
                        <table class="table table-bordered list_table mt-3">
                            <thead>
                                <tr>
                                    <th class="text-center">SL</th>
                                    <th style="width: 25%;">Name</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th>Working Hours</th>
                                    <th class="text-center">Mail Sent</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row, index) in offices" :key="index">
                                    <td class="text-center">{{index+1}}</td>
                                    <td>
                                        <strong class="text_bold">{{row.name}}</strong>
                                        <br v-if="row.officetype=='Head Office'">
                                        <span v-if="row.officetype=='Head Office'" class="label_badge_radius" style="background: #a4a4ff; color: #fff;">Head Office</span>
                                        <!-- <span v-if="row.officetype=='Branch Office'" class="label_badge_radius" style="background: #a4a4ff; color: #fff;">Branch Office</span> -->
                                        <!-- <br>
                                        <span style="text-transform: capitalize; font-size: 12px; color: #868e96;">Shefield, England</span> -->
                                    </td>
                                    <td>{{row.email}}</td>
                                    <td>{{row.address}}<span v-if="row.country">, {{row.country.name}}</span></td>
                                    <td>{{JSON.parse(row.working_hour).start}} to {{JSON.parse(row.working_hour).end}}</td>
                                    <td class="text-center">
                                        <span v-if="row.email_counter">
                                            {{count_sent_mail(row.email_counter)}}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- <div class="alert mb-1 no_info_radius" role="alert">
                            <span>No Office available.</span>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
export default {
    props: ['base_url', 'api_token', 'company_id'],
    data(){
        return{
            offices: []
        }
    },
    created(){
        this.setup_urls()
		this.ajax_headers_setup()
    },
    mounted(){
        this.getOffices()
    },
    methods:{
        count_sent_mail(mails){
            let total = 0
            mails.map((item) => {
                total += parseInt(item.email_sent)
            })
            return total;
        },
        getOffices(){
            var ref=this;
            ref.wait_me('.offices')
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_offices');
            var qstr = {
                company_id: ref.company_id
            }
            jq.get(url, qstr, function(res){
                res.data.offices.map((ele) => {
                    if (ele.officetype == 'Head Office') {
                        ref.offices.push(ele)
                    }                   
                })

                res.data.offices.map((ele) => {
                    if (ele.officetype != 'Head Office') {
                        ref.offices.push(ele)
                    }
                })
                ref.wait_me('.offices', 'hide')
                
            }).fail(function(err){
                ref.wait_me('.offices', 'hide')
                ref.alert(ref.err_msg(err), 'error');
            });
        }
    }
}
</script>

<style>

</style>