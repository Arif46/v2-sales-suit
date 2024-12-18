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
    color: rgb(98, 95, 139);
  }
  .table tbody tr td{
    font-size: 12px;
    color: rgb(98, 95, 139);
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
</style>
@endpush

@section('content')

<div class="page-content pr-3" style="padding-top: 90px;">

      @include('admin.task.sub_menu_nav')

  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="tab_box">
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