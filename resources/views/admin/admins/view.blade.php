<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Name:</div>
        <div class="tbl-cell">{{ $admin->name }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Email:</div>
        <div class="tbl-cell">{{ $admin->email }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($admin->status == 1)
            {{ 'On' }}
            @else
            {{ 'Off' }}
            @endif
        </div>
    </div>
</div>