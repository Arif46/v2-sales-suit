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
        

       {{--  @if(Auth::guard('admin')->user()->type==1 || Auth::guard('admin')->user()->type==5 || Auth::guard('admin')->user()->type==2) --}}
        
        {{--
        <li class="red {{ active(route('admin.members.index')) }}">
            <a href="{{ route('admin.members.index') }}">
                <i class="font-icon fa fa-users"></i>
                <span class="lbl">Members</span>
            </a>
        </li>
        --}}
        <li class="with-sub {{ active([url('admin/crm_trial'), url('admin/crm_paid'), url('admin/crm_incomplete'), url('admin/crm_exclusive')], 'opened') }}">
            <span style="padding-left: 45px;">
                <i class="font-icon fa fa-users"></i>
                <span class="lbl">CRM Subscriber</span>
            </span>
            <ul> 
                <li class="{{ active(url('admin/crm_trial')) }}">
                    <a href="{{ url('admin/crm_trial') }}" style="padding-left: 60px;">
                        <span class="lbl">CRM Trial</span>
                    </a>
                </li> 
                <li class="{{ active(url('admin/crm_paid')) }}">
                    <a href="{{ url('admin/crm_paid') }}" style="padding-left: 60px;">
                        <span class="lbl">CRM Paid</span>
                    </a>
                </li> 
                <li class="{{ active(url('admin/crm_incomplete')) }}">
                    <a href="{{ url('admin/crm_incomplete') }}" style="padding-left: 60px;">
                        <span class="lbl">CRM Incomplete</span>
                    </a>
                </li> 
                <li class="{{ active(url('admin/crm_exclusive')) }}">
                    <a href="{{ url('admin/crm_exclusive') }}" style="padding-left: 60px;">
                        <span class="lbl">CRM Exclusive</span>
                    </a>
                </li> 
                {{--
                 <li>
                    <a href="{{ url('admin/applymembers') }}" style="padding-left: 60px;">
                        <span class="lbl">Apply</span>
                    </a>
                </li>
                --}}
           </ul>
        </li>
        {{--
        <li class="red {{ active(url('admin/applymembers')) }}">
            <a href="{{ url('admin/applymembers') }}">
                <i class="font-icon fa fa-users"></i>
                <span class="lbl">Apply Client</span>
            </a>
        </li>
        --}}
        
        <li class="with-sub {{ active([url('admin/applymembers'), url('admin/apply_portal_user')], 'opened') }}">
            <span style="padding-left: 45px;">
                <i class="font-icon fa fa-users"></i>
                <span class="lbl">Apply Client</span>
            </span>
            <ul> 
                <li class="{{ active(url('admin/applymembers')) }}">
                    <a href="{{ url('admin/applymembers') }}" style="padding-left: 60px;">
                        <span class="lbl">Apply Service</span>
                    </a>
                </li> 
                <li class="{{ active(url('admin/apply_portal_user')) }}">
                    <a href="{{ url('admin/apply_portal_user') }}" style="padding-left: 60px;">
                        <span class="lbl">Portal Users</span>
                    </a>
                </li> 
                {{--
                <li class="{{ active(url('admin/crm_apply_incomplete')) }}">
                    <a href="{{ url('admin/crm_apply_incomplete') }}" style="padding-left: 60px;">
                        <span class="lbl">CRM Incomplete</span>
                    </a>
                </li>
                --}}
           </ul>
        </li>
        
        
        {{-- @if(Auth::guard('admin')->user()->id==38 || Auth::guard('admin')->user()->id==28 || Auth::guard('admin')->user()->id==6) --}}
         
        {{-- <li class="red {{ active(route('admin.invoice.invoice_list')) }}">
            <a href="{{ route('admin.invoice.invoice_list') }}">
                <i class="font-icon fa fa-money"></i>
                <span class="lbl">Invoice List</span>
            </a>
        </li> --}}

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
       
        {{-- @if(Auth::guard('admin')->user()->type==1 || auth_user('admin')->id==37 || auth_user('admin')->id==38) --}}
        
        <li class="red {{ active(route('admin.active_user.active_user_list')) }}">
            <a href="{{ route('admin.active_user.active_user_list') }}">
                <i class="glyphicon glyphicon-transfer"></i>
                <span class="lbl">Active User List</span>
            </a>
        </li>
       
       {{--  @if(Auth::guard('admin')->user()->type==1 || Auth::guard('admin')->user()->type==5 || Auth::guard('admin')->user()->type==3) --}}
        
        <li class="red with-sub {{ active(url('admin/subscriber_country')) }}">
            <a href="{{ url('admin/subscriber_country')}}">
                <i class="font-icon fa fa-flag-checkered"></i>
                <span class="lbl">Subscriber Country</span>
            </a>
        </li>

       {{--   <li class="orange-red {{ active(route('admin.manage-tickets.index')) }}">
            <a href="{{ route('admin.manage-tickets.index') }}">
                <i class="font-icon font-icon-award"></i>
                <span class="lbl">Tickets</span>
            </a>
        </li> --}}

       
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

        <li class="red"> 
            <a href="{{ url('admin/local-universities') }}">
                 <i class="font-icon fa fa-university" aria-hidden="true"></i>
                <span class="lbl">Local Universities</span>
            </a> 
        </li>
        
        <li class="red">
            <a href="{{ url('admin/university_groups')}}">
                <i class="font-icon fa fa-tachometer"></i>
                <span class="lbl">Pathway Providers</span>
            </a>
        </li>
         

        <li class="aquamarine with-sub {{ active([route('admin.demo-booking.available-dates'), route('admin.demo-booking.list'), route('admin.demo-booking.available-countries')], 'opened') }}">
            <span>
                <i class="font-icon fa fa-calendar-o" aria-hidden="true"></i>
                <span class="lbl">Demo Booking</span>
            </span>
            <ul>

                {{-- @if(auth_user('admin')->type==1 || auth_user('admin')->id==38) --}}
                 
                <li class="{{ active(route('admin.demo-booking.available-countries')) }}">
                    <a href="{{ route('admin.demo-booking.available-countries') }}">
                        <span class="lbl">Available Countries</span>
                    </a>

                </li>
                

                <li class="{{ active(route('admin.demo-booking.available-dates')) }}">
                    <a href="{{ route('admin.demo-booking.available-dates') }}">
                        <span class="lbl">Available Dates</span>
                    </a>
                </li>
                
                <li class="{{ active(route('admin.demo-booking.list')) }}">
                    <a href="{{ route('admin.demo-booking.list') }}">
                        <span class="lbl">Booking List</span>
                    </a>
                </li>
                
            </ul>
        </li>
        
        <li class="red {{ active(route('admin.appointments')) }}">
            <a href="{{ route('admin.appointments') }}">
                <i class="font-icon fa fa-coffee" aria-hidden="true"></i>
                <span class="lbl">Appointments</span>
            </a>

        </li>
         
        {{-- <li class="red {{ active(route('admin.tasks')) }}">
            <a href="{{ route('admin.tasks') }}">
                <i class="fa fa-tasks" aria-hidden="true"></i>
                <span class="lbl">Tasks</span>
            </a>

        </li> --}}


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

                <li class="{{ active(route('admin.tasks-report')) }}">
                    <a href="{{ route('admin.tasks-report') }}">
                        <span class="lbl">Task Report</span>
                    </a>
                </li>

                {{-- <li class="{{ active(route('admin.tasks-overview')) }}">
                    <a href="{{ route('admin.tasks-overview') }}">
                        <span class="lbl">Task Overview</span>
                    </a>
                </li> --}}

            </ul>
        </li>


       {{--  @if(Auth::guard('admin')->user()->type==1) --}}

        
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
                </li> 
                
                {{-- <li>
                    <a href="{{ url('admin/universities') }}">
                        <span class="lbl">Universities</span>
                    </a>
                </li> --}}
                <li class="with-sub {{ active([url('admin/approved-universities'), url('admin/pending-universities')], 'opened') }}">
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
       
        

        {{--  configuration --}}
       {{--  @if(Auth::guard('admin')->user()->type==1) --}}
       
         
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
                </li>

                {{-- <li class="{{ active(route('admin.demo-booking.available-countries')) }}">
                    <a href="{{ route('admin.demo-booking.available-countries') }}">
                        <span class="lbl">Demo Booking Countries</span>
                    </a>

                </li> --}}

            </ul>
        </li>
         
        <li class="with-sub">
            <span>
                <i class="fa fa-ticket" aria-hidden="true"></i>
                <span class="lbl">Token</span>
            </span>
            <ul>
                
                <li class="{{ url('admin/token-dashboard') }}">
                    <a href="{{ url('admin/token-dashboard') }}" >
                        <span class="lbl">Dashboard</span>
                    </a>
                </li>
                
                 <li class="{{ url('admin/manage-tickets') }}">
                    <a href="{{ url('admin/manage-tickets') }}" >
                        <span class="lbl">Active Token</span>
                    </a>
                </li>
                
                 {{-- @if(Auth::guard('admin')->user()->type==1 || Auth::guard('admin')->user()->is_supervisor==1 ) --}}
                
                 <li class="{{ url('admin/archived-tickets') }}">
                    <a href="{{ url('admin/archived-tickets') }}" >
                        <span class="lbl">Archived Token</span>
                    </a>
                </li>
                 
                <li class="{{ url('admin/department') }}">
                    <a href="{{ url('admin/department') }}">
                        <span class="lbl">Department</span>
                    </a>
                </li>
                
               {{--  <li class="{{ url('admin/products') }}">
                    <a href="{{ url('admin/products') }}" >
                        <span class="lbl">Products</span>
                    </a>
                </li> --}}
                
                <li class="{{ url('admin/ticket-priority') }}">
                    <a href="{{ url('admin/ticket-priority') }}" >
                        <span class="lbl">Priority</span>
                    </a>
                </li>
                
                <li class="{{ url('admin/ticket-tags') }}">
                    <a href="{{ url('admin/ticket-tags') }}" >
                        <span class="lbl">Tags</span>
                    </a>
                </li>
                
                <li class="{{ url('admin/problem-area') }}">
                    <a href="{{ url('admin/problem-area') }}" >
                        <span class="lbl">Problem Area</span>
                    </a>
                </li>
                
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
                 
            </ul>
        </li>
         
        {{-- @if(Auth::guard('admin')->user()->type==1) --}}

        <li class="red {{ active(route('admin.mkts.index')) }}">
            <a href="{{ route('admin.mkts.index') }}">
                <i class="fa fa-bullhorn" aria-hidden="true"></i>
                <span class="lbl">Marketing Suits</span>
            </a>
        </li>

         <li class="red {{ active(route('admin.slstes.list')) }}">
            <a href="{{ route('admin.slstes.list') }}">
                <i class="fa fa-bullhorn" aria-hidden="true"></i>
                <span class="lbl">Sales Suites</span>
            </a>
        </li>

        <li class="red {{ active(url('admin/mail-sent-report')) }}">
            <a href="{{ url('admin/mail-sent-report') }}">
                <i class="font-icon font-icon-mail"></i>
                <span class="lbl">Mail Sent Report</span>
            </a>
        </li>
        
        <li class="red {{ active(url('admin/admins')) }}">
            <a href="{{ url('admin/admins') }}">
                <i class="font-icon font-icon-users"></i>
                <span class="lbl">Admins</span>
            </a>
        </li>
       
        {{--conf ends --}}

    </ul>
</nav><!--.side-menu-->
