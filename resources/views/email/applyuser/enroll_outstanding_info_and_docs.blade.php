@extends('email.applyuser.base')

@section('main')

<p style="font-size: 13px; margin-top: 10px;">Dear Agent,</p>
<p style="font-size: 13px;margin-bottom: 0;">
	This is to notify that the above-named application is on <strong>Hold</strong> due to further information and documents. We would appreciate if you could upload those information and documents in the system at your earliest convenience so that we can proceed with the application.
</p>

<div style="font-size: 13px; margin: 20px 40px 10px;">

		<strong>Information Requirements:</strong>
		<div style="height: 8px;"></div>

		@if($info['information_requirements']->isNotEmpty())						

		@foreach($info['information_requirements'] as $row)
		<div style="display: flex;width: 100%;border: 1px solid #bbc8cf;border-radius: 4px;">
			<div style="width: 100%;background: #f1f1f1;padding: 4px 10px;border-top-left-radius: 4px;border-bottom-left-radius: 4px;"><span style="color: #3f3d3d;">{{ $row->requirement_name }}</span></div>
			{{-- <div style="width: 5%"><img src="{{ asset('assets/img/check_round.PNG') }}" class="img-responsive" style="border-top-right-radius: 4px;border-bottom-right-radius: 4px;width: 100%;"></div> --}}
		</div>
		@endforeach

		@else
		Found no outstanding information.
		@endif

		<br>

		<strong>Document Requirements:</strong>
		<div style="height: 8px;"></div>
		
		@if($info['document_requirements']->isNotEmpty())						

		@foreach($info['document_requirements'] as $row)
		<div style="display: flex;width: 100%;border: 1px solid #bbc8cf;border-radius: 4px;">
			<div style="width: 100%;background: #f1f1f1;padding: 4px 10px;border-top-left-radius: 4px;border-bottom-left-radius: 4px;"><span style="color: #3f3d3d;">{{ $row->requirement_name }}</span></div>
			{{-- <div style="width: 5%"><img src="{{ asset('assets/img/check_round.PNG') }}" class="img-responsive" style="border-top-right-radius: 4px;border-bottom-right-radius: 4px;width: 100%;"></div> --}}
		</div>
		@endforeach

		@else
		Found no outstanding document.
		@endif

</div>

@endsection
