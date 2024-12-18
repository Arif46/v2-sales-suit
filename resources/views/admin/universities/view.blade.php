<div class="cover-logo">
    <div>
        <img src="{{ asset('/uploads/universities_image/cover') }}/{{$university->cover}}" height="200" width="100%" class="img-responsive cover">
    </div>
    <div>
        <center>
            <img src="{{ asset('/uploads/universities_image/logo') }}/{{$university->logo}}" class="img-responsive logo">
        </center>
    </div>
</div>
<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Institution Name:</div>
        <div class="tbl-cell">{{ $university->name }}</div>
    </div> 
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Description:</div>
        <div class="tbl-cell">{{ $university->description }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Destination Country:</div>
        <div class="tbl-cell">{{ $university->country->name }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Address:</div>
        <div class="tbl-cell">{{ $university->address }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Primary Email:</div>
        <div class="tbl-cell">{{ $university->email }}</div>
    </div>
    @if($university->contact_details != null)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Contact Details:</div>
        <div class="tbl-cell">{{ $university->contact_details }}</div>
    </div>
    @endif
    @if($university->web_address != null)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Web Address:</div>
        <div class="tbl-cell">{{ $university->web_address }}</div>
    </div>
    @endif
    @if($university->facebook != null)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Facebook:</div>
        <div class="tbl-cell">{{ $university->facebook }}</div>
    </div>
    @endif
    @if($university->twitter != null)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Twitter:</div>
        <div class="tbl-cell">{{ $university->twitter }}</div>
    </div>
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Added by:</div>
        <div class="tbl-cell">{{ $university->added_by->name }} ({{ $university->added_by_type }})</div>
    </div>
    @if($university->updated_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Last Updated by:</div>
        <div class="tbl-cell">{{ $university->updated_by->name }} ({{ $university->updated_by_type }})</div>
    </div>
    @endif
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($university->status == 1)
            {{ 'Approved' }}
            @else
            {{ 'Pending' }}
            @endif
        </div>
    </div>
    @if($university->status_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Approval Updated by:</div>
        <div class="tbl-cell">{{ $university->status_by->name }} ({{ $university->status_by_type }})</div>
    </div>
    @endif

    @if($university->entry_requirement == 0)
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
<style type="text/css">
    .logo{
        position: relative;
        height: 80px;
        margin: 0px auto;
        background: #fff;
        border-radius: 50%;
        border: 3px solid #d8e2e7;
        top: -40px;
        box-shadow: 0px 10px 5px #c6c6c6;
    }
    .cover{
        border-radius: 5px;
    }
</style>