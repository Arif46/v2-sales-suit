@extends('email.base')

@section('main')
<p style="font-size: 13px; margin-top: 10px;">Dear {{ $lead->given_name }},</p>
<p style="font-size: 13px;margin-bottom: 0;">We hope this email finds you well.</p>
<p style="font-size: 13px;margin-top: 0;">In order to evaluate your current situation and to be able to provide appropriate guidance for your chosen course and university, you are requested to send the following documents.</p>

<div style="font-size: 13px; margin: 20px 40px 10px;">
	<strong>Requirements:</strong>
	<div style="height: 8px;"></div>
	 
	@if($requirements->isNotEmpty())						

	@foreach($requirements as $row)
	<div style="display: flex;width: 100%;border: 1px solid #bbc8cf;border-radius: 4px;margin-bottom: 5px;">
		<div style="width: 95%;background: #e3e6e8;padding: 4px 10px;border-top-left-radius: 4px;border-bottom-left-radius: 4px;font-size: 13px;"><span style="color: #3f3d3d;">{{ $row->requirement_name }}</span></div>
		<div style="width: 5%"><img src="{{ asset('assets/img/check_round.PNG') }}" class="img-responsive" style="border-top-right-radius: 4px;border-bottom-right-radius: 4px;width: 100%;"></div>
	</div>
	@endforeach

	@else
	<p style="font-size: 13px; margin-top: 0px;">Found no outstanding document.</p>
	@endif
</div>

<p style="font-size: 13px;margin-top: 25px;">NB: All documents must be in English language or officially translated from a certified translation office.</p>
<p style="font-size: 13px;">Your prompt response will be highly appreciated.</p>

@endsection
