<div style="margin: 0px auto;width: 70%;">
    <div style="width: 100%;padding: 7px 0px;background-color: #C00000;font-size: 18px;color: #ffffff;text-align: center;margin-bottom: 3px;">International Education Counselling </div>
    {!! $body !!}
    <div style="width: 100%;padding: 7px 0px;background-color: #F2F2F2;text-align: center;margin-top: 3px;font-size: 13px; border:1px solid #ccc;">
        <p style="margin: 5px auto 0px;font-size: 14px;">@if($office['address'] != ''){{@$contact_address}}@endif</p>

        @php
            $working_hour = json_decode(@$office['working_hour'],true);
        @endphp

        <p style="margin: 5px auto 0px;color: #e43131;margin-bottom: 15px;">We are open between {{@$working_hour['start']}} – {{@$working_hour['end']}} (GMT @if(@$office['timezone'] != 0){{@$office['timezone']}}@endif), except - @foreach(json_decode($office['holiday'],true) as $i => $row)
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

            @if($i < sizeof(@json_decode($office['holiday']))-1)
                {{ ',' }}
            @endif
        @endforeach</p>

        @php
            $contact_details = json_decode(@$office['contact_details'],true);
        @endphp

        <p style="margin: 5px auto 0px;">@if($contact_details['phone_code'] != '')Telephone: {{@$contact_details['phone_code'].@$contact_details['phone']}}@endif ; @if($contact_details['mob_code'] != '')Mobile: {{@$contact_details['mob_code'].@$contact_details['mobile']}}@endif</p>

        <p style="margin: 5px auto 0px;">@if(@$office['email'] != '')E-mail:  {{@$office['email']}} ;@endif @if($contact_details['website'] != '')Website: {{@$contact_details['website']}}@endif</p>

        <p style="margin: 5px auto 0px;">@if($contact_details['facebook'] != '')Facebook:  {{@$contact_details['facebook']}}@endif @if($contact_details['twitter'] != '')Twitter: {{@$contact_details['twitter']}}@endif</p>
    </div>
</div>