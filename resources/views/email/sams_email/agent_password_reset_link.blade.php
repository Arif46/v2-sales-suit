@extends('email.sams_email.base')

@section('main')

<p class="mb-1">Hi {{ $agent->name }},</p>

<p>
	<span>
		Thank you for choosing SAMS Global!
	</span>
</p>

<div style="margin-bottom: 25px;">

	<p style="margin-bottom: 30px;">
		<span>You are receiving this email because we received a password reset request for your account.</span>
	</p>

	<center>
	<a href="{{ url('agent/password/reset', $info['token']) }}"  style="font-weight: 400;background: #46c35f;padding: 10px 19px;border-radius: 3px;color: #FFF;text-decoration: none;font-family: 'Proxima Nova', sans-serif;line-height: 1.5;font-size: 14px;letter-spacing: .2;">Reset Password</a>
	</center>

	<p style="margin-top: 30px;">
		If you did not request a password reset, no further action is required.
	</p>

	<p>
		If clicking on the link does not work just copy and paste the following address into your browser: <a style="color: #204d9d;" href="{{ url('agent/password/reset', $info['token']) }}">{{ url('agent/password/reset', $info['token']) }}</a>
	</p>

	<p>
		If you are still having problems, simply forward this e-mail to <span style="color: #204d9d; ">contact@samsglobal.co.uk</span>, and we will be happy to help you.
	</p>

</div>

@endsection

