<div class="container-fluid" style="font-size: large;background: lightgray;">
	<div class="row">
		<div class="col-lg-12" style="padding: 25px 100px;">
			<section class="card" style="border-color: #fff; margin-top: 15px;color: #333;background: #fff;font-family: Arial,Helvetica Neue,Helvetica,sans-serif;width: 85%;margin: 0 auto;">
				<div class="card-block" style="padding: 0 25px 14px;margin: 30px 0;">
					<center><img src="{{ url('/assets/custom/img/sams.png') }}" alt="" class="img-responsive logo" style="width: 150px;"></center>
					<p class="mb-2">Hi {{ $agent->name }},</p>
					<p>
	        			<span>Thank you for choosing SAMSGLOBAL!</span><br>
	        			<span>You are <strong style="color: #204d9d;">just one click away</strong> from completing your account registration:</span>
	        		</p><br/>
	        		<a href="{{url('verify',$agent->token)}}"  style="font-weight: 400;background: #46c35f;padding: 10px 19px;border-radius: 3px;color: #FFF;text-decoration: none;font-family: 'Proxima Nova', sans-serif;line-height: 1.5;font-size: 14px;letter-spacing: .2;">Confirm your e-mail</a>
	        		<br/><br/>
	        		<p class="mt-4">By clicking this link, you agree to the <a style="color: #204d9d;text-decoration: none;" href="#">Terms of Service</a> and the <a style="color: #204d9d;text-decoration: none;" href="#">Privacy Policy</a>.</p>
	        		
	        		<div class="upper_part" style="margin-bottom: 30px;">
	        			<span>Best wishes,</span><br>
	        			<span>SAMS Global</span>
	        			<span style="display: block;">T: +44 114 272 5444</span>
	        			<span style="display: flex;">E: <span style="display: block;color: #e50606;margin-left: 4px;">support@samsglobal.co.uk</span></span>
	        		</div>

	        		<p style="color: #333;font-family: Arial,Helvetica Neue,Helvetica,sans-serif;font-size: 14px;font-weight: normal;line-height: 120%;">If clicking on the link does not work just copy and paste the following address into your browser: <a style="color: #204d9d;" href="{{url('verify',$agent->token)}}">{{url('verify',$agent->token)}}</a></p>
	        		<p style="color: #333;font-family: Arial,Helvetica Neue,Helvetica,sans-serif;font-size: 14px;font-weight: normal;line-height: 120%;margin-top: -7px;">If you are still having problems, simply forward this e-mail to <span style="color: #204d9d; ">support@samsglobal.co.uk</span>, and we will be happy to help you.</p>

	        		<div style="margin-top: 30px;margin-left: -21px;">
	        			<ul style="padding-left: 0;display: flex;">
	        				<li style="list-style: none;display: grid;font-size: 12px;text-align: center;width: 100px;margin-right: 20px;">Join us on Facebook<a href="#" style="justify-self:center;"><img src="{{ asset('assets/img/email_social_icon/facebook.png') }}" style="width: 23px;margin-right: 4px;"></a></li>
	        				<li style="list-style: none;display: grid;font-size: 12px;text-align: center;width: 100px;margin-right: 20px;">Join us on Snapchat<a href="#" style="justify-self:center;"><img src="{{ asset('assets/img/email_social_icon/snapchat.jpg') }}" style="width: 23px;margin-right: 4px;"></a></li>
	        				<li style="list-style: none;display: grid;font-size: 12px;text-align: center;width: 100px;margin-right: 20px;">Join us on Instagram<a href="#" style="justify-self:center;"><img src="{{ asset('assets/img/email_social_icon/instagram.jpg') }}" style="width: 23px;margin-right: 4px;"></a></li>
	        				<li style="list-style: none;display: grid;font-size: 12px;text-align: center;width: 100px;margin-right: 20px;">Join us on Twitter<a href="#" style="justify-self:center;"><img src="{{ asset('assets/img/email_social_icon/twitter.png') }}" style="width: 23px;margin-right: 4px;"></a></li>
	        			</ul>
	        		</div>
				</div>
			</section>
		</div>
	</div>
</div><!--.container-fluid-->
