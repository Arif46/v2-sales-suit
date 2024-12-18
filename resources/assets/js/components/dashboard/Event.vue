
<template>
    <section class="box-typical box-typical-dashboard panel panel-default scrollable">
        <header class="box-typical-header">
            <div class="tbl-row">
                <div class="tbl-cell tbl-cell-title" id="table_header">
                    <!-- <h3 style="padding-left: 10px;">Events</h3> -->
                    <h3 style="padding-left: 10px;font-size: 13px !important; font-weight: bold !important;color: #625f8b;"><i class="fa fa-calendar-check-o mr-2"></i>Events</h3>
                </div>
            </div>
        </header>

        <div class="box-typical-body panel-body">
            <div v-show="!event_loadding" class="row" id="task_statistic_div">
              <div v-if="event_exists()" v-for="event in events" v-show="event.expire" class="col-md-12" id="task_statistic1" style="padding-bottom: 2.5%; padding-top: 2%;">
                <p style="font-size: 13.5px;font-weight: 600;margin:0px;">{{event.title}}</p>

                <span class="text-muted"><label class="label" style="margin-bottom: 2px; background: #dbe4ea; color: #3d5447; font-size: 10px; font-weight: 400;">{{event.event_type}}</label> <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> <span style="font-size:12px;font-weight:400;">{{event.city}}</span> <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> 

                  <span v-if="event.diff_date"> <span style="font-size: 11px; font-weight: 600;">{{event.start_date}} + {{event.diff_date}}</span></span>
                  <span v-else> <span style="font-size: 11px; font-weight: 600;">{{event.start_date}}</span></span>

                    <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> 
                    <span style="font-size:10px;font-weight:400;">{{event.created_time}}</span>
                </span>

                <span v-if="event.supervisor.name" style="display: flex; margin-top: 2px;"> 
                <!-- <img v-if="event.profile_picture" :src="event.profile_picture" alt="Picture" data-toggle="tooltip" data-placement="top" style="width: 18px;border-radius: 10px;">
                <img v-else src="/assets/img/avatar-2-64.png" alt="Picture" data-toggle="tooltip" data-placement="top" style="width: 18px;border-radius: 10px;"> -->

                <!-- <p v-if="event.supervisor.name" style="font-size: 13px; font-weight: 600; margin: 0px;color: rgb(64, 52, 58);margin-left: 7px;align-self: flex-end;"> {{event.supervisor.name}} </p>  -->
                <span class="text-muted"><i class="font-icon font-icon-user mr-1"></i>{{event.supervisor.name}}</span>
                </span>  
              </div>
              <div v-if="!event_exists()" class="col-md-12" id="task_statistic1" style="padding-bottom: 2.5%; padding-top: 2%;text-align: center;margin: 37% 0;">
                <span style="font-size: 12px; color: rgb(173, 183, 190);">No Event Available.</span>
              </div>
          </div>
          <span v-show="event_loadding" class="isLoadding"><i class="fa fa-spinner fa-pulse"></i></span>
        </div>
    </section>
</template>

<script>
    import axios from 'axios'
    export default {
       props:['baseUrl'],
    	data() {
            return {
              events: [],
              event_loadding:false
            }
          },
      methods:{
        event_exists:function(){

          var count_event=0;

          this.events.forEach(function(row){

            if(row.expire) ++count_event;

          });

          if(count_event) return true;
          return false;

        }
      },
        created() {
            var ref = this;
            ref.event_loadding = true;
            axios.get(ref.baseUrl+'/agent/event_list')
              .then(function (response) {
                ref.events = response.data.event
                ref.event_loadding = false;
              })
              .catch(function (error) {
                console.log(error);
                ref.event_loadding = true;
              });
        }
    }

</script>