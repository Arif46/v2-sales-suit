<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Name:</div>
        <div class="tbl-cell">{{ $role->name }}</div>
    </div>
    {{-- <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">User Type:</div>
        <div class="tbl-cell">{{ $role->applyuser_type?$role->applyuser_type->user_type_name($role->applyuser_type->user_type):'' }}</div>
    </div> --}}
    <div class="tbl-row list">
        <div class="tbl-cell tbl-cell-lbl">Permissions:</div>
        <div class="tbl-cell">
            <ul>
                @foreach($data as $key=>$row)
                @if(count($row['childs']) > 0)
                    <li>{{ $row['parent']->title }}</li>
                    <ul>
                        @foreach($row['childs'] as $child)
                        <li>{{$child->title}}</li>
                        @endforeach
                    </ul>
                @else
                <li>{{ $row['parent']->title }}</li>
                @endif
                @endforeach
            </ul>
        </div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Created at:</div>
        <div class="tbl-cell">
            {{date('F j, y h:i a', strtotime($role->created_at))}}
        </div>
    </div>
</div>