@extends('frontend.layouts.master')
@push('css')
<link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">

@css('flatpickr/dist/flatpickr.min.css')

<style type="text/css">
  @media only screen and (max-width: 600px) {
    .form {
      margin-top: 30px;
    }
    .book_demo .second_part .left{
      margin: 30px 0;
    }
    .book_demo .second_part .right{
      margin-bottom: 30px;
    }
    .book_demo .second_part .right .inner_right{
      margin-top: 30px;
    }
    .book_demo .second_part .button_part{
      margin-top: 0 !important;
    }
  }

  .book_demo .first_part .left .section-head .second_line_title{
    color: #0b0146;
    text-transform: uppercase;
    margin-bottom: 30px;
  }
  .book_demo .first_part .left .section-head{
    text-align: left;
    margin-bottom: 30px;
  }
  .book_demo .first_part .left .content ul li{
    list-style-type: circle;
    margin-left: 20px;
  }
  .book_demo .first_part .right .demo_form{
    background: #eae7e7;
    padding: 20px;
    border-radius: 6px;
  }
  .book_demo .first_part .right .demo_form .phone_number_part .country_code{
    border-right: none;
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
  }
  .book_demo .first_part .right .demo_form .phone_number_part .phone_number{
    border-left: none;
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
    height: calc(2.25rem + 2px);
  }
  .book_demo .first_part .right .demo_form .form-check label::before{
    position: inherit;
    font-size: unset;
    margin-right: 5px;
  }
  .book_demo .first_part .right .demo_form .form_group_design{
    background: #fff;
    border-radius: 4px;
    padding: 10px 10px 10px;
  }
  .book_demo{
    padding: 30px 0 40px;
  }
  .form_group_design .form-control{
    border: none;
    padding: 0;
    font-weight: 700;
    font-size: .845rem;
  }
  .form_group_design .form-control:focus{
    border: none;
    padding: 0;
    box-shadow: 0 3px 6px -4px rgb(0 0 0 / 16%), 0 2px 0 rgb(0 0 0 / 23%);
    border-radius: 0 !important;
  }
  .form_group_design label{
    margin-bottom: 0;
  }
  .book_demo .second_part .left, .book_demo .second_part .right{
    border: 1px solid #f2f3f5;
    padding: 20px;
  }
  .book_demo .second_part .left .user_name{
    text-transform: uppercase;
    color: #0b0146
  }
  .book_demo .second_part .left ul li{
    list-style-type: circle;
    margin-left: 20px;
    line-height: 2;
  }
  .book_demo .second_part .right .header{
    border-bottom: 1px solid #f2f3f5;
    padding: 0 0 15px;
  }
  .book_demo .second_part .right .header h5{
    color: #0b0146;
    text-transform: uppercase;
    font-size: 1rem;
    margin-bottom: 0;
  }
  /*.book_demo .second_part .right .inner_left .flatpickr-calendar.inline{
    width: 100%;
  }
  .book_demo .second_part .right .inner_left .flatpickr-days{
    width: 100%;
  }
  .book_demo .second_part .right .inner_left .dayContainer{
    width: 100%;
    max-width: 100%;
  }*/
  .book_demo .second_part .right .inner_left ul li{
    list-style-type: circle;
    margin-left: 20px;
  }
  .book_demo .second_part .right .inner_right .btn-group{
    display: inline-block !important;
  }
  .book_demo .second_part .right .inner_right .btn-group .btn{
    border-radius: 6px !important;
    margin-bottom: 7px;
    width: -webkit-fill-available;
    padding: 4px 16px;
    font-size: small;
    color: #0b0146;
    background: #fff;
    border: 1px solid #0b0146;
    font-weight: 500;
  }
  .book_demo .second_part .right .inner_right .btn-group .active_time{
    color: #fff;
    background: #0b0146;
    border: 1px solid #0b0146;
  }
  .book_demo .second_part .button_part{
    margin-top: 30px;
  }
  .book_demo .second_part .button_part .col-md-8{
    padding: 0 30px;
  }

  .book_demo .first_part .left .top_img{
    width: 70%;
  }
</style>
@endpush
@section('content')

<section class="section book_demo">
  <form id="demo-booking-form" action="{{ route('api.v1.home.post-ajax', ['name'=>'save_demo_booking']) }}" class="form" method="POST">
    <input id="timezone" type="hidden" value="" name="timezone"/>
    <input id="timeslot" type="hidden" value="" name="timeslot"/>
  <div class="container">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="row first_part">
              <div class="col-md-6 left">
                
                  <img src="{{ asset('assets/custom/img/book_a_demo.gif') }}" class="img-responsive top_img">
                
                <div class="section-head">
                  <h2 class="mb-0">Book a Demo of</h2>
                  <h2 class="second_line_title">SAMS CRM Now!!</h2>
                  <strong>SAMS CRM offers a full suite of features and tools to help at every stage of your student admission process.</strong>
                 </div>
                 <div class="content">
                  <p>Book a demo now to:</p>
                   <ul>
                      <li>Receive an overview of SAMS Global’s platform from a product expert</li>
                      <li>Discuss your admission goals and explore tools to advance them</li>
                      <li>Get pricing based on your needs</li>
                    </ul>
                 </div>
              </div>
              <div class="col-md-6 right">
                
                  <div class="demo_form">
                    <div class="form-row">
                      <div class="form-group col-md-12 form_group_design">
                        <label for="first_name">First Name</label>
                        <input name="first_name" type="text" class="form-control" placeholder="First Name">
                      </div>
                      <div class="form-group col-md-12 form_group_design">
                        <label for="last_name">Last Name</label>
                        <input name="last_name" type="text" class="form-control" placeholder="Last Name">
                      </div>
                      <div class="form-group col-md-12 form_group_design">
                        <label for="company_name">Company Name</label>
                        <input name="company_name" type="text" class="form-control" placeholder="Company Name">
                      </div>
                      <div class="form-group col-md-12 form_group_design">
                        <label for="email">Email</label>
                        <input name="email" type="email" class="form-control" placeholder="Email">
                      </div>
                      <div class="form-group col-md-12 phone_number_part form_group_design">
                        <label for="phone">Phone Number</label>
                        <div class="form-row">
                          <div class="form-group col-md-3 col-3 pr-0 mb-0">
                            <div class="selectbox">
                              <select id="phone_country_id" name="phone_country_id" class="form-control country_code">
                                <option value="" selected="" disabled="">Select Code</option>
                                @foreach($countires as $row)
                                <option value="{{ $row->id }}" title="{{ $row->name }}">+{{ $row->calling_code }} ({{ $row->iso_3166_2 }})</option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                          <div class="form-group col-md-9 col-9 pl-0 mb-0">
                            <input name="phone" type="text" class="form-control phone_number" placeholder="Phone Number">
                          </div>
                        </div>
                      </div>
                      <div class="form-group col-md-12 form_group_design">
                        <label for="country">Country</label>
                        <div class="selectbox">
                          <select id="country" name="country" class="form-control">
                            <option value="" selected="" disabled="">Select Country</option>
                            @foreach($countires as $row)
                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="form-group col-md-12 text-center mt-2">
                        <div class="form-check">
                          <input name="terms_and_services" class="form-check-input" type="checkbox" value="1" id="flexCheckChecked">
                          <label class="form-check-label" for="flexCheckChecked">
                            I accept <a href="{{ url('data-processing-agreement') }}">SAMS Global’s</a> terms and services.
                          </label>
                        </div>
                      </div>
                      <div class="form-group col-md-12 text-center">
                        <button type="button" class="btn btn-primary btn-submit next_btn">Next</button>
                      </div>
                    </div>
                  </div>
              
              </div>
            </div>

            <div class="row second_part d-none">
              <div class="col-md-4">
                <div class="left">
                  <h4 id="subscriber_name" class="user_name">
                    Not Specified
                  </h4>
                  <ul>
                    <li id="view_company_name">Not Specified</li>
                    <li id="view_email_address">Not Specified</li>
                    <li>
                      <span id="view_calling_code"></span>
                      <span id="view_phone_number">Not Specified</span>
                    </li>
                    <li id="view_country_name">Not Specified</li>
                  </ul>
                  {{-- <ul class="mt-5">
                    <li>
                      <strong id="view_current_date">
                        Not Specified
                      </strong>
                    </li>
                    <li>
                      <strong>
                        <span id="view_current_time">
                          Not Specified
                        </span> |
                      </strong>
                      <span class="view_timezone">Not Specified</span>
                    </li>
                  </ul> --}}
                </div>
              </div>
              <div class="col-md-8">
                <div class="right">
                  <div class="header">
                    <h5>Select Date & Time</h5>
                  </div>
                  <div class="row pt-3">
                    <div class="col-md-7 inner_left">
                      <div class="input-group dateNicon">
                          <input type="text" class="form-control d-none" name="demo_date" id="demo_date" autocomplete="off">
                      </div>
                      <ul class="mt-4">
                        <li>
                          <strong class="view_timezone">
                            Not Specified
                          </strong>
                          (Local Timezone)
                        </li>
                      </ul>
                    </div>
                    <div class="col-md-5 inner_right">
                      <div id="timeslots_placeholder" class="btn-group">
                        <span class='text-warning'>Please select a date for available time slot list!</span>
                        {{-- <button type="button" class="btn">09.00 AM</button>
                        <button type="button" class="btn">10.00 AM</button>
                        <button type="button" class="btn">11.00 AM</button>
                        <button type="button" class="btn active_time">12.00 AM</button>
                        <button type="button" class="btn">01.00 PM</button>
                        <button type="button" class="btn">02.00 PM</button>
                        <button type="button" class="btn">03.00 PM</button>
                        <button type="button" class="btn">04.00 PM</button>
                        <button type="button" class="btn">05.00 PM</button> --}}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-12 button_part">
                <div class="row">
                  <div class="col-md-4"></div>
                    <div class="col-md-8">
                      <button type="button" class="btn btn-primary btn-submit prev_btn">Previous</button>
                      <button type="submit" class="btn btn-primary btn-submit">Submit</button>
                    </div>
                </div>
              </div>
            </div>
        </div>
    </div>
  </div>
  </form>
</section>

@endsection

@push('js')

<script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>
@js('flatpickr/dist/flatpickr.min.js')

<script>
$(function(){

  $('#timezone').val(moment.tz.guess());
  $('.view_timezone').html(moment.tz.guess());

  //1 February 2021, Monday
  //$('#view_current_date').html(moment().format('DD MMMM YYYY, dddd'));
  //$('#view_current_time').html(moment().format('LT'));

  $('.select2').select2();

  var demo_date=$("#demo_date").flatpickr({
    dateFormat: "Y-m-d",
    inline: true,
    minDate: 'today',
    onChange:function(selectedDates, dateStr, instance){

      var query_string={
          country_id: $('#country').val(),
          timezone: $('#timezone').val(),
          date_str: dateStr
      };

      var url="{{ route('api.v1.home.get-ajax', ['name'=>'fetch_demo_booking_timeslot']) }}";

      $('#timeslots_placeholder').html("<strong class='text-warning'>Please select a date for available time slot list!</strong>");

      $('#timeslot').val('');

      $.get(url, query_string, function(res){

        var time_slots=res.data.time_slots;

        if(time_slots){

          $('#timeslots_placeholder').empty();

          time_slots.forEach(function(row){

            var html=`<button type='button' class='btn btn-timeslot' data-timeslot-id='${row.id}'>${row.local_time} <small class='badge badge-pill badge-warning'>${row.local_date}</small></button>`;

            $('#timeslots_placeholder').append(html);

          });

        }

      }).fail(function(err){

        pop_up_msg(err_msg(err), 'error');

      });

    }
  });

  $('.next_btn').click(function(){

    $('#demo-booking-form').ajaxSubmit({
      url: "{{ route('api.v1.home.post-ajax', ['name'=>'validate_demo_booking_first_step']) }}",
      success: function(res){

        var data=res.data;

        //console.log(data);

        $('#subscriber_name').html(data.subscriber_name);
        $('#view_company_name').html(data.company_name);
        $('#view_email_address').html(data.email);
        $('#view_calling_code').html(data.calling_code);
        $('#view_phone_number').html(data.phone);
        $('#view_country_name').html(data.country_name);

        demo_date.set('enable', data.demo_booking_available_dates);

        $('.first_part').hide();
        $('.second_part').removeClass('d-none');

      },
      error: function(err){

        pop_up_msg(err_msg(err), 'error');

      }
    });

  });

  $('.prev_btn').click(function() {
    $('.first_part').show();
    $('.second_part').addClass('d-none');
  });

  $('#timeslots_placeholder').on('click', '.btn-timeslot', function(){

    var self=$(this);

    $('.btn-timeslot').removeClass('active_time');
    self.addClass('active_time');

    $('#timeslot').val(self.data('timeslotId'));

  });

  $('#demo-booking-form').on('submit', function(e){

    e.preventDefault();

    var self=this;

    ajax_form(self, function(self, res){

      window.location.href=`{{ url('demo-booking-success') }}/${res.data.url_slug}`;

    });

  });

});
</script>

@endpush