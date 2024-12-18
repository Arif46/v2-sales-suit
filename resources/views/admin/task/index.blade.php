@extends('admin.layouts.admin')

@push('title', 'TASK LIST')

@push('css-head')

<link rel="stylesheet" href="{{ asset('/assets/custom/css/custom_style.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/custom/css/lead_profile.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/pnotify.min.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/lib/bootstrap-sweetalert/sweetalert.css') }}">
<link rel="stylesheet" href="{{ asset('/assets/css/separate/vendor/sweet-alert-animations.min.css') }}">

{{-- For new tab --}}
<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tabs.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tabstyles.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('/new_tab/css/tab_customized.css') }}" />
<script src="{{ asset('/new_tab/js/modernizr.custom.js') }}"></script>
{{-- For new tab --}}

<style type="text/css">
  .priority_true{
    color: #00a8ff;
  }
  .title_div {
    text-align: center;
    margin: 0 auto;
  }
  h6 {
    position: relative;
    margin-top: 20px;
    font-family: "Open Sans Condensed", sans-serif;
    text-align: center;
    position: relative;
  }

  .title {
    background: linear-gradient(#eef2f4 0%, #eef2f4 49%, #d6e2e8 50%, #eef2f4 51%, #eef2f4 52%, #eef2f4 100%);
  }

  .title span {
    padding: 3px 10px;
    position: relative;
    z-index: 5;
    color: #fff;
    border-radius: 50px;
    font-size: 12px;
    letter-spacing: .2px;
    font-weight: 600;
  }
  .title .overdue{
    background: rgb(215, 53, 53);
  }
  .title .today{
    background: rgb(0, 168, 255);
  }
  .title .upcoming{
    background: darkgray;
  }

  .info_middle {
    margin: 0;
    position: absolute;
    top: 50%;
    left: 50%;
    margin-right: -50%;
    transform: translate(-50%, -50%);
    font-size: 12px;
  }
  .table thead tr th{
    border-bottom: none;
    padding-top: 6px;
    padding-bottom: 5px;
    background: #f6f8fa;
    font-size: 12px;
    font-weight: 700;
    /*color: rgb(98, 95, 139);*/
  }
  .table tbody tr td{
    font-size: 12px;
    /*color: rgb(98, 95, 139);*/
    padding: 1px 10px;
    font-weight: 400;
  }
  .btn.dropdown-toggle:after{
    margin-left: 0;
    display: none;
  }


  .new_edit_btn, .new_delete_btn{
    color: #c3c3c3;
  }
  .new_edit_btn:hover, .new_delete_btn:hover{
    color: #ff7f00 !important;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
  }


  .tab_box{
    /*border: solid 1px rgba(197, 214, 222, .7);*/
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
    border-bottom: none;
    /*padding: 12px 15px 0;*/
    border-top-left-radius: .25rem;
    border-top-right-radius: .25rem;
  }
  .title_hover:hover{
    color: rgb(253 137 22);
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
  }


  .navbar {
    display: flex;
    flex-direction: row;
    /*width: max-content;*/
    background-color: #fff;
    justify-content: flex-start;
    align-items: center;
    box-shadow: 0 20px 50px -25px #000;
    padding: 0;
    margin-bottom: 30px;

    top: -27px;
    margin: 0 -30px;
    padding: 0 31px;
  }

  .navbar > ul {
    list-style: none;
    text-align: center;
    margin: 0 10px;
    position: relative;
    border-radius: 0.25rem;
  }

  .navbar > ul > li {
    cursor: pointer;
      height: 35px;
      font-size: .8rem;
    /*border-radius: .25rem;*/
      display: flex;
    justify-content: center;
      align-items: center;
     /*font-weight: 500;*/
     /*padding: 0 15px;*/
     padding: 0;
     letter-spacing: .1px;
      font-family: 'Roboto', sans-serif;
  }

  .navbar > ul:nth-child(1) > li {
      /*width: 50px;*/
      font-size: .8rem;
    color: #666666;
  }

  .navbar > ul:hover > li {
    /*background-color: #dedbf1;
    border-bottom: offset 5px solid #ebebeb;*/
    /*text-shadow: 1px 1px #000;*/
    /*transition: all .2s ease-in;*/

    border-bottom: 2px solid #2e1153;
    height: 33px;
    font-weight: 500;
  }

  .line {
    background-color: #FF7272;
    width: 30px;
    height: 2px;
    position: absolute;
  }
  .navbar > ul > li a {
      color: #666666;
      opacity: .6;
  }
  .navbar > ul:hover > li a {
      color: #2e1153;
      opacity: 1;
  }
  .active_nav_bar {
      /*background-color: #dedbf1;*/
      transition: all .2s ease-in;
  }
  .navbar > ul:nth-child(1) {
      margin-left: 0;
      border-radius: 0.25rem;
  }
  .active_nav_bar li a {
    color: #2e1153 !important;
      opacity: 1 !important;
  }

  .navbar > .active_nav_bar > li {
      border-bottom: 2px solid #2e1153;
      font-weight: 500;
  }

  .sticky_submenu{
      position: fixed;
      z-index: 11;
      width: 100%;
      top: 65px;
      box-shadow: rgb(216 226 231) 0px 1px 0px 0px;
  }

  .all_task_list #tab_data .tab_single_data {
    display: none;
  }

  .all_task_list #tab_data .tab_single_data.tab_content_visible {
    display: block;
  }
  .all_task_list .navbar .tab_ul .current_tab {
      border-bottom: 2px solid #2e1153;
      font-weight: 500;
  }
  .all_task_list .navbar .tab_ul .current_tab a {
    color: #2e1153 !important;
      opacity: 1 !important;
  }
  .list_table .round_btn_groups {
      display: flex;
      justify-content: center;
  }
  .list_table .round_btn_groups .action_dropdown {
      margin: 0 4px;
  }
</style>
@endpush

@section('content')

<div class="page-content pr-3" style="padding-top: 90px;">

      {{-- @include('admin.task.sub_menu_nav') --}}

  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12 all_task_list">


        <div class="navbar">
            <ul class="tab_ul">
                <li class="current_tab agreemnt_tab_li">
                    <a href="#tabs-1">
                        <i class="fa fa-calendar-check-o mr-2"></i>
                        Overdue & Today
                    </a>
                </li>
            </ul>
            <ul class="tab_ul">
                <li class="agreemnt_tab_li">
                    <a href="#tabs-2">
                        <i class="fa fa-calendar mr-2"></i>
                        Upcoming
                    </a>
                </li> 
            </ul>
            <ul class="tab_ul">
                <li class="agreemnt_tab_li">
                    <a href="#tabs-3">
                        <i class="fa fa-user mr-2"></i>
                        Created by Me
                    </a>
                </li>
            </ul>
            <ul class="tab_ul">
                <li class="agreemnt_tab_li">
                    <a href="#tabs-4">
                        <i class="fa fa-check-square-o mr-2"></i>
                        Completed
                    </a>
                </li>
            </ul>
            @if(admin_permission('configuration:151', auth_user('admin')))
            <ul class="{{ active(route('admin.tasks-report'), 'active_nav_bar') }}">
                <li>
                    <a href="{{ route('admin.tasks-report') }}">
                        <i class="fa fa-tasks mr-2"></i>
                        Task Report
                    </a>
                </li>
            </ul>
            @endif
            {{-- <ul class="{{ active(route('admin.tasks-overview'), 'active_nav_bar') }}">
                <li>
                    <a href="{{ route('admin.tasks-overview') }}">
                        <i class="fa fa-tasks mr-2"></i>
                        Task Overview
                    </a>
                </li>
            </ul> --}}
        </div>
        <div id="tab_data">
          <div id="tabs-1" class="tab_content_visible tab_single_data">
            @include('admin.task.index.overdue_and_today')
          </div>
          <div id="tabs-2" class="tab_single_data">
            @include('admin.task.index.upcoming')
          </div>
          <div id="tabs-3" class="tab_single_data">
            @include('admin.task.index.created_by_me')
          </div>
          <div id="tabs-4" class="tab_single_data">
            @include('admin.task.index.completed')
          </div>
        </div>



        <div class="tab_box d-none">
          <div class="tabs tabcustom tabs-style-tzoid">
            <nav>
              <ul>
                <li>
                  <a href="#section-tzoid-12" class="icon icon-overdue_today">
                    <span>Overdue & Today</span>
                    @if($overdue->isNotEmpty())
                    <span class="label label-pill counter_label mr-2">
                      {{ $overdue->count() }}
                    </span>
                    @endif
                  </a>
                </li>
                <li>
                  <a href="#section-tzoid-21" class="icon icon-upcoming">
                    <span>Upcoming</span>
                    @if($upcoming->isNotEmpty())
                    <span class="label label-pill counter_label mr-2">
                      {{ $upcoming->count() }}
                    </span>
                    @endif
                  </a>
                </li>
                <li>
                  <a href="#section-tzoid-31" class="icon icon-user">
                    <span>Created by Me</span>
                    @if($created->isNotEmpty())
                    <span class="label label-pill counter_label mr-2">
                      {{ $created->count() }}
                    </span>
                    @endif
                  </a>
                </li>
                <li>
                  <a href="#section-tzoid-41" class="icon icon-user">
                    <span>Completed</span>
                    @if(count($completed) > 0)
                    <span class="label label-pill counter_label mr-2">
                      {{ count($completed) }}
                    </span>
                    @endif
                  </a>
                </li>
              </ul>
            </nav>
            <div class="content-wrap">

              <section id="section-tzoid-12">
                @include('admin.task.index.overdue_and_today')
              </section>

              <section id="section-tzoid-21">
                @include('admin.task.index.upcoming')
              </section>

              <section id="section-tzoid-31">
                @include('admin.task.index.created_by_me')
              </section>

              <section id="section-tzoid-41">
                @include('admin.task.index.completed')
              </section>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')

<script src="{{ asset('/assets/js/lib/bootstrap-sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('/assets/custom/switch/rcswitcher.js') }}"></script>
<script src="{{ asset('/assets/js/lib/datatables-net/datatables.min.js') }}"></script>
<script src="{{ asset('/assets/js/lib/pnotify/pnotify.js') }}"></script>
<script src="{{ asset('/assets/custom/js/notify.js') }}"></script>

{{-- For new tab --}}
<script src="{{ asset('/new_tab/js/cbpFWTabs.js') }}"></script>
{{-- For new tab --}}

@js('vue/dist/vue.js')
@js('moment/min/moment.min.js')

<script type="text/javascript">
    $(document).ready(function(){
      $(window).scroll(function(){
        if($(this).scrollTop() > 1){
          $('.navbar').addClass('sticky_submenu')
        }
        else($('.navbar').removeClass("sticky_submenu"))
      });
    });
</script>

<script type="text/javascript">
    // $(".tab_ul li").click(function(e) {
    $('.tab_ul li').on('click', function(e){
      //$(this).find("a").click();
      $(this).click();
    });

    // $(".tab_ul li a").click(function(e) {
    $('.tab_ul li a').on('click', function(e){
      $(".current_tab").removeClass("current_tab");
      $(".tab_content_visible").removeClass("tab_content_visible");

      $(this).closest(".tab_ul li").addClass("current_tab").removeClass("app-nav-selected");

      var selector = $(this).attr("href");
      localStorage.setItem('tab_val', selector);
      $(selector).addClass("tab_content_visible");
      e.preventDefault();
    });
  </script>

<script>
$(function(){

  [].slice.call( document.querySelectorAll( '.tabcustom' ) ).forEach( function( el ) {
    console.log(el);
    new CBPFWTabs( el );
  });

  $('.form-delete').click(function(e){

    var self=$(this);

    swal({
      title: "To delete this task",
      text: "Press Yes to confirm or press No to cancel.",
      type: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes",
      cancelButtonText: "No"
    }, function(isConfirm){

      if(isConfirm){

        var form_data={
          admin_task_id: self.data('taskId'),
          api_token: "{{ $auth_admin->api_token }}"
        };

        var url="{{ route('api.v1.admin.post-ajax', ['name'=>'delete_admin_task']) }}";

        $.post(url, form_data, function(res){

          var msg="Task deleted successfully!.";
          if(res.msg) msg=res.msg;

          pop_up_msg(msg, 'success', function(){
            window.location.reload();
          });

        }).fail(function(err){

          pop_up_msg(err_msg(err), 'error');

        });

      }

    });

  });

});
</script>

<script type="text/javascript">
  $( document ).ready(function() {
    $(".upcoming").hide();
    $(".by_me").hide();
    $(".dd").click(function(){
      $(".over_today").hide();
      $(".by_me").hide();
      $(".upcoming").show();
// alert("Ok b");
});
    $(".cc").click(function(){
      $(".upcoming").hide();
      $(".by_me").hide();
      $(".over_today").show();
// alert("Ok a");
});
    $(".ee").click(function(){
      $(".upcoming").hide();
      $(".over_today").hide();
      $(".by_me").show();
// alert("Ok a");
});
  });
</script>
@endpush