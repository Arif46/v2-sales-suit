<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

<script type="text/javascript">
  $(".show-hide-sidebar").click(function(){
    $(".sidebar_nav_part").toggle();
  });
</script>

<style type="text/css">
  /*.sidebar-wrapper {
    overflow: scroll;
  }*/
  .sidebar-menu::-webkit-scrollbar {
    width: 12px;
  }
  .sidebar-menu::-webkit-scrollbar-track {
    background: #dedbf1;
    border-radius: 5px;
    margin-top: 35px;
  }
  .sidebar-menu::-webkit-scrollbar-thumb {
    background: linear-gradient(90deg, rgb(222 219 241) 0%, rgb(222 219 241) 0%, #fff 75%);
    border-radius: 5px;
  }


  .sidebar-wrapper {
    min-height: calc(100vh - 75px);
  }
  .sidebar-wrapper .sidebar-footer {
    bottom: 65px !important;
  }
  .chiller-theme .sidebar-footer{
    background: #dedbf1 !important;
    position: sticky;
  }

  /*Navbar new color*/
  .sidebar_nav_part.toggled .sidebar-wrapper {
    background: #dedbf1;
  }
  .sidebar-wrapper .sidebar-menu li.active a {
    background-color: #2e1153 !important;
    color: #fff !important;
  }
  .sidebar-wrapper .sidebar-menu li.active a i {
    color: #fff !important;
  }
  .sidebar-wrapper .sidebar-menu .for_hover:hover {
    background-color: #2e1153;
  }
  .sidebar-wrapper .sidebar-menu .for_hover:hover a {
    color: #fff !important;
  }
  .sidebar-wrapper .sidebar-menu .for_hover:hover a i {
    color: #fff;
  }
  .sidebar-submenu {
    background-color: #ebe9f6 !important;
  }
  .sidebar-menu li.opened> a {
    background-color: #2e1153 !important;
    color: #fff !important;
  }
  .sidebar-menu li.opened> a i {
   color: #fff !important;
  }
  .sidebar-menu li.opened> #drop_hover_a {
   color: #fff !important;
  }
  .sidebar-wrapper .sidebar-menu .sidebar-submenu .for_hover a {
    color: #2e1153 !important;
  }
  .sidebar-wrapper .sidebar-menu .sidebar-submenu .for_hover:hover a {
    color: #fff !important;
  }
  .sidebar-wrapper .sidebar-menu .sidebar-submenu li.active a{
    color: #fff !important;
  }
  .sidebar-wrapper .sidebar-menu .sidebar-submenu li.active {
    background-color: #2e1153 !important;
  }

  .sidebar-wrapper .sidebar-menu ul li a {
    padding: 1px 15px 1px 20px;
  }
  /*Navbar new color*/

  #nav li > ul {
      display:none;
  }
  

</style>
<div class="sidebar_nav_part chiller-theme toggled">
<nav id="sidebar" class="sidebar-wrapper" style="height: 100%; position: fixed; overflow-y: hidden; top: 65px;">
    <div class="sidebar-content" style="height: calc(100vh - 75px);">
    
      <div class="sidebar-menu" style="padding-top: 35px !important; padding-bottom: 110px; height: 100vh;
    overflow: auto;">
        <ul id="nav">
          @if(Auth::guard('admin')->user()->id == 65) 
            <li class="{{ active(url('admin/dashboard'), 'active') }} for_hover">
              <a href="{{ url('admin/dashboard')}}" class="buisness_nav_a">
                <i class="fa fa-tachometer"></i>
                <span>Dashboard</span>
              </a>
            </li>
            <li class="{{ active([route('admin.invoice.invoice_list'), url('admin/invoice/invoice-report/final-report'), url('admin/invoice/invoice-report/yearly-subscriber-details'), url('admin/invoice/invoice-report/package-wise-breakdown')], 'active') }} for_hover">
              <a href="{{ route('admin.invoice.invoice_list') }}" class="buisness_nav_a">
                <i class="fa fa-file-text"></i>
                <span>Invoices</span>
              </a>
            </li>
          @else
          <li class="{{ active(url('admin/dashboard'), 'active') }} for_hover">
            <a href="{{ url('admin/dashboard')}}" class="buisness_nav_a">
              <i class="fa fa-tachometer"></i>
              <span>Dashboard</span>
            </a>
          </li>
          @if(Auth::guard('admin')->user()->type==1 || Auth::guard('admin')->user()->type==5 || Auth::guard('admin')->user()->type==2 )
          {{-- @if(admin_permission('member_list:138',Auth::guard('admin')->user())) --}}
          <li class="{{ active([url('admin/crm_trial'), url('admin/crm_paid'), url('admin/crm_incomplete'), url('admin/crm_exclusive'), url('admin/crm_all')], 'active') }} for_hover">
            <a href="{{ url('admin/crm_all') }}" class="buisness_nav_a">
              <i class="fa fa-rocket"></i>
              <span>Subscribers</span>
            </a>
          </li>
          {{-- @endif --}}
          @if(admin_permission('invoice:139',Auth::guard('admin')->user()))
          <li class="{{ active([route('admin.invoice.invoice_list'), url('admin/invoice/invoice-report/final-report'), url('admin/invoice/invoice-report/yearly-subscriber-details'), url('admin/invoice/invoice-report/package-wise-breakdown')], 'active') }} for_hover">
            <a href="{{ route('admin.invoice.invoice_list') }}" class="buisness_nav_a">
              <i class="fa fa-file-text"></i>
              <span>Invoices</span>
            </a>
          </li>
          @endif
          @if(admin_permission('tasks:149', auth_user('admin')))
          <li class="{{ active([route('admin.tasks'), route('admin.tasks-report'), route('admin.tasks-overview')], 'active') }} for_hover">
            <a href="{{ route('admin.tasks') }}" class="buisness_nav_a">
              <i class="fa fa-tasks"></i>
              <span>Tasks</span>
            </a>
          </li>
          @endif
          @endif
           
          {{-- <li class="{{ active(route('admin.slstes.list'), 'active') }} for_hover">
            <a href="{{ route('admin.slstes.list')}}" class="buisness_nav_a">
              <i class="fa fa-user"></i>
              <span>Lead Management</span>
            </a>
          </li> --}}
          <li class="{{ active(url('admin/newsletter'), 'active') }} for_hover">
            <a href="{{ url('admin/newsletter')}}" class="buisness_nav_a">
              <i class="fa fa-newspaper-o"></i>
              <span>Newsletter</span>
            </a>
          </li>
          <li class="{{ active(url('admin/drip-campaign'), 'active') }} for_hover">
            <a href="{{ url('admin/drip-campaign')}}" class="buisness_nav_a">
              <i class="fa fa-newspaper-o"></i>
              <span>Drip Campaign</span>
            </a>
          </li>
          <li class="{{ active([url('admin/request'), url('admin/demo-request'), url('admin/training-request')], 'active') }} for_hover">
            <a href="{{ url('admin/demo-request') }}" class="buisness_nav_a">
              <i class="fa fa-spinner"></i>
              <span>Request Management</span>
            </a>
          </li>
          <li class="for_hover {{ active(url('admin/pending-universities')) }}">
            <a href="{{ url('admin/pending-universities') }}" class="buisness_nav_a">
              <i class="fa fa-graduation-cap"></i>
              <span>Pending Universities</span>
            </a>
          </li> 
          
        <li class="sidebar-dropdown for_hover  {{ active([url('admin/token-dashboard'), url('admin/manage-tickets'),  url('admin/archived-tickets')], 'opened') }}">
          <a href="#" class="buisness_nav_a">
            <i class="fa fa-ticket"></i>
            <span>Token</span>
          </a>
          <div class="sidebar-submenu">
            <ul>
              <li class="for_hover {{ active(url('admin/token-dashboard'), 'active') }}">
                <a href="{{ url('admin/token-dashboard') }}" class="buisness_nav_a">
                    <span class="lbl">Dashboard</span>
                </a>
            </li> 
            <li class="for_hover {{ active(url('admin/manage-tickets'), 'active') }}">
              <a href="{{ url('admin/manage-tickets') }}" class="buisness_nav_a">
                  <span class="lbl">Active Token</span>
              </a>
            </li>
            <li class="for_hover {{ active(url('admin/archived-tickets'), 'active') }}">
              <a href="{{ url('admin/archived-tickets') }}" class="buisness_nav_a">
                  <span class="lbl">Archived Token</span>
              </a>
          </li>
            </ul>
          </div>
        </li>

        <li class="sidebar-dropdown for_hover  {{ active([url('admin/table_content/list'), url('admin/content_upload/list'),  url('admin/user_manual_note/list'), url('admin/content-note')], 'opened') }}"><li class="sidebar-dropdown for_hover  {{ active([url('admin/table_content/list'), url('admin/content_upload/list'),  url('admin/user_manual_note/list'), url('admin/content-note')], 'opened') }}">
          <a href="#" class="buisness_nav_a">
            <i class="fa fa-folder-open"></i>
            <span> Manage Content </span>
          </a>
          <div class="sidebar-submenu">
            <ul>
              <li class="for_hover {{ active(url('admin/table_content/list'), 'active') }}">
                <a href="{{ url('admin/table_content/list') }}" class="buisness_nav_a">
                    <span class="lbl"> Table of Contents </span>
                </a>
            </li> 
            <li class="for_hover {{ active(url('admin/content_upload/list'), 'active') }}">
              <a href="{{ url('admin/content_upload/list') }}" class="buisness_nav_a">
                  <span class="lbl">Manage UserGuide</span>
              </a>
            </li>
            <li class="for_hover {{ active(url('admin/user_manual_note/list'), 'active') }}">
              <a href="{{ url('admin/user_manual_note/list') }}" class="buisness_nav_a">
                  <span class="lbl">Manage Knowledgebase</span>
              </a>
            </li>
            </ul>
          </div>
        </li>

        <li class="for_hover {{ active(url('admin/manual-note-structure'), 'active') }}">
          <a href="{{ url('admin/manual-note-structure') }}" class="buisness_nav_a">
            <i class="fa fa-book"></i>
            <span>Knowledgebase</span>
          </a>
        </li>
          
          <!-- <li class="red {{ active(route('admin.slstes.list')) }}">
              <a href="{{ route('admin.slstes.list') }}" class="buisness_nav_a">
                  <i class="fa fa-bullhorn" aria-hidden="true"></i>
                  <span class="lbl">Sales Suites</span>
              </a>
          </li> -->
          <!-- <li class="red {{ active(route('admin.emcamp.email-campaign-list')) }}">
              <a href="{{ route('admin.emcamp.email-campaign-list') }}" class="buisness_nav_a">
                  <i class="fa fa-support" aria-hidden="true"></i>
                  <span class="lbl">Email Campaign</span>
              </a>
          </li> -->
          @endif
        </ul>
      </div>
      {{-- <div class="sidebar-footer" style="display: block; bottom: 65px !important;">
        <style type="text/css">
          #sams_apply_nav{
            margin: 0;
          }
          .sidebar-footer .sidebar-menu li a{
            border: none;
          }
        </style>

        <div class="sidebar-menu" style="padding: 0 !important;">
          <ul>
            <li class="{{ active(url('admin/support'), 'active') }} for_hover">
              <a href="{{ url('admin/support')}}">
                <i class="bx bx-support"></i>
                <span>Technical Support</span>
              </a>
            </li>
          </ul>
        </div>

      </div> --}}
    </div>
  </nav>
</div>

  <script type="text/javascript">
    $(function () {

    $(".sidebar-dropdown > a").click(function() {

      var self = $(this);
      var has_class = self.parent().hasClass("opened");

      if(has_class){
        self.parent().removeClass("opened");
        //self.removeClass("opened");
        self.next(".sidebar-submenu").slideUp(200);
      } else{
        self.parent().addClass("opened");
        //self.addClass("opened");
        self.next(".sidebar-submenu").slideDown(200);
      }
});

    $("#close-sidebar").click(function() {
      $(".sidebar_nav_part").removeClass("toggled");
    });
    $("#show-sidebar").click(function() {
      $(".sidebar_nav_part").addClass("toggled");
    });



});
   
   

  </script>
