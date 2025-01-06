<div class="container-fluid" style="font-size: large;background: #f7f7f7;font-family: 'Proxima Nova', sans-serif;">
	<div class="row">
		<style>
			@media only screen and (max-width: 600px) {
  #for_responsive {
    padding: 25px 20px !important;
  }
}
#for_responsive{
	padding: 25px 130px;
}
		</style>
		{{-- <div class="col-lg-12" style="padding: 25px 130px;"> --}}
		<div class="col-lg-12" style="" id="for_responsive">
			{{-- <div style="background: #fff; width: 630px; margin: 0 auto;"> --}}
				<div style="background: #fff; width: 100%; margin: 0 auto;">
				
				<div style="background: #fff;">
					<div class="box-typical box-typical-padding mb-0" id="email_holder" style="padding-top: 1px;font-size: 13px;background: #fff;margin: 15px;">
						<center>
							<img src="{{ url('/assets/custom/img/sams.png') }}" style="width: 150px; margin-top: 10px; margin-bottom: 10px;">
							<h5 style="color: rgba(11, 1, 70, 1); font-size: medium;font-weight: 700;margin: 20px 0; margin-top: 0px;">{{ $info['header'] ?? 'Subject Not Specified' }}</h5>
						</center>
						
					</div>
					{{-- <div class="line" style="width: 100%;border-bottom: 1px dashed #e9ecef;"></div> --}}
					<div class="line" style="width: 100%;border-bottom: 1px dashed #e9ecef;display: table;"></div>
				</div>

				{{-- <div style="background: #fff;">
					<div class="box-typical box-typical-padding mb-0" id="email_holder" style="padding-bottom: 3px;font-size: 13px;background: #fff;margin: 0 15px;">
						<div style="display: flex;width: 100%;font-size: 13px;padding: 10px 0;">
							<div style="width: 80%;">
								<strong style="color: rgba(11, 1, 70, 1);">{{ $agent->name }}</strong>
							</div>
							<div style="width: 20%;text-align: right;">
								<strong style="color: rgba(11, 1, 70, 1);">{{ now()->format('d M Y') }}</strong>
							</div>
						</div>
					</div>
				</div> --}}


			<div style="background: #fff;">
				<div class="box-typical box-typical-padding mb-0" id="email_holder" style="padding-bottom: 3px;font-size: 13px;background: #fff;margin: 0 15px;">
					@yield('main')
				</div>
				<div class="line" style="width: 100%;border-bottom: 1px dashed #e9ecef;display: table;"></div>
			</div>
			<div>
				<h5 style="color: rgba(11, 1, 70, 1); font-size: medium;font-weight: 700;text-align: center;
    margin-bottom: 0px;">SAMS Global</h5>
			</div>


	        <div style="background: #fff;">
	        	<div class="box-typical box-typical-padding mb-0" id="email_holder" style="padding-bottom: 3px;font-size: 13px;background: #fff;margin: 0 15px;">
	        		<div style="text-align: center;">

	                    <div class="offc_info" style="margin: 0 auto;line-height: 1.4;">
		                    <dl style="margin-bottom: 0;">
		                    	<dd>
		                    		<p style="font-size: 12.5px !important;color: #9e812c;margin-bottom: 0px;">
		                    			The Workstation, 15 Paternoster Row, Sheffield S1 2BX<br/>
		                    			United Kingtom
		                    		</p>
		                    	</dd>

		                        <dd style="margin-left: 0;">
		                         	<small class="text-muted pt-0" style="font-size: 12.5px !important;">

										<span style="color: #9e812c;">
		                              		Telephone: +44 114 272 5444
		                              	</span>,

										<span style="color: #9e812c;">
											Email: contact@samsglobal.co.uk
										</span>

									</small>
		                        </dd>
		                    </dl>

	                      	<div class="social_info">
				                <ul class="social-links list-unstyled" style="display: inline-flex;margin-top: 15px;padding-left: 0;list-style: none;">

				                	<li style="margin: 0 8px;"><a href="http://facebook.com/samsglobal.co.uk" target="_blank"><img src="{{ asset('assets/img/email_social_icon/facebook_black1.png') }}" class="img-responsive" style="width: 22px;"></a>
				                	</li>				                  	

				                </ul>
			              	</div>

	                    </div>
                   </div>
                </div>
                <div class="line" style="width: 100%;border-bottom: 1px dashed #e9ecef;display: table;"></div>
            </div>
            <div style="background: #fff;">
                <div class="box-typical box-typical-padding mb-0" id="email_holder" style="padding-bottom: 3px;font-size: 13px;background: #fff;margin: 0 15px;">
                   <div style="padding: 15px 0;width: 425px;margin: 0 auto;text-align: center;">
						<dd style="margin-left: 0;"><small style="color: #484856; font-weight: bold;font-size: 15px !important;"><span>&copy; SAMS Global {{ now()->format('Y') }}</span></small></dd>
						{{-- <dt style="margin-top: 10px;"><small style="font-size: 13px !important;color: #868e96;">This notification has been issued by SAMS Global for the above named clients on behalf of {{ $agent->company->name }}</small></dt> --}}
					</div>
	        	</div>
	        </div>
	    </div>
	</div>
</div>
</div><!--.container-fluid-->