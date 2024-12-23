@extends('admin.sub_contents.base')

@section('main')

<style type="text/css">
	.tbl-cell {
	    display: table-cell;
	    vertical-align: middle;
	    border:none !important;
	    padding: 10px 0px !important;
	}
	.plus-minus-input {
        -webkit-align-items: center;
            -ms-flex-align: center;
                align-items: center;
      }

      .plus-minus-input .input-group-field {
        text-align: center;
        margin-left: 0.5rem;
        margin-right: 0.5rem;
        padding: 2px;
        border: 1px solid #d8e2e7;
        line-height: 1.7;
      }

      .plus-minus-input .input-group-field::-webkit-inner-spin-button,
      .plus-minus-input .input-group-field ::-webkit-outer-spin-button {
        -webkit-appearance: none;
                appearance: none;
      }

      .plus-minus-input .input-group-button .circle {
        border-radius: 7px;
        padding: 4px 7px;
        border: 1px solid #d8e2e7;
      }
      .plus-minus-input .input-group-button .circle .fa {
        font-size: 12px;
      }

      .upgrade_plan_upper_table_design th{
      	padding: 11px 10px 10px !important;
      	color: #343434 !important;
      }
      .plan_pricing_period_checkbox_design label:before{
      	top: calc((0% - (100% - 1.2em)) - 8%) !important;
      }
      .plan_pricing_period_checkbox_design label:after{
      	top: calc((0% - (100% - 1.2em)) - 8%) !important;
      }

      .box-white {
      	background: #fff;
      	border-radius: 3px;
      	padding: 15px 20px;
      	font-size: 13px;
      }

</style>

<form class="ajax-form" method="POST" action="{{route('admin.ajax-post', ['name'=>'edit_billing_invoice'])}}">

	{{ csrf_field() }}

    <input type="hidden" value="{{$invoice->id}}" name="invoice_id" id="invoice_id">
    <input type="hidden" value="{{$invoice->invoice_details[0]->id}}" name="invoice_detail_id">

	<div class="box-white">
		<div class="form-row">
			<div class="col form-group">
				<label for="company">Company</label>
				<select class="form-control form-control-sm select2" name="company" id="company">

					<option disabled="disabled" selected="selected">
						Select Company
					</option>

					@foreach($companies as $id=>$name)
						<option value="{{ $id }}" @if($invoice->company_id == $id) selected @endif title="{{ $name }}">{{ \Illuminate\Support\Str::limit($name, 44, '...') }}</option>
					@endforeach
				</select>
			</div>
			<div class="col form-group">
				<label for="company">Type</label>
				<select class="form-control form-control-sm" name="subscrip_type" id="subscrip_type">
					<!-- <option disabled="disabled" selected="selected">
						Select Subscription Type
					</option> -->
	  				<option value="subscription" @if($invoice->invoice_type == 'Package') selected @endif>Subscription</option>
	  				<option value="add-on" @if($invoice->invoice_type == 'Addon') selected @endif>Addon</option>
				</select>
			</div>
			<div class="col form-group add-ons-div d-none">
				<label for="company">Addon</label>
				<select class="form-control form-control-sm" name="add_on" id="add_on">
	  				<option value="" disabled="disabled" selected="selected">
						Select Addon
					</option>
	  				<option value="Email" @if($invoice->invoice_details[0]->type == 'Email') selected @endif>Email</option>
	  				<option value="User" @if($invoice->invoice_details[0]->type == 'User') selected @endif>User</option>
				</select>
			</div>
			<div class="col form-group subscription-div">
				<label for="package_id">Subscription Package</label>
				<select class="form-control" name="package_id" id="package_id">
					<option value="" disabled="disabled" selected="selected">
						Select Subscription Package
					</option>
					@foreach($packages as $id=>$name)
						<option value="{{ $id }}" @if($invoice->package_id == $id) selected @endif>{{ $name }}</option>
					@endforeach
				</select>
			</div>
		</div>

        <div id="invoice_billing_section">
            <div class="alert alert-info alert-dismissible fade show" role="alert" style="min-height: 75px;">
            <small> Please! Select a Company and Subscription Package</small>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
        </div>

	</div>

	<div class="form-row mt-2">
		<div class="col text-right mb-3 mr-3">
		  <button type="button" class="btn btn-sm btn-secondary btn-submit cancel_btn_new" data-dismiss="modal" style="color: #fff !important;">
		    Cancel
		  </button>
		  <button type="submit" class="btn btn-sm btn-primary btn-submit save_btn_new">
		    Update
		  </button>
		</div>
	</div>

</form>

<script>
$(function(){

    $(document).ready(function(){

        $('.select2').select2();

        $('#subscrip_type').on('change', function(){
            // alert($(this).val());
            if($(this).val() == 'subscription'){
                $('.subscription-div').removeClass('d-none');
                $('.add-ons-div').addClass('d-none');
            }else{
                $('.subscription-div').addClass('d-none');
                $('.add-ons-div').removeClass('d-none');
            }

            $('#invoice_billing_section').empty();
            $('#package_id  option[value=""]').prop("selected", true);
            $('#add_on  option[value=""]').prop("selected", true);
        });

        $('#package_id, #add_on').on('change', function(){

            var self=$(this);
            var company=$('#company').val();
            // var package_id=self.val();
            var package_id=$('#package_id').val();
            var add_on_val=$('#add_on').val();
            var url="{{ route('admin.sub-content', ['name'=>'invoice_billing_section']) }}";
            var url_add_on="{{ route('admin.sub-content', ['name'=>'invoice_billing_section_add_on']) }}";

            if(!company){
                pop_up_msg('Please! select a company from company dropdown.', 'error', function(){
                    self.val('');
                });

                return false;
            }

            if(package_id > 0){
                fetch_sub_content(
                    '#invoice_billing_section',
                    url+'?package_id='+package_id
                );
            }else{
                fetch_sub_content(
                    '#invoice_billing_section',
                    url_add_on+'?add_on_val='+add_on_val+'&company_id='+company
                );
            }


        });

        $('#company').on('change', function(){

            var self=$(this);
            var package_id=$('#package_id').val();
            var invoice_id=$('#invoice_id').val();
            var company=self.val();
            var url="{{ route('admin.sub-content', ['name'=>'invoice_billing_section']) }}";

            if(!package_id){

                pop_up_msg('Please! select a package from subscription packages dropdown.', 'info');

                return false;
            }

            fetch_sub_content(
                '#invoice_billing_section',
                url+'?package_id='+package_id+'&invoice_id='+invoice_id
            );

        });

        let pack_id=$('#package_id').val();

        if(pack_id != null){
            var self=$(this);
            var company=$('#company').val();
            // var package_id=self.val();
            var package_id=$('#package_id').val();
            var add_on_val=$('#add_on').val();
            var url="{{ route('admin.sub-content', ['name'=>'invoice_billing_section']) }}";
            var url_add_on="{{ route('admin.sub-content', ['name'=>'invoice_billing_section_add_on']) }}";

            if(!company){
                pop_up_msg('Please! select a company from company dropdown.', 'error', function(){
                    self.val('');
                });

                return false;
            }

            var invoice_id=$('#invoice_id').val();

            if(package_id > 0){
                fetch_sub_content(
                    '#invoice_billing_section',
                    url+'?package_id='+package_id+'&invoice_id='+invoice_id
                );
            }else{
                fetch_sub_content(
                    '#invoice_billing_section',
                    url_add_on+'?add_on_val='+add_on_val+'&company_id='+company
                );
            }
        }

        $('.ajax-form').on('submit', function(event){
            event.preventDefault();

            var self = $(this);
            ajax_form(self, function(){
                $('#modal_page').modal('hide');
                $('.ajax-form').empty();
                // fetch_sub_content('.load_primary_information' , "{{ route('admin.sub-content', ['name'=>'full_profile_primary_information', 'id'=>$sales_details->id]) }}");
            });
        });

    });

});
</script>
@endsection