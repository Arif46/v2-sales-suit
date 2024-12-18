<template>
    <section class="box-typical box-typical-dashboard panel panel-default scrollable">
        <header class="box-typical-header">
            <div class="tbl-row">
                <div class="tbl-cell tbl-cell-title" id="table_header" style="padding: 7px 11px;">
                    <!-- <h3>Most Recent 10 Leads</h3> -->
                    <h3 style="font-size: 13px !important; font-weight: bold !important;color: #625f8b;"><span class="font-icon font-icon-user mr-2"></span>Most Recent 10 Leads</h3>
                </div>
            </div>
        </header>

        <div class="box-typical-body panel-body" style="height: 593px;">
            <div class="top_application">
                   <div v-if="!lead_loadding" class="app-content">
                        <div class="student_list">
                            <div class="top-head">
                                <div class="bordered-box">
                                    <div class="inner-box box-1" style="color: rgb(98, 95, 139);">SL</div>
                                    <div class="inner-box box-2" style="color: rgb(98, 95, 139);">Lead Ref</div>
                                    <div class="inner-box box-3" style="color: rgb(98, 95, 139);">Counsellor</div>
                                    <div class="inner-box box-4" style="color: rgb(98, 95, 139);">Client Info</div>
                                    <div class="inner-box box-5" style="color: rgb(98, 95, 139);">Level</div>
                                    <div class="inner-box box-6" style="color: rgb(98, 95, 139);">Destination</div>
                                    <div class="inner-box box-7 text-center" style="color: rgb(98, 95, 139);">Stages</div>
                                    <div class="inner-box box-8 text-center" style="color: rgb(98, 95, 139);">Payment</div>
                                </div>
                            </div>
                            <div v-if="leads.length >0" v-for="(row,index) in leads" class="bottom-box">
                                <div class="bordered-box">
                                    <div class="inner-box box-1" style="color: rgb(98, 95, 139);">{{++index}}</div>
                                    <div class="inner-box box-2" style="color: rgb(98, 95, 139);">
                                        <a :href="row.profile_url" target="_blank" class="link_hover">{{row.query_number}}
                                            </a>
                                        <br/>
                                        
                                        <div v-if="row.file_number !=null">
                                            <!-- <a :href="row.profile_url" target="_blank">{{ row.file_number }}
                                            </a> -->
                                            {{ row.file_number }}
                                        </div>
                                    </div>
                                    <div class="inner-box box-3">
                                        <div class="img_box">
                                            <img v-if="row.profile_picture" id="blah" class="circle_img tooltips" :src="row.profile_picture" alt="Picture" data-toggle="tooltip" data-placement="top" style="width: 25px; height: 25px;" :title="row.s_given_name+' '+row.s_family_name">
                                            <img v-else id="blah" class="circle_img tooltips" src="/assets/img/avatar-2-64.png" alt="Picture" data-toggle="tooltip" data-placement="top" :title="row.s_given_name+' '+row.s_family_name" style="width: 25px; height: 25px;">
                                        </div>
                                    </div>
                                   <div class="inner-box box-4" style="color: rgb(98, 95, 139);">
                                       {{ row.given_name }} {{ row.family_name }}
                                    </div>
                                    <div class="inner-box box-5">
                                        <label style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 10px;" class="label">{{ row.level }}</label>
                                        <div>
                                            <i v-for="i in 3" style="color: #cccccc;" :class="i<=row.interest ? 'text-warning' : ''" class="fa fa-star"></i>
                                        </div>
                                    </div>
                                    <div class="inner-box box-6 text-center">
                                        <div class="img_box">
                                            <img v-for="c_row in row.country" :src="c_row.icon" class="circle_img tooltips" style="width: 20px;height: 20px;border: 1.5px solid #fff;">
                                        </div>
                                    </div>
                                    <div class="inner-box box-7 text-center" style="color: rgb(98, 95, 139);">{{row.step_completed }}/12</div>
                                    <div class="inner-box box-8 text-center">
                                        <span v-if="row.payment_status" class="tick_icon">
                                                <!-- <i v-if="row.payment_status ===2" class="fa fa-warning text-warning tooltips" title="Payment Due"></i>
                                                <i v-if="row.payment_status ===3" class="fa fa-check-circle tooltips" title="Paid"></i> -->


                                            <img v-if="row.payment_status ===2" v-bind:src="base_url+'/assets/custom/img/icons/Due.png'" alt="Payment Due" data-toggle="tooltip" title="Payment Due" data-placement="top" style="width: 20px;"/>
                                            <img v-if="row.payment_status ===3" v-bind:src="base_url+'/assets/custom/img/icons/Paid.png'" alt="Paid" data-toggle="tooltip" title="Paid" data-placement="top" style="width: 20px;"/>
                                            <img v-if="row.payment_status ===1" v-bind:src="base_url+'/assets/custom/img/icons/Free.png'" alt="Free" data-toggle="tooltip" title="Free" data-placement="top" style="width: 20px;"/>
                                        </span>

                                    </div>
                                </div>
                            </div> 
                            <p v-else class="text-center text-warning">Not data found !</p>                           
                        </div>
                   </div>

                <span v-show="lead_loadding" class="isLoadding"><i class="fa fa-spinner fa-pulse"></i></span>
                </div>
        </div>
    </section>
</template>

<script>
    import axios from 'axios'
    export default {
        props:['baseUrl'],
    	data() {
            return {
              leads: [],
              lead_loadding:false,
              base_url:'',
            }
          },
        created() {
            var ref = this;
            ref.base_url = ref.baseUrl;
            ref.lead_loadding = true;
            axios.get(ref.baseUrl+'/agent/lead_report')
              .then(function (response) {
                ref.leads = response.data.lead
                ref.lead_loadding = false;
              })
              .catch(function (error) {
                console.log(error);
                ref.lead_loadding = true;
              });
        },
    	methods:{
    		
    	}
    }

</script>