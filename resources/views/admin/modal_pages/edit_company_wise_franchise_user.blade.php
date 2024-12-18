@extends('admin.modal_pages.base') 
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">
<style type="text/css">
    .steps-numeric-inner field{
        display: none;
    }
    .btn-prev{
        margin-left: 10px;
    }
    .mb-10{
        margin-bottom: 10px;
    }
    .btn.disabled{
        pointer-events: none;
    }
    .light.red{
        color: #ff0000;
    }
    .light.green{
        color: #00a752;
    }
    .steps-numeric-block .steps-numeric-inner{
        padding: unset;
    }
    .steps-numeric-block .steps-numeric-header-in {
    color: #919fa9;
    display: table;
    width: 100%;
    border-collapse: collapse;
    margin: 0 0 -2px;
    background: #fff;
    /* border-bottom: 1px solid red; */
    margin-bottom: 0px;
}
.steps-numeric-block .steps-numeric-footer{
    border-top: unset;
}

#report_tbl td{
    height: 40px !important;
}
</style>

@section('main')
<form class="ajax-form" action="{{ url()->current() }}" method="POST" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="box-white">
        <input type="hidden" name="franchise_company_id" value="{{ $franchise_company->id}}">
        <input type="hidden" name="apply_id" value="{{ $apply_user->id}}">
         <section class="steps-numeric-block"> 
            <fieldset class="form-group">
                <div class="row">
                    <div class="col-lg-6">
                        <label class="form-label semibold" for="name">Name <span class="color-red">*</span>
                        </label>
                        <input type="text" class="form-control required" name="name" placeholder="Given Name" required="" value="{{ $apply_user->name }}">
                    </div>
                    <div class="col-lg-6"> 
                        <label class="form-label semibold" for="designation">Designation
                        </label>
                        <input type="text" class="form-control required" name="designation" placeholder="Designation" value="{{ $apply_user->designation }}"> 
                    </div>
                </div>
            </fieldset>
            <fieldset class="form-group">
                <div class="row"> 
                    <div class="col-lg-6">
                        <label class="form-label semibold" for="email">Email <span class="color-red">*</span>
                        </label>
                        <input type="email" class="form-control required" name="email" placeholder="Email" value="{{ $apply_user->email }}" required="">
                    </div>

                     <div class="col-lg-5">
                        <label for="role" class="form-label semibold">
                            Company
                        </label>
                        <input type="text" class="form-control required" name="company_id" placeholder="Company" required="" disabled="" value="{{ $franchise_company->name }}"> 
                        
                    </div>
                </div>
            </fieldset> 
            <fieldset class="form-group">
                <div class="row">
                    <div class="col-lg-5">
                        <label for="photo" class="form-label semibold">
                            Photo
                        </label>
                        <input type="file" class="form-control" name="photo" id="photo">
                    </div> 
                    <div class="col-lg-1">
                            @if($apply_user->photo != '')
                            <img class="img-responsive circle_img pull-right"  style="height: 50px;width:50px;border-radius: 20%; margin-top: 23px;" src="{{ tmp_aws_media($apply_user->aws_media_photo) }}" alt="Picture" >
                            @else
                            <img class="img-responsive circle_img pull-right" style="height: 50px;width:50px;border-radius: 20%; margin-top: 23px;" src="{{asset('uploads/default.jpg')}}"/>
                            @endif
                        </div>
                </div>
            </fieldset> 
        
        </section>
    </div>

    <div class="row">
        <div class="col text-right">
            <button type="button" class="btn btn-inline btn-secondary" data-dismiss="modal">
                Cancel
            </button>
            <button type="submit" class="btn btn-inline btn-primary btn-submit">    
                Save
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