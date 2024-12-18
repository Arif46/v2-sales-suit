<script src="{{ asset('frontend/javascripts/vendor/jquery-1.11.2.min.js') }}"></script>
<script src="{{ asset('frontend/javascripts/vendor/popper.js') }}"></script>
<script src="{{ asset('frontend/javascripts/vendor/bootstrap.bundle.js') }}"></script>
<script src="{{ asset('frontend/javascripts/vendor/bootstrap.js') }}"></script>
<script src="{{ asset('frontend/javascripts/vendor/jquery-touch-events.js') }}"></script>
<script src="{{ asset('frontend/javascripts/vendor/ofi.browser.js') }}"></script>
<script src="{{ asset('frontend/javascripts/vendor/owl.carousel.js') }}"></script>
<script src="{{ asset('frontend/javascripts/vendor/wow.min.js') }}"></script>
<script src="{{ asset('frontend/javascripts/vendor/all.js') }}"></script>
<script src="{{ asset('frontend/javascripts/vendor/meanmenu.js') }}"></script>
<!-- <script src="assets/javascripts/vendor/turbotabs.min.js') }}"></script> -->
<script src="{{ asset('frontend/javascripts/vendor/wow.min.js') }}"></script>
<!-- Custom JS Code for this page -->
<script src="{{ asset('frontend/javascripts/main.js') }}"></script>

<script src="{{ asset('vendor/waitMe/waitMe.min.js')}}"></script>

@js('jquery-form/dist/jquery.form.min.js')
@js('noty/lib/noty.min.js')
@js('moment/min/moment.min.js')
@js('moment-timezone/builds/moment-timezone-with-data.min.js')

<script type='text/javascript'>

function err_msg(err){

  var msg="Request failed to process, try again later.";

  if(err.responseJSON && err.responseJSON.msg){
    msg=err.responseJSON.msg;
  }

  return msg;

}

function pop_up_msg(
  msg='No message specified', type='success', callback=null
){

  new Noty({
    theme:'sunset',
    text: msg,
    type: type,
    timeout:1500,
    callbacks:{
      afterClose: callback
    }
  }).show();

}

function ajax_form(form, cllback=null, config={spinner: true}){

  $('.btn-submit').prop('disabled', true);
  var redirect=$(form).data('redirect');

  if(typeof config=='object'){

    if(config.spinner) wait_me($(form));

  }
    
  $(form).ajaxSubmit({
    success:function(res){

      wait_me($(form), 'hide');

      if(res.msg){

        pop_up_msg(res.msg, 'success', function(){

          $('.btn-submit').prop('disabled', false);

          if(redirect) window.location.replace(redirect);
          else if(typeof cllback=='function'){
            cllback(form, res);
          }

        });

      }

        //$.notify(res.msg, 'success');
    },
    error:function(res){

      wait_me($(form), 'hide');

      var msg="Request failed to process, try again later.";

      if(res.responseJSON && res.responseJSON.msg){
        msg=res.responseJSON.msg;
      }

      pop_up_msg(msg, 'error');
      $('.btn-submit').prop('disabled', false);

    }

  });

} //End of ajax form definition

function wait_me(selector, config=null){

  if(config){

    selector.waitMe(config);

  }else{

    selector.waitMe({
      effect: 'facebook',
      //color: '#000',
      text: 'Please! Wait ...'
    });

  }

}

$(function(){

$('.ajax-form').on('submit', function(event){

    event.preventDefault();

    $('.btn-submit').prop('disabled', true);
    var redirect=$(this).data('redirect');
    
    $(this).ajaxSubmit({
      success:function(res){
        
        if(res.msg){
            new Noty({
                theme:'sunset',
                text: res.msg,
                type: 'success',
                timeout:1500,
                callbacks:{
                  afterClose:function(){

                    if(redirect) window.location.replace(redirect);

                  }
                }
            }).show();
        }

        //$.notify(res.msg, 'success');
      },
      error:function(res){
        if(res.responseJSON && res.responseJSON.msg){

            new Noty({
              theme:'sunset',
              text: res.responseJSON.msg,
              type: 'error',
              timeout:3000
            }).show();

          $('.btn-submit').prop('disabled', false);

        }else{

          new Noty({
            theme:'sunset',
            text: 'Request failed to process, try again later.',
            type: 'error',
            timeout:3000
          }).show();

          $('.btn-submit').prop('disabled', false);
        }

      }
    });

  });

});
</script>

@stack('js')