@extends('frontend.layouts.master')
@push('css')

<style type="text/css">
  @media only screen and (max-width: 600px) {
    
  }
  .book_demo_success .top h5{
    color: #0b0146;
    font-size: 1rem;
    margin: 15px 0;
  }
  .book_demo_success .top{
    padding: 15px;
    border-bottom: 2px solid #f2f3f5;
  }
  .book_demo_success .user_name {
    text-transform: uppercase;
    color: #0b0146;
    margin: 20px 0 10px;
  }
  .book_demo_success ul li {
    list-style-type: circle;
    margin-left: 20px;
    line-height: 2;
  }
  .book_demo_success .middle {
    padding-bottom: 20px;
    border-bottom: 2px solid #f2f3f5;
    margin-bottom: 20px;
  }
  .book_demo_success .date_time_part {
    width: 210px;
    text-align: left;
    margin: 0 auto;
  }

  
</style>
@endpush
@section('content')

<section class="section book_demo_success">
  <div class="container">
    <div class="row my-3">
        <div class="col-md-6 mx-auto text-center">
            <center class="top">
              <img src="{{ asset('frontend/images/confirmed_tick.png') }}" class="img-fluid">
              <h5>Demo Booking request submitted successfully!!</h5>
            </center>
            <div class="middle">
              <h4 class="user_name">
                {{ $demo_booking->first_name }} {{ $demo_booking->last_name }}
              </h4>
              <div class="date_time_part">
                <ul>

                  <li>
                    <strong>
                      {{ $booking_datetime_as_tz->format('d F Y, D') }}
                    </strong>
                  </li>
                  <li><strong>{{ $booking_datetime_as_tz->format('h:i A') }} |</strong> {{ $demo_booking->timezone }}</li>
                </ul>
              </div>
            </div>
            <span class="text-muted">
              We will get in touch at the earliest to confirm your demo request.
            </span>
        </div>
    </div>
  </div>
</section>

@endsection
@push('js')

@endpush