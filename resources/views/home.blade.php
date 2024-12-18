@extends('frontend.layouts.master')
@push('css')

@endpush
@section('content')
<!-- intro -->
<section class="section intro">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 pr-lg-5">
          <h1>Boost your counsellors work efficiency – A complete CRM solutions for your day to day operations.</h1>
          <p class="lead">
            We are on a mission to help counsellors maximise the day to day student recruitment process. Let’s help
            your counsellors engage more interactively with students in a smarter and faster environment.
          </p>
          <p class="lead mb-md-4">Invest in our Agent CRM and take your business on a journey of self-worth. </p>
          {{-- <a target="_blank" href="https://docs.google.com/forms/d/e/1FAIpQLSc3yeHED_F42ZjKT8ce42huI8FLKqcBrXQjq-EyUsdcORQfcw/viewform" class="btn btn-outline-primary">Book a demo</a> --}}
          <a href="{{ url('book-a-demo') }}" class="btn btn-outline-primary">Book a demo</a>

          {{-- <button class="btn btn-outline-primary ml-2" id="modal_page_open">Event Sign Up</button> --}}
        </div>
        <div class="col-lg-6">
          <figure class="figure mb-0 h-100">
            <img class="img-fluid box-shadow2 rounded" src="{{ asset('frontend/images/image11.png') }}" alt="Image" />
          </figure>
        </div>
      </div>
      <!-- Brand List -->
      <ul class="brand-list list-unstyled d-none">
        <li>
          <figure class="logo2">
            <img class="img-fluid" src="{{ asset('frontend/images/sams-crm.png') }}" alt="SAMS CRM">
          </figure>
        </li>
        <li>
          <figure class="logo2">
            <img class="img-fluid" src="{{ asset('frontend/images/sams-apply.png') }}" alt="SAMS APPLY">
          </figure>
        </li>
        <li>
          <figure class="logo2">
            <img class="img-fluid" src="{{ asset('frontend/images/sams-apply.png') }}" alt="SAMS DIRECT">
          </figure>
        </li>
      </ul>
      <!-- /Brand List-->
    </div>
</section>
<!-- /intro -->
<!-- Features -->
<section class="section features">
    <div class="container pr-xl-0">
      <div class="row justify-content-lg-center align-items-lg-center">
        <div class="col-lg-6 pr-lg-5">
          <h2>Lets evaluate why agencies struggle</h2>
          <ul class="list-disc">
            <li>Manual recordkeeping on Excel or paper files:
              <ul class="list-disc">
                <li>Time consuming</li>
                <li>Increased management Expenses</li>
                <li>No Analytics to make business decision</li>
              </ul>
            </li>
            <li>Loss of Business / Loss of prospects resulting from:
              <ul class="list-disc">
                <li>Lack or Missed follow up Communications</li>
                <li>Slow Application Processing</li>
                <li>Delayed Offer Letter</li>
                <li>Mistakes by members of Staff</li>
              </ul>
            </li>
            <li>Difficulty in generating and sharing reports</li>
            <li>Unable to secure choice study destination because you may not have a contract with the institution.
            </li>
          </ul>
        </div>
        <div class="col-lg-6 pr-5">
          <div class="overlay overlay-yellow">
            <div class="embed-responsive embed-responsive-16by9">
              <video class="embed-responsive-item" controls="true">
                <source src="{{ asset('frontend/video/Main02.mp4') }}" type="video/mp4">
              </video>
            </div>
          </div>
        </div>
      </div>
    </div>
</section>
<!-- /Features -->
<!-- About Us -->
<section class="section featured-services">
    <div class="container">
      <div class="section-head">
        <h2>A customise CRM software that your business needs to engage and convert leads </h2>
        <p>A CRM that will be there for you through every step of the customer journey.</p>
      </div>
      <div class="row justify-content-md-center align-items-md-start text-center">
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="card box-shadow border-0 hover-styled">
            <figure class="figure2 mb-0">
              <img src="{{ asset('frontend/images/lead.jpg') }}" class="card-img-top" alt="Lead Management">
            </figure>
            <div class="card-body pt-0">
              <div class="icon">
                <img src="{{ asset('frontend/images/logo-circle.png') }}" alt="Icon">
              </div>
              <h5>Lead Management</h5>
              <p class="card-text">Don't be discouraged by the utter number of leads to handle.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="card box-shadow border-0 hover-styled">
            <figure class="figure2 mb-0">
              <img src="{{ asset('frontend/images/application.jpg') }}" class="card-img-top" alt="Application Management">
            </figure>
            <div class="card-body pt-0">
              <div class="icon">
                <img src="{{ asset('frontend/images/logo-circle.png') }}" alt="Icon">
              </div>
              <h5>Application Management</h5>
              <p class="card-text">Capture, manage and process everything to do with applications in one place.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="card box-shadow border-0 hover-styled">
            <figure class="figure2 mb-0">
              <img src="{{ asset('frontend/images/sub-Agent.jpg') }}" class="card-img-top" alt="Sub-agent Management">
            </figure>
            <div class="card-body pt-0">
              <div class="icon">
                <img src="{{ asset('frontend/images/logo-circle.png') }}" alt="Icon">
              </div>
              <h5>Sub-agent Management</h5>
              <p class="card-text">Manage your Sub-Agents and track their applications in one place</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="card box-shadow border-0 hover-styled">
            <figure class="figure2 mb-0">
              <img src="{{ asset('frontend/images/event.jpg') }}" class="card-img-top" alt="Event Management">
            </figure>
            <div class="card-body pt-0">
              <div class="icon">
                <img src="{{ asset('frontend/images/logo-circle.png') }}" alt="Icon">
              </div>
              <h5>Event Management</h5>
              <p class="card-text">Checkout our simplified spot admission and event management solutions</p>
            </div>
          </div>
        </div>
      </div>
      <div class="row justify-content-md-center align-items-md-start text-center">
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="card box-shadow border-0 hover-styled">
            <figure class="figure2 mb-0">
              <img src="{{ asset('frontend/images/invoice.jpg') }}" class="card-img-top" alt="Invoice Management">
            </figure>
            <div class="card-body pt-0">
              <div class="icon">
                <img src="{{ asset('frontend/images/logo-circle.png') }}" alt="Icon">
              </div>
              <h5>Accounts & Invoicing</h5>
              <p class="card-text">Everything you need to simplify your students account and invoicing in one platform.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="card box-shadow border-0 hover-styled">
            <figure class="figure2 mb-0">
              <img src="{{ asset('frontend/images/offer-holder.jpg') }}" class="card-img-top" alt="Offer Holders Management">
            </figure>
            <div class="card-body pt-0">
              <div class="icon">
                <img src="{{ asset('frontend/images/logo-circle.png') }}" alt="Icon">
              </div>
              <h5>Offer Holders Management</h5>
              <p class="card-text">Don’t miss out on managing multiple offers with your clients and institutions.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="card box-shadow border-0 hover-styled">
            <figure class="figure2 mb-0">
              <img src="{{ asset('frontend/images/report.jpg') }}" class="card-img-top" alt="Report and Analysis">
            </figure>
            <div class="card-body pt-0">
              <div class="icon">
                <img src="{{ asset('frontend/images/logo-circle.png') }}" alt="Icon">
              </div>
              <h5>Report and Analysis</h5>
              <p class="card-text">Real-time reports enable you to make informed decisions</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="card box-shadow border-0 hover-styled">
            <figure class="figure2 mb-0">
              <img src="{{ asset('frontend/images/visa.jpg') }}" class="card-img-top" alt="Visa Application Management">
            </figure>
            <div class="card-body pt-0">
              <div class="icon">
                <img src="{{ asset('frontend/images/logo-circle.png') }}" alt="Icon">
              </div>
              <h5>Visa Application Management</h5>
              <p class="card-text">Manage and Keep track of your students Visa Applications status</p>
            </div>
          </div>
        </div>
      </div>
    </div>
</section>
<!-- About Us -->
<section class="section about-us">
    <div class="container">
      <div class="section-head">
        <h2>Smart Approach to simplify your Workflow </h2>
        <p>It is a long established fact that a reader will be distracted by the readable content of a page when
          looking at its layout.</p>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="card pt-4 text-center hover-styled">
            <div class="icon2 box-shadow"><i class="far fa-envelope"></i></div>
            <div class="card-body">
              <h5>Email Template</h5>
              <p>Why spend valuable time in drafting emails to various institutions and leads.</p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card pt-4 text-center hover-styled">
            <div class="icon2 box-shadow"><i class="far fa-bell"></i></div>
            <div class="card-body">
              <h5>Reminder System</h5>
              <p> Follow ups can be a pain. Losing a prospect can be even more painful and costly.</p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card pt-4 text-center hover-styled">
            <div class="icon2 box-shadow"><i class="far fa-list-alt"></i></div>
            <div class="card-body">
              <h5>Task Management</h5>
              <p>Put your recurring tasks on autopilot and let this CRM's Automations feature do the</p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card pt-4 text-center hover-styled">
            <div class="icon2 box-shadow"><i class="far fa-sync-alt"></i></div>
            <div class="card-body">
              <h5>Automatic Follow-up</h5>
              <p>To alleviate to-do list and paper calendars, SAMS provides automatic reminder option</p>
            </div>
          </div>
        </div>
      </div>
      <!-- <hr /> -->
      <div class="row">
        <div class="col-md-3">
          <div class="card pt-4 text-center hover-styled">
            <div class="icon2 box-shadow"><i class="fas fa-cloud-download-alt"></i></div>
            <div class="card-body">
              <h5>Cloud base Storage</h5>
              <p>With our cloud-based storage and technologies, subscribers can manage their documents online</p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card pt-4 text-center hover-styled">
            <div class="icon2 box-shadow"><i class="far fa-chart-bar"></i></div>
            <div class="card-body">
              <h5>Graphical Easy Report</h5>
              <p> Being able to mine your data and use it to provide business acumens is one of the most</p>
            </div>
          </div>
        </div>            
        <div class="col-md-3">
          <div class="card pt-4 text-center hover-styled">
            <div class="icon2 box-shadow"><i class="far fa-paper-plane"></i></div>
            <div class="card-body">
              <h5>Manage Appointments</h5>
              <p>We at SAMS understand the benefits of an integrated appointment management solution</p>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card pt-4 text-center hover-styled">
            <div class="icon2 box-shadow"><i class="fas fa-tty"></i></div>
            <div class="card-body">
              <h5>Automatic Notification</h5>
              <p>Our system helps to reach your students automatically on Scheduled times. </p>
            </div>
          </div>
        </div>
      </div>
    </div>
</section>
<!-- /About Us -->
<!-- Services -->
<section class="section services">
    <div class="container">
      <div class="section-head">
        <h2>Explore your ready - to - roll platforms for our student and sub-agent</h2>
        <p>An operational digital platform can upsurge conversions, reinforce institutional credibility and brand,
          increase user satisfaction, and above all, save time and money. With our student web, mobile app and sub
          agent portals you can do all of that and more.</p>
      </div>
      <div class="row">
        <div class="col-md-8 bg-white pt-2 text-center">
          <div class="row">
            <div class="col-md-6 pr-md-0">
              <div class="card text-center pt-3 divider-style1">
                <figure class="figure2">
                  <img class="img-fluid" src="{{ asset('frontend/images/image1.png') }}" alt="Student Web Portal">
                </figure>
                <div class="card-body">
                  <h4>Student Web Portal</h4>
                  <p>To deliver a level of autonomy to your students ensuring they are up to speed in real time on
                    their application status.</p>
                  {{-- <button type="button" class="btn btn-primary btn-round">Learn More</button> --}}
                </div>
              </div>
            </div>
            <div class="col-md-6 pl-md-0">
              <div class="card text-center pt-3 selected">
                <figure class="figure2">
                  <img class="img-fluid border" src="{{ asset('frontend/images/mobile-app.png') }}" alt="Student Mobile App">
                </figure>
                <div class="card-body">
                  <h4>Student Mobile App</h4>
                  <p>We understand a true student mobile App can mean the difference between a solution that merely
                    helps your business</p>
                  {{-- <button type="button" class="btn btn-primary btn-round">Learn More</button> --}}
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4"> 
          <div class="card text-center pt-3 h-100">
            <figure class="figure2">
              <img class="img-fluid" src="{{ asset('frontend/images/sub-agent-portal.jpg') }}" alt="Sub-Agent Portal">
            </figure>
            <div class="card-body">
              <h4>Sub-Agent Portal</h4>
              <p>A dedicated portal for managing sub-agents and their applications.</p>
              {{-- <button type="button" class="btn btn-primary btn-round">Learn More</button> --}}
            </div>
          </div>
        </div>
      </div>
    </div>
</section>
<!-- /Services -->
<!-- One half -->
<section class="section one-half pb-md-5">
    <div class="container p-0">
      <div class="row">
        <div class="col-lg-6 d-lg-flex align-items-lg-center">
          <div class="description clearfix">
            <div class="tags">
              <span class="badge badge-primary">10 minutes to onboard</span>
              <span class="badge badge-primary">No hidden fees</span>
              <span class="badge badge-primary">No Contracts</span>
              <span class="badge badge-primary">3 Months Free</span>
            </div>
            <ol class="list-unstyled list-ordered mt-4">
              <li>
                <strong>Sign up</strong><br />
                You can either book a demo to understand the product or sign up to start using it.
              </li>
              <li>
                <strong>Activate your Account</strong><br />
                Once you sign up, please check your email to activate your account, it will ask you to set up your password.
              </li>
              <li>
                <strong>Configure your preference and offices</strong><br />
               After you login the first time, it will ask to configure your preference and offices.
              </li>
              <li>
                <strong>Configure your own university and colleges</strong><br />
                Set up your own universities and colleges you have been working with.
              </li>
              <li>
                <strong>Create new users</strong><br />
                Create new users to give access to your office managers and counselors.
              </li>
              <li><strong>That's it.</strong></li>
            </ol>
            <p>Feel assertive adopting SAMS GLOBAL CRM in your business. We're here 24/7 with open and effective
              customer support if you ever need it. Also try our tutorials, explainer videos and webinar resources.
            </p>
            <a href="https://samsglobal.co.uk/sign-up" class="btn btn-primary ml-2 float-right">Sign Up<i
                class="fas fa-long-arrow-alt-right ml-2"></i></a>
          </div>
        </div>
        <div class="col-lg-6 order-lg-first px-md-0">
          <figure class="figure overlay overlay-blue mb-5">
            <img class="img-fluid position-relative rounded" src="{{ asset('frontend/images/search-history.png') }}">
          </figure>              
          <h2>Easy Onboarding, Fast Adoption</h2>
          <p>CRM set up seems daunting, but when done correctly will result in a powerful tool that's tailored to
            your business, and works for you</p>
        </div>
      </div>
    </div>
</section>
<!--/One half -->
<!-- Partners -->
<section class="section partners">
    <div class="container">
      <div class="section-head">
        <h2>Our Global Partners</h2>
        <p>With over 200+ partner institution and growing, we offer you to join our commission sharing platform.</p>
      </div>
      <ul class="partner-list list-unstyled">
        <li>
          <div class="partner-logo">
            <img class="img-fluid" src="{{ asset('frontend/images/partner/de-montfort-university.png') }}"
              alt="De Montfort University">
          </div>
          <span class="badge badge-primary">
            De Montfort University
          </span>
        </li>
        <li>
          <div class="partner-logo">
            <img class="img-fluid" src="{{ asset('frontend/images/partner/durham-university.png') }}" alt="Durham University">
          </div>
          <span class="badge badge-primary">
            Durham University
          </span>
        </li>
        <li>
          <div class="partner-logo">
            <img class="img-fluid" src="{{ asset('frontend/images/partner/greenwich-university.png') }}"
              alt="University of Greenwich, London">
          </div>
          <span class="badge badge-primary">
            University of Greenwich
          </span>
        </li>
        <li>
          <div class="partner-logo">
            <img class="img-fluid" src="{{ asset('frontend/images/partner/huddersfield-university.PNG') }}"
              alt="University of Huddersfield">
          </div>
          <span class="badge badge-primary">
            University of Huddersfield
          </span>
        </li>
        <li>
          <div class="partner-logo">
            <img class="img-fluid" src="{{ asset('frontend/images/partner/liverpool-john-moores-university.png') }}"
              alt="Liverpool John Moores University">
          </div>
          <span class="badge badge-primary">
            Liverpool John Moores University
          </span>
        </li>
        <li>
          <div class="partner-logo">
            <img class="img-fluid" src="{{ asset('frontend/images/partner/middlesex-university.png') }}" alt="Middlesex University">
          </div>
          <span class="badge badge-primary">
            Middlesex University
          </span>
        </li>
        <li>
          <div class="partner-logo">
            <img class="img-fluid" src="{{ asset('frontend/images/partner/sheffield-hallam-university.png') }}"
              alt="Sheffield Hallam University">
          </div>
          <span class="badge badge-primary">
            Sheffield Hallam University
          </span>
        </li>
        <li>
          <div class="partner-logo">
            <img class="img-fluid" src="{{ asset('frontend/images/partner/university-of-bradford.PNG') }}"
              alt="University of Bradford">
          </div>
          <span class="badge badge-primary">
            University of Bradford
          </span>
        </li>
        <li>
          <div class="partner-logo">
            <img class="img-fluid" src="{{ asset('frontend/images/partner/university-of-hull.png') }}" alt="University of Hull">
          </div>
          <span class="badge badge-primary">
            University of Hull
          </span>
        </li>
        <li>
          <div class="partner-logo">
            <img class="img-fluid" src="{{ asset('frontend/images/partner/westminster-university.png') }}"
              alt="University of Westminster- Law school">
          </div>
          <span class="badge badge-primary">
            University of Westminster
          </span>
        </li>
      </ul>
      <div class="text-center mt-md-4">
        <a href="#" class="btn btn-primary">View more</a>
      </div>
    </div>
</section>
<!-- /Partners -->
<!-- Testimonial -->
<section class="section one-half testimonial">
    <div class="container">
      <div class="section-head">
        <h2>The voice and thoughts of our esteemed clients</h2>
        <!-- <p>It is a long established fact that a reader will be distracted by the readable content of a page when
          looking at its layout.</p> -->
      </div>
      <div class="owl-carousel slideshow owl-theme">
        <div class="testimonial-content">
          <blockquote class="blockquote">
            <h5 class="blockquote-title">“We have used SAMS CRM for a while now and I would definitely recommend
              this software to anyone in education recruitment business, their platform is superb, easy to use and
              can be integrated with pretty much everything. Their commission sharing platform has been awesome. We
              have closed more clients just by having this access to multiple universities.”</h5>
          </blockquote>
          <div class="footer-wrap">
            <figure class="figure">
              <img class="img-fluid" src="{{ asset('frontend/images/logo-circle.png') }}">
            </figure>
            <div class="signature">
              <div class="author-name">
                <h5>L Chandran</h5>
              </div>
              <div class="author-title">
                <p>
                  <!-- <span>Assistant</span>,<br /> -->
                  MD Basechan Contractors Limited</p>
              </div>
            </div>
          </div>
        </div>
        <div class="testimonial-content">
          <blockquote class="blockquote">
            <h5 class="blockquote-title">"Because everyone can access the information that’s relevant to them, we’ve
              been able to cut potential errors substantially, as well as saving a great deal of time."</h5>
          </blockquote>
          <div class="footer-wrap">
            <figure class="figure">
              <img class="img-fluid" src="{{ asset('frontend/images/logo-circle.png') }}">
            </figure>
            <div class="signature">
              <div class="author-name">
                <h5>OJ Egbase</h5>
              </div>
              <div class="author-title">
                <p><span>Financial Director</span>,<br />Basechan Contractors Limited</p>
              </div>
            </div>
          </div>
        </div>
        <div class="testimonial-content">
          <blockquote class="blockquote">
            <h5 class="blockquote-title">“Transitioning to a more automated, secure and robust system was
              significant to the increased success of IECC, and we're now saving 20% - 30% of our time each day.
              Using SAMS CRM has greatly improved our work efficiency and productivity. Above all, it’s how easy it
              is to set up on the system. It took me just under 10 minutes to set up a full functioning office.
              Wow”.</h5>
          </blockquote>
          <div class="footer-wrap">
            <figure class="figure">
              <img class="img-fluid" src="{{ asset('frontend/images/shahadat-alam-sumon.png') }}">
            </figure>
            <div class="signature">
              <div class="author-name">
                <h5>Shahadat Alam Sumon</h5>
              </div>
              <div class="author-title">
                <p><span>Managing Director</span>,<br /> International Education Counselling Centre</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</section>
<!-- /Testimonial -->
<!-- Contact Section -->
<section class="section contact-section d-none">
    <div class="container">
      <div class="row">
        <div class="col-md-6 text-center">
          <div class="inner-wrap2">
            <h2 class="display-4">NEWSLETTER</h2>
            <p class="lead">Join our newsletter to receive the latest news and updates every week.</p>
            <form action="" class="form">
              <div class="form-group">
                <input type="email" placeholder="Enter your Email.." class="form-control" id="email">
              </div>
              <button type="button" class="btn btn-primary">SUBSCRIBE</button>
            </form>
          </div>
        </div>
        <div class="col-md-3">
          <h4>GET IN TOUCH</h4>
          <form action="" class="form">
            <div class="row">
              <div class="col-md form-group">
                <input type="text" placeholder="Name.." class="form-control" id="name">
              </div>
              <div class="col-md form-group pl-md-0">
                <input type="email" placeholder="Email.." class="form-control" id="email">
              </div>
            </div>
            <div class="row">
              <div class="col-md form-group">
                <input type="tel" placeholder="Phone No.." class="form-control" id="tel">
              </div>
              <div class="col-md form-group pl-md-0">
                <input type="text" placeholder="Address.." class="form-control" id="address">
              </div>
            </div>
            <div class="form-group">
              <textarea class="form-control" name="" id="textarea" placeholder="Message..">
              </textarea>
            </div>
            <button type="button" class="btn btn-primary">SUBMIT</button>
          </form>
        </div>
        <div class="col-md-3">
          <h4>CONTACT INFO</h4>
          <ul class="contact-info2 pl-md-3">
            <li class="location">
              <address>
                F-103, First Floor, London Street,</br> Plot No. 14 London
                Phase-II</br> London-110091 (UK)
                </p>
              </address>
            </li>
            <li class="phone"><a href="tel:+911122775100">+91 11-22775100, 22775200</a></li>
            <li class="fax">+91 11-22775200</li>
            <li class="email">
              <a href="mailto:amsglobal@co.uk">samsglobal@co.uk </a><br />
              <a href="mailto:samsglobal@gmail.com">samsglobal@gmail.com</a></li>
          </ul>
        </div>
      </div>
    </div>
</section>
<!-- /Contact Section -->

<div class="modal fade" id="modal_page" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal_page_title"></h5>
                <button type="button" class="close" data-dismiss="modal" style="position: absolute;right: 21px;top: 11px;z-index: 999;opacity: 1;color: #2b2929;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modal_page_body"></div>
        </div>
    </div>
</div>
    
@endsection
@push('js')
<script type="text/javascript">
  $('#modal_page_open').on('click', function (e){
      let url='{{url('/event-sign-up')}}';
      let title="Event Registration";

      $('#modal_page_body').load(url, function(){
        $('#modal_page_title').html(title);
        $('#modal_page').modal({show:true});
      });
  });
  
</script>

@endpush