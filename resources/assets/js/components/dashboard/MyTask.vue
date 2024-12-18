<template>
    <section class="box-typical box-typical-dashboard panel panel-default scrollable">
        <header class="box-typical-header">
            <div class="tbl-row">
                <div class="tbl-cell tbl-cell-title" id="table_header">
                    <!-- <h3 style="padding-left: 10px;">Today's Task</h3> -->
                    <h3 style="padding-left: 10px;font-size: 13px !important; font-weight: bold !important;color: #625f8b;"><i class="fa fa-tasks mr-2"></i>Today's Task
                      <!-- <div class="progress-val" style="color: #919fa9;font-weight: 400;display: inline;margin-left: 5px;">1/5</div> -->
                    </h3>
                </div>
            </div>
        </header>

        <div class="box-typical-body panel-body">
            <div v-show="!task_loadding" class="contact-row-list">
                <article v-for="task in tasks" class="contact-row" style="padding: 6px 15px 6px 11px">
                    <div class="user-card-row">
                        <div class="tbl-row">
                            <div class="tbl-cell" style="display: -webkit-inline-box;">
                                <p class="user-card-row-mail mr-1">

                                <!-- <i v-if="task.overdue" class="fa fa-tasks mr-1" style="color: red;font-size: initial;margin-top: 5px;margin-right: 7px;"></i>
                                 <template v-else>
                                  <i v-if="task.status ===1" class="fa fa-tasks mr-1" style="color: #fdad2a;font-size: initial;margin-top: 5px;margin-right: 7px;"></i>
                                 <i v-if="task.status ===2" class="fa fa-tasks mr-1" style="color: #00a8ff;font-size: initial;margin-top: 5px;margin-right: 7px;"></i>
                                 <i v-if="task.status ===3" class="fa fa-tasks mr-1" style="color: rgb(206, 116, 118);font-size: initial;margin-top: 5px;margin-right: 7px;"></i>
                                 </template> --> 

                                

                                 </p>
                                 <p class="user-card-row-mail">
                                  <!-- <a v-bind:href="baseUrl+'/agent/leads/full-profile/'+task.lead_id" target="_blank" style="line-height: 19px;">
                                    <div class="progress-lbl" style="font-size: 12px; font-weight: 600; color: rgb(98, 95, 139);">{{task.title}}</div>
                                  </a> -->
                                  <span class="progress-lbl" style="font-size: 12px; font-weight: 600; color: rgb(98, 95, 139);line-height: 2;">
                                    <a v-if="task.lead_id" v-bind:href="baseUrl+'/agent/leads/full-profile/'+task.lead_id" target="_blank" style="line-height: 19px;">
                                      {{task.title}}
                                    </a>
                                    <a v-else v-bind:href="baseUrl+'/agent/tasks'" target="_blank" style="line-height: 19px;">
                                      {{task.title}}
                                    </a>
                                  </span><br>
                                   <span class="progress-lbl" style="font-size: 12px; font-weight: 400;">
                                    

                                    <!-- <i v-if="task.file_no" class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
                                    <a v-bind:href="baseUrl+'/agent/leads/full-profile/'+task.lead_id" target="_blank">{{task.file_no}}</a> -->
                                    
                                    <!-- <i v-if="task.task_date" class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> -->
                                    <!-- <i v-if="task.task_date" class="fa fa-calendar-check-o tooltips" data-original-title="Task Date" style="color: gray; font-size: 11px;"></i> -->

                                    <!-- <label v-if="task.status ===1" class="label tooltips" style="width: 9px;height: 9px;border-radius: 50%;background: #fdad2a;line-height: 1.2px;" data-original-title="Pending">&nbsp;</label> -->
                                    <div v-if="task.status ===1" class="tooltips" data-original-title="Pending" style="background: #fdad2a;height: 9px;width: 3px;display: inline-block;"></div>
                                    <!-- <label v-if="task.status ===2" class="label tooltips" style="width: 9px;height: 9px;border-radius: 50%;background: #00a8ff;line-height: 1.2px;" data-original-title="In Process">&nbsp;</label> -->
                                    <div v-if="task.status ===2" class="tooltips" data-original-title="In Process" style="background: #00a8ff;height: 9px;width: 3px;display: inline-block;"></div>
                                    <!-- <label v-if="task.status ===3" class="label tooltips" style="width: 9px;height: 9px;border-radius: 50%;background: rgb(206, 116, 118);line-height: 1.2px;" data-original-title="Paused">&nbsp;</label> -->
                                    <div v-if="task.status ===3" class="tooltips" data-original-title="Paused" style="background: rgb(206, 116, 118);height: 9px;width: 3px;display: inline-block;"></div>
                                    <!-- <label v-if="task.status ===4" class="label label-success tooltips" style="width: 9px;height: 9px;border-radius: 50%;line-height: 1.2px;" data-original-title="Completed">&nbsp;</label> -->
                                    <div v-if="task.status ===4" class="tooltips" data-original-title="Completed" style="background: #46c35f;height: 9px;width: 3px;display: inline-block;"></div>

                                    <!-- <span style="font-size: 12px; color: rgb(173, 183, 190);font-weight: 400;">{{task.task_date}}</span> -->
                                    <span v-if="task.overdue" class="progress-lbl" style="font-size: 12px; font-weight: 400; color: rgb(98, 95, 139);">{{task.task_date}}</span>
                                    <span v-else class="progress-lbl" style="font-size: 12px; font-weight: 400; color: rgb(98, 95, 139);">{{task.creator}}</span>

                                    <!-- <i v-if="task.status" class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> -->
                                    <!-- <label v-if="task.status ===1" class="label tooltips" style="width: 9px;height: 9px;border-radius: 50%;background: #fdad2a;line-height: 1.2px;" data-original-title="Pending">&nbsp;</label>
                                    <label v-if="task.status ===2" class="label tooltips" style="width: 9px;height: 9px;border-radius: 50%;background: #00a8ff;line-height: 1.2px;" data-original-title="In Process">&nbsp;</label>
                                    <label v-if="task.status ===3" class="label tooltips" style="width: 9px;height: 9px;border-radius: 50%;background: rgb(206, 116, 118);line-height: 1.2px;" data-original-title="Paused">&nbsp;</label>
                                    <label v-if="task.status ===4" class="label label-success tooltips" style="width: 9px;height: 9px;border-radius: 50%;line-height: 1.2px;" data-original-title="Completed">&nbsp;</label> -->

                                    <!-- <i v-if="task.overdue" class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> -->
                                    <span v-if="task.overdue" class="badge" style="background: #d73535;font-weight: 300;letter-spacing: .5px;border-radius: 10px;">Overdue</span>
                                    <label v-if="task.status ===2" class="label" style="margin-bottom: 2px; background: #00a8ff; color: #fff; font-size: 80%; font-weight: 300; padding-top: 3px;">In Process</label>
                                  </span>
                                 </p>
                                 
                            </div>
                        </div>
                    </div>
                </article>
            </div>
            <span v-show="task_loadding" class="isLoadding"><i class="fa fa-spinner fa-pulse"></i></span>
        </div>
    </section>
</template>

<script>
    import axios from 'axios'
    export default {
      props:['baseUrl'],
      data() {
            return {
              tasks: [],
              task_loadding:false
            }
          },
        created() {
            var ref = this;
            ref.task_loadding = true;
            axios.get(ref.baseUrl+'/agent/my_task')
              .then(function (response) {
                ref.tasks = response.data.tasks
                ref.task_loadding = false;
              })
              .catch(function (error) {
                console.log(error);
                ref.task_loadding = true;
              });
        }
    }

</script>