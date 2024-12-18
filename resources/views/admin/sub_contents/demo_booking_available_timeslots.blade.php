@extends('admin.sub_contents.base')

@section('main')

	<style>
		.time-slot{
			font-size: 12px;
			border: 0.5px solid #ddd;
			border-radius: 10px;
			/*box-shadow: 2px 1px 0px #bbb;*/
		}

		.time-slot-booked{
			font-size: 12px;
			border: 0.5px solid #ddd;
			border-radius: 10px;
			/*box-shadow: 2px 1px 0px #bbb;*/
			background-color: #ffc107;
			color: black;
		}

		.time-slot-confirmed{
			background-color: #28a745;
			font-size: 12px;
			border: 0.5px solid #ddd;
			border-radius: 10px;
			color: white;
		}

	</style>


	<div class="card">
		<div class="card-header">
			Time Slots
		</div>
		<div class="card-body" style="padding: 10px;">
			<div class="form-row">
			@foreach($time_slots as $key=>$value)

				@php($time_slot=$available_time_slots->where('time_slot_id', $key)->whereIn('status', ['booked', 'confirmed'])->first())

				<div class="col-md-4">

					<div class="@if($available_time_slots->where('time_slot_id', $key)->where('status', 'booked')->isNotEmpty()) time-slot-booked @elseif($available_time_slots->where('time_slot_id', $key)->where('status', 'confirmed')->isNotEmpty()) time-slot-confirmed @else time-slot @endif m-1 hand text-center pt-1 @if($available_time_slots->contains('time_slot_id', $key)) row-active timeslot-selected @endif" data-timeslot-id="{{ $key }}" data-booking-id="{{ cn($time_slot, 'demo_booking_id', '') }}">
						<strong>{{ $value }}</strong>
					</div>

				</div>

			@endforeach
			</div>
			<hr style="margin-top: 6px; margin-bottom: 6px;">

			{{-- <div class="form-row">
				<div class="col text-center">
			    <div class="pretty p-default p-curve">
			        <input type="radio" name="apply_time_slots" value="selected" checked="checked" />
			        <div class="state p-primary-o">
			            <label>Selected</label>
			        </div>
			    </div>

			    <div class="pretty p-default p-curve">
			        <input type="radio" name="apply_time_slots" value="cleared" />
			        <div class="state p-success-o">
			            <label>Deselected</label>
			        </div>
			    </div>
			    </div>
			</div> --}}

			<div class="form-row">
				<div class="col mt-2">
					<button id="apply_time_slots_for_all_assigned_countries" type="button" class="btn btn-info btn-sm btn-block">
					Apply for all countires
					</button>
				</div>
				<div class="col mt-2">
					<button id="apply_time_slots_for_all_selected_dates" class="btn btn-warning btn-sm btn-block">
						Apply for all selected dates
					</button>
				</div>
			</div>
		</div>
	</div>


	<script>
	$(function(){

		$('.time-slot').on('click', function(){

			var self=$(this);
			self.toggleClass('row-active');
			self.toggleClass('timeslot-selected');

			form_data={
				_token: "{{ csrf_token() }}",
				checked: self.hasClass('row-active'),
				selected_date: "{{ $selected_date }}",
				country_id: {{ $country->id }},
				time_slot_id: self.data('timeslotId')
			};

			var url="{{ route('admin.ajax-post', ['name'=>'save_demo_booking_available_timeslot']) }}";

			$.post(url, form_data, function(res){

				pop_up_msg(res.msg);

			}).fail(function(err){

				pop_up_msg(err_msg(err), 'error', function(){
					self.toggleClass('row-active');
				});

			});

		});

		$('.time-slot-booked, .time-slot-confirmed').on('click', function(){

			var self=$(this);
			var booking_id=self.data('bookingId');

			if(booking_id){
				window.open("{{ url('admin/demo-booking/list') }}"+`/${booking_id}/details`, '_blank');
			}

		});

		$('#apply_time_slots_for_all_selected_dates').on('click', function(){

			var selected_dates=[];

			$('.single-date').each(function(){
				selected_dates.push($(this).data('singleDate'));
			});

			var selected_time_slots=[];

			$('.timeslot-selected').each(function(){
				selected_time_slots.push($(this).data('timeslotId'));
			});

			if(selected_time_slots.length==0){
				pop_up_msg('Please select a time slot first.', 'error');
				return false;
			}

			form_data={
				selected_dates: selected_dates,
				selected_time_slots: selected_time_slots,
				_token: "{{ csrf_token() }}",
				country_id: {{ $country->id }}
			};

			var url="{{ route('admin.ajax-post', ['name'=>'apply_time_slots_for_all_selected_dates']) }}";

		    swal({
		      title: "Apply selected time slot for all selected dates.",
		      text: "Press Yes to confirm or No to cancel.",
		      type: "warning",
		      showCancelButton: true,
		      confirmButtonClass: "btn-warning",
		      confirmButtonText: "Yes",
		      cancelButtonText: "No",
		      closeOnConfirm: true,
		      closeOnCancel: true
		    }, function(isConfirm){

		      if(isConfirm){

		        $.post(url, form_data).done(function(res){

		        	pop_up_msg(res.msg);

		        }).fail(function(error){

		            pop_up_msg(err_msg(error), 'error');

		        });

		      }

		    });

		});

		$('#apply_time_slots_for_all_assigned_countries').on('click', function(){

			var selected_dates=[];

			$('.single-date').each(function(){
				selected_dates.push($(this).data('singleDate'));
			});

			var selected_time_slots=[];

			$('.timeslot-selected').each(function(){
				selected_time_slots.push($(this).data('timeslotId'));
			});

			if(selected_time_slots.length==0){
				pop_up_msg('Please select a time slot first.', 'error');
				return false;
			}

			form_data={
				selected_dates: selected_dates,
				selected_time_slots: selected_time_slots,
				_token: "{{ csrf_token() }}",
				country_id: {{ $country->id }}
			};

			var url="{{ route('admin.ajax-post', ['name'=>'apply_time_slots_for_all_assigned_countries']) }}";

		    swal({
		      title: "Apply selected time slot for all assigned countries.",
		      text: "Press Yes to confirm or No to cancel.",
		      type: "warning",
		      showCancelButton: true,
		      confirmButtonClass: "btn-info",
		      confirmButtonText: "Yes",
		      cancelButtonText: "No",
		      closeOnConfirm: true,
		      closeOnCancel: true
		    }, function(isConfirm){

		      if(isConfirm){

		        $.post(url, form_data).done(function(res){

		        	pop_up_msg(res.msg);

		        }).fail(function(error){

		            pop_up_msg(err_msg(error), 'error');

		        });

		      }

		    });

		});

	});
	</script>

@endsection