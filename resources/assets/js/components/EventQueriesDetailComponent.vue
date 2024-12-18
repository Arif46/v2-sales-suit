<template>
<div class="content" style="font-size: 12px;">
  <div class="animated fadeIn">
    <div class="row">
      <div class="col-lg-12">
        <div class="card" id="gradient_background" style="padding: 15px 0 0 0;">
          <div class="row">
            <div class="col-sm-2 text-center">
              <div class="profile-photo" title="140px130px" style="margin-left: 25px;">
                <span id="inppic">
                <!-- <span class="set_image">
                <i class="fa fa-camera"></i>
                </span> -->
                <input type="file" style="display: none;" id="imgInp" name="img" accept="image/*">
                </span>
                <span id="savepic" style="display:none;">
                <span class="img_form">
                <i class="fa fa-save"></i>
                </span>
                </span>
                <input type="hidden" id="state" value="normal"/>
                <input type="hidden" name="lead_no" value="" />
                <div class="profile_pic" style="border-radius: 0px;-webkit-border-radius:0px;"><img id="blah" :src="baseUrl+'/assets/custom/img/default.png'" alt="Lead Image">
                </div>
              </div>
            </div>
            <div class="col-sm-4 pr-0 top_first_box">
              <ul class="list-inline">
                <li>
                  <template v-for="i in 3">
                    <i class="fa fa-star active" v-if="i<=event_query.interest"></i>
                      <i class="fa fa-star" style="color: #cccccc;" v-else></i>
                  </template>
                </li>
              </ul>
              <div class="review-block-title mb-0">
                <span title="Given Name" v-html="cn(event_query, 'given_name', '')"></span>
                <span title="Family Name" v-html="cn(event_query, 'family_name', '')"></span>
              </div>
              <!-- <div class="review-block-description">
                <i class="fa fa-map-marker"></i> 
                Mirpur, Dhaka, Bangladesh

              </div> -->
            </div>
            <div class="col-sm-6 top_last_box">
              <!-- <div class="row">
                <div class="col-sm-3">
                  
                </div> 

                <div class="col-sm-5" style="position: relative;">
                 
                  <div class="supervisor-info" title="Supervisor Information">
                    <div class="supervisor-photo">
                        <img :src="urls.agent+cn(first_supervisor, 'agent_info.profile_picture', '_')" alt="Supervisor" @error="no_img"/>
                    </div>
                    <div class="supervisor-content">
                      <strong class="text-dark" v-html="cn(first_supervisor, 'name')"></strong>
                      <br/>
                      <span v-html="cn(first_supervisor, 'agent_info.designation')"></span>
                    </div>
                  </div>

                </div>

                <div class="col-sm-4"  style="border-left: 1px solid #e9ecef;">
                 
                  <div class="pro_viwer">
                    <small class="text-muted">Profile Viewers</small>
                    <ul>
                      <li>
                          <img :src="baseUrl+'/assets/img/avatar-2-64.png'" class="user-online" alt="User Image" title="Name Email Time" data-toggole="tooltip">
                      </li>
                      <a class="more_profile_viewer" href="#" title="More Profile Viewers" data-link="">+4</a>
                    </ul>
                  </div>
                </div>
              </div> -->
              <div class="row">
               <div class="col-lg-4"></div>



                 <div class="col-lg-2">
                  <div class="row">
                  <p>
                    <small class="text-muted">Registered on</small>
                    <span
                      class="text-bold"
                      v-html="dFormat(event_query.created_at)"
                    ></span>
                  </p>
                </div>
                </div>

                <!-- <div class="col-lg-2 text-left" style="position: relative;">
                  <div class="row">
                    <small class="text-muted" style="width: 100%;">Payment</small>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Lead Payment Status" style="display: unset;position: relative;">

                        <button type="button" class="btn btn-primary" style="padding: 4px;border: 0;height: 16px;line-height: 0;">
                          <small>Due</small>
                        </button>
                          <button type="button" class="btn btn-default" style="padding: 4px;border: 0;height: 16px;line-height: 0;">
                            <small>
                            $ 120
                            </small>
                          </button>                      

                    <div class="dropdown" id="pay_drop" style="float: right;top: 0; margin: 0; margin-top: -15px;margin-left: 8px;position: absolute;right: -26px;">
                      <button class="btn btn-white dropdown-toggle" type="button" data-toggle="dropdown" style="background: none;border: 0;padding: 14px 14px 6px 0; border-radius: 0;margin-right: 5px;">
                        <i class="fa fa-ellipsis-v"></i>
                      </button>
                        <ul class="dropdown-menu">
                          <li class="pl-2">
                            <span class="dropdown_link lead_payment_info_popup" data-link=""> <i class="fa fa-edit"></i> Edit </span>
                          </li>
                        </ul>
                    </div>
                    </div>
                    
                  </div>
                </div> -->

                <div class="col-lg-4"> 

                  <div class="row">
                    <div class=""  style="border-left: 1px solid #e9ecef; margin-top: 7px;float: left;height: 32px"></div>
                      <div class="col">
                        <small class="text-muted">Level</small>
                        <span class="text-bold" v-html="cn(event_query, 'course_level.name')"></span>
                      </div>
                      <div class="col">
                        <small class="text-muted">Start Date</small>
                        <span class="text-bold" v-html="dFormat(event_query.preferred_intake)"></span>
                      </div>
                  </div>

    

                </div>
              </div>

              <div class="row">
                <div class="col-lg-4"></div>
                <!-- <div class="col"> -->
                    <small class="text-muted">Event:</small>
                    <span class="text-bold mt-1 ml-1" v-html="cn(event_query, 'event.title')"></span>
                <!-- </div> -->
              </div>

            </div>
            <div class="col-md-2 mar_top"></div>
            <div class="col-md-4 mar_top">
              <p class="text-black" style="min-height: 50px;">                
                <span v-html="event_query.notes"></span>           
                <br>
                <small v-if="cn(event_query, 'notes_editor', null)" class="text-secondary">
                  - {{ event_query.notes_editor.name }} ({{ dFormat(event_query.notes_edited_at, 'lll') }})
                </small>
              </p>
              <span v-b-tooltip.hover title="Edit Notes" class="add_new editNote" @click="edit_event_query_notes()">
                <i class="fa fa-pencil"></i>
              </span>                
            </div>
            <div class="col-md-2 mar_top"></div>
            <div class="col-md-4 mar_top">
              <div class="row">
                    <div class="basic_circle_box" style="padding-right: 10px;border-right: 1.5px solid #e9ecef;">
                      <dd style="font-size: 12px;">Destinations</dd>
                      <div class="text-center"> 
                        <div class="img_box">

                          <img v-for="participant in cn(event_query, 'participants', [])" class="circle_img" :src="flag_url(cn(participant, 'event_participant.country_name.iso_3166_2', '_'))" v-b-tooltip.hover :title="cn(participant, 'event_participant.country_name.name')" style="border: 1.5px solid #dbe4ea;"/>

                        </div>
                      </div>
                    </div>
                    <div class="basic_circle_box">
                      <dd style="font-size: 12px;">Nationality</dd>
                      <div class="text-center"> 
                        <img :src="flag_url(cn(event_query, 'nationality.iso_3166_2', '_'))" alt="Flag" v-b-tooltip.hover :title="cn(event_query, 'nationality.name')" style="width: 30px; height: 29px;border-radius: 100%;" @error="no_img"/>
                      </div>
                    </div>

                    <div class="basic_circle_box">
                      <dd style="font-size: 12px;">Event</dd>
                      <div class="text-center" title="Event Name">                        
                        <img class="circle-img" :src="baseUrl+'/uploads/chanel_images/logo/6.png'" alt="Event" style="width: 30px; border-radius: 40px;" v-b-tooltip.hover :title="cn(event_query, 'event.title')"/>
                      </div>
                    </div>
                    <div class="basic_circle_box">
                      <dd style="font-size: 12px;">Gender</dd>
                      <div class="text-center">

                        <img v-if="event_query.gender=='Female'" :src="baseUrl+'/assets/custom/img/icons/female-single'" class="circle-img" v-b-tooltip.hover title="Female" style="width: 30px; border-radius: 40px;">
                        <img v-else :src="baseUrl+'/assets/custom/img/icons/single-man.png'" class="circle-img" v-b-tooltip.hover title="Male" style="width: 30px; border-radius: 40px;">
                        
                      </div>
                    </div>

                    <div class="basic_circle_box">
                      <dd style="font-size: 12px;">Funding</dd>                      
                      <div class="circle-box">
                        <img :src="funding_status.icon" class="img-responsive"  v-b-tooltip.hover :title="funding_status.title" style="width: 25px;height: 22px;border-radius: 100%;margin-top:4px;margin-left: 2px;"/>
                      </div>
                    </div>

                    <div>
                      <a v-if="cn(event_query, 'lead_id', false)" :href="baseUrl+'/agent/leads/full-profile/'+event_query.lead_id" class="btn btn-success btn-sm mt-3">
                        Converted
                      </a>
                      <button v-else class="btn btn-success btn-sm mt-3" v-b-tooltip.hover title="Convert to Lead" @click="convert_to_lead()">
                        Convert
                      </button>
                    </div>

              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-12">
        <div class="row">
          <div class="col-lg-3">

            <div class="card p-3">
              <div class="info-palate">
                <div id="title_design_div">
                  <strong id="title_design_div_title">Primary Information</strong>
                  <div id="title_design_div_line"></div>
                  <div class="add_new personal_info_edit" @click="edit_event_query()">
                    <span title="Edit Personal Info">
                      <i class="fa fa-pencil"></i>
                    </span>
                  </div>
                </div>
                <dl style="position: relative;">
                  <dd>Given Name</dd>
                  <dt v-html="event_query.given_name"></dt>
                  <dd>Family Name</dd>
                  <dt v-html="event_query.family_name"></dt>
                  <!-- <dd>Date Of Birth</dd>
                  <dt>
                    08 Jan 1993 (27 Years 1 Months)
                  </dt> -->
                  <dd>Mobile</dd>
                  <dt>
                    <span v-if="cn(event_query, 'mobile_country.calling_code', false)" v-html="'(+'+event_query.mobile_country.calling_code+')'"></span>
                    <span v-html="event_query.mobile"></span>
                  </dt>
                  <dd>Email</dd>
                  <dt v-html="event_query.email"></dt>
                </dl>
              </div>
            </div>

          </div>

          <div class="col-lg-9">
            <div class="card">
              <div class="row">
                <div class="col-lg-12">
                  <div class="row">
                    <div class="col-lg-12">
                      <section class="tabs-section">
                        <div class="row" style="width: 101.7%;">
                          <div class="col-md-12 pr-0">
                            <div class="tabs-section-nav tabs-section-nav-left remarks-tab">
                              <ul class="nav" role="tablist">

                                <li class="nav-item">
                                  <a class="nav-link active" data-target="#tabAdmissionPref" aria-controls="tabAdmissionPref" role="tab" data-toggle="tab">
                                    <span class="nav-link-in">
                                     <i class="fa fa-university"></i><!-- 
                                     <i class="fa fa-circle text-danger" style="font-size: 7.5px;position: absolute;margin-left: 25.7px;margin-top: -3px;"></i> -->
                                      <small>Appointments</small>
                                    </span>
                                  </a>
                                </li>
                                
                                <li class="nav-item">
                                  <a class="nav-link" data-target="#tabsCrm" aria-controls="tabsCrm" role="tab" data-toggle="tab">
                                  <span class="nav-link-in">
                                  <i class="glyphicon glyphicon-transfer"></i>
                                  <small>COMMS</small>
                                  </span>
                                  </a>
                                </li>

                                <li class="nav-item">
                                  <a class="nav-link" data-target="#tabRemarks" aria-controls="tabRemarks" role="tab" data-toggle="tab">
                                  <span class="nav-link-in">
                                  <i class="fa fa-comments-o"></i>
                                  <small>Remarks</small>
                                  </span>
                                  </a>
                                </li>

                              </ul>
                            </div>
                            <!--.tabs-section-nav-->
                          </div>
                        </div>
                        <div class="tab-content no-styled remarks-tab">
                          <div class="tab-pane" id="tabsCrm" style="height: 398px !important;">

                            <div class="row pl-3" style="width: 100%;">
                              <div class="col-md-6 mt-1">
                                
                                <div class="" style="text-align: justify; width: 100%; float: left; padding-top: 10px;">

                                  <fieldset class="form-group has-success">
                                      <label for="user" class="form-label semibold">
                                      Please select a Channel <span class="color-red">*</span>
                                      </label>
                                      <v-select :options="resource.crm_channels" placeholder="Select Channel" v-model="form.erm.channel_id" :reduce="label=>label.code" label="label"></v-select>
                                  </fieldset>      

                                  <fieldset class="form-group has-success">
                                      <label for="type" class="form-label semibold">
                                      Type <span class="color-red">*</span>
                                      </label>
                                      <v-select :options="resource.erm_types" placeholder="Select Type" v-model="form.erm.type"></v-select>
                                  </fieldset>

                                  <fieldset class="form-group has-success">
                                    <label class="form-label semibold" for="type">
                                    Purpose <span class="color-red">*</span>
                                    </label>
                                    <v-select :options="resource.crm_purposes" placeholder="Select Purpose" v-model="form.erm.crm_purpose_id" :reduce="label=>label.code" label="label"></v-select>
                                  </fieldset>
                                  
                                  <fieldset class="form-group">
                                    <label class="form-label semibold" for="remark">
                                    Remarks </label>
                                    <textarea class="form-control" id="remark" rows="4" placeholder="Remarks" v-model="form.erm.remarks"></textarea>
                                  </fieldset>

                                  <fieldset class="form-group text-right">
                                    <button type="button" class="btn btn-sm btn-warning" @click="reset_form()">
                                      <i class="fa fa-refresh"></i> Reset
                                    </button>
                                    <button type="button" class="btn btn-sm btn-secondary" @click="submit_erm()">
                                      <i class="fa fa-save"></i> Submit
                                    </button>
                                  </fieldset>

                                </div>
                              </div>

                              <div class="col-md-6 mt-3 light_bordered">
                                <div v-for="(row, index) in erm_logs" class="box-typical-footer crm_activity" style="text-align: justify;">
                                    
                                    <span style="font-weight: 600;" v-html="row.remarks"></span>
                                    <div style="position: relative;">
                                    <span style="position: absolute;top: 3px;"></span>
                                    
                                    <span>

                                      <label v-if="row.type=='Incoming'" class="label label-success" style="font-size: 9px;font-weight:600;padding: 4px 8px;">IN</label>
                                      <label v-else class="label label-primary" style="font-size: 9px;font-weight:600;padding: 4px 8px;">OUT</label>
                                      
                                      <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>

                                      <label style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;" class="label" v-html="cn(row, 'channel.name')"></label>
                                    
                                      <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>

                                      <template v-if="cn(row, 'purpose.title', null)">
                                      <label style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;" class="label" v-html="row.purpose.title"></label>
                                      <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
                                      </template>                                        

                                      <span class="text-muted2" style="font-size:12px;font-weight:400;" v-html="cn(row, 'added_by_data.name')"></span>

                                      <span class="text-muted2" style="margin-left: 5px;font-size:10px;font-weight:400;"><i class="fa fa-circle" style="display: inline;font-size: 3px;color: #d4d1d1"></i>
                                        <span v-html="dFormat(row.created_at)"></span>
                                      </span>

                                      <span class="text-muted2" style="margin-left: 5px;font-size:10px;font-weight:400;">
                                        <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
                                        <span v-html="moment(row.created_at).format('LT')"></span>
                                      </span>

                                    </span>
                                    
                                    <span style="float:right;padding-right: 3px;cursor: pointer;" class="crm_edit_btn" v-b-tooltip.hover title="Edit" @click="edit_erm(row)">
                                      <i class="fa fa-edit"></i>
                                    </span>
                                  </div>
                                </div>
                              </div>
                            </div>



                          </div>

                          <div class="tab-pane active" id="tabAdmissionPref">
                            <div class="row mt-2 ml-2 mr-2">
                              <div class="col text-right">
                                <button class="btn btn-sm" @click="add_event_query_participants()">
                                  Add New
                                </button>
                              </div>
                            </div>
                            <div class="row mt-2 ml-2 mr-2">
                              <div class="col-lg-12">
                                <div class="table-responsive">
                                  <table class="table table-sm table-striped table-bordered">
                                    <thead>
                                      <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">
                                          Destination
                                        </th>
                                        <th>University</th>
                                        <th>Supervisor</th>
                                        <!-- <th>Event Date</th> -->
                                        <th>Status</th>
                                        <th>Prospective</th>
                                        <th>Reason</th>
                                        <th>Details</th>
                                        <!-- <th>Start Time</th>
                                        <th>End Time</th> -->
                                      </tr>
                                    </thead>
                                    <tbody>
                                      <tr v-for="(row, index) in cn(event_query, 'participants', [])">
                                        <td class="text-center" v-html="index+1"></td>
                                        <td class="text-center">
                                          <img class="rounded-circle" :src="flag_url(cn(row, 'event_participant.country_name.iso_3166_2', '#'))" height="24" v-b-tooltip.hover :title="cn(row, 'event_participant.country_name.name')"/>
                                        </td>
                                        <td>
                                          <img :src="urls.uni_logo+cn(row, 'event_participant.university.logo', '#')" height="24" @error="no_img"/>
                                          <strong v-html="cn(row, 'event_participant.university.name')"></strong>
                                        </td>
                                        <td>
                                          <img class="rounded-circle" :src="urls.agent+cn(row, 'event_participant.supervisor.agent_info.profile_picture', '#')" height="24" @error="no_img"/>
                                          <strong v-html="cn(row, 'event_participant.supervisor.name')"></strong>
                                        </td>
                                        <!-- <td>
                                          <strong v-html="dFormat(cn(row, 'event_participant.event_time.event_start', null))"></strong>
                                        </td> -->
                                        <td>
                                          <template v-if="cn(row, 'appointment.status', null)">
                                            <label v-if="row.appointment.status=='Attended'" class="badge badge-success">
                                              Attended
                                            </label>
                                            <label v-else-if="row.appointment.status=='Checked-In'" class="badge badge-info">
                                              Checked-In
                                            </label>
                                            <label v-else-if="row.appointment.status=='Pending'" class="badge badge-warning">
                                              Pending
                                            </label>
                                            <label v-else-if="row.appointment.status=='Confirmed'" class="badge badge-primary">
                                              Confirmed
                                            </label>
                                          </template>
                                        </td>
                                        <td>
                                          <span class="badge badge-warning" v-if="cn(row, 'appointment', null) && row.prospective_status==null">
                                            Not Confirmed
                                          </span>
                                          <span class="badge badge-success" v-else-if="cn(row, 'appointment', null) && row.prospective_status==1">
                                            Yes
                                          </span>
                                          <span class="badge badge-danger" v-else-if="cn(row, 'appointment', null) && row.prospective_status==0">
                                            No
                                          </span>
                                        </td>
                                        <td>
                                          <strong v-if="cn(row, 'appointment', null)" v-html="cn(row, 'prospective_reason', '')"></strong>
                                        </td>
                                        <td class="text-center">
                                          <i v-if="cn(row, 'appointment', false)" class="fa fa-search fa-lg text-secondary hand" @click="open_event_query_appointment_detail_modal(row.appointment.id)"></i>
                                        </td>
                                        <!-- <td>
                                          <strong v-html="cn(row, 'event_participant.start_time')"></strong>
                                        </td>
                                        <td>
                                          <strong v-html="cn(row, 'event_participant.end_time')"></strong>
                                        </td> -->
                                      </tr>
                                    </tbody>
                                  </table>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="tab-pane" id="tabRemarks">
                            <event-query-remarks :baseUrl="baseUrl" :event-query-id="eventQueryId"></event-query-remarks>
                          </div>

                        </div>
                      </section>
                      <!--.tabs-section-->
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
       </div>
    </div>
  </div>

  <vue-modal modal-id="modal_edit_event_query" modal-title="Edit Event Query Information">
    
    <div class="white-box">
      
      <div class="form-row">

        <div class="form-group col">
          <label for="given_name">Given Name</label>
          <input type="text" id="given_name" class="form-control form-control-sm" v-model="form.event_query.given_name"/>
        </div>

        <div class="form-group col">
          <label for="family_name">Family Name</label>
          <input type="text" id="family_name" class="form-control form-control-sm" v-model="form.event_query.family_name"/>
        </div>


        <div class="form-group col">
          <label for="email">Email</label>
          <input type="email" id="email" class="form-control form-control-sm" v-model="form.event_query.email"/>
        </div>

      </div>

      <div class="form-row">
        <div class="form-group col">
          <label for="mobile_country_id">Mobile Country</label>
          <v-select :options="resource.calling_codes" placeholder="Select Code" :reduce="label=>label.code" label="label" v-model="form.event_query.mobile_country_id"></v-select>
        </div>
        <div class="form-group col">
          <label for="mobile_no">Mobile No</label>
          <input type="text" id="mobile_no" class="form-control form-control-sm" v-model="form.event_query.mobile"/>
        </div>
        <div class="form-group col">
          <label for="nationalities_id">Nationality</label>
          <v-select :options="resource.countries" placeholder="Select Country" :reduce="label=>label.code" label="label" v-model="form.event_query.nationalities_id"></v-select>
        </div>
      </div>

      <div class="form-row">
        
        <div class="form-group col">
          <label for="birthday">Birthday</label>
          <flat-pickr
            :config="flat_config"
            class="form-control form-control-sm" 
            placeholder="Select Birthday" 
            v-model="form.event_query.birthday"              
          ></flat-pickr>
        </div>

        <div class="form-group col">
          <label>Gender</label>
          <div class="pretty p-default mt-2">
              <input type="radio" name="gender" value="Male" v-model="form.event_query.gender"/>
              <div class="state p-primary">
                  <label>Male</label>
              </div>
          </div>
          <div class="pretty p-default mt-2">
              <input type="radio" name="gender" value="Female" v-model="form.event_query.gender"/>
              <div class="state p-primary">
                  <label>Female</label>
              </div>
          </div>
        </div>

        <div class="form-group col">
          <label for="">Interest</label>
          <star-rating  :max-rating="3" :star-size="25" v-model="form.event_query.interest"></star-rating>
        </div>

      </div>

    </div>

    <div class="row">
      <div class="col form-group text-right mb-0 mt-3">
        <button class="btn btn-sm btn-primary" v-on:click="update_event_query()">
          <i class="fa fa-save" aria-hidden="true"></i>
          Save
        </button>
      </div>
    </div>

  </vue-modal>

  <vue-modal modal-id="modal_add_event_query_participants" modal-title="Add Event Query Participants">

    <div class="white-box">
      <div class="form-row">
        <div class="form-group col">
          <label for="mobile_country_id">Event Date</label>
          <v-select :options="event_times" placeholder="Select Event Date" :reduce="label=>label.code" label="label" v-model="form.add_event_participants.event_time_id" @input="fetch_participant_destinations()"></v-select>
        </div>
        <div class="form-group col">
          <label for="mobile_country_id">Destination</label>
          <v-select :options="participant_destiniations" placeholder="Select Destination" :reduce="label=>label.code" label="label" v-model="form.add_event_participants.destination" @input="fetch_participant_universities()"></v-select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group col">
          <label for="mobile_country_id">Select Universities</label>
          <v-select :options="participant_universities" placeholder="Select Universities" :reduce="label=>label.code" label="label" v-model="form.add_event_participants.event_participant_ids" multiple></v-select>
        </div>
        <div class="form-group col">
          <label for="mobile_country_id">Appointment Time</label>
          <v-select :options="appointment_times" placeholder="Select Appointment Time" v-model="form.add_event_participants.appointment_start_time"></v-select>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col form-group text-right mb-0 mt-3">
        <button class="btn btn-sm btn-primary" v-on:click="update_event_query_participants()">
          <i class="fa fa-save" aria-hidden="true"></i>
          Save
        </button>
      </div>
    </div>

  </vue-modal>

  <vue-modal modal-id="modal_edit_event_query_notes" modal-title="Edit Notes">

    <div class="white-box">
      <div class="form-row">
        <div class="form-group col">
          <textarea class="form-control" rows="4" v-model="form.edit_notes.notes"></textarea>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col form-group text-right mb-0 mt-3">
        <button class="btn btn-sm btn-primary" v-on:click="update_event_query_notes()">
          <i class="fa fa-save" aria-hidden="true"></i>
          Update
        </button>
      </div>
    </div>

  </vue-modal>

  <event-query-appointment-detail :urls="urls" ref="appointment_modal"></event-query-appointment-detail>

  <!-- <button @click="$refs.appointment_modal.open()">Open</button> -->

</div>
</template>

<script>

  import StarRating from 'vue-star-rating';
  import EventQueryAppointmentDetail from './event_queries_detail/EventQueryAppointmentDetailComponent.vue';
  import EventQueryRemarks from './event_queries_detail/EventQueryRemarksComponent.vue';

  export default {
    props:['baseUrl', 'eventQueryId'],
    components: {
      StarRating,
      EventQueryAppointmentDetail,
      EventQueryRemarks
    },
    data:function(){
      return {
        event_query:{},
        erm_logs:[],
        event_times:[],
        participant_destiniations:[],
        appointment_times:[],
        participant_universities:[],
        urls:{},
        flat_pickr:{
          config:{
            enableTime: true,
            noCalendar: true,
            dateFormat: "h:iK",
          }
        },
        resource:{
          crm_channels:[],
          crm_purposes:[],
          erm_types:[
            'Incoming',
            'Outgoing'
          ],
          calling_codes:[],
          countries:[]
        },
        form:{
          erm:{},
          event_query:{},
          add_event_participants:{},
          edit_notes:{}
        },
        temp:[{
          code: 0, label: 'Temp'
        }]
      };
    },
    methods:{
      reset_form:function(){

        this.form.erm={
          id:'',
          event_query_id:'',
          channel_id:'',
          crm_purpose_id:'',
          type:'',
          remarks:''
        };

        this.form.event_query={
          id:'',
          given_name:'',
          family_name:'',
          email:'',
          mobile_country_id:'',
          mobile:'',
          nationalities_id:'',
          birthday:'',
          gender:'',
          interest:0
        };

        this.form.add_event_participants={
          event_query_id:'',
          event_time_id:'',
          destination:'',
          appointment_start_time:'',
          event_participant_ids:[]
        }

        this.form.edit_notes={
          id:'',
          notes:''
        }

      },
      reset_data:function(){

        var ref=this;

        ref.fetch_remote(ref.baseUrl+"/agent/event-queries/get/event_query_detail", function(res){
          ref.event_query=res.data.event_query;
          ref.erm_logs=res.data.erm_logs;
          ref.event_times=res.data.event_times;
        }, {
          id: ref.eventQueryId
        });

      },
      flag_url:function(code){
        return this.urls.flag+code.toLowerCase()+'.svg';
      },
      no_img:function(event){
        event.target.src=this.urls.no_img;
      },
      submit_erm:function(){

        var ref=this;
        var form=ref.form.erm;
        form.event_query_id=ref.eventQueryId;

        ref.submit_form(
          ref.baseUrl+'/agent/event-queries/post/store_erm',
          form,
          function(res){

            ref.erm_logs=res.data.erm_logs;
            ref.reset_form();
            //ref.reset_data();

        });

      },
      edit_erm:function(erm){

        this.form.erm=this.copy(erm);

      },
      convert_to_lead:function(){

        var ref=this;

        swal({
          title: "Convert event query to Lead?",
          text: "Press Yes to confirm, Press No to cancel.",
          type: "warning",
          showCancelButton: true,
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Yes",
          cancelButtonText: "No"
        },
        function(isConfirm){

          if(isConfirm){

            if(ref.cn(ref, 'event_query.lead_id', false)){
              ref.alert('This query already converted to lead.');
              return false;
            }
            
            ref.submit_form(ref.baseUrl+'/agent/event-queries/post/convert_to_lead', {
              event_query_id: ref.eventQueryId
            }, function(res){
              ref.event_query=res.data.event_query;
            });

          }

        });

      },
      edit_event_query:function(){

        var ref=this;

        var properties=['id', 'given_name', 'family_name', 'email', 'mobile_country_id', 'mobile', 'nationalities_id', 'birthday', 'gender', 'interest'];

        properties.forEach(function(property){
          ref.form.event_query[property]=ref.event_query[property];
        });

        $('#modal_edit_event_query').modal('show');

      },
      update_event_query:function(){

        var ref=this;

        ref.submit_form(ref.baseUrl+'/agent/event-queries/post/update_event_query', ref.form.event_query, function(res){

          ref.reset_data();
          $('#modal_edit_event_query').modal('hide');

        });

      },
      add_event_query_participants:function(){

        $('#modal_add_event_query_participants').modal('show');

      },
      update_event_query_participants:function(){

        var ref=this;
        var form=ref.form.add_event_participants;
        form.event_query_id=ref.eventQueryId;

        ref.submit_form(ref.baseUrl+'/agent/event-queries/post/update_event_query_participants', form, function(res){
          $('#modal_add_event_query_participants').modal('hide');
          ref.reset_data();
        })

      },
      fetch_participant_destinations:function(){

        var ref=this;
        var form=ref.form.add_event_participants;

        form.destination='';
        form.appointment_start_time='';
        form.event_participant_ids=[];

        ref.appointment_times=[];
        ref.participant_destiniations=[];

        var query_string={
          event_time_id: form.event_time_id,
          event_id: ref.event_query.event_id
        };

        if(query_string.event_time_id){

          ref.fetch_remote(ref.baseUrl+'/agent/event-queries/get/participant_destinations', function(res){

            ref.appointment_times=res.data.appointment_times;
            ref.participant_destiniations=res.data.participant_destiniations;

          }, query_string);

        }

      },
      fetch_participant_universities:function(){

        var ref=this;
        var form=ref.form.add_event_participants;

        form.event_participant_ids=[];

        var query_string={
          event_query_id: ref.eventQueryId,
          event_time_id: form.event_time_id,
          event_id: ref.event_query.event_id,
          destination: form.destination
        };

        if(query_string.destination){

          ref.fetch_remote(ref.baseUrl+'/agent/event-queries/get/participant_universities', function(res){

            ref.participant_universities=res.data;

          }, query_string);

        }else ref.participant_universities=[];

      },
      open_event_query_appointment_detail_modal:function(appointment_id){
        var ref=this;
        ref.$refs.appointment_modal.open(appointment_id);
      },
      edit_event_query_notes:function(){

        var ref=this;

        ref.form.edit_notes.id=ref.event_query.id;
        ref.form.edit_notes.notes=ref.event_query.notes;

        $('#modal_edit_event_query_notes').modal('show');

      },
      update_event_query_notes:function(){

        var ref=this;

        ref.submit_form(ref.baseUrl+'/agent/event-queries/post/update_event_query_notes', ref.form.edit_notes, function(res){

          ref.reset_data();
          $('#modal_edit_event_query_notes').modal('hide');

        });

      }
    },
    computed:{
      funding_status:function(){

        var ref=this;

        var data={
          titel: 'Not Applicable',
          icon:ref.apiUrls.no_img
        }

        var funding_status=ref.cn(ref, 'event_query.funding_status', null);

        if(funding_status==1){

            data.title='Sponsored';
            data.icon=ref.baseUrl+'/assets/custom/img/icons/gift.png';

        }else if(funding_status==2){

            data.title='Self Funded';
            data.icon=ref.baseUrl+'/assets/custom/img/icons/self_funded.png';

        }else if(funding_status==3){

            data.title='Other funding';
            data.icon=ref.baseUrl+'/assets/custom/img/icons/funding-other-source.png';

        }

        return data;

      },
      first_supervisor:function(){

        var ref=this;
        var first_supervisor={};
        var participants=ref.cn(ref.event_query, 'participants', []);


        if(participants.length){

          first_supervisor=ref.cn(
            participants[0],
            'event_participant.supervisor',
            {}
          );

        }

        return first_supervisor;

      }

    },
    mounted(){

      var ref=this;

      $('.modal').on('hidden.bs.modal', function (e){
        ref.reset_form();
        //ref.reset_data();
      });

      $('#event_query_appointment_detail_modal').on('hidden.bs.modal', function (e){
        ref.reset_data();
      });

    },
    created(){

      var ref=this;

      ref.fetch_remote(ref.baseUrl+"/agent/ajax-get/urls", function(res){
        ref.apiUrls=res.data;
      });

      ref.fetch_remote(ref.baseUrl+"/agent/event-queries/get/event_query_detail_resource", function(res){
        ref.resource.crm_channels=res.data.crm_channels;
        ref.resource.crm_purposes=res.data.crm_purposes;
        ref.resource.calling_codes=res.data.calling_codes;
        ref.resource.countries=res.data.countries;
      });

      ref.reset_form();
      ref.reset_data();

    }
  }
</script>

<style>
#tabRemarks{
  background: #fff;
}
</style>
