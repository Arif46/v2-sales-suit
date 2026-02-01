@extends('admin.sub_contents.base')

@section('main')
<div class="row">
	@php $package_price = $package->num_of_user * $package->per_user_price @endphp
	<div class="col-xl-8">
		<div class="card mt-2" style="padding: 10px;">
			<table class="table table-bordered table-hover upgrade_plan_upper_table_design">
				<tbody>
					<tr>
						<th style="position: relative;padding-top: 0px !important;">
							<small class="text-muted">Package Name</small>
							<b style="font-size: 13px;">
								{{$package->name}}
							</b>
						</th>
						<th style="position: relative;padding-top: 0px !important;">
							<small class="text-muted" style="width: 75px;">Minimum of users</small>
							<b style="font-size: 13px;">
								@if($package->package_type=='Spacial')
								<input class="input-group-field" type="number" name="add_user" value="{{$package->num_of_user}}" min="0" id="add_user_input" readonly="" style="border: none;font-weight: 700;width: 75px;">
								@else

								{{$package->num_of_user}}
								@endif
							</b>
						</th>
						@if($package->id == 6)
						<th style="position: relative;padding-top: 0px !important;">
							<small class="text-muted">Additional users</small>
							<div class="d-flex">
								<div class="input-group-button mr-2" style="margin-top: 2px;">
									<span class="button hollow circle d-none" id="user-minus" style="cursor: pointer;border: 1px solid #ddd;padding: 0px 5px;border-radius: 3px;">
										<i class="fa fa-minus" aria-hidden="true"></i>
									</span>
								</div>
								<input class="input-group-field" readonly type="text" style="width: 50% !important;text-align: center;" name="additional_user" value="{{$invoice->invoice_details[1] != NULL ? $invoice->invoice_details[1]->unit : 0 }}" min="0" id="additional_user">
								<div class="input-group-button ml-2" style="margin-top: 2px;">
									<span class="button hollow circle" id="user-plus" style="cursor: pointer;border: 1px solid #ddd;padding: 0px 5px;border-radius: 3px;">
										<i class="fa fa-plus" aria-hidden="true"></i>
									</span>
								</div>
							</div>
						</th>
						@endif
						@if($package->id != 6)
						<th style="position: relative;padding-top: 0px!important;">
							<small class="text-muted">Price</small>
							<b style="font-size: 13px;">
								@if($package->package_type=='Spacial')
								N/A
								@else
								£{{$package->per_user_price}}
								@endif
							</b>
						</th>
						@endif
						<th style="position: relative;padding-top: 0px !important;">
							<small class="text-muted">Package Price (Monthly)</small>
							<b style="font-size: 13px;">
								@if($package->package_type=='Spacial')
								N/A
								@else
								£{{$package_price}}
								@endif
							</b>
						</th>
						@if($package->id == 6)
						<th style="position: relative;padding-top: 0px!important;">
							<small class="text-muted">Per User Price</small>
							<b style="font-size: 13px;" id="total_amount">
							£0
							</b>
						</th>
						@endif
					</tr>
					<tr>
						@if($package->package_type != 'Spacial')
							<th colspan="4">
								<div style="display: flex; align-items: center; gap: 15px; margin-top: 5px;">
									<div style="flex: 0 0 auto; font-size: 14px; font-weight: 800;">
										Total Users:
									</div>
									<div style="flex: 0 0 auto;">
										<div class="input-group plus-minus-input" style="display: flex; align-items: center;">
											
											<!-- Minus Button -->
											<span class="button hollow circle d-none" id="minusBtn" style="cursor: pointer; padding: 5px 10px;">
												<i class="fa fa-minus" aria-hidden="true"></i>
											</span>

											<!-- Input Field -->
											<input class="input-group-field" readonly type="number" name="add_user" value="{{ $package->num_of_user ?? 0 }}" min="0" id="add_user_input" 
												style="width: 60px; text-align: center; font-size: 14px; margin: 0 5px;"/>

											<!-- Plus Button -->
											<span class="button hollow circle" id="plusBtn" style="cursor: pointer; padding: 5px 10px;">
												<i class="fa fa-plus" aria-hidden="true"></i>
											</span>
										</div>
									</div>

									<!-- Pricing Period Dropdown -->
									{{-- <div style="flex: 1 1 auto; max-width: 200px;">
										<select class="form-control" id="pricing_period_dropdown">
											<option value="" disabled selected>Pricing Period</option>
											@if($package->package_type == 'Spacial')
												@foreach($pricing_periods as $row)
													<option
														value="{{ $row->value }}"
														@if(!$loop->last && $package->name == 'Micro') disabled @endif
														@if($loop->last) selected @endif
													>
														{{ $row->name }} 
														<span class="basePrice-{{$row->value}}">£{{$package_price}}</span> 
														<span>/mo</span>
													</option>
												@endforeach
											@else
												@foreach($pricing_periods as $row)
													<option value="{{ $row->value }}" @if($loop->last) selected @endif>
														{{ $row->name }} 
														<span class="basePrice-{{$row->value}}">£{{$package_price}}</span> 
														<span>/mo</span>
													</option>
												@endforeach
											@endif
										</select>
									</div> --}}
									<!-- Pricing Period Dropdown -->
									<div style="flex:1 1 auto; max-width:220px;">
										<select class="form-control" id="pricing_period_dropdown">
											<option value="" disabled>Pricing Period</option>
											@foreach($pricing_periods as $row)
												<option value="{{ $row->value }}"
													@if($package->package_type=='Spacial' && !$loop->last && $package->name=='Micro') disabled @endif
													@if($loop->last) selected @endif
												>
													{{ $row->name }} 
													<span class="basePrice-{{$row->value}}">£{{$package_price}}</span> 
													<span>/mo</span>
												</option>
											@endforeach
										</select>
										{{-- PRICE + DISCOUNT PREVIEW (same as radio UI) --}}
										@foreach($pricing_periods as $row)
											<div class="pricing-preview pricing-preview-{{$row->value}} mt-2 text-right">
												<span class="lastDiscountPrice-{{$row->value}}" style="font-size:18px;font-weight:700;">
													@if($row->value == 6)
														£{{($package_price - (($package_price*$package->semi_annually_discount)/100))}}
													@elseif($row->value == 12)
														£{{($package_price - (($package_price*$package->annually_discount)/100))}}
													@else
														£{{$package_price}}
													@endif
												</span>
												<span style="font-weight:bold">/mo</span>

												<div class="discountDiv-{{$row->value}}">
													<span style="text-decoration:line-through;font-size:14px;">
														<span class="basePrice-{{$row->value}}">£{{$package_price}}</span> /mo
													</span><br>
													<span>On Sale (Save <span class="on_sale_save-{{$row->value}}">50%</span>)</span>
												</div>
											</div>
										@endforeach
									</div>
								</div>
							</th>
						@endif
					</tr>
				</tbody>
			</table>
			<hr style="margin: 15px 0px;" />
			<p style="font-family: inherit;font-weight: 400;color: #111;font-size: 20px;line-height: 2.25rem;margin: 0px;">Select Pricing Period</p>
			<div class="tbl">
				
				@if($package->package_type=='Spacial')
				@foreach($pricing_periods as $row)
				<div class="tbl-row" @if($loop->last) @else style="border-bottom: 1px solid #111;"@endif>
					<div class="tbl-cell">
						<div class="pretty p-default">
							<input type="radio" name="pricing_period" class="pricing_period" value="{{$row->value}}" required="" @if(!$loop->last && $package->name == 'Micro') disabled @elseif($loop->last) checked="" @endif>
							<div class="state p-primary plan_pricing_period_checkbox_design">
								<label class="ml-2" style="font-size: 14px;font-weight: 700;">{{$row->name}}</label>
								
							</div>
						</div>
					</div>
				</div>
				@endforeach
				@else
				@foreach($pricing_periods as $row)
				<div class="tbl-row" @if($loop->last) @else style="border-bottom: 1px solid #111;"@endif>
					<div class="tbl-cell">
						<div class="pretty p-default">
							<input type="radio" name="pricing_period" class="pricing_period" value="{{$row->value}}" required="" @if($loop->last) checked="" @endif>
							<div class="state p-primary plan_pricing_period_checkbox_design">
								<label class="ml-2" style="font-size: 14px;font-weight: 700;">{{$row->name}}</label>
								
							</div>
						</div>
					</div>
					<div class="tbl-cell tbl-cell-time text-right" style="padding: 10px 0px;">
						<span class="lastDiscountPrice-{{$row->value}}" style="font-size: 18px;font-weight: 700;">
							@if($row->value ==6)
							£{{($package_price - (($package_price*$package->semi_annually_discount)/100))}}
							@elseif($row->value ==12)
							£{{($package_price - (($package_price*$package->annually_discount)/100))}}
							@else
							£{{$package_price}}
							@endif
						</span> 
						<span style="font-size: 15px;font-weight: bold;color: #767676!important;">/mo</span>
						<div class="discountDiv-{{$row->value}} d-none">
							<span style="text-decoration: line-through;font-size: 14px;">
								<span class="basePrice-{{$row->value}}">£{{$package_price}}</span> 
								<span>/mo</span>
							</span>
							<br/>
							<span style="font-size: 14px;">On Sale (Save <span class="on_sale_save-{{$row->value}}">50%</span>)</span>
						</div>
					</div>
				</div>
				@endforeach
				@endif

			</div>
		</div>
	</div>
	<div class="col-xl-4">
		<div class="card mt-2" style="padding: 10px;">
			<p style="font-family: inherit;font-weight: 400;color: #111;font-size: 20px;line-height: 2.25rem;margin: 0px;">Order Summary</p>
			<div class="tbl">
				<div class="tbl-row" style="border-bottom: 1px solid #111;">
					<div class="tbl-cell" style="font-size: 14px;font-weight: 700;">{{$package->name}}</div>
					<div class="tbl-cell tbl-cell-time text-right" style="padding: 10px 0px;">
						<input type="hidden" id="net_total_amount" value="0">
						<span id="net_total" style="font-size: 19px;font-weight: 600;">
							£{{round($package_price)}}
						</span><br/>
						<span id="selected_month" style="font-weight: bold;color: #767676!important;font-size: 14px;"></span>
					</div>
				</div>
				<div class="tbl-row" style="border-bottom: 1px solid #111;">
					<div class="tbl-cell" style="font-weight: bold;">Total Users</div>
					<div class="tbl-cell tbl-cell-time text-right" style="padding: 10px 0px;">
						<span style="font-size: 19px;font-weight: 600;" id="total_users">{{$package->num_of_user}}</span>
					</div>
				</div>
				<div class="tbl-row" style="border-bottom: 1px solid #111;">
					<div class="tbl-cell" style="font-weight: bold;">Email</div>
					<div class="tbl-cell tbl-cell-time text-right" style="padding: 10px 0px;">
						<span style="font-size: 18px;font-weight: 700;" id="total_email">{{$package->num_of_email}}</span>
					</div>
				</div>
				{{-- <div class="tbl-row" style="border-bottom: 1px solid #111;">
					<div class="tbl-cell" style="font-size: 14px;font-weight: 700;">Discount</div>
					<div class="tbl-cell tbl-cell-time text-right" style="padding: 10px 0px;">
						@if($package->package_type=='Spacial')
						<span style="font-size: 18px;font-weight: 700;">
							N/A
						</span>
						
						@else
						<span id="discount" style="font-size: 18px;font-weight: 700;">
							£0
						</span>
						@endif
					</div>
				</div> --}}
				<div class="tbl-row" style="border-bottom: 1px solid #111;">
					<div class="tbl-cell" style="font-size: 14px;font-weight: 700;">
						Discount
					</div>
					<div class="tbl-cell tbl-cell-time text-right" style="padding: 10px 0px;">
						@if($package->package_type=='Spacial')
							<input type="number" name="discount" id="discount" value="0" style="width:80px;font-size:18px;font-weight:700;" readonly>
						@else
							<input type="number" name="discount" id="discount" value="0" style="width:80px;font-size:18px;font-weight:700;">
						@endif
					</div>
				</div>
				<div class="tbl-row" style="border-bottom: 1px solid #111;">
					<div class="tbl-cell" style="font-size: 14px;font-weight: 700;">Special Discount</div>
					<div class="tbl-cell tbl-cell-time text-right" style="padding: 10px 0px;">
						@if($package->package_type=='Spacial')
						<span style="font-size: 18px;font-weight: 700;">
							N/A
						</span>
						
						@else
						<span style="font-size: 18px;font-weight: 700;">
							<input type="number" id="spacal_discount" name="spacal_discount" value="0" min="0" style="width: 60px;border:none;font-weight:700;text-align: right;">
						</span>
						@endif
					</div>
				</div>
				<div class="tbl-row">
					<div class="tbl-cell" style="font-size: 14px;font-weight: 700;">Payable Amount</div>
					<div class="tbl-cell tbl-cell-time text-right" style="padding: 10px 0px;">
						<input type="hidden" id="grand_total_amount" value="0">
						<span id="grand_total" style="font-size: 18px;font-weight: 700;">
							£{{round($package_price)}}
						</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
$(document).on('change', '#pricing_period_dropdown', function () {
    let selectedValue = $(this).val();
    $('.pricing_period[value="' + selectedValue + '"]')
        .prop('checked', true)
        .trigger('change');
});

$(function(){
	calculations();
  if($('#additional_user').val() != 0){
	var amount = $('#additional_user').val() * 50;
	$('#total_amount').text(amount);
	calculations();
	additional_calculation('additional_user');
  }

  $('#additional_user').on('change', function(){
    // $('#additional_user').val(replace(/[^0-9\.]/g,''));
	// var num_of_user ="{{ $package->num_of_user }}";
	// var amount = $('#additional_user').val() * 50;
	// $('#total_amount').text(amount);
	// var total = parseInt($('#net_total_amount').val()) + amount;
	// $('#net_total').html('£'+total);
	// $('#total_users').text(parseInt(num_of_user) + parseInt($('#additional_user').val()))
	
	// var grand_amount = parseInt($('#grand_total_amount').val()) + parseInt(amount);
	// $('#grand_total').html('£'+grand_amount);
	calculations();
	additional_calculation('additional_user');
  });

  $('#user-plus').on('click', function(){
      var user_plus = $('#additional_user').val();
      if (user_plus == '') {
        user_plus=0;
      }
      let user = (parseFloat(user_plus) + 1);
      $('#additional_user').val(user);
	  calculations();
      additional_calculation('additional_user');
  });

  $('#user-minus').on('click', function(){
      var user_plus = $('#additional_user').val();
      if (user_plus =='') {
        user_plus=0;
      }
      let user = (parseFloat(user_plus)- 1);

      $('#additional_user').val(user);
	  calculations();
      additional_calculation('additional_user');
  });

  function additional_calculation(val){
	// var pa = "{{$package->name}}";
	// if (pa != 'Pro' || pa != 'Enterprise') {
	// 	console.log('package',"{{$package->name}}");
	// 	var user = $('#additional_user').val();
	// 	var num_of_user ="{{ $package->num_of_user }}";
	
	// 	if (user =='') {
	// 		user=0;
	// 	}
	// 	if (parseInt(user) == 0) {
	// 		$('#user-minus').addClass('d-none');
	// 		// additional_calculation();
	// 	}else{
	// 		$('#user-minus').removeClass('d-none');
	// 	}
	
	// 	var amount = $('#additional_user').val() * 50;
	// 	$('#total_amount').text(amount);
	// 	var total = parseInt($('#net_total_amount').val()) + amount;
	// 	$('#net_total').html('£'+total ? total : 0);
	// 	$('#total_users').text(parseInt(num_of_user) + parseInt($('#additional_user').val()))
		
	// 	var grand_amount = parseInt($('#grand_total_amount').val()) + parseInt(amount);
	// 	$('#grand_total').html('£'+grand_amount);
		
	// }
  }


  $('#plusBtn').on('click', function(){
      var user_plus = $('#add_user_input').val();
      if (user_plus =='') {
        user_plus=0;
      }
      let user = (parseFloat(user_plus) + 1);
      $('#add_user_input').val(user);
      calculations();
  });

  $('#minusBtn').on('click', function(){
      var user_plus = $('#add_user_input').val();
      if (user_plus =='') {
        user_plus=0;
      }
      let user = (parseFloat(user_plus)- 1);
      $('#add_user_input').val(user);
      calculations();
  });

  $('#add_user_input, .pricing_period, #spacal_discount, #discount').on('blur, change', function(){
      calculations();
  });

  

  function calculations(){
      var num_of_user ="{{ $package->num_of_user }}";
      var user = $('#add_user_input').val() ;
      var spacal_discount = $('#spacal_discount').val();
      if (!spacal_discount) {
      	spacal_discount=0;
      }
      if (user =='') {
        user=0;
      }
      if (parseFloat(user) < parseFloat(num_of_user)) {
        $('#minusBtn').addClass('d-none');
        pop_up_msg('Invalid user quantity', 'error');
        $('#add_user_input').val(parseFloat(num_of_user))
        calculations();
      }else if(parseFloat(user) == parseFloat(num_of_user)){
        $('#minusBtn').addClass('d-none');
      }
      else{
        $('#minusBtn').removeClass('d-none');
      }


		var aduser = $('#additional_user').val();
	
		if (aduser =='') {
			aduser=0;
		}
		if (parseInt(aduser) == 0) {
			$('#user-minus').addClass('d-none');
			// additional_calculation();
		}else{
			$('#user-minus').removeClass('d-none');
		}


	  var amount = $('#additional_user').val() ? $('#additional_user').val() * 50 : 0;
	  $('#total_amount').text(amount);
	  console.log(amount);
      var price = "{{ $package_price }}";
      var pricing = $('input[name = "pricing_period"]:checked').val();
      var user_price = "{{ $package->per_user_price }}";
      var per_user_email = "{{ $package->num_of_email/$package->num_of_user }}";
      var semi_annually_discount = "{{ $package->semi_annually_discount }}";
      var annually_discount = "{{ $package->annually_discount }}";
      var total = (parseFloat(user) * parseFloat(user_price)) * parseFloat(pricing) + amount;
      var discount =0;
      if (parseFloat(pricing) >=6 && parseFloat(pricing)<12) {
        discount = (total*parseFloat(semi_annually_discount))/100;
      }else if(parseFloat(pricing)>=12){
        discount = (total*parseFloat(annually_discount))/100;
      }
      if(parseFloat(pricing)>1){
      	$('#selected_month').html(pricing+' Months');
      }else{
      	$('#selected_month').html(pricing+' Month');
      }
	  var add_user = $('#additional_user').val();
      $('#total_users').html(parseInt(user) + parseInt(add_user ? add_user : 0));
      $('#total_email').html((per_user_email*user).toFixed(0));
      $('#discount').html('£'+discount.toFixed(0));
	  
      $('#net_total').html('£'+total.toFixed(0));
      $('#net_total_amount').val(total.toFixed(0));
      $('#grand_total').html('£'+((total-discount)-parseFloat(spacal_discount)).toFixed(0));
	  $('#grand_total_amount').val(((total-discount)-parseFloat(spacal_discount)).toFixed(0));

      let period = JSON.parse('{!! $pricing_periods->toJson() !!}');
      for (const row of period) {
          let baseTotal = (parseFloat(user) * parseFloat(user_price));
          var baseDiscount =0;
          if (parseFloat(row.value) >=6 && parseFloat(row.value)<12) {
            baseDiscount = (baseTotal*parseFloat(semi_annually_discount))/100;
          }else if(parseFloat(row.value)>=12){
            baseDiscount = (baseTotal*parseFloat(annually_discount))/100;
          }
          $('.basePrice-'+row.value).html('£'+(baseTotal.toFixed(2)));
          $('.lastDiscountPrice-'+row.value).html('£'+(baseTotal-baseDiscount).toFixed(2));
          let on_sale_save = (baseDiscount*100)/baseTotal; 
          $('.on_sale_save-'+row.value).html(on_sale_save.toFixed(0)+'%');
          if (baseTotal > (baseTotal-baseDiscount)) {
            $('.discountDiv-'+row.value).removeClass('d-none');
          }

      }
  	}

  	$('#modal_page_footer').hide();
	
	$('.upgrade_plan_submit').on('submit', function(event){
      event.preventDefault();
      ajax_form(this,function(){
          window.location.href = '{{url('billing/invoices')}}';
      });
  	});

});
</script>
@endsection