<style type="text/css">
  #btn_design{
    font-size: small;
    line-height: 1.3;
    padding: 0 5px;
  }
</style>
@foreach($company_remarks as $key=>$row)
    <div class="box-typical-footer crm_activity" style="text-align: justify;">
      <span style="font-weight: 600;">{{@$row->remarks}}</span>
      <div style="position: relative;">
        <span>
      <span class="text-muted2" style="font-size:12px;font-weight:400;">{{@$row->admin->name}} </span>
      <span class="text-muted2" style="margin-left: 5px;font-size:10px;font-weight:400;"><i class="fa fa-circle" style="display: inline;font-size: 3px;color: #d4d1d1"></i> {{ date('d M Y', strtotime(@$row->created_at))}} </span>
      <span class="text-muted2" style="margin-left: 5px;font-size:10px;font-weight:400;"><i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i> {{ date('H:i A', strtotime(@$row->created_at))}} </span>
      </span>

      {{-- @if($row->pin_status==0)
      <span style="float:right;padding-right: 3px;cursor: pointer;" class="company_remarks_pin" data-toggle="tooltip" data-original-title="Pin" data-placement="top" data-id="{{ $row->id }}"><i class="fa fa-thumb-tack pin fa-rotate-45"></i>
      </span>
      @else
      <span style="float:right;padding-right: 3px;cursor: pointer;" class="company_remarks_pin" data-toggle="tooltip" data-original-title="Pin" data-placement="top" data-id="{{ $row->id }}"><i class="fa fa-thumb-tack pin"></i>
      </span>
      @endif

      <span style="float:right;padding-right: 3px;cursor: pointer;" class="remarks_edit_pin" data-link="{{ url('admin/members/edit_remarks') }}/{{ $row->id }}" data-toggle="tooltip" data-original-title="Edit" data-placement="top"><i class="fa fa-edit"></i>
      </span>
      <span style="float:right;padding-right: 3px;cursor: pointer;" class="remarks_delete" data-toggle="tooltip" data-original-title="Delete" data-placement="top" data-id="{{ $row->id }}"><i class="fa fa-trash"></i>
      </span> --}}
      <div class="btn-group btn-group-sm" style="float: right;">

        @if($row->pin_status==0)
          <span class="tabledit-edit-button btn btn-sm btn-default company_remarks_pin" id="btn_design"  data-toggle="tooltip" data-original-title="Pin" data-placement="top" data-id="{{ $row->id }}" style="float: none;">
              <span class="fa fa-thumb-tack pin fa-rotate-45"></span>
          </span>
          @else
          <span class="tabledit-edit-button btn btn-sm btn-default company_remarks_pin" id="btn_design"  data-toggle="tooltip" data-original-title="Pin" data-placement="top" data-id="{{ $row->id }}" style="float: none;">
              <span class="fa fa-thumb-tack pin"></span>
          </span>
          @endif

          <span class="tabledit-edit-button btn btn-sm btn-default remarks_edit_pin" id="btn_design" data-link="{{ url('admin/members/edit_remarks') }}/{{ $row->id }}" style="float: none;" data-toggle="tooltip" data-original-title="Edit">
              <span class="fa fa-pencil"></span>
          </span>

          <span class="tabledit-delete-button btn btn-sm btn-default remarks_delete" id="btn_design" data-toggle="tooltip" data-original-title="Delete" data-placement="top" data-id="{{ $row->id }}" style="float: none;">
              <span class="fa fa-trash"></span>
          </span>
      </div>
      </div>
    </div>
    @endforeach

  <script type="text/javascript">
    $(document).ready(function () {
      $('#LeadRemarksDatas').dataTable({
          "autoWidth": false,
          "lengthChange": false,
          "pageLength": 20
      });
    });
    $('.company_remarks_pin').on('click', function(){
        var id = $(this).data('id');
        $.ajax({
            type: 'GET', 
            url: '{{ url('/admin/members/remarks/pinIt') }}/'+id,
            success: function (data) {
                if(data = 'done'){
                    notify('success','Remarks Pinned!');
                    get_remarks();
                }else{
                    notify('error','Something wrong!');
                }
            },error:function(){ 
                notify('error','Ajax Error!');
            }
        });
    });
    $('.remarks_edit_pin').on('click', function(){
     var link = $(this).data('link');
     modal_input('Edit Remarks',link); //modal_input(title,route);
  });
    $('.remarks_delete').on('click', function(e){
        e.preventDefault();
        var id = $(this).data('id');
        swal({
            title: "Are you sure?",
            text: "If you really want to Update, then click 'Yes' button!",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Yes",
            cancelButtonText: "No",
            closeOnConfirm: false,
            closeOnCancel: false
            })
        $('button.confirm').one('click',function(){
            $.ajax({
                type: 'GET', 
                url: '{{ url('/admin/members/remarks/delete') }}/'+id,
                success: function (data) {
                    if(data = 'done'){
                        notify('success','Remarks Deleted!');
                        get_remarks();
                    }else{
                        notify('error','Something wrong!');
                    }
                },error:function(){ 
                    notify('error','Ajax Error!');
                }
            });
        });
    });
 </script>

 <script>
$(function () {
    $('[data-toggle="tooltip"]').tooltip()
})
</script>