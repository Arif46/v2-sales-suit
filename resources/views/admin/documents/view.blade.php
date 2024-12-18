<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">List title:</div>
        <div class="tbl-cell">{{ $document->name }}</div>
    </div>
    @if($document->short_name != null)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Short Name:</div>
        <div class="tbl-cell">{{ $document->short_name }}</div>
    </div>
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Level</div>
        <div class="tbl-cell">{{ $document->level->name }} ({{ $document->level->short_name }})</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Country:</div>
        <div class="tbl-cell">{{ $document->country->name }} ({{ $document->country->iso_3166_3 }})</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Added by:</div>
        <div class="tbl-cell">{{ $document->added_by->name }} ({{ $document->added_by_type }})</div>
    </div>
    @if($document->updated_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Last Updated by:</div>
        <div class="tbl-cell">{{ $document->updated_by->name }} ({{ $document->updated_by_type }})</div>
    </div>
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($document->status == 1)
            {{ 'Approved' }}
            @else
            {{ 'Pending' }}
            @endif
        </div>
    </div>
    @if($document->status_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Approval Updated by:</div>
        <div class="tbl-cell">{{ $document->status_by->name }}</div>
    </div>
    @endif
    <div class="tbl-row list">
        <div class="tbl-cell tbl-cell-lbl">Document list:</div>
        <div class="tbl-cell">
            <ul>
                @foreach(json_decode($document->document_list,true) as $row)
                <li>{{ $row['title'] }} ({{ $row['code'] }})</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
