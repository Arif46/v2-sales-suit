<table id="LeadRemarksDatas" class="table table-striped table-bordered table-sm" style="width:100%">
    <thead>
        <tr>
            <th colspan="1" style="width: 5%">#</th>
            <th>Remarks</th>
            <th class="text-center"  style="width: 10%">Action</th>
        </tr>
    </thead>
    <tbody>
      @foreach($company_remarks as $key=>$row)
      <tr>
        <td>
          {{ $key+1 }}
        </td>
        <td>
          <span>
            {{@$row->remarks}}
          </span>
          <span class="text-muted">{{@$row->admin->name}} <i class="fa fa-circle" style="display: inline;font-size: 3px;color:#d4d1d1"></i>
          {{ date('d M Y', strtotime(@$row->created_at))}} </span>
        </td>
        <td class="text-center">
          <div class="dropdown">
              <button class="btn btn-white dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></button>
              <div class="dropdown-menu" style="padding: 10px; position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;" x-placement="bottom-start">
                <ul>
                  <li class="mt-1">
                    @if($row->pin_status==0)
                    <span class="company_remarks_pin" data-id="{{ $row->id }}" style="cursor: pointer;">
                        <i class="fa fa-thumb-tack pin fa-rotate-45"></i> Pin
                    </span>
                    @else
                      <span class="company_remarks_pin" data-id="{{ $row->id }}" style="cursor: pointer;">
                        <i class="fa fa-thumb-tack pin"></i> Pin
                      </span>
                    @endif
                  </li>
                  <li class="mt-1">
                    <span class="remarks_edit_pin cursor-pointer" data-link="{{ url('admin/members/edit_remarks') }}/{{ $row->id }}"> <i class="fa fa-edit"></i> Edit</span>
                  </li>
                  <li class="mt-1">
                    <span class="remarks_delete  cursor-pointer" style="border: 0px;" data-id="{{ $row->id }}"><i class="fa fa-trash"></i> Delete</span>
                  </li>
                  
                </ul>
              </div>
            </div>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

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