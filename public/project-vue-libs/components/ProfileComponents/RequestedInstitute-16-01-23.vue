<template>
    <section>
        <div>
            <div class="institute">
                <div class="card">
                    <div class="row mb-3">
                        <div class="col-md-7">
                            <div class="content_header">
                                <div class="left">
                                    <i class="fa fa-university" aria-hidden="true" style="padding: 7px 8px;"></i>
                                </div>
                                <div class="right">
                                    <span class="main_title">Requested Institutes List</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <!-- <div style="display: flex; justify-content: flex-end;">
                                <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
                            </div> -->
                        </div>
                        <div class="col-md-12 mt-3">
                            <div class="panel-body">
                                <ul class="nav nav-tabs custom_boots_tab" role="tablist">
                                    <li class="nav-item">
                                    <a href="javascript:void()" @click="view_table(1)" role="tab" data-toggle="tab"
                                        class="nav-link active"> Pending Institutes </a>
                                    </li>
                                    <li class="nav-item">
                                    <a href="javascript:void()" @click="view_table(2)" role="tab" data-toggle="tab"
                                        class="nav-link"> Approved Institutes </a>
                                    </li>
                                </ul>
                                <div class="tab-content py-3 tab-content-height">
                                    <div v-if="table_index == 1">
                                        <table class="table table-bordered list_table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">SL</th>
                                                    <th>Institute Detail</th>
                                                    <th class="text-center">Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(row, index) in institutes" :key="index" v-if="row.status == 0">
                                                    <td class="text-center">
                                                        {{index+1}}
                                                    </td>
                                                    <td>
                                                        <div class="img_and_content_flex_box">
                                                            <div class="left">
                                                                <img v-if="row.country" class="rounded-circle img-fluid tooltips" :src="'/assets/img/flags/1x1/'+row.country.iso_3166_2.toLowerCase()+'.svg'" :title="row.country.name">
                                                            </div>
                                                            <div class="right">
                                                                {{row.name}}
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        {{dDate(row.created_at)}}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <!-- <div class="alert mb-1 no_info_radius" role="alert">
                                            <span>No Pending Institute available.</span>
                                        </div> -->
                                    </div>
                                    <div v-if="table_index == 2">
                                        <table class="table table-bordered list_table">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">SL</th>
                                                    <th>Institute Detail</th>
                                                    <th class="text-center">Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(row, index) in institutes" :key="index" v-if="row.status == 1">
                                                    <td class="text-center">
                                                        {{index+1}}
                                                    </td>
                                                    <td>
                                                        <div class="img_and_content_flex_box">
                                                            <div class="left">
                                                                <img v-if="row.country" class="rounded-circle img-fluid tooltips" :src="'/assets/img/flags/1x1/'+row.country.iso_3166_2.toLowerCase()+'.svg'" :title="row.country.name">
                                                            </div>
                                                            <div class="right">
                                                                {{row.name}}
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        {{dDate(row.created_at)}}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <!-- <div class="alert mb-1 no_info_radius" role="alert">
                                            <span>No Approved Institute available.</span>
                                        </div> -->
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
    props: ['base_url', 'api_token', 'company_id'],
    data(){
        return{
            table_index: 1,
            institutes: null
        }
    },
    created(){
        this.setup_urls()
		this.ajax_headers_setup()
    },
    mounted(){
        this.getInstitute()
    },
    methods:{
        view_table(val){
            this.table_index = val
        },
        getInstitute(){
            var ref=this;
            ref.wait_me('.institute')
            var jq=ref.jq();
            var url=ref.apiUrl('api/v1/admin/ajax/fetch_institutes');
            var qstr = {
                company_id: ref.company_id
            }
            jq.get(url, qstr, function(res){
                ref.institutes = res.data.added_uni
                // ref.alert(res.msg)
                ref.wait_me('.institute', 'hide')
            }).fail(function(err){
                ref.wait_me('.institute', 'hide')
                ref.alert(ref.err_msg(err), 'error');
            });
        }
    }
}
</script>

<style scoped>
    .tab-content-height{
        height: 400px !important;
        overflow-y: scroll !important;
    }
</style>