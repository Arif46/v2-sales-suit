<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
  @include('frontend.layouts.top')
  <body>
  	<div id="container">
	    @include('frontend.layouts.header')
	    	<div id="content">
			    @yield('content')
			</div>
	    @include('frontend.layouts.footer')
	    @include('frontend.layouts.bottom')
	</div>
  </body>
</html>