@foreach($permissions->chunk(4) as $chunk)
<div class="row">
	@foreach($chunk as $permission)
	<div class="col-md-3">
		<div class="pretty p-default">
		    <input type="checkbox" class="permission" name="permissions[]" value="{{ $permission->id }}" @if(in_array($permission->id, $default_permissions)) checked="checked" @endif/>
		    <div class="state p-primary">
		        <label>{{ $permission->name }}</label>
		    </div>
		</div>
	</div>
	@endforeach
</div>
@endforeach

<script>
$(function(){

	$('.permission').on('change', function(){

		var form_data={
			_token: "{{ csrf_token() }}",
			role_id: {{ $role->id }},
			permission_id: $(this).val(),
			checked: $(this).prop('checked')
		};


		$.post(
			"{{ route('admin.modal-post', ['name'=>'update_default_permission']) }}",
			form_data
		).done(function(res){

			var msg="Permission assign to this selected role.";

			if(res.msg) msg=res.msg;
				
			new Noty({
                theme:'sunset',
                text: msg,
                type: 'success',
                timeout:1000
            }).show();
	   		
	  	}).fail(function(error){

	  		var msg="Request submission failed, please try again later.";

	  		if(error.responseJSON && error.responseJSON.msg){
	  			msg=error.responseJSON.msg;
	  		}

           new Noty({
                theme:'sunset',
                text: msg,
                type: 'error',
                timeout:3000
            }).show();

	  	});
			

	});

});
</script>