<template>
<div>
  <div class="row">
    <div class="col text-right">
      <small class="text-primary hand" @click="open_setup_tutorial_modal()">
        <i class="fa fa-play-circle-o fa-lg" aria-hidden="true"></i>
        Setup Tutorial
      </small>
    </div>
  </div>
  <div class="row">
      <div class="col" style="/*background-image: url('https://images.squarespace-cdn.com/content/v1/55272b26e4b0bfc7b23ada21/1428682701837-4WVLTD1EFZZMSFHR9T3W/ke17ZwdGBToddI8pDm48kO_kyPPqprA0syPzXPZY-MMUqsxRUqqbr1mOJYKfIPR7LoDQ9mXPOjoJoqy81S2I8N_N4V1vUb5AoIIIbLZhVYxCRW4BPu10St3TBAUQYVKcNOYUHvgViDx4Ex6RvIevDif7938sCB0h58fG-KPDSbRMnFy907XA336MibBRMJZE/banner-orange.png');*/background-size: cover;min-height: 100px;">
          <div style="padding: 12px 0px 12px 0px;">
            <div class="card p-3" style="border-color: #f2f3f5;">
          <span class="d-block mb-2">Hi, <strong v-html="agentName" style="text-transform: capitalize;"></strong></span>
          <span style="font-size: 14.5px;letter-spacing: .3px;font-variant-caps: unicase;">Welcome to SAMS Global which allows seamless integration and interaction between students, agents and universities. It brings efficiencies into student recruitment and enrollment processes, simplifies the entire student recruitment, application management and communication processes.</span>
          <strong class="d-block text-success mt-4">
              Please configure the following stages
          </strong>
          </div>
          </div>
      </div>
  </div>
  <div class="row">

    <div class="col">
      <div class="setup-step-div hand" v-bind:class="active(setup_status.apply_preference_setup_status, 'completed')" v-on:click="open_apply_preference_setup_modal()">
        <div class="row">
          <div class="col text-center">
              <i class="fa fa-list-alt fa-2x" aria-hidden="true"></i>             
              <h6 class="mb-0 mt-1"><strong>Preference Setup</strong></h6>             
          </div>
        </div>
      </div>
    </div>

    <div class="col">
      <div class="setup-step-div hand" v-bind:class="active(setup_status.office_setup_status, 'completed')" v-on:click="open_office_setup_modal">
        <div class="row">
          <div class="col text-center">
              <i class="fa fa-building-o fa-2x" aria-hidden="true"></i>             
              <h6 class="mb-0 mt-1"><strong>Office Setup</strong></h6>             
          </div>
        </div>
      </div>
    </div>

    <div class="col">
      <div class="setup-step-div" v-bind:class="active(setup_status.market_country_setup_status, 'completed')">
        <div class="row">
          <div class="col text-center">
            <a v-bind:href="baseUrl+'/agent/manage-market-countries'">
              <i class="fa fa-globe fa-2x"></i>              
              <h6 class="mb-0 mt-1"><strong>Market Country</strong></h6>
            </a>              
          </div>
        </div>
      </div>
    </div>

    <div class="col" v-if="show_institutes_setup">
      <div class="setup-step-div" v-bind:class="active(setup_status.institute_setup_status, 'completed')">
        <div class="row">
          <div class="col text-center">
            <a v-bind:href="baseUrl+'/agent/agent-universities'">
              <i class="fa fa-university fa-2x"></i>              
              <h6 class="mb-0 mt-1"><strong>University and College</strong></h6>
            </a>              
          </div>
        </div>
      </div>
    </div>

    <div class="col" v-if="show_institutes_setup">
      <div class="setup-step-div" v-bind:class="active(setup_status.institute_group_setup_status, 'completed')">
        <div class="row">
          <div class="col text-center">
            <a v-bind:href="baseUrl+'/agent/agent-university-groups'">
              <i class="fa fa-sitemap fa-2x"></i>              
              <h6 class="mb-0 mt-1"><strong>Pathway Providers</strong></h6>
            </a>              
          </div>
        </div>
      </div>
    </div>

  </div>

  <div class="row mt-3" v-if="is_overall_setup_completed">
    <div class="col">
      <a :href="baseUrl+'/agent/dashboard'">
        <strong class="text-success">Initial setup is completed you can continue with dashboard.</strong>
      </a>
    </div>
  </div>

  <vue-modal modal-id="office_setup_modal" modal-title="Office Initial Setup">
    <div class="white-box" id="time_setup" v-show="office_setup.flag.time_setup">
      
      <div class="row">
        <div class="col-md-7 form-group">
          <label class="form-label semibold" for="">
            Select Local Timezone
            <span class="text-danger">*</span>
          </label>
          <v-select :options="resource.time_zones" :reduce="name => name.code" label="name" placeholder="Select Timezone" v-model="office_setup.form.timezone"></v-select>
        </div>
        <div class="col form-group">
          <label class="form-label semibold" for="">
            Working Hour            
            <span class="text-danger">*</span>
          </label>
          <div class="form-row">
            <div class="col">
              <flat-pickr
                v-model="office_setup.form.working_hour.start"
                :config="flat_pickr.config"                                                          
                class="form-control form-control-sm" 
                placeholder="Start Time">
              </flat-pickr>
            </div>
            <div class="col">
              <flat-pickr
                v-model="office_setup.form.working_hour.end"
                :config="flat_pickr.config"                                                          
                class="form-control form-control-sm" 
                placeholder="End Time">
              </flat-pickr>
            </div>
          </div>
        </div>
      </div>

      <div style="display: flex;">
        <div class="form-group" style="width: 19%;padding-top: 5px;margin-bottom: 9px;">
          <label class="form-label semibold" for="">Select Weekly Holidays</label>
        </div>
        <div class="form-group" style="width: 81%;margin-bottom: 9px;">
          <div class="pretty p-default" v-for="row in resource.holidays">
              <input type="checkbox" name="holiday" v-bind:value="row" v-model="office_setup.form.holiday"/>
              <div class="state p-primary">
                  <label v-html="row"></label>
              </div>
          </div>
        </div>
      </div>
    </div>

    <div class="white-box my-1" id="contact_setup" v-show="office_setup.flag.time_setup">

      <div class="row">
        <div class="col form-group">
          <label class="form-label semibold">
            Office Mobile Number            
            <span class="text-danger">*</span>
          </label>
          <div class="form-row">
            <div class="col-md-5">
              <v-select :options="resource.country_calling_codes" placeholder="Code" v-model="office_setup.form.contact_details.mob_code"></v-select>
            </div>
            <div class="col-md-7">
              <input type="text" class="form-control form-control-sm" v-model="office_setup.form.contact_details.mobile" placeholder="Insert Mobile Number">
            </div>
          </div>
        </div>
        <div class="col form-group">
          <label class="form-label semibold">
            Office Telephone Number            
            <span class="text-danger">*</span>
          </label>
          <div class="form-row">
            <div class="col-md-5">
              <v-select :options="resource.country_calling_codes" placeholder="Code" v-model="office_setup.form.contact_details.phone_code"></v-select>
            </div>
            <div class="col-md-7">
              <input type="text" class="form-control form-control-sm" v-model="office_setup.form.contact_details.phone" placeholder="Insert Telephone Number">
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="header_div">
      <div class="box_header">Upload Your Business Logo <small class="text-muted" style="display: inline-block;">( w: 85px x h: 65px )</small></div>
      <div class="line_left">&nbsp;</div>
      <div class="line_right">&nbsp;</div>
    </div>

    <div class="white-box my-1" id="time_setup" v-show="office_setup.flag.time_setup">
      <div class="row">
        <div class="col form-group">
          <!-- <input type="file" class="form-control-file" ref="logo"> -->
          <input type="file" class="form-control" ref="logo">
        </div>
      </div>
    </div>

    <div class="header_div">
      <div class="box_header">Configure Your Social Media Channel</div>
      <div class="line_left">&nbsp;</div>
      <div class="line_right">&nbsp;</div>
    </div>

    <div class="white-box mt-1" id="contact_setup" v-show="office_setup.flag.time_setup">

      <div class="form-row">
        <div class="form-group col">
            <label class="form-label semibold">Website</label>
            <div class="input-group input-group-sm">
                <div class="input-group-addon">
                    <i class="fa fa-globe"></i>
                </div>
                <input type="text" class="form-control" placeholder="ex. http://www.example.com" v-model="office_setup.form.contact_details.website"/>
            </div>
        </div>

        <div class="form-group col">
            <label class="form-label semibold" for="facebook">
                Facebook
            </label>
            <div class="input-group input-group-sm">
                <div class="input-group-addon">
                    <i class="fa fa-facebook"></i>
                </div>
                <input type="text" class="form-control" placeholder="ex. http://www.facebook.com/username" v-model="office_setup.form.contact_details.facebook"/>
            </div>
        </div>

        <div class="form-group col">
            <label class="form-label semibold" for="twitter">
                Twitter
            </label>
            <div class="input-group input-group-sm">
                <div class="input-group-addon">
                    <i class="fa fa-twitter"></i>
                </div>
                <input type="text" class="form-control" placeholder="ex. http://www.twitter.com/#!/username" v-model="office_setup.form.contact_details.twitter"/>
            </div>
        </div>

      </div>

      <div class="form-row">

        <div class="form-group col">
          <label class="form-label semibold" for="linkedin">
              Linkedin
          </label>
          <div class="input-group input-group-sm">
              <div class="input-group-addon">
                  <i class="fa fa-linkedin"></i>
              </div>
              <input type="text" class="form-control" placeholder="ex. http://www.linkedin.com/in..." v-model="office_setup.form.contact_details.linkedin"/>
          </div>
        </div>

        <div class="form-group col">
          <label class="form-label semibold" for="youtube">
              Youtube
          </label>
          <div class="input-group input-group-sm">
              <div class="input-group-addon">
                  <i class="fa fa-youtube"></i>
              </div>
              <input type="text" class="form-control" placeholder="ex. http://www.youtube.com/user/example" v-model="office_setup.form.contact_details.youtube"/>
          </div>
        </div>

        <div class="form-group col">
            <label class="form-label semibold" for="instagram">
                Instagram
            </label>
            <div class="input-group input-group-sm">
                <div class="input-group-addon">
                    <i class="fa fa-instagram"></i>
                </div>
                <input type="text" class="form-control" placeholder="ex. http://www.instagram.com/username" v-model="office_setup.form.contact_details.instagram"/>
            </div>
        </div>
        
      </div>

      <div class="form-row">

        <div class="form-group col">
            <label class="form-label semibold" for="whatsapp">
                Whatsapp
            </label>
            <div class="input-group input-group-sm">
                <div class="input-group-addon">
                    <i class="fa fa-whatsapp"></i>
                </div>
                <input type="text" class="form-control" placeholder="XXX XXX XXXX" v-model="office_setup.form.contact_details.whatsapp"/>
            </div>
        </div>
        <div class="form-group col">
            <label class="form-label semibold" for="viber">
                Viber
            </label>
            <div class="input-group input-group-sm">
                <div class="input-group-addon">
                    <i class="fa fa-viber"></i>
                </div>
                <input type="text" class="form-control" placeholder="XXX XXX XXXX" v-model="office_setup.form.contact_details.viber"/>
            </div>
        </div>
        <div class="form-group col">
            <label class="form-label semibold" for="skype">
                Skype
            </label>
            <div class="input-group input-group-sm">
                <div class="input-group-addon">
                    <i class="fa fa-skype"></i>
                </div>
                <input type="text" class="form-control" placeholder="ex. example_skypeId0" v-model="office_setup.form.contact_details.skype"/>
            </div>
        </div>

      </div>
      
    </div>
    <div class="row">
        <div class="col form-group text-right mb-0 mt-3">
          <button class="btn btn-sm btn-primary" v-on:click="save_initial_office_setup()">
            <i class="fa fa-save" aria-hidden="true"></i>
            Save
          </button>
        </div>
      </div>

  </vue-modal>

  <vue-modal modal-id="apply_preference_setup_modal" modal-title="Preference Setup">
    
    <div class="white-box">
      
      <div class="row">
        <div class="col">

          <div class="form-group">
            <label class="form-label semibold" for="">Please choose your preference form below</label>
            <div class="pretty p-default d-block mt-3">
                <input type="radio" name="apply_preference_status" value="1" v-model="apply_preference.form.apply_preference_status"/>
                <div class="state p-primary">
                    <label>I have agreement with Universities directly.</label>
                </div>
            </div>
            <div class="pretty p-default d-block mt-3">
                <input type="radio" name="apply_preference_status" value="2" v-model="apply_preference.form.apply_preference_status"/>
                <div class="state p-primary">
                    <label>I do not have agreement with Universities so want to apply through SAMS Global.</label>
                </div>
            </div>
            <div class="pretty p-default d-block mt-3">
                <input type="radio" name="apply_preference_status" value="3" v-model="apply_preference.form.apply_preference_status"/>
                <div class="state p-primary">
                    <label>I do have agreement with Universities and also want to apply through SAMS Global.</label>
                </div>
            </div>
          </div>

        </div>
      </div>

    </div>

    <div class="row">
      <div class="col form-group text-right mb-0 mt-3">
        <button class="btn btn-sm btn-primary" v-on:click="save_apply_preference_setup()">
          <i class="fa fa-save" aria-hidden="true"></i>
          Save
        </button>
      </div>
    </div>

  </vue-modal>

  <vue-modal modal-id="setup_tutorial_modal" modal-title="Setup Tutorial">
      
    <div class="row">
      <div class="col">

        <video width="768" controls ref='setup_tutorial'>
          <source :src="baseUrl+'/uploads/video_file/initial_setup_tutorial.mp4'" type="video/mp4">
          Your browser does not support the video tag.
        </video>

      </div>
    </div>

  </vue-modal>

</div>
</template>

<script>

  export default {
    components:{},
    props:['baseUrl', 'agentName'],
    data:function(){
      return {
        resource:{
          time_zones:[],
          holidays:['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
          country_calling_codes:[]
        },
        apply_preference:{
          form:{}
        },
        office_setup:{
          form:{},
          flag:{
            time_setup:true
          }
        },
        setup_status:{
          apply_preference_setup_status:null,
          office_setup_status:null,
          market_country_setup_status:null,
          institute_setup_status:null,
          institute_group_setup_status:null
        },
        flat_pickr:{
          config:{
            enableTime: true,
            noCalendar: true,
            dateFormat: "h:iK",
          }
        }
      }
    },
    methods:{
      reset_form:function(){

        this.apply_preference.form={
          apply_preference_status:''
        }

        this.office_setup.form={
          id:'',
          timezone:'',
          working_hour:{
            start:'',
            end:''
          },
          holiday:[],
          contact_details:{
            mob_code:'',
            mobile:'',
            phone_code:'',
            phone:'',
            whatsapp:'',
            viber:'',
            website:'',
            facebook:'',
            twitter:'',
            linkedin:'',
            youtube:'',
            instagram:'',
            skype:''
          }
        }

        this.office_setup.flag.time_setup=true;

      },
      reset_data:function(){

        var ref=this;

        ref.fetch_remote(ref.baseUrl+'/agent/ajax-get/initial_setup_resources', function(res){
          ref.resource.time_zones=res.data.time_zones;
          ref.resource.country_calling_codes=res.data.country_calling_codes;
          ref.office_setup.form=res.data.office_info;
          ref.setup_status=res.data.setup_status;
        });

      },
      open_office_setup_modal:function(){
        $('#office_setup_modal').modal('show');
      },
      save_initial_office_setup:function(){
        var ref=this;
        var form_ref=ref.office_setup.form;

        ref.submit_form(ref.baseUrl+'/agent/ajax-form/save_initial_office_setup', form_ref,
          function(res){

            var files=new FormData();
            files.append('id', form_ref.id);

            if(ref.$refs.logo.value){
              files.append('logo', ref.$refs.logo.files[0]);
            }

            /*
            if(ref.$refs.cover_photo.value){
              files.append('cover', ref.$refs.cover_photo.files[0]);
            }
            */

            ref.submit_form(ref.baseUrl+'/agent/ajax-form/upload_office_images', files);

            ref.$refs.logo.value='';
            //ref.$refs.cover_photo.value='';
            $('#office_setup_modal').modal('hide');

        });

      },
      open_apply_preference_setup_modal:function(){

        this.apply_preference.form.apply_preference_status=this.setup_status.apply_preference_setup_status;

        $('#apply_preference_setup_modal').modal('show');

      },
      save_apply_preference_setup:function(){

        var ref=this;
        var form_ref=ref.apply_preference.form;

        ref.submit_form(ref.baseUrl+'/agent/ajax-form/save_apply_preference_setup', form_ref, function(res){
          $('#apply_preference_setup_modal').modal('hide');

        });

      },
      open_setup_tutorial_modal:function(){

        $('#setup_tutorial_modal').modal('show');
        this.$refs.setup_tutorial.play();

      }
    },
    computed:{
      show_institutes_setup:function(){

        var ref=this;
        var status=ref.cn(ref, 'setup_status.apply_preference_setup_status', false);

        if(status && status!=2) return true;
        return false

      },
      is_overall_setup_completed:function(){

        var ref=this;
        var completed=true;

        for(status in ref.setup_status){
          if(!ref.setup_status[status]){
            completed=false;
            break;
          }
        }

        if(completed){
          ref.submit_form(ref.baseUrl+'/agent/ajax-form/complete_initial_overall_setup');
        }

        return completed;

      }
    },
    mounted:function(){

      var ref=this;

      $('.modal').on('hidden.bs.modal', function (e){
        ref.reset_form();
        ref.reset_data();
        ref.$refs.setup_tutorial.pause();
      })

    },
    created:function(){

      var ref=this;
      ref.reset_form();
      ref.reset_data();

    }
  }
</script>

<style>
  a{
    color: inherit;
  }
  .setup-step-div{
      margin-top: 15px;
      background: #fff;
      padding:12px;
      border-radius: 10px;
      min-height: 76px;
      color: #63A1FF;
  }

  .white-box{
    background: #fff;
    border-radius: 5px;
    padding: 10px;
  }

  .form-label{
    font-size: 12px;
    font-weight: 500;
    color: #9b9b9b;
  }

  .completed{
    background-color: #28a745;
    color: #f1f1f1;
  }
  .form-control{
    font-size: 13px;
  }
  [placeholder], input[placeholder] {
      color: #8e9fa7;
      font-size: 13px;
  }
  .pretty{
    font-size: small;
  }
  .pretty .state label{
    font-weight: 600;
  }
  .vs__selected {
    font-size: 12px !important;
  }
  .form-control-sm{
    line-height: 2;
  }
  .flatpickr-input[readonly]{
    font-size: 12px;
  }
  .input-group-sm>.form-control{
    font-size: 12px;
  }
  .vs__search, .vs__search:focus{
    line-height: 1.1 !important;
  }
  .vs__actions{
    padding: 0px 6px 0 3px !important;
  }
  .form-control-sm {
    line-height: 1.5;
  }
  .box_header{
    background: #fff;
    width: 41%;
    padding: 5px 15px;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
    border-bottom-left-radius: 15px;
    border-bottom-right-radius: 15px;
    font-size: 13px;
    font-weight: 600;
    margin: 0 auto;
    margin-top: 10px;
    margin-bottom: 10px;
    text-align: center;
  }
  .line_left{
    position: absolute;
    border-bottom: 2px solid #fff;
    top: -9px;
    width: 32%;
    left: -1.5%;
  }
  .line_right{
    position: absolute;
    border-bottom: 2px solid #fff;
    top: -9px;
    width: 32%;
    right: -1.5%;
  }
  .header_div{
    position: relative;
  }
  .white-box{
    padding: 15px 10px 0px 10px;
  }
</style>
