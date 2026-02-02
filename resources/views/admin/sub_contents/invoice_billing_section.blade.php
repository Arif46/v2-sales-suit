@extends('admin.sub_contents.base')

@section('main')
@php
    if (in_array($package->id, [2,3])) {
        $pricingPeriods = range(1,12);
    } elseif ($package->id == 6) {
        $pricingPeriods = [3,6,12];
    } else {
        $pricingPeriods = [];
    }
@endphp
<div class="row">
	@php 
		$package_price = $package->num_of_user * $package->per_user_price; 
		$is_special_package = $package->id == 6;
	@endphp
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
						@if($package->id != 6)
						<th style="position: relative;padding-top: 0px !important;">
							<small class="text-muted" style="width: 75px;">Min. users</small>
							<b style="font-size: 13px;">
								@if($package->package_type=='Spacial')
									<input class="input-group-field" type="number" name="add_user" value="{{$package->num_of_user}}" min="0" id="add_user_input" readonly="" style="border: none;font-weight: 700;width: 75px;">
								@else
									{{$package->num_of_user}}
								@endif
							</b>
						</th>
						@endif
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
					@php
						$colspan = $package->package_type != 'Spacial' ? 4 : 5;
					@endphp
					<tr>
						{{-- @if($package->package_type != 'Spacial') --}}
							<th colspan="4">
								<div style="display: flex; align-items: center; gap: 20px; margin-top: 5px;">
									<div style="flex: 0 0 auto; font-size: 14px; font-weight: 800;">
										Total Users:
									</div>
									<div style="flex: 0 0 auto;">
										<div class="input-group plus-minus-input" style="display: flex; align-items: center;">
											
											<!-- Minus Button -->
											@if($package->package_type != 'Spacial')
												<span class="button hollow circle d-none" id="minusBtn" style="cursor: pointer; padding: 5px;">
													<i class="fa fa-minus" aria-hidden="true"></i>
												</span>
											@endif

											<!-- Input Field -->
											<input class="input-group-field" readonly type="number" name="add_user" value="{{ $package->num_of_user ?? 0 }}" min="0" id="add_user_input" 
												style="width: 40px; text-align: center; font-size: 14px; margin: 0 5px; border-radius: 4px;"/>

											<!-- Plus Button -->
											@if($package->package_type != 'Spacial')
												<span class="button hollow circle" id="plusBtn" style="cursor: pointer; padding: 5px;">
													<i class="fa fa-plus" aria-hidden="true"></i>
												</span>
											@endif 
										</div>
									</div>
									<!-- Pricing Period Dropdown -->
									{{-- <div style="flex: 1 1 auto; max-width: 220px;">
										<select class="form-control" name="pricing_period" id="pricing_period_dropdown">
											<option value="" disabled selected>Pricing Period</option>
											@if($package->package_type == 'Spacial')
												@foreach($pricing_periods as $row)
													<option value="{{ $row->value }}"
														@if(!$loop->last && $package->name == 'Micro') disabled @endif
														@if($loop->last) selected @endif
														data-name="{{ $row->name }}"
													>
														{{ $row->name }}
													</option>
												@endforeach
											@else
												@foreach($pricing_periods as $row)
													<option
														value="{{ $row->value }}"
														@if($loop->last) selected @endif
														data-name="{{ $row->name }}"
													>
														{{ $row->name }} 
													</option>
												@endforeach
											@endif
										</select>
									</div> --}}

									<div style="display: flex; align-items: center; gap: 15px;">
									<div style="flex: 0 0 auto; font-size: 14px; font-weight: 800;">
										Pricing Period (Month):
									</div>
									<div style="flex: 0 0 auto;">
										<select class="form-control" name="pricing_period" id="pricing_period_dropdown" style="flex:1; height: 30px !important; padding: 5px;">
											{{-- <option value="" disabled selected>Pricing Period</option> --}}
											@foreach($pricingPeriods as $period)
												<option value="{{ $period }}">{{ $period }}</option>
											@endforeach
										</select>
									</div>

									{{-- <div style="flex: 1 1 auto; max-width: 220px; display: flex; align-items: center; gap:38px;">
										<select class="form-control" name="pricing_period" id="pricing_period_dropdown" style="flex:1;">
											<option value="" disabled selected>Pricing Period</option>
											@foreach($pricingPeriods as $period)
												<option value="{{ $period }}">{{ $period }}</option>
											@endforeach
										</select>
										<span>Month</span>
									</div> --}}
								</div>
							</th>
						{{-- @endif --}}
					</tr>
				</tbody>
			</table>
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
						<strong> £ </strong><input type="number" name="discount" id="discount" 
							value="0" min="0" style="width:80px;font-size:18px;font-weight:700; text-align: end">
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
 
$(document).ready(function(){
	
    // Global variable to store selected pricing period
    var pricingVal = null;

    // Dropdown change event
    $(document).on('change', '#pricing_period_dropdown', function () {
        pricingVal = parseInt($(this).val()); 
        // Sync with radio buttons if you have any
        $('.pricing_period').prop('checked', false);
        $('.pricing_period[value="' + pricingVal + '"]')
            .prop('checked', true)
            .trigger('change');

        // Recalculate totals
        calculations();
    });

    // Prevent clicking on radio buttons
    $('.pricing_period').on('click', function(e){
        e.preventDefault();
        return false;
    });

    // Plus/Minus for additional users
    $('#user-plus').on('click', function(){
        var adUser = parseFloat($('#additional_user').val() || 0);
        adUser += 1;
        $('#additional_user').val(adUser);
        calculations();
    });

    $('#user-minus').on('click', function(){
        var adUser = parseFloat($('#additional_user').val() || 0);
        adUser -= 1;
        if(adUser < 0) adUser = 0;
        $('#additional_user').val(adUser);
        calculations();
    });

    // Plus/Minus for main users
    $('#plusBtn').on('click', function(){
        var mainUser = parseFloat($('#add_user_input').val() || 0);
        mainUser += 1;
        $('#add_user_input').val(mainUser);
        calculations();
    });

    $('#minusBtn').on('click', function(){
        var mainUser = parseFloat($('#add_user_input').val() || 0);
        mainUser -= 1;
        if(mainUser < 1) mainUser = 1; // Minimum allowed users
        $('#add_user_input').val(mainUser);
        calculations();
    });

    // Recalculate when inputs change
    $('input[name="pricing_period"], #add_user_input, #additional_user, #spacal_discount, #discount').on('change keyup', function(){
        calculations();
    });

    function calculations(){
        var minUser = parseFloat("{{ $package->num_of_user }}");
        var user = parseFloat($('#add_user_input').val() || 0);
        var adUser = parseFloat($('#additional_user').val() || 0);
        var spacal_discount = parseFloat($('#spacal_discount').val() || 0);
        var discount_input = parseFloat($('#discount').val() || 0);
		var price = "{{ $package_price }}";
        var pricing = $('input[name = "pricing_period"]:checked').val();
        var user_price = parseFloat("{{ $package->per_user_price }}");
        var per_user_email = parseFloat("{{ $package->num_of_email/$package->num_of_user }}");
        var semi_annually_discount = parseFloat("{{ $package->semi_annually_discount }}");
        var annually_discount = parseFloat("{{ $package->annually_discount }}");

        // Ensure main user minimum
        if(user < minUser) user = minUser;
        $('#add_user_input').val(user);

        // Toggle minus buttons visibility
        if(user <= minUser) $('#minusBtn').addClass('d-none'); else $('#minusBtn').removeClass('d-none');
        if(adUser <= 0) $('#user-minus').addClass('d-none'); else $('#user-minus').removeClass('d-none');

        // Additional user cost 
        // Base total
        var baseTotal = 0;

        
		var packageId = parseInt("{{ $package->id }}"); // Package ID from Blade
 

		// Additional user cost
		var additional_amount = adUser * 50;

		if(packageId === 6) {
			// Package 6 (Micro) pricing
			if(pricingVal === 3) baseTotal = 75;
			else if(pricingVal === 6) baseTotal = 149;
			else if(pricingVal === 12) baseTotal = 299;
			else baseTotal = 0;
		} else {
			// Packages 2 & 3: Total = (user count * per user price * months) + additional users
			var months = pricingVal || 1; // fallback to 1 month
			baseTotal = (user * user_price * months) + additional_amount;
		}


        // Discount logic
        var discount = 0;
        if("{{ $package->package_type }}" === 'Spacial'){
            discount = discount_input; // Use input value
        } else {
            discount = discount_input;
        }

        // Update UI
        $('#total_users').html(user + adUser);
        $('#total_email').html((per_user_email*user).toFixed(0));
        $('#total_amount').text(additional_amount);
        $('#net_total').html('£'+baseTotal.toFixed(2));
        $('#net_total_amount').val(baseTotal.toFixed(2));
        $('#grand_total').html('£'+(baseTotal - discount - spacal_discount).toFixed(2));
        $('#grand_total_amount').val((baseTotal - discount - spacal_discount).toFixed(2));

        // Update selected month display
        if(pricingVal) $('#selected_month').html(pricingVal + ' Month'); else $('#selected_month').html('');
    }

    calculations(); // Initial call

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