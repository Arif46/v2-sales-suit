@extends('admin.layouts.admin') 
@push('title') {{ $company_details->name }} 
@endpush 
@push('css-head')
<link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/summernote/summernote.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/pages/editor.min.css')}}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/clockpicker/bootstrap-clockpicker.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/slick.min.css')}}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/pages/profile.min.css')}}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/bootstrap-select/bootstrap-select.min.css')}}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/bootstrap-daterangepicker.min.css') }}">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/separate/vendor/tags_editor.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/custom/css/lead_profile.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/custom/css/custom_style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/full_profile.css') }}">
<link href="//maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.2.3/flatpickr.css">
<style type="text/css">
.modal-footer{
  /*display: none;*/
}
.modal-title {
  border: none;
}
.form-control:disabled, .form-control[readonly] {
  background-color: #fff;
}
.new_enrollment:hover i{
  color: #fff;
  background: #333;
 }
 .tabs-section-nav a.color_blue .nav-link-in i{
  color: #00a8ff;
 }
 .tabs-section-nav a.color_blue .nav-link-in small{
  color: #00a8ff;
 }
.tabs-section-nav a .nav-link-in small{
  font-size: 10px !important;
  font-weight: 600;
}
.box-typical .box-typical-header .tbl-cell.tbl-cell-action-bordered{
  border:0px;
  padding: 0px;
}
.tab-pane{
    background: #fff;
}
.page-content{
  padding-top: 78px;
}

.right_summary dl dd{
  font-weight: 500;
  color: black;
}
.tbl_header_btn_div{
  display: flex;
  width: 100%;
  margin-bottom: 10px;
}
.tbl_header_btn_div .left{
  width: 90%;
}
.tbl_header_btn_div .btn-rounded{
  font-size: 14px;
  font-weight: 400;
  height: 20px;
  padding: 0 15px;
  font-size: .8125rem;
  line-height: 19px;
  background-color: #00a8ff !important;
  border-color: #00a8ff !important;
}
#tab_tbl{
  font-size: 12px;
  margin-top: 10px;
}
#tab_tbl th{
  padding-top: 5px;
  padding-bottom: 4px;
  font-weight: 700;
}
#tab_tbl td{
  height: 25px;
  padding: 5px 10px;
}

.tabs-section-nav a.color_blue .nav-link-in i{
  color: rgb(98, 95, 139);
}
.tabs-section-nav a.color_blue .nav-link-in small{
  color: rgb(98, 95, 139);
}
.remarks-tab .fa-warning{
  color: #dc3545 !important;
}

.profile-photo .profile_pic{
  border: 3px solid darkturquoise !important;
  padding: 17px;
  width: 130px;
  height: 130px;
  border-radius: 50% !important;
}
.profile_pic img{
  border-radius: 5px !important;
  width: 90px;
  height: 90px;
  border: none;
}
.tab-pane{
  height: auto !important;
}
</style>

<link rel="stylesheet" href="{{ asset('/assets/css/subagent/subagent_style.css')}}">
<link rel="stylesheet" href="{{ asset('assets/css/full_profile.css') }}">

@endpush
@section('content')
<div class="page-content">
  <div class="container-fluid">
    <div class="content" style="font-size: 12px;">
      <div class="animated fadeIn">
        <div class="row">
          <div class="col-lg-9 pl-0">
            <div class="card" id="gradient_background" style="padding: 15px 0 0 0;">
              <div class="row">
                <div class="col-sm-3 pr-0 text-center">

        {{----}} 

        
 

        {{--  Logo Test Ends --}}





                  <div class="profile-photo" title="140px130px" style="margin-left: 25px;">

                    {!! Form::open(array('url'=>route('admin.upload-company-logo'),'method'=>'POST','enctype'=>'multipart/form-data','id'=>'company_logo_form')) !!} 
 

                    <span id="inppic">
                    <span class="set_image">
                    <i class="fa fa-camera"></i>
                    </span>
                    <input type="file" style="display: none;" id="imgInp" name="img" accept="image/*">
                    </span>
                    <span id="savepic" style="display:none;">
                    <span class="img_form" onclick="change_btn('inppic'); change_state('normal');">
                    <i class="fa fa-save"></i>
                    </span>
                    </span>
                    
                    <input type="hidden" name="company_id" value="{{$company_details->id}}" />
                    {!! Form::close() !!}
                    <div class="profile_pic" style="border-radius: 0px;-webkit-border-radius:0px;">
                      <img class="img-responsive" src="{{ media_url($company_details->logo_media_id) }}" alt="{{ $company_details->name }}" onerror="this.src='{{ no_img_new() }}'">
                    </div>
                  </div>
                </div>


                <div class="col-sm-6 px-0 top_first_box">
                  <h3 style="font-size: 13px; font-weight: bold; color: rgb(98, 95, 139);margin-bottom: 5px;">{{ $company_details->name }} 
                      @if(cn($company_details, 'setup_status.overall_setup_status', NULL)==NULL)
                      <i class="fa fa-warning text-danger"></i>
                      @endif
        
                      @if($company_details->has_training==1)
                        <i class="fa fa-check-circle" data-toggle="tooltip" title="Training Conducted" style="color: #5ad071;"></i>
                      @endif
                  </h3>

                  <div class="review-block-description">
                     @if($company_details->city) {{ $company_details->city }},   
                    @endif
                    {{ @$company_details->company_country->name }}
                    <br/>
                    @if(@$director_contacts->contact_country->calling_code || @$director_contacts->contact)
                    <i class="fa fa-phone" style="color: #625f8b;margin-right: 5px;"></i>
                    + {{ @$director_contacts->contact_country->calling_code }} {{ $director_contacts->contact}} @endif


                    @if($director->email) &nbsp; <i class="fa fa-envelope" style="color: #625f8b;margin-right: 5px;"></i>{{ @$director->email }} @endif

                    @if($director->verified)            
                    <span class="badge badge-success" title="{{ $director->id }}">Verified</span>
                    @else
                    <span id="verify_email" class="badge badge-warning hand" data-agent-id="{{ $director->id }}">Please!, Verify Email</span>
                    @endif



                     <br>
                    @if($company_details->website) <i class="fa fa-globe" style="color: #625f8b;margin-right: 5px;"></i>{{ $company_details->website }} 
                    @endif
                  </div>
                </div>
                <div class="col-sm-3 top_status_box">
                  @if($company_details->apply_preference_status != 2)
                  <span style="color: #333;text-transform: uppercase;font-size: smaller;">Status</span>

                      <dt style="text-transform: uppercase;display: flex;margin-top: 4px;">

                        @if(isset($priority_images[$company_details->priority]))
                        <img src="{{ asset('/assets/custom/img/status_icon/'.$priority_images[$company_details->priority])}}" data-toggle="tooltip" title="{{ $company_details->priority }}" data-placement="top" style="height: 14px; margin-right: 2px;" />
                        @endif
                        {{ $company_details->priority }}
                      </dt>

                      <div class="btn-group" style="position: initial;">
                        <button type="button" class="add_new" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="left: 67px;"><i class="fa fa-pencil"></i></button>
                        <div class="dropdown-menu">
                          <span class="dropdown-item members_priority_options hand" data-priority="Highest Priority">Highest Priority</span>
                          <span class="dropdown-item members_priority_options hand" data-priority="Regular">Regular</span>
                          <span class="dropdown-item members_priority_options hand" data-priority="Potential">Potential</span>
                          <span class="dropdown-item members_priority_options hand" data-priority="Not Perspective">Not Perspective</span>
                          <span class="dropdown-item members_priority_options hand" data-priority="Future Lead">Future Lead</span>
                        </div>
                      </div>
                  @endif
                </div>

                <div class="col-md-3 mar_top"></div>
                 <div class="col-md-3 pl-0 mar_top">
                  <p class="text-black" style="min-height: 50px;">
                    @if($company_details->apply_preference_status != 2)
                      Expiry Date @if(!empty($company_details->expired_date))<strong>{{ date('d M Y',strtotime($company_details->expired_date)) }}</strong>@else <strong>N/A </strong>@endif 
                      @if(Auth::guard('admin')->user()->type==1) 
                       <span data-url="{{ route('admin.modal-get', ['name'=>'requested_date_form','company_id'=>$company_details->id]) }}" class="open_modal_page" data-title="Requested Date" >
                         <i class="fa fa-pencil"> </i></span>
                      @endif
                      <br>
                      Package Type <label class="label custom-label" style="font-size: 10px;color: rgb(61, 84, 71);background: rgb(219, 228, 234);font-weight: 700;letter-spacing: .2px;">
                         @if(now()->lt(now()->parse($company_details->expired_date)))
                                            @if($company_details->membership>1)
                                            {{cn($company_details,'package.name')}}
                                            @elseif($company_details->is_trial==1)
                                            Trial
                                            @endif
                                        @else 
                                          Expired
                                        @endif
                        </label>
                    @endif
                  </p>
                </div>
                <div class="col-md-3 mar_top"> 
                  @if(!empty($company_details->requested_date) && Auth::guard('admin')->user()->type==1)
                  <p class="text-black" style="min-height: 50px; margin-right:5px;">
                    Requested Date <strong>{{ date('d M Y',strtotime($company_details->requested_date)) }}</strong>  
                    <br>
                    Requested by <label class="label custom-label" style="font-size: 10px;color: rgb(61, 84, 71);background: rgb(219, 228, 234);font-weight: 700;letter-spacing: .2px;">{{ $company_details->requested->name}}</label>
                     <span class="badge badge-danger hand open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'requested_date_approve', 'company_id'=>$company_details->id]) }}" data-title="Approve Requested Date">Approve</span>
                  </p>
                  @endif
                  
                </div>
                <div class="col-md-3 mar_top">
                  
                  @if(Auth::guard('admin')->user()->type==1)
                    <div class="right">
                      Account Manager 
                      <span class="ml-2" data-toggle="modal" data-target="#exampleModal" style="cursor: pointer;">
                        <i class="fa fa-pencil"> </i>
                      </span>
                    </div>
                  @endif
                  <strong>{{@$company_details->supervisor->name}}</strong>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 pl-0 right_summary">
            <div class="card" id="gradient_background" style="padding: 15px; height: 183px;">
              <h3 style="font-size: 13px; font-weight: bold; color: darkgray;margin-bottom: 10px;">Summary</h3>
              <dl>
                @if($company_details->apply_preference_status != 2)
                    <dd>Head Office: {{ $company_details->city }}</dd>
                    <dd>Total Office: {{ count($company_details->offices) }}</dd>
                    <dd>Total Users: {{ count(@$company_details->agents) }}</dd>
                    <dd>Destination: {{ count(@$company_details->market_countries) }}</dd>
                    <dd>Preferance: 
                      @if(@$company_details->setup_status->apply_preference_setup_status==1) 
                      <label class="label custom-label" style="color: #fff;background: green;font-size: 9px;font-weight: 600;padding: 2px 8px;">CRM Only</label>
                      @elseif(@$company_details->setup_status->apply_preference_setup_status==2) 
                      <label class="label custom-label" style="color: #fff;background: orange;font-size: 9px;font-weight: 600;padding: 2px 8px;">
                      SAMS Apply</label>
                      @elseif(@$company_details->setup_status->apply_preference_setup_status==3) 
                      <label class="label custom-label" style="color: #fff;background: blue;font-size: 9px;font-weight: 600;padding: 2px 8px;">Both</label>
                      @else <i class="fa fa-warning text-danger" style="color: #dc3545;"></i>
                      @endif
                    </dd>
                    <dd>Rating: @if($company_details->rating==1) Poor
                                @elseif($company_details->rating==2) Average
                                @elseif($company_details->rating==3) Excellent
                                @endif
                    </dd>
                   
                   {{--  <dd>Business Type: N/A</dd>
                    --}} 
                @endif
              <dd>Registration Date: {{ date('d M Y',strtotime($company_details->created_at)) }} </dd>
              </dl>
            </div>
          </div>
          <div class="col-lg-12 pl-0">
                <div class="card">
                  <div class="row">
                    <div class="col-lg-12">
                      <div class="row">
                        <div class="col-lg-12">
                          <section class="tabs-section" style="margin-bottom: 0;">
                            <div class="row" style="width: 101.7%;">
                              <div class="col-md-12 pr-0">
                                <div class="tabs-section-nav tabs-section-nav-left remarks-tab">
                                  <ul class="nav" role="tablist">
                                    <li class="nav-item">
                                      <a class="nav-link color_blue active" data-target="#tabsRemark" aria-controls="tabsRemark" data-tabvalue="#tabsRemark" role="tab" data-toggle="tab">
                                      <span class="nav-link-in">
                                      <i class="fa fa-comments-o"></i>
                                      <small>Remarks</small>
                                      </span>
                                      </a>
                                    </li>
                                    <li class="nav-item">
                                      <a class="nav-link color_blue" data-target="#tabsComms"  data-tabvalue="#tabsComms" aria-controls="tabsComms" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="glyphicon glyphicon-transfer"></i>
                                          <small>COMMS</small>
                                        </span>
                                      </a> 
                                    </li>
                                    {{-- <li class="nav-item">
                                      <a class="nav-link color_blue" data-target="#tabsAppointment" aria-controls="tabsAppointment" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="fa fa-calendar"></i>
                                          <small>Appointment</small>
                                        </span>
                                      </a>
                                    </li>
                                    <li class="nav-item">
                                      <a class="nav-link color_blue" data-target="#tabsAppointment" aria-controls="tabsAppointment" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="fa fa-tasks"></i>
                                          <small>Tasks</small>
                                        </span>
                                      </a>
                                    </li>
                                    <li class="nav-item">
                                      <a class="nav-link color_blue" aria-controls="tabsReminder" data-target="#tabsReminder" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="fa fa-bell-o"></i>
                                          <small>Reminder</small>
                                        </span>
                                      </a>
                                    </li> --}}
                                  @if($company_details->apply_preference_status != 2)
                                    <li class="nav-item">
                                      <a class="nav-link color_blue" aria-controls="tabsOffice" data-target="#tabsOffice"  data-tabvalue="#tabsOffice" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="fa fa-building-o"></i>
                                          <small>Offices</small>
                                        </span>
                                      </a>
                                    </li>
                                    @endif
                                    <li class="nav-item">
                                      <a class="nav-link color_blue" data-target="#tabsUser" data-tabvalue="#tabsUser" ria-controls="tabsUser" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="font-icon font-icon-user"></i>
                                          <small>Users</small>
                                        </span>
                                      </a>
                                    </li>
                                   @if($company_details->apply_preference_status != 2)
                                    <li class="nav-item">
                                      <a class="nav-link color_blue" aria-controls="tabsDestination" data-target="#tabsDestination" data-tabvalue="#tabsDestination" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="fa fa-map-marker"></i>
                                          <small>Destinations</small>
                                        </span>
                                      </a>
                                    </li>
                                    @endif
                                    @if(auth_user('admin')->type !=2)
                                    @if($company_details->apply_preference_status != 2)
                                    <li class="nav-item">
                                      <a class="nav-link color_blue" aria-controls="tabsInvoiceOrder" data-target="#tabsInvoiceOrder" data-tabvalue="#tabsInvoiceOrder" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="fa fa-file"></i>
                                          <small>Invoice & Orders</small>
                                        </span>
                                      </a>
                                    </li>
                                    @endif
                                    @endif
                                    <li class="nav-item">
                                      <a class="nav-link color_blue" aria-controls="tabsOwnerSetting" data-target="#tabsOwnerSetting" data-tabvalue="#tabsOwnerSetting" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="fa fa-cog"></i>
                                          <small>Owner & Setting</small>
                                        </span>
                                      </a>
                                    </li>
                                    @if(auth_user('admin')->type !=2)
                                    <li class="nav-item">
                                      <a class="nav-link color_blue" aria-controls="tabsStats" data-target="#tabsStats" data-tabvalue="#tabsStats" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="fa fa-area-chart"></i>
                                          <small>Stats</small>
                                        </span>
                                      </a>
                                    </li>
                                    @endif 

                                    @if(auth_user('admin')->type !=2)
                                    @if($company_details->apply_preference_status != 2)
                                    <li class="nav-item">
                                      <a class="nav-link color_blue" aria-controls="tabsIns" data-target="#tabsIns" data-tabvalue="#tabsIns" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="fa fa-university"></i>
                                          <small>Requested Inst</small>
                                        </span>
                                      </a>
                                    </li>
                                    @endif
                                    @endif
                                    @if(auth_user('admin')->type !=2)
                                    <li class="nav-item">
                                      <a class="nav-link color_blue" aria-controls="tabsSupport" data-target="#tabsSupport" data-tabvalue="#tabsSupport" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="fa fa-life-ring"></i>
                                          <small>Support</small>
                                        </span>
                                      </a>
                                    </li>
                                    @endif
                                    @if(auth_user('admin')->type ==1)

                                    <li class="nav-item">
                                      <a class="nav-link color_blue" aria-controls="tabsCommission" data-target="#tabsCommission" data-tabvalue="#tabsCommission" role="tab" data-toggle="tab">
                                        <span class="nav-link-in">
                                         <i class="fa fa-cog"></i>
                                          <small>Commission</small>
                                        </span>
                                      </a>
                                    </li>
                                    @endif
                                  </ul>
                                </div>
                                <!--.tabs-section-nav-->
                              </div>
                            </div>
                            <div class="tab-content no-styled remarks-tab">

                              <div role="tabpanel" class="tab-pane active" id="tabsRemark">
                                <div class="box-typical box-typical-padding">
                                    {{-- @include('agent.SubLead._profile.application') --}}
                                    @include('admin.member.remarks.get_remarks')
                                </div>
                              </div>
                              <div role="tabpanel" class="tab-pane" id="tabsComms">
                                <div class="box-typical box-typical-padding" style="padding: 0 15px;margin-bottom: 0;">
                                    @include('admin.member.profile.comms')
                                </div>
                              </div>
                              {{-- <div role="tabpanel" class="tab-pane" id="tabsAppointment">
                                <div class="box-typical box-typical-padding">
                                    Appointment content here ...
                                </div>
                              </div>
                              <div role="tabpanel" class="tab-pane" id="tabsTask">
                                <div class="box-typical box-typical-padding">
                                    Task content here ...
                                </div>
                                </div>
                              <div role="tabpanel" class="tab-pane" id="tabsReminder">
                                <div class="box-typical box-typical-padding">
                                    Reminder content here ...
                                </div>
                              </div> --}}
                              <div role="tabpanel" class="tab-pane" id="tabsOffice">
                                <div class="box-typical box-typical-padding">
                                    @include('admin.member.profile.office')
                                </div>
                              </div>
                              <div role="tabpanel" class="tab-pane" id="tabsUser">
                                <div class="box-typical box-typical-padding">
                                    @include('admin.member.profile.user')
                                </div>
                              </div>
                              <div role="tabpanel" class="tab-pane" id="tabsDestination">
                                <div class="box-typical box-typical-padding">
                                    @include('admin.member.profile.destination')
                                </div>
                              </div>
                              <div role="tabpanel" class="tab-pane" id="tabsInvoiceOrder">
                                <div class="box-typical box-typical-padding" style="padding: 0 15px;margin-bottom: 0;">
                                    @include('admin.member.profile.invoice_order')
                                </div>
                              </div> 
                              <div role="tabpanel" class="tab-pane" id="tabsOwnerSetting">
                                <div class="box-typical box-typical-padding" style="padding: 0 15px;margin-bottom: 0;">
                                    @include('admin.member.profile.owner_setting')
                                </div>
                              </div>

                              <div role="tabpanel" class="tab-pane" id="tabsStats">
                                <div class="box-typical box-typical-padding" style="padding: 0 15px;margin-bottom: 0;">
                                  @include('admin.member.profile.stats')
                                </div>
                              </div>

                              <div role="tabpanel" class="tab-pane" id="tabsIns">
                                <div class="box-typical box-typical-padding" style="padding: 0 15px;margin-bottom: 0;">
                                  @include('admin.member.profile.added_inst')
                                </div>
                              </div>
                              <div role="tabpanel" class="tab-pane" id="tabsSupport">
                                <div class="box-typical box-typical-padding" style="padding: 0 15px;margin-bottom: 0;">
                                  @include('admin.member.profile.support')
                                </div>
                              </div>

                              <div role="tabpanel" class="tab-pane" id="tabsCommission">
                                <div class="box-typical box-typical-padding" style="padding: 0 15px;margin-bottom: 0;">
                                  @include('admin.member.profile.commission')
                                </div>
                              </div>

                              
                            </div>
                          </section>
                          <!--.tabs-section-->
                        </div>
                      </div>
                      {{--  new --}}  
                      {{--  new ends --}}
                    </div>
                  </div>
                </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
    <form action="{{ url("admin/members/change-supervisor/{$company_details->id}") }}" method="POST">
      <input type="hidden" name="_token" value="{{ csrf_token() }}"/>
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Select Supervisor</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <select class="form-control" name="supervisor_id" required>
          <option value="" disabled="" selected="">Select Supervisor</option>
          @foreach($admin_list as $row)
          <option value="{{$row->id}}" @if($row->id==$company_details->supervisor_id) selected @endif>{{ $row->name }}</option>

          @endforeach
        </select>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
      </form>
    </div>
  </div>
</div>   

@include('agent.elements.info_modal')
@include('agent.elements.input_modal')
@endsection 

@push('scripts')
<input type="hidden" id="base" value="{{url('/')}}">
<script src="{{ asset('/assets/js/lib/clockpicker/bootstrap-clockpicker.min.js') }}"></script>
<script src="{{ asset('/assets/js/lib/clockpicker/bootstrap-clockpicker-init.js') }}"></script>
<script src="{{ asset('/assets/js/lib/slick-carousel/slick.min.js')}}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>
<script src="{{ asset('/assets/js/lib/jquery-tag-editor/jquery.caret.min.js') }}"></script>
<script src="{{ asset('/assets/js/lib/jquery-tag-editor/jquery.tag-editor.min.js') }}"></script>
<script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
<script src="{{ asset('/assets/js/lib/summernote/summernote.min.js') }}"></script>
<script src="{{ asset('/assets/js/lib/moment/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('/assets/js/lib/daterangepicker/daterangepicker.js') }}"></script>
<script src="{{ asset('/assets/custom/js/jquery.form-validator.min.js') }}"></script>
<script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>

<script src="{{ asset('https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.2.3/flatpickr.js"></script>
@custom_js('jRate.min.js')

@if ($message = Session::get('success'))
<script type="text/javascript">
  $(document).ready(function(){
     var msg = "{{ $message }}";
     notify('success',msg);
  });

</script>
@endif 
@if ($error = Session::get('error'))
<script type="text/javascript">
  $(document).ready(function(){
     var msg = "{{ $error }}";
     notify('error',msg);
  });
</script>
@endif
<script type="text/javascript">
  $(document).ready(function(){  

    tabvalue = localStorage.getItem('adminCompanyShowTab');
    if (tabvalue) {
      $('.tab-pane').removeClass('active')
      $('.nav-link').removeClass('active')
      $('.nav-link').each(function(){
          var data = $(this).attr('data-tabvalue');
          if (data==tabvalue) {
            $(this).addClass('active')
            $(tabvalue).addClass('active')
          }
      });
    }
    $('.nav-link').on("click", function(){
      var tabvalue = $(this).attr('data-tabvalue');
      localStorage.setItem('adminCompanyShowTab', tabvalue);
    });
    
     $('.select2').select2();
     $('.modal_view').on('click', function () {
         var link = $(this).data('link');
         var title = $(this).data('title1');
         modal_call(title, link); 
     });
  });
</script>

<script>
$(function(){

  $('.members_priority_options').on('click', function(){

    var form_data={
      _token: "{{ csrf_token() }}",
      company_id: {{ $company_details->id }},
      priority: $(this).data('priority')
    }

    $.post("{{ route('admin.ajax-post', ['name'=>'members_priority_options']) }}", form_data).done(function(res){

      if(res.msg) var msg=res.msg
      else msg="Status Updated Successfuly!."

      pop_up_msg(msg, 'success', function(){
        window.location.reload();
      });
      
    }).fail(function(error){

      pop_up_msg(
        'Sorry!, request submission failed.',
        'error'
      );

    });

  });

  $('.subscriber_settings').on('change', function(){

    var form_data={
      _token: "{{ csrf_token() }}",
      company_id: {{ $company_details->id }},
      field: $(this).attr('name'),
      checked: $(this).prop('checked')
    }

    $.post("{{ route('admin.ajax-post', ['name'=>'member_subscriber_settings']) }}", form_data).done(function(res){

      if(res.msg) var msg=res.msg
      else msg="Status Updated Successfuly!."

      pop_up_msg(msg);
      
    }).fail(function(error){

      pop_up_msg(
        'Sorry!, request submission failed.',
        'error'
      );

    });

  });

  $('.subscriber_rating').jRate({
    rating: {{ $company_details->rating ?? 0 }},
    count: 3,
    precision: 1,
    min:0,
    max:3,
    onSet: function(rating){

      var form_data={
        _token: "{{ csrf_token() }}",
        company_id: {{ $company_details->id }},
        field: 'rating',
        rating: rating
      }

      $.post("{{ route('admin.ajax-post', ['name'=>'member_subscriber_settings']) }}", form_data).done(function(res){

        if(res.msg) var msg=res.msg
        else msg="Status Updated Successfuly!."

        pop_up_msg(msg);
        
      }).fail(function(error){

        pop_up_msg(
          'Sorry!, request submission failed.',
          'error'
        );

      });

    }//End of on set event
  });


  $('.apply_preference_status').on('change', function(){

    var form_data={
      _token: "{{ csrf_token() }}",
      company_id: {{ $company_details->id }},
      field: $(this).attr('name'),
      checked: $(this).prop('checked')
    }

    $.post("{{ route('admin.ajax-post', ['name'=>'apply_preference_status']) }}", form_data).done(function(res){

      if(res.msg) var msg=res.msg
      else msg="Status Updated Successfuly!."

      window.location.reload();

      pop_up_msg(msg);
      
    }).fail(function(error){

      pop_up_msg(
        'Sorry!, request submission failed.',
        'error'
      );

    });

  });

  //$("input[type='checkbox']").rcSwitcher();

    function change_state(va){
        $('#state').val(va);
    }

    function change_btn(thiss){
        $('#savepic').hide();
        $('#inppic').hide();
        $('#'+thiss).show();
    }

    function readURL(input){

        if(input.files && input.files[0]){
            var reader=new FileReader();
            reader.onload=function(e){
                $('#blah').attr('src', e.target.result);
            }

            reader.readAsDataURL(input.files[0]);
            change_btn('savepic');
            change_state('saving');
        }

    }

    $('body').on('click','.set_image', function(){
        $('#imgInp').click();
    });

    $("#imgInp").change(function(){
        readURL(this);
    });

    $('body').on('click','.img_form',function(){
        $('#company_logo_form').submit();
    });

    $('#form_icon').on('click', function(){

        var check=$('#form_pin').val();

        if(check=='on'){

            $('#form_pin').attr('checked',false);
            $('#form_pin').val('off');
            $('#form_icon').addClass('fa-rotate-45');

        }else{

            $('#form_pin').attr('checked',true);
            $('#form_pin').val('on');
            $('#form_icon').removeClass('fa-rotate-45');

        }

    });

});
</script>
@include('agent.elements.email_modal')
@include('agent.elements.input_modal')
@include('agent.elements.info_modal')
<script src="//code.iconify.design/1/1.0.0-rc5/iconify.min.js"></script>
<script type="text/javascript">
  $('.form-delete').click(function(e){
    e.preventDefault();
    $form = $(this);
    swal({
      title: "Are you sure?",
      text: "You will not be able to recover this data!",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes, delete!",
      cancelButtonText: "No, cancel!",
      closeOnConfirm: false,
      closeOnCancel: false
    });
    $('button.confirm').on('click',function(){
      $form.submit();
    });
  });
</script>

<script type="text/javascript">
  $('.office_add').on('click', function(){
      var link = $(this).data('link');
      modal_call('Add Office',link); //modal_call(title,route);
  });
  $('.subagent_user_create').on('click', function(){
      var link = $(this).data('link');
      modal_call('Add New User',link); //modal_call(title,route);
  });
    // edit user
  $('.subagent_user_edit').on('click', function(){
      var link = $(this).data('link');
      modal_call('Update User',link); //modal_call(title,route);
  });
  $('.modal_view').on('click', function(){
        var link = $(this).data('link');
        modal_call("Sub-agent's User Information",link); //modal_call(title,route);
    });
    $('.modal_input').on('click', function(){
        var link = $(this).data('link');
        modal_input('Change Password',link); //modal_input(title,route);
    });
</script>
<script type="text/javascript">
  $('.subagent_user_delete').click(function(e){
      e.preventDefault();
      $form = $(this);
      swal({
          title: "Are you sure?",
          text: "You will not be able to recover this data!",
          type: "warning",
          showCancelButton: true,
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Yes, delete!",
          cancelButtonText: "No, cancel!",
          closeOnConfirm: false,
          closeOnCancel: false
      });
      $('button.confirm').on('click',function(){
          $form.submit();
      });
  });
</script>

@endpush