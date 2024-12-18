@extends('email.sams_email.foundation')

@section('subject', $info['header'])

@section('content')

<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear
<strong>{{ $admin->name }}</strong>,
<br><br>
A demo booking request is submitted by {{ $demo_booking->first_name }} {{ $demo_booking->last_name }} against your assigned time slot. Demo booking schedule is <strong>{{ now()->parse($demo_booking->booking_date_time)->toDayDateTimeString() }} on {{ $demo_booking->country->name }} local time</strong>. And the requested demo booking schedule for  {{ $demo_booking->first_name }} {{ $demo_booking->last_name }} is <strong>{{ now()->parse($demo_booking->booking_date_time_local)->toDayDateTimeString() }} on {{ $demo_booking->timezone }} local time</strong>.
</span>

<center>
<span style="font-size: 14px; margin-bottom: 25px; display: block;">
To confirm or cancel this demo booking request please! visit below link.
</span>
</center>

<center style="min-width:532px;width:100%">
	<table class="button success float-center" style="Margin:0 0 16px 0;border-collapse:collapse;border-spacing:0;float:none;margin:0 0 16px 0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:center;vertical-align:top;width:auto">
		<tbody>
			<tr style="padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top">
				<td style="-moz-hyphens:auto;-webkit-hyphens:auto;Margin:0;border-collapse:collapse!important;color:#0a0a0a;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:400;hyphens:auto;line-height:1.3;margin:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;word-wrap:break-word">
					<table style="border-collapse:collapse;border-spacing:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;width:100%">
						<tbody>
							<tr style="padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top">

								<td style="-moz-hyphens:auto;-webkit-hyphens:auto;margin:0;background:#2e58a6;border:0 solid #2e58a6;border-collapse:collapse!important;color:#fefefe;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:400;hyphens:auto;line-height:1.3;margin:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;word-wrap:break-word">
									<a align="center" href="{{ route('demo-booking-status', ['email_token'=>$demo_booking->email_token, 'status'=>'confirm']) }}" style="border:0 solid #2e58a6;border-radius:3px;color:#fefefe;display:inline-block;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:700;line-height:1.3;padding:8px 16px 8px 16px;text-align:left;text-decoration:none">
										Confirm
									</a>
								</td>

								<td style="width: 10px;"></td>

								<td style="-moz-hyphens:auto;-webkit-hyphens:auto;margin:0;background:#ff0000;border:0 solid #2e58a6;border-collapse:collapse!important;color:#fefefe;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:400;hyphens:auto;line-height:1.3;margin:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;word-wrap:break-word">
									<a align="center" href="{{ url('demo-booking-status', ['email_token'=>$demo_booking->email_token, 'status'=>'cancel']) }}" style="border:0 solid #2e58a6;border-radius:3px;color:#fefefe;display:inline-block;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:700;line-height:1.3;padding:8px 16px 8px 16px;text-align:left;text-decoration:none">
										Cancel
									</a>
								</td>

							</tr>
						</tbody>
					</table>
				</td>
			</tr>
		</tbody>
	</table>
</center>

@endsection