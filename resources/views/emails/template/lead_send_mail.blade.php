<div style="margin: 0px auto;width: 70%;">
    <div style="width: 100%;padding: 7px 0px;background-color: #C00000;font-size: 18px;color: #ffffff;text-align: center;margin-bottom: 3px;">International Education Counselling Centre</div>
    @include('emails.body.'.$body)
    <div style="width: 100%;padding: 7px 0px;background-color: #F2F2F2;text-align: center;margin-top: 3px;font-size: 13px; border:1px solid #ccc;">
        <p style="margin: 5px auto 0px;font-size: 14px;">@if($contact_address != ''){{@$contact_address}}@endif</p>

        <p style="margin: 5px auto 0px;color: #e43131;margin-bottom: 15px;">We are open between {{@$contact_working_hour['start']}} – {{@$contact_working_hour['end']}} (GMT @if($contact_timezone != 0){{@$contact_timezone}}@endif), except - @foreach($contact_holiday as $i => $row)
            @if($row == 'Sat')
            {{'Saturday'}}
            @elseif($row == 'Sun')
            {{'Sunday'}}
            @elseif($row == 'Mon')
            {{'Monday'}}
            @elseif($row == 'Tue')
            {{'Tuesday'}}
            @elseif($row == 'Wed')
            {{'Wednesday'}}
            @elseif($row == 'Thu')
            {{'Thursday'}}
            @elseif($row == 'Fri')
            {{'Friday'}}
            @endif

            @if($i < sizeof($contact_holiday)-1)
                {{ ',' }}
            @endif
        @endforeach</p>

        <p style="margin: 5px auto 0px;">@if($contact_phone != '')Telephone: {{@$contact_phone}} ;@endif  @if($contact_mobile != '')Mobile: {{@$contact_mobile}} ;@endif</p>

        <p style="margin: 5px auto 0px;">@if($contact_email != '')E-mail:  {{@$contact_email}} ;@endif @if($contact_website != '')Website: {{@$contact_website}};@endif</p>

        <p style="margin: 5px auto 0px;">@if($contact_facebook != '')Facebook : {{@$contact_facebook}} ;@endif @if($contact_twitter != '')Twitter: {{@$contact_twitter}};@endif</p>
    </div>
</div>