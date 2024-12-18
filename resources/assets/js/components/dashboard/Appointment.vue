
<template>

    <full-calendar :events="appointments"  @eventClick="eventClick" locale="en"></full-calendar>
</template>

<script>
    import axios from 'axios'
    export default {
       props:['baseUrl'],
    	data() {
            return {
              appointments: [],
              app_loadding:false,
            }
          },
          components : {
          'full-calendar': require('vue-fullcalendar')  
          },
        created() {
          var ref = this;
          ref.app_loadding = true;
          axios.get(ref.baseUrl+'/agent/appointment_list')
            .then(function (response) {
              ref.appointments = response.data.appointments
              ref.app_loadding = false;
            })
            .catch(function (error) {
              console.log(error);
              ref.app_loadding = true;
            });
        },
         methods : {
          'eventClick' (event, jsEvent, pos) {
             modal_call('Appointments Details', event.YOUR_DATA);
          }
        },
    }

</script>