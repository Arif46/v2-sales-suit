@extends('frontend.layouts.master')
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
	background: #f5f2f2;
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
  padding: 1rem;
  border-color: #ebebe9;
  font-size: 14px;
}
table td a{
	color: #007bff;
}
</style>
@endpush
@section('content')

<section class="section contact-form" style="padding: 30px 0 40px;">
<div class="container">
  <div class="section-head text-center">
    <h4>Simple nonprofit pricing</h4>
  </div>
  <div class="row first_div">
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
					<span>All the basics for events & team crowdfunding</span>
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
					<h3>Low</h3>
				</div>
				<div class="box-text">
					<span>Everything you need to grow your nonprofit</span>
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
					<span>Advanced features for scaling your nonprofit</span>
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
  </div>
  <div class="row heading_div">
  	<div class="col-lg-12">
  		<div class="heading_text"><span>Pricing</span></div>
  	</div>
  </div>
  <div class="row second_div">
  	<div class="col-lg-12">
  		<table rules="all">
		  <tr>
		    <td>
		    	Plan Cost<i class="fa fa-question-circle ml-2" style="color: #c6bcbc; font-size: small;"></i>
			</td>
		    <td class="text-center">Free</td>
		    <td class="text-center">Free</td>
		    <td class="text-center"><a href="#">Contact us</a></td>
		    <td class="text-center"><a href="#">Contact us</a></td>
		  </tr>
		  <tr>
		    <td>
			    Platform Fee<i class="fa fa-question-circle ml-2" style="color: #c6bcbc; font-size: small;"></i>
			</td>
		    <td class="text-center">0%</td>
		    <td class="text-center">5%</td>
		    <td class="text-center">3%</td>
		    <td class="text-center"><a href="#">Contact us</a></td>
		  </tr>
		  <tr>
		    <td>Payment Processing</td>
		    <td class="text-center">2.9% + 30C</td>
		    <td class="text-center">2.9% + 30C</td>
		    <td class="text-center">2.4% + 30C</td>
		    <td class="text-center"><a href="#">Contact us</a></td>
		  </tr>
		</table>
  	</div>
  </div>
  <div class="row heading_div">
  	<div class="col-lg-12">
  		<div class="heading_text"><span>Features</span></div>
  	</div>
  </div>
  <div class="row second_div">
  	<div class="col-lg-12">
  		<table rules="all">
		  <tr>
		    <td>Unlimited fundraising compaigns</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		  <tr>
		    <td>Easy access to funds</td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		    <td class="text-center"><i class="fa fa-check-circle" style="color: #44d044; font-size: small;"></td>
		  </tr>
		</table>
  	</div>
  </div>
</div>
</section>
<!-- /Contact Form -->

@endsection
@push('js')

@endpush