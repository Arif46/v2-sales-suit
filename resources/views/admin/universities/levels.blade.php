@foreach($levels as $row)
<fieldset class="form-group">
    <div class="input-group">
        <div class="input-group-addon">
            {{$row->name}}
        </div>
        <input type="number" class="form-control" min="0" step=".1" name="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->name)) }}">
        <div class="input-group-addon">
            <select class="select_unit" name="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($row->name)).'_unit' }}">
                <option value="gpa">GPA</option>
                <option value="percent">%</option>
            </select>
        </div>
    </div>
</fieldset>
@endforeach