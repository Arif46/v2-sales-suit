@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->given_name }},</p>

{{-- <p>
	We are contacting you to know if you are interested to start your pre-sessional English at the same university. If you have an UKVI IELTS with minimum 4.5 (not below than 4.0 in any component), you should be qualified for pre-sessional course as well.
</p> --}}

<p>
	We are contacting you to know if you are interested to start a pre-sessional English at the same institute as you are holding a conditional offer. If you have a short fall to meet your English language requirement, you may be qualitied for pre-sessional English courses.
</p>

<p>
	<strong>
		We are able to help you further to explore all options available for you.
	</strong>
</p>

@endsection
