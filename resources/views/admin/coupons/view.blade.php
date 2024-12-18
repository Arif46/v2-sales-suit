<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Code:</div>
        <div class="tbl-cell">{{ $coupon->code }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Discount:</div>
        <div class="tbl-cell">{{ $coupon->amount }}{{$coupon->percent?'%':''}}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Expire Date:</div>
        <div class="tbl-cell">{{ date('d-m-y', strtotime($coupon->expire)) }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Number Of Uses:</div>
        <div class="tbl-cell">{{ $coupon->max_uses?$coupon->max_uses:'Unlimited' }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Gross Amount:</div>
        <div class="tbl-cell">{{ $coupon->gross_amount }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Number of User:</div>
        <div class="tbl-cell">{{ $coupon->num_of_user }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Number of Email:</div>
        <div class="tbl-cell">{{ $coupon->num_of_email }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Number of Storage:</div>
        <div class="tbl-cell">{{ $coupon->num_of_storage }}</div>
    </div>
    <div class="tbl-row list" style="margin-top: 15px;">
        <div class="tbl-cell tbl-cell-lbl">Packages:</div>
        <div class="tbl-cell">
            <ul>
                @foreach($coupon->coupon_packages as $row)
                <li>{{$row->package->name}}</li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Type:</div>
        <div class="tbl-cell"><label class="label label-info">{{ $coupon->is_global?'Global':'Company wise' }}</label></div>
    </div>
    @if($coupon->is_global == 0)
    <div class="tbl-row list" style="margin-top: 15px;">
        <div class="tbl-cell tbl-cell-lbl">Companies:</div>
        <div class="tbl-cell">
            <ul>
                @foreach($coupon->coupon_company as $row)
                <li>{{$row->company->name}}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($coupon->status == 1)
            {{ 'Approved' }}
            @else
            {{ 'Pending' }}
            @endif
        </div>
    </div>
</div>
<div class="row view_footer">
    <div class="col-lg-4">
        <center>
            <strong>Added by:</strong>
            {{ $coupon->added_by_data->name }}
        </center>
    </div>
    <div class="col-lg-4">
        @if($coupon->status_by)
            <center>
                <strong>Last Approval:</strong>
                {{ $coupon->status_by_data->name }}
            </center>
        @endif
    </div>
    <div class="col-lg-4">
        @if($coupon->updated_by)
            <center>
                <strong>Last Update:</strong>
                {{ $coupon->updated_by_data->name }}
            </center>
        @endif
    </div>
</div>