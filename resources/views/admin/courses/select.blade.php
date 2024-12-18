<fieldset class="form-group">
    <label for="university_id" class="form-label semibold">
        Choose University
        <span class="color-red">*</span>
    </label>
    <select id="university_id" name="university_id" class="form-control" required="">
        <option selected="" disabled="">Choose one..</option>
        @foreach($universities as $row)
        <option value="{{$row->id}}">{{$row->name}}</option>
        @endforeach
    </select>
</fieldset>
<script type="text/javascript">
    $('#university_id').on('change',function(){
        var university_id = $('#university_id option:selected').val();
        $('#course_level').hide('slow');
        $('#course_level').show('slow',function(){
            $('#course_level').load('course_level/'+university_id);
        });
    });
</script>