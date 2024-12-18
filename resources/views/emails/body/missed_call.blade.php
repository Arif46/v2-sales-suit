<div style="width: 100%;padding: 5px 0px;background-color: #9E9E9E;font-size: 14px;text-align: center;margin-bottom: 3px;">Please contact us as soon as possible</div>
<div style="width: 100%;margin: 0px auto; background: #f7f7f7; padding: 5px 0;">
    <p style="margin: 5px auto 0px;">Date: {{@$date}}</p>
    <p style="margin: 10px auto;">Dear {{@$name}},</p>
    <p style="margin: 5px auto 0px;">We are contacting you from {{@$office}}. We tried to contact you regarding your application, unfortunately we found your mobile switched off / Busy.</p>

    <p style="margin: 5px auto 0px;">We should be thankful if you please contact us as soon as possible, otherwise your application will be on hold due to outstanding information or documents.</p>
    <div style="width: 99%;padding: 3px;background-color: #F2F2F2;margin-top: 7px;font-size: 14px; border:1px solid #ccc;">
        Our Telephone number : {{@$contact_phone}}
    </div>
    <div style="width: 99%;padding: 3px;background-color: #F2F2F2;margin-top: 3px;font-size: 14px; border:1px solid #ccc;">
        Your file no : {{@$query_no}}
    </div>
    <div style="width: 99%;padding: 3px;background-color: #F2F2F2;margin-top: 3px;font-size: 14px; border:1px solid #ccc;">
        <p style="margin: 5px auto 0px;">Please contact us between {{@$contact_working_hour['start']}} – {{@$contact_working_hour['end']}} (GMT @if($contact_timezone != 0){{@$contact_timezone}}@endif), except @foreach($contact_holiday as $i => $row)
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
    </div>
    <p style="margin: 10px auto;">Please do not hesitate to contact us, if you are confused about this email.</p>
    <p style="margin: 5px auto 0px;">With thanks,</p>
    <p style="margin: 5px auto 0px;">IECC Admission Team</p>
</div>