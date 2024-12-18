<div style="position: relative; width: 100%; padding: 30px; background: #D4DADF; height: auto">
	<div style="position: relative; width: 50%; height: auto; background: #fff; border-radius: 4px; margin: 15px auto; border: 1px solid #d8d8d8; box-shadow: 0px 0px 4px #cacaca;">
		<div style="background: #42484B; position: relative; padding: 25px; border-radius: 4px 4px 0px 0px;">
			<center>
				<a href="{{ url('/') }}">
                    <img src="{{ url('/assets/custom/img/logo.png') }}" alt="">
                </a>
			</center>
		</div>
		<div style="position: relative; padding: 25px;">
			@include('emails.body.'.$body)
		</div>
		<div style="position: relative; padding: 10px; background: #42484B; font-size: 11px; color: #dadada; border-radius: 0px 0px 4px 4px;">
			<center>
				Copyright © 2017. International Education Counselling Centre. All right reserved
			</center>
		</div>
	</div><!--.container-fluid-->
</div>