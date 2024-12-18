<fieldset class="form-group">
    <label class="form-label semibold" for="universities">
        Choose Universities
        <span class="color-red">*</span>
    </label>
    <select multiple class="form-control select2 required" name="universities[]" id="universities">
        @foreach ($universities as $row)
            <option value="{{ $row->id }}">{{ $row->name }}</option>
        @endforeach
    </select>
</fieldset>
<script type="text/javascript">
    $(document).ready(function(){
        $('.select2').select2();
    });
</script>
{{-- <script type="text/javascript">
    $('#universities').on('change', function(){
        var uni_ids = $(this).val();
        $('#level').load('university_level/'+uni_ids);
        $('#result').load('university_req/'+uni_ids);
    });
</script> --}}