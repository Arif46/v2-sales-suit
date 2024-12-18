<style type="text/css">
    /*.drop_deg{
        margin-left: 36px;
    }*/

    /*New for right user info*/
    .site-header .user-menu.dropdown .dropdown-toggle{
        line-height: 1;
    }
    .text-dark{
        font-size: small;
    }
    .drop_deg {
            margin-top: -17px;
            margin-left: 37px !important;
            font-size: 11px;
        }
        .page-content{
            color: #343434 !important;
            size: 1rem !important;
            font-weight: 400;
        }
        .text-muted{
            color: rgb(98,95,139) !important;
        }
        .admin_txt{
            color: #625F8B !important;
            font-weight: 600 !important;
        }

.notification_header span{
      font-size: 14px;
      font-weight: 600;
      color: #fff;
      letter-spacing: .3px;
    }
    .notification_header{
      background: #2e58a6;
      border-radius: 6px;
      padding: 20px 0 40px;
      text-align: center;
      border-bottom-left-radius: 0;
      border-bottom-right-radius: 0;
    }
    .notification_content{
      min-height: 125px;
      padding: 10px;
      max-height: 350px;
      overflow-y: auto;
      margin-top: -30px;
    }
    .notification_content .notif_item_card{
      /*box-shadow: 0 10px 20px rgba(0,0,0,0.19), 0 2px 6px rgba(0,0,0,0.23);*/
      padding: 10px;
      margin-bottom: 8px;
      padding: 10px;
      border: 1px solid rgba(0,0,0,.125);
      border-radius: .25rem;
      font-size: 12px;
    }
    .reminder_arrow:after{
      display: none;
    }
    #notification_part .dropdown-menu.show{
      left: -135px !important;
      width: 280px;
    }
    .notification_content::-webkit-scrollbar {
      width: 7px;
    }
    .notification_content::-webkit-scrollbar-track {
      background: #fff;
      border-radius: 5px;
    }
    .notification_content::-webkit-scrollbar-thumb {
      /*background: #00a8ff;*/
      background: linear-gradient(90deg, rgba(183,180,212,1) 0%, rgb(165 164 181) 0%, #fff 75%);
      border-radius: 5px;
    }
    .see_more_btn{
      border-width: 1px !important;
      background-color: #fff !important;
      border-color: #2e58a6 !important;
      color: #2e58a6 !important;
      border-radius: 30px !important;
      padding: 0 10px;
      font-size: 13px;
      letter-spacing: 0.2px;
    }
    .see_more_btn:hover{
      background-color: #2e58a6 !important;
      border-color: #2e58a6 !important;
      color: #fff !important;
    }
    .notification_footer{
      padding: 10px;
      text-align: center;
      border-top: 1px solid lightgray;
      margin-top: 15px;
    }
    #notification_part .dropdown-toggle:after{
      display: none !important;
    }
    .no_notifications{
      margin: 0;
      position: absolute;
      top: 58%;
      left: 50%;
      margin-right: -50%;
      transform: translate(-50%, -50%);
      font-size: 12px;
    }

    /*New button style*/
    #header_new_drop{
    margin-left: -65px;
    padding: 0;
    background: #2e58a6;
    border: none;
  }
  #header_new_drop ul li a{
    font-size: 13px !important;
    font-weight: 300;
    display: block;
  }
  #header_new_drop ul li a .font-icon{
    font-size: 10px !important;
  }
  #header_new_drop ul li *{
    color: #fff;
  }
  #header_new_drop ul li:hover{
    background: #6b6865;
  }
  #header_new_drop ul li:first-child:hover{
    border-top-left-radius: .25rem;
    border-top-right-radius: .25rem;
  }
  #header_new_drop ul li:last-child:hover{
    border-bottom-left-radius: .25rem;
    border-bottom-right-radius: .25rem;
  }
  #header_new_drop ul li{
    padding: 7px 15px;
  }
  #header_new_drop::after{
    content: '';
    border-bottom: 10px solid #2e58a6;
    border-left: 10px solid transparent;
    border-right: 10px solid transparent;
    position: absolute;
    transition: all 0.7s;
    transform: rotate(0deg);
    top: -7px;
    right: 7px;
  }
  .save_btn_new {
    background-color: #2e58a6 !important;
    border-width: 1px !important;
    border-color: #2e58a6 !important;
    color: #fff !important;
    border-radius: 30px !important;
    padding: 0 12px !important;
    height: 28px;
}
.save_btn_new:hover {
    background-color: #fff !important;
    border-color: #2e58a6 !important;
    color: #2e58a6 !important;
}
.site-header .dropdown .btn.dropdown-toggle:after {
    margin-left: 10px;
    display: inline-block;
}

.site-header .site-header-shown{
  display: flex;
}
.site-header .site-header-content{
  height: 50px;
}
/*New button style*/
</style>
<header class="site-header">
    <div class="container-fluid">
        <a href="{{url('admin/dashboard')}}" class="site-logo" style="width: 170px;">
            {{--<img src="{{ asset('/assets/custom/img/sams.png')}}" alt="" style="max-width: 170px; height: 50px;">--}}
            <img src="{{ url('/assets/custom/img/nav_logo_admin.png') }}" alt="" style="max-width: 130px; height: 35px;margin-top: 9px;" onerror="this.src='{{ no_img() }}'"/>
        </a>

        <button id="show-hide-sidebar-toggle" class="show-hide-sidebar" style="left: 0;">
            <span>toggle menu</span>
        </button>

        <button class="hamburger hamburger--htla">
            <span>toggle menu</span>
        </button>
        <div class="site-header-content">
            <div class="site-header-content-in">
                <div class="dropdown tooltips" style="float: right; margin-top: 5px;" title="Notification" id="notification_part">
                      <a href="#" class="header-alarm dropdown-toggle @if(count($unreadnotifications)>0){{'active'}}@endif" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <i class="font-icon-alarm change_pass_btn" style="padding: 5px 6px;"></i>
                        @if(count($unreadnotifications) > 0)
                        <span style="position: absolute; background: #dc3545;border-radius: 50%; margin-left: -14px; margin-top: -3px; color: #fff; font-size: 8.5px;font-family: cursive; width: 12px; height: 12px; text-align-last: center;"><span style="top: -8px; position: relative;">{{ count($unreadnotifications) }}</span></span>
                        @endif
                      </a>
                      <div class="dropdown-menu" style="padding: 0;">
                          <div class="notification_header">
                            <span>Notifications</span>
                            @if(count($unreadnotifications) > 0)
                              <span class="label label-pill label-danger" style="font-size: 13px; background: #fa424a; padding: 1px 5px 1px; border-radius: 5px; color: #fff;font-weight: 300;">{{count($unreadnotifications)}}</span>
                              @endif
                          </div>
                          <div class="notification_content">
                            @forelse($notifications as $notification)
                                  @include('notifications.'.snake_case(class_basename($notification->type)))
                                  @empty
                                  <br>
                                  <p class="text-center no_notifications">0 Notifications</p>
                              @endforelse
                          </div>
                          <div class="notification_footer">
                              <a href="{{url('admin/notifications/show-all')}}" class="btn btn-sm see_more_btn">See More</a>
                          </div>
                      </div>
                </div>


                <div class="site-header-shown"> 


                  <div class="dropdown" style="margin-left: auto; margin-right: 25px;">
                        <button class="btn dropdown-toggle btn-info btn-rounded save_btn_new" id="dd-header-add" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border-radius: 3px !important;">
                           <i class="fa fa-plus" style="font-size: small;"></i> <span style="margin-right: 5px;">New</span>
                           <span style="border-left: 1px solid #898b90; position: absolute;">&nbsp;</span>
                        </button>
                        
                        <div class="dropdown-menu" aria-labelledby="dd-header-add" id="header_new_drop">
                          <ul>
                              {{-- <li class="dropdown-item">
                                <a href=""><span class="font-icon font-icon-user mr-2"></span>Lead</a>
                              </li> --}}
                              <li class="dropdown-item open_modal_page" data-url="{{ route('open.modal-page', ['name'=>'add_edit_admin_task', 'api_token'=>auth_user('admin')->api_token]) }}" data-title="New Task">
                                <a href="javascript:void(0)">
                                  <span class="font-icon fa fa-tasks mr-2"></span>
                                  Task
                                </a>
                              </li>
                              <li class="dropdown-item open_modal_page" data-url="{{ route('open.modal-page', ['name'=>'add_edit_admin_appointment', 'auth_admin_id'=>auth_user('admin')->id]) }}" data-title="New Appointment">
                                <a href="javascript:void(0)">
                                  <span class="font-icon fa fa-coffee mr-2"></span>
                                  Appointment
                                </a>
                              </li>
                              <li class="dropdown-item open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'add_ticket_form', 'auth_admin_id'=>auth_user('admin')->id]) }}" data-title="New Token">
                                <a href="javascript:void(0)">
                                  <span class="font-icon fa fa-ticket mr-2"></span>
                                  Token
                                </a>
                              </li>
                              {{-- <li class="dropdown-item">
                                <a class="add_subagents" href="javascript:void(0)" data-link="" data-title="Create New Sub-Agent"><span class="font-icon font-icon-users mr-2"></span>Sub-Agent</a>
                              </li> --}}
                            </ul>
                        </div>
                    </div>


                    <div class="dropdown user-menu">
                        <button class="dropdown-toggle" id="dd-user-menu" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> 
                          @php 
                            $admin =auth()->guard('admin')->user();
                          @endphp 
                          @if(@$admin->attachment_id != null)
                              <img src="{{ aws_media_url($admin->attachment_id) }}" alt="{{@$admin->name}}" onerror="this.src='{{ no_img() }}'"/>
                          @else 
                              <img src="{{ asset('/assets/img/avatar-2-64.png') }}" alt="" onerror="this.src='{{ no_img() }}'"/>
                          @endif
                            
                        <strong class="text-dark">{{ auth_user('admin')->name }}</strong>
                        </button>
                        <small class="text-muted drop_deg" style="color: #adb7be !important; font-size: 12px;">

                             @if(auth_user('admin')->type == 1)
                                Super Admin
                                @elseif(auth_user('admin')->type == 2)
                                Country Office
                                @elseif(auth_user('admin')->type == 3)
                                Technical Team
                                @elseif(auth_user('admin')->type == 4)
                                Support Team
                                @elseif(auth_user('admin')->type == 5)
                                Marketing Team
                           @endif

                        </small>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dd-user-menu">
                            <a class="dropdown-item open_modal_page" href="#" data-title="Change Login Password" data-url="{{ route('admin.modal-get', ['name'=>'change_password']) }}">
                                <span class="font-icon glyphicon glyphicon-user"></span>
                                Change Password
                            </a>
                            {{-- <a class="dropdown-item" href="#"><span class="font-icon glyphicon glyphicon-question-sign"></span>Help</a> --}}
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