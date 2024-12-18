<head lang="en">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
  <meta http-equiv="x-ua-compatible" content="ie=edge">

  @stack('meta-tag')

  <title>@stack('title', 'SAMS ADMIN')</title>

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
  
  @stack('css-head')

  <script src="{{ asset('/assets/js/lib/jquery/jquery-3.2.1.min.js')}}"></script>
  <script type="text/javascript" src="{{ asset('/assets/js/lib/jqueryui/jquery-ui.min.js')}}"></script>

  <link rel="stylesheet" href="{{ asset('vendor/waitMe/waitMe.min.css') }}">
  <link rel="stylesheet" href="{{ asset('/assets/custom/select2/css/select2.css')}}">

  <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>

  @css('noty/lib/noty.css')
  @css('noty/lib/themes/sunset.css')
  @css('flatpickr/dist/flatpickr.min.css')
  @css('pretty-checkbox/dist/pretty-checkbox.min.css')
  {{-- @css('summernote/dist/summernote.min.css') --}}

  <link href="{{ asset('assets/custom/css/new_nav.css') }}" rel="stylesheet">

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


  .filter_top_part {
      background: #dedbf1;
      border-radius: .25rem;
      padding: 10px 10px 15px;
    }
    .filter_top_part .form-group {
      margin-bottom: 0;
    }
    .filter_top_part .form-label {
      color: #5d5d5d !important;
      font-size: 12px;
      font-weight: 600;
    }
    .filter_top_part .cancel_button {
      margin-right: 0 !important;
      padding: 0;
      margin-left: 5px;
    }
    .filter_top_part .cancel_button .fa-refresh {
      padding: 5px 8px;
    }
    .submit_button{
      background-color: #2e1153;
      border-width: 1px;
      border-color: #2e1153;
      color: #fff;
      border-radius: 30px;
      padding: 0 15px;
      height: 28px;
      font-size: .9rem;

      line-height: 2;
    }
    .submit_button:hover{
      background-color: #fff;
      border-color: #2e1153;
      color: #2e1153;
    }
    .cancel_button {
      background-color: #ffc107;
      border-width: 1px;
      border-color: #ffc107;
      color: #fff;
      border-radius: 30px;
      padding: 0 15px;
      height: 28px;
      font-size: .9rem;
      margin-right: 8px !important;
  }
    .cancel_button:hover {
      background-color: #ffffff !important;
      border-color: #ffc107 !important;
      color: #ffc107 !important;
    }
    .list_tbl_back{
      padding: 10px; 
      border-radius: 4px; 
      background: rgb(255, 255, 255);
  }
  .list_table thead tr th, .list_table tbody tr td {
      padding: 11px 6px 10px;
    }
    .list_table thead tr th {
      font-size: 12px;
      font-weight: 700;
      background-color: #dedbf1;
    }
    .list_table tbody tr td {
      font-size: 12px !important;
      font-weight: 400;
      border-style: dashed;
    }
    .list_table .text_bold {
      color: rgb(57, 59, 62);
      font-size: 12px;
    }
    .table-bordered{
      border: none !important;
    }
    .list_table .label_badge_radius {
      background-image: linear-gradient(to right, rgb(46 17 83 / 19%), rgb(245, 244, 253));
      color: rgb(46, 17, 83);
      border-radius: 20px;
      padding: 1px 10px;
      font-size: 11px;
      font-weight: 400;
      line-height: 1.3;
      letter-spacing: .2px;
      display: inline-block;
    }
    .action_dropdown{
      display: inline;
  }
  .action_dropdown .dropdown-toggle{
      background: #dedbf1;
      padding: 4px 8px;
      border-radius: 50%;
      font-size: .63rem;
      border: 1px solid transparent;
      color: #2e1153;
      cursor: pointer;
  }
  .action_dropdown .dropdown-toggle:hover {
      color: #ff7f00 !important;
      transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
      border: 1px solid #ff7f00;
  }
  .action_dropdown .dropdown-toggle:after{
      display: none;
  }
  .action_dropdown .dropdown-menu.show{
      margin-left: -55px;
      min-width: auto;
      padding: 0;
      margin-top: 3px;
      text-align-last: left;
  }
  .action_dropdown .dropdown-menu.show .dropdown-item{
      background: #dedbf1;
      color: #2e1153;
      font-size: 12px;
      border: none;
  }
  .action_dropdown .dropdown-menu.show .dropdown-item:hover{
      background: #2e1153;
      color: #fff !important;
  }
  .action_dropdown .dropdown-menu.show .activate{
      background: #2e1153;
      color: #fff;
  }
  .action_dropdown .dropdown-menu.show .dropdown-item:first-child{
      border-top-left-radius: .25rem;
      border-top-right-radius: .25rem;
  }
  .action_dropdown .dropdown-menu.show .dropdown-item:last-child{
      border-bottom-left-radius: .25rem;
      border-bottom-right-radius: .25rem;
  }
  .action_dropdown .fa {
      color: #826aa0;
  }
  .link_hover:hover, .action_button_hover:hover, .add_hover:hover, .icon_hover:hover {
      color: #ff7f00 !important;
      transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
  }
  .action_button_hover, .icon_hover{
      color: #c3c3c3
  }
  .scroll_bar {
      overflow: scroll;
  }
  .scroll_bar::-webkit-scrollbar {
      width: 7px;
  }
  .scroll_bar::-webkit-scrollbar-track {
      background: #fff;
      border-radius: 5px;
  }
  .scroll_bar::-webkit-scrollbar-thumb {
      /*background: #00a8ff;*/
      background: linear-gradient(90deg, rgba(183,180,212,1) 0%, rgb(165 164 181) 0%, #fff 75%);
      border-radius: 5px;
  }
  .list_table .img_and_content_flex_box{
      display: flex;
      width: 100%;
    }
    .list_table .img_and_content_flex_box .left{
      /*align-self: center;*/
      width: 25px;
    }
    .list_table .img_and_content_flex_box .left img{
      width: 20px;
      height: 20px;
      border-radius: 50%;
    }
    .list_table .img_and_content_flex_box .right{
      width: calc(100% - 25px);
      align-self: center;
    }

  </style>
  
</head>