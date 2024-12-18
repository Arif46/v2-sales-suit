@extends('frontend.layouts.master')
@section('pageTitle', 'Contact Us | ')
@push('css')

@endpush
@section('content')

<!-- Contact Us -->
<section class="section contact-us overlay">
<div class="container text-center position-relative">
  <h1 class="h2">Contact Us</h1>
  <p>SAMS Global is here to provide you with more information, answer any questions <br /> you may have and
    create and effective solution for your instructional needs.</p>
  <button type="button" class="btn btn-outline-primary slide-down mt-5"><i
      class="fas fa-arrow-down"></i></button>
</div>
</section>
<!-- /Contact Us -->
<!-- Section -->
<section class="section contact-details pt-md-5">
<div class="container text-center">
  <div class="row">
    <div class="col-md-4 column2">
      <div class="icon3">
        <i class="fas fa-mobile-alt fa-2x"></i>
      </div>
      <h4>Get in touch </h4>
      <ul class="list-unstyled">
        <li><a href="tel:+447312100702"><i class="fas fa-mobile-alt mr-2"></i>+44 7312 100702</a></li>
        <li><a href="https://api.whatsapp.com/send?phone=+447312100702"><i class="fab fa-whatsapp mr-2"></i>+44 7312 100702</a></li>
        <li><a href="mailto:contact@samsglobal.co.uk"><i
              class="far fa-envelope mr-2"></i>contact@samsglobal.co.uk</a></li>
      </ul>
    </div>
    <div class="col-md-4 column2">
      <div class="icon3">
        <i class="fas fa-map-marker-alt fa-2x"></i>
      </div>
      <h4>Come see Us </h4>
      <address>
        <p>
          <strong>SAMS Global Solutions Ltd.</strong><br />
          269 Glossop Road <br />
          Sheffield S10 2HB<br />
          United Kingdom
        </p>
      </address>
    </div>
    <div class="col-md-4 column2">
      <div class="icon3">
        <i class="far fa-clock fa-2x"></i>
      </div>
      <h4>24/7 Support </h4>
      {{-- <p><a href="sign-up.html">Open a support case</a></p> --}}
      <ul class="social-links list-unstyled">
        <li><a href="https://www.linkedin.com/company/sams-global/"><i class="fab fa-linkedin-in"></i></a></li>
        <li><a href="https://www.facebook.com/samsglobal.co.uk"><i class="fab fa-facebook-f"></i></a></li>
        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
        <li><a href="https://www.youtube.com/channel/UC2yakQ2RSjmeI5XDdLWqwFw"><i class="fab fa-youtube"></i></a></li>
      </ul>
    </div>
  </div>
</div>
</section>
<!-- /Section -->
<!-- Contact Form -->
<section class="section contact-form">
<div class="container">
  <div class="section-head text-center">
    <h4>Contact Us</h4>
    <p>Please get in touch we'll get back to you.</p>
  </div>
  <form action="{{ url()->current() }}" class="form ajax-form" method="POST" data-redirect="{{ url()->current() }}">
    <input type="hidden" name="_token" value="{{ csrf_token() }}"/>
    <div class="row mb-5">
      <div class="col-lg-6">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="first_name">First Name<span>*</span></label>
              <input name="first_name" id="first_name" type="text" class="form-control" placeholder="First Name">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="last_name">Last Name<span>*</span></label>
              <input name="last_name" id="last_name" type="text" class="form-control" placeholder="Last Name">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="email_address">Email<span>*</span>&nbsp;<small>(Primary email to login)</small></label>
              <input name="email_address" id="email_address" type="email" class="form-control" placeholder="Email">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="phone">Phone<span>*</span>&nbsp;<small>(Please add including country code)</small></label>
              <input name="phone" id="phone" type="tel" class="form-control" placeholder="Enter Phone no">
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="country">Country<span>*</span></label>
              <div class="selectbox">
                <select name="country" id="country" class="form-control">
                  <option value="" selected="" disabled="">Select Country</option>
                  @foreach($countries as $value)
                  <option value="{{ $value }}">{{ $value }}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="purpose">Purpose<span>*</span></label>
              <div class="selectbox">
                <select name="purpose" id="purpose" class="form-control">
                  <option value="" selected="" disabled="">Select Purpose</option>
                  <option value="General Query">General Query</option>
                  <option value="Sales Query">Sales Query</option>
                  <option value="Technical Problem">Technical Problem</option>
                  <option value="Billing Query">Billing Query</option>
                  <option value="Application Related">Application Related</option>
                  <option value="Others">Others</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6"></div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="security_addition">For security reason please! fill up this field.<span>*</span></label>
              <div class="form-row">
                <div class="col mt-2 text-right">
                  <span>{{ session()->get('contact_us_first_num') }} + {{ session()->get('contact_us_second_num') }} = </span>
                </div>
                <div class="col">
                  <input name="security_addition" id="security_addition" type="text" class="form-control" placeholder="Result?"/>
                </div>
              </div>
              
            </div>
          </div>
        </div>

      </div>
      <div class="col-lg-6">
        <div class="form-group h-100">
          <label for="contact-phone">Message</label>
          <textarea name="message" class="form-control h-100" placeholder="Please write your message here"></textarea>
        </div>
      </div>
    </div>
    <div class="text-right">
      <button type="submit" class="btn btn-primary btn-submit">Submit</a>
    </div>
  </form>
</div>
</section>
<!-- /Contact Form -->

@endsection
@push('js')
<script>
    new WOW().init();
    $(document).ready(function() {
      $(".slide-down").click(function() {
          $('html, body').animate({
              scrollTop: $(".contact-form").offset().top
          }, 1500);
      });
    });
  </script>
@endpush