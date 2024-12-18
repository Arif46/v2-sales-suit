<span class="btn btn-inline btn-primary load_modal hidden"
        data-toggle="modal"
        data-target=".bd-load-modal-lg">  
</span>
<div class="modal load fade bd-load-modal-lg"
     tabindex="-1"
     role="dialog"
     aria-labelledby="myLargeModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="modal-close" data-dismiss="modal" aria-label="Close" onclick="page_redirect();">
                    <i class="font-icon-close-2"></i>
                </button>
                <h4 class="modal-title"></h4>
            </div>
            <div class="modal-body">
                <div class="modal-result"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-rounded btn-default done save_btn_new" data-dismiss="modal" onclick="page_redirect();">Done</button>
            </div>
        </div>
    </div>
</div>
<input type="hidden" id="redirect_url" value="">
<script type="text/javascript">
    function modal_load(title,link,redirect){
        $('.load .modal-title').html(title);
        $('#redirect_url').val(redirect);
        load_modal(link, callback_load);
    }
    function callback_load(){
        $('.load_modal').click();
    }
    function load_modal(link,callback){
        $('.load .modal-result').load(link, callback);
    }

    function page_redirect(){
        var redirect = $('#redirect_url').val();
        window.location.replace(redirect);
    }
</script>