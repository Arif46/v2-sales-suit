@foreach($universities as $key=>$university)
<section class="card mb-3">
    <header class="card-header card-header-lg">
        {{$university->name}}
    </header>
    <div class="card-block">
        <input type="hidden" name="level_university_id[]" value="{{$university->id}}">
        @foreach($levels as $level)
        <fieldset class="form-group">
            <label class="form-label semibold" for="name">
                {{$level->name}}
            </label>
            <div class="btn-group" data-toggle="buttons">
                <label class="btn active">
                    <input type="radio" name="{{ 'level_'.\Illuminate\Support\Str::replace(' ','_',strtolower($level->name)) }}[{{$key}}]" autocomplete="off" value="0" checked="">Direct
                </label>
                <label class="btn">
                    <input type="radio" name="{{ 'level_'.\Illuminate\Support\Str::replace(' ','_',strtolower($level->name)) }}[{{$key}}]" autocomplete="off" value="1">Group
                </label>
                <label class="btn">
                    <input type="radio" name="{{ 'level_'.\Illuminate\Support\Str::replace(' ','_',strtolower($level->name)) }}[{{$key}}]" autocomplete="off" value="2">Both
                </label>
            </div>
        </fieldset>
        @endforeach
    </div>
</section>
@endforeach