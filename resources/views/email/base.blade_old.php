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
							<h5 style="color: rgba(11, 1, 70, 1); font-size: medium;font-weight: 700;margin: 20px 0;">{{ $info['header'] ?? 'Subject Not Specified' }}</h5>
						</center>
						
					</div>
					<div class="line" style="width: 100%;border-bottom: 1px dashed #e9ecef;"></div>
				</div>
			<div style="background: #fff;">
				<div class="box-typical box-typical-padding mb-0" id="email_holder" style="padding-bottom: 3px;font-size: 13px;background: #fff;margin: 0 15px;">
					<div style="display: flex;width: 100%;font-size: 13px;padding: 10px 0;">
						<div style="width: 80%;">
							<strong style="color: rgba(11, 1, 70, 1);">{{ $lead->given_name }} {{ $lead->family_name }}</strong><br>
							<span style="color: rgba(11, 1, 70, 1);">Our Reference: {{@$lead->query_number ?? 'N/A'}}</span>
						</div>
						<div style="width: 20%;text-align: right;">
							<span style="color: rgba(11, 1, 70, 1);">{{ now()->format('d M Y') }}</span>
						</div>
					</div>
				</div>
			</div>

					{{-- @if($agent->company()->exists())
					<center>
						@if($agent->company->logo_media_id)
						<img src="{{ media_url($agent->company->logo_media_id) }}" alt="" class="img-responsive logo" style="width: 150px;" alt="{{ $agent->company->name }}">
						@else
							<h3 style="padding-top: 20px;">{{ $agent->company->name }}</h3>
						@endif
					</center>
					@endif --}}
			<div style="background: #fff;">
				<div class="box-typical box-typical-padding mb-0" id="email_holder" style="padding-bottom: 3px;font-size: 13px;background: #fff;margin: 0 15px;">
					@yield('main')
				</div>
			</div>

			<div style="background: #fff;">
				<div class="box-typical box-typical-padding mb-0" id="email_holder" style="padding-bottom: 3px;font-size: 13px;background: #fff;margin: 0 15px;">
	        		<p>
	        			<span>
	        				Please mention your Ref. <strong>{{ $lead->query_number }}</strong> in case you need to contact us to process your query more quickly. You are welcome to call us <strong>{{ $contact }}</strong> to discuss any issue regarding your application.
	        			</span>
	        		</p>
	        	</div>
	        	<div class="line" style="width: 100%;border-bottom: 1px dashed #e9ecef;margin-top: 20px;display: table;"></div>
	        </div>
	        <div style="background: #fff;">
	        	<div class="box-typical box-typical-padding mb-0" id="email_holder" style="padding-bottom: 3px;font-size: 13px;background: #fff;margin: 0 15px;">
	        		<div style="text-align: center;">
	                  	<center>
		                    <div style="width: 130px;height: 80px;">
		                       <img src="{{ media_url(cn($lead, 'company.logo_media_id', 0)) }}" alt="{{ cn($lead, 'company.name', 'Company Not Found') }}" class="img-responsive logo" style="width: 110px;margin: 15px 0;" onerror="this.src='{{ no_img() }}'">
		                    </div>	
	                  	</center>

                      	<h2 style="font-size: .99rem;margin-bottom: .8rem;">
                      		<strong>{{ cn($lead, 'company.name', 'Company Not Found') }}</strong>
                      	</h2>

	                    <div class="offc_info" style="margin: 0 auto;line-height: 1.4;">
		                    <dl style="margin-bottom: 0;">
		                        
		                        <dd style="margin-left: 0;">
		                        	<small class="text-muted" style="font-size: 12.5px !important;">
		                        		<span style="color: #9e812c;">
		                        			{{ cn($lead, 'office.address') }}
		                        		</span>
		                        	</small>
		                        </dd>

		                        <dd style="margin-left: 0;">
		                         	<small class="text-muted pt-0" style="font-size: 12.5px !important;">

		                         		@if(isset($info['office_contacts']['phone']))
										<span style="color: #9e812c;">
		                              		Telephone:
		                              		@if(isset($info['office_contacts']['phone_code']))
		                              		{{ $info['office_contacts']['phone_code'] }} - {{ $info['office_contacts']['phone'] }}
		                              		@else
											{{ $info['office_contacts']['phone'] }}
		                              		@endif
		                              	</span>,
		                            	@endif

		                            	@if(isset($info['office_contacts']['mobile']))
										<span style="color: #9e812c;">
											Mobile: 
		                              		@if(isset($info['office_contacts']['mob_code']))
		                              		{{ $info['office_contacts']['mob_code'] }} - {{ $info['office_contacts']['mobile'] }}
		                              		@else
											{{ $info['office_contacts']['mobile'] }}
		                              		@endif
										</span>
										@endif

		                            </small>
		                        </dd>
		                    </dl>
		                    <dl style="display: inline-flex;margin: 0;">
								
								@if(isset($info['office_contacts']['whatsapp']))
		                      	<dd style="margin-left: 0;">
		                         	<small class="text-muted pt-0" style="font-size: 12.5px !important;">
		                        		<span style="color: #9e812c;">
		                        			Whataapp: {{ $info['office_contacts']['whatsapp'] }}
		                        		</span>
			                        </small>
			                    </dd>&nbsp;
			                    @endif

			                    @if(isset($info['office_contacts']['viber']))
			                    <dd style="margin-left: 0;">
		                         	<small class="text-muted pt-0" style="font-size: 12.5px !important;">
										<span style="color: #9e812c;">
											Viber: {{ $info['office_contacts']['viber'] }}
										</span>
									</small>
								</dd>
								@endif

		                    </dl><br>

		                    <dl style="display: inline-flex;margin: 0;position: relative;bottom: 2px;">
		                      	<dd style="margin-left: 0;">
		                         	<small class="text-muted pt-0" style="font-size: 12.5px !important;">
										<span style="color: #9e812c;">Email: {{ cn($lead, 'office.email') }}</span>

									</small>
								</dd>&nbsp;
								
								@if(isset($info['office_contacts']['website']))
								<dd style="margin-left: 0;">
		                         	<small class="text-muted pt-0" style="font-size: 12.5px !important;">
										<span style="color: #9e812c;">Website: {{ $info['office_contacts']['website'] }}</span>
									</small>
								</dd>
								@endif

		                    </dl>

		                    @if(isset($info['office_contacts']) && $info['office_contacts'])
	                      	<div class="social_info">
				                <ul class="social-links list-unstyled" style="display: inline-flex;margin-top: 15px;padding-left: 0;list-style: none;">

				                	@if(isset($info['office_contacts']['facebook']))
				                	<li style="margin: 0 8px;"><a href="{{ $info['office_contacts']['facebook'] }}" target="_blank"><img src="{{ asset('assets/img/email_social_icon/facebook_black1.png') }}" class="img-responsive" style="width: 22px;"></a></li>
				                	@endif

									@if(isset($info['office_contacts']['twitter']))
				                  	<li style="margin: 0 8px;"><a href="{{ $info['office_contacts']['twitter'] }}" target="_blank"><img src="{{ asset('assets/img/email_social_icon/twitter_black1.png') }}" class="img-responsive" style="width: 22px;"></a></li>
									@endif

									@if(isset($info['office_contacts']['instagram']))
				                  	<li style="margin: 0 8px;"><a href="{{ $info['office_contacts']['instagram'] }}" target="_blank"><img src="{{ asset('assets/img/email_social_icon/instagram_black1.png') }}" class="img-responsive" style="width: 22px;"></a></li>
				                  	@endif

				                </ul>
			              	</div>
			              	@endif

	                    </div>
                   </div>
                </div>
                <div class="line" style="width: 100%;border-bottom: 1px dashed #e9ecef;display: table;"></div>
            </div>
            <div style="background: #fff;">
                <div class="box-typical box-typical-padding mb-0" id="email_holder" style="padding-bottom: 3px;font-size: 13px;background: #fff;margin: 0 15px;">
                   <div style="padding: 15px 0;width: 425px;margin: 0 auto;text-align: center;">
						<dd style="margin-left: 0;"><small style="color: #484856; font-weight: bold;font-size: 15px !important;"><span>&copy; SAMS Global 2020</span></small></dd>
						<dt style="margin-top: 10px;">
							<small style="font-size: 13px !important;color: #868e96;">
							This notification has been issued by SAMS Global for the above named clients on behalf of
							@if(isset($agent))
							{{ cn($agent, 'company.name') }}
							@else(isset($lead))
							{{ cn($lead, 'company.name')  }}
							</small>
							@endif
						</dt>
					</div>
	        		{{-- <div class="upper_part" style="margin-bottom: 30px;">
	        			<span>Best wishes,</span><br>
	        			<span>{{ $agent->company->name }}</span>
	        			<span style="display: block;">T: {{ $contact }}</span>
	        			<span style="display: flex;">E: <span style="display: block;color: #e50606;margin-left: 4px;">{{ cn($lead, 'office.email') }}</span></span>
	        		</div> --}}
	        	</div>
	        </div>
	    </div>
	</div>
</div>
</div><!--.container-fluid-->