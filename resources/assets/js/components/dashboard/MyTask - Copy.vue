<template>
    <section class="box-typical box-typical-dashboard panel panel-default scrollable">
        <header class="box-typical-header">
            <div class="tbl-row">
                <div class="tbl-cell tbl-cell-title" id="table_header">
                    <!-- <h3 style="padding-left: 10px;">Today's Task</h3> -->
                    <h3 style="padding-left: 10px;font-size: 13px !important; font-weight: bold !important;color: #625f8b;"><i class="fa fa-tasks mr-2"></i>Today's Task</h3>
                </div>
            </div>
        </header>

        <div class="box-typical-body panel-body">
            <div v-show="!task_loadding" class="contact-row-list">
                <article v-for="task in tasks" class="contact-row" style="padding: 15px 15px 15px 11px">
                    <div class="user-card-row">
                        <div class="tbl-row">
                            <div class="tbl-cell" style="display: -webkit-inline-box;">
                                <p class="user-card-row-mail mr-1">

                                <i v-if="task.overdue" class="fa fa-tasks mr-1" style="color: red;font-size: initial;margin-top: 5px;margin-right: 7px;"></i>
                                 <template v-else>
                                  <i v-if="task.status ===1" class="fa fa-tasks mr-1" style="color: #fdad2a;font-size: initial;margin-top: 5px;margin-right: 7px;"></i>
                                 <i v-if="task.status ===2" class="fa fa-tasks mr-1" style="color: #00a8ff;font-size: initial;margin-top: 5px;margin-right: 7px;"></i>
                                 <i v-if="task.status ===3" class="fa fa-tasks mr-1" style="color: rgb(206, 116, 118);font-size: initial;margin-top: 5px;margin-right: 7px;"></i>
                                 </template> 

                                

                                 </p>
                                 <p class="user-card-row-mail">
                                   {{task.title}}<br>
                                   <span class="progress-lbl" style="font-size: 12px; font-weight: 400;">
                            
                                    <!-- <label class="label" style="margin-bottom: 2px; background: #dbe4ea; color: #3d5447; font-size: 10px; font-weight: 400;">{{task.file_no}}</label> -->
                                    <!-- <a v-bind:href="baseUrl+'/agent/leads/full-profile/'+task.lead_id"><span class="font-icon font-icon-user tooltips" v-bind:title="task.file_no" style="color: #625f8b;"></span></a> -->
                                    
                                    <!-- <span v-if="task.status ===1" style="color: #fdad2a;">Pending</span>
                                    <span v-if="task.status ===2" style="color: #00a8ff;">In Process</span>
                                    <span v-if="task.status ===3" style="color: orange;">Hold</span>
                                    <span v-if="task.status ===4" style="color: lightgrey;">Finished</span> -->

                                    <!-- <span v-if="task.status ===1" class="label" style="background: #fdad2a;font-size: 10px;font-weight: 400;">Pending</span> -->
                                    <label v-if="task.status ===1" class="label tooltips" style="width: 9px;height: 9px;border-radius: 50%;background: #fdad2a;line-height: 1.2px;" data-original-title="Pending">&nbsp;</label>
                                    <!-- <span v-if="task.status ===2" class="label" style="background: #00a8ff;font-size: 10px;font-weight: 400;">In Process</span> -->
                                    <label v-if="task.status ===2" class="label tooltips" style="width: 9px;height: 9px;border-radius: 50%;background: #00a8ff;line-height: 1.2px;" data-original-title="In Process">&nbsp;</label>
                                    <!-- <span v-if="task.status ===3" class="label" style="background: rgb(206, 116, 118);font-size: 10px;font-weight: 400;">Paused</span> -->
                                    <label v-if="task.status ===3" class="label tooltips" style="width: 9px;height: 9px;border-radius: 50%;background: rgb(206, 116, 118);line-height: 1.2px;" data-original-title="Paused">&nbsp;</label>
                                    <!-- <span v-if="task.status ===4" class="label label-success" style="font-size: 10px;font-weight: 400;">Completed</span> -->
                                    <label v-if="task.status ===4" class="label label-success tooltips" style="width: 9px;height: 9px;border-radius: 50%;line-height: 1.2px;" data-original-title="Completed">&nbsp;</label>

                                    <i v-if="task.file_no" class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
                                    <a v-bind:href="baseUrl+'/agent/leads/full-profile/'+task.lead_id" target="_blank">{{task.file_no}}</a>
                                    
                                    <i v-if="task.task_date" class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
                                    <i v-if="task.task_date" class="fa fa-calendar-check-o tooltips" data-original-title="Task Date" style="color: gray; font-size: 11px;"></i>
                                    <!-- <span class="text-muted" style="font-size: 10px; font-weight: 400;color: #868c8e; display: inline-block;">{{task.task_date}}</span> -->
                                    <span style="font-size: 12px; color: rgb(173, 183, 190);font-weight: 400;">{{task.task_date}}</span>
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