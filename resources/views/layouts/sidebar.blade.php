<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item user-menu">
            <select id="yearChange">
                @php
                    $years = geAllYear();
                    $activeYear = getActiveYearId();
                @endphp

                @foreach ($years as $year)
                    @if ($activeYear == $year->id)
                        <option selected value="{{ $year->id }}">{{ $year->year_name }}</option>
                    @else
                        <option value="{{ $year->id }}">{{ $year->year_name }}</option>
                    @endif
                @endforeach
            </select>
        </li>
        <li class="nav-item">
            <a href="" class="nav-link">
            </a>
        </li>
        <li>
            <input type="checkbox" class="sr-only" id="darkmode-toggle">
            <label for="darkmode-toggle" class="toggle">
                <span>Toggle dark mode</span>
            </label>

        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ url('notification') }}">
                <i class="far fa-bell"></i>
                <span class="badge badge-danger navbar-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
            </a>
        </li>
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                @if (Auth::user()->image != null)
                    <img src="{{ asset('storage/profile_img/' . Auth::user()->image) }}"
                        class="user-image img-circle elevation-2">
                @else
                    <img src="{{ asset('images/logo_icon.png') }}" class="user-image img-circle elevation-2">
                @endif
                <span class="d-none d-md-inline">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <!-- User image -->
                <li class="user-header bg-primary">
                    @if (Auth::user()->image != null)
                        <img src="{{ asset('storage/profile_img/' . Auth::user()->image) }}"
                            class="img-circle elevation-2">
                    @else
                        <img src="{{ asset('images/logo_icon.png') }}" class="img-circle elevation-2">
                    @endif

                    <p>
                        {{ Auth::user()->first_name }} {{ Auth::user()->last_name }}
                        <small>Member since {!! date('M. Y', strtotime(Auth::user()->details->joining_date)) !!}</small>
                    </p>
                </li>
                <!-- Menu Footer-->
                <li class="user-footer">
                    @if (!Auth::user()->getIsSuperAdmin())
                        <a href="{{ route('users.show', AUTH::id()) }}" class="btn btn-primary">Profile</a>
                    @endif
                    <a href="{!! url('/logout') !!}" class="btn btn-primary float-right"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Sign out
                    </a>
                    <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
        <img src="{{ asset('images/logo_black.jpeg') }}" width="175">
    </a>
    <div class="sidebar">
        <div class="user-panel">
            <div class="pull-left image">
                <img src="{{ asset('images/logo_icon.png') }}" class="user-image">
            </div>
            <div class="pull-left info">
                <p>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
            </div>
        </div>
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('annualcalendarview') }}"
                        class="nav-link {{ request()->is('annual-calendar') ? 'active' : '' }}">
                        <i class="fa nav-icon  fas fa-calendar-week"></i>
                        <p>
                            Annual Calendar
                        </p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa fa-cog"></i>
                        <p>
                            Setup
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('read year')
                            <li class="nav-item">
                                <a href="{{ route('years.index') }}"
                                    class="nav-link {{ request()->is('years') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-calendar"></i>
                                    <p>
                                        Year
                                    </p>
                                </a>
                            </li>
                        @endcan
                        @can('read department')
                            <li class="nav-item">
                                <a href="{{ route('department.index') }}"
                                    class="nav-link {{ request()->is('department') ? 'active' : '' }}">
                                    <i class="nav-icon fa fa-sitemap"></i>
                                    <p>
                                        Department
                                    </p>
                                </a>
                            </li>
                        @endcan
                        @can('read role')
                            <li class="nav-item">
                                <a href="{{ route('role.index') }}"
                                    class="nav-link {{ request()->is('role*') ? 'active' : '' }}">
                                    <i class="nav-icon fa fa-tasks"></i>
                                    <p>
                                        Roles
                                    </p>
                                </a>
                            </li>
                        @endcan


                        @can('read event')
                            <li class="nav-item">
                                <a href="{{ route('event.index') }}"
                                    class="nav-link {{ request()->is('school-event*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-candy-cane"></i>
                                    <p>
                                        Events
                                    </p>
                                </a>
                            </li>
                        @endcan
                        @can('read holiday')
                            <li class="nav-item">
                                <a href="{{ route('holiday.index') }}"
                                    class="nav-link {{ request()->is('holiday*') ? 'active' : '' }}">
                                    <i class="nav-icon fa fa-h-square"></i>
                                    <p>
                                        Holiday
                                    </p>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
                @can('read erpschools')
                    <li class="nav-item">
                        <a href="{{ route('erp-schools.index') }}"
                            class="nav-link {{ request()->is('erp-schools') ? 'active' : '' }}">
                            <i class="fa nav-icon  fas fa-school"></i>
                            <p>
                                ERP Schools
                            </p>
                        </a>
                    </li>
                @endcan
                @can('read ranndassEnquiry')
                    <li class="nav-item">
                        <a href="{{ route('ranndass-enquiry.index') }}"
                            class="nav-link {{ request()->is('ranndass-Enquiry') ? 'active' : '' }}">
                            <i class="fa nav-icon fas fa-clipboard-list"></i>
                            <p>
                                Ranndass Enquiry
                            </p>
                        </a>
                    </li>
                @endcan

                @can('read enquiry')
                    <li class="nav-item">
                        <a href="{{ route('enquiry.index') }}"
                            class="nav-link {{ request()->is('enquiry*') ? 'active' : '' }}">
                            <i class="fa nav-icon fas fa-clipboard-list"></i>
                            <p>
                                Enquiry
                            </p>
                        </a>
                    </li>
                @endcan

                @can('read company invoice')
                    <li class="nav-item">
                        <a href="{{ route('company-invoice.index') }}"
                            class="nav-link {{ request()->is('company-invoice') ? 'active' : '' }}">
                            <i class="fa nav-icon  fas fa-file-invoice-dollar"></i>
                            <p>
                                Company Invoice
                            </p>
                        </a>
                    </li>
                @endcan
                <h3 class="main-title">Staff</h3>
                @can('read users')
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}"
                            class="nav-link {{ request()->is('users') ? 'active' : '' }}">
                            <i class="nav-icon fa fa-user"></i>
                            <p>Users / Staff</p>
                        </a>
                    </li>
                @endcan
                @can('read document')
                    <li class="nav-item">
                        <a href="{{ route('documents.index') }}"
                            class="nav-link {{ request()->is('documents*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-file-signature unique-doc-icon"></i>
                            <p>
                                Documents
                            </p>
                        </a>
                    </li>
                @endcan
                @canany([
                    'second leave approval',
                    'read leave balance',
                    'read leave',
                    'read
                    attendance',
                    ])
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fa fa-user-slash"></i>
                            <p>
                                Leave Management
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @canany(['read leave type'])
                                <li class="nav-item">
                                    <a href="{{ route('leavetype.index') }}"
                                        class="nav-link {{ request()->is('leavetype*') ? 'active' : '' }}">
                                        <i class="nav-icon fa fa-sticky-note"></i>
                                        <p>
                                            Leave Type
                                        </p>
                                    </a>
                                </li>
                            @endcanany
                            @canany(['read leave balance'])
                                <li class="nav-item">
                                    <a href="{{ route('leavebalance.index') }}"
                                        class="nav-link {{ request()->is('leavebalance*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-columns"></i>
                                        <p>
                                            Leave Balance
                                        </p>
                                    </a>
                                </li>
                            @endcanany
                            <li class="nav-item">
                                <a href="{{ route('leaveapply.index') }}"
                                    class="nav-link {{ request()->is('leaveapply*') ? 'active' : '' }}">
                                    <i class="nav-icon fa fa-plus-square"></i>
                                    <p>
                                        Leave Apply
                                    </p>
                                </a>
                            </li>
                            @if (isUserHead(Auth::id()) || Auth::id() == 1)
                                <li class="nav-item">
                                    <a href="{{ route('firstleaveapproval') }}"
                                        class="nav-link {{ request()->is('first-leaveapproval*') ? 'active' : '' }}">
                                        <i class="nav-icon fa fa-thumbs-up"></i>
                                        <p>
                                            First Leave Approval
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('second leave approval')
                                <li class="nav-item">
                                    <a href="{{ route('secondleaveapproval') }}"
                                        class="nav-link {{ request()->is('second-leaveapproval*') ? 'active' : '' }}">
                                        <i class="nav-icon fa fa-thumbs-up"></i>
                                        <p>
                                            Second Leave Approval
                                        </p>
                                    </a>
                                </li>
                            @endcanany
                    </ul>
                </li>
            @endcanany

            @can('read face attendance')
                <li class="nav-item">
                    <a href="{{ route('faceAttendances.index') }}"
                        class="nav-link {{ request()->is('faceAttendances') ? 'active' : '' }}">
                        <i class="nav-icon fa fa-id-badge"></i>
                        <p>Face Attendance</p>
                    </a>
                </li>
            @endcan
            @can('create face attendance')
                <li class="nav-item">
                    <a href="{{ route('faceLogin') }}" target="_blank" class="nav-link">
                        <i class="nav-icon fa fa-id-badge"></i>
                        <p>Take Face Attendance</p>
                    </a>
                </li>
            @endcan
            <h3 class="main-title">Finanace</h3>
            @if (!Auth::user()->getIsSuperAdmin())
                <li class="nav-item">
                    <a href="{{ route('usersalarylist', AUTH::id()) }}" class="nav-link">
                        <i class="nav-icon 	fas fa-credit-card"></i>
                        <p>
                            Salary Slips
                        </p>
                    </a>
                </li>
            @endif
            @canany(['manage student fees', 'manage student wallet', 'manage career fees', 'manage passbook'])
                @canany(['generate salary slip', 'salary increment'])
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-rupee-sign"></i>
                            <p>
                                Salary / Payroll
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @can('salary increment')
                                <li class="nav-item">
                                    <a href="{{ route('salary-increments.index') }}"
                                        class="nav-link {{ request()->is('salary-increments*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-chart-bar"></i>
                                        <p>
                                            Salary Increments
                                        </p>
                                    </a>
                                </li>
                            @endcan
                            @can('generate salary slip')
                                <li class="nav-item">
                                    <a href="{{ route('salary-generate.index') }}"
                                        class="nav-link {{ request()->is('salary-generate*') ? 'active' : '' }}">
                                        <i class="nav-icon 	fas fa-credit-card"></i>
                                        <p>
                                            Salary Slip Generate
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('salary-details') }}"
                                        class="nav-link {{ request()->is('salary-details*') ? 'active' : '' }}">
                                        <i class="nav-icon 	fas fa-th-large"></i>
                                        <p>
                                            Salary Details
                                        </p>
                                    </a>
                                </li>
                            @endcan
                        </ul>
                    </li>
                @endcanany
            @endcanany
            @canany(['read expenseType', 'read expense'])
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>
                            Expense Management
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        @can('read expenseType')
                            <li class="nav-item">
                                <a href="{{ route('expenseType.index') }}"
                                    class="nav-link {{ request()->is('student/expenseType*') ? 'active' : '' }}">
                                    <i class="nav-icon fa fa-sitemap"></i>
                                    <p>
                                        Expense Type
                                    </p>
                                </a>
                            </li>
                        @endcan
                        @can('read expenseType')
                            <li class="nav-item">
                                <a href="{{ route('expenseSupplier.index') }}"
                                    class="nav-link {{ request()->is('student/expenseSupplier*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-city"></i>
                                    <p>
                                        Suppliers
                                    </p>
                                </a>
                            </li>
                        @endcan
                        @can('read expense')
                            <li class="nav-item">
                                <a href="{{ route('expense.index') }}"
                                    class="nav-link {{ request()->is('student/expense') ? 'active' : '' }}">
                                    <i class="nav-icon fa fa-rupee-sign"></i>
                                    <p>
                                        Expense
                                    </p>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcanany
            @can('manage passbook')
                <li class="nav-item">
                    <a href="{{ route('passbook') }}"
                        class="nav-link {{ request()->is('student/passbook') ? 'active' : '' }}">
                        <i class="nav-icon fa fa-file-invoice"></i>
                        <p>
                            Passbook
                        </p>
                    </a>
                </li>
            @endcan
            @canany(['read circular'])
                <li class="nav-item">
                    <a href="{{ route('circulars.index') }}"
                        class="nav-link {{ request()->is('circulars*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>
                            Circulars
                        </p>
                    </a>
                </li>
            @endcan

            @canany(['read job', 'read career'])
                <h3 class="main-title">Career Portal</h3>
                @canany(['read job'])
                    <li class="nav-item">
                        <a href="{{ route('job.index') }}" class="nav-link {{ request()->is('job*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user-tie"></i>
                            <p>
                                Job Details
                            </p>
                        </a>
                    </li>
                @endcan
                @canany(['read career'])
                    <li class="nav-item pb-5">
                        <a href="{{ route('career.index') }}"
                            class="nav-link {{ request()->is('career*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-code"></i>
                            <p>
                                Career
                            </p>
                        </a>
                    </li>
                @endcan
            @endcan
        </ul>
    </nav>
</div>
</aside>
