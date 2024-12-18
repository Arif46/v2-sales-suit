<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Name:</div>
        <div class="tbl-cell">{{ $level->name }}</div>
    </div>
    @if($level->short_name != null)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Short Name:</div>
        <div class="tbl-cell">{{ $level->short_name }}</div>
    </div>
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Added by:</div>
        <div class="tbl-cell">{{ $level->added_by->name }} ({{ $level->added_by_type }})</div>
    </div>
    @if($level->updated_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Last Updated by:</div>
        <div class="tbl-cell">{{ $level->updated_by->name }} ({{ $level->updated_by_type }})</div>
    </div>
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($level->status == 1)
            {{ 'Approved' }}
            @else
            {{ 'Pending' }}
            @endif
        </div>
    </div>
    @if($level->status_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Approval Updated by:</div>
        <div class="tbl-cell">{{ $level->status_by->name }}</div>
    </div>
    @endif
</div>