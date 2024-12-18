<template>
    <section class="box-typical box-typical-dashboard panel panel-default scrollable">
        <header class="box-typical-header">
            <div class="tbl-row">
                <div class="tbl-cell tbl-cell-title" id="table_header">
                    <h3 style="padding-left: 10px;">Top Performer</h3>
                </div>
            </div>
        </header>

        <div class="box-typical-body panel-body">
            <div v-show="!tp_loadding" class="row" id="task_statistic_div">
              <div v-for="tp in top_performer" class="col-md-12" id="task_statistic1">
                <div class="row">
                  <div class="col-md-12">
                    <p style="font-size: 14px;font-weight: 600;margin:0px;">{{tp.name}}</p>
                  </div>
                  <div class="col-md-12">
                    <div class="progress-compact-style">
                      <div class="progress-header">
                          <div class="progress-lbl" style="font-size: 12px;font-weight: 600">Total Lead Created</div>
                          <div class="progress-val">{{tp.total}}</div>
                      </div>
                    </div>
                  </div>
                  <!-- <div class="col-md-5">
                    <div class="profile-card-photo">
                        <img :src="tp.profile_picture" alt="img">                        
                    </div>
                  </div> -->
                </div>                  
              </div>
          </div>
          <span v-show="tp_loadding" class="isLoadding"><i class="fa fa-spinner fa-pulse"></i></span>
        </div>
    </section>
</template>

<script>
    import axios from 'axios'
    export default {
      props:['baseUrl'],
    	data() {
            return {
              top_performer: [],
              tp_loadding:false
            }
          },
        created() {
            var ref = this;
            ref.tp_loadding = true;
            axios.get(ref.baseUrl+'/agent/top_performer')
              .then(function (response) {
                ref.top_performer = response.data.top_performer
                ref.tp_loadding = false;
              })
              .catch(function (error) {
                console.log(error);
                ref.tp_loadding = true;
              });
        }
    }

</script>