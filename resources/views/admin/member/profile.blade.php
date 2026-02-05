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
	.user_profile .part_1 .company_box .pro_img_box img{
		width: 130px;
    height: 130px;
    border-radius: 50%;
    border: 2px solid #2e1153;
	}
	.user_profile .part_1 .basic_info_box{
	    margin-top: 15px;
	    text-align: center;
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
	  	margin-top: 15px;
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
			/*border-bottom: 0.5px dashed #e3e8ec;*/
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
    border: solid 2px #29235c;
    background: #fff;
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
    	height: 286px;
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

	/* .user_profile .company_box{
		width: 100%;
		display: flex;
	    line-height: 1.3;
	} */
	.user_profile .company_box .pro_img_box{
		width: 130px;
    height: 130px;
    border-radius: 50%;
    line-height: 128px;
    text-align: center;
    margin: 0 auto;

    position: relative;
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
	    margin: 0px 0 5px;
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
	  margin: 0 15px 0 0;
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
		/*padding: 16px;
		border: solid 1px #d8e2e7;*/
  	border-radius: .25rem;
	}
	.user_profile .part_3{
    	padding: 16px;
	    border: solid 1px #d8e2e7;
	    border-radius: 0.25rem;
			/*margin-top: 25px;*/
			padding-bottom: 8px;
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
	    background: #dedbf1;
	    border-radius: 0.25rem;
	    padding: 10px;
	    margin-bottom: 10px;
	    color: #000;
	    margin-top: 5px;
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
			font-size: 18px;
		}
		.user_profile .part_3:nth-child(-n+3){
			/*background: #f5f4fd;*/
			border-color: #f5f4fd;
		}
		.user_profile .part_3:nth-child(-n+3) .single_stats_row{
			/*background: #f5f4fd;*/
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
		#table-wrapper {
		  position:relative;
		}
		#table-scroll {
		  max-height: 470px;
		  overflow:auto;
		}
		#table-wrapper table {
		  width:100%;
		}
		#table-scroll thead tr th{
		  position: sticky;
		  top: -1px;
		  z-index: 1;
		}
		
</style>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<link rel="stylesheet" href="{{ asset('/project-vue-libs/dist/wc.css') }}">
{{-- <link rel="stylesheet" href="{{ asset('/vue-libs/member-profile/dist/wc.css') }}"> --}}
@endpush

@push('title')
	{{$company_details->name}} - {{$company_details->id}}
@endpush

@section('content')

<sams-admin-member-profile base_url="{{ url('/') }}" profile_id="{{$profile_id}}" api_token="{{ $api_token }}"></sams-admin-member-profile>

@endsection

@push('scripts')
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>

<script src="{{ asset('/project-vue-libs/dist/wc.umd.min.js') }}"></script>
{{-- <script src="{{ asset('/vue-libs/member-profile/dist/wc.umd.min.js') }}"></script>  --}}



@endpush


