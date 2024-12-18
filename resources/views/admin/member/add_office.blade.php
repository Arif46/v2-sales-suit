<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/bootstrap-select/bootstrap-select.min.css')}}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/clockpicker/bootstrap-clockpicker.min.css') }}">
<style type="text/css">
    .light.red{
        color: #ff0000;
    }
    .light.green{
        color: #00a752;
    }
</style>

<form action="{{ route('admin.member-office-store') }}" method="post">
    {{ csrf_field() }}
    <input type="hidden" name="company_id" value="{{ $company_id }}">
    <div class="row">

           <div class="col-md-6">
            <fieldset class="form-group">
                <label for="office_type" class="form-label semibold">
                   Office Type
                    <span class="color-red">*</span>
                </label>
                <select name="office_type" class="form-control">
                        <option disabled="" selected="" value="">Select Type</option>
                         <option value="Head Office">Head Office </option>
                            <option value="Branch Office">Branch Office </option>
                    
                    </select>
            </fieldset>
            <span class="text-warning">{{ $errors->first('branch_name') }}</span>
        </div>

        <div class="col-md-6">
            <fieldset class="form-group">
                <label for="office_name" class="form-label semibold">
                   Office Name
                    <span class="color-red">*</span>
                </label>
                <input type="text" id="office_name" name="office_name" value="{{ old('office_name') }}" placeholder="Office Name" class="form-control" required="">
            </fieldset>
            <span class="text-warning">{{ $errors->first('office_name') }}</span>
        </div>

          <div class="form-group col-md-6">
            <label for="office_country" class="form-label semibold">
                Country
                <span class="color-red">*</span>
            </label>
            <div class="input-group">
                <div class="input-group-addon" style="padding:0px;width: 100%;">
                    <select name="office_country" class="form-control">
                        <option disabled="" selected="" value="">Select Country</option>
                        @foreach($countries as $row)
                            <option data-photo="{{ asset('/assets/img/flags/4x3').'/'.strtolower($row->iso_3166_2).'.svg' }}" value="{{ $row->id }}" @if($row->id==old('country_id')) selected @endif>{{$row->name}} </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div> 
    
        <div class="col-md-6">
            <fieldset class="form-group">
                <label for="email" class="form-label semibold">
                 Business Email
                    <span class="color-red">*</span>
                </label>
                <input type="email" id="email" name="email" placeholder="Email Address" value="{{ old('email') }}" class="form-control" required="">
                <span class="text-warning">{{ $errors->first('email') }}</span>
            </fieldset>
        </div>

           <div class="col-lg-6">
                                <fieldset class="form-group">
                                    <label class="form-label semibold" for="name">
                                        City
                                        <span class="color-red">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="city" id="city" placeholder="City" value="{{ old('city') }}">
                                </fieldset>
                            </div>

            <div class="col-lg-6">
                                <fieldset class="form-group">
                                    <label class="form-label semibold" for="website">
                                        Website
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-globe"></i>
                                        </div>
                                        <input type="text" class="form-control" name="website" id="website"
                                               placeholder="ex. http://www.example.com" value="{{ old('website') }}">
                                    </div>
                                </fieldset>
                            </div>

      <div class="col-lg-12">
                                <fieldset class="form-group">
                                    <label for="timezone" class="form-label semibold">
                                        Set Timezone
                                        <span class="color-red">*</span>
                                    </label>
                                    <select id="timezone" name="timezone" class="form-control">
                                        <option selected="" disabled="">Choose one..</option>
                                        @foreach($timezones as $key=>$row)
                                            <option value="{{ $key }}" @if (old('timezone') == $key) {{ 'selected' }} @endif>{{ $row }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>

        <div class="col-lg-6">
                                <fieldset class="form-group">
                                    <label class="form-label semibold" for="phone">
                                        Telephone
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-phone"></i>
                                        </div>
                                        <div class="input-group-addon">
                                            <select id="phone_code" name="phone_code" class="required" required="">
                                                <option selected="" disabled="">---</option>
                                                @foreach($countries as $row)
                                                    <option value="+{{$row->calling_code}}" @if (old('phone_code') == +$row->calling_code) {{ 'selected' }} @endif>+{{$row->calling_code}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <input type="text" class="form-control" name="phone" id="phone" placeholder="XXX XXX XXXX" value="{{ old('phone') }}">
                                    </div>
                                </fieldset>
                            </div>

            <div class="col-lg-6">
                                <fieldset class="form-group">
                                    <label class="form-label semibold" for="mobile">
                                        Mobile
                                    </label>
                                    <div class="input-group">
                                        <div class="input-group-addon">
                                            <i class="fa fa-mobile"></i>
                                        </div>
                                        <div class="input-group-addon">
                                            <select id="mob_code" name="mob_code" class="required">
                                                <option selected="" disabled="">---</option>
                                                @foreach($countries as $row)
                                                    <option value="+{{$row->calling_code}}" @if (old('mob_code') == $row->calling_code) {{ 'selected' }} @endif>+{{$row->calling_code}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <input type="text" class="form-control" name="mobile" id="mobile" placeholder="XXX XXX XXXX" value="{{ old('mobile') }}">
                                    </div>
                                </fieldset>
                            </div>

                              <div class="col-lg-12">
                                <fieldset class="form-group">
                                    <label class="form-label semibold" for="facebook">
                                        Working Hour
                                        <span class="color-red">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control clockpicker" name="working_start"
                                               placeholder="__:__" value="{{ old('working_start') }}">
                                        <div class="input-group-addon">
                                            To
                                        </div>
                                        <input type="text" class="form-control clockpicker" name="working_end"
                                               placeholder="__:__" value="{{ old('working_end') }}">
                                    </div>
                                </fieldset>
                            </div>

           
   
   
        <div class="form-group col-lg-12">
            <label for="address" class="form-label semibold">
                Address
                <span class="color-red">*</span>
            </label>
            <textarea name="address" class="form-control" rows="4" cols="6">{{ old('address') }}</textarea>
        </div>

<div class="col-lg-12">
                                <fieldset class="form-group holiday">
                                    <label class="form-label semibold" for="facebook">
                                        Set Weekly Holiday
                                        <span class="color-red">*</span>
                                    </label>
                                    <div class="checkbox">
                                        <input type="checkbox" id="check-1" name="holiday[]" value="Sun" @if(is_array(old('holiday')) && in_array('Sun', old('holiday'))) checked @endif>
                                        <label for="check-1">Sun</label>
                                    </div>
                                    <div class="checkbox">
                                        <input type="checkbox" id="check-2" name="holiday[]" value="Mon" @if(is_array(old('holiday')) && in_array('Mon', old('holiday'))) checked @endif>
                                        <label for="check-2">Mon</label>
                                    </div>
                                    <div class="checkbox">
                                        <input type="checkbox" id="check-3" name="holiday[]" value="Tue" @if(is_array(old('holiday')) && in_array('Tue', old('holiday'))) checked @endif>
                                        <label for="check-3">Tue</label>
                                    </div>
                                    <div class="checkbox">
                                        <input type="checkbox" id="check-4" name="holiday[]" value="Wed" @if(is_array(old('holiday')) && in_array('Wed', old('holiday'))) checked @endif>
                                        <label for="check-4">Wed</label>
                                    </div>
                                    <div class="checkbox">
                                        <input type="checkbox" id="check-5" name="holiday[]" value="Thu" @if(is_array(old('holiday')) && in_array('Thu', old('holiday'))) checked @endif>
                                        <label for="check-5">Thu</label>
                                    </div>
                                    <div class="checkbox">
                                        <input type="checkbox" id="check-6" name="holiday[]" value="Fri" @if(is_array(old('holiday')) && in_array('Fri', old('holiday'))) checked @endif>
                                        <label for="check-6">Fri</label>
                                    </div>
                                    <div class="checkbox">
                                        <input type="checkbox" id="check-7" name="holiday[]" value="Sat" @if(is_array(old('holiday')) && in_array('Sat', old('holiday'))) checked @endif>
                                        <label for="check-7">Sat</label>
                                    </div>
                                </fieldset>
                            </div>
                                        
    </div>
        <div class="row">
        <div class="col-lg-12 text-right">
            <a href="" class="btn btn-inline btn-warning">
                <i class="fa fa-refresh"></i>
                Refresh
            </a>
            <button class="btn btn-inline btn-secondary">
                <i class="fa fa-save"></i>
                Save
            </button>
        </div>
    </div>
     
    </div>  

</form>
<script src="{{ asset('/assets/js/lib/clockpicker/bootstrap-clockpicker.min.js') }}"></script>
        <script src="{{ asset('/assets/js/lib/clockpicker/bootstrap-clockpicker-init.js') }}"></script>
        <script src="{{ asset('/assets/js/lib/multipicker/multipicker.js') }}"></script>

<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>  
<script src="{{ asset('/assets/js/lib/bootstrap-select/bootstrap-select.min.js')}}"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('.select2').select2();
        });
</script>