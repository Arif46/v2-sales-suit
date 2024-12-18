<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Name:</div>
        <div class="tbl-cell">{{ $course->name }}</div>
    </div>
    @if($course->short_name != null)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Short Name:</div>
        <div class="tbl-cell">{{ $course->short_name }}</div>
    </div>
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Course Group</div>
        <div class="tbl-cell">{{ $course->course_group->name }} ({{ $course->course_group->short_name }})</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">University:</div>
        <div class="tbl-cell">{{ $course->university->name }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Course Level:</div>
        <div class="tbl-cell">{{ $course->level_data->name }}
            @if($apply_mode->check_mode($course->university_id,$course->level_id)==1)
                {{'(Group)'}}
            @elseif($apply_mode->check_mode($course->university_id,$course->level_id)==2)
                {{'(Both)'}}
            @else
                {{'(Direct)'}}
            @endif
        </div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Country:</div>
        <div class="tbl-cell">{{ $course->country->name }} ({{ $course->country->iso_3166_3 }})</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Added by:</div>
        <div class="tbl-cell">{{ $course->added_by->name }} ({{ $course->added_by_type }})</div>
    </div>
    @if($course->updated_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Last Updated by:</div>
        <div class="tbl-cell">{{ $course->updated_by->name }} ({{ $course->updated_by_type }})</div>
    </div>
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($course->status == 1)
            {{ 'Approved' }}
            @else
            {{ 'Pending' }}
            @endif
        </div>
    </div>
    @if($course->status_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Approval Updated by:</div>
        <div class="tbl-cell">{{ $course->status_by->name }}</div>
    </div>
    @endif

    @if($course->entry_requirement == 0)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Entry Requirement:</div>
        <div class="tbl-cell">N/A</div>
    </div>
    @else
    <div class="tbl-row list">
        <div class="tbl-cell tbl-cell-lbl">Entry Requirement:</div>
        <div class="tbl-cell">
            <ul>
                @foreach($acc_req as $row)
                <li>{{ $row->level_data->name }} - {{ $row->value }} @if($row->unit == 'gpa'){{ 'GPA' }}@else{{ '%' }}@endif</li>
                @endforeach
                @foreach($lang_req as $row)
                <li>{{ $row->level_data->short_name?$row->level_data->short_name:$row->level_data->name }}
                    <ul>
                        @if($row->overall != null)
                        <li>Overall - {{ $row->overall }}</li>
                        @endif
                        @if($row->individual != '[]')
                            @foreach(json_decode($row->individual,true) as $value)
                                @if($value['value'] != null)
                                <li>{{ ucfirst($value['name']) }} - {{ $value['value'] }}</li>
                                @endif
                            @endforeach
                        @endif
                    </ul>
                </li>
                @endforeach
                @if($exp_req)
                    <li>Work Experience - {{ floor($exp_req->month/12).' Year(s)' }} @if($exp_req->month%12 != 0){{ ($exp_req->month%12).' Month(s)' }}@endif</li>
                @endif
            </ul>
        </div>
    </div>
    @endif
</div>