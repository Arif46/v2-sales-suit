<div class="tbl">
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Name:</div>
        <div class="tbl-cell">{{ $university_group->name }}</div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Country:</div>
        <div class="tbl-cell">{{ $university_group->country->name }}</div>
    </div>
    <div class="tbl-row list">
        <div class="tbl-cell tbl-cell-lbl">Universities:</div>
        <div class="tbl-cell">
            <ul>
                @foreach($universities as $row)
                <li>{{ $row->name }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Logo:</div>
        <div class="tbl-cell">
            @if(file_exists( public_path().'/uploads/uni_groups_image/logo/'.$university_group->logo) && $university_group->logo != null)
              <img src="{{ asset('uploads/uni_groups_image/logo')}}/{{$university_group->logo}}" height="40" width="40" class="img-responsive mr-2">
            @else
              <img src="{{ asset('assets/img/placeholder.png')}}" height="40" width="40" class="img-responsive mr-2">
            @endif
        </div>
    </div>
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Cover:</div>
        <div class="tbl-cell">
            @if(file_exists( public_path().'/uploads/uni_groups_image/cover/'.$university_group->cover) && $university_group->cover != null)
              <img src="{{ asset('uploads/uni_groups_image/cover')}}/{{$university_group->cover}}" height="40" width="40" class="img-responsive mr-2">
            @else
              <img src="{{ asset('assets/img/placeholder.png')}}" height="40" width="40" class="img-responsive mr-2">
            @endif
        </div>
    </div>
    <!-- <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Added by:</div>
        <div class="tbl-cell">{{ $university_group->added_by->name }} ({{ $university_group->added_by_type }})</div>
    </div>
    @if($university_group->updated_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Last Updated by:</div>
        <div class="tbl-cell">{{ $university_group->updated_by->name }} ({{ $university_group->updated_by_type }})</div>
    </div>
    @endif -->
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Status:</div>
        <div class="tbl-cell">
            @if($university_group->status == 1)
            {{ 'Approved' }}
            @else
            {{ 'Pending' }}
            @endif
        </div>
    </div>
    @if($university_group->status_by)
    <div class="tbl-row">
        <div class="tbl-cell tbl-cell-lbl">Approval Updated by:</div>
        <div class="tbl-cell">{{ $university_group->status_by->name }}</div>
    </div>
    @endif
</div>
@foreach($requirements as $university)
<section class="card card-blue mt-3">
    <header class="card-header">
        {{$university->name}}
    </header>
    <div class="card-block">
        <div class="row">
            <div class="col-lg-8">
                <h6>Requirements</h6>
                <div class="tbl">
                    @if(!empty($university->acc_req_module))
                        @foreach($university->acc_req_module as $row)
                        <div class="tbl-row">
                            <div class="tbl-cell tbl-cell-lbl">{{$row->level_data->name}}:</div>
                            <div class="tbl-cell">
                                {{$row->value}}{{$row->unit}}
                            </div>
                        </div>
                        @endforeach
                    @endif
                    @if(!empty($university->lang_req_module))
                        @foreach($university->lang_req_module as $row)
                        <div class="tbl-row list">
                            <div class="tbl-cell tbl-cell-lbl">{{ $row->level_data->short_name?$row->level_data->short_name:$row->level_data->name }}:</div>
                            <div class="tbl-cell">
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
                            </div>
                        </div>
                        @endforeach
                    @endif
                    @if(!empty($university->exp_req_module))
                        @foreach($university->exp_req_module as $row)
                            <div class="tbl-row">
                                <div class="tbl-cell tbl-cell-lbl">Work Experience:</div>
                                <div class="tbl-cell">
                                    {{ floor($row->month/12).' Year(s)' }} @if($row->month%12 != 0){{ ($row->month%12).' Month(s)' }}@endif
                                </div>
                            </div>
                        @endforeach
                    @endif
                    @if($university->entry_requirement == 0)
                    {{ 'No Requirements added yet.' }}
                    @endif
                </div>
            </div>
            <div class="col-lg-4">
                <h6>Apply Status</h6>
                <div class="tbl">
                    @foreach($levels as $level)
                    <div class="tbl-row">
                        <div class="tbl-cell tbl-cell-lbl">{{$level->name}}:</div>
                        <div class="tbl-cell">
                            @if($apply_mode->check_mode($university->id,$level->id)==1)
                                {{'Group'}}
                            @elseif($apply_mode->check_mode($university->id,$level->id)==2)
                                {{'Both'}}
                            @else
                                {{'Direct'}}
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endforeach