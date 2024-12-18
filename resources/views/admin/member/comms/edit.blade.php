{!!Form::model($comms,['method'=>'PETCH','route'=>['admin.admin_member_update_coms',$comms->id]])!!}
    <div class="box-typical" style="text-align: justify; width: 100%; float: left; padding: 10px;">
      <input type="hidden" name="company_id" value="{{$company_id}}">
      <fieldset class="form-group">
          <label for="user" class="form-label semibold">
          Please select a Channel <span class="color-red">*</span>
          </label>
          <select class="form-control" name="channel" id="channel" data-validation="required" required="">
            <option selected="" disabled="" value="">Choose One</option>
            @foreach($channels as $row)
            <option value="{{$row->id}}" @if($comms->channel_id == $row->id){{ 'selected' }}@endif>{{$row->name}}</option>
            @endforeach
          </select>
      </fieldset>

      <fieldset class="form-group">
          <label for="type" class="form-label semibold">
          Type <span class="color-red">*</span>
          </label>
          <select class="form-control" name="type" id="type" data-validation="required" required="">
            <option selected="" disabled="" value="">Choose One</option>
            <option value="Incoming" @if($comms->type == 'Incoming'){{ 'selected' }}@endif>Incoming</option>
            <option value="Outgoing" @if($comms->type == 'Outgoing'){{ 'selected' }}@endif>Outgoing</option>
          </select>
      </fieldset>

      <fieldset class="form-group">
        <label class="form-label semibold" for="type">
        Purpose <span class="color-red">*</span>
        </label>
        <select class="form-control" name="purpose" id="purpose" data-validation="required" required="">
          <option disabled="" selected="" value="">Choose One</option>
          @foreach($purposes as $row)
          <option value="{{ $row->id }}" @if($comms->purpose_id == $row->id){{ 'selected' }}@endif>{{ $row->name }}</option>
          @endforeach
        </select>
      </fieldset>
      
      <fieldset class="form-group">
        <label class="form-label semibold" for="remark">
        Remarks </label>
        <textarea class="form-control" name="remark" id="remark" rows='2' placeholder="Remarks"></textarea>
      </fieldset>
      </div>
{!! Form::close() !!}