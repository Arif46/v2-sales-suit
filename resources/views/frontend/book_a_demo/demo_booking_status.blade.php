@extends('frontend.layouts.master')
@push('css')

<style type="text/css">
  @media only screen and (max-width: 600px) {
    
  }
  .book_demo_success .top h5{
    color: #0b0146;
    font-size: 1rem;
    /*margin: 15px 0;*/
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

  .section{
    padding-top: 0px;
  }
  
</style>
@endpush
@section('content')

<section class="section book_demo_success">
  <div class="container">
    <div class="row my-3">
        <div class="col-md-6 mx-auto text-center">
            <center class="top">
              {{-- <img src="{{ asset('frontend/images/confirmed_tick.png') }}" class="img-fluid"> --}}
              <h5>Demo Booking request for</h5>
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

        </div>
    </div>

    @if($status=='confirm')
    <form id="demo_booking_status_update_form" action="{{ url()->current() }}" method="POST">
      {{ csrf_field() }}

      <div class="row mb-3">
        <div class="col text-center">
            <span class="text-muted">
              To confirm this demo booking request please! press Confirm button.
            </span>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-4 offset-md-3">
          <input type="text" class="form-control" name="meeting_media_url" placeholder="Meeting media URL (Optional)" />
        </div>
        <div class="col-md-2">
          <button class="btn btn-success" style="height: 38px; padding-top: 3px;">
            Confirm Demo Booking
          </button>
        </div>
      </div>
    </form>
    @elseif($status=='cancel')
    <form id="demo_booking_status_update_form" action="{{ url()->current() }}" method="POST">
      {{ csrf_field() }}

      <div class="row mb-3">
        <div class="col text-center">
            <span class="text-muted">
              To cancel this demo booking request please! press Cancel button.
            </span>
        </div>
      </div>

      <div class="form-row">
        <div class="col text-center">
          <button class="btn btn-primary" style="height: 38px; padding-top: 3px;">
            Cancel Demo Booking
          </button>
        </div>
      </div>
    </form>
    @endif


  </div>
</section>

@endsection

@push('js')
<script>
$(function(){

  $('#demo_booking_status_update_form').on('submit', function(e){

    e.preventDefault();
    var self=this;

    ajax_form(self, function(){
      window.location.href="{{ url('/') }}";
    });

  });
  
});
</script>
@endpush