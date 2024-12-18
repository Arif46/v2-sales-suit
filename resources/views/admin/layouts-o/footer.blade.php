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

<script>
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
</script>