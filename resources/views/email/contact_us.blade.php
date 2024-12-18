<div class="container-fluid" style="font-size: large;background: #DEDFE6;">
	<div class="row">
		<div class="col-lg-12" style="padding: 25px 100px;">
			<section class="card" style="border-color: #fff; margin-top: 15px;color: #333;background: #fff;font-family: Arial,Helvetica Neue,Helvetica,sans-serif;width: 75%;margin: 0 auto;">
				<div class="card-block" style="padding: 50px 25px;margin: 30px 0;">
					
					<div style="margin-left: 50px;margin-right: 50px;">
					<p>Contact us message form <strong>{{ $info->first_name }} {{ $info->last_name }}</strong></p>
					</div>

					<div style="margin-left: 50px;margin-right: 50px;">
						<p>
							Name: <strong>{{ $info->first_name }} {{ $info->last_name }}</strong><br>
							Email: <strong>{{ $info->email_address }}</strong><br>
							Phone: <strong>{{ $info->phone }}</strong><br>
							Country: <strong>{{ $info->country }}</strong><br>
							Purpose: <strong>{{ $info->purpose }}</strong><br>
							Message: <strong>{{ $info->message }}</strong>
						</p>
					</div>

				</div>
			</section>
		</div>
	</div>
	<div>
		<p style="text-align: center;color: #666;font-size: 12px;">
			Copyright &copy; SAMS Global {{ now()->format('Y') }}.
		</p>
	</div>
</div><!--.container-fluid-->
