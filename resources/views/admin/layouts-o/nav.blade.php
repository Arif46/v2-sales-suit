
<div class="mobile-menu-left-overlay"></div>
<nav class="side-menu">
    <ul class="side-menu-list">
        <li class="red">
            <a href="{{ url('admin/dashboard')}}">
                <i class="font-icon fa fa-tachometer"></i>
                <span class="lbl">Dashboard</span>
            </a>
        </li>
        @if(Auth::guard('admin')->user()->type==1 || Auth::guard('admin')->user()->type==2 || Auth::guard('admin')->user()->type==5)
        <li class="green {{ active(route('members.index')) }}">
            <a href="{{ route('members.index') }}">
                <i class="font-icon fa fa-users"></i>
                <span class="lbl">Members</span>
            </a>
        </li>

        @endif
        @if(Auth::guard('admin')->user()->type==1)

        <li class="blue with-sub {{ active(url('admin/subscriber_country')) }}">
            <a href="{{ url('admin/subscriber_country')}}">
                <i class="font-icon fa fa-flag-checkered"></i>
                <span class="lbl">Subscriber Country</span>
            </a>
        </li>

        @endif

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

        @if(Auth::guard('admin')->user()->type==3)

            <li>
                    <a href="{{ url('admin/universities') }}">
                        <span class="lbl">Universities</span>
                    </a>
                </li>
                @endif


@if(Auth::guard('admin')->user()->type==1)
        <li class="orange-red {{ active(route('admin.manage-tickets.index')) }}">
            <a href="{{ route('admin.manage-tickets.index') }}">
                <i class="font-icon font-icon-award"></i>
                <span class="lbl">Tickets</span>
            </a>
        </li>

        <li class="blue with-sub">
            <span>
                <i class="font-icon fa fa-cogs"></i>
                <span class="lbl">Settings</span>
            </span>
            <ul>
                <li>
                    <a href="{{ url('admin/default-remarks') }}">
                        <span class="lbl">Default Remarks</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('admin/countries') }}">
                        <span class="lbl">Destination Countries</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('admin/student_requirements') }}">
                        <span class="lbl">Student Requirements</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('admin/levels') }}">
                        <span class="lbl">Academic Levels</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('admin/language_tests') }}">
                        <span class="lbl">Language Tests</span>
                    </a>
                </li>
                {{-- <li>
                    <a href="{{ url('admin/universities') }}">
                        <span class="lbl">Universities</span>
                    </a>
                </li> --}}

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

                <li>
                    <a href="{{ url('admin/university_groups') }}">
                        <span class="lbl">Groups</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('admin/course_groups') }}">
                        <span class="lbl">Course Groups</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('admin/courses') }}">
                        <span class="lbl">Courses</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('admin/documents') }}">
                        <span class="lbl">Document List</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="disable-link">
                        <span class="lbl">Currency</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('admin/packages') }}">
                        <span class="lbl">Packages</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="disable-link">
                        <span class="lbl">Coupon</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('admin/taskcategory') }}">
                        <span class="lbl">Task Type</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('admin/channels') }}">
                        <span class="lbl">Channels</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/videos') }}">
                        <span class="lbl">Videos</span>
                    </a>
                </li>

                <li>
                    <a href="{{ url('admin/permissions') }}">
                        <span class="lbl">Permissions</span>
                    </a>
                </li>

            </ul>
        </li>
        <li class="purple">
            <a href="{{ url('admin/admins') }}">
                <i class="font-icon font-icon-users"></i>
                <span class="lbl">Admins</span>
            </a>
        </li>
        @endif

    </ul>
</nav><!--.side-menu