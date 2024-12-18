@extends('email.base')

@section('main')

<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	<span>
		We hope this email finds you well.
		<br>
		In order to evaluate your current situation and to be able to provide appropriate guidance for your chosen course and university, you are requested to send the following infrmation and documents
	</span>
</p>

<div style="margin-left: 50px;margin-right: 50px;margin-bottom: 25px;">
	<p class="mb-0">

		<strong>Information Requirements:</strong>

		@if($info['information_requirements']->isNotEmpty())						

		@foreach($info['information_requirements'] as $row)
		<div style="display: flex;width: 100%;border: 1px solid #bbc8cf;border-radius: 4px;">
			<div style="width: 95%;background: #e3e6e8;padding: 5px 10px 0;border-top-left-radius: 4px;border-bottom-left-radius: 4px;"><span style="color: #3f3d3d;">{{ $row->requirement_name }}</span></div>
			<div style="width: 5%"><img src="{{ asset('assets/img/check_round.PNG') }}" class="img-responsive" style="border-top-right-radius: 4px;border-bottom-right-radius: 4px;width: 100%;"></div>
		</div>
		@endforeach

		@else
		Found no outstanding information.
		@endif

		<br>

		<strong>Document Requirements:</strong>
		
		@if($info['document_requirements']->isNotEmpty())						

		@foreach($info['document_requirements'] as $row)
		<div style="display: flex;width: 100%;border: 1px solid #bbc8cf;border-radius: 4px;">
			<div style="width: 95%;background: #e3e6e8;padding: 5px 10px 0;border-top-left-radius: 4px;border-bottom-left-radius: 4px;"><span style="color: #3f3d3d;">{{ $row->requirement_name }}</span></div>
			<div style="width: 5%"><img src="{{ asset('assets/img/check_round.PNG') }}" class="img-responsive" style="border-top-right-radius: 4px;border-bottom-right-radius: 4px;width: 100%;"></div>
		</div>
		@endforeach

		@else
		Found no outstanding document.
		@endif

	</p>

</div>

<p>
	<span>
		NB: All documents must be in English language or officially translated from a certified translation office
		<br><br>
		Your prompt response will be highly appreciated.
	</span>
</p>

@endsection
