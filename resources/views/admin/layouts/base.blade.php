<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head lang="en">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>@stack('title', 'SAMS ADMIN')</title>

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

  <script src="{{ asset('/assets/js/lib/jquery/jquery-3.2.1.min.js')}}"></script>
  <script type="text/javascript" src="{{ asset('/assets/js/lib/jqueryui/jquery-ui.min.js')}}"></script>

  <link rel="stylesheet" href="{{ asset('vendor/waitMe/waitMe.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">

  @css('noty/lib/noty.css')
  @css('noty/lib/themes/sunset.css')
  @css('flatpickr/dist/flatpickr.min.css')
  @css('pretty-checkbox/dist/pretty-checkbox.min.css')

  <style>
    .box-white{
      background-color: white;
      padding: 10px;
      border-radius: 5px;
    }

    .badge-sams{
      background-color: #DBE4EA;
      color: #0B0146;
    }

    /*Pagination*/
    .custom_pagaination ul.pagination {
      margin: 20px 0 0;
    }
    .custom_pagaination .pagination {
      display: inline-flex;
    }
    .custom_pagaination .pagination li.active {
      background: #00a8ff;
      color: #fff;
      border-radius: 3px;
      margin: 0 5px !important;
    }
    .custom_pagaination ul.pagination li.active, ul.pagination li.disabled {
      border-radius: unset;
      margin: unset;
      padding: 3px 11px;
    }
    .custom_pagaination .pagination li {
      padding: 3px 5px;
    }
    .custom_pagaination ul.pagination li a {
      color: black;
      padding: 3px 11px;
      text-decoration: none;
      transition: background-color .3s;
      border: 1px solid #eceff4;
      /* border-radius: 50%; */
      border-radius: unset;
      margin: 5px;
      margin: unset;
    }
    /*Pagination*/

    /*.page-content{
      padding: 80px 0px 0px 240px !important;
    }*/

  </style>

  @stack('css')

</head>
<body class="with-side-menu control-panel control-panel-compact">

  @include('admin.layouts.header')

  @includeWhen(
    \App::environment('development'),
    'admin.layouts.nav'
  )

  @includeWhen(
    \App::environment('production'),
    'admin.layouts.nav_with_permission'
  ) 
    
  @yield('content')
  @include('admin.layouts.footer')

  @stack('js')

  <script src="{{ asset('/assets/js/lib/popper/popper.min.js')}}"></script>
  <script src="{{ asset('/assets/js/lib/tether/tether.min.js')}}"></script>
  <script src="{{ asset('/assets/js/lib/bootstrap/bootstrap.min.js')}}"></script>
  <script src="{{ asset('/assets/js/plugins.js')}}"></script>

  <script type="text/javascript" src="{{ asset('/assets/js/lib/lobipanel/lobipanel.min.js')}}"></script>
  <script type="text/javascript" src="{{ asset('/assets/js/lib/match-height/jquery.matchHeight.min.js')}}"></script>
  <script src="{{ asset('/assets/js/app.js')}}"></script>
  @js('jquery-form/dist/jquery.form.min.js')
  @js('noty/lib/noty.min.js')
  @js('flatpickr/dist/flatpickr.min.js')
  <script src="{{ asset('vendor/waitMe/waitMe.min.js')}}"></script>
  <script src="{{ asset('/assets/custom/select2/js/select2.full.min.js')}}"></script>

  </body>
</html>