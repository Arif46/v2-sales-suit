<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
  @include('admin.layouts.includes_top')
  <body class="with-side-menu control-panel control-panel-compact">

    <style type="text/css">
      .startup_popup{
        position: fixed;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 999;
        opacity: 1;
        overflow: hidden;
      }
      .startup_popup_overlay{
        background: rgba(0, 0, 0, 0.6);
        height: 100vh;
        width: 100%;
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: -1;
      }
      .startup_popup_box {
        width: 400px;
        background-color: #fff;
        padding: 16px;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        border-radius: .75rem;
        display: none;
        border: 3px solid #2e1153;
      }
      .startup_popup_box .close_btn {
        position: absolute;
        top: -10px;
        right: -10px;
        background: #fff;
        padding: 6px 5px 2px;
        font-size: 0.7rem;
        border-radius: 50%;
        color: #826aa0;
        border: 1px solid #b4b9bb;
        line-height: 12px;
        cursor: pointer;
      }
      .startup_popup_box .close_btn:hover {
        color: #ff7f00 !important;
        transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
        border: 1px solid #ff7f00;
      }
      .startup_popup_box .item {
        display: flex;
        background: #f5f4fd;
        padding: 8px 16px;
        margin: 10px 0;
        border-radius: 0.75rem;
        border: 1px solid #e9f0f3;
        align-items: center;
        font-size: 13px;
        min-height: 55px;
      }
      .startup_popup_box .item i {
        background: #f1f0fb;
        padding: 5px 7px;
        border-radius: 50%;
        border: 1px solid #ceccda;
        margin: 0 10px 0 -3px;
        line-height: 15px;
        color: #2e1153;
      }
    </style>


    {{-- <div class="startup_popup">
      <div class="startup_popup_box">
        <div class="item">
          <div class="left">
            <i class="font-icon-alarm" style="padding: 5px 7px 4px;"></i>
          </div>
          <div class="right">
            You have <strong>2</strong> unread notifications.
          </div>
        </div>
        <div class="item">
          <div class="left">
            <i class="fa fa-tasks"></i>
          </div>
          <div class="right">
            You have <strong>7</strong> tasks.
          </div>
        </div>
        <div class="item">
          <div class="left">
            <i class="fa fa-list-ul"></i>
          </div>
          <div class="right">
            You have <strong>4</strong> requirements.
          </div>
        </div>
        <span><i class="font-icon-close-2 close_btn"></i></span>
      </div>
      <div class="startup_popup_overlay"></div>
    </div> --}}

    <script type="text/javascript">
      let myPopup = document.querySelector(".startup_popup_box");
      let btnClose = document.querySelector("span");

      let myPopupOuter = document.querySelector(".startup_popup");

      setTimeout(poPup, 2000);

      function poPup() {
        myPopup.style.display = "block";
      }

      btnClose.onclick = function () {
        myPopup.style.display = "none";
        myPopupOuter.style.display = "none";
      };
    </script>

    @include('admin.layouts.header')
   
    @includeWhen(
        \App::environment('development'),
        'admin.layouts.nav'
    )

    @includeWhen(
        \App::environment('production'),
        'admin.layouts.nav_with_permission'
    ) 

    {{-- @include('admin.layouts.nav_with_permission') --}}

    @yield('content')
    @include('admin.layouts.footer')
    @include('admin.layouts.includes_bottom')
    
  </body>
</html>