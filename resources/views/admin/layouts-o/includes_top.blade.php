<head lang="en">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Admin || {{ config('app.name') }}</title>

  <!-- <link href="{{ asset('/assets/img/favicon.144x144.png')}}" rel="apple-touch-icon" type="image/png" sizes="144x144">
  <link href="{{ asset('/assets/img/favicon.114x114.png')}}" rel="apple-touch-icon" type="image/png" sizes="114x114">
  <link href="{{ asset('/assets/img/favicon.72x72.png')}}" rel="apple-touch-icon" type="image/png" sizes="72x72">
  <link href="{{ asset('/assets/img/favicon.57x57.png')}}" rel="apple-touch-icon" type="image/png">
  <link href="{{ asset('/assets/img/favicon.ico')}}" rel="shortcut icon"> -->

  <link href="{{ asset('/assets/custom/img/favicon.png')}}" rel="icon" type="image/png">

  <link rel="stylesheet" href="{{ asset('/assets/css/lib/lobipanel/lobipanel.min.css')}}">
  <link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/lobipanel.min.css')}}">
  <link rel="stylesheet" href="{{ asset('/assets/css/lib/jqueryui/jquery-ui.min.css')}}">
  <link rel="stylesheet" href="{{ asset('/assets/css/separate/pages/widgets.min.css')}}">
  <link rel="stylesheet" href="{{ asset('/assets/css/lib/font-awesome/font-awesome.min.css')}}">
  <link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap/bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{ asset('/assets/css/main.css')}}">
  <link rel="stylesheet" href="{{ asset('/assets/custom/css/main.css')}}">
  <link rel="stylesheet" href="{{ asset('/assets/custom/css/subagent/subagent_style.css')}}">

  <style>
    .hand{cursor: pointer;}
  </style>

  @stack('css-head')

  <script src="{{ asset('/assets/js/lib/jquery/jquery-3.2.1.min.js')}}"></script>
  <script type="text/javascript" src="{{ asset('/assets/js/lib/jqueryui/jquery-ui.min.js')}}"></script>

  @css('noty/lib/noty.css')
  @css('noty/lib/themes/sunset.css')
  @css('flatpickr/dist/flatpickr.min.css')
  @css('pretty-checkbox/dist/pretty-checkbox.min.css')
  
</head>