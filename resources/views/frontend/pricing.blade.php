@extends('frontend.layouts.master')
@section('pageTitle', 'Pricing | ')
@push('css')
<style type="text/css">
	.contact-form{
		background: #f5f5f5;
	}
	.first_div{
		background: #fff;
		margin-bottom: 0 !important;
	}
	.first_div .card{
		border-top: none;
		border-bottom: none;
		padding-bottom: 4px;
		border: 1px solid #ebebe9;
		border-radius: 0;
	}
	.first_div .left img{
		width: 100%;
	}
	@media screen and (max-width: 768px) {
	  .first_div {
	    margin: 15px;
	  }
	}
	@media screen and (min-width: 992px) {
	  .first_div {
	    margin: 15px;
	  }
	}

	h3{
    font-family: 'Poppins', sans-serif;
}

.box{
    background: #FFF;
    padding: 25px 10px;
    transition: all 0.5s ease-out;
}

.box:hover{
   box-shadow: 0 0 6px #4183D7;
}

.box .box-text{
    margin:20px 0px;
    font-size: 14px;
    line-height: 23px;
}

.box .box-btn a{
    text-decoration: underline;
    color: #8f848b;
    font-size: 15px;
}
.box-btn{
	display: grid;
}
.box-btn .btn{
	background: #007bff;
    border-radius: 5px;
    color: #fff;
    padding: 3px;
    font-weight: 100;
    letter-spacing: .5px;
    margin: 15px;
}
.box .box-title h3{
	font-family: 'Averta', Arial, Helvetica, sans-serif;
    font-weight: 100;
    font-size: 23px;
    color: #726b6f;
}
.heading_div{
	padding: 0 15px;
}
.heading_div .heading_text{
	/*background: #f5f2f2;*/
	background: #e9e9e9;
	padding: 10px;
	border-left: .5px solid #efeded;
	border-right: .5px solid #efeded;
}
.second_div{
	padding: 0 15px;
}
table {
  width: 100%;
  background: #fff;
}
table td {
  padding: 8px 16px;
  border-color: #ebebe9;
  font-size: 14px;
}
table td a{
	color: #007bff;
}
.second_div .tbl_heading{
	font-weight: 700;
    font-size: smaller;
    padding: 2px 12px;
}
.second_div .tbl_heading2{
	font-weight: 700;
    font-size: smaller;
    padding: 10px 16px;
}
#btn_row td{
	border: none;
}
#btn_row .btn{
	padding: 0px 5px;
	font-size: smaller;
	width: 100px;
	margin: 6px 0 !important;
}
#btn_row .box-btn{
	justify-items: center;
}
</style>
@endpush
@section('content')

<section class="section contact-form" style="padding: 30px 0 40px;">
<div class="container">
  <div class="section-head text-center">
    <h4>SAMS Membership Pricing</h4>
  </div>
  {{-- <div class="row first_div">
  	<div class="col-lg-4 col-sm-12 left px-0">
  		<img src="{{ asset('frontend/images/pricing.PNG') }}" class="img-responsive">
  	</div>
  	<div class="col-lg-8 col-sm-12 right px-0">
  		<div class="card-group">
		  <div class="card">
		    <div class="card-body text-center p-0 box">
		      <div class="box">
				<div class="box-title">
					<h3>Basic</h3>
				</div>
				<div class="box-text">
					<span>2 Users</span>
				</div>
				<div class="box-btn">
					<a type="button" class="btn" href="https://www.samsglobal.co.uk/sign-up">Get Started</a>
				    <a href="#">Learn More</a>
				</div>
			 </div>
		    </div>
		  </div>
		  <div class="card">
		    <div class="card-body text-center p-0 box">
		      <div class="box">
				<div class="box-title">
					<h3>Pro</h3>
				</div>
				<div class="box-text">
					<span>Mimimum 6 Users</span>
				</div>
				<div class="box-btn">
					<button type="button" class="btn">Get Started</button>
				    <a href="#">Learn More</a>
				</div>
			 </div>
		    </div>
		  </div>
		  <div class="card">
		    <div class="card-body text-center p-0 box">
		      <div class="box">
				<div class="box-title">
					<h3>Enterprise</h3>
				</div>
				<div class="box-text">
					<span>Minimum 10 Users</span>
				</div>
				<div class="box-btn">
					<button type="button" class="btn">Get Started</button>
				    <a href="#">Learn More</a>
				</div>
			 </div>
		    </div>
		  </div>
		</div>
  	</div>
  </div> --}}
  
  <div class="row heading_div">
  	<div class="col-lg-12">
  		<div class="heading_text"><span>Features</span></div>
  	</div>
  </div>
  <div class="row second_div">
  	<div class="col-lg-12">
  		<div class="table-responsive-sm">
  		<table rules="all">
  			<tr>
			    <td class="text-center tbl_heading2">SL</td>
			    <td class="tbl_heading2">Features</td>
			    <td class="text-center tbl_heading2">Basic</td>
			    <td class="text-center tbl_heading2">Pro</td>
			    <td class="text-center tbl_heading2">Enterprise</td>
			  </tr>
		  <tr>
		  	<td class="text-center">1</td>
		    <td>Lead Management</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">2</td>
		    <td>Application Management</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">3</td>
		    <td>Offer Holders Management</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">4</td>
		    <td>Visa Application Management</td>
		    <td class="text-center">&nbsp;</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">5</td>
		    <td>Accounts and Invoices</td>
		    <td class="text-center">&nbsp;</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">6</td>
		    <td>Event Management</td>
		    <td class="text-center">&nbsp;</td>
		    <td class="text-center">&nbsp;</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">7</td>
		    <td>Sub-Agent / Referral Managements</td>
		    <td class="text-center">&nbsp;</td>
		    <td class="text-center">&nbsp;</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center" rowspan="4">8</td>
		    <td>Comms and Tasks</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td>Tasks Management</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td>Reminder</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td>Appointment Management</td>
		    <td class="text-center">&nbsp;</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">9</td>
		    <td>Report and Analytics</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">10</td>
		    <td>Email Notifications Management</td>
		    <td class="text-center">&nbsp;</td>
		    <td class="text-center">{{-- <i class="fa fa-check-circle" style="color: #44d044; font-size: small;"> --}}</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">11</td>
		    <td>Auto email reminders</td>
		    <td class="text-center">&nbsp;</td>
		    <td class="text-center">&nbsp;</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">12</td>
		    <td>Mobile Application</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">13</td>
		    <td>Student and Sub-Agent Web Portal</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		  	<td class="text-center">14</td>
		    <td>Space</td>
		    <td class="text-center">3 GB</td>
		    <td class="text-center">10 GB</td>
		    <td class="text-center">20 GB</td>
		  </tr>
		</table>
		</div>
  	</div>
  </div>

  <div class="row heading_div">
  	<div class="col-lg-12">
  		<div class="heading_text"><span>Pricing (Monthly)</span></div>
  	</div>
  </div>
  <div class="row second_div">
  	<div class="col-lg-12">
  		<div class="table-responsive-sm">
  		<table rules="all">
		  <tr style="width: 100%;">
		    <td class="tbl_heading" width="57%;">PRICE</td>
		    <td class="text-center tbl_heading" width="12.4%;">FREE <br> <span>2 Users</span></td>
		    <td class="text-center tbl_heading" width="13%;">Min £60 <br> <span>Minimum 6 Users</span></td>
		    <td class="text-center tbl_heading">Min £90 <br> <span>Minimum 6 Users</span></td>
		  </tr>
		  <tr>
		    <td>Additional Users</td>
		    <td class="text-center">Upgrade</td>
		    <td class="text-center">£10 Per User</td>
		    <td class="text-center">£15 Per User</td>
		  </tr>
		  <tr id="btn_row">
		    <td>&nbsp;</td>
		    <td>&nbsp;</td>
		    <td>&nbsp;</td>
		    {{-- <td class="text-center">
		    	<div class="box-btn">
					<a type="button" class="btn" href="{{ url('/sign-up') }}">Sign Up</a>
				</div>
		    </td>
		    <td class="text-center">
		    	<div class="box-btn">
					<a type="button" class="btn" href="{{ url('/sign-up') }}">Sign Up</a>
				</div>
		    </td> --}}
		    <td class="text-center">
		    	<div class="box-btn">
					<a type="button" style="background: #2e58a6" class="btn" href="{{ url('/sign-up') }}">Sign Up</a>
				</div>
		    </td>
		  </tr>
		</table>
		</div>
  	</div>
  </div>
</div>
</section>
<!-- /Contact Form -->

@endsection
@push('js')

@endpush