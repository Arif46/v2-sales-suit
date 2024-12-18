@extends('email.base')

@section('main')
<p class="mb-1">Dear {{ $lead->given_name }},</p>
<p>
	<span>
		Thank you for continuing with us. Please find the admission preference summary below:
	</span>
</p>

@if($info['lead_admissions']->isEmpty())
<strong>Sorry!, found no admission preference infromation.</strong>
@else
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
	@foreach($info['lead_admissions'] as $row)
	<tr>
		<td style="border: .5px solid lightgray;padding: 0 10px;font-size: 12px;">
			{{-- <img src="{{ flag_url(cn($row, 'country.iso_3166_2', '#')) }}" alt="{{ cn($row, 'country.name') }}" style="border-radius: 50%; height: 16px;"/> --}}
			<span>{{ cn($row, 'country.name') }}</span>
		</td>
		<td style="border: .5px solid lightgray;padding: 0 10px;font-size: 12px;">
			{{ cn($row, 'university.name') }}
		</td>
		<td style="border: .5px solid lightgray;padding: 0 10px;font-size: 12px;">
			{{ cn($row, 'subject') }}
		</td>
		<td style="border: .5px solid lightgray;padding: 0 10px;font-size: 12px;">
			{{ dDate($row->start_date, 'M Y') }}
		</td>
	</tr>
	@endforeach
	</tbody>
</table>
@endif
@endsection
