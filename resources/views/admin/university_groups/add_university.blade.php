
{!!Form::open(array('route'=>'admin.admin_university_groups_storeUniversity','method'=>'POST'))!!}
<input type="hidden" name="group_id" value="{{$id}}">
<div class="box-white">
  <div class="row">
    <div class="col">
      <div class="table-responsive">
        <table class="table table-sm table-bordered universityTable" style="width: 100%;">
          <thead>
            <tr>
              <th>#</th>
              <th>University</th>
              <th>Add</th>
            </tr>
          </thead>
          <tbody>
            @foreach($universities as $key => $row)
            <tr>
              <td>{{ ++$key }}</td>
              <td>{{ $row->name }}</td>
              <td>
                <small class="pretty p-default">
                    <input type="checkbox" name="universities[]" value="{{$row->id}}"/>
                    <div class="state p-primary">
                        <label></label>
                    </div>
                </small>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
{!! Form::close() !!}
<script type="text/javascript">
    $(document).ready(function(){
        $('.universityTable').DataTable();
    });
</script>