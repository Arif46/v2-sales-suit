<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Name:</div>
        <div class="tbl-cell">{{ $package->name }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Number of Office:</div>
        <div class="tbl-cell">{{ $package->num_of_office }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Number of User:</div>
        <div class="tbl-cell">{{ $package->num_of_user }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Number Of Leads:</div>
        <div class="tbl-cell">{{ $package->num_of_leads }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Number Of Email:</div>
        <div class="tbl-cell">{{ $package->num_of_email ?? 0 }}</div>
    </div>
    <div class="tbl-row list" style="margin-top: 15px;">
        <div class="tbl-cell tbl-cell-lbl">Features:</div>
        <div class="tbl-cell">
            <ul>
                @foreach($package->package_permissions as $row)
                <li>{{$row->permission->title?$row->permission->title:$row->permission->name}}</li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($package->status == 1)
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
            {{ $package->added_by_data->name }}
        </center>
    </div>
    <div class="col-lg-4">
        @if($package->status_by)
            <center>
                <strong>Last Approval:</strong>
                {{ $package->status_by_data->name }}
            </center>
        @endif
    </div>
    <div class="col-lg-4">
        @if($package->updated_by)
            <center>
                <strong>Last Update:</strong>
                {{ $package->updated_by_data->name }}
            </center>
        @endif
    </div>
</div>