@extends('email.sams_email.foundation')

@section('subject', $info['subject'])

@section('content')

<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear
<strong>{{ $admin->name }}</strong>,
<br>
An appointment has been created by <strong>{{ $info['assigned_by']->name }}</strong> for {{ $appointment->service->name }}. This appointment's time schedule is:
<br><br>
		<center>
		Date: <strong>{{ convert_tz($appointment->timezone, cn($admin, 'last_logged_timezone', 'UTC'), $appointment->start_datetime)->format('d F Y') }}</strong>
		<br>
		Time: <strong>{{ convert_tz($appointment->timezone, cn($admin, 'last_logged_timezone', 'UTC'), $appointment->start_datetime)->format('h:i A') }} {{ cn($admin, 'last_logged_timezone', 'UTC') }} Time</strong>
		<br>
		Meeting Link: <a href="{{ $appointment->resource }}">{{ $appointment->resource }}</a>
		<br><br>
		Click below button to view appointment details
		</center>

</span>

<center style="min-width:532px;width:100%">
	<table class="button success float-center" style="Margin:0 0 16px 0;border-collapse:collapse;border-spacing:0;float:none;margin:0 0 16px 0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:center;vertical-align:top;width:auto">
		<tbody>
			<tr style="padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top">
				<td style="-moz-hyphens:auto;-webkit-hyphens:auto;Margin:0;border-collapse:collapse!important;color:#0a0a0a;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:400;hyphens:auto;line-height:1.3;margin:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;word-wrap:break-word">
					<table style="border-collapse:collapse;border-spacing:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;width:100%">
						<tbody>
							<tr style="padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top">

								<td style="-moz-hyphens:auto;-webkit-hyphens:auto;margin:0;background:#2e58a6;border:0 solid #2e58a6;border-collapse:collapse!important;color:#fefefe;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:400;hyphens:auto;line-height:1.3;margin:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;word-wrap:break-word">
									<a align="center" href="{{ route('admin.appointment-details', $appointment->id) }}" style="border:0 solid #2e58a6;border-radius:3px;color:#fefefe;display:inline-block;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:700;line-height:1.3;padding:8px 16px 8px 16px;text-align:left;text-decoration:none">
										View Appointment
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