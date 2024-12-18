@extends('email.companies_email.base')

@section('main')

<p class="mb-1">Hi {{ $agent->name }},</p>



<div style="margin-right: 50px;margin-bottom: 25px;">
	<p>
		<span>
			Thank you for choosing {{ $info['company']->name }}!
		</span>
	</p>
	<p style="margin-bottom: 30px;">
		<span>You are <strong style="color: #204d9d;">just one click away</strong> from completing your account registration:</span>
	</p>

	<a href="{{ url('subagent-user-password-setup', $info['token']) }}"  style="font-weight: 400;background: #46c35f;padding: 10px 19px;border-radius: 3px;color: #FFF;text-decoration: none;font-family: 'Proxima Nova', sans-serif;line-height: 1.5;font-size: 14px;letter-spacing: .2;display: flex;
    justify-content: center;
    width: 40%;
    margin: auto;">Activate your account</a>

	<p style="margin-top: 30px;">
		By clicking this link, you agree to the 
		<a style="color: #204d9d;text-decoration: none;" href="{{ url('privacy-policy') }}">Terms of Service</a>
		and the
		<a style="color: #204d9d;text-decoration: none;" href="{{ url('privacy-policy') }}">Privacy Policy</a>.
	</p>

	<p>
		If clicking on the link does not work just copy and paste the following address into your browser: <a style="color: #204d9d;" href="{{ url('subagent-user-password-setup', $info['token']) }}">{{ url('subagent-user-password-setup', $info['token']) }}</a>
	</p>

	<p>
		If you are still having problems, simply forward this e-mail to <span style="color: #204d9d; ">contact@samsglobal.co.uk</span>, and we will be happy to help you.
	</p>

</div>

@endsection