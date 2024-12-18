 
<style type="text/css">
  .convert_btn{
    border-radius: 10px;
    padding: 4px 4px 4px !important;
    font-size:12px; !important;
    font-weight: 500;
    background: #106fd4  !important;
    color: #fff !important;
    cursor: pointer;
    border: 1px solid #106fd4 ;
  }

  .converted_btn{
    border-radius: 10px;
    padding: 4px 4px 4px !important;
    font-size:12px; !important;
    font-weight: 500;
    background: #b7790a  !important;
    color: #fff !important;
    cursor: pointer;
    border: 1px solid #b7790a ;
  }
</style>

 <div class="card" id="gradient_background" style="padding: 15px 0 0 0;">
<div class="row">
  <div class="col-sm-2 text-center">
                 
    <div class="profile-photo" title="140px130px" style="margin-left: 25px;">
      {!! Form::open(array('route'=>'admin.slstes.sales_image_store','method'=>'POST','enctype'=>'multipart/form-data','id'=>'lead_img_form')) !!} <span id="inppic">
      <span class="set_image"> 
      Upload
      </span>
      <input type="file" style="display: none;" id="imgInp" name="img" accept="image/*">
      </span>
      <span id="savepic" style="display:none;">
      <span class="img_form" onclick="change_btn('inppic'); change_state('normal');">
      {{-- <i class="fa fa-save"></i> --}}
      Save
      </span>
      </span>
      <input type="hidden" id="state" value="normal"/>
      <input type="hidden" name="sales_agency_id" value="{{ $sales_details->id}}" /> {!! Form::close() !!}
      <div class="profile_pic" style="border-radius: 0px;-webkit-border-radius:0px;">
       

          @if($sales_details->profile_image_id !='')  
                <img id="blah" src="{{ aws_media_url($sales_details->profile_image_id) }}" alt="Image">  
          @else

             @if($sales_details->gender == "Male") <img id="blah" src="{{ asset('/assets/custom/img/male.png') }}" alt="Image"> 

             @elseif($sales_details->gender == "Female") <img id="blah" src="{{ asset('/assets/custom/img/female.png') }}" alt="Image">

          @else <img id="blah" src="{{ asset('/assets/custom/img/default.png') }}" alt="Lead Image">
          @endif
        @endif
      </div>
    </div>
  </div>

   <div class="col-sm-4 pr-0 top_first_box">
   {{--  <ul class="list-inline">
      <li>
        <div class="rate">
            <input type="radio" data-lead_id="{{ $lead->id }}" id="star3" name="rate" value="3" @if(@$lead->leadOtherInformation->interest == 3){{'checked'}}@endif />
            <label class="rate_star" for="star3" title="3 stars">3 stars</label>
            <input type="radio" data-lead_id="{{ $lead->id }}" id="star2" name="rate" value="2" @if(@$lead->leadOtherInformation->interest == 2){{'checked'}}@endif />
            <label class="rate_star" for="star2" title="2 stars">2 stars</label>
            <input type="radio" data-lead_id="{{ $lead->id }}" id="star1" name="rate" value="1" @if(@$lead->leadOtherInformation->interest == 1){{'checked'}}@endif />
            <label class="rate_star" for="star1" title="1 star">1 star</label>
        </div>
      </li>
      
    </ul> --}}
    <div class="review-block-title mb-0" style="line-height: 18px;">
      <span title="Given Name">
      {{ $sales_details->agency_name }} </span>
     {{--  <span title="Family Name">
      {{ 'Rahman' }} </span> --}}
      
    </div>
    <div class="review-block-description">
      
       {{--  {{ $sales_details->main_contact_person }}, --}}   
   
       {{--  {{ @$sales_details->designation }} --}}
      
    {{--   <br/> --}}
      @if(@$sales_details->contact_country->calling_code || @$sales_details->phone)
      <i class="fa fa-phone" style="color: #625f8b;margin-right: 5px;"></i>
      +  {{ @$sales_details->contact_country->calling_code }} {{ $sales_details->phone}}
      @endif


      @if($sales_details->business_email) &nbsp; <i class="fa fa-envelope" style="color: #625f8b;margin-right: 5px;"></i>{{ @$sales_details->business_email }} @endif

      {{-- @if($director->verified)            
      <span class="badge badge-success" title="{{ $director->id }}">Verified</span>
      @else
      <span id="verify_email" class="badge badge-warning hand" data-agent-id="{{ $director->id }}">Please!, Verify Email</span>
      @endif  --}}
       <br>
      @if($sales_details->website) <i class="fa fa-globe" style="color: #625f8b;margin-right: 5px;"></i>{{ $sales_details->website }} 
      @endif
    </div>
  </div> 

   <div class="col-sm-6 top_last_box">
      <div class="row">
        <div class="col-sm-3">
          @if($sales_details->company_id ==NULL)
           <label class="label convert_btn" data-url="{{ url('admin/sales-suites/converted') }}/{{$sales_details->id}}"> Convert</label>
           @else
           <a class="converted_btn" href="{{ url('admin/members-show/') }}/{{$sales_details->company_id}}" target="_blank"> Converted</a>
           @endif
        </div> 
        <div class="col-sm-2">
          
        </div> 
        <div class="col-sm-2 px-0" style="position: relative;">  
          <p class="mb-0"> 
            <small class="text-muted">Registered on</small> 
            <span class="text-bold">{{date('d M Y', strtotime($sales_details->created_at))}}</span><small class="text-muted">Created By</small> 
            <span class="text-bold">{{ cn($sales_details, 'added_by.name', '')}}</span>  
          </p>  
        </div>

         <div class="col-sm-1"> </div>

         
        <div class="col-sm-4"  style=" border-left: 1px solid #e9ecef; "> 
            <div class="basic_circle_box" style="padding-right: 10px;text-align-last: start;">
             {{--  <small class="text-muted" style="width: 100%;">Type</small> --}}
              <div class="text-center" data-toggle="tooltip" data-placement="top"> 
                <div class="img_box">
                  @if($sales_details->type)  
                    <strong style="color: rgb(253 137 22); text-transform: uppercase; ">{{ $sales_details->type }}</strong> 
                  @endif
                </div>
              </div>

             {{--  <small class="text-muted" style="width: 100%;">Channel</small> --}}
                 @if($sales_details->channel_id)
                  <label class="label label-info" title="Label">
                    
                    {{ cn($sales_details,'channel.name', '')}}
                  </label>
                 @endif 
            </div> 
        </div>
      </div>
      
    </div>

    <{{-- div class="col-md-2 mar_top"></div>
    <div class="col-md-5 mar_top"></div> --}}

     {{-- <div class="col-md-5 mar_top">
        <div class="row" style="justify-content: flex-end; padding-right: 20px;">
          <div class="basic_circle_box" id="new_comms_drop_header" style="margin-top: -30px;">
            <dd style="font-size: 12px;">COMMS</dd>
            <div class="circle-box dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <div style="font-size: 1rem; padding: 5px;" class="create_reminder_icon"><i class="fa fa-plus" aria-hidden="true" style=""></i></div>
            </div>
            <div class="dropdown-menu" aria-labelledby="dd-header-add" id="new_comms_drop">
              <ul> 
                <li class="dropdown-item open_reminder_form" data-lead-id="">
                  <a href="#" class=""><span class="font-icon fa fa-clock-o mr-2"></span>Set Reminder</a>
                </li>
              </ul>
            </div> 
          </div>

          <div class="basic_circle_box" style="margin-top: -30px;">
            <dd style="font-size: 12px;">Notification</dd>
            <div class="circle-box tooltips open_modal_page" title="Send Email" data-url="" data-title="Email Notifications" style="cursor: pointer;border: none;background: none;">
              <span style="margin-top: 5px; font-weight: 600; font-size: 10px; line-height: 27px;">
                  <span>
                   
                   <div style="" class="notification_icon_new"><i class="fa fa-envelope" aria-hidden="true" style=""></i></div>
                  </span>
              </span>
            </div>
          </div>

           <div class="basic_circle_box" style="margin-top: -30px;">
            <dd style="font-size: 12px;">Nationality</dd>
            <div class="text-center" data-toggle="tooltip" title="" data-placement="top"> 
              <img class="" src="" alt="Flag" data-toggle="tooltip" title="" data-placement="top" style="width: 30px; height: 29px;border-radius: 100%;" />
            </div>
          </div>
          
          <div class="basic_circle_box" style="margin-top: -30px;">
            <dd style="font-size: 12px;">Channel</dd>
            <div class="circle-box open_dynamic_modal" data-url=" " data-title="Lead Channel" style="border: 1px solid #2e58a6;"> @if(!empty($lead->leadSource->channel_data)) @if(file_exists( public_path().'/uploads/chanel_images/logo/'.$lead->leadSource->channel_data['logo'] ) && $lead->leadSource->channel_data['logo'] != null) <img class="circle-img" src="{{ asset('/uploads/chanel_images/logo').'/'.$lead->leadSource->channel_data['logo'] }}" alt="Channel" data-toggle="tooltip" title="{{ $lead->leadSource->channel_data['name'] }}" data-placement="top"> @else <img class="circle-img" src="{{ asset('/assets/img/avatar-2-64.png')}}" alt="Channel" data-toggle="tooltip" title="{{ $lead->leadSource->channel_data['name'] }}" data-placement="top"> @endif @else N/A @endif
            </div>
          </div>
      </div> --}}
    </div>
</div>
</div>

<script>
$(function(){

    $('[data-toggle="tooltip"]').tooltip(); 

    $('.convert_btn').on('click', function(){ 
      var link = $(this).data('url');
      swal({
            title: "Are you sure you want to convert",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-success",
            confirmButtonText: "Yes, accept",
            cancelButtonText: "No, cancel!",
        });

        $('button.confirm').one('click',function(f){
          f.preventDefault();
            window.location.replace(link);
        });
    }); 
  
});
</script>