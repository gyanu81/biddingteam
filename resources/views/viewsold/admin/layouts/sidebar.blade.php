
  <div class="side-content-wrap">
            <div class="sidebar-left open" data-perfect-scrollbar data-suppress-scroll-x="true">
                <ul class="navigation-left">
                <li class="nav-item {{ request()->is('user/dashboard*') ? 'active' : '' }}" >
                        <a class="nav-item-hold" href="{{route('report')}}">
                            <i class="nav-icon i-Bar-Chart"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                        <div class="triangle"></div>
                    </li>
                    <li class="nav-item {{ request()->is('user/ticketHistory*') ? 'active' : '' }}" >
                        <a class="nav-item-hold" href="{{route('ticketHistory')}}">
                            <i class="nav-icon i-Ticket"></i>
                            <span class="nav-text">Ticket History</span>
                        </a>
                        <div class="triangle"></div>
                    </li>
                    <li class="nav-item {{ request()->is('user/drawHistory*') ? 'active' : '' }}" >
                        <a class="nav-item-hold" href="{{route('drawHistory')}}">
                            <i class="nav-icon i-Add-UserStar"></i>
                            <span class="nav-text">Draw History</span>
                        </a>
                        <div class="triangle"></div>
                    </li>
                    <li class="nav-item {{ request()->is('user/settings*') ? 'active' : '' }}" >
                        <a class="nav-item-hold" href="{{route('usersettings')}}">
                            <i class="nav-icon i-Settings-Window"></i>
                            <span class="nav-text">Account Settings</span>
                        </a>
                        <div class="triangle"></div>
                    </li>
                    <li class="nav-item {{ request()->is('user/logout/*') ? 'active' : '' }}" >
                        <a class="nav-item-hold" href="/logout">
                            <i class="nav-icon fa fa-sign-out"></i>
                            <span class="nav-text">Log Out</span>
                        </a>
                        <div class="triangle"></div>
                    </li>

                </ul>
            </div>

            <div class="sidebar-left-secondary" data-perfect-scrollbar data-suppress-scroll-x="true">
                <!-- Submenu Dashboards -->
                <ul class="childNav" data-parent="user">
                    <li class="nav-item ">
                        <a class="{{ Route::currentRouteName()=='viewuser/*' ? 'open' : '' }}" href="{{route('pending')}}">
                            <i class="nav-icon i-Clock-3"></i>
                            <span class="item-name">Pending User</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{route('viewuser')}}" class="{{ Route::currentRouteName()=='viewuser/*' ? 'open' : '' }}">
                            <i class="nav-icon i-Clock-4"></i>
                            <span class="item-name">Registered User</span>
                        </a>
                    </li>
                     <li class="nav-item">
                        <a href="{{route('block')}}" class="{{ Route::currentRouteName()=='viewuser/*' ? 'open' : '' }}">
                            <i class="nav-icon i-Clock-4"></i>
                            <span class="item-name">Blocked User</span>
                        </a>
                    </li>
                </ul>
                            <div class="sidebar-overlay"></div>
        </div>
        <!--=============== Left side End ================-->
