<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Name:</div>
        <div class="tbl-cell">{{ $visa_type->name }}</div>
    </div>

    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Destination Country:</div>
        <div class="tbl-cell">{{ @$visa_type->country->name }}</div>
    </div>

    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($visa_type->status == 1)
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
            {{ $visa_type->added_by_data->name }}
        </center>
    </div>
    <div class="col-lg-4">
        @if($visa_type->status_by_data)
            <center>
                <strong>Last Approval:</strong>
                {{ $visa_type->status_by_data->name }}
            </center>
        @endif
    </div>
    <div class="col-lg-4">
        @if($visa_type->updated_by_data)
            <center>
                <strong>Last Update:</strong>
                {{ $visa_type->updated_by_data->name }}
            </center>
        @endif
    </div>
</div>