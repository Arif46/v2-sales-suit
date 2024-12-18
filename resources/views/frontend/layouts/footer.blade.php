<footer id="footer">
      <div class="container pb-3 pb-sm-5">
        <div class="row">
          {{-- <div class="col-sm-6 col-md-3 d-flex justify-content-end flex-column"> --}} 
          <div class="col-sm-6 col-md-3 d-flex flex-column">
            <h5>Products</h5>
            <ul class="mb-md-4">
              <li><a href="{{ url('agent-crm') }}">Agent CRM</a></li>
              {{-- <li><a href="#">SAMS Apply</a></li>
              <li><a href="#">SAMS Direct</a></li> --}}
            </ul>
            <h5>Get Social</h5>
            <ul class="social-links list-unstyled">
              <li><a href="https://www.linkedin.com/company/sams-global/" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
              <li><a href="http://facebook.com/samsglobal.co.uk" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
              {{-- <li><a href="#"><i class="fab fa-instagram"></i></a></li>
              <li><a href="#"><i class="fab fa-twitter"></i></a></li> --}}
              <li><a href="https://www.youtube.com/channel/UC2yakQ2RSjmeI5XDdLWqwFw" target="_blank"><i class="fab fa-youtube"></i></a></li>
            </ul>
          </div>
          <div class="col-sm-6 col-md-3">
            <h5>About</h5>
            <ul>
              <li><a href="{{ url('/about-us') }}">Our Story</a></li>
              {{-- <li><a href="#">Careers</a></li> --}}
              {{-- <li><a href="#">Leadership</a></li> --}}
              <li><a href="{{ url('contact-us') }}">Contact</a></li>
              {{-- <li><a href="#">News</a></li> --}}
            </ul>
          </div>
          <div class="col-sm-6 col-md-3">
            <h5>Resources</h5>
            <ul>
              {{-- <li><a target="_blank" href="https://docs.google.com/forms/d/e/1FAIpQLSc3yeHED_F42ZjKT8ce42huI8FLKqcBrXQjq-EyUsdcORQfcw/viewform">Book a Demo</a></li> --}}
              {{-- <li><a target="_blank" href="https://calendly.com/n-danilova/sams-global-crm-demo">Book a Demo</a></li> --}}
              <li><a href="{{ url('book-a-demo') }}">Book a Demo</a></li>
              {{-- <li><a href="#">Events & Webinars</a></li>
              <li><a href="#">Tutorials</a></li>
              <li><a href="#">Blog</a></li> --}}
            </ul>
          </div>
          <div class="col-sm-6 col-md-3">
            <h5>Legal</h5>
            <ul class="mb-md-4">
              <li><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
              <li><a href="{{ url('data-processing-agreement') }}">Data Processing Agreement (DPA)</a></li>
              <li><a href="{{ url('security') }}">Data Security</a></li>
              {{-- <li><a href="#">Terms & Conditions</a></li>
              <li><a href="#">Terms of Use</a></li> --}}
            </ul>
            <img class="img-fluid rounded" src="{{ asset('frontend/images/icon/gdpr-logo.png') }}" alt="Icon">
          </div>
        </div>
      </div>
      <div class="footer-bar">
        <div class="container">
          <div class="row">
            <div class="col-md-7 text-center text-md-left">
              <p>&copy;2020 SAMS Global</p>
            </div>
            <div class="col-md-5 text-center text-md-right">
              <ul class="social-links list-unstyled">
                <li>
                  <a target="_blank" href="http://codeyiizen.com/">
                      {{-- <img src="https://cas.com.bd/public/img/codeyiizen-logo.png" alt="Codeyiizen software &amp; Services Pvt. Ltd."> --}}
                  </a>
              </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </footer>