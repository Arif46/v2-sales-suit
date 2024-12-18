@extends('admin.sub_contents.base')

@section('main')
<div class="row">
	<div class="col-xl-12">
		<div class="card mt-2" style="padding: 10px;">
			<table class="table table-bordered table-hover upgrade_plan_upper_table_design">
				<tbody>
					<tr>
						<th style="position: relative;padding-top: 0px !important;">
							<small class="text-muted">
                                @if($add_on_val == 'Email') Email Quantity @else User Quantity @endif
                            </small>
						</th>
						<th style="position: relative;padding-top: 0px !important;">
							<small class="text-muted">Month</small>
							
						</th>
						<th style="position: relative;padding-top: 0px!important;">
							<small class="text-muted">Unit Price
                            </small>
							
						</th>
						<th style="position: relative;padding-top: 0px !important;">
							<small class="text-muted">Total Price</small>
							
						</th>
                        <th style="position: relative;padding-top: 0px !important;">
							<small class="text-muted">Discount</small>
							
						</th>
					</tr>
                    <tr>
                        <td>
                            @if($add_on_val == 'Email') 
                                <select name="quantity" id="" class="form-control quantity">
                                    <option value="" disabled selected="selected">Select Quantity</option>
                                    @for($i=1000; $i<=10000; $i+=1000)
                                        <option value="{{$i}}">{{$i}}</option>
                                    @endfor
                                </select>
                            @else 
                                <input type="number" class="form-control quantity" name="quantity">
                            @endif
                            <!-- <input type="number" class="form-control quantity" name="quantity"> -->
                        </td>
                        <td>
                            @if($add_on_val == 'Email') 
                                <input name="months" class="form-control months" type="text" value="1" placeholder="" readonly>
                            @else 
                                <select name="months" id="" class="form-control months">
                                    @for($i=1; $i<=12; $i++)
                                        <option value="{{$i}}">{{$i}} Month(s)</option>
                                    @endfor
                                </select>
                            @endif
                        </td>
                        <td>
                            £<span class="per_unit_span">0.00</span><br>
                            <span class="text-danger" style="font-size: 12px;">( Per <span class="unit_quantity_span">00</span> @if($add_on_val=='User') Users @else Emails @endif)</span>
                        </td>
                        <td>
                            <input type="hidden" value="" class="total_val" name="total_val">
                            <input type="hidden" class="unit_quantity" name="unit_quantity" value="{{$unit_info->unit}}">
                            <input type="hidden" class="unit_amount" name="unit_amount" value="{{$unit_info->unit_price}}">
                            <b>£<span class="total-span">0.00</span></b>
                        </td>
                        <td>
                            <input type="number" class="addon_discount text-right form-control" name="discount">
                        </td>
                    </tr>
				</tbody>
			</table>
            <textarea name="remarks" class="form-control mt-2" cols="1" placeholder="Enter Remarks" rows="1"></textarea>
		</div>
	</div>
	
</div>

<script>
$(function(){
    var per_unit = $('.unit_amount').val();
    var per_unit_quantity = $('.unit_quantity').val();
    $('.per_unit_span').html(per_unit);
    $('.unit_quantity_span').html(per_unit_quantity);

    calculation();

    function calculation(){
        var quantity = $('.quantity').val()>0?$('.quantity').val():0;
        var months = $('.months').val();
        var addon_discount = $(".addon_discount").val();
        var total = 0;
        if(quantity > 0){
            var total = (quantity/per_unit_quantity)*months*per_unit;
        }else{
            total = 0;
        }

        if(addon_discount > -1 && total >= addon_discount){
            total = total - addon_discount;
        }else{
            $(".addon_discount").val('');
        }
       
        
        // alert(total);
        $('.total_val').val(total);
        $('.total-span').html(total);
    }

    $('.quantity').on('change', function(){
        calculation();
    });

    $('.quantity').on('keyup', function(){
        calculation();
    });

    $('.months').on('change', function(){
        calculation();
    });

    $('.addon_discount').on('keyup', function(){
        calculation();
    });

    $('.upgrade_plan_submit').on('submit', function(event){
      event.preventDefault();
      ajax_form(this,function(){
          //window.location.href = '{{url('billing/invoices')}}';
      });
  	});
});
</script>
@endsection