$(function(){
	$('.ajax-form').on('submit', function(event){

	    event.preventDefault();

	    $('.btn-submit').prop('disabled', true);
	    
	    $(this).ajaxSubmit({
	      success:function(res){

	        if(res.msg){
	            new Noty({
	                theme:'sunset',
	                text: res.msg,
	                type: 'success',
	                timeout:2000,
	                callbacks:{
	                	afterClose:function(){

	                		$('.btn-submit').prop('disabled', false);	                		
	                		window.location.reload();

	                	}
	                }
	            }).show();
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
	        }else{
	        	$('.btn-submit').prop('disabled', false);
	        }
	      }
	    });

  	});
});