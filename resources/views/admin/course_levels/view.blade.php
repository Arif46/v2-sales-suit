<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Name:</div>
        <div class="tbl-cell">{{ $course_level->name }}</div>
    </div>
    @if($course_level->short_name != null)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Short Name:</div>
        <div class="tbl-cell">{{ $course_level->short_name }}</div>
    </div>
    @endif


    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($course_level->status == 1)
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
            {{ $course_level->added_by->name }} ({{ $course_level->added_by_type }})
        </center>
    </div>
    <div class="col-lg-4">
        @if($course_level->status_by)
            <center>
                <strong>Last Approval:</strong>
                {{ $course_level->status_by->name }}
            </center>
        @endif
    </div>
    <div class="col-lg-4">
        @if($course_level->updated_by)
            <center>
                <strong>Last Update:</strong>
                {{ $course_level->updated_by->name }} ({{ $course_level->updated_by_type }})
            </center>
        @endif
    </div>
</div>