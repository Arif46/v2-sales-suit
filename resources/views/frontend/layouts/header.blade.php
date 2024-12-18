<header id="header">
      <div id="top-bar" class="d-none">
        <div class="container">
          <ul class="contact-info text-md-right">
            <li><a href="mailto:samsglobal.co.uk@gmail.com"><i
                  class="fas fa-envelope"></i>samsglobal.co.uk@gmail.com</a></li>
            <li><a href="tel:011-22775100"><i class="fas fa-phone fa-rotate-90"></i>(91) 011-22775100</a></li>
          </ul>
        </div>
      </div>
      <div class="header-menu container">
        <div class="row justify-content-md-center align-items-md-center">
          <div class="logo col-lg-2">
            <a href="{{ url('/') }}"><img src="{{ asset('frontend/images/logo.png') }}" alt="Student Admission Management System"></a>
          </div>
          <div class="col-lg-10">
            <div class="mobile-menu"></div>
            <nav id="main-menu">
              <ul>
                <li><a href="#">Products<i class="fas fa-chevron-down ml-2"></i></a>
                  <ul>
                    <li><a href="{{ url('agent-crm') }}">Agent CRM</a></li>
                    {{-- <li><a href="#">SAMS APPLY</a></li>
                    <li><a href="#">SAMS DIRECT</a></li> --}}
                  </ul>
                </li>
                {{-- <li><a href="#">Resources<i class="fas fa-chevron-down ml-2"></i></a>
                  <ul>
                    <li><a href="#">Webinars</a></li>
                    <li><a href="#">Events</a></li>
                  </ul>
                </li> --}}
                <li><a href="#">Company<i class="fas fa-chevron-down ml-2"></i></a>
                  <ul>
                    <li><a href="{{ url('/about-us') }}">About Us</a></li>
                    {{-- <li><a href="#">Board of Directors </a></li>
                    <li><a href="#">Leadership</a></li>
                    <li><a href="#">Partners</a></li>
                    <li><a href="#">Investors</a></li> --}}
                    {{-- <li><a href="#">Careers</a></li> --}}
                    {{-- <li><a href="#">Press</a></li> --}}
                    <li><a href="{{ url('contact-us') }}">Contact us</a></li>
                  </ul>
                </li>
                <li><a href="{{ url('/pricing') }}">Pricing</a></li>
                {{-- <li><a target="_blank" href="https://docs.google.com/forms/d/e/1FAIpQLSc3yeHED_F42ZjKT8ce42huI8FLKqcBrXQjq-EyUsdcORQfcw/viewform">Book a Demo</a></li> --}}
                {{-- <li><a target="_blank" href="https://calendly.com/n-danilova/sams-global-crm-demo">Book a Demo</a></li> --}}
                
                <li>
                  <a href="{{ url('/book-a-demo') }}">
                    Book a Demo
                  </a>
                </li>

                <li>
                  <a href="{{ url('/sign-up') }}">Sign up</a>
                </li>

                @if(Route::has('login'))
                <li><a href="{{ url('/agent/dashboard') }}" class="btn btn-primary">Login</a></li>
                @endif
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </header>