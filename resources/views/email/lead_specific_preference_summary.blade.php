@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->given_name }},</p>

<p>
	<span>
		Thank you for continuing with us.
		<br>
		Following our consultation, we will be submitting the application to the following institutions.
	</span>
</p>


{{-- <div style="margin-left: 50px;margin-right: 50px;margin-bottom: 25px;">
	<p class="mb-0">
		
		Country: <img src="{{ flag_url(cn($info['lead_admission'], 'country.iso_3166_2', '#')) }}" alt="{{ cn($row, 'country.name') }}" style="border-radius: 50%; height: 16px;"/>
		<strong>{{ cn($info['lead_admission'], 'country.name') }}</strong>
		<br>
		University: <strong>{{ cn($info['lead_admission'], 'university.name') }}</strong>
		<br>
		Course: <strong>{{ cn($info['lead_admission'], 'course.name') }}</strong>
		<br>
		Level: <strong>{{ cn($info['lead_admission'], 'level.name') }}</strong>
		<br>
		Start Date: <strong>{{ dDate($info['lead_admission']->start_date, 'M Y') }}</strong>

	</p>
</div> --}}

<table style="width: 100%;margin-bottom: 15px;">
	<thead>
		<tr>
			<th style="border: .5px solid #efebeb;font-size: 12px; background-color: #f6f8fa;padding: 0 10px;">Destination</th>
			<th style="border: .5px solid #efebeb;font-size: 12px; background-color: #f6f8fa;padding: 0 10px;">University</th>
			<th style="border: .5px solid #efebeb;font-size: 12px; background-color: #f6f8fa;padding: 0 10px;">Course Name</th>
			<th style="border: .5px solid #efebeb;font-size: 12px; background-color: #f6f8fa;padding: 0 10px;">Start Date</th>
		</tr>
	</thead>

	<tbody>
		<tr>
			<td style="border: .5px solid lightgray;padding: 0 10px;font-size: 12px;">
				{{-- <img src="{{ flag_url(cn($info['lead_admission'], 'country.iso_3166_2', '#')) }}" alt="{{ cn($info['lead_admission'], 'country.name') }}" style="border-radius: 50%; height: 16px;"/> --}}
				<span>{{ cn($info['lead_admission'], 'country.name') }}</span>
			</td>
			<td style="border: .5px solid lightgray;padding: 0 10px;font-size: 12px;">
				{{ cn($info['lead_admission'], 'university.name') }}
			</td>
			<td style="border: .5px solid lightgray;padding: 0 10px;font-size: 12px;">
				{{ cn($info['lead_admission'], 'subject') }}
			</td>
			<td style="border: .5px solid lightgray;padding: 0 10px;font-size: 12px;">
				{{ dDate($info['lead_admission']->start_date, 'M Y') }}
			</td>
		</tr>
	</tbody>

</table>

@endsection
