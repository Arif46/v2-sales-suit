<head>
  <!-- Meta Tags -->
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">

  <!-- Page Title & Favicon -->
  <title>
    @yield('pageTitle') @if('pageTitle')SAMS Global - Student Admission Management System @endif 
  </title> 

  <link rel="shortcut icon" href="{{ asset('frontend/images/fevicon.png') }}" type="image/x-icon">

  <!--stylesherets-->
  <link rel="stylesheet" type="text/css" href="{{ asset('frontend/stylesheets/bootstrap.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('frontend/stylesheets/font-awesome.min.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('frontend/fonts/fonts.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('frontend/stylesheets/owl.carousel.css') }}" />
  <!-- <link rel="stylesheet" type="text/css" href="assets/stylesheets/turbotabs.css"> -->
  <link rel="stylesheet" type="text/css" href="{{ asset('frontend/stylesheets/animate.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('frontend/stylesheets/meanmenu.css') }}" />
  <link rel="stylesheet" type="text/css" href="{{ asset('frontend/stylesheets/main.css') }}" />

  <link rel="stylesheet" href="{{ asset('vendor/waitMe/waitMe.min.css') }}">

  @css('noty/lib/noty.css')
  @css('noty/lib/themes/sunset.css')

  <!-- Facebook Pixel Code -->
  <script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window,document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
   
  fbq('init', '681804089234058');
  fbq('track', 'PageView');
  </script>
  <noscript>
  <img height="1" width="1"
  src="https://www.facebook.com/tr?id=681804089234058&ev=PageView
  &noscript=1"/>
  </noscript>
  <!-- End Facebook Pixel Code -->

  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-174005191-1"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'UA-174005191-1');
  </script>

  <!-- Javascript -->
  <script src="{{ asset('frontend/javascripts/vendor/head.core.min.js') }}"></script>
  <script src="{{ asset('frontend/javascripts/vendor/lt-ie-9.js') }}"></script>

  @stack('css')
</head>