@extends('email.sams_email.foundation')

@section('subject', $info['header'])

@section('content')

@if(empty($agent_admin))

<span style="font-size: 14px; margin-bottom: 25px; display: block;">
Dear <strong>{{ cn($ticket, 'creator_agent.name') }}</strong>,<br><br>
Your support request token <strong>#{{ $ticket->ticket_number }}</strong> @if(cn($ticket, 'problem_area.area', NULL)) <strong>{{ $ticket->problem_area->area }}</strong> @endif @if(cn($ticket, 'child_problem_area.area', NULL)) - <strong>{{ $ticket->child_problem_area->area }}</strong> @endif has been fixed and closed. For any further query please! mention this token ID: <strong>#{{ $ticket->ticket_number }}</strong>.
</span>

<center style="min-width:532px;width:100%"><table class="button success float-center" style="Margin:0 0 16px 0;border-collapse:collapse;border-spacing:0;float:none;margin:0 0 16px 0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:center;vertical-align:top;width:auto"><tbody><tr style="padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top"><td style="-moz-hyphens:auto;-webkit-hyphens:auto;Margin:0;border-collapse:collapse!important;color:#0a0a0a;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:400;hyphens:auto;line-height:1.3;margin:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;word-wrap:break-word"><table style="border-collapse:collapse;border-spacing:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;width:100%"><tbody><tr style="padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top"><td style="-moz-hyphens:auto;-webkit-hyphens:auto;Margin:0;background:#2e58a6;border:0 solid #2e58a6;border-collapse:collapse!important;color:#fefefe;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:400;hyphens:auto;line-height:1.3;margin:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;word-wrap:break-word"><a align="center" href="https://samsglobal.co.uk/agent/token-details/{{ $ticket->id }}" style="border:0 solid #2e58a6;border-radius:3px;color:#fefefe;display:inline-block;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:700;line-height:1.3;padding:8px 16px 8px 16px;text-align:left;text-decoration:none">View Token Details</a></td></tr></tbody></table></td></tr></tbody></table></center>

<span style="font-size: 14px; margin-top: 25px; display: block;">
If clicking on the link does not work just copy and paste the following address into your browser: <a href="https://samsglobal.co.uk/agent/token-details/{{ $ticket->id }}" target="_blank">https://samsglobal.co.uk/agent/token-details{{ $ticket->id }}</a>
</span>

@else

	<span style="font-size: 14px; margin-bottom: 25px; display: block;">
	Dear <strong>{{ $agent_admin->name }}</strong>,<br><br>
	A support request token <strong>#{{ $ticket->ticket_number }}</strong> "<strong>{{ $ticket->problem_area->area }} - {{ $ticket->child_problem_area->area }}</strong>" created by <strong>@if($ticket->creator_agent){{ cn($ticket, 'creator_agent.name') }}@endif @if($ticket->creator_franchise){{ cn($ticket, 'creator_franchise.name') }}@endif</strong>  has been fixed and closed. For any further query please! mention this token ID: <strong>#{{ $ticket->ticket_number }}</strong>.
	</span>

	<center style="min-width:532px;width:100%"><table class="button success float-center" style="Margin:0 0 16px 0;border-collapse:collapse;border-spacing:0;float:none;margin:0 0 16px 0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:center;vertical-align:top;width:auto"><tbody><tr style="padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top"><td style="-moz-hyphens:auto;-webkit-hyphens:auto;Margin:0;border-collapse:collapse!important;color:#0a0a0a;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:400;hyphens:auto;line-height:1.3;margin:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;word-wrap:break-word"><table style="border-collapse:collapse;border-spacing:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;width:100%"><tbody><tr style="padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top"><td style="-moz-hyphens:auto;-webkit-hyphens:auto;Margin:0;background:#2e58a6;border:0 solid #2e58a6;border-collapse:collapse!important;color:#fefefe;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:400;hyphens:auto;line-height:1.3;margin:0;padding-bottom:0;padding-left:0;padding-right:0;padding-top:0;text-align:left;vertical-align:top;word-wrap:break-word"><a align="center" href="https://samsglobal.co.uk/agent/token-details/{{ $ticket->id }}" style="border:0 solid #2e58a6;border-radius:3px;color:#fefefe;display:inline-block;font-family:Helvetica,Arial,sans-serif;font-size:16px;font-weight:700;line-height:1.3;padding:8px 16px 8px 16px;text-align:left;text-decoration:none">View Token Details</a></td></tr></tbody></table></td></tr></tbody></table></center>

	<span style="font-size: 14px; margin-top: 25px; display: block;">
	If clicking on the link does not work just copy and paste the following address into your browser: <a href="https://samsglobal.co.uk/agent/token-details/{{ $ticket->id }}" target="_blank">https://samsglobal.co.uk/agent/token-details/{{ $ticket->id }}</a>
	</span>

@endif

@endsection