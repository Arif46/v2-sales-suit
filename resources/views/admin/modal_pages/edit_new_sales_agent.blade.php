@extends('admin.modal_pages.base') 
 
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
<form id="edit_sales_form" class="ajax-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    
    <div class="box-white">
      <input type="hidden" name="id" value="{{ $sales_agency->id }}">
        <div class="form-row">  
               <div class="col-md-12">  
                  <fieldset class="form-group">
                   <label class="form-control-label">Agency Name  <span class="color-red">*</span></label>
                   <input type="text" class="form-control required" name="agency_name" placeholder="Name" value="{{ $sales_agency->agency_name }}" required=""> 
                </fieldset>  
              </div> 
               
            <div class="col-lg-6">
                <fieldset class="form-group">
                  <label class="form-control-label" for="main_contact_person">
                    Main Contact Person  <span class="color-red">*</span>
                  </label>
                   <input type="text" class="form-control required" name="main_contact_person" value="{{ $sales_agency->main_contact_person }}" placeholder="Contact Person" required=""> 
                </fieldset> 
            </div>

            <div class="col-lg-6"> 
                <fieldset class="form-group">
                    <label class="form-control-label" for="description">
                       Designation
                        <span class="color-red">*</span>
                    </label>
                     <input type="text" class="form-control required" name="designation_of_the_contact_person" value="{{ $sales_agency->designation }}" placeholder="Designation of the contact person" required=""> 
                </fieldset> 
            </div> 

            <div class="col-lg-6"> 
                <fieldset class="form-group"> 
                <fieldset class="form-group">
                    <label class="form-control-label" for="website">
                      Website
                        <span class="color-red">*</span>
                    </label>
                     <input type="text" class="form-control required" name="website" value="{{ $sales_agency->website }}" placeholder="www.xyz.com" required=""> 
                </fieldset> 
            </div> 

            <div class="col-lg-6"> 
                <fieldset class="form-group">
                    <label class="form-control-label" for="email">
                      Email
                        <span class="color-red">*</span>
                    </label>
                     <input type="text" class="form-control required" name="email" value="{{ $sales_agency->email }}" placeholder="xyz@gmail.com" required=""> 
                </fieldset> 
            </div>
             <div class="col-lg-6 input_form">
                 <fieldset class="form-group">
                    <label class="form-control-label" for="phone">
                      Country
                        <span class="color-red"></span>
                    </label>
                    <select class="form-control" name="country_id" id="country_id" required="">
                    <option disabled="" selected="" value=""> Select</option>
                    @foreach($countries as $row) 
                        <option value="{{ $row->id}}" @if($row->id==$sales_agency->country_id) selected @endif>{{$row->name}}</option> 
                    @endforeach
              </select>
                </fieldset>  
            </div>  

            <div class="col-lg-6 input_form">
                                 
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
                                    <option value="{{ $row->id }}" @if($row->id==$sales_agency->phone_country_id) selected @endif>{{$row->name}} +({{$row->calling_code}})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control required" name="phone" id="phone" placeholder="Type Phone No." required="" data-validation="required" value="{{$sales_agency->phone }}">
                        </div>
                    </div>
                </fieldset>
            </div> 

            
            <div class="col-md-6">  
                  <fieldset class="form-group">
                   <label class="form-control-label">Reference <span class="color-red"></span></label>
                   <input type="text" class="form-control required" name="reference" value="{{$sales_agency->reference }}" placeholder="Reference"> 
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
                Update <i class="fa fa-refresh fa-spin d-none" aria-hidden="true"></i>
            </button>
        </div>
    </div>

</form> 
 

<script>
$(function(){
    // $('.select').select2();
    $('#modal_page_footer').hide(); 
    $('#edit_sales_form').on('submit', function(e){  
        e.preventDefault(); 
        $('.fa-spin').removeClass('d-none');  
    }); 
});
</script>
 
@endsection