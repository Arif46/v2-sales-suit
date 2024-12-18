<style>
.white-box{
	background: #fff;
	border-radius: 5px;
	padding: 10px;
}

.form-label{
	font-size: 12px;
	font-weight: 600;
}
</style>

<template>
<div>

    <div class="row mt-4" id="tbl_header_div">
        <div class="col">
            <input type="hidden" name="search" value="search" class="d-none">
            <div class="top_application">
               <div class="app-content">
                <div class="search_filter_box d-flex">
                    <fieldset class="form-group">
                        <label class="form-label" for="given_name">
                            Given Name
                        </label>
                        <input type="text" class="form-control" placeholder="Search Given Name" v-model="search_by.given_name"/>
                    </fieldset>

                    <fieldset class="form-group">
                        <label class="form-label" for="family_name">
                            Family Name
                        </label>
                        <input type="text" class="form-control" placeholder="Search Family Name"  v-model="search_by.family_name"/>
                    </fieldset>

                    <fieldset class="form-group">
                        <label class="form-label" for="email">
                            Email
                        </label>
                        <input type="email" class="form-control" placeholder="Search Email Address" v-model="search_by.email"/>
                        <span class="text-danger"></span>
                    </fieldset>

                    <fieldset class="form-group">
                        <label class="form-label" for="email">
                            Mobile
                        </label>
                        <input type="text" class="form-control" placeholder="Search Mobile Number" v-model="search_by.mobile">
                        <span class="text-danger"></span>
                    </fieldset>

                    <fieldset class="form-group">
                        <label class="form-label">
                            Registration Date
                        </label>

                        <div class="input-group dateNicon">
                            <flat-pickr
                                :config="flat_config"
                                class="form-control picDateCond" 
                                placeholder="From" 
                                v-model="search_by.registration_from"            
                            ></flat-pickr>
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                            </span>
                        </div>
                    </fieldset>

                    <fieldset class="form-group dateNicon">
                        <label class="form-label semibold" style="color: #fff !important;">
                            To
                        </label>
                        <div class="input-group">
                            <flat-pickr
                                :config="flat_config"
                                class="form-control picDateCond" 
                                placeholder="To" 
                                v-model="search_by.registration_to"            
                            ></flat-pickr>
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                            </span>
                        </div>
                    </fieldset>
                    
                    <!-- <fieldset class="form-group dateNicon">
                        <label class="form-label" for="dob">
                            Date Of Birth
                        </label>
                        <div class="input-group">
                            <input type="text" class="form-control picDateCond" placeholder="Select a Date" autocomplete="off">
                            <span class="input-group-addon">
                                <span class="glyphicon glyphicon-calendar" aria-hidden="true"></span>
                            </span>
                        </div>
                    </fieldset> -->

                    <fieldset class="form-group mt-3 text-right">
                      
                        <button type="submit" class="btn btn-inline btn-info btn-sm ladda-button applyBtn" data-style="expand-right" data-size="s" style="border: none; background: #00a8ff !important; line-height: normal;border-radius: 40px;" v-on:click="paginate()">
                            <span class="ladda-label">Search</span>
                            <span class="ladda-spinner"></span>
                        </button>
                        <a title="Clear Search Result" v-on:click="paginate('clear')">
                            <strong>Clear</strong>
                        </a>

                    </fieldset>

                </div>
                </div>
            </div>
        </div>
        
    </div>

    <div class="row mt-3" id="tbl_header_div">
        <div class="col-lg-12 px-1">
            <div class="top_application">
               <div class="app-content" style="background: none;">
                    <a :href="baseUrl+'/agent/event-queries/create'" class="btn btn-rounded pull-right add_enrollment" style="padding: .2rem .75rem; font-size: .8rem; font-weight: 500;">  
                            <i class="fa fa-plus mr-1" style="font-size: smaller;"></i>
                            Add Event Query
                        </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row" style="margin-top: 2px;">
        <div class="top_application">
           <div class="app-content" style="background: none;">
                <div class="student_list">
                    <div class="top-head">
                        <div class="bordered-box">
                            <div class="inner-box box-1">SL</div>
                            <div class="inner-box box-2 text-left" title="Assigned">
                                Supervisors
                            </div>
                            <!-- <div class="inner-box box-3">Lead Ref</div> -->
                            <div class="inner-box box-4 text-center">Client Information</div>
                            <div class="inner-box box-5">Nationality</div>
                            <div class="inner-box box-6">Event</div>
                            <div class="inner-box box-7">Level</div>
                            <!-- <div class="inner-box box-8">Fees</div> -->
                            <div class="inner-box box-9">Start Date</div>
                            <!-- <div class="inner-box box-10 text-center">
                                English Test
                            </div> -->
                            <div class="inner-box box-11">
                                Destination
                            </div>
                            <div class="inner-box box-10">
                                Event Date
                            </div>
                            <div class="inner-box box-13">
                                Appointment
                            </div>
                            <div class="inner-box box-14">
                               &nbsp;
                            </div>

                        </div>
                    </div>

                    <div class="bottom-box" v-for="(row, index) in table.data">
                        <div class="bordered-box">
                            <div class="inner-box box-1" v-html="page_current_sl(table.from, index)"></div>
                            <div class="inner-box box-2 text-left">
                                <div class="img_box2">

                                    <img v-for="participant in row.participants" id="blah" class="circle_img" :src="urls.agent+cn(participant, 'event_participant.supervisor.agent_info.profile_picture', '#')" v-b-tooltip.hover :title="cn(participant, 'event_participant.supervisor.agent_info.given_name', '')+' '+cn(participant, 'event_participant.supervisor.agent_info.family_name', '')"  style="width: 25px; height: 25px;" @error="no_img">

                                </div>
                            </div>

                            <!-- <div class="inner-box box-3 text-left">
                                <div style="float: left; margin-top: 8%;"> 
                                    N/A<br/>
                                    <div>
                                        <a href="#" target="_blank">45345
                                        </a>
                                    </div>
                                </div>
                            </div> -->
                            
                           <div class="inner-box box-4 text-left">
                                <div style="float: left; width: 100%;">    
                                    <span v-html="row.given_name"></span>
                                    <span v-html="row.family_name"></span>
                                    <br/>
                                    <span class="text-mute mt-1">
                                        <i class="fa fa-phone mr-1" :title="'+'+cn(row, 'mobile_country.calling_code', '')+' '+cn(row, 'mobile', '')"  v-b-tooltip.hover style="color: #c3c3c3;"></i>
                                        <i class="fa fa-circle mr-1" aria-hidden="true"></i>
                                        <i class="fa fa-envelope-o mr-1"  v-b-tooltip.hover :title="row.email"></i>       
                                        <i class="fa fa-circle mr-1" aria-hidden="true"></i>
                                        <span style="color: slategray;" v-html="dFormat(row.created_at)"></span>
                                    </span>
                                </div>
                            </div>

                            <div class="inner-box box-5">
                                <div class="status_box text-center" v-if="cn(row, 'nationality', false)">
                                    <img class="circle_img" :src="urls.flag+cn(row, 'nationality.iso_3166_2').toLowerCase()+'.svg'" v-b-tooltip.hover :title="cn(row, 'nationality.name')" style="width: 20px;" @error="no_img"/>
                               </div>
                            </div>

                            <div class="inner-box box-6">
                            	<span v-html="cn(row, 'event.title', 'N/A')"></span>
                            </div>

                            <div class="inner-box box-7">
                              <div class="text-left" style="margin-top: 2%;">  

                                    <label style="margin-bottom: 2px;background: #dbe4ea;color: #3d5447;font-size: 11px;" class="label" v-html="cn(row, 'course_level.name')"></label>

                                    <div>
                                    	<template v-for="i in 3">
                                    		<i class="fa fa-star text-warning" v-if="i<=row.interest"></i>
                                        	<i class="fa fa-star" style="color: #cccccc;" v-else></i>
                                    	</template>
                                    </div>
                                </div>
                            </div>

                           	<!-- <div class="inner-box box-8 text-center">
                                <span class="tick_icon">
                                     <img src="#" alt="Payment Due" data-toggle="tooltip" title="Payment Due" data-placement="top" style="width: 20px;"/>
                                </span>
                            </div> -->

                            <div class="inner-box box-9 text-center">
								<span v-html="dFormat(row.preferred_intake, 'MMM YYYY')"></span>
                            </div>

                           	<!-- <div class="inner-box box-10 text-center">
                                <span class="text-mute">
                                    <strong style="font-size: 10.5px;">7.50</strong>
                                    <br>
                                    IELTS
                                </span>
                            </div> -->

                            <div class="inner-box box-11 text-center">
                                <div class="img_box">
                                    <img v-for="participant in row.participants" class="circle_img" style="border: 1.5px solid #fff;" v-b-tooltip.hover :title="cn(participant, 'event_participant.country_name.name')" :src="urls.flag+cn(participant, 'event_participant.country_name.iso_3166_2').toLowerCase()+'.svg'" @error="no_img"/>
                                </div>
                            </div>

                            <div class="inner-box box-10">
                            	<span v-html="dFormat(cn(row, 'event_time.event_start', null))"></span>
                            </div>

                            <div class="inner-box box-13 text-center">
                            	<span v-if="row.appointment_start_time" v-html="moment(row.appointment_start_time, 'HH:mm:ss').format('LT')"></span>
								<!-- <span v-html="dFormat(row.appointment_start_time, 'LT')"></span> -->
                            </div>                       
                            
                            <div class="inner-box box-14 text-center">
                                <a :href="baseUrl+'/agent/event-queries/'+row.id+'/detail'" target="_blank"  v-b-tooltip.hover title="Full Profile">
                                    <span class="fa fa-search mr-1 add_hover"></span>
                                </a>
                            </div>

                        </div>
                    </div>
                    
                </div>
                <br/>
                <div class="text-center pagaination float-left" v-if="table">
                	
					<button class="btn btn-sm btn-info" v-on:click="paginate('first')">
					  <i class="fa fa-step-backward" aria-hidden="true"></i>
					</button>
					<button class="btn btn-sm btn-info" v-on:click="paginate('previous')" v-bind:disabled="cn(table, 'prev_page_url', false)==false">
					  <i class="fa fa-play fa-flip-horizontal" aria-hidden="true"></i>
					</button>
					<button class="btn btn-sm btn-info" v-on:click="paginate('next')" v-bind:disabled="cn(table, 'next_page_url', false)==false">
					  <i class="fa fa-play" aria-hidden="true"></i>
					</button>
					<button class="btn btn-sm btn-info" v-on:click="paginate('last')">
					  <i class="fa fa-step-forward" aria-hidden="true"></i>
					</button>
					<small>
					  Showing from
					  <span v-html="table.from"></span>
					  to
					  <span v-html="table.to"></span>
					  of
					  <span v-html="table.total"></span>
					  items
					</small>

                </div>
                
           </div>
        </div>
    </div>
    
</div>
</template>

<script>
    export default {
    	props:['baseUrl'],
    	data:function(){
    		return {
    			table:[],
    			search_by:{
    				given_name:'',
    				family_name:'',
                    email:'',
                    mobile:'',
                    registration_from:'',
                    registration_to:''
    			},
    			urls:null
    		}
    	},
    	methods:{
    		reset_data:function(){
    			
    			var ref=this;

    			ref.fetch_remote(ref.baseUrl+"/agent/event-queries/get/list", function(res){
    				ref.table=res.data
    			});

    			ref.fetch_remote(ref.baseUrl+'/agent/ajax-get/urls', function(res){
    				ref.apiUrls=res.data;
    			});

    		},
    		open_add_event_query_modal:function(){
    			//$('#modal_add_event_query').modal('show');
    		},
            page_current_sl:function(from, index){

            	return from+index;

            },
            paginate:function(args=null){

            	var ref=this;

            	var url=ref.table.path;

            	if(args=='previous' && ref.table.prev_page_url){

            		url=ref.table.prev_page_url;

            	}else if(args=='next' && ref.table.next_page_url){

            		url=ref.table.next_page_url;

            	}else if(args=='first'){

            		url=ref.table.first_page_url;

            	}else if(args=='last'){

            		url=ref.table.last_page_url;

            	}else if(args=='clear'){

            		ref.search_by={
                        given_name:'',
                        family_name:'',
                        email:'',
                        mobile:'',
                        registration_from:'',
                        registration_to:''
            		};

            	}

            	ref.fetch_remote(url, function(res){

            		ref.table=res.data;

            	}, ref.search_by);

            },
            no_img:function(event){
                event.target.src=this.urls.no_img;
            }
    	},
    	created(){
    		var ref=this;
    		ref.reset_data();
    	}
    }
</script>
