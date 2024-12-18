@extends('admin.modal_pages.base') 
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
<style type="text/css">
.form-control-label {
    font-size: 12px;
    color: #9b9b9b !important;
    font-weight: 600;
    margin-bottom: 7px;
}

 .form-control {
    font-size: 13px;
}

.btn_save {
    background-color: #2e58a6 !important;
    border-width: 1px !important;
    border-color: #2e58a6 !important;
    color: #fff !important;
    border-radius: 30px !important;
    padding: 1px 12px !important;
    height: 25px;
}

.btn-cancel {
    background-color: #f29824 !important;
    border-width: 1px !important;
    border-color: #f29824 !important;
    color: #fff !important;
    border-radius: 30px !important;
    padding: 1px 12px !important;
    height: 25px;
}

.input_form{
  margin-top: -20px !important;
}
</style>

@section('main')
<form id="sales-form" class="ajax-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="box-white">
        <div class="form-row">  
               <div class="col-md-12">  
                  <fieldset class="form-group">
                   <label class="form-control-label">Agency Name  <span class="color-red">*</span></label>
                   <input type="text" class="form-control required" name="agency_name" placeholder="Name" required=""> 
                </fieldset>  
              </div> 

              <div class="col-lg-6">
                <fieldset class="form-group">
                  <label class="form-control-label" for="business_email">
                    Business Email  <span class="color-red">*</span>
                  </label>
                  <input type="text" class="form-control required" name="business_email" placeholder="xyz@gmail.com" required=""> 
                </fieldset> 
            </div>

            <div class="col-lg-6">
                 <fieldset class="form-group">
                    <label class="form-control-label" for="phone">
                      Country
                        <span class="color-red"></span>
                    </label>
                    <select class="form-control" name="country_id" id="country_id" required="">
                    <option disabled="" selected="" value=""> Select</option>
                    @foreach($countries as $row) 
                        <option value="{{ $row->id}}">{{$row->name}}</option> 
                    @endforeach
              </select>
                </fieldset>  
            </div>
               
            <div class="col-lg-6">
                <fieldset class="form-group">
                  <label class="form-control-label" for="main_contact_person">
                    Main Contact Person  <span class="color-red">*</span>
                  </label>
                   <input type="text" class="form-control required" name="main_contact_person" placeholder="Contact Person" required=""> 
                </fieldset> 
            </div>

            <div class="col-lg-6"> 
                <fieldset class="form-group">
                    <label class="form-control-label" for="description">
                       Designation
                        <span class="color-red">*</span>
                    </label>
                     <input type="text" class="form-control required" name="designation_of_the_contact_person" placeholder="Designation of the contact person" required=""> 
                </fieldset> 
            </div> 

            <div class="col-lg-6"> 
                <fieldset class="form-group"> 
                <fieldset class="form-group">
                    <label class="form-control-label" for="website">
                      Website
                        <span class="color-red">*</span>
                    </label>
                     <input type="text" class="form-control required" name="website" placeholder="www.xyz.com" required=""> 
                </fieldset> 
            </div> 
 

            <div class="col-lg-6"> 
                <fieldset class="form-group">
                    <label class="form-control-label" for="email">
                      Email
                        <span class="color-red">*</span>
                    </label>
                     <input type="text" class="form-control required" name="email" placeholder="xyz@gmail.com" required=""> 
                </fieldset> 
            </div>
             

            <div class="col-lg-12 input_form">
                                 
                <fieldset class="form-group">
                    <label class="form-label semibold" for="phone">
                        Phone Number
                        <span class="color-red">*</span>
                    </label>
                    <div class="form-row">
                        <div class="col-md-6">
                            <select name="phone_country_id" class="form-control form-control-sm required" required="" data-validation="required" id="phone_country_id">
                                <option disabled="" selected="" value="">Choose one..</option>
                                @foreach($nationalities as $row)
                                    <option value="{{ $row->id }}" @if($row->id==old('phone_country_id')) selected @endif>{{$row->name}} +({{$row->calling_code}})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control required" name="phone" id="phone" placeholder="Type Phone No." required="" data-validation="required" value="{{old('phone')}}" style="height: 32px;">
                        </div>
                    </div>
                </fieldset>
            </div>

             <div class="col-lg-6"> 
                <fieldset class="form-group"> 
                <fieldset class="form-group">
                    <label class="form-control-label" for="type">
                      Type
                        <span class="color-red"></span>
                    </label>
                      <select name="type" class="form-control form-control-sm"  id="type">
                        <option disabled="" selected="" value="">Choose one..</option> 
                        <option value="Inbound">Inbound</option> 
                        <option value="Outbound">Outbound</option> 
                      </select> 
                </fieldset> 
            </div> 

            <div class="col-lg-6"> 
                <fieldset class="form-group">
                    <label class="form-control-label" for="email">
                      Channel
                        <span class="color-red"></span>
                    </label>
                      <select name="channel_id" class="form-control form-control-sm" id="channel_id">
                        <option disabled="" selected="" value="">Choose one..</option>
                        @foreach($channel as $row)
                            <option value="{{ $row->id }}" @if($row->id==old('channel_id')) selected @endif>{{ $row->name }}</option>
                        @endforeach
                      </select>  
                </fieldset> 
            </div>



            
            <div class="col-md-6">  
                  <fieldset class="form-group">
                   <label class="form-control-label">Reference <span class="color-red"></span></label>
                   <input type="text" class="form-control required" name="reference" placeholder="Reference"> 
                </fieldset>  
              </div>
        </div> 
    </div>

    <div class="row">
        <div class="col text-right">
            <button type="button" class="btn btn-inline btn-cancel" data-dismiss="modal">
                Cancel
            </button>
            <button type="submit" class="btn btn-inline btn_save btn-submit">    
                Save <i class="fa fa-refresh fa-spin d-none" aria-hidden="true"></i>
            </button>
        </div>
    </div>

</form>

  
 <script src="{{ asset('/assets/custom/js/notify.js') }}"></script>
 <script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>

<script>
$(function(){
    $('.select').select2();
    $('#modal_page_footer').hide();  
});
</script>

<script type="text/javascript"> 
    $(function(){  

       $('#sales-form').on('submit', function(e){  
          e.preventDefault(); 
          $('.fa-spin').removeClass('d-none');  
       });
   }); 
</script>

@if ($message = Session::get('success'))
        <script type="text/javascript">
            $(document).ready(function () {
                var msg = "{{ $message }}";
                notify('success', msg);
            });
        </script>
    @endif 
@endsection