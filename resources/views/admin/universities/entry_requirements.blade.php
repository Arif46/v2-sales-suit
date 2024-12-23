@foreach($tests as $row)
<fieldset class="form-group">
    <label class="form-label semibold">
        {{$row->short_name}} Score
    </label>
    <div class="input-group">
        <div class="input-group-addon">
            Overall
        </div>
        <input type="number" class="form-control" step=".1" min="0" name="overall[]">
    </div>
    @foreach($sections as $sec)
        @if($sec->parent == $row->id)
            <div class="input-group">
                <div class="input-group-addon">
                    {{$sec->name}}
                </div>
                <input type="number" class="form-control" min="0" step=".1" name="{{ \Illuminate\Support\Str::replace(' ','_',strtolower($sec->name)) }}[]">
            </div>
        @endif
    @endforeach
</fieldset>
@endforeach