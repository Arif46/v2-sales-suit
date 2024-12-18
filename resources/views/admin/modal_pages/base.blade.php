@yield('main')

<script>
$(function(){

	$('#modal_page_footer').hide();

	$('.ajax-form').on('submit', function(event){

		let form = $(this);

	    event.preventDefault();

	    $('.btn-submit').prop('disabled', true);

		wait_me(form);
	    
	    $(this).ajaxSubmit({
	      success:function(res){

	        if(res.msg){
	            new Noty({
	                theme:'sunset',
	                text: res.msg,
	                type: 'success',
	                timeout:1000,
	                callbacks:{
	                	afterClose:function(){

	                		//$('.btn-submit').prop('disabled', false);
	                		window.location.reload();

	                	}
	                }
	            }).show();
				wait_me(form, 'hide');
	        }

	      },
	      error:function(res){
	        if(res.responseJSON && res.responseJSON.msg){
	           new Noty({
	                theme:'sunset',
	                text: res.responseJSON.msg,
	                type: 'error',
	                timeout:3000,
	                callbacks:{
	                	afterClose:function(){
	                		$('.btn-submit').prop('disabled', false);
	                	}
	                }
	            }).show();
				wait_me(form, 'hide');
	        }else{
	        	$('.btn-submit').prop('disabled', false);
	        }
	      }
	    });

  	});
});
</script>
