<template>
    <section class="box-typical box-typical-dashboard panel panel-default scrollable">
        <header class="box-typical-header">
            <div class="tbl-row">
                <div class="tbl-cell tbl-cell-title" id="table_header">
                    <h3 style="padding-left: 10px;">CRM Summary</h3>
                </div>
            </div>
        </header>

        <div class="box-typical-body panel-body">
            <div v-show="!crm_loadding" class="row" id="task_statistic_div">
              <div class="col-md-12" id="task_statistic1">
                <div class="row">
                  <div class="col-md-12">
                    <p style="font-size: 14px;font-weight: 600;margin:0px;">Task</p>
                  </div>
                  <div class="col-md-7">
                    <div class="progress-compact-style">
                      <div class="progress-header">
                          <div class="progress-lbl" style="font-size: 12px;font-weight: 600">Today's Task</div>
                          <div class="progress-val">{{crm.today_complete}}/{{crm.today_task}}</div>
                      </div>
                    </div>
                    <div class="progress-compact-style">
                        <div class="progress-header">
                            <div class="progress-lbl" style="font-size: 12px;font-weight: 600">Overdue</div>
                            <div class="progress-val">{{crm.overdue_task}}</div>
                        </div>
                    </div>
                  </div>
                  <div class="col-md-5">
                    <div class="big mb-2 text-center">
                        <span class="donut">{{crm.today_complete}}/{{crm.today_task}}</span>
                    </div>
                  </div>
                </div>                  
              </div>
              <div class="col-md-12" id="task_statistic1">
                <div class="row">
                  <div class="col-md-12">
                    <p style="font-size: 14px;font-weight: 600;margin:0px;">Appointment</p>
                  </div>
                  <div class="col-md-7">
                    <div class="progress-compact-style">
                      <div class="progress-header">
                          <div class="progress-lbl" style="font-size: 12px;font-weight: 600">Today's Appointment</div>
                          <div class="progress-val">{{crm.apt_done}}/{{crm.apt_today}}</div>
                      </div>
                    </div>
                    <div class="progress-compact-style">
                        <div class="progress-header">
                            <div class="progress-lbl" style="font-size: 12px;font-weight: 600">Overdue</div>
                            <div class="progress-val">{{crm.apt_overdue}}</div>
                        </div>
                    </div>
                  </div>
                  <div class="col-md-5">
                    <div class="big mb-2 text-center">
                        <span class="donut">{{crm.apt_done}}/{{crm.apt_today}}</span>
                    </div>
                  </div>
                </div>                  
              </div>

              <div class="col-md-12" id="task_statistic1">
                <div class="row">
                  <div class="col-md-12">
                    <p style="font-size: 14px;font-weight: 600;margin:0px;">Remainders</p>
                  </div>
                  <div class="col-md-7">
                    <div class="progress-compact-style">
                      <div class="progress-header">
                          <div class="progress-lbl" style="font-size: 12px;font-weight: 600">Today's Remainders</div>
                          <div class="progress-val">{{crm.rem_done}}/{{crm.rem_today}}</div>
                      </div>
                    </div>
                    <div class="progress-compact-style">
                        <div class="progress-header">
                            <div class="progress-lbl" style="font-size: 12px;font-weight: 600">Overdue</div>
                            <div class="progress-val">{{crm.rem_overdue}}</div>
                        </div>
                    </div>
                  </div>
                  <div class="col-md-5">
                    <div class="big mb-2 text-center">
                        <span class="donut">{{crm.rem_done}}/{{crm.rem_today}}</span>
                    </div>
                  </div>
                </div>                  
              </div>

          </div>
          <span v-show="crm_loadding" class="isLoadding"><i class="fa fa-spinner fa-pulse"></i></span>
        </div>
    </section>
</template>

<script>
    import axios from 'axios'
    export default {
      props:['baseUrl'],
    	data() {
            return {
              crm: [],
              crm_loadding:false
            }
          },
        created() {
            var ref = this;
            ref.crm_loadding = true;
            axios.get(ref.baseUrl+'/agent/crm_summary')
              .then(function (response) {
                ref.crm = response.data.crm
                ref.crm_loadding = false;
              })
              .catch(function (error) {
                console.log(error);
                ref.crm_loadding = true;
              });
        }
    }

</script>