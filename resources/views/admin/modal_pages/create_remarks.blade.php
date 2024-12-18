@extends('admin.modal_pages.base')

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

<form class="ajax-form" action="{{ url()->current() }}" method="POST">

	{{ csrf_field() }}
	
	<div class="box-white">
		<input type="hidden" name="company_id" value="{{$company_id}}">
		<div class="form-row">
			<div class="col form-group">
				<label for="company">Remarks</label>
				<textarea name="remarks" id="" class="form-control" rows="5" cols="10"></textarea>
			</div>
		</div>

	</div>

	<div class="form-row mt-2">
		<div class="col text-right">
		  <button type="button" class="btn btn-sm btn-secondary btn-submit cancel_btn_new" data-dismiss="modal" style="color: #fff !important;">
		    Cancel
		  </button>
		  <button type="submit" class="btn btn-sm btn-primary btn-submit save_btn_new">
		    Submit
		  </button>
		</div>
	</div>

</form>

<script>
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
		var company=self.val();
		var url="{{ route('admin.sub-content', ['name'=>'invoice_billing_section']) }}";

		if(!package_id){

			pop_up_msg('Please! select a package from subscription packages dropdown.', 'info');

			return false;
		}

		fetch_sub_content(
			'#invoice_billing_section',
			url+'?package_id='+package_id
		);

	});

});
</script>
@endsection