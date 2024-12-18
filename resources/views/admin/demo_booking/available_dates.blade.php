@extends('admin.layouts.admin')

@push('css-head')

<link rel="stylesheet" href="{{ asset('assets/custom/select2/css/select2.css') }}">
{{-- <link rel="stylesheet" href="{{ asset('vendor/pick-hours-availability-calendar/css/mark-your-calendar.css') }}"> --}}

<link rel="stylesheet" href="{{ asset('assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">

<style>

	.control-panel .page-content {
		padding-right: 16px;
	}

	.row-active{
		background-color: #569FF7;
		color: #fff;
	}

</style>
@endpush

@section('content')

<div class="page-content">
	<div class="container-fluid">

    <section class="card">
    	<div class="card-header">
    		Demo Booking Available Dates
    	</div>
    	<div class="card-body">

    		<div class="form-row">
    			<div class="form-group col-md-5">
    				<label for="country">Select Country</label>
    				<select class="form-control" name="country" id="country">
    					<option value="" selected="" disabled="">Select Country</option>
    				@foreach($countries as $id=>$name)
    					<option value="{{ $id }}">{{ $name }}</option>
    				@endforeach
    				</select>
    			</div>
    		</div>

    		<div id="calender-div" class="form-row hidden">
    			<div class="col">

						<div class="card">
						  <div class="card-header">
						    Select Date
						  </div>
							
							<div class="card-body calender-card">
								<input type="text" class="calender hidden"/>
							</div>

    				{{-- <div id="calender-time-marker"></div> --}}
    				
    			</div>

    		</div>


    		<div class="col">
					<div class="card">
					  <div class="card-header">
					    Selected Dates
					  </div>
						<ul id="list_of_selected_dates" class="list-group list-group-flush">
							<li class='list-group-item d-flex justify-content-between align-items-center text-danger'>Found no selected date for this month.</li>
					  </ul>
					</div>    			
    		</div>

    		<div class="col">
    			<div class="row">
    				<div id="time_slots_placeholder" class="col"> 					
    				</div>
    			</div>
    			<div class="row">
    				<div id="demo_booking_details_placeholder" class="col">		
    				</div>
    			</div>
    		</div>

    	</div>
    </section>

  </div><!--.container-fluid-->
</div><!--.page-content-->
@endsection

@push('scripts')

@js('moment/min/moment.min.js')

<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js') }}"></script>
{{-- <script src="{{ asset('vendor/pick-hours-availability-calendar/js/mark-your-calendar.js') }}"></script> --}}

<script src="{{ asset('assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>

<script>

function append_list(row){

	if(row){

		$('#list_of_selected_dates').append("<li class='list-group-item hand single-date d-flex justify-content-between align-items-center' data-single-date='"+moment(row).format("DD-MM-YYYY")+"'>"+moment(row).format("DD MMM YYYY")+"</li>");

		//+"<span class='badge badge-primary badge-pill'>B</span></li>"
	}else{

		$('#list_of_selected_dates').empty().append("<li class='list-group-item d-flex justify-content-between align-items-center text-danger'>Found no selected date for this month.</li>");

	}

}

function redraw_list(instance){

  var current_month=(instance.currentMonth+1)+"-"+instance.currentYear;

  var first_date=moment(current_month, "M-YYYY").clone().startOf('month');
  var last_date=moment(current_month, "M-YYYY").clone().endOf('month');

  $('#list_of_selected_dates, #time_slots_placeholder').empty();

  var date_exists_for_selected_month=false;

  instance.selectedDates.forEach(function(row){

    if((moment(row).isAfter(first_date) && moment(row).isBefore(last_date)) || moment(row).isSame(first_date) || moment(row).isSame(last_date)){

      append_list(row);

      if(!date_exists_for_selected_month){
        date_exists_for_selected_month=true;
      }

    }

  });

  if(!date_exists_for_selected_month){
    append_list(null);
  }

}


$(function(){

	//$('#country').select2();

	var calender=$(".calender").flatpickr({
		// minDate: 'today',
		mode: 'multiple',
    inline: true,
    onChange: function(selectedDates, dateStr, instance){

      redraw_list(instance);

    },
    onMonthChange: function(selectedDates, dateStr, instance){

      console.log(selectedDates);

      var country_id=$('#country').val();
      var url="{{ route('api.v1.admin.get-ajax', ['name'=>'fetch_demo_booking_available_dates', 'api_token'=>$api_token]) }}";

      var query_string={
        country_id: country_id,
        current_month: instance.currentMonth+1,
        current_year: instance.currentYear
      };

      $('#list_of_selected_dates, #time_slots_placeholder').empty();

      wait_me($('.calender-card'));

      $.get(url, query_string, function(res){

        var selected_dates=res.selected_dates;

        if(selected_dates.length){
          $('#list_of_selected_dates').empty();
          instance.setDate(selected_dates);
        }

        redraw_list(instance);

      }).fail(function(err){

        pop_up_msg(err_msg(err), 'error');

      }).always(function(){
        wait_me($('.calender-card'), 'hide');
      });

    }, //End of event on onMonthChange
    onYearChange:function(selectedDates, dateStr, instance){

      var country_id=$('#country').val();
      var url="{{ route('api.v1.admin.get-ajax', ['name'=>'fetch_demo_booking_available_dates', 'api_token'=>$api_token]) }}";

      var query_string={
        country_id: country_id,
        current_month: instance.currentMonth+1,
        current_year: instance.currentYear
      };

      $('#list_of_selected_dates, #time_slots_placeholder').empty();

      wait_me($('.calender-card'));

      $.get(url, query_string, function(res){

        var selected_dates=res.selected_dates;

        if(selected_dates.length){
          $('#list_of_selected_dates').empty();
          instance.setDate(selected_dates);
        }

        redraw_list(instance);

      }).fail(function(err){

        pop_up_msg(err_msg(err), 'error');

      }).always(function(){
        wait_me($('.calender-card'), 'hide');
      });

    } //End of event onYearChange

	});

	$('#country').on('change', function(){

		var country_id=$(this).val();
		var url="{{ route('api.v1.admin.get-ajax', ['name'=>'fetch_demo_booking_available_dates', 'api_token'=>$api_token]) }}";

    var query_string={
      country_id: country_id,
      current_month: calender.currentMonth+1,
      current_year: calender.currentYear
    };

		$('#list_of_selected_dates, #time_slots_placeholder').empty();

		$.get(url, query_string, function(res){

			var selected_dates=res.selected_dates;

			if(selected_dates.length){
				$('#list_of_selected_dates').empty();
        calender.setDate(selected_dates);
			}else calender.clear();

			selected_dates.forEach(function(row){

    			append_list(row);

			});

		}).fail(function(err){

			pop_up_msg(err_msg(err), 'error');

		});

		if(country_id){
			$('#calender-div').removeClass('hidden');
		}

	});

	$('#list_of_selected_dates').on('click', '.single-date', function(){

		var self=$(this);

		$('.single-date').removeClass('row-active');
		self.addClass('row-active');

		var selected_date=self.data('singleDate');
		var country_id=$('#country').val();

		var url="{{ route('admin.sub-content', ['name'=>'demo_booking_available_timeslots']) }}?country_id="+country_id+"&selected_date="+selected_date;

		fetch_sub_content('#time_slots_placeholder', url);

	});

});
</script>
@endpush

