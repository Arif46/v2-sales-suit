@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->family_name }},</p>

<p><span>We have received your unconditional offer.</span><br></p>

<p>
	We are thrilled to inform that you have been granted an unconditional offer. The details of your offer can be seen and downloaded through our "Student Web Portal" and "Mobile App". Please check this offer carefully and do let us know if anything needs to be amended.
</p>

<p>
	Kindly be informed, you do need to accept the offer as soon as possible otherwise the university may withdraw the offer.
</p>
@endsection
