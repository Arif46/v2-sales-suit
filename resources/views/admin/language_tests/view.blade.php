<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Type:</div>
        <div class="tbl-cell">
            @if($language_test->type == 1)
            {{ 'English' }}
            @else
            {{ 'Others' }}
            @endif
        </div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Name:</div>
        <div class="tbl-cell">{{ $language_test->name }}</div>
    </div>
    @if($language_test->short_name != null)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Short Name:</div>
        <div class="tbl-cell">{{ $language_test->short_name }}</div>
    </div>
    @endif
    @if($language_test->parent_data)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Parent:</div>
        <div class="tbl-cell">{{ $parent }}</div>
    </div>
    @else
        @if(count($parent) > 0)
        <div class="tbl-row list">
            <div class="tbl-cell tbl-cell-lbl">Sections:</div>
            <div class="tbl-cell">
                <ul>
                    @foreach($parent as $row)
                    <li>{{ $row['name'] }} {{ $row['short_name']?'('.$row['short_name'].')':'' }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Added by:</div>
        <div class="tbl-cell">{{ $language_test->added_by->name }} ({{ $language_test->added_by_type }})</div>
    </div>
    @if($language_test->updated_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Last Updated by:</div>
        <div class="tbl-cell">{{ $language_test->updated_by->name }} ({{ $language_test->updated_by_type }})</div>
    </div>
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($language_test->status == 1)
            {{ 'Approved' }}
            @else
            {{ 'Pending' }}
            @endif
        </div>
    </div>
    @if($language_test->status_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Approval Updated by:</div>
        <div class="tbl-cell">{{ $language_test->status_by->name }} ({{ $language_test->status_by_type }})</div>
    </div>
    @endif
</div>