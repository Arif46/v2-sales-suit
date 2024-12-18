
<template>
    <section class="box-typical box-typical-dashboard panel panel-default scrollable">
        <header class="box-typical-header">
            <div class="tbl-row">
                <div class="tbl-cell tbl-cell-title" id="table_header">
                    <h3 style="padding-left: 10px;">Events</h3>
                </div>
            </div>
        </header>

        <div class="box-typical-body panel-body">
            <div v-show="!event_loadding" class="row" id="task_statistic_div">
              <div v-for="event in events" class="col-md-12" id="task_statistic1">
                <p style="font-size: 15px;font-weight: 600;margin:0px;">{{event.title}}</p> 
                <span class="text-muted">
                  <span> 
                    <span><i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> {{event.start_date}}</span> 
                    <span v-if="event.start_date !=event.end_date"> To {{event.end_date}}</span>
                  </span>
                  <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> {{event.city}}
                </span>
                <p v-if="event.supervisor.name" style="font-size: 15px; font-weight: 400; margin: 0px;color: #868e96;"> <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> {{event.supervisor.name}} </p>     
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