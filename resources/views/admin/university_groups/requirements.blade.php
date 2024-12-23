@foreach($universities as $key => $university)
<section class="card mb-3">
    <header class="card-header card-header-lg">
        {{$university->name}}
    </header>
    <div class="card-block">
        <input type="hidden" name="req_university_id[]" value="{{$university->id}}">
        @if(!empty($university->acc_req_module))
            @foreach($university->acc_req_module as $row)
            <fieldset class="form-group">
                <input type="hidden" name="acc_row_id[{{$key}}][]" value="{{$row->id}}">
                <div class="input-group">
                    <div class="input-group-addon">
                        {{$row->level_data->name}}
                    </div>
                    <input type="number" class="form-control" min="0" step=".1" name="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->level_data->name)) }}[{{$key}}]" value="{{$row->value}}">
                    <div class="input-group-addon">
                        <select class="select_unit" name="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->level_data->name)).'_unit' }}[{{$key}}]">
                            <option value="gpa" @if($row->unit == 'gpa'){{ 'selected' }}@endif>GPA</option>
                            <option value="percent" @if($row->unit == 'percent'){{ 'selected' }}@endif>%</option>
                        </select>
                    </div>
                </div>
            </fieldset>
            @endforeach
        @endif

        @if(!empty($university->lang_req_module))
            @foreach($university->lang_req_module as $row)
            <fieldset class="form-group">
                <input type="hidden" name="lang_row_id[{{$key}}][]" value="{{$row->id}}">
                <label class="form-label semibold">
                    {{$row->level_data->short_name}} Score
                </label>
                <div class="input-group">
                    <div class="input-group-addon">
                        Overall
                    </div>
                    <input type="number" class="form-control" step=".1" min="0" name="overall[{{$key}}][]" value="{{ $row->overall }}">
                </div>
                @if($row->individual != '[]')
                    @foreach(json_decode($row->individual,true) as $sec)
                        <div class="input-group">
                            <div class="input-group-addon">
                                {{ ucfirst($sec['name']) }}
                            </div>
                            <input type="number" class="form-control" min="0" step=".1" name="{{ $sec['name'] }}[{{$key}}][]" value="{{ $sec['value'] }}">
                        </div>
                    @endforeach
                @endif
            </fieldset>
            @endforeach
        @endif

        @if(!empty($university->exp_req_module))
            @foreach($university->exp_req_module as $row)
            <input type="hidden" name="exp_row_id[{{$key}}]" value="{{$row->id}}">
            <fieldset class="form-group">
                <label class="form-label semibold">
                    Work Experience
                </label>
                <div class="input-group">
                    <div class="input-group-addon">
                        Year
                    </div>
                    <input type="number" class="form-control" min="0" name="year[{{$key}}]" value="{{ floor($row->month/12) }}">
                </div>
                <div class="input-group">
                    <div class="input-group-addon">
                        Month
                    </div>
                    <input type="number" class="form-control" min="0" max="12" name="month[{{$key}}]" value="{{ floor($row->month % 12) }}">
                </div>
            </fieldset>
            @endforeach
        @endif

        @if($university->entry_requirement == 0)
        {{ 'No Requirements added yet.' }}
        @endif
    </div>
</section>
@endforeach