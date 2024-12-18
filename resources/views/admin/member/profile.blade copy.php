@extends('admin.layouts.admin')

@push('css-head')

<style type="text/css">
	.user_profile{
		font-size: 12px;
	}
	.user_profile .card{
		border: none;
		padding: 16px;
	}
	.user_profile .part_1 .company_box .left img{
		width: 65px;
	    height: 65px;
	    border-radius: 50%;
	}
	.user_profile .part_1 .basic_info_box{
	    margin-top: 15px;
	}
	.user_profile .part_1 .basic_info_box .user_name{
	    font-size: 20px;
    	font-weight: 600;
    	display: block;
	}
	.user_profile .part_1 .basic_info_box .user_designation{
	    background: #dedbf1;
	    /*font-weight: 600;*/
	    color: #2e1153;
	    padding: 2px 8px;
	    border-radius: 4px;
	    border: 1px solid #d8e2e7;
	    display: inline-block;
	}
	.user_profile .part_1 .basic_info_box .etc_info, .user_profile .part_2 .etc_info{
	  	margin-top: 5px;
	  	line-height: 20px;
	  	border-bottom: 0.5px dashed #e3e8ec;
    	padding-bottom: 15px;
	}
	.user_profile .part_1 .basic_info_box .etc_info .fa, .user_profile .part_2 .etc_info .fa{
	  	color: #908f8f;
	}
	.user_profile .part_1 .basic_info_box .etc_info .join_date{
	  	display: block;
	  	margin-top: 15px;
	}
	.user_profile .part_1 .basic_info_box .etc_info .join_date strong{
	  	font-weight: 600;
	}
	.user_profile .part_1, .user_profile .part_2, .user_profile .part_3{
	  	border-bottom: 0.5px dashed #e3e8ec;
	  	padding-top: 16px;
    	padding-bottom: 16px;
    	position: relative;
	}
	/*.user_profile .part_2 dl{
	  	margin-bottom: 6px;
	}*/
	.user_profile .part_2 dl dd, .user_profile .part_3 dl dd{
	  	color: #868e96;
	  	margin-left: 0;
	}
	.user_profile .part_2 dl dt, .user_profile .part_3 dl dt{
	  	/*color: black;*/
	    font-size: 12px;
	    font-weight: 400;
	}

	.user_profile .top_counter_box{
		display: flex;
    	flex-flow: wrap;
	}
	.user_profile .top_counter_box .single_box{
		width: 150px;
		height: 60px;
		border-radius: .25rem;
		margin: 5px 10px 5px 0;
		display: flex;
    text-align: center;
    align-items: center;
    justify-content: center;
    /*border: solid 1px #d8e2e7;*/
    background: #f5f4fd;
	}
	.user_profile .top_counter_box .single_box .counter_text{
		text-align: -webkit-center;
		margin-left: 20px;
	}
	.user_profile .top_counter_box .single_box .counter_text span{
		color: #868e96;
	}
	.user_profile .top_counter_box .single_box .counter_text strong{
		font-weight: 600;
	    font-size: 15px;
	    border-bottom: solid 1px #d8e2e7;
	    margin-bottom: 5px;
	    display: table;

	    text-decoration: overline;
	}
	.user_profile .title_radius {
	    background: #dedbf1;
	    padding: 7px 16px;
	    margin-top: 10px;
	    border-radius: 30px;
	    position: relative;
	    font-size: 12px;
	    font-weight: 700;
	    width: inherit;
	    left: 0;
	    top: -10px;
	}
	.user_profile .single_radius_item {
	    padding: 7px 16px;
	    /*margin-top: 10px;
	    border-radius: 30px;*/
	    border-bottom: 1px solid #e9f0f3;
	    display: flex;
    	width: 100%;
	}
	.user_profile .single_radius_item .left {
	    width: calc(100% - 25px);
	}
	.user_profile .single_radius_item .right {
	    width: 25px;
	    align-self: center;
	}
	.user_profile .single_radius_item:hover {
	    background: #f5f4fd;
	}
	.user_profile .single_radius_item strong {
	    color: rgb(57, 59, 62);
    	font-size: 12px;
	}
	.user_profile .radius_content {
	    position: relative;
    	height: 219px;
	}
	.user_profile .radius_content .no_info_msg {
	    text-align: center;
	    margin: 0px;
	    position: absolute;
	    top: 48%;
	    left: 50%;
	    transform: translate(-50%, -50%);
	    font-size: 12px;
	}

	.user_profile .company_box{
		width: 100%;
		display: flex;
	    line-height: 1.3;
	}
	.user_profile .company_box .left{
		width: 65px;
		align-self: center;
	}
	/*.user_profile .company_box .left img{
		width: 30px;
		border-radius: 50%;
		border: 1px solid;
	}*/
	.user_profile .company_box .right{
		width: calc(100% - 65px);
		align-self: center;
		padding: 5px 10px;
	}
	.user_profile .company_box .right span{
		font-size: 12px; 
		color: #868e96;
	}
	.user_profile .company_box .right strong{
		font-size: 15px;
	}
	.user_profile .label_badge_radius {
	    background-image: linear-gradient(to right, rgb(46 17 83 / 19%), rgb(245, 244, 253));
	    color: rgb(46, 17, 83);
	    border-radius: 20px;
	    padding: 1px 10px;
	    font-size: 11px;
	    font-weight: 400;
	    line-height: 1.3;
	    letter-spacing: .2px;
	    display: inline-block;
	}
	/*.user_profile .package_name {
	    top: -8px;
	    right: 10px;
	    position: absolute;
	}*/
	.user_profile .part_title{
		font-size: 13px;
	    margin: 0px 0 10px;
	    color: #2e1153;
	    font-weight: 600;
	}
	.user_profile .single_stats_row {
	    background-color: rgb(255 255 255);
	    font-size: 12px !important;
	    margin: 0 !important;
	    border: none;
	    border-bottom: 1px solid #e8eef1;
	    border-radius: 0;
	    padding: 8px 0;
	    color: #343434;
	    font-size: 1rem;
	}
	.user_profile .single_stats_row .title {
	    font-size: 12px;
	    color: black;
	    margin-right: 3px;
	}
	.user_profile .top_counter_box .single_box strong{
		font-weight: 600;
	}
	.user_profile .account_manager_part{
		margin-top: 15px;
		position: relative;
	}
	.user_profile .account_manager_part .title{
		color: #868e96;
	}
	.user_profile .account_manager_part .account_manager{
	    color: #fff;
	    width: fit-content;
	    border-radius: 5px;
	    font-size: 12px;
	    font-weight: 600;
	    letter-spacing: .2px;
	    display: flex;
	    border-radius: 15px;
	    height: 26px;
	}
	.user_profile .account_manager_part .account_manager .photo{
	    width: 20px;
	    background: #ceccda;
	    padding: 5px;
	    border-top-left-radius: 5px;
	    border-bottom-left-radius: 5px;
	    border-radius: 15px;
	    width: 27px;
	    font-size: 11px;
	    background: white;
	    border: 1px solid #ceccda;
	    padding: 0;
	    margin-right: 3px;
	}
	.user_profile .account_manager_part .account_manager .name{
	    background: #dedbf1;
	    border-top-right-radius: 15px; 
	    border-bottom-right-radius: 15px;
	    padding: 6px 10px;
	    color: #2e1153;
	}
	.user_profile .account_manager_part .account_manager .photo img{
	    display: block;
	    width: 100%;
	    height: 100%;
	    border-radius: 50%;
	    border-radius: 50%;
	    cursor: default;
	    border: 1px solid;
	}
	.user_profile .account_manager_part .account_manager .name .office{
	    color: #868e96;
	    font-weight: 400;
	    background: #fff;
	    padding: 1px 6px;
	    border-radius: 0.25rem;
	    margin-left: 5px;
	}
	.pro_all_content_part .navbar {
	  display: flex;
	  flex-direction: row;
	  /*width: max-content;*/
	  background-color: #fff;
	  justify-content: flex-start;
	  align-items: center;
	  /*box-shadow: 0 20px 50px -25px #000;*/
	  padding: 0 31px;
	  margin: 10px 0 25px;

	  box-shadow: rgb(216 226 231) 0px 1px 0px 0px;
	}

	.pro_all_content_part .navbar > ul {
	  list-style: none;
	  text-align: center;
	  margin: 0 20px 0 0;
	  position: relative;
	  border-radius: 0.25rem;
	}

	.pro_all_content_part .navbar > ul > li {
	  cursor: pointer;
	    height: 35px;
	    font-size: .8rem;
	    display: flex;
	  justify-content: center;
	    align-items: center;
	   padding: 0;
	   letter-spacing: .1px;
	    font-family: 'Roboto', sans-serif;
	}

	.pro_all_content_part .navbar > ul:nth-child(1) > li {
	    /*width: 50px;*/
	    font-size: .8rem;
	  color: #666666;
	}

	.pro_all_content_part .navbar > ul:hover > li {
	  border-bottom: 2px solid #2e1153;
	  /*height: 33px;*/
	  font-weight: 500;
	}

	.pro_all_content_part .line {
	  background-color: #FF7272;
	  width: 30px;
	  height: 2px;
	  position: absolute;
	}
	.pro_all_content_part .navbar > ul > li a {
	    color: #666666;
	    opacity: .6;
	}
	.pro_all_content_part .navbar > ul:hover > li a {
	    color: #2e1153;
	    opacity: 1;
	}
	.pro_all_content_part .active_nav_bar {
	    /*background-color: #dedbf1;*/
	    transition: all .2s ease-in;
	}
	.pro_all_content_part .navbar > ul:nth-child(1) {
	    margin-left: 0;
	    border-radius: 0.25rem;
	}
	.pro_all_content_part .active_nav_bar li a {
		color: #2e1153 !important;
	    opacity: 1 !important;
	}

	.pro_all_content_part .navbar > .active_nav_bar > li {
	    border-bottom: 2px solid #2e1153;
	    font-weight: 500;
	}


	.pro_all_content_part #tab_data .tab_single_data {
	  display: none;
	}

	.pro_all_content_part #tab_data .tab_single_data.tab_content_visible {
	  display: block;
	}
	.pro_all_content_part .navbar .tab_ul .current_tab {
	    border-bottom: 2px solid #2e1153;
	    font-weight: 500;
	}
	.pro_all_content_part .navbar .tab_ul .current_tab a {
		color: #2e1153 !important;
	    opacity: 1 !important;
	}
	.pro_all_content_part #tab_data .tab_single_data .card {
		padding: 16px;
		border-top-left-radius: 0;
		border-top-right-radius: 0;
	}
	.pro_all_content_part .no_info_radius {
		border-color: #e9f0f3; 
		font-size: 12px !important; 
		color: #dc3545; 
		border-radius: 30px; 
		padding: 8px 15px;
	}
	.content_header {
	    display: flex;
	    width: 100%;
	    line-height: 1.2;
	}
	.content_header .left {
	    width: 40px;
	    align-self: center;
	}
	.content_header .right {
	    width: calc(100% - 40px);
	    align-self: center;
	}
	.content_header .right .main_title {
	    font-size: 18px;
	    font-weight: 600;
	    display: block;
	}
	.content_header .left .fa, .content_header .left .bx {
	    padding: 7px 6px;
	    background: #f1f0fb;
	    border-color: transparent;
	    color: #2e1153;
	    border-radius: 100%;
	    font-size: 14px;
	    border: 1px solid #ceccda;
	}
	.user_profile .part_1{
		padding-bottom: 0;
		border-bottom: none;
	}
	/*.user_profile .part_1 .basic_info_box .options{
		top: -10px;
	    right: 10px;
	    position: absolute;
	}*/
	.user_profile .part_2{
		padding: 16px;
    	border: solid 1px #d8e2e7;
    	border-radius: .25rem;
	}
	.user_profile .part_3{
    	padding: 16px;
	    border: solid 1px #d8e2e7;
	    border-radius: 0.25rem;
	    margin-top: 25px;
	}
	.user_profile .part_3 .single_stats_row .label_badge_radius{
    	float: right;
	}
	.radius_tbl_header {
	    background: #dedbf1;
	    padding: 7px 16px;
	    border-radius: 30px;
	    font-size: 12px;
	    font-weight: 700;
	    width: inherit;
	    display: flex;
	    justify-content: space-between;
	}
	.radius_tbl_body {
	    display: flex;
	    padding: 7px 16px;
	    margin-top: 10px;
	    border-radius: 30px;
	    border: 1px solid #e9f0f3;
	    justify-content: space-between;
	}
	.radius_tbl_body:hover {
	    background: #f5f4fd;
	}
	.user_profile .part_3 .list_table th {
	    padding: 6px 6px 5px 6px !important;
	}
	.user_profile .part_3 .list_table td {
	    height: auto !important;
	    padding: 6px !important;
	}
	.user_profile .account_manager_part .dropdown-toggle{
		padding: 5px 7px;
	    border: 1px solid;
	    font-size: .75rem;
	}
	.due_invoice{
		width: 100%;
	    display: flex;
	    background: #dc3545;
	    border-radius: 0.25rem;
	    padding: 10px;
	    margin-bottom: 30px;
	    color: #fff;
	}
	.due_invoice .left{
		width: 40px;
	}
	.due_invoice .right{
		width: calc(100% - 40px);
		align-self: center;
	}
	.due_invoice .left .due_box{
		background: #fff;
    	color: #dc3545;
	    width: 35px;
	    height: 35px;
	    border-radius: 50%;
	    font-weight: 700;
	    margin: 0 auto;
	    text-align: center;
	    line-height: 35px;
	    letter-spacing: .5px;
	}
	.due_invoice .right .due_details{
		display: flex;
	    padding: 0 8px;
	    justify-content: space-between;
	}
	.due_invoice .right small{
		font-size: 12px;
		padding-top: 0;
		color: #b5aeae !important;
	}
	.due_invoice .right strong{
		font-weight: 600;
	}
	.due_invoice .right .due_details .com_name{
		font-weight: 700;
	}
	.user_profile .part_1 .basic_info_box .options {
	    margin-top: 15px;
	    border-bottom: 0.5px dashed #e3e8ec;
	    padding-bottom: 15px;
	    width: 100%;
    	display: flex;
	}
	.user_profile .part_1 .basic_info_box .options .left {
		width: 50%;
	}
	.user_profile .part_1 .basic_info_box .options .right {
		width: 50%;
		text-align: right;
	}
	.user_profile .part_1 .basic_info_box .options .title {
		font-weight: 600;
	}

	.custom_boots_tab{
      /*padding: 7px;
      border-radius: 0.25rem;
      border: 1px solid #ddd;*/
      border-bottom: none;
    }
    .custom_boots_tab .nav-item .nav-link{
      font-size: 13px;
      font-weight: 600;
      color: #868e96;
      padding: 0.3rem 0.8rem;
    }
    .custom_boots_tab .nav-item.show .nav-link, .custom_boots_tab .nav-link.active{
      color: #2e1153;
      background: #dedbf1;
      /*border-color: #ddd;*/
      border-bottom: 2px solid #2e1153;
    }
    .trail_color{
			background: #e2c4fd !important; 
			color: #4a048b !important;
		}
		.expired_color{
			background: #f3dadc !important; 
			color: #de1528 !important;
		}
		.basic_color{
			background: gainsboro !important;
			color: #625757 !important;
		}
		.pro_color{
			background: #d0f1d0 !important;
			color: #055205 !important;
		}
		.micro_color{
			background: #ffeac3 !important;
			color: #d58a01 !important;
		}
		.user_profile .top_counter_box .single_box .p_name{
			font-size: 16px;
		}
		.user_profile .part_3:nth-child(-n+3){
			background: #f5f4fd;
			border-color: #f5f4fd;
		}
		.user_profile .part_3:nth-child(-n+3) .single_stats_row{
			background: #f5f4fd;
		}
		.user_profile .part_3:nth-child(-n+3) .single_stats_row .label_badge_radius{
			border: 1px solid #fff;
		}
		.pro_all_content_part .navbar{
			margin-bottom: 0;
	    background: #dedbf1;
	    padding: 10px 31px;
	    border-top-left-radius: .25rem;
	    border-top-right-radius: .25rem;
		}
		.user_profile .month_counter_box {
	    display: flex;
	    flex-flow: wrap;
	}
	.user_profile .month_counter_box .month_counter {
	    width: 100px;
	    line-height: 30px;
	    border-radius: .25rem;
	    margin: 5px 10px 5px 0;
	    display: flex;
	    align-items: center;
	    /*border: solid 1px #d8e2e7;*/
	    background: #dedbf1;
	}
	.user_profile .month_counter_box .month_counter .left {
	    width: calc(100px - 35px);
	    background: #dedbf1;
	    text-align: center;
	    border-top-left-radius: 0.25rem;
			border-bottom-left-radius: 0.25rem;
	}
	.user_profile .month_counter_box .month_counter .right {
	    width: 35px;
	    font-weight: 600;
	    text-align: center;
	    background: #fff;
	    border-top-right-radius: 0.25rem;
			border-bottom-right-radius: 0.25rem;
			background: #f5f4fd;
	}
		.user_profile .col-md-8 .top_box_card{
			padding: 10px 16px;
		}
		.user_profile .list_table .circle_img{
			width: 20px;
			height: 20px;
			border-radius: 50%;
		}
		
</style>
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
@endpush

@section('content')
<div class="page-content pr-0">
    <div class="container-fluid">
    	<div class="row user_profile">
    		<div class="col-md-4">
    			<div class="card">
    				<div class="part_1 pt-0">
    					<div class="company_box">
	    					<div class="left">
				                <img src="{{ asset('assets/img/download.png') }}" alt="User Image" id="blah">
	    					</div>
	    					<div class="right">
	    						<strong>Aaera Consultants</strong>
	    						<br>
	    						<span>Noida, India</span>
	    						<div class="etc_info">
							        <span>
							        	<i class="fa fa-phone mr-1 tooltips" title="Contact"></i>
							        	+ 91 9818281569
							        </span>
							        <br>
							        <span>
							        	<i class="fa fa-envelope-o mr-1 tooltips" title="Email"></i>
							        	aaeraconsultants@gmail.com
							        </span>
								</div>
	    					</div>
	    				</div>

						<div class="basic_info_box">
							<div class="etc_info">
						        {{-- <span>
						        	<i class="fa fa-phone mr-1 tooltips" title="Contact"></i>
						        	+ 91 9818281569
						        </span>
						        <br>
						        <span>
						        	<i class="fa fa-envelope-o mr-1 tooltips" title="Email"></i>
						        	aaeraconsultants@gmail.com
						        </span>
						        <br> --}}
						        <span class="join_date">
						        	<i class="fa fa-calendar-plus-o mr-1"></i>
						        	Registration Date: <strong>03 Jul 2021</strong>
						        </span>
						        <span class="join_date mt-0">
						        	<i class="fa fa-calendar-times-o mr-1"></i>
						        	Expire Date: 
						        	<span class="label_badge_radius package_name" style="background: #f3dadc; color: #de1528;">
			                            02 Aug 2021
			                        </span>
						        	{{-- <strong class="text-danger">02 Aug 2021</strong> --}}
						        </span>
							</div>

							<div class="options">
								<div class="left">
									<span class="title">Package</span>
									{{-- <span class="label_badge_radius package_name ml-1" style="background: #d1d1ff;color: #0000b3;">
		                                Enterprise
		                            </span>
		                            <span class="label_badge_radius micro_color ml-1">
		                                Micro
		                            </span>
		                            <span class="label_badge_radius pro_color ml-1">
		                                Pro
		                            </span>
		                            <span class="label_badge_radius basic_color ml-1">
		                                Basic
		                            </span>
		                            <span class="label_badge_radius expired_color ml-1">
			                            Expired
			                        </span> --}}
		    						<span class="label_badge_radius trail_color ml-1">
		                                Trial
		                            </span>
								</div>
								<div class="right">
									<span class="title">Status</span>
									<div class="dropdown action_dropdown ml-1">
			                            <span class="label_badge_radius package_name" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="background: #dedbf1; color: #2e1153; cursor: pointer;">
			                                Regular
			                                <i class="fa fa-angle-down" aria-hidden="true"></i>
			                            </span>
			                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 17px, 0px); will-change: transform; top: 0px; left: 0px; margin-left: -20px;">
					                    	<a href="javascript:void();" class="dropdown-item">Highest Priority</a>
					                      	<a href="javascript:void();" class="dropdown-item">Regular</a>
					                      	<a href="javascript:void();" class="dropdown-item">Potential</a>
					                      	<a href="javascript:void();" class="dropdown-item">Not Perspective</a>
					                      	<a href="javascript:void();" class="dropdown-item">Future Lead</a>
					                    </div>
			                        </div>
								</div>
							</div>
							<div class="account_manager_part">
	    						<span class="title">Account Manager</span>
	    						<div class="d-flex">
	    							<div class="account_manager mr-2">
									  <div class="photo tooltips" title="Manager Name">
									    <img src="{{ asset('/assets/img/photo-92-2.jpg')}}" alt="Account Manager">
									  </div>
									  <div class="photo tooltips" title="Manager Name">
									    <img src="{{ asset('/assets/img/photo-92-2.jpg')}}" alt="Account Manager">
									  </div>
									  <div class="photo tooltips" title="Manager Name">
									    <img src="{{ asset('/assets/img/photo-92-2.jpg')}}" alt="Account Manager">
									  </div>
									</div>
									{{-- <div class="dropdown action_dropdown tooltips" title="Add New" style="transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;">
						                <i class="fa fa-plus dropdown-toggle" type="button"></i>
						            </div> --}}
	    						</div>
	    						<div class="dropdown action_dropdown vanish_btn tooltips" title="Add New Manager" style="position: absolute; top: 0; right: 0;" aria-describedby="tooltip379489">
					                <i class="fa fa-plus dropdown-toggle" type="button" style="padding: 4px 5px; font-size: .71rem;"></i>
					            </div>
	    					</div>
						</div>

						<div class="dropdown action_dropdown vanish_btn tooltips" title="Edit Company Info" style="position: absolute; top: 0; right: 0;" aria-describedby="tooltip379489">
			                <i class="fa fa-pencil dropdown-toggle" type="button" style="padding: 4px 5px;"></i>
			            </div>
    				</div>
    			</div>
    			<div class="card">

    				<div class="part_2">
    					<div class="part_title">
    						Ownership
    					</div>
    					<div class="etc_info" style="padding-bottom: 0; border-bottom: none;">
    						<span>
    							<i class="fa fa-user mr-1 tooltips" title="Owner Name"></i>
					        	Farah Diba Sonda
					        </span>
					        <br>
					        <span>
					        	<i class="fa fa-map-marker mr-1 tooltips" title="Address"></i>
					        	316, Wave Silver Tower, Sector 18-D
					        </span>
					        <br>
					        <span>
					        	<i class="fa fa-phone mr-1 tooltips" title="Contact"></i>
					        	+ 91 9818281569
					        </span>
					        <br>
					        <span>
					        	<i class="fa fa-envelope-o mr-1 tooltips" title="Email"></i>
					        	aaeraconsultants@gmail.com
					        </span>
						</div>
    					<div class="mt-2">
    						<span style="color: #868e96;">Company Staff Size: </span> 1-10
    						{{-- <div class="col-md-6">
    							<dl>
	    							<dd>Company Staff Size</dd>
	    							<dt>1-10</dt>
	    						</dl>
    						</div>
    						<div class="col-md-6">
    							<dl>
	    							<dd>Preference</dd>
	    							<dt>Both CRM & Apply</dt>
	    						</dl>
    						</div> --}}
    					</div>

    					<div class="dropdown action_dropdown vanish_btn tooltips" title="Edit Ownership Info" style="position: absolute; top: 12px; right: 10px;" aria-describedby="tooltip379489">
			                <i class="fa fa-pencil dropdown-toggle" type="button" style="padding: 4px 5px;"></i>
			            </div>
    				</div>

    				<div class="part_3">
    					<div class="part_title">
    						Stats
    					</div>
    					<div class="single_stats_row mt-3" role="alert">
		          			<span class="title">Q Form:</span> 
		                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;">7</span>
		                </div>
		                <div class="single_stats_row mt-3" role="alert">
		                <span class="title">Total Leads:</span> 
		                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;">7</span>
		                </div>
		                <div class="single_stats_row mt-3" role="alert">
		          			<span class="title">Student Web Portal:</span> 
		                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;">7</span>
		                </div>
		                <div class="single_stats_row mt-3" role="alert">
		          			<span class="title">Sub-Agents:</span> 
		                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;">7</span>
		                </div>
		                <div class="single_stats_row mt-3" role="alert" style="border-bottom: none;">
		          			<span class="title">Subagent Portal:</span> 
		                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;">7</span>
		                </div>
    				</div>

    				<div class="part_3">
    					<div class="part_title">
    						Apply Information
    					</div>
    					<div class="single_stats_row mt-3" role="alert">
		          			<span class="title">SAMS Apply Services:</span> 
		                    {{-- <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e;">Yes</span> --}}
		                    <span class="label_badge_radius" style="background: #f3dadc; color: #de1528;">No</span>
		                </div>
		                <div class="single_stats_row mt-3" role="alert">
		          			<span class="title">Aplly Agreement:</span> 
		                    <span class="label_badge_radius tooltips" title="Expired Date: 01 Apr 2023" style="background: #dcedbf; color: darkolivegreen;">Active</span>
		                    {{-- <span class="text-danger" style="float: right;">No Agreement</span> --}}
		                </div>
		                <div class="single_stats_row mt-3" role="alert" style="border-bottom: none;">
		          			<span class="title">Regional Office:</span> 
		                    <span style="float: right;">UK</span>
		                </div>
    				</div>

    				<div class="part_3">
    					<div class="part_title">
    						Lead Statistics
    					</div>
    					<table class="table table-bordered list_table mt-2">
    						<thead>
    							<tr>
    								<th>Country</th>
    								<th class="text-center">University</th>
    								<th class="text-center">Lead</th>
    							</tr>
    						</thead>
    						<tbody>
    							<tr>
    								<td>Bangladesh</td>
    								<td class="text-center">8</td>
    								<td class="text-center">15</td>
    							</tr>
    							<tr>
    								<td>Bangladesh</td>
    								<td class="text-center">8</td>
    								<td class="text-center">15</td>
    							</tr>
    							<tr>
    								<td>Bangladesh</td>
    								<td class="text-center">8</td>
    								<td class="text-center">15</td>
    							</tr>
    						</tbody>
    					</table>
    					{{-- <div class="radius_tbl_header">
    						<div class="first">Country</div>
    						<div class="second">University</div>
    						<div class="third">Lead</div>
    					</div>
    					<div class="radius_tbl_body">
    						<div class="first">Country</div>
    						<div class="second">University</div>
    						<div class="third">Lead</div>
    					</div> --}}

    					{{-- <div class="single_stats_row mt-3" role="alert">
		          			<span class="title">Q Form:</span> 
		                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;">7</span>
		                </div>
		                <div class="single_stats_row mt-3" role="alert">
		          			<span class="title">Student Web Portal:</span> 
		                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;">7</span>
		                </div>
		                <div class="single_stats_row mt-3" role="alert">
		          			<span class="title">Subagent Portal:</span> 
		                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;">7</span>
		                </div>
		                <div class="single_stats_row mt-3" role="alert" style="border-bottom: none;">
		          			<span class="title">Student Mobile App:</span> 
		                    <span class="label_badge_radius" style="background: #e7f3ea; color: #0ba52e; font-weight: 600;">7</span>
		                </div> --}}
    				</div>

    			</div>
    		</div>
    		<div class="col-md-8">
    			<div class="card top_box_card">
    				<div class="top_counter_box">
    					<div class="single_box trail_color">
    						<span class="p_name">Trial</span>
    					</div>
    					<div class="single_box">
    						<strong>Email Limit</strong>
    						<div class="counter_text">
    							<strong>350</strong>
    							<span>1000</span>
    						</div>
    					</div>
    					<div class="single_box">
    						<strong>Storage Limit</strong>
    						<div class="counter_text">
    							<strong>50 GB</strong>
    							<span>27 GB</span>
    						</div>
    					</div>
    					<div class="single_box">
    						<strong>User Limit</strong>
    						<div class="counter_text">
    							<strong>125</strong>
    							<span>500</span>
    						</div>
    					</div>
    				</div>
    			</div>

    			<div class="card top_box_card">
    				<span style="color: #868e96; margin-bottom: 3px;">Leads added last 6 months</span>
    				<div class="month_counter_box">
    					<div class="month_counter">
    						<div class="left">January</div>
    						<div class="right">57</div>
    					</div>
    					<div class="month_counter">
    						<div class="left">February</div>
    						<div class="right">18</div>
    					</div>
    					<div class="month_counter">
    						<div class="left">March</div>
    						<div class="right">25</div>
    					</div>
    					<div class="month_counter">
    						<div class="left">April</div>
    						<div class="right">102</div>
    					</div>
    					<div class="month_counter">
    						<div class="left">May</div>
    						<div class="right">7</div>
    					</div>
    					<div class="month_counter">
    						<div class="left">June</div>
    						<div class="right">38</div>
    					</div>
    				</div>
    			</div>

    			<div class="row">
    				<div class="col-md-12">
    					<div class="due_invoice">
    						<div class="left">
    							<div class="due_box">Due</div>
    						</div>
    						<div class="right">
    							<div class="due_details">
		    						<div class="first">
		    							<small class="text-muted">Invoice No</small>
		    							<span>2204118</span>
		    							{{-- <br>
		    							<span class="tooltips" title="" style="color: #868e96; margin-top: 1px; display: inline-block;" data-original-title="Expire Date">
		                                    <i class="fa fa-calendar-times-o" style="color: #908f8f;"></i>
		                                    11 Nov 2021
		                                </span> --}}
		    						</div>
		    						<div class="second">
		    							<small class="text-muted">Package</small>
		    							<strong>Trial</strong>
		    						</div>
		    						<div class="second">
		    							<small class="text-muted">Duration</small>
		    							<strong>3 months</strong>
		    						</div>
		    						<div class="third">
		    							<small class="text-muted">Amount</small>
		    							<strong>£75</strong>
		    						</div>
		    						<div class="third">
		    							<small class="text-muted">Due Date</small>
		    							<strong>11 Nov 2021</strong>
		    						</div>
		    					</div>
    						</div>
    					</div>
    				</div>
    			</div>

    			<div class="row">
    				<div class="col-md-6">
		    			<div class="card">
		    				<div class="title_radius">
		    					Remarks
		    					<div class="dropdown action_dropdown tooltips tab_add_btn" title="Add New" style="position: absolute; top: 6px; right: 10px;">
			                        <i class="fa fa-plus dropdown-toggle" type="button" style="padding: 4px 5px; border: 1px solid;"></i>
			                    </div>
		    				</div>
		    				<div class="radius_content scroll_bar">
		    					<div class="single_radius_item">
			    					<div class="left">
			                          <span>Lorem remarks test.</span>
			                          <br>
			                          <strong>Revinr Test</strong>
			                          &bull;

			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">18 Aug 2022, 06:01 AM</small>
			                      </div>
			                      <div class="right">
			                          <div class="dropdown action_dropdown vanish_btn tooltips" title="More" style="float: right; margin-top: -3px;">
			                              <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
			                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

			                                <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
			                                {{-- <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin mr-2"></i>Unpin</a> --}}

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
			                              </div>
			                          </div>
			                      </div>
			    				</div>
			    				<div class="single_radius_item">
			    					<div class="left">
			                          <span>Lorem remarks test.</span>
			                          <br>
			                          <strong>Revinr Test</strong>
			                          &bull;

			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">18 Aug 2022, 06:01 AM</small>
			                      </div>
			                      <div class="right">
			                          <div class="dropdown action_dropdown vanish_btn" style="float: right; margin-top: -3px;">
			                              <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
			                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

			                                <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
			                                {{-- <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin mr-2"></i>Unpin</a> --}}

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
			                              </div>
			                          </div>
			                      </div>
			    				</div>
			    				<div class="single_radius_item">
			    					<div class="left">
			                          <span>Lorem remarks test.</span>
			                          <br>
			                          <strong>Revinr Test</strong>
			                          &bull;

			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">18 Aug 2022, 06:01 AM</small>
			                      </div>
			                      <div class="right">
			                          <div class="dropdown action_dropdown vanish_btn" style="float: right; margin-top: -3px;">
			                              <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
			                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

			                                <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
			                                {{-- <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin mr-2"></i>Unpin</a> --}}

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
			                              </div>
			                          </div>
			                      </div>
			    				</div>
			    				<div class="single_radius_item">
			    					<div class="left">
			                          <span>Lorem remarks test.</span>
			                          <br>
			                          <strong>Revinr Test</strong>
			                          &bull;

			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">18 Aug 2022, 06:01 AM</small>
			                      </div>
			                      <div class="right">
			                          <div class="dropdown action_dropdown vanish_btn" style="float: right; margin-top: -3px;">
			                              <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
			                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

			                                <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
			                                {{-- <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin mr-2"></i>Unpin</a> --}}

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
			                              </div>
			                          </div>
			                      </div>
			    				</div>
			    				<div class="single_radius_item">
			    					<div class="left">
			                          <span>Lorem remarks test.</span>
			                          <br>
			                          <strong>Revinr Test</strong>
			                          &bull;

			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">18 Aug 2022, 06:01 AM</small>
			                      </div>
			                      <div class="right">
			                          <div class="dropdown action_dropdown vanish_btn" style="float: right; margin-top: -3px;">
			                              <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
			                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

			                                <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
			                                {{-- <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin mr-2"></i>Unpin</a> --}}

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
			                              </div>
			                          </div>
			                      </div>
			    				</div>
			    				<div class="single_radius_item">
			    					<div class="left">
			                          <span>Lorem remarks test.</span>
			                          <br>
			                          <strong>Revinr Test</strong>
			                          &bull;

			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">18 Aug 2022, 06:01 AM</small>
			                      </div>
			                      <div class="right">
			                          <div class="dropdown action_dropdown vanish_btn" style="float: right; margin-top: -3px;">
			                              <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
			                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

			                                <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
			                                {{-- <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin mr-2"></i>Unpin</a> --}}

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
			                              </div>
			                          </div>
			                      </div>
			    				</div>
			    				<div class="single_radius_item">
			    					<div class="left">
			                          <span>Lorem remarks test.</span>
			                          <br>
			                          <strong>Revinr Test</strong>
			                          &bull;

			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">18 Aug 2022, 06:01 AM</small>
			                      </div>
			                      <div class="right">
			                          <div class="dropdown action_dropdown vanish_btn" style="float: right; margin-top: -3px;">
			                              <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
			                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

			                                <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
			                                {{-- <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin mr-2"></i>Unpin</a> --}}

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
			                              </div>
			                          </div>
			                      </div>
			    				</div>
			    				<div class="single_radius_item">
			    					<div class="left">
			                          <span>Lorem remarks test.</span>
			                          <br>
			                          <strong>Revinr Test</strong>
			                          &bull;

			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">18 Aug 2022, 06:01 AM</small>
			                      </div>
			                      <div class="right">
			                          <div class="dropdown action_dropdown vanish_btn" style="float: right; margin-top: -3px;">
			                              <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
			                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

			                                <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
			                                {{-- <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin mr-2"></i>Unpin</a> --}}

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
			                              </div>
			                          </div>
			                      </div>
			    				</div>
			    				<div class="single_radius_item">
			    					<div class="left">
			                          <span>Lorem remarks test.</span>
			                          <br>
			                          <strong>Revinr Test</strong>
			                          &bull;

			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">18 Aug 2022, 06:01 AM</small>
			                      </div>
			                      <div class="right">
			                          <div class="dropdown action_dropdown vanish_btn" style="float: right; margin-top: -3px;">
			                              <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
			                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

			                                <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
			                                {{-- <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin mr-2"></i>Unpin</a> --}}

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
			                              </div>
			                          </div>
			                      </div>
			    				</div>
			    				<div class="single_radius_item">
			    					<div class="left">
			                          <span>Lorem remarks test.</span>
			                          <br>
			                          <strong>Revinr Test</strong>
			                          &bull;

			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">18 Aug 2022, 06:01 AM</small>
			                      </div>
			                      <div class="right">
			                          <div class="dropdown action_dropdown vanish_btn" style="float: right; margin-top: -3px;">
			                              <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
			                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

			                                <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
			                                {{-- <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin mr-2"></i>Unpin</a> --}}

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
			                              </div>
			                          </div>
			                      </div>
			    				</div>
			    				<div class="single_radius_item">
			    					<div class="left">
			                          <span>Lorem remarks test.</span>
			                          <br>
			                          <strong>Revinr Test</strong>
			                          &bull;

			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important; margin: 0 4px;">18 Aug 2022, 06:01 AM</small>
			                      </div>
			                      <div class="right">
			                          <div class="dropdown action_dropdown vanish_btn" style="float: right; margin-top: -3px;">
			                              <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
			                              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">

			                                <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin fa-rotate-45 mr-2"></i>Pin</a>
			                                {{-- <a href="javascript:void();" class="dropdown-item update_remarks_pin" data-id=""><i class="fa fa-thumb-tack pin mr-2"></i>Unpin</a> --}}

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>

			                                <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a> 
			                              </div>
			                          </div>
			                      </div>
			    				</div>
		    					{{-- <span class="text-danger no_info_msg">No Remarks available</span> --}}
		    				</div>
		    			</div>
    				</div>
    				<div class="col-md-6">
			            <div class="card">
			                <div class="title_radius">
			                    COMMS
			                    <div class="dropdown action_dropdown tooltips tab_add_btn" title="Add New" style="position: absolute; top: 6px; right: 10px;">
			                        <i class="fa fa-plus dropdown-toggle" type="button" style="padding: 4px 5px; border: 1px solid;"></i>
			                    </div>
			                </div>
			                <div class="radius_content scroll_bar">
			                    <div class="single_radius_item">
			                        <div class="left">
			                        	<strong>Revinr Test</strong>
			                          &bull;
			                          <small style="color: rgb(134, 142, 150); font-size: 12px !important;">18 Aug 2022, 06:01 AM</small>
			                          <br>
			                            <span>Lorem comms test.</span>
			                            <br>
		                                <span style="color: #868e96;">Purpose</span>
		                                &bull;

			                            <span class="label_badge_radius tooltips" title="Incoming" style="background: #e7f3ea; color: #0ba52e;">
			                                Channel
			                            </span>
			                            {{-- <span class="label_badge_radius tooltips" title="Outgoing" style="background: #dff4ff; color: #00a8ff;">
			                                Channel
			                            </span> --}}
			                            {{-- <span class="label_badge_radius" style="background: #dff4ff; color: #00a8ff;">
			                                Type
			                            </span> --}}
			                        </div>
			                        <div class="right">
			                            <div class="dropdown action_dropdown vanish_btn tooltips" title="Edit" style="float: right; margin-top: -3px;">
			                                <i class="fa fa-pencil dropdown-toggle" type="button" style="padding: 4px 5px;"></i>
			                            </div>
			                        </div>
			                    </div>
			                    {{-- <span class="text-danger no_info_msg">No COMMS available</span> --}}
			                </div>
			            </div>
			        </div>
    			</div>
    			<div class="row">
    				<div class="col-lg-12 pro_all_content_part">
			  			<div class="navbar">
						    <ul class="tab_ul">
						        <li class="current_tab agreemnt_tab_li">
						            <a href="#tabs-1">
						                <i class="fa fa-user mr-2"></i>
						                Users
						            </a>
						        </li>
						    </ul>
						    <ul class="tab_ul">
						        <li class="user_tab_li">
						            <a href="#tabs-2">
						                <i class="fa fa-flag mr-2"></i>
						                Destinations
						            </a>
						        </li> 
						    </ul>
						    <ul class="tab_ul">
						        <li class="invoice_tab_li">
						            <a href="#tabs-3">
						                <i class="fa fa-building-o mr-2"></i>
						                Offices
						            </a>
						        </li>
						    </ul>
						    <ul class="tab_ul">
						        <li class="invoice_tab_li">
						            <a href="#tabs-4">
						                <i class="fa fa-file-text mr-2"></i>
						                Invoices
						            </a>
						        </li>
						    </ul>
						    <ul class="tab_ul">
						        <li class="invoice_tab_li">
						            <a href="#tabs-5">
						                <i class="bx bx-support"></i>
						                Token
						            </a>
						        </li>
						    </ul>
						    <ul class="tab_ul">
						        <li class="invoice_tab_li">
						            <a href="#tabs-6">
						                <i class="fa fa-university mr-2"></i>
						                Requested Institute
						            </a>
						        </li>
						    </ul>
						    <ul class="tab_ul">
						        <li class="invoice_tab_li">
						            <a href="#tabs-7">
						                <i class="fa fa-line-chart mr-2"></i>
						                Demo & Trainings
						            </a>
						        </li>
						    </ul>
						</div>

						<div id="tab_data">
						  <div id="tabs-1" class="tab_content_visible tab_single_data">
						  	<div class="row">
						  		<div class="col-md-12">
						  			<div class="card">
						  				<div class="row mb-3">
										  <div class="col-md-7">
										    <div class="content_header">
										      <div class="left">
										        <i class="fa fa-user" aria-hidden="true" style="padding: 7px 9px;"></i>
										      </div>
										      <div class="right">
										        <span class="main_title">User List</span>
										      </div>
										    </div>
										  </div>
										  <div class="col-md-5">
										    <div style="display: flex; justify-content: flex-end;">
										      <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
										    </div>
										  </div>
										</div>
						  				{{-- <div class="title_radius">
					    					User List
					    					<div class="dropdown action_dropdown tooltips tab_add_btn" title="Add New" style="position: absolute; top: 6px; right: 10px;">
						                        <i class="fa fa-plus dropdown-toggle" type="button" style="padding: 4px 5px; border: 1px solid;"></i>
						                    </div>
					    				</div> --}}
						  				<table class="table table-bordered list_table">
			    							<thead>
			    								<tr>
				    								<th class="text-center">SL</th>
				    								<th>Name</th>
				    								<th>Role</th>
				    								<th class="text-center">Created By</th>
				    								<th class="text-center">Status</th>
				    								<th>Last Login</th>
				    								{{-- <th class="text-center">Action</th> --}}
				    							</tr>
			    							</thead>
			    							<tbody>
			    								<tr>
			    									<td class="text-center">1</td>
			    									<td>
			    										<strong class="text_bold">SAMS TEST ACC Agreement</strong>
			    										<i class="fa fa-shield tooltips" title="Super Admin" style="top: 1px;position: relative;margin-left: 3px;"></i>
			    										<br>
			    										<span style="text-transform: capitalize; font-size: 12px; color: #868e96;">UK Agency Office</span>
			    										<br>
			    										lorem@gmail.com
			    									</td>
			    									<td>Director</td>
			    									<td class="text-center">
			    										<img class="img-responsive circle_img tooltips" src="{{ asset('assets/img/photo-92-2.jpg') }}" title="Creator name . 23 May 2019">
			    									</td>
			    									<td class="text-center">
			    										<span class="label_badge_radius" style="background: #e7f3ea !important; color: #0ba52e;">Active</span>
			    										{{-- <span class="label_badge_radius" style="background: #f3dadc !important; color: #de1528;">Inactive</span> --}}
			    									</td>
			    									<td>04 Apr 2022, 08:56 AM</td>
			    								
			    									{{-- <td class="text-center">
			    										<div class="dropdown action_dropdown">
										                    <i class="fa fa-ellipsis-v dropdown-toggle tooltips" title="" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" aria-describedby="tooltip130259"></i>
										                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" x-placement="bottom-start" style="position: absolute; transform: translate3d(438px, 16px, 0px); will-change: transform;">
										                      <a href="javascript:void();" class="dropdown-item hand"><i class="fa fa-pencil mr-1" aria-hidden="true"></i>Edit</a>
										                      <a href="javascript:void();" class="dropdown-item"><i class="fa fa-trash mr-1" aria-hidden="true"></i>Delete</a>
										                    </div>
										                </div>
			    									</td> --}}
			    								</tr>
			    							</tbody>
			    						</table>
			    						{{-- <div class="alert mb-1 no_info_radius" role="alert">
						                  <span>No User available.</span>
						              </div> --}}
						  			</div>
						  		</div>
						  	</div>
						  </div>
						  <div id="tabs-2" class="tab_single_data">
						  	<div class="row">
						  		<div class="col-md-12">
						  			<div class="card">
						  				<div class="row mb-3">
										  <div class="col-md-7">
										    <div class="content_header">
										      <div class="left">
										        <i class="fa fa-flag" aria-hidden="true" style="padding: 7px 8px;"></i>
										      </div>
										      <div class="right">
										        <span class="main_title">Destination List</span>
										      </div>
										    </div>
										  </div>
										  <div class="col-md-5">
										    <div style="display: flex; justify-content: flex-end;">
										      <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
										    </div>
										  </div>
										</div>
						  				{{-- <div class="title_radius">
					    					User List
					    					<div class="dropdown action_dropdown tooltips tab_add_btn" title="Add New" style="position: absolute; top: 6px; right: 10px;">
						                        <i class="fa fa-plus dropdown-toggle" type="button" style="padding: 4px 5px; border: 1px solid;"></i>
						                    </div>
					    				</div> --}}
						  				<table class="table table-bordered list_table">
			    							<thead>
			    								<tr>
				    								<th class="text-center">SL</th>
				    								<th>Country</th>
				    								<th class="text-center">University</th>
				    								<th class="text-center">College</th>
				    								<th class="text-center">Pathway</th>
				    								<th>SAMS Apply</th>
				    							</tr>
			    							</thead>
			    							<tbody>
			    								<tr>
			    									<td class="text-center">1</td>
			    									<td>
			    										<div class="img_and_content_flex_box">
			    											<div class="left">
			    												<img src="http://dev.samscrm.co.uk/assets/img/flags/4x3/bd.svg" class="img-fluid">
			    											</div>
			    											<div class="right">
			    												Bangladesh
			    											</div>
			    										</div>
			    									</td>
			    									<td class="text-center">7</td>
			    									<td class="text-center">15</td>
			    									<td class="text-center">4</td>
			    									<td></td>
			    								</tr>
			    							</tbody>
			    						</table>
			    						{{-- <div class="alert mb-1 no_info_radius" role="alert">
						                  <span>No Destination available.</span>
						              </div> --}}
						  			</div>
						  		</div>
						  	</div>
						  </div>
						  <div id="tabs-3" class="tab_single_data">
						  	<div class="row">
						  		<div class="col-md-12">
						  			<div class="card">
						  				<div class="row mb-3">
										  <div class="col-md-7">
										    <div class="content_header">
										      <div class="left">
										        <i class="fa fa-building-o" aria-hidden="true" style="padding: 7px 9px;"></i>
										      </div>
										      <div class="right">
										        <span class="main_title">Office List</span>
										      </div>
										    </div>
										  </div>
										  <div class="col-md-5">
										    {{-- <div style="display: flex; justify-content: flex-end;">
										      <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
										    </div> --}}
										  </div>
										</div>
						  				<table class="table table-bordered list_table">
			    							<thead>
			    								<tr>
				    								<th class="text-center">SL</th>
				    								<th>Name</th>
				    								<th>Email</th>
				    								<th>Working Hours</th>
				    								<th class="text-center">Mail Sent</th>
				    							</tr>
			    							</thead>
			    							<tbody>
			    								<tr>
			    									<td class="text-center">1</td>
			    									<td>
			    										<strong class="text_bold">UK Agency Office</strong>
			    										<span class="label_badge_radius" style="background: #a4a4ff; color: #fff;">Head Office</span>
			    										<br>
			    										<span style="text-transform: capitalize; font-size: 12px; color: #868e96;">Shefield, England</span>
			    									</td>
			    									<td>lorem@gmail.com</td>
			    									<td>08:00 AM to 05:30 PM</td>
			    									<td class="text-center">4</td>
			    								</tr>
			    							</tbody>
			    						</table>
			    						{{-- <div class="alert mb-1 no_info_radius" role="alert">
						                  <span>No Office available.</span>
						              </div> --}}
						  			</div>
						  		</div>
						  	</div>
						  </div>
						  <div id="tabs-4" class="tab_single_data">
						  	<div class="row">
						  		<div class="col-md-12">
						  			<div class="card">
						  				<div class="row mb-3">
										  <div class="col-md-7">
										    <div class="content_header">
										      <div class="left">
										        <i class="fa fa-file-text" aria-hidden="true" style="padding: 7px 9px;"></i>
										      </div>
										      <div class="right">
										        <span class="main_title">Invoice List</span>
										      </div>
										    </div>
										  </div>
										  <div class="col-md-5">
										    <div style="display: flex; justify-content: flex-end;">
										      <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
										    </div>
										  </div>
										  <div class="col-md-12 mt-3">
										  	<div class="panel-body">
								                <ul class="nav nav-tabs custom_boots_tab" role="tablist">
								                  <li class="nav-item">
								                    <a href="#due_inv" role="tab" data-toggle="tab"
								                       class="nav-link active"> Due Invoice </a>
								                  </li>
								                  <li class="nav-item">
								                    <a href="#paid_inv" role="tab" data-toggle="tab"
								                       class="nav-link"> Paid Invoice </a>
								                  </li>
								                </ul>
								                <div class="tab-content py-3">
								                  <div class="tab-pane active" role="tabpanel" id="due_inv">
								                  	<table class="table table-bordered list_table">
									                    <thead>
									                        <tr>
									                            <th class="text-center">SL</th>
									                            <th class="text-center">Invoice No.</th>
									                            <th class="text-center">Package</th>
									                            <th class="text-center">Invoice Date</th>
									                            <th class="text-right">Amount</th>
									                            <th class="text-center">Action</th>
									                        </tr>
									                    </thead>
									                    <tbody>
									                    	<tr>
									                    		<td class="text-center">
									                    			1
									                    		</td>
									                    		<td class="text-center">
									                    			15641
									                    		</td>
									                    		<td class="text-center">
									                    			<span class="label_badge_radius" style="background: #d0f1d0;color: #055205; margin-bottom: 1px;">
									                                    Pro
									                                </span>
									                                {{-- <span class="label_badge_radius" style="background: #d1d1ff;color: #0000b3; margin-bottom: 1px;">
									                                    Enterprise
									                                </span> --}}
									                                <br>
									                                7 months
									                    		</td>
									                    		<td class="text-center">
									                    			31 Mar 2022
									                    		</td>
									                    		<td class="text-right">
									                    			£299
									                    		</td>
									                    		<td class="text-center">
									                    			<div class="dropdown action_dropdown tooltips open_modal_page" title="View" data-url="#" data-title="Invoice Details">
								                                        <i class="fa fa-file-text dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 7px;"></i>
								                                    </div>
									                    		</td>
									                    	</tr>
									                    </tbody>
									                </table>
						    						{{-- <div class="alert mb-1 no_info_radius" role="alert">
									                  <span>No Due Invoice available.</span>
									              </div> --}}
								                  </div>
								                  <div class="tab-pane" role="tabpanel" id="paid_inv">
								                  	<table class="table table-bordered list_table">
									                    <thead>
									                        <tr>
									                            <th class="text-center">SL</th>
									                            <th class="text-center">Invoice No.</th>
									                            <th class="text-center">Package</th>
									                            <th class="text-center">Invoice Date</th>
									                            <th class="text-right">Amount</th>
									                            <th class="text-center">Action</th>
									                        </tr>
									                    </thead>
									                    <tbody>
									                    	<tr>
									                    		<td class="text-center">
									                    			1
									                    		</td>
									                    		<td class="text-center">
									                    			15641
									                    		</td>
									                    		<td class="text-center">
									                    			<span class="label_badge_radius" style="background: #d0f1d0;color: #055205; margin-bottom: 1px;">
									                                    Pro
									                                </span>
									                                {{-- <span class="label_badge_radius" style="background: #d1d1ff;color: #0000b3; margin-bottom: 1px;">
									                                    Enterprise
									                                </span> --}}
									                                <br>
									                                7 months
									                    		</td>
									                    		<td class="text-center">
									                    			31 Mar 2022
									                    		</td>
									                    		<td class="text-right">
									                    			£299
									                    		</td>
									                    		<td class="text-center">
									                    			<div class="dropdown action_dropdown tooltips open_modal_page" title="View" data-url="#" data-title="Invoice Details">
								                                        <i class="fa fa-file-text dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 7px;"></i>
								                                    </div>
									                    		</td>
									                    	</tr>
									                    </tbody>
									                </table>
						    						{{-- <div class="alert mb-1 no_info_radius" role="alert">
									                  <span>No Paid Invoice available.</span>
									              </div> --}}
								                  </div>
								                </div>
								            </div>
										  </div>
										</div>
						  			</div>
						  		</div>
						  	</div>
						  </div>
						  <div id="tabs-5" class="tab_single_data">
						  	<div class="row">
						  		<div class="col-md-12">
						  			<div class="card">
						  				<div class="row mb-3">
										  <div class="col-md-7">
										    <div class="content_header">
										      <div class="left">
										        <i class="bx bx-support" aria-hidden="true" style="padding: 7px 8px;"></i>
										      </div>
										      <div class="right">
										        <span class="main_title">Support Token List</span>
										      </div>
										    </div>
										  </div>
										  <div class="col-md-5">
										    {{-- <div style="display: flex; justify-content: flex-end;">
										      <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
										    </div> --}}
										  </div>
										  <div class="col-md-12 mt-3">
										  	<div class="panel-body">
								                <ul class="nav nav-tabs custom_boots_tab" role="tablist">
								                  <li class="nav-item">
								                    <a href="#active_token" role="tab" data-toggle="tab"
								                       class="nav-link active"> Active Token </a>
								                  </li>
								                  <li class="nav-item">
								                    <a href="#archive_token" role="tab" data-toggle="tab"
								                       class="nav-link"> Archive Token </a>
								                  </li>
								                </ul>
								                <div class="tab-content py-3">
								                  <div class="tab-pane active" role="tabpanel" id="active_token">
								                  	<table class="table table-bordered list_table">
									                    <thead>
									                        <tr>
									                            <th class="text-center">SL</th>
													            <th class="text-center">Token Ref.</th>
													            <th class="text-center">Status</th> 
													            <th class="text-center">Action</th>
									                        </tr>
									                    </thead>
									                    <tbody>
									                    	<tr>
									                    		<td class="text-center">
									                    			1
									                    		</td>
									                    		<td class="text-center">
									                    			15641
									                    		</td>
									                    		<td class="text-center">
									                    			{{-- <span class="label_badge_radius" style="background: #faebd7; color: #bf006f;">Open</span>
									                    			<span class="label_badge_radius" style="background: #fdf9c5; color: #dbb232;">Assigned</span>
									                    			<span class="label_badge_radius" style="background: #fde8bf; color: #d77e34;">Working</span> --}}
									                    			<span class="label_badge_radius" style="background: #d7e9c8; color: #17a546;">Fixed</span>
									                    		</td>
									                    		<td class="text-center">
									                    			<div class="dropdown action_dropdown tooltips" title="View">
								                                        <i class="fa fa-search dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 7px;"></i>
								                                    </div>
									                    		</td>
									                    	</tr>
									                    </tbody>
									                </table>
						    						{{-- <div class="alert mb-1 no_info_radius" role="alert">
									                  <span>No Active Token available.</span>
									              </div> --}}
								                  </div>
								                  <div class="tab-pane" role="tabpanel" id="archive_token">
								                  	<table class="table table-bordered list_table">
									                    <thead>
									                        <tr>
									                            <th class="text-center">SL</th>
													            <th class="text-center">Token Ref.</th>
													            <th class="text-center">Status</th> 
													            <th class="text-center">Action</th>
									                        </tr>
									                    </thead>
									                    <tbody>
									                    	<tr>
									                    		<td class="text-center">
									                    			1
									                    		</td>
									                    		<td class="text-center">
									                    			15641
									                    		</td>
									                    		<td class="text-center">
									                    			{{-- <span class="label_badge_radius" style="background: #faebd7; color: #bf006f;">Open</span>
									                    			<span class="label_badge_radius" style="background: #fdf9c5; color: #dbb232;">Assigned</span>
									                    			<span class="label_badge_radius" style="background: #fde8bf; color: #d77e34;">Working</span> --}}
									                    			<span class="label_badge_radius" style="background: #d7e9c8; color: #17a546;">Fixed</span>
									                    		</td>
									                    		<td class="text-center">
									                    			<div class="dropdown action_dropdown tooltips" title="View">
								                                        <i class="fa fa-search dropdown-toggle" type="button" style="font-size: 0.7rem; padding: 5px 7px;"></i>
								                                    </div>
									                    		</td>
									                    	</tr>
									                    </tbody>
									                </table>
						    						{{-- <div class="alert mb-1 no_info_radius" role="alert">
									                  <span>No Archive Token available.</span>
									              </div> --}}
								                  </div>
								                </div>
								            </div>
										  </div>
										</div>
						  			</div>
						  		</div>
						  	</div>
						  </div>
						  <div id="tabs-6" class="tab_single_data">
						  	<div class="row">
						  		<div class="col-md-12">
						  			<div class="card">
						  				<div class="row mb-3">
										  <div class="col-md-7">
										    <div class="content_header">
										      <div class="left">
										        <i class="fa fa-university" aria-hidden="true" style="padding: 7px 8px;"></i>
										      </div>
										      <div class="right">
										        <span class="main_title">Requested Institutes List</span>
										      </div>
										    </div>
										  </div>
										  <div class="col-md-5">
										    {{-- <div style="display: flex; justify-content: flex-end;">
										      <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
										    </div> --}}
										  </div>
										  <div class="col-md-12 mt-3">
										  	<div class="panel-body">
								                <ul class="nav nav-tabs custom_boots_tab" role="tablist">
								                  <li class="nav-item">
								                    <a href="#pending_ins" role="tab" data-toggle="tab"
								                       class="nav-link active"> Pending Institutes </a>
								                  </li>
								                  <li class="nav-item">
								                    <a href="#approved_ins" role="tab" data-toggle="tab"
								                       class="nav-link"> Approved Institutes </a>
								                  </li>
								                </ul>
								                <div class="tab-content py-3">
								                  <div class="tab-pane active" role="tabpanel" id="pending_ins">
								                  	<table class="table table-bordered list_table">
									                    <thead>
									                        <tr>
									                            <th class="text-center">SL</th>
													            <th>Institute Detail</th>
													            <th class="text-center">Date</th>
									                        </tr>
									                    </thead>
									                    <tbody>
									                    	<tr>
									                    		<td class="text-center">
									                    			1
									                    		</td>
									                    		<td>
									                    			<div class="img_and_content_flex_box">
									                    				<div class="left">
									                    					<img class="rounded-circle img-fluid tooltips" src="http://dev.samscrm.co.uk/assets/img/flags/1x1/gb.svg" title="United Kingdom">
									                    				</div>
									                    				<div class="right">
									                    					University of Portsmouth
									                    				</div>
									                    			</div>
									                    		</td>
									                    		<td class="text-center">
									                    			31 Mar 2022
									                    		</td>
									                    	</tr>
									                    </tbody>
									                </table>
						    						{{-- <div class="alert mb-1 no_info_radius" role="alert">
									                  <span>No Pending Institute available.</span>
									              </div> --}}
								                  </div>
								                  <div class="tab-pane" role="tabpanel" id="approved_ins">
								                  	<table class="table table-bordered list_table">
									                    <thead>
									                        <tr>
									                            <th class="text-center">SL</th>
													            <th>Institute Detail</th>
													            <th class="text-center">Date</th>
									                        </tr>
									                    </thead>
									                    <tbody>
									                    	<tr>
									                    		<td class="text-center">
									                    			1
									                    		</td>
									                    		<td>
									                    			<div class="img_and_content_flex_box">
									                    				<div class="left">
									                    					<img class="rounded-circle img-fluid tooltips" src="http://dev.samscrm.co.uk/assets/img/flags/1x1/gb.svg" title="United Kingdom">
									                    				</div>
									                    				<div class="right">
									                    					University of Portsmouth
									                    				</div>
									                    			</div>
									                    		</td>
									                    		<td class="text-center">
									                    			31 Mar 2022
									                    		</td>
									                    	</tr>
									                    </tbody>
									                </table>
						    						{{-- <div class="alert mb-1 no_info_radius" role="alert">
									                  <span>No Approved Institute available.</span>
									              </div> --}}
								                  </div>
								                </div>
								            </div>
										  </div>
										</div>
						  			</div>
						  		</div>
						  	</div>
						  </div>
						  <div id="tabs-7" class="tab_single_data">
						  	<div class="row">
						  		<div class="col-md-12">
						  			<div class="card">
						  				<div class="row mb-3">
										  <div class="col-md-7">
										    <div class="content_header">
										      <div class="left">
										        <i class="fa fa-line-chart" aria-hidden="true" style="padding: 7px;"></i>
										      </div>
										      <div class="right">
										        <span class="main_title">Training</span>
										      </div>
										    </div>
										  </div>
										  <div class="col-md-5">
										    {{-- <div style="display: flex; justify-content: flex-end;">
										      <span class="btn pull-right submit_button ml-3" style="line-height: 2;"> Add New </span>
										    </div> --}}
										  </div>
										  <div class="col-md-12 mt-3">
										  	<h5 style="color: #868e96;">Coming soon...</h5>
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
    	</div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>

<script type="text/javascript">
    // $(".tab_ul li").click(function(e) {
    $('.tab_ul li').on('click', function(e){
      //$(this).find("a").click();
      $(this).click();
    });

    // $(".tab_ul li a").click(function(e) {
    $('.tab_ul li a').on('click', function(e){
      $(".current_tab").removeClass("current_tab");
      $(".tab_content_visible").removeClass("tab_content_visible");

      $(this).closest(".tab_ul li").addClass("current_tab").removeClass("app-nav-selected");

      var selector = $(this).attr("href");
      localStorage.setItem('tab_val', selector);
      $(selector).addClass("tab_content_visible");
      e.preventDefault();
    });
  </script>

<script type="text/javascript">

	$(function () {

		$(".vanish_btn").css({"opacity": ".2"});
	    $(".vanish_btn").mouseenter(function(){
	    	var self = $(this);
	      	self.css({"opacity": "1"});
	      	self.css({"transition": "all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s"});
	    });
	    $(".vanish_btn").mouseleave(function(){
	    	var self = $(this);
	      	self.css({"opacity": ".2"});
	    });

    });

</script>

@endpush


