<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
  @include('user.layouts.includes_top')
  <body class="with-side-menu control-panel control-panel-compact">
    @include('user.layouts.header')
    @include('user.layouts.nav')
    @yield('content')
    @include('user.layouts.footer')
    @include('user.layouts.includes_bottom')
  </body>
</html>