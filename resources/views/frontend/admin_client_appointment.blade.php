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

              @if($status=='confirm')
              <h5>Thank you for appointment confirmation.</h5>
              @elseif($status=='cancel')
              <h5>This appointment is canceled by you.</h5>
              @endif

            </center>

            <div class="middle">
              <h4 class="user_name">
                {{ $client->name }}
              </h4>
              <div class="date_time_part">
                <ul>

                  <li>
                    <strong>
                      {{ convert_tz($appointment->timezone, $client->timezone, $appointment->start_datetime)->format('d F Y, D') }}
                    </strong>
                  </li>
                  <li><strong>{{ convert_tz($appointment->timezone, $client->timezone, $appointment->start_datetime)->format('h:i A') }} |</strong> Local time</li>
                </ul>
              </div>
            </div>

        </div>
    </div>

    {{-- @if($status=='confirm')
      <div class="row mb-3">
        <div class="col text-center">
            <span class="text-muted">
              To confirm this demo booking request please! press Confirm button.
            </span>
        </div>
      </div>
    @elseif($status=='cancel')
      <div class="row mb-3">
        <div class="col text-center">
            <span class="text-muted">
              To cancel this demo booking request please! press Cancel button.
            </span>
        </div>
      </div>
    @endif --}}


  </div>
</section>

@endsection

@push('js')
<script>
$(function(){
  
});
</script>
@endpush