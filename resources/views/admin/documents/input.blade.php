<input type="hidden" name="check" value="{{ $check }}">
@if($check == 0)
<fieldset class="form-group doc">
    <label class="form-label semibold">
        Document list
        <span class="color-red">*</span>
    </label>
    <ul class="document_list">
        <li class="box">
           <span class="remove"><i class="fa fa-times"></i></span>
           <input type="text" class="form-control first" name="document_list[]" placeholder="Document title" required="">
           <input type="text" class="form-control" name="short_code[]" placeholder="Short Note" required="">
        </li>
        <span id="add_more_place"></span>
        <li>
           <span class="btn btn-inline btn-block btn-sm btn-success-outline add_more">
               Add more
           </span> 
        </li>
    </ul>
</fieldset>
@endif
@if($check == 1)
<input type="hidden" name="id" value="{{ $id }}">
<fieldset class="form-group doc">
    <label class="form-label semibold">
        Document list
        <span class="color-red">*</span>
    </label>
    <ul class="document_list">
        @foreach(json_decode($list,true) as $row)
        <li class="box">
           <span class="remove"><i class="fa fa-times"></i></span>
           <input type="text" class="form-control first" name="document_list[]" value="{{ $row['title'] }}" placeholder="Document title" required="">
           <input type="text" class="form-control" name="short_code[]" value="{{ $row['code'] }}" placeholder="Short Note" required="">
        </li>
        @endforeach
        <span id="add_more_place"></span>
        <li>
           <span class="btn btn-inline btn-block btn-sm btn-success-outline add_more">
               Add more
           </span> 
        </li>
    </ul>
</fieldset>
@endif
<script type="text/javascript">
        $('.add_more').on('click',function(e){
            e.preventDefault();
            $('#add_more_place').append(''
                +'<li class="box">'
                +'<span class="remove"><i class="fa fa-times"></i></span>'
                +'<input type="text" class="form-control first" name="document_list[]" placeholder="Document title" required="">'
                +'<input type="text" class="form-control" name="short_code[]" placeholder="Short Note" required="">'
                +'</li>'  
            );
        });
        $('.document_list').on('click','.remove',function(e){
            e.preventDefault();
            $(this).closest('li').remove();
        });
</script>