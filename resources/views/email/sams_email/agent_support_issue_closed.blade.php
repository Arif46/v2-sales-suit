@extends('email.sams_email.foundation_v2')

@section('main')

@if(empty($agent_admin))
<!--[if mso | IE]></td></tr></table></td></tr><tr><td class="" width="600px" ><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:558px;" width="558" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
    
      
<div style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:558px;">

<table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;background-color:#ffffff;width:100%;">
  <tbody>
    <tr>
      <td style="border-top:1px solid #e9f0f3;direction:ltr;font-size:0px;padding:20px 0;text-align:center;">
        <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:558px;" ><![endif]-->
    
<div class="mj-column-per-100 mj-outlook-group-fix" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">

<table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
<tbody>
  
      <tr>
        <td align="left" style="font-size:0px;padding:0;word-break:break-word;">
          
<div style="font-family:Helvetica,Arial,sans-serif;font-size:13px;line-height:1.4;text-align:left;color:#333e49;">Dear {{ cn($ticket, 'creator_agent.name') }}, <br><br> Your support request token <strong>#{{ $ticket->ticket_number }} "@if(cn($ticket, 'problem_area.area', NULL)) {{ $ticket->problem_area->area }} @endif @if(cn($ticket, 'child_problem_area.area', NULL)) - {{ $ticket->child_problem_area->area }} @endif"</strong> has been fixed and closed. For any further query please mention this token ID: <strong>#{{ $ticket->ticket_number }}</strong>.</div>

        </td>
      </tr>
    
</tbody>
</table>

</div>

  <!--[if mso | IE]></td></tr></table><![endif]-->
      </td>
    </tr>
  </tbody>
</table>

</div>


<!--[if mso | IE]></td></tr></table></td></tr><tr><td class="" width="600px" ><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:558px;" width="558" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->


<div style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:558px;">

<table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;background-color:#ffffff;width:100%;">
  <tbody>
    <tr>
      <td style="direction:ltr;font-size:0px;padding:20px 0;text-align:center;">
        <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:558px;" ><![endif]-->
    
<div class="mj-column-per-100 mj-outlook-group-fix" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">

<table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
<tbody>
  
      <tr>
        <td align="center" vertical-align="middle" style="font-size:0px;padding:10px 25px;word-break:break-word;">
          
<table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:separate;line-height:100%;">
<tr>
  <td align="center" bgcolor="#2e1153" role="presentation" style="border:none;border-radius:30px;cursor:auto;mso-padding-alt:10px 25px;background:#2e1153;" valign="middle">
    <a href="https://app.samscrm.co.uk/agent/token-details/{{ $ticket->id }}" style="display:inline-block;background:#2e1153;color:white;font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:16px;font-weight:600;line-height:120%;letter-spacing:.4px;margin:0;text-decoration:none;text-transform:none;padding:10px 25px;mso-padding-alt:0px;border-radius:30px;" target="_blank">
      View Token Details
    </a>
  </td>
</tr>
</table>

        </td>
      </tr>
    
</tbody>
</table>

</div>

  <!--[if mso | IE]></td></tr></table><![endif]-->
      </td>
    </tr>
  </tbody>
</table>

</div>


<!--[if mso | IE]></td></tr></table></td></tr><tr><td class="" width="600px" ><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:558px;" width="558" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->


<div style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:558px;">

<table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;background-color:#ffffff;width:100%;">
  <tbody>
    <tr>
      <td style="direction:ltr;font-size:0px;padding:20px 0;text-align:center;">
        <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:558px;" ><![endif]-->
    
<div class="mj-column-per-100 mj-outlook-group-fix" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">

<table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
<tbody>
  
      <tr>
        <td align="left" style="font-size:0px;padding:0;word-break:break-word;">
          
<div style="font-family:Helvetica,Arial,sans-serif;font-size:13px;line-height:1.4;text-align:left;color:#333e49;">If clicking on the link does not work just copy and paste the following address into your browser: <a href="https://app.samscrm.co.uk/agent/token-details/{{ $ticket->id }}" class="anchors" target="_blank" style="color: #2199e8; text-decoration: none;">https://app.samscrm.co.uk/agent/token-details{{ $ticket->id }}</a></div>

        </td>
      </tr>
    
</tbody>
</table>

</div>

  <!--[if mso | IE]></td></tr></table><![endif]-->
      </td>
    </tr>
  </tbody>
</table>

</div>
@else
<!--[if mso | IE]></td></tr></table></td></tr><tr><td class="" width="600px" ><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:558px;" width="558" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->
    
      
<div style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:558px;">

<table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;background-color:#ffffff;width:100%;">
  <tbody>
    <tr>
      <td style="border-top:1px solid #e9f0f3;direction:ltr;font-size:0px;padding:20px 0;text-align:center;">
        <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:558px;" ><![endif]-->
    
<div class="mj-column-per-100 mj-outlook-group-fix" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">

<table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
<tbody>
  
      <tr>
        <td align="left" style="font-size:0px;padding:0;word-break:break-word;">
          
<div style="font-family:Helvetica,Arial,sans-serif;font-size:13px;line-height:1.4;text-align:left;color:#333e49;">Dear {{ $agent_admin->name }}, <br><br> A support request token <strong>{{ $ticket->ticket_number }} "{{ $ticket->problem_area->area }} - {{ $ticket->child_problem_area->area }}"</strong> created by <strong>@if($ticket->creator_agent) {{ cn($ticket, 'creator_agent.name') }} @endif @if($ticket->creator_franchise) {{ cn($ticket, 'creator_franchise.name') }} @endif</strong>  has been fixed and closed. For any further query please! mention this token ID: <strong>#{{ $ticket->ticket_number }}</strong>.</div>

        </td>
      </tr>
    
</tbody>
</table>

</div>

  <!--[if mso | IE]></td></tr></table><![endif]-->
      </td>
    </tr>
  </tbody>
</table>

</div>


<!--[if mso | IE]></td></tr></table></td></tr><tr><td class="" width="600px" ><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:558px;" width="558" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->


<div style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:558px;">

<table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;background-color:#ffffff;width:100%;">
  <tbody>
    <tr>
      <td style="direction:ltr;font-size:0px;padding:20px 0;text-align:center;">
        <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:558px;" ><![endif]-->
    
<div class="mj-column-per-100 mj-outlook-group-fix" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">

<table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
<tbody>
  
      <tr>
        <td align="center" vertical-align="middle" style="font-size:0px;padding:10px 25px;word-break:break-word;">
          
<table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:separate;line-height:100%;">
<tr>
  <td align="center" bgcolor="#2e1153" role="presentation" style="border:none;border-radius:30px;cursor:auto;mso-padding-alt:10px 25px;background:#2e1153;" valign="middle">
    <a href="https://app.samscrm.co.uk/agent/token-details/{{ $ticket->id }}" style="display:inline-block;background:#2e1153;color:white;font-family:Ubuntu, Helvetica, Arial, sans-serif;font-size:16px;font-weight:600;line-height:120%;letter-spacing:.4px;margin:0;text-decoration:none;text-transform:none;padding:10px 25px;mso-padding-alt:0px;border-radius:30px;" target="_blank">
      View Token Details
    </a>
  </td>
</tr>
</table>

        </td>
      </tr>
    
</tbody>
</table>

</div>

  <!--[if mso | IE]></td></tr></table><![endif]-->
      </td>
    </tr>
  </tbody>
</table>

</div>


<!--[if mso | IE]></td></tr></table></td></tr><tr><td class="" width="600px" ><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:558px;" width="558" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->


<div style="background:#ffffff;background-color:#ffffff;margin:0px auto;max-width:558px;">

<table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff;background-color:#ffffff;width:100%;">
  <tbody>
    <tr>
      <td style="direction:ltr;font-size:0px;padding:20px 0;text-align:center;">
        <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:558px;" ><![endif]-->
    
<div class="mj-column-per-100 mj-outlook-group-fix" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">

<table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
<tbody>
  
      <tr>
        <td align="left" style="font-size:0px;padding:0;word-break:break-word;">
          
<div style="font-family:Helvetica,Arial,sans-serif;font-size:13px;line-height:1.4;text-align:left;color:#333e49;">If clicking on the link does not work just copy and paste the following address into your browser: <a href="https://app.samscrm.co.uk/agent/token-details/{{ $ticket->id }}" class="anchors" target="_blank" style="color: #2199e8; text-decoration: none;">https://app.samscrm.co.uk/agent/token-details/{{ $ticket->id }}</a></div>

        </td>
      </tr>
    
</tbody>
</table>

</div>

  <!--[if mso | IE]></td></tr></table><![endif]-->
      </td>
    </tr>
  </tbody>
</table>

</div>
@endif

@endsection