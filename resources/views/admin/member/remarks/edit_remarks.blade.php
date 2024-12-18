{!!Form::model($remarks,['method'=>'PETCH','route'=>['admin.admin_member_remarks_update',$remarks->id]])!!}
<div class="box-white">

    <div class="row">
        <div class="col form-group">
            <textarea rows="3" class="form-control" id="remarks" name="remarks" placeholder="Remarks..." required="">{{$remarks->remarks}}</textarea>
        </div>
    </div>

    <div class="row">
        <div class="col form-group">
            <small class="pretty p-switch p-fill">
                <input type="checkbox" name="pin_remarks" @if($remarks->pin_status) checked="checked" value="0" @endif/ value="1">
                <div class="state p-success">
                    <label>Pin Remarks</label>
                </div>
            </small>
        </div>
    </div>

</div>


<div class="row" style="background: #d8e2e7 !important;margin-top:20px;">
    <div class="col-md-12">
        <div class="custom-footer">
            <button type="submit" class="btn btn-sm btn-rounded btn-primary pull-right save">Submit</button>
        </div>
    </div>
</div>
{!! Form::close() !!}

<script type="text/javascript">
    $('.modal-footer').addClass('hidden');
</script>