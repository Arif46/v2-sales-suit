@extends('admin.layouts.admin')

@section('content')
@push('css-head')
    <link rel="stylesheet" href="{{asset('assets/css/separate/pages/profile.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/css/lib/summernote/summernote.css')}}"/>
	<link rel="stylesheet" href="{{ asset('/assets/css/separate/pages/editor.min.css')}}">
	<link rel="stylesheet" href="{{ asset('/assets/custom/switch/rcswitcher.css') }}">
	<link rel="stylesheet" href="{{ asset('/assets/custom/css/custom_style.css')}}">
	<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
	<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">
	<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">	
	<link rel="stylesheet" href="{{ asset('assets/css/full_profile.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/lib/datatables-net/datatables.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/separate/vendor/datatables-net.min.css') }}">
	<style type="text/css">
		.title_div{
			display: flex;
			border-bottom: 1.5px solid #f2f3f5;
		    padding-bottom: 7px;
		    margin-bottom: 10px;
		    font-size: 14px;
    		font-weight: 700;
		}
		.title_div .right{
			margin-left: auto;
		}
		.title_div .left strong{
			font-size: 14px;
    		font-weight: 700;
		}
		.company_info_div1 .left dt{
			font-size: small;
    		font-weight: 600;
		}
		.title_div .right dt .fa-play-circle{
			font-size: 12px;
		}
		#title_design_div_title{
			border: 1px solid #f2f3f5;
		}
		#title_design_div_line{
			border-bottom: 1px solid #f2f3f5;
		}
		.company_info_div1{
			display: flex;
			min-height: 40px;
		}
		.company_info_div1 .left strong{
			font-size: 13px;
    		font-weight: 700;
		}
		.company_info_div1 .right{
			margin-left: auto;
		}
		.company_info_div1 .right img{
			height: 26px; 
			border-radius: 50%; 
			width: 26px;
		}
		.company_info_div1 .right .country{
			font-size: 13px;
    		font-weight: 700;
    		height: 14px;
		}
		.company_info_div1 .right .city{
			font-size: 13px;
		}
		/*.company_info_div2 img{
			width: 100%;
    		height: 110px;
    		border: 1px solid #f2f3f5;
    		border-radius: 12%;
		}*/
		.company_info_div2 img{
			width: 85%;
		    height: 95px;
		    border: 1px solid #f2f3f5;
		    border-radius: 6%;
		    margin: 8px;
		}
		.contact_info{
			display: flex;
			width: 100%;
		}
		.contact_info .left{
			width: 60%;
		}
		.contact_info .right{
			width: 40%;
		}
		.flex_info_div{
			display: flex;
			width: 100%
		}
		.flex_info_div div{
			width: 25%
		}
		.links_div .fa{
			font-size: medium;
			padding-right: 4px;
			color: #b8b8b8;
		}
		.agreement_div .left{
			align-self: center;
		}
		.agreement_div .title_div{
			padding-bottom: 2px;
		}
		.expiry_date_div span{
			display: flex;
    		font-size: 12px;
		}
		.expiry_date_div{
			background: #f2f3f5;
		    padding: 10px 10px 5px;
		    border-top-left-radius: 5px;
		    border-top-right-radius: 5px;
		    border-bottom-left-radius: 5px;
		    border-bottom-right-radius: 5px;
		    margin-bottom: 10px;
		}
		.expiry_date_div .renew{
			width: 55px;
		    background: #fff;
		    text-align: center;
		    border-top-left-radius: 5px;
		    border-top-right-radius: 5px;
		    border-bottom-left-radius: 5px;
		    border-bottom-right-radius: 5px;
		    font-size: 11px;
		    color: #bc3939;
		}
		.expiry_date_div .new{
			width: 55px;
		    background: #fff;
		    text-align: center;
		    border-top-left-radius: 5px;
		    border-top-right-radius: 5px;
		    border-bottom-left-radius: 5px;
		    border-bottom-right-radius: 5px;
		    font-size: 11px;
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
		.tab_div .btn-rounded .fa-plus{
			font-size: smaller;
		}
		.tab_div .tabs-section-nav.tabs-section-nav-inline .nav-item:first-child{
			margin-left: 0;
		}
		.tab_div .tabs-section-nav.tabs-section-nav-inline .nav-item:last-child{
			margin-right: 0;
		}
		.tab_div .tabs-section-nav.tabs-section-nav-inline .nav-item{
			margin: 0 11px -1px;
		}
		.tab_div .tabs-section-nav.tabs-section-nav-inline .nav-link{
			font-size: smaller;
			font-weight: 600;
		}
		.tab_div .tabs-section-nav.tabs-section-nav-inline .nav{
			background: #fff;
			border: none;
		}
		.tab_div .tabs-section{
			margin-bottom: -2px;
		}
		.tab_div .tab-content table{
			width: 100%;
		}
		dt{
			word-wrap: break-word;
		}
		.agreement_add_btn{
			font-size: 14px;
		    font-weight: 400;
		    height: 19px;
		    padding: 0 7px;
		    font-size: .8125rem;
		    line-height: 19px;
		    background-color: #00a8ff !important;
		    border-color: #00a8ff !important;
		    margin: 0;
		}
		.agreement_add_btn .fa-plus{
			font-size: smaller;
		}
		ul.status_dots{
		    list-style: none;
		    margin: 1px 5px 0 0;
		}
		ul.status_dots li{
		    display: inline-flex;
		}
		ul.status_dots li div{
		    width: 10px;
		    height: 10px;
		    border-radius: 100%;
		}
		.average{
		    background: #f1a438;
		}
		.good{
		    background: #00b050;
		}
		.poor{
		    background: #c00000;
		}
		/*Table Style*/
		.divTable{
			display: table;
			width: 100%;
		}
		.divTableRow {
			display: table-row;
		}
		.divTableHeading {
			background-color: #EEE;
			display: table-header-group;
		}
		.divTableCell, .divTableHead {
			display: table-cell;
			padding: 3px 10px;
		}
		.divTableHeading {
			background-color: #EEE;
			display: table-header-group;
			font-weight: bold;
		}
		.divTableFoot {
			background-color: #EEE;
			display: table-footer-group;
			font-weight: bold;
		}
		.divTableBody {
			display: table-row-group;
		}
		#tab_table_header .divTableCell{
			font-weight: bold;
		}
		#report_tbl td{
			height: 40px !important;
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
			padding: 0 10px;
		}
	</style>
@endpush
<div class="page-content">
    <div class="container-fluid">

        @if($errors->any())
	        <div class="row">
	        	<div class="col-lg-12">	
	        		<div class="alert alert-warning alert-dismissible">
    					<button type = "button" class="close" data-dismiss = "alert">x</button>
							@foreach($errors->all() as $error)
							<p class="">{{ $error }}</p>
							@endforeach
					</div>						
	        	</div>
	        </div>
        @endif

        <div class="row">
			<div class="col-lg-5 col-lg-pull-5 col-md-5 col-sm-5">
				<section class="box-white">
					<div class="title_div">
						<div class="left">
							<strong>{{ $company_details->name }}</strong>
						</div>
						<div class="right">
							<dt>
								<div class="tbl-cell tbl-cell-action-bordered" style="padding:0 5px !important;">
								 <img class="img-responsive" height="20px" src="{{flag_url(cn($company_details,'company_country.iso_3166_2','#'))}}" title="{{ cn($company_details, 'company_country.full_name') }}" data-placement="top" aria-describedby="tooltip33676" onerror="this.src='{{ no_img() }}'">
							</div>
								
							</dt>
						</div>
 





					</div>

					<div class="company_info_div1">
						<div class="info-palate" style="margin: 10px 0 0px;">
							<div id="title_design_div">
		                      <strong id="title_design_div_title">Company Details</strong>
		                      <div id="title_design_div_line">
		                      </div>
		                   {{--    <div class="add_new edit_company" data-link="{{ url('agent/subagents/edit_company') }}/{{$company_details->id}}">
		                        <span title="Edit Company Details"> <i class="fa fa-pencil"></i>
		                        </span>
		                      </div> --}}
		                    </div>
	                    </div>
	                </div>
					
					
					<div class="row company_info_div2 mt-1 mb-3">
						<div class="col-md-3 pr-0">

							@if(file_exists(public_path('/uploads/files/subagent_source').'/'.$company_details->logo) && $company_details->logo != null)
							<img class="img-responsive" src="{{ asset('/uploads/files/subagent_source').'/'.$company_details->logo }}" alt="{{ $company_details->name }}">
							@else
	                        <img class="img-responsive" src="{{ asset('/assets/custom/img/sams1.png') }}" alt="SAMS Global">
	                        @endif

	                        {!! Form::open(array('route'=>'subagent_image_store','method'=>'POST','enctype'=>'multipart/form-data','id'=>'subagent_img_form')) !!} 
	                        <span id="inppic">
			                    {{-- <span class="set_image" style="top: 2px;left: 10px;"> --}}
			                    <span class="set_image" style="top: 8px;left: 16px;">
			                    <i class="fa fa-camera"></i>
			                    </span>
			                    <input type="file" style="display: none;" id="imgInp" name="img" accept="image/*">
		                    </span>
		                    <span id="savepic" style="display:none;">
			                    <span class="img_form" onclick="change_btn('inppic'); change_state('normal');" style="top: 7px;left: 16px;">
			                    <i class="fa fa-save"></i>
			                    </span>
		                    </span>
		                    <input type="hidden" name="subagent_id" value="{{$company_details->id}}" /> 
		                    {!! Form::close() !!}
		                    
						</div>
						<div class="col-md-9 info-palate my-0">
							<dl style="min-height: 48px;">
		                      <dd>Address</dd>
		                      <dt>{{ $company_details->address }} @if($company_details->city), {{ $company_details->city }} @endif @if($company_details->zipcode), {{ $company_details->zipcode }} @endif</dt>
		                      <dd>Website</dd>
		                      <dt>	{{ $company_details->website }}
		                       </dt>
		                    </dl>

		                    <div class="contact_info">
		                    	<div class="flex_info_div">
		                    		<dl class="mb-0">
				                      <dd>Contact</dd>
				                      <dt>
				                      	@if(cn($company_details, 'company_calling_code.calling_code', NULL))
				                      	+{{ $company_details->company_calling_code->calling_code }}
				                      	@endif
				                      	{{ $company_details->business_contact }}
				                      </dt>
				                      
				                    </dl>
		                    	</div>
		                    	<div>
		                    		<dl class="mb-0">
				                      <dd>Email</dd>
				                     <dt>{{ $company_details->business_email }}</dt>
				                      
				                    </dl>
		                    	</div>
		                    	

		                    </div> 
						</div>
					</div>
					<div class="info-palate">
	                    <div id="title_design_div">
	                      <strong id="title_design_div_title">Director Details</strong>
	                      <div id="title_design_div_line">
	                      </div>
	                     
	                     
	                    {{--   <div class="add_new edit_director" data-link="{{ url('agent/subagents/edit_director') }}/{{ $company_details->id }}">
	                        <span title="Edit Director Details"> <i class="fa fa-pencil"></i>
	                        </span>
	                      </div>
	                     
	                      <div class="add_new edit_director" data-link="{{ url('agent/subagents/edit_director') }}/{{ $company_details->id }}">
	                        <span title="Add Director Details"> <i class="fa fa-pencil"></i>
	                        </span>
	                      </div> --}}
	                  
	                  
	                    </div>
	                    {{-- @if($subagent->type==1) --}}
	                    
	                    <div class="flex_info_div">
	                    	<div>
	                    		<dl>
			                      <dd>Name</dd>
			                      <dt>{{ $director->name }}</dt> 
			                     
			                    </dl>
	                    	</div>
	                    
	                    	<div>
	                    		<dl>
			                      <dd>Contact</dd>
			                    <dt> + {{ @$director_contacts->contact_country->calling_code }} {{ $director_contacts->contact}}</dt> 
			                    </dl>
	                    	</div>
	                    	
	                    </div>
	                    <div class="flex_info_div">
	                    	<div>
	                    		<dl>
	                    			<dd>
			                     Email</dd>
			                      <dt>{{ $director->email }}</dt>
			                    </dl>
	                    	</div>
	                    </div>
	              
	                    {{-- @endif --}}
                  </div>
                  <div class="info-palate">
                    <div id="title_design_div">
                      <strong id="title_design_div_title">Other Information</strong>
                      <div id="title_design_div_line">
                      </div>
                   {{--    <div class="add_new edit_other" data-link="{{ url('agent/subagents/edit_other') }}/{{ $company_details->id }}">
                        <span title="Edit Other Information"> <i class="fa fa-pencil"></i>
                        </span>
                      </div> --}}
                    </div>
                    <div class="flex_info_div">
                    	
                    	<div>
                    		<dl>
		                      <dd class="left">Membership</dd>
		                    <dt>
		                      	
								Since {{ date('d M Y',strtotime($company_details->created_at)) }}
							
							  </dt> 
		                    </dl>
                    	</div>
                    	<div class="right">
                    		<dl>
		                      <dd>No of Branch Offices</dd>
		                     {{ $company_details->offices->count() }}</dt> 
		                    </dl>
                    	</div>
                   
                    </div>
                  </div>
                  <div class="info-palate">
                    <div id="title_design_div">
                      <strong id="title_design_div_title">Market Countries</strong>
                      <div id="title_design_div_line">
                      </div>
                    </div>
                    <div class="company_info_div1">
                 		<div class="flex_info_div links_div left">
                    	{{-- <a href="{{ json_decode($subagent->contact_details,true)['website'] ?? '#'}}" target="_blank"><i class="fa fa-globe"></i></a>
                    	<a href="{{ json_decode($subagent->contact_details,true)['facebook'] ?? '#' }}" target="_blank"><i class="fa fa-facebook-official"></i></a>
                    	<a href="{{ json_decode($subagent->contact_details,true)['linkedin'] ?? '#' }}" target="_blank"><i class="fa fa-linkedin-square"></i></a>
                    	<a href="{{ json_decode($subagent->contact_details,true)['twitter'] ?? '#'}}" target="_blank"><i class="fa fa-twitter-square"></i></a> --}}
                    	@if($company_details->market_countries)
                    	@foreach($company_details->market_countries as $row)

                    		<dt>
								<div class="tbl-cell tbl-cell-action-bordered" style="padding:0 5px !important;">
								 <img class="img-responsive" height="20px" src="{{flag_url(cn($row,'iso_3166_2','#'))}}"  title="{{ $row->name }}" data-placement="top" aria-describedby="tooltip33676" onerror="this.src='{{ no_img() }}'">
							</div>
								
							</dt>
							@endforeach
							@endif
                    </div>
                    <div class="right">

                    	@if($director->verified)						
						<span class="badge badge-success" title="{{ $director->id }}">Email Verified</span>
						@else
						<span id="verify_email" class="badge badge-warning hand" data-agent-id="{{ $director->id }}">Please!, Verify Email</span>
						@endif
					
					</div>
					</div>
					<div>
						<span class="badge badge-primary hand open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'admin_add_market_country', 'company_id'=>$company_details->id]) }}" data-title="Add Market Country">
							Add Market Country
						</span>
					</div>
                  </div>
				</section>
			</div><!--.col- -->
			<div class="col-lg-7 col-lg-pull-7 col-md-7 col-sm-7">
				<section class="box-white">
					<div class="title_div">
						<div class="left">
							<strong>Report <small class="text-muted" style="display: inline-block; font-size: smaller;"> Academic Year {{now()->format('Y')}} </small></strong>
						</div>
						
					</div>
			
				</section>
			</div><!--.col- -->
		</div><!--.row-->

		<div class="row agreement_div">
			<div class="col-lg-3 col-lg-pull-3 col-md-3 col-sm-3">
				<div class="row">
					<div class="col">
						
						<section class="box-white pt-1">
					<div class="title_div" style="padding: 12px 0;">
						<div class="left">
							<strong>Membership Details</strong>
						</div>
					
					</div>
					
				</section>


					</div>
				</div>

				<div class="row">
					<div class="col">
						<section class="box-white pt-1">
					<div class="title_div" style="padding: 12px 0;">
						<div class="left">
							<strong>Supervisor </strong>

						</div>
						@if(Auth::guard('admin')->user()->type==1)
						<div class="right">
							<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
<i class="fa fa-pencil"> </i>
</button>
							
						</div>
						@endif


					</div>

					{{@$company_details->supervisor->name}}
					
					
				</section>

					</div>

				</div>


			</div>
			<div class="col-lg-9 col-lg-pull-9 col-md-9 col-sm-9 tab_div">
				<section class="box-white pt-1">
					<div class="title_div">
							<section class="tabs-section">
							<div class="tabs-section-nav tabs-section-nav-inline">
								<ul class="nav" role="tablist">
								
										<li class="nav-item">
										<a class="nav-link active" href="#tabs-4-tab-6" role="tab" data-toggle="tab">
											Offices
										</a>
									</li>

									<li class="nav-item">
										<a class="nav-link" href="#tabs-4-tab-4" role="tab" data-toggle="tab">
											User List
										</a>
									</li>

									<li class="nav-item">
										<a class="nav-link" href="#tabs-4-tab-3" role="tab" data-toggle="tab">
											Invoice
										</a>
									</li>
									
									
								
									
									
								</ul>
							</div>
						</section>
					</div>



							<div class="tab-content">
			
				<div role="tabpanel" class="tab-pane  fade in active show" id="tabs-4-tab-6">
						
							@if($company_details->offices->count()>0)
							<div class="tbl_header_btn_div">
								<div class="left">
									
								</div>
								<div class="right">
									{{-- <button class="btn btn-info btn-rounded office_add" data-link="{{ url('admin/member/add_office') }}/{{ $company_details->id }}" type="button" aria-haspopup="true" aria-expanded="false">
		                           <i class="fa fa-plus"></i> Add
		                        </button> --}}

								</div>
							</div>
							<table class="table table-bordered table-striped" id="tab_tbl">
			                    <thead>
			                    	<tr>
			                            <th class="text-center">SL</th>
			                            <th>Office Name</th>
			                            <th>Country</th>
			                            <th>Email</th>
			                            <th>Address</th>
			                            <th>Hours </th>
			                           
			                        </tr>
			                    </thead>
			                    <tbody>
			                    	@foreach($company_details->offices as $key=>$row)
			                        <tr>
			                            <td class="text-center">{{ ++$key }}</td>
			                            <td>{{ $row->name }} <br/>
			                            	@if($row->officetype=='Branch Office')
			                            	<span class="badge badge-info"> Branch</span>
			                            	@elseif($row->officetype=='Head Office')
			                            	<span class="badge badge-success"> Head Office</span> 
			                            	@endif
			                            </td>
			                            <td style="display: flex;padding-top: 4px;">
			                            	<img class="img-responsive" src="{{flag_url(cn($row,'country.iso_3166_2','#'))}}" alt="{{ $row->country->full_name }}"  title="" data-placement="top" aria-describedby="tooltip33676" onerror="this.src='{{no_img()}}'" style="width: 20px;height: 14px;margin-right: 3px;">
											{{ $row->country->name }}
			                            </td>
			                            <td>{{ $row->email }}</td>
			                            <td>{{ $row->address }}</td>
			                            <td>
			                            	@php 
			                            	$office_start = json_decode($row->working_hour,true)['start'];
			                            	$office_end = json_decode($row->working_hour,true)['end'];
			                            	@endphp
			                            	{{@$office_start}} to {{@$office_end}}
										</td>
			                        </tr>
			                        @endforeach
			                    </tbody>
			                </table>
							
							@else
							<div class="tbl_header_btn_div">
								<div class="left">
									<dt><i class="fa fa-warning text-warning mr-1"></i> No Office Available.</dt>
								</div>
								<div class="right">
									<button class="btn btn-info btn-rounded office_add" data-link="{{ url('agent/subagents/office/add') }}/{{ $subagent->id }}" type="button" aria-haspopup="true" aria-expanded="false">
		                           <i class="fa fa-plus"></i> Add
		                        </button>
								</div>
							</div>
							@endif
							
						</div>		
						
					
						<div role="tabpanel" class="tab-pane fade" id="tabs-4-tab-4">
							@if($company_details->agents->count()>0)
							<div class="tbl_header_btn_div">
								<div class="left">
									
								</div>

							</div>
							<table class="table table-bordered table-striped" id="tab_tbl">
			                    <thead>
			                    	<tr>
			                            <th class="text-center">SL</th>
			                            <th>Name</th>
			                            <th>Email</th>
			                            <th class="text-center">Status</th>
			                            <th>Last Login </th>
			                           
			                        </tr>
			                    </thead>
			                    <tbody>
			                    	@foreach($company_details->agents()->orderBy('name','ASC')->get() as $key => $row)
			                        <tr>
			                            <td class="text-center">{{ ++$key }}</td>
			                            <td>{{ $row->name }}</td>
			                            <td>{{ $row->email }}</td>
			                            <td class="text-center">
			                            	 @if($row->status == 1) <span class="badge badge-success">Active </span>
			                            	 @else <span class="badge badge-warning"> Inactive </span>
			                            	@endif
			                            </td>
			                            <td>{{$row->last_login->start_time}} </td>
			                      
			                        </tr>
			                        @endforeach
			                    </tbody>
			                </table>
							
							@else
							<div class="tbl_header_btn_div">
								<div class="left">
									<dt><i class="fa fa-warning text-warning mr-1"></i> No User Available.</dt>
								</div>
								<div class="right">
									<button class="btn btn-info btn-rounded subagent_user_create" data-link="{{ url('agent/subagents/users/create') }}/{{$company_details->id}}" type="button" aria-haspopup="true" aria-expanded="false">
		                           <i class="fa fa-plus"></i> Add
		                        </button>
								</div>
							</div>
							@endif
						</div>
						
					

						<div role="tabpanel" class="tab-pane fade" id="tabs-4-tab-3">
							<dt><i class="fa fa-warning text-warning mr-1"></i> No Invoice Available.</dt>
						</div>
						
						
					</div>


					
				
			</div>
		</div>


    </div><!--.container-fluid-->
</div><!--.page-content-->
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
@endsection

@push('scripts')
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
<script src="{{ asset('assets/js/lib/datatables-net/datatables.min.js') }}"></script>

<script type="text/javascript">

$(function(){

	$('#verify_email').on('click', function(){

		var agent_id=$(this).data('agentId');

		swal({
		  title: "Are you sure?",
		  text: "A email verification link will send to this registered email inbox. Press Yes to Confirm.",
		  type: "warning",
		  showCancelButton: true,
		  confirmButtonClass: "btn-success",
		  confirmButtonText: "Yes",
		  cancelButtonText: "Cancel"
		},
		function(isConfirm){

			if(isConfirm){

				data={
					agent_id: agent_id,
					_token: "{{ csrf_token() }}"
				};

				$.post("{{ route('members-post', ['name'=>'send_email_verification_link']) }}", data).done(function(res){

					console.log(res);
			    	
				});

			}

		});

	});

});

$('.subagent_delete').click(function(e){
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

@if($message = Session::get('success'))
<script type="text/javascript">
    $(document).ready(function(){
        var msg = "{{ $message }}";
        notify('success',msg);
    });
</script>  
@endif

<script src="{{ asset('assets') }}/js/lib/summernote/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        //$('.summernote').summernote();
        $('.summernote').summernote({
              height: 250,   //set editable area's height
              codemirror: { // codemirror options
                theme: 'monokai'
              }
            });
    });
</script>

<script>
$('.add_contact').on('click', function(){
    var link = $(this).data('link');
    modal_call('Add New Contact',link); //modal_call(title,route);
});
</script>
<script>
$('.edit_contact').on('click', function(){
    var link = $(this).data('link');
    modal_call('Edit Contact Details',link); //modal_call(title,route);
});
</script>
<script>
$('.edit_company').on('click', function(){
    var link = $(this).data('link');
    modal_call('Edit Company Details',link); //modal_call(title,route);
});
</script>
<script>
$('.subagent_edit_basic_info').on('click', function(){
    var link = $(this).data('link');
    modal_call('Edit Basic Info',link); //modal_call(title,route);
});
</script>
<script>
$('.edit_director').on('click', function(){
    var link = $(this).data('link');
    modal_call('Company Director',link); //modal_call(title,route);
});
</script>
<script>
$('.edit_other_info').on('click', function(){
    var link = $(this).data('link');
    modal_call('Edit Other Information',link); //modal_call(title,route);
});
</script>
<script>
$('.add_conditional_commission').on('click', function(){
    var link = $(this).data('link');
    modal_call('Add Proposed Commission',link); 
});
$('.edit_conditional_commission').on('click', function(){
    var link = $(this).data('link');
    modal_call('Edit Proposed Commission',link); //modal_call(title,route);
});
</script>
<script>
$('.edit_source_info').on('click', function(){
    var link = $(this).data('link');
    modal_call('Edit Source Information',link); //modal_call(title,route);
});
</script>
<script>
$('.add_commission_structure').on('click', function(){
    var link = $(this).data('link');
    modal_call('New Commission Structure',link); //modal_call(title,route);
});
$('.edit_commission_structure').on('click', function(){
    var link = $(this).data('link');
    modal_call('Edit Commission Structure',link); //modal_call(title,route);
});
</script>
<script>
	$('.edit_term_condition').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Edit Terms and Condition',link); //modal_call(title,route);
	});
	$('.add_agreement_details').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Agreement Details',link); //modal_call(title,route);
	});
	$('.edit_agreement').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Agreement Edit',link); //modal_call(title,route);
	});
	//bank
	$('.bank_add').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Add Bank Details',link); //modal_call(title,route);
	});
	$('.edit_bank').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Edit Bank Details',link); //modal_call(title,route);
	});
	// branches

	$('.branch_add').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Add Branch Details',link); //modal_call(title,route);
	});
	$('.edit_branch').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Edit Branch Details',link); //modal_call(title,route);
	});

	$('.add_document').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Upload Document',link); //modal_call(title,route);
	});

	$('.edit_other').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Edit Other Information',link); //modal_call(title,route);
	});

	$('.office_add').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Add Office',link); //modal_call(title,route);
	});



</script>
{{-- Delete key contact --}}
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script type="text/javascript">
    $('.key_contact_delete').click(function(e){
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
    // delete agreement
    $('.delete_agreement').click(function(e){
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
    $('.delete_conditional_commission').click(function(e){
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
    $('.subagent_bank_delete').click(function(e){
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
    $('.subagent_branch_delete').click(function(e){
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
    $('.add_document_delete').click(function(e){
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
{{-- subagent users --}}

<script type="text/javascript">
	// hide right sidebar
	$('body').removeClass('control-panel-compact control-panel');
	 // create new user

    $('.subagent_user_create').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Add New User',link); //modal_call(title,route);
	});
    // edit user
	$('.subagent_user_edit').on('click', function(){
	    var link = $(this).data('link');
	    modal_call('Update User',link); //modal_call(title,route);
	});
    $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();
        $("input[type='checkbox']").rcSwitcher();
        $('.table').DataTable();
    });
    $('.modal_view').on('click', function(){
        var link = $(this).data('link');
        modal_call("Sub-agent's User Information",link); //modal_call(title,route);
    });
    $('.modal_input').on('click', function(){
        var link = $(this).data('link');
        modal_input('Change Password',link); //modal_input(title,route);
    });

    $("input[type='checkbox']").rcSwitcher().on({'toggle.rcSwitcher': function( e, dataObj, changeType ){
            var id = $(this).data('id');
            var urll="{{ url('agent/subagents/users/status') }}/"+id;
            var msg_success = 'Status Updated Successfully.';
            var msg_error = 'Something went wrong!';
            $.ajax({
                url:urll,
                success: function(data){
                   notify('success',msg_success);
                },
                error: function (data) {
                    notify('error',msg_error);
                }
            });
        },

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

    <script type="text/javascript">
    	function change_btn(thiss){
     $('#savepic').hide();
     $('#inppic').hide();
     $('#'+thiss).show();
  }
  function change_state(va){
     $('#state').val(va);
  }
  $('body').on('click','.set_image',function(){
     $('#imgInp').click();
  });
  function readURL(input) {
     if (input.files && input.files[0]) {
         var reader = new FileReader();
         reader.onload = function(e) {
             $('#blah').attr('src', e.target.result);
         }
         reader.readAsDataURL(input.files[0]);
             change_btn('savepic');
         change_state('saving');
     }
  }
  $("#imgInp").change(function() {
     readURL(this);
  });
  $('body').on('click','.img_form',function(){
     $('#subagent_img_form').submit();
  });
  $('#form_icon').on('click', function(){
     var check = $('#form_pin').val();
     if(check == 'on'){
         $('#form_pin').attr('checked',false);
         $('#form_pin').val('off');
         $('#form_icon').addClass('fa-rotate-45');
     }else{
         $('#form_pin').attr('checked',true);
         $('#form_pin').val('on');
         $('#form_icon').removeClass('fa-rotate-45');
     }
  });
    </script>

<script src="//code.iconify.design/1/1.0.0-rc5/iconify.min.js"></script>
{{-- /subagent users --}}

@include('agent.elements.info_modal')
@include('agent.elements.input_modal')

@endpush