<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
  @include('admin.layouts.includes_top')
  <body class="with-side-menu control-panel control-panel-compact">
    @include('admin.layouts.header')
    @include('admin.layouts.nav')
    @yield('content')
    @include('admin.layouts.footer')
    @include('admin.layouts.includes_bottom')
  </body>
</html>