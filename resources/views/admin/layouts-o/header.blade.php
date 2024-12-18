<header class="site-header">
    <div class="container-fluid">
        <a href="{{url('admin/dashboard')}}" class="site-logo">
            <img src="{{ asset('/assets/custom/img/sams.png')}}" alt="" height="100px;">
        </a>

        <button id="show-hide-sidebar-toggle" class="show-hide-sidebar">
            <span>toggle menu</span>
        </button>

        <button class="hamburger hamburger--htla">
            <span>toggle menu</span>
        </button>
        <div class="site-header-content">
            <div class="site-header-content-in">
                <div class="site-header-shown">
                 
             
                    <div style="display: inline-grid;vertical-align: middle;padding-top: 4px;line-height: normal;" id="agent_info_div"> 

                               
                                {{ auth()->guard('admin')->user()->name }}
                               

                    </div>
            

                    <div class="dropdown user-menu" style="float: right">
                        <button class="dropdown-toggle" id="dd-user-menu" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="{{ asset('/assets/img/avatar-2-64.png')}}" alt="">
                        </button>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dd-user-menu">

                            <a class="dropdown-item open_modal_page" href="#" data-title="Change Login Password" data-url="{{ route('admin.modal-get', ['name'=>'change_password']) }}">
                                <span class="font-icon glyphicon glyphicon-user"></span>
                                Change Password
                            </a>

                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="{{ url('/admin/logout') }}"
                                        onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                              <span class="font-icon glyphicon glyphicon-log-out"></span>
                              Logout
                            </a>
                            <form id="logout-form" action="{{ url('/admin/logout') }}" method="POST" style="display: none;">
                                {{ csrf_field() }}
                            </form>
                        </div>
                    </div>

                  
                </div><!--.site-header-shown-->

                <div class="mobile-menu-right-overlay"></div>
                <div class="site-header-collapsed">
                    <div class="site-header-collapsed-in">
                     
                 
                    </div><!--.site-header-collapsed-in-->
                </div><!--.site-header-collapsed-->
            </div><!--site-header-content-in-->
        </div><!--.site-header-content-->
    </div><!--.container-fluid-->
</header><!--.site-header-->