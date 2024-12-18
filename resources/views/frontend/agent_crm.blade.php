@extends('frontend.layouts.master')
@push('css')

@endpush
@section('content')

<!-- Banner -->
<div id="banner" class="features-bg overlay">
  <div class="container text-center position-relative">
    <h1 class="h2">Features</h1>
    <p>Our Agent CRM features allows seamless integration and interaction between students, agents and universities.
      We aim to bridge gaps within the students recruitment and enrolment processes and simplify the entire student
      recruitment journey</p>
    <button type="button" class="btn btn-outline-primary slide-down mt-5"><i class="fas fa-arrow-down"></i></button>
  </div>
</div>
<!-- /Banner -->
<!-- Content -->
<div id="content" class="features-page">
  <!-- Section -->
  <section class="section">
    <div class="container">
      <h3>Lead Management</h3>
      <div class="row mb-3">
        <div class="col-lg-10">
          <p class="lead">Don't be discouraged by the overwhelming number of leads to handle. Using SAMS Agent CRM,
            your business can automate and manage direct leads, sub-agents leads, converted leads and generate leads
            reports in seconds; hence managing your business with Speed, Process, Persistence & Relevance. Don’t
            miss out on converting prospective leads to clients.</p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6">
          <ul class="list-check">
            <li>Create a student profile with the intended course of study.</li>
            <li> Collect and organise the student’s data from different channels.</li>
            <li> Data analysis facilitation via advanced filtering system</li>
            <li> Manage queries for multiple education destinations and from multiple channels all-in-one place</li>
            <li> Auto-generate emails and templates (follow-up emails, reminders etc.)</li>
            <li> Cloud-based system allowing access from any device connected to internet</li>
            <li> API access to receive leads directly from education agent website and social media platforms into
              SAMS platform</li>
            <li> Invite students to access their profile through online portal and mobile app to track their study
              preferences and applications.</li>
            </li>
          </ul>
        </div>
        <div class="col-lg-6 order-lg-first">
          <figure class="figure image-circle-style">
            <img class="img-fluid" src="{{ asset('frontend/images/app-management.png') }}">
          </figure>
        </div>
      </div>
    </div>
  </section>
  <!-- /Section -->
  <!-- Section -->
  <section class="section">
    <div class="container">
      <h3>Application Management System</h3>
      <div class="row mb-3">
        <div class="col-lg-10">
          <p class="lead">Managing a strenuous process of assessing and evaluating can be overwhelming and time
            consuming, hard to consistently apply the same methodology each time. With SAMS robust application
            management system, prospective students can be assessed easily and shortlisted.</p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6">
          <ul class="list-check">
            <li>A clear visual representation of converted leads, application status, timeline per intended course
              and intended study destination(s).</li>
            <li>Managing information about applications made through different channels (paper, online or through
              agent portal) with ability to store application access information (i.e. login & password for online
              applications).</li>
            <li> Workflow, showing the list of applications in progress, applications ready due for submission and
              advanced filtering capability to see applications per course type, per supervisor, per country etc.
            </li>
            <li> Simple and easy to use functionalities like timesaver chaser functions, showing pending application
              decisions, weekly notifications of pending applications needed to be chased up, and sending bulk
              emails customised for each student to universities of their choice.</li>
            <li> Automated reporting notifications every 30 days to students and agents on the status of the
              applications.</li>
            <li>Grading students and universities by agents and colour coded application status (green - smooth,
              amber - on hold in queue, red - student failed their study and reapplying for the course).
            </li>
          </ul>
        </div>
        <div class="col-lg-6">
          <figure class="figure image-circle-style">
            <img class="img-fluid" src="{{ asset('frontend/images/lead-management.png') }}">
          </figure>
        </div>
      </div>
    </div>
  </section>
  <!-- /Section -->
  <!-- Section -->
  <section class="section">
    <div class="container">
      <h3>Offer Holders Management</h3>
      <div class="row mb-3">
        <div class="col-lg-10">
          <p class="lead">We aim to help your business accomplish each stage of the enrolment funnel and recognise
            the activities that are moving your prospective leads towards enrolment. We will simplify not only the
            way you track, organise and maintain relationships with potential leads, but to also foster your leads
            and grade them based on the criteria that matters most to your organisation. In a nutshell SAMS
            simplifies and notifies </p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6">
          <ul class="list-check">
            <li>The status with each student application, decision and offers awarded per each university applied
              to. </li>
            <li>Track the status of offers whether conditional or unconditional. </li>
            <li>Generate a checklist of all required documents to turn conditional into unconditional offers. </li>
            <li> Direct document upload into the system and sending to universities to progress with unconditional
              offer </li>
            <li>Automated reminders to universities to chase with unconditional offer decision  </li>
            <li>Automated notification reporting every 30 days to students and agents on the status of an offer and
              any pending decisions.
            </li>
          </ul>
        </div>
        <div class="col-lg-6 order-lg-first">
          <figure class="figure image-circle-style">
            <img class="img-fluid" src="{{ asset('frontend/images/offer-holders.png') }}">
          </figure>
        </div>
      </div>
    </div>
  </section>
  <!-- /Section -->
  <!-- Section -->
  <section class="section">
    <div class="container">
      <h3>Visa Application Management</h3>
      <div class="row mb-3">
        <div class="col-lg-10">
          <p class="lead">With SAMS easy to use, safe and secure visa application management dashboard, we will help
            your business keep track on clients visa applications to their respective institutions. This function
            will </p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6">
          <ul class="list-check">
            <li>Have a clear visa requirement checklist per student.</li>
            <li>Document uploading ability to be checked by supervisor(s).</li>
            <li> Visa application tracking and reminding system per student.</li>
            <li>Update the student regularly with the process.</li>
          </ul>
        </div>
        <div class="col-lg-6">
          <figure class="figure image-circle-style">
            <img class="img-fluid" src="{{ asset('frontend/images/visa-application.png') }}">
          </figure>
        </div>
      </div>
    </div>
  </section>
  <!-- /Section -->
  <!-- Section -->
  <section class="section">
    <div class="container">
      <h3>Accounts & Invoicing</h3>
      <div class="row mb-3">
        <div class="col-lg-10">
          <p class="lead">Say goodbye to mundane accounts activities and raising manual invoices. SAMS CRM will let
            you view all your transactions and interactions with an institution, as well as key contact information
            to give you a complete picture of the businesses that you deal with. With just one click, invoices can
            either be printed or emailed. </p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6">
          <ul class="list-check">
            <li>There can't be anything simpler than invoicing through automation. Just with a click of button,
              invoices will be generated. </li>
            <li>No need to follow up on for each student’s account, as soon as a student visa is approved, accounts
              department gets the notification, and will generate the invoice. </li>
            <li>You cannot miss any student for invoicing. </li>
            <li>SAMS CRM will not let you miss invoicing any student, institute or agent and will give notifications
              with no extra effort. </li>
            <li>SAMS CRM will remind you for payment follow up without any extra efforts. </li>
            <li>Generate a summary of all receivables due from your clients at any given point in time. The report
              breaks down receivables due from all customers into different aging categories based on the number of
              days/months since the respective invoices were raised.</li>
            <li>Estimates a revenue projection of your business quarterly/yearly.</li>
          </ul>
        </div>
        <div class="col-lg-6 order-lg-first">
          <figure class="figure image-circle-style">
            <img class="img-fluid" src="{{ asset('frontend/images/accounts-invoicing.png') }}">
          </figure>
        </div>
      </div>
    </div>
  </section>
  <!-- /Section -->
  <!-- Section -->
  <section class="section">
    <div class="container">
      <h3>Sub-agent Management</h3>
      <div class="row mb-3">
        <div class="col-lg-10">
          <p class="lead">Are you tied to a partner institution or Freelance? We at SAMS don’t leave any man behind.
          </p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6">
          <ul class="list-check">
            <li>A customised dashboard for sub agents to manage and track applications in a smarter and faster way.
            </li>
            <li>It takes 5 minutes to setup with a pre-drafted agreement.</li>
            <li>Track real time updates on applications.</li>
            <li>Claim commissions through a portal for enrolled students.</li>
            <li>Faster means of submitting applications.</li>
            <li>Real time automated notification if changes occur on a sub-agents account. </li>
            </li>
          </ul>
        </div>
        <div class="col-lg-6">
          <figure class="figure image-circle-style">
            <img class="img-fluid" src="{{ asset('frontend/images/sub-agent-management.png') }}">
          </figure>
        </div>
      </div>
    </div>
  </section>
  <!-- /Section -->
  <!-- Section -->
  <section class="section">
    <div class="container">
      <h3>Event Management</h3>
      <div class="row mb-3">
        <div class="col-lg-10">
          <p class="lead">Want more people to attend your events? Checkout our simplified SAMS event management
            dashboard. It’s time to take control and grow your event registration and attendance.</p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6">
          <ul class="list-check">
            <li>Create and manage multiple events.</li>
            <li>Assign supervisors to events and institute wise.</li>
            <li>Delegate task within supervisors</li>
            <li>Manage, delegate, inform under one platform.</li>
            <li>Manage event appointments.</li>
            <li>Go paperless – grant event enquiry access to delegates via logins for real time notifications.</li>
            <li>Instant post event reports.</li>
            <li>Instant thank you notes from agents to delegates after events.</li>
            <li>Multichannel marketing campaigns across our partner universities, SAMS students mobile App, agents
              websites and social media.
            </li>
          </ul>
        </div>
        <div class="col-lg-6 order-lg-first">
          <figure class="figure image-circle-style">
            <img class="img-fluid" src="{{ asset('frontend/images/analytics-reporting.png') }}">
          </figure>
        </div>
      </div>
    </div>
  </section>
  <!-- /Section -->
  <!-- Section -->
  <section class="section">
    <div class="container">
      <h3>Analytics & Reporting</h3>
      <div class="row mb-3">
        <div class="col-lg-10">
          <p class="lead">“Knowledge is power”. As the famous saying goes, but it is not easy to extract the
            knowledge or trends from a huge database of the applicants and their activities. SAMS CRM gives your
            business the option of custom reporting where you can see what you want to see:
          </p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6">
          <ul class="list-check">
            <li>Quick summary reports to have a snapshot view of applications status reports. </li>
            <li>Employee activity reports to show employee level activities and progress. </li>
            <li>Task level reports to view the status of ongoing, paused and overdue tasks per office and employee
              level. </li>
            <li>CRM report to provide a view of lead generation and enrolment activities and progress per office and
              employee level. </li>
            <li>A track of your sources of inquiry like social media website, phone, chat to name a few and having
              them in one platform can help manage leads so they don’t fall through the cracks. In other words our
              analytics and reporting dashboard enhances speed to lead management.
            </li>
          </ul>
        </div>
        <div class="col-lg-6">
          <figure class="figure image-circle-style">
            <img class="img-fluid" src="{{ asset('frontend/images/event-management.png') }}">
          </figure>
        </div>
      </div>
    </div>
  </section>
  <!-- /Section -->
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
</div>
<!-- /content -->

@endsection
@push('js')
<script>
    new WOW().init();
    $(document).ready(function () {
      $(".slide-down").click(function () {
        $('html, body').animate({
          scrollTop: $("#content").offset().top
        }, 1500);
      });
    });
  </script>
@endpush