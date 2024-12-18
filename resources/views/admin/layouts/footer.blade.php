<div class="modal fade" id="modal_page" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_page_title"></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal_page_body"></div>
            <div id='modal_page_footer' class="modal-footer">
                <button type="button" class="btn btn-rounded btn-default" data-dismiss="modal">
                    <i class="fa fa-times-circle-o fa-lg" aria-hidden="true"></i>
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

{{-- <script>

function pop_up_msg(msg='No message specified', type='success', callback=null){

  return new Noty({
    theme:'sunset',
    text: msg,
    type: type,
    timeout:1500,
    callbacks:{
      afterClose: callback
    }
  }).show();

}

$(function(){

  $('.open_modal_page').on('click', function(){

    let url=$(this).data('url');
    let title=$(this).data('title');

    console.log(url);

      $('#modal_page_body').load(url, function(){
        $('#modal_page_title').html(title);
        $('#modal_page').modal({show:true});
        $('.tooltips').tooltip();
      });

  });

  $('#modal_page').on('hidden.bs.modal', function (e){
      $('#modal_page_body').empty();
      $('#modal_page_footer').show();
  });

  //$(".tableexport").tableExport({formats: ["xls", "csv", "txt"]});
  $('.tooltips').tooltip();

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
</script> --}}

<script>
function err_msg(err){

  var msg="Request failed to process, try again later.";

  if(err.responseJSON && err.responseJSON.msg){
    msg=err.responseJSON.msg;
  }

  return msg;

}

function fetch_sub_content(selector, url, args=null){

  var config={
    spinner: true
  }

  if(typeof args=='object'){
    config=Object.assign(config, args);
  }

  if(config.spinner){

    $(selector).waitMe({
        effect: 'facebook',
        text: 'Please! Wait ...'
    });

  }

  $(selector).load(url, null, function(){
    $(selector).waitMe('hide');
    if(typeof args=='function') args();
  });

}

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

function pop_up_msg(msg='No message specified', type='success', callback=null){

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
            cllback(form);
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

$(function(){

  $(document).on('click', '.open_dynamic_modal', function(){

    var self=$(this);

    let url=self.data('url');
    let title=self.data('title');

    if(!title) title='Modal Form';

    $('#modal_page_title').html(title);
    $('#modal_page').modal({show:true});

    $('#modal_page_body').load(url, null, function(){           
      $('.tooltips').tooltip();
    });

  });

  $('.open_modal_page').on('click', function(){

    var self=$(this);

    let url=self.data('url');
    let title=self.data('title');

    if(!title) title='Modal Form';

    $('#modal_page_title').html(title);
    $('#modal_page').modal({show:true});

    $('#modal_page_body').load(url, null, function(){      
      $('.tooltips').tooltip();
    });

  });

  $('#modal_page').on('show.bs.modal', function(e){
      $('#modal_page_body').html("<h1 class='text-center mt-3'><i class='fa fa-refresh fa-spin fa-2x'></i></h1>");
  });

  $('#modal_page').on('hidden.bs.modal', function (e){
      $('#modal_page_body').empty();
  });

  //$(".tableexport").tableExport({formats: ["xls", "csv", "txt"]});
  $('.tooltips').tooltip();

  $('.ajax-form').on('submit', function(event){

    event.preventDefault();
    ajax_form(this);

  });

  $('.inline-ajax-form').on('submit', function(event){

    event.preventDefault();
    ajax_form(this);

  });

});
</script>