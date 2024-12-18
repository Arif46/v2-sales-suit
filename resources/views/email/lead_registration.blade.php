@extends('email.base')

@section('main')
<p style="font-size: 13px; margin-top: 10px;">Dear {{ $lead->given_name }},</p>
<p style="font-size: 13px;">Thank you for choosing our service.</p>
<p style="font-size: 13px;">It will be our pleasure to help you with your "Study Abroad" application and will assure you the best experience through us.</p>
<p style="font-size: 13px; margin: 20px 40px 10px;">
	<strong>Please find your application summary below:</strong>
	<br><br>
	Applicant Name: <strong>{{ $lead->given_name }} {{ $lead->family_name }}</strong><br>

	@if($lead->leadAdmission()->exists()) 
	Preferred Destination:
	@foreach($lead->leadAdmission as $row)
		{{-- <img src="{{ ext_flag_url(cn($row, 'country.iso_3166_2', '#')) }}" alt="{{ cn($row, 'country.name') }}" style="height: 24px; margin-bottom: -8px;"/> --}}
		<strong>{{ cn($row, 'country.name') }}  @if(!$loop->last), @endif</strong>
	@endforeach
	<br>
	Course Level: <strong>{{ cn($row, 'level.name') }}</strong><br>
	@endif

	Preferred Start Date: <strong>{{ dDate($lead->preferred_intake, 'M Y') }}</strong>
</p>
@if(isset($info['token']))
<p style="margin-bottom: 20px; font-size: 13px; margin-top: 20px;">
	To submit your application through our Student Portal, please click below to activate your account and set password.
</p>
<center data-parsed="">
<table class="button success float-center">
  <tr>
    <td>
      <table>
        <tr>
          <td><a href="{{ url('student/password/reset', ['token'=>$info['token'], 'info_token'=>$info['info_token']]) }}" style="background: #3adb76;
    border: 0px solid #3adb76;font-size: 13px; font-weight: 500; letter-spacing: 1px; color: #fff; padding: 8px 16px 8px 16px; text-decoration: none;">Activate Your Account</a></td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</center>
@endif

@endsection
