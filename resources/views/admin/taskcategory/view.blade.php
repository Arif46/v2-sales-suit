<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Name:</div>
        <div class="tbl-cell">{{ $taskcategory->name }}</div>
    </div>

    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Task Time:</div>
        <div class="tbl-cell">{{ $taskcategory->tasktime }}</div>
    </div>


    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($taskcategory->status == 1)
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
            {{ $taskcategory->added_by_data->name }}
        </center>


    </div>
    <div class="col-lg-4">
        @if($taskcategory->status_by_data)
            <center>
                <strong>Last Approval:</strong>
                {{ $taskcategory->status_by_data->name }}
            </center>
        @endif
    </div>
    <div class="col-lg-4">
        @if($taskcategory->updated_by_data)
            <center>
                <strong>Last Update:</strong>
                {{ $taskcategory->updated_by_data->name }}
            </center>
        @endif
    </div>
</div>