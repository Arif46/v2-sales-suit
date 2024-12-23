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
      left: -45px !important;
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


.site-header {
    height: 65px;
    padding: 12px 15px 6px 0;
    max-height: 65px;
    box-shadow: 0 14px 28px rgb(0 0 0 / 0%), 0 -3px 10px rgb(0 0 0 / 30%);
}
#main_head {
    display: flex;
}
#main_head .left{
    width: 60%;
  }
  #main_head .middle{
    width: 0%;
  }
  #main_head .right{
    width: 40%;
    margin-left: 25px;
    right: 15px;
    position: absolute;
  }
  .user_part{
    align-self: center;
  }
  .user_part .user_img{
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
  }
  .user_part .dropdown-menu.show{
    position: absolute;
    transform: translate3d(0px, 40px, 0px);
    top: 5px !important;
    left: 0px;
    will-change: transform;
    width: 245px;
    margin-left: -203px;
    padding: 15px;
    border: none;
    box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;
    border-radius: 2px;

  }
  .user_part .dropdown-menu.show .user_info {
    display: flex;
    width: 100%;
    margin-bottom: 15px;
    border-radius: 2px;
    border: none;
    line-height: 1.2;
    border-radius: 4px;
    border: none;
    padding: 0 3px;
}
.user_part .dropdown-menu.show .user_info .left {
    width: 55px !important;
    align-self: center;
}
.user_part .dropdown-menu.show .user_info .left img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
}
.user_part .dropdown-menu.show .user_info .left .img_and_img_div {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    padding: 16px 12px;
    background: #dedbf1;
    font-size: 13px;
    font-weight: 600;
    text-align: center;
    letter-spacing: 1px;
}
.user_part .dropdown-menu.show .user_info .right {
    width: calc(100% - 55px) !important;
    align-self: center !important;
    position: inherit !important;
    margin-left: 0 !important;
}
.user_part .dropdown-menu.show .user_info .right .name {
    font-size: 16px;
    font-weight: 600;
    color: rgb(57, 59, 62);
    display: block;
}
.user_part .dropdown-menu.show .user_info .right .designation {
    color: #343434;
    font-weight: 400;
}
  .user_part .dropdown-menu .user_name{
    font-size: 13px; 
    font-weight: bold;
    color: #625f8b;
    line-height: 1;
  }
  .user_part .dropdown-menu .user_designation{
    font-size: 12px;
  }
  .user_part .logout_line{
    line-height: 20px;
  }
  .user_part .logout_line a{
    color: #2e1153;
  }
  .user_part .user_name_text_box {
    height: 33px;
    width: 33px;
    cursor: pointer;
    border: 1px solid #e0e0e5;
    padding: 8px 6px;
    text-align: center;
    font-size: 11px;
    font-weight: 700;
    color: #2e1153;
    letter-spacing: 1px;
    background: #dedbf1;
}
  .user_part .dropdown-toggle:after{
    display: none;
  }
  .user_part .dropdown-menu::after{
    content: '';
    border-bottom: 8px solid #e8e5ff;
    border-left: 10px solid transparent;
    border-right: 10px solid transparent;
    position: absolute;
    transition: all 0.7s;
    transform: rotate(0deg);
    top: -8px;
    right: 13px;
  }

  .user_info_lower_part ul li a .fa, .user_info_lower_part ul li a .bx{
    background: #dedbf1;
    padding: 6px 7px;
    border-radius: 50%;
    margin-right: 5px;
  }
  .user_info_lower_part ul li{
    padding: 10px;
    border-radius: .25rem;
  }
  .user_info_lower_part ul li a{
    color: #2e1153;
    font-size: 14px;
    font-weight: 500;
    display:  block;
  }
  .user_info_lower_part ul li:hover{
    background: rgb(245, 244, 253);
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
  }
  .user_info_lower_part ul li:first-child{
    border-top: 1px solid #e7e6e8;
    border-bottom: 1px solid #e7e6e8;
    border-radius: 0;
  }
  .change_pass_btn{
    margin-top: 7px;
    /*color: #0082c6;*/
    color: #2e1153;
    border: 1px solid #dedbf1;
    border-radius: 50%;
    padding: 5px 6px;
    margin-right: 8px;
    background: #dedbf1;
  }
  .change_pass_btn:hover {
    color: #ff7f00;
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
    border: 1px solid #ff7f00 !important;
  }
  .site-header .dropdown a.dropdown-toggle{
    display: inline;
  }
  .site-header .header-alarm i {
    font-size: 15px;
    top: 2px;
    position: inherit;
  }
  .spacing_dropdown{
    align-self: center;
  }
  .spacing_dropdown .user_img{
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
  }
  .spacing_dropdown .dropdown-menu.show{
    position: absolute;
    transform: translate3d(0px, 40px, 0px);
    top: 5px !important;
    left: 0px;
    will-change: transform;
    width: 245px;
    margin-left: -203px;
    padding: 15px;
    border: none;
    box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;
    border-radius: 2px;

  }
  .spacing_dropdown .dropdown-menu.show .user_info {
    display: flex;
    width: 100%;
    margin-bottom: 15px;
    border-radius: 2px;
    border: none;
    line-height: 1.2;
    /*background-image: linear-gradient(to right, #dedbf1 , #f5f4fd);
    padding: 7px 10px;*/
    border-radius: 4px;
    border: none;
    padding: 0 3px;
}
  .spacing_dropdown .dropdown-toggle:after{
    display: none;
  }
  .spacing_dropdown .dropdown-menu::after{
    content: '';
    border-bottom: 8px solid #e8e5ff;
    border-left: 10px solid transparent;
    border-right: 10px solid transparent;
    position: absolute;
    transition: all 0.7s;
    transform: rotate(0deg);
    top: -8px;
    right: 13px;
  }

  .spacing_dropdown_content ul li a .fa, .user_info_lower_part ul li a .bx{
    background: #dedbf1;
    padding: 6px 7px;
    border-radius: 50%;
    margin-right: 5px;
  }
  .spacing_dropdown_content ul li{
    padding: 10px;
    border-radius: .25rem;
  }
  .spacing_dropdown_content ul li a{
    color: #2e1153;
    font-size: 14px;
    font-weight: 500;
    display:  block;
  }
  .spacing_dropdown_content ul li:hover{
    background: rgb(245, 244, 253);
    transition: all 1s cubic-bezier(0.19, 1, 0.22, 1) 0s;
  }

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
            <div class="site-header-content-in" id="main_head">
                <div class="left">
                  
                </div>
                <div class="middle">
                  
                </div>
                <div class="right">
                  <div style="width: 100%; padding-left: 0px; display: flex; justify-content: flex-end;">

                    <div class="spacing_dropdown">
                      <i class="fa fa-plus change_pass_btn hand for_billing_hover  dropdown-toggle tooltips" title="Tasks" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="margin-top: 1px;font-size: 1rem;padding: .4rem .5rem;"></i>
                      
                      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        <div class="spacing_dropdown_content">
                          <ul>
                            <li>
                              <a class="open_modal_page" href="javascript:void(0)" data-title="Add Task" data-url="{{ route('open.modal-page', ['name'=>'add_edit_admin_task', 'api_token'=>auth_user('admin')->api_token]) }}"><i class="fa fa-tasks"></i>Create New Task</a>
                            </li>
                            <li>
                              <a class="open_modal_page" href="javascript:void(0)" data-title="Add Appointment" data-url="{{ route('open.modal-page', ['name'=>'add_edit_admin_appointment', 'auth_admin_id'=>auth_user('admin')->id]) }}"><i class="fa fa-coffee"></i>Create New Appointment</a>
                            </li>
                            {{-- <li>
                              <a href="javascript:void(0)" class="open_modal_page" data-url="{{ route('open.modal-page', ['name'=>'create_token', 'auth_admin_id'=>auth_user('admin')->id,'current_url'=>url()->current()]) }}"><i class="fa fa-support"></i> Create Token</a>
                            </li> --}}
                            
                          </ul>
                        </div>

                      </div>
                    </div>

                      <div class="dropdown tooltips" style="float: right; margin-top: 0px;" title="Notification" id="notification_part">
                            <a href="#" class="header-alarm dropdown-toggle @if(count($unreadnotifications)>0){{'active'}}@endif" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="font-icon-alarm change_pass_btn" style="padding: 6px 7px 4px;"></i>
                              @if(count($unreadnotifications) > 0)
                              <span style="position: absolute; background: #dc3545;border-radius: 50%;     margin-left: -17px; margin-top: -1px; color: #fff; font-size: 8.5px;font-family: cursive; width: 12px; height: 12px; text-align-last: center;"><span style="top: -8px; position: relative;">{{ count($unreadnotifications) }}</span></span>
                              @endif
                            </a>
                            <div class="dropdown-menu" style="padding: 0;">
                                <div class="notification_header">
                                  <span>Notifications</span>
                                  @if(count($unreadnotifications) > 0)
                                    <span class="label label-pill label-danger" style="font-size: 13px; background: #fa424a; padding: 1px 5px 1px; border-radius: 5px; color: #fff;font-weight: 300;">{{count($unreadnotifications)}}
                                    </span>
                                  @endif
                                </div>
                                <div class="notification_content">
                                  @forelse($notifications as $notification)
                                        @includeIf('notifications.'.Illuminate\Support\Str::snake(class_basename($notification->type)))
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

                          <div class="user_part">

                            @php 
                              $admin =auth()->guard('admin')->user();
                            @endphp 

                            @if(@$admin->attachment_id != null)
                            <img src="{{ aws_media_url($admin->attachment_id) }}" class="img-responsive dropdown-toggle user_img" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" alt="{{@$admin->name}}">
                            @else
                            <div class="user_name_text_box dropdown-toggle user_img" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ name_initials(auth_user('admin')->name) }}</div>
                            @endif
                            
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                              <div class="user_info">
                                <div class="left">

                                  @if(@$admin->attachment_id != null)
                                  <img src="{{ aws_media_url($admin->attachment_id) }}" class="img-responsive" alt="{{@$admin->name}}">
                                  @else
                                  <div class="img_and_img_div">{{ name_initials(auth_user('admin')->name) }}</div>
                                  @endif

                                </div>
                                <div class="right" style="align-self: center;">

                                  <span class="name">{{ auth_user('admin')->name }}</span>
                                  <span class="designation">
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
                                  </span>

                                </div>
                              </div>

                              <div class="user_info_lower_part">
                                <ul>
                                  <li>
                                    <a href="javascript:void(0)" class="open_modal_page" data-url="{{ route('admin.modal-get', ['name'=>'add_ticket_form', 'auth_admin_id'=>auth_user('admin')->id]) }}" data-title="New Token"><i class="bx bx-support"></i>Create Token</a>
                                  </li>
                                  <li>
                                    <a href="javascript:void(0)" data-url="{{ route('admin.modal-get', ['name'=>'change_password']) }}" data-title="Change Login Password" class="open_modal_page"><i class="fa fa-cog"></i>Change Password</a>
                                  </li>
                                  <li>
                                    <a href="{{ url('/admin/logout') }}"
                                        onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();"><i class="fa fa-sign-out"></i>Logout</a>
                                    <form id="logout-form" action="{{ url('/admin/logout') }}" method="POST" style="display: none;">
                                        {{ csrf_field() }}
                                    </form>
                                  </li>
                                </ul>
                              </div>

                            </div>
                          </div>

                  </div>
                </div>
            </div><!--site-header-content-in-->
        </div><!--.site-header-content-->
    </div><!--.container-fluid-->
</header><!--.site-header-->