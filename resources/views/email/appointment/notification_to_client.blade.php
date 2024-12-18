@extends('email.sams_email.foundation')

@section('subject', $info['subject'])

@section('content')

<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear
<strong>{{ $client->name }}</strong>,
<br>
You are invited to participate in an appointment with <strong>{{ $admin->name }}</strong>. Your appointment time schedule is mentioned in the below:
<br><br>

		<center>
		Date: <strong>{{ convert_tz($appointment->timezone, $client->timezone, $appointment->start_datetime)->format('d F Y') }}</strong>
		<br>
		Time: <strong>{{ convert_tz($appointment->timezone, $client->timezone, $appointment->start_datetime)->format('h:i A') }} Local Time</strong>
		<br>
		Meeting Link: <a href="{{ $appointment->resource }}">{{ $appointment->resource }}</a>
		</center>

		<center>
		<span style="font-size: 14px; margin-bottom: 25px; display: block;">
		To confirm or cancel this appointment please click below button.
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
									<a align="center" href="{{ route('client-appointment', ['email_token'=>$info['email_token'], 'status'=>'confirm']) }}" style="border:0 solid #2e58a6;border-radius:3px;color:#fefefe;display:inline-block;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:700;line-height:1.3;padding:8px 16px 8px 16px;text-align:left;text-decoration:none">
										Confirm
									</a>
								</td>

								<td style="width: 10px;"></td>

								<td style="-moz-hyphens:auto;-webkit-hyphens:auto;margin:0;background:#ff0000;border:0 solid #2e58a6;border-collapse:collapse!important;color:#fefefe;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:400;hyphens:auto;line-height:1.3;margin:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;word-wrap:break-word">
									<a align="center" href="{{ url('client-appointment', ['email_token'=>$info['email_token'], 'status'=>'cancel']) }}" style="border:0 solid #2e58a6;border-radius:3px;color:#fefefe;display:inline-block;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:700;line-height:1.3;padding:8px 16px 8px 16px;text-align:left;text-decoration:none">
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