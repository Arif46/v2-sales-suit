<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">University Name:</div>
        <div class="tbl-cell">{{ $universitylist->name }}</div>
    </div>
    @if($universitylist->location != null)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Location:</div>
        <div class="tbl-cell">{{ $universitylist->location }}</div>
    </div>
    @endif

    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Country:</div>
        <div class="tbl-cell">{{ $universitylist->nationality->name }}</div>
    </div>

    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($universitylist->status == 1)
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
            {{ $universitylist->added_by->name }} ({{ $universitylist->added_by_type }})
        </center>
    </div>
    <div class="col-lg-4">
        @if($universitylist->status_by)
            <center>
                <strong>Last Approval:</strong>
                {{ $universitylist->status_by->name }}
            </center>
        @endif
    </div>
    <div class="col-lg-4">
        @if($universitylist->updated_by)
            <center>
                <strong>Last Update:</strong>
                {{ $universitylist->updated_by->name }} ({{ $universitylist->updated_by_type }})
            </center>
        @endif
    </div>
</div>