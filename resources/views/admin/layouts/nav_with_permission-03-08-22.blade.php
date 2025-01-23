<style type="text/css">
    .side-menu-list>li.aquamarine .fa, .side-menu-list>li.aquamarine .font-icon, .side-menu-list>li.aquamarine .glyphicon{
        color: #625f8b;
    }
    .side-menu-list>li.red .fa, .side-menu-list>li.red .font-icon, .side-menu-list>li.red .glyphicon{
        color: #625f8b;
    }
</style>

<div class="mobile-menu-left-overlay"></div>
<nav class="side-menu">
    <ul class="side-menu-list">

        {{-- @if(Auth::guard('admin')->user()->type!=2) --}}
       
        <li class="red">
            <a href="{{ url('admin/dashboard')}}">
                <i class="font-icon fa fa-tachometer"></i>
                <span class="lbl">Dashboard</span>
            </a>
        </li>
      


@if(Auth::guard('admin')->user()->type==1 || Auth::guard('admin')->user()->type==5 || Auth::guard('admin')->user()->type==2)
        

        <!---------------- New Comment::SAMS CRM---------->


        @if(admin_permission('member_list:138',Auth::guard('admin')->user())) 

         <li class="with-sub {{ active([url('admin/crm_trial'), url('admin/crm_paid'), url('admin/crm_incomplete'), url('admin/crm_exclusive')], 'opened') }}">
            <span style="padding-left: 45px;">
                <i class="font-icon fa fa-users"></i>
                <span class="lbl">SAMS CRM</span>
            </span>
            <ul> 
                <li class="{{ active(url('admin/crm_trial')) }}">
                    <a href="{{ url('admin/crm_trial') }}" style="padding-left: 60px;">
                        <span class="lbl">Trial Accounts</span>
                    </a>
                </li> 
                <li class="{{ active(url('admin/crm_paid')) }}">
                    <a href="{{ url('admin/crm_paid') }}" style="padding-left: 60px;">
                        <span class="lbl">Paid Accounts</span>
                    </a>
                </li> 
                <li class="{{ active(url('admin/crm_incomplete')) }}">
                    <a href="{{ url('admin/crm_incomplete') }}" style="padding-left: 60px;">
                        <span class="lbl">Incomplete</span>
                    </a>
                </li> 

                <li class="{{ active(url('admin/crm_exclusive')) }}">
                    <a href="{{ url('admin/crm_exclusive') }}" style="padding-left: 60px;">
                        <span class="lbl">Exclusive</span>
                    </a>
                </li> 

                <li class="{{ active(url('admin/crm_all')) }}">
                    <a href="{{ url('admin/crm_all') }}" style="padding-left: 60px;">
                        <span class="lbl">All Subscribers</span>
                    </a>
                </li> 
                
           </ul>
        </li> 

    @endif 

         <!---------------- End New Comment::SAMS CRM---------->






        {{-- @if(admin_permission('apply_members',Auth::guard('admin')->user())) --}}
            

            <!---------------- New Comment::SAMS Apply---------->
        
            {{-- <li class="with-sub {{ active([url('admin/applymembers'), url('admin/apply_portal_user')], 'opened') }}">
                <span style="padding-left: 45px;">
                    <i class="font-icon fa fa-users"></i>
                    <span class="lbl">SAMS Apply</span>
                </span>
                <ul> 
                    <li class="{{ active(url('admin/applymembers')) }}">
                        <a href="{{ url('admin/applymembers') }}" style="padding-left: 60px;">
                            <span class="lbl">Apply Service</span>
                        </a>
                    </li> 
                    <li class="{{ active(url('admin/apply_portal_user')) }}">
                        <a href="{{ url('admin/apply_portal_user') }}" style="padding-left: 60px;">
                            <span class="lbl">Subscribers</span>
                        </a>
                    </li> 
                   
               </ul>
            </li> --}}
           
           {{--  @endif
        @endif --}}


        <!---------------- End New Comment::SAMS Apply---------->



        {{-- @if(Auth::guard('admin')->user()->id==38 || Auth::guard('admin')->user()->id==28 || Auth::guard('admin')->user()->id==6) --}}
        {{-- @if(admin_permission('invoice:139',Auth::guard('admin')->user()))
        <li class="red {{ active(route('admin.invoice.invoice_list')) }}">
            <a href="{{ route('admin.invoice.invoice_list') }}">
                <i class="font-icon fa fa-money"></i>
                <span class="lbl">Invoice List</span>
            </a>
        </li>
        @endif --}}






        <!-----------New Comment :: Invoice List------------------------------------->

     @if(admin_permission('invoice:139',Auth::guard('admin')->user()))
            <li class="aquamarine with-sub {{ active([route('admin.invoice.invoice_list'), url('admin/invoice/invoice-report')], 'opened') }}">
            <span>
                <i class="font-icon fa fa-money"></i>
                <span class="lbl">Invoice List</span>
            </span>
            <ul>
                
                
                <li class="{{ active(route('admin.invoice.invoice_list')) }}">
                    <a href="{{ route('admin.invoice.invoice_list') }}">
                        <span class="lbl">All Invoice</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/ainvoice/invoice-report/final-report')) }}">
                    <a href="{{ url('admin/invoice/invoice-report/final-report') }} ">
                        <span class="lbl">Invoice Report</span>
                    </a>
                </li> 

            </ul>
            </li>
        @endif 


        <!-----------End New Comment :: Invoice List------------------------------------->


        {{-- @if(Auth::guard('admin')->user()->type==1 || auth_user('admin')->id==37 || auth_user('admin')->id==38) --}}



         <!-----------New Comment :: Active User List------------------------------------->

        {{-- @if(admin_permission('active_user_list:140',Auth::guard('admin')->user()))
        <li class="red {{ active(route('admin.active_user.active_user_list')) }}">
            <a href="{{ route('admin.active_user.active_user_list') }}">
                <i class="glyphicon glyphicon-transfer"></i>
                <span class="lbl">Active User List</span>
            </a>
        </li>
        @endif --}}

         <!-----------End New Comment :: Active User List------------------------------------->



       {{--  @if(Auth::guard('admin')->user()->type==1 || Auth::guard('admin')->user()->type==5 || Auth::guard('admin')->user()->type==3) --}}




        <!-----------New Comment :: Subscriber Country------------------------------------->


        {{-- @if(admin_permission('subscriber_country:141',Auth::guard('admin')->user()))
        <li class="red with-sub {{ active(url('admin/subscriber_country')) }}">
            <a href="{{ url('admin/subscriber_country')}}">
                <i class="font-icon fa fa-flag-checkered"></i>
                <span class="lbl">Subscriber Country</span>
            </a>
        </li> --}}


        <!----------End New Comment :: Active User List------------------------------------->



       {{--   <li class="orange-red {{ active(route('admin.manage-tickets.index')) }}">
            <a href="{{ route('admin.manage-tickets.index') }}">
                <i class="font-icon font-icon-award"></i>
                <span class="lbl">Tickets</span>
            </a>
        </li> --}}
 
       {{--  @endif --}}
       
        <!-- <li class="pink">
            <a href="#" class="disable-link">
                <i class="font-icon fa fa-paperclip"></i>
                <span class="lbl">Invoice</span>
            </a>
        </li>
        <li class="orange-red">
            <a href="#" class="disable-link">
                <i class="font-icon font-icon-help"></i>
                <span class="lbl">Support</span>
            </a>
        </li> -->

       {{--  @if(Auth::guard('admin')->user()->type==3) --}}



        <!---------- New Comment :: Universities------------------------------------->

        {{-- @if(admin_permission('universities:142',Auth::guard('admin')->user()))
        <li class="with-sub">
            <span style="padding-left: 45px;">
                <span class="lbl">Universities</span>
            </span>
            <ul> 
                <li>
                    <a href="{{ url('admin/approved-universities') }}" style="padding-left: 60px;">
                        <span class="lbl">- Approved Universities</span>
                    </a>
                </li> 
                
                <li>
                    <a href="{{ url('admin/pending-universities') }}" style="padding-left: 60px;">
                        <span class="lbl">- Pending Universities</span>
                    </a>
                </li>
               
            </ul>
        </li>
        @endif --}}


        <!----------End New Comment ::Universities------------------------------------->




        <!---------- New Comment ::Local Universities------------------------------------->

        {{-- @if(admin_permission('local_universities:200',Auth::guard('admin')->user()))
         <li class="red"> 
            <a href="{{ url('admin/local-universities') }}">
                 <i class="font-icon fa fa-university" aria-hidden="true"></i>
                <span class="lbl">Local Universities</span>
            </a> 
        </li>
        @endif --}}

        <!----------End New Comment ::Local Universities------------------------------------->




        <!---------- New Comment ::Pathway Providers------------------------------------->

        {{-- @if(admin_permission('pathway_providers:143',Auth::guard('admin')->user()))
        <li class="red">
            <a href="{{ url('admin/university_groups')}}">
                <i class="font-icon fa fa-tachometer"></i>
                <span class="lbl">Pathway Providers</span>
            </a>
        </li>
        @endif --}}

         <!----------End New Comment ::Pathway Providers------------------------------------->




        <!---------- New Comment ::Demo Booking------------------------------------->

       {{--  @if(admin_permission('demo_booking:144',Auth::guard('admin')->user()))

        <li class="aquamarine with-sub {{ active([route('admin.demo-booking.available-dates'), route('admin.demo-booking.list'), route('admin.demo-booking.available-countries')], 'opened') }}">
            <span>
                <i class="font-icon fa fa-calendar-o" aria-hidden="true"></i>
                <span class="lbl">Demo Booking</span>
            </span>
            <ul> --}}

                {{-- @if(auth_user('admin')->type==1 || auth_user('admin')->id==38) --}}
                 {{-- @if(admin_permission('demo_countries:145',Auth::guard('admin')->user()))
                <li class="{{ active(route('admin.demo-booking.available-countries')) }}">
                    <a href="{{ route('admin.demo-booking.available-countries') }}">
                        <span class="lbl">Available Countries</span>
                    </a>

                </li>
                @endif

                @if(admin_permission('demo_dates:146',Auth::guard('admin')->user()))

                <li class="{{ active(route('admin.demo-booking.available-dates')) }}">
                    <a href="{{ route('admin.demo-booking.available-dates') }}">
                        <span class="lbl">Available Dates</span>
                    </a>
                </li>
                @endif
                @if(admin_permission('demo_booking_list:147',Auth::guard('admin')->user()))
                <li class="{{ active(route('admin.demo-booking.list')) }}">
                    <a href="{{ route('admin.demo-booking.list') }}">
                        <span class="lbl">Booking List</span>
                    </a>
                </li>
                @endif
            </ul>
        </li>
        @endif --}}

        <!----------End New Comment ::Demo Booking------------------------------------->


        <!---------- New Comment ::Appointments------------------------------------->

        {{-- @if(admin_permission('appointments:148',Auth::guard('admin')->user()))
        <li class="red {{ active(route('admin.appointments')) }}">
            <a href="{{ route('admin.appointments') }}">
                <i class="font-icon fa fa-coffee" aria-hidden="true"></i>
                <span class="lbl">Appointments</span>
            </a>

        </li>
        @endif --}}

        <!----------End New Comment ::Appointments------------------------------------->



        {{-- @if(admin_permission('tasks:149',Auth::guard('admin')->user())) 
        <li class="red {{ active(route('admin.tasks')) }}">
            <a href="{{ route('admin.tasks') }}">
                <i class="fa fa-tasks" aria-hidden="true"></i>
                <span class="lbl">Tasks</span>
            </a>

        </li>
        @endif --}}

        @if(admin_permission('tasks:149', auth_user('admin')))
        <li class="aquamarine with-sub {{ active([route('admin.tasks'), route('admin.tasks-report'), route('admin.tasks-overview')], 'opened') }}">
            <span>
                <i class="font-icon fa fa-tasks"></i>
                <span class="lbl">Tasks</span>
            </span>
            <ul>
                
                
                <li class="{{ active(route('admin.tasks')) }}">
                    <a href="{{ route('admin.tasks') }}">
                        <span class="lbl">My Task</span>
                    </a>
                </li>
                @if(admin_permission('configuration:151', auth_user('admin')))

                <li class="{{ active(route('admin.tasks-report')) }}">
                    <a href="{{ route('admin.tasks-report') }}">
                        <span class="lbl">Task Report</span>
                    </a>
                </li>
                @endif

                {{-- <li class="{{ active(route('admin.tasks-overview')) }}">
                    <a href="{{ route('admin.tasks-overview') }}">
                        <span class="lbl">Task Overview</span>
                    </a>
                </li> --}}

            </ul>
        </li>
         @endif

         @endif
       {{--  @if(Auth::guard('admin')->user()->type==1) --}}



        <!---------- New Comment ::Settings------------------------------------->


        {{-- @if(admin_permission('settings:150',Auth::guard('admin')->user())) 
        <li class="aquamarine with-sub {{ active([url('admin/default-remarks'), url('admin/countries'), url('admin/student_requirements'), url('admin/levels'), url('admin/language_tests'), url('admin/university_groups'), url('admin/course_groups'), url('admin/courses'), url('admin/documents'), url('admin/channels'), url('admin/videos'), url('admin/loginSources')], 'opened') }}">
            <span>
                <i class="font-icon fa fa-cogs"></i>
                <span class="lbl">Settings</span>
            </span>
            <ul>
                <li class="{{ active(url('admin/default-remarks')) }}">
                    <a href="{{ url('admin/default-remarks') }}">
                        <span class="lbl">Default Remarks</span>
                    </a>
                </li>
                <li class="{{ active(url('admin/countries')) }}">
                    <a href="{{ url('admin/countries') }}">
                        <span class="lbl">Destination Countries</span>
                    </a>
                </li>
                <li class="{{ active(url('admin/student_requirements')) }}">
                    <a href="{{ url('admin/student_requirements') }}">
                        <span class="lbl">Student Requirements</span>
                    </a>
                </li>
                <li class="{{ active(url('admin/levels')) }}">
                    <a href="{{ url('admin/levels') }}">
                        <span class="lbl">Academic Levels</span>
                    </a>
                </li>
                <li class="{{ active(url('admin/language_tests')) }}">
                    <a href="{{ url('admin/language_tests') }}">
                        <span class="lbl">Language Tests</span>
                    </a>
                </li>  --}}
                
                {{-- <li>
                    <a href="{{ url('admin/universities') }}">
                        <span class="lbl">Universities</span>
                    </a>
                </li> --}}
                {{-- <li class="with-sub {{ active([url('admin/approved-universities'), url('admin/pending-universities')], 'opened') }}">
                    <span style="padding-left: 45px;">
                        <span class="lbl">Universities</span>
                    </span>
                    <ul>
                        <li class="{{ active(url('admin/approved-universities')) }}">
                            <a href="{{ url('admin/approved-universities') }}" style="padding-left: 60px;">
                                <span class="lbl">- Approved Universities</span>
                            </a>
                        </li>
                        <li class="{{ active(url('admin/pending-universities')) }}">
                            <a href="{{ url('admin/pending-universities') }}" style="padding-left: 60px;">
                                <span class="lbl">- Pending Universities</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="{{ active(url('admin/university_groups')) }}">
                    <a href="{{ url('admin/university_groups') }}">
                        <span class="lbl">Groups</span>
                    </a>
                </li>
                <li class="{{ active(url('admin/course_groups')) }}">
                    <a href="{{ url('admin/course_groups') }}">
                        <span class="lbl">Course Groups</span>
                    </a>
                </li>
                <li class="{{ active(url('admin/courses')) }}">
                    <a href="{{ url('admin/courses') }}">
                        <span class="lbl">Courses</span>
                    </a>
                </li>
                <li class="{{ active(url('admin/documents')) }}">
                    <a href="{{ url('admin/documents') }}">
                        <span class="lbl">Document List</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="disable-link">
                        <span class="lbl">Currency</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/payment-purpose')) }}">
                    <a href="{{ url('admin/payment-purpose') }}">
                        <span class="lbl">Payment Purpose</span>
                    </a>
                </li> 
               
                <li class="{{ active(url('admin/channels')) }}">
                    <a href="{{ url('admin/channels') }}">
                        <span class="lbl">Channels</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/videos')) }}">
                    <a href="{{ url('admin/videos') }}">
                        <span class="lbl">Videos</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/loginSources')) }}">
                    <a href="{{ url('admin/loginSources') }}">
                        <span class="lbl">Login Sources</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/course_levels')) }}">
                    <a href="{{ url('admin/course_levels') }}">
                        <span class="lbl">Course Level</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/visa_types')) }}">
                    <a href="{{ url('admin/visa_types') }}">
                        <span class="lbl">Visa Type</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/new-permissions')) }}">
                    <a href="{{ url('admin/new-permissions') }}">
                        <span class="lbl">New Apply Permissions</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/roles')) }}">
                    <a href="{{ url('admin/roles') }}">
                        <span class="lbl">Role</span>
                    </a>
                </li>

                 <li class="{{ active(url('admin/franchise-companies')) }}">
                    <a href="{{ url('admin/franchise-companies') }}">
                        <span class="lbl">Franchise Companies</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/franchise-user')) }}">
                    <a href="{{ url('admin/franchise-user') }}">
                        <span class="lbl">Franchise User</span>
                    </a>
                </li>

            </ul>
        </li>
       
        @endif --}}

        <!----------End New Comment ::Settings------------------------------------->

        {{--  configuration --}}
       {{--  @if(Auth::guard('admin')->user()->type==1) --}}



       
       
        {{-- @if(admin_permission('configuration:151',Auth::guard('admin')->user()))
        <li class="aquamarine with-sub {{ active([url('admin/packages'),url('admin/coupons'), url('admin/taskcategory'), url('admin/permissions'), url('admin/companyComsPurpose'), url('admin/companyTaskType'), url('admin/package-addons')], 'opened') }}">
            <span>
                <i class="font-icon fa fa-cogs"></i>
                <span class="lbl">Configuration</span>
            </span>
            <ul>
                
                
                <li class="{{ active(url('admin/packages')) }}">
                    <a href="{{ url('admin/packages') }}">
                        <span class="lbl">Packages</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/package-addons')) }}">
                    <a href="{{ url('admin/package-addons') }}">
                        <span class="lbl">Package Addons</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/coupons')) }}">
                    <a href="{{ url('admin/coupons') }}">
                        <span class="lbl">Coupons</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/taskcategory')) }}">
                    <a href="{{ url('admin/taskcategory') }}">
                        <span class="lbl">Task Type</span>
                    </a>
                </li>
               


                <li class="{{ active(url('admin/permissions')) }}">
                    <a href="{{ url('admin/permissions') }}">
                        <span class="lbl">Permissions</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/default-permissions')) }}">
                    <a href="{{ url('admin/default-permissions') }}">
                        <span class="lbl">Default Permissions</span>
                    </a>
                </li>

                <li class="{{ active(url('admin/companyComsPurpose')) }}">
                    <a href="{{ url('admin/companyComsPurpose') }}">
                        <span class="lbl">M. Coms Purpose</span>
                    </a>
                </li>
                <li class="{{ active(url('admin/companyTaskType')) }}">
                    <a href="{{ url('admin/companyTaskType') }}">
                        <span class="lbl">M. Task Type</span>
                    </a>
                </li> --}}

                {{-- <li class="{{ active(route('admin.demo-booking.available-countries')) }}">
                    <a href="{{ route('admin.demo-booking.available-countries') }}">
                        <span class="lbl">Demo Booking Countries</span>
                    </a>

                </li> --}}

           {{--  </ul>
        </li>
         @endif --}}
       
        {{-- @if(admin_permission('token:152',Auth::guard('admin')->user()))
        <li class="with-sub">
            <span>
                <i class="fa fa-ticket" aria-hidden="true"></i>
                <span class="lbl">Token</span>
            </span>
            <ul>
                @if(admin_permission('token_dashboard:153',Auth::guard('admin')->user()))
                <li class="{{ url('admin/token-dashboard') }}">
                    <a href="{{ url('admin/token-dashboard') }}" >
                        <span class="lbl">Dashboard</span>
                    </a>
                </li>
                @endif
                @if(admin_permission('token_active:154',Auth::guard('admin')->user()))
                 <li class="{{ url('admin/manage-tickets') }}">
                    <a href="{{ url('admin/manage-tickets') }}" >
                        <span class="lbl">Active Token</span>
                    </a>
                </li>
                @endif --}}
                 {{-- @if(Auth::guard('admin')->user()->type==1 || Auth::guard('admin')->user()->is_supervisor==1 ) --}}
                {{-- @if(admin_permission('token_archived:155',Auth::guard('admin')->user()))
                 <li class="{{ url('admin/archived-tickets') }}">
                    <a href="{{ url('admin/archived-tickets') }}" >
                        <span class="lbl">Archived Token</span>
                    </a>
                </li>
                @endif --}}


                <!---New Comment ----------------------->

               {{--  @if(admin_permission('token_department:156',Auth::guard('admin')->user()))
                <li class="{{ url('admin/department') }}">
                    <a href="{{ url('admin/department') }}">
                        <span class="lbl">Department</span>
                    </a>
                </li>
                @endif --}}



               {{--  <li class="{{ url('admin/products') }}">
                    <a href="{{ url('admin/products') }}" >
                        <span class="lbl">Products</span>
                    </a>
                </li> --}}




                {{-- @if(admin_permission('token_priority:157',Auth::guard('admin')->user()))
                <li class="{{ url('admin/ticket-priority') }}">
                    <a href="{{ url('admin/ticket-priority') }}" >
                        <span class="lbl">Priority</span>
                    </a>
                </li>
                @endif
                @if(admin_permission('token_tags:158',Auth::guard('admin')->user()))
                <li class="{{ url('admin/ticket-tags') }}">
                    <a href="{{ url('admin/ticket-tags') }}" >
                        <span class="lbl">Tags</span>
                    </a>
                </li>
                @endif
                @if(admin_permission('token_problem_area:159',Auth::guard('admin')->user()))
                <li class="{{ url('admin/problem-area') }}">
                    <a href="{{ url('admin/problem-area') }}" >
                        <span class="lbl">Problem Area</span>
                    </a>
                </li>
                @endif
                @if(admin_permission('token_report:160',Auth::guard('admin')->user()))
                <li class="with-sub">
                    <span style="padding-left: 45px;">
                        <span class="lbl">Report</span>
                    </span>
                    <ul>
                        <li class="{{ active(url('admin/activities-report')) }}">
                            <a href="{{ url('admin/activities-report') }}" style="padding-left: 60px;">
                                <span class="lbl">- Activity Report</span>
                            </a>
                        </li>
                        <li class="{{ active(url('admin/status-wise-report')) }}">
                            <a href="{{ url('admin/status-wise-report') }}" style="padding-left: 60px;">
                                <span class="lbl">- Status Wise Report</span>
                            </a>
                        </li> 
                        
                        <li class="{{ active(url('admin/reassigned-report')) }}">
                            <a href="{{ url('admin/reassigned-report') }}" style="padding-left: 60px;">
                                <span class="lbl">- Reassigned/Escalation</span>
                            </a>
                        </li>

                         <li class="{{ active(url('admin/reopened-report')) }}">
                            <a href="{{ url('admin/reopened-report') }}" style="padding-left: 60px;">
                                <span class="lbl">- Reopened Report</span>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif
            </ul>
        </li>
        @endif --}}

        {{-- @if(admin_permission('admins:162',Auth::guard('admin')->user()))
        <li class="red {{ active(route('admin.mkts.index')) }}">
            <a href="{{ route('admin.mkts.index') }}">
                <i class="fa fa-bullhorn" aria-hidden="true"></i>
                <span class="lbl">Marketing Suites</span>
            </a>
        </li>
        @endif --}}

       
        <li class="red {{ active(route('admin.slstes.list')) }}">
            <a href="{{ route('admin.slstes.list') }}">
                <i class="fa fa-bullhorn" aria-hidden="true"></i>
                <span class="lbl">Sales Suites</span>
            </a>
        </li>
  


        
        {{-- @if(admin_permission('admins:202',Auth::guard('admin')->user()))

        <li class="red {{ active(url('admin/mail-sent-report')) }}">
            <a href="{{ url('admin/mail-sent-report') }}">
                <i class="font-icon font-icon-mail"></i>
                <span class="lbl">Mail Sent Report</span>
            </a>
        </li>
        @endif --}}

        {{-- @if(Auth::guard('admin')->user()->type==1) --}}
        {{-- @if(admin_permission('admins:161',Auth::guard('admin')->user()))

        <li class="red {{ active(url('admin/admins')) }}">
            <a href="{{ url('admin/admins') }}">
                <i class="font-icon font-icon-users"></i>
                <span class="lbl">Admins</span>
            </a>
        </li>
        @endif  --}}
        {{--conf ends --}}

    </ul>
</nav><!--.side-menu-->
