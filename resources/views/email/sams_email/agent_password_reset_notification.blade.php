@extends('email.sams_email.base')

@section('main')

<p class="mb-1">Hi {{ $agent->name }},</p>

<p>
	<span>
		Thank you for choosing SAMS Global!
	</span>
</p>

<div style="margin-bottom: 25px;">

	{{-- <p style="margin-bottom: 30px;">
		<span>Your login password is been updated successfully!. Please use your new password to login.</span>
	</p> --}}
	<p class="mt-4">Yor Password is updated now. You may login to your account by <a style="color: #204d9d;text-decoration: none;" href="{{ url('user/login') }}">clicking here.</a></p>

	<p>
		If you do not submit a password reset request or having any problem to login, Please! contact to this e-mail to <span style="color: #204d9d; ">contact@samsglobal.co.uk</span>, and we will be happy to help you.
	</p>

</div>

@endsection

