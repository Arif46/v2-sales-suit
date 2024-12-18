@extends('email.applyuser.base')

@section('main')
<p style="font-size: 13px; margin-top: 10px;">Dear Agent,</p>
<p style="font-size: 13px;margin-bottom: 0;">
	This is to notify that the above-named application is on <strong>Hold</strong> due to further information. We would appreciate if you could upload those information in the system at your earliest convenience so that we can proceed with the application.
</p>
<div style="font-size: 13px; margin: 20px 40px 10px;">
	<strong>Requirements:</strong>
	<div style="height: 8px;"></div>
	 
	@if($requirements->isNotEmpty())						

	@foreach($requirements as $row)
	<div style="display: flex;width: 100%;border: 1px solid #bbc8cf;border-radius: 4px;margin-bottom: 5px;">
		<div style="width: 100%;background: #f1f1f1;padding: 4px 10px;border-top-left-radius: 4px;border-bottom-left-radius: 4px;font-size: 13px;"><span style="color: #3f3d3d;">{{ $row->requirement_name }}</span></div>
		{{-- <div style="width: 5%"><img src="{{ asset('assets/img/check_round.PNG') }}" class="img-responsive" style="border-top-right-radius: 4px;border-bottom-right-radius: 4px;width: 100%;"></div> --}}
	</div>
	@endforeach

	@else
	<p style="font-size: 13px; margin-top: 0px;">Found no outstanding information.</p>
	@endif
</div>

@endsection
