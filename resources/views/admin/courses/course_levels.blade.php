<fieldset class="form-group">
    <label for="level_id" class="form-label semibold">
        Choose Level
        <span class="color-red">*</span>
    </label>
    <select id="level_id" name="level_id" class="form-control" required="">
        <option selected="" disabled="">Choose one..</option>
        @foreach($course_levels as $row)
        <option value="{{$row->id}}">
            {{$row->name}}
            @if($apply_mode->check_mode($university_id,$row->id)==1)
                {{'(Group)'}}
            @elseif($apply_mode->check_mode($university_id,$row->id)==2)
                {{'(Both)'}}
            @else
                {{'(Direct)'}}
            @endif
        </option>
        @endforeach
    </select>
</fieldset>