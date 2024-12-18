@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->family_name }},</p>

<p>
	<span>
		We are thrilled to inform you that you have been granted a Conditional Offer for the following:
	</span>
</p>

<div style="margin-left: 50px;margin-right: 50px;">
	<p>
		<strong>University:</strong> {{ cn($enrollment, 'university.name') }}<br>
		<strong>Subject:</strong> {{ $enrollment->subject }}<br>
		<strong>Course Level:</strong> {{ cn($enrollment, 'level.name') }}<br>
		<strong>Start Date:</strong> {{date('M Y',strtotime($enrollment->start_date))}}<br>
		<strong>Offer Status:</strong> 
		<span style="background: #28a745;color: #fff;padding: 0px 5px 1px;font-size: 11px;letter-spacing: 0.4px;border-top-left-radius: 4px;border-top-right-radius: 4px;border-bottom-left-radius: 4px;border-bottom-right-radius: 4px;">Conditional</span><br><br>
		As you require certain conditions to fulfil the condition(s), in order to get an Un-Conditional offer please send us the following documents;<br><br>
		<strong>Conditions:</strong><br>
		
		{{-- <ul>
		@foreach($enrollment->conditions()->where('status', 0)->get() as $key=>$row)
		<li>
            <div class="input-group mt-2">
                <input type="text" class="form-control" value="{{ $row->condition_text }}" readonly="">
                <div class="input-group-addon">
                    <div class="checkbox-bird green" style="margin: 0px;">
                        <input type="checkbox"> <label style="padding: 0 0 0 15px;"></label>
                    </div>
                </div>
            </div>
        </li>
		@endforeach
		</ul> --}}
		@foreach($enrollment->conditions()->where('status', 0)->get() as $key=>$row)
		<div style="display: flex;width: 100%;border: 1px solid #bbc8cf;border-radius: 4px;">
			<div style="width: 95%;background: #e3e6e8;padding: 5px 10px 0;border-top-left-radius: 4px;border-bottom-left-radius: 4px;"><span style="color: #3f3d3d;">{{ $row->condition_text }}</span></div>
			<div style="width: 5%"><img src="{{ asset('assets/img/check_round.PNG') }}" class="img-responsive" style="border-top-right-radius: 4px;border-bottom-right-radius: 4px;width: 100%;"></div>
		</div>
		@endforeach

	</p>
</div>

<p>
	<strong>
		You can view and download your offer through our "<a href="{{ route('student-login') }}">Student Web Portal</a>" and "Mobile App". Please note that you need to accept the offer within the stated deadline @if($enrollment->tution_deadline) of ({{ dDate($enrollment->tution_deadline) }}) @endif otherwise the university may withdraw the offer. 
	</strong>
</p>

<p>
	Your kind cooperation will be highly appreciated. We would like recommend that you make a visit to our office or contact us to further understand the requirements and process.
</p>
@endsection
