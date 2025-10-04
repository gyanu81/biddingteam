

 <style>
        .nav-item {
            /* Add any other styles for nav-item */
        }

        .nav-item a {
            display: block;
            padding: 10px;
            color: #fff; /* Default text color, can be changed */
            text-decoration: none;
        }

        .metallic-bg {
            background-color: #b0c4de; /* Light steel blue color */
            color: #fff; /* Text color for better contrast */
        }

        .metallic-bg a {
            color: #fff; /* Ensure the link text is white for contrast */
        }

        .nav-item.active a {
            color: #fff; /* Text color when active */
        }
    </style>

<div class="side-content-wrap">
    <div class="sidebar-left open rtl-ps-none" data-perfect-scrollbar data-suppress-scroll-x="true">
        <ul class="navigation-left">
        <li class="nav-item {{ request()->is('user/dashboard*') ? 'active metallic-bg' : '' }}">
            <a class="nav-item-hold" href="{{ route('dashboard') }}">
                <i class="nav-icon i-Bar-Chart"></i>
                <span class="nav-text">Dashboard</span>
            </a>
            <div class="triangle"></div>
         </li>
         
           
                 @can('admin_dashboard')
                <li class="nav-item {{ request()->is('ActiveTender/*') ? 'active' : '' }}" data-item="ActiveTender">
                    <a class="nav-item-hold" href="#">
                        <i class="nav-icon i-Computer-Secure"></i>
                        <span class="nav-text">Active Tender</span>
                    </a>
                    <div class="triangle"></div>
                </li>
            @endcan
             @can('admin_dashboard')
                <li class="nav-item {{ request()->is('ActiveTender/*') ? 'active' : '' }}" data-item="ActiveTender">
                    <a class="nav-item-hold" href="#">
                        <i class="nav-icon i-Computer-Secure"></i>
                        <span class="nav-text">Expire Tender</span>
                    </a>
                    <div class="triangle"></div>
                </li>
            @endcan
             @can('admin_dashboard')
                <li class="nav-item {{ request()->is('ActiveTender/*') ? 'active' : '' }}" data-item="ActiveTender">
                    <a class="nav-item-hold" href="#">
                        <i class="nav-icon i-Computer-Secure"></i>
                        <span class="nav-text">wallet</span>
                    </a>
                    <div class="triangle"></div>
                </li>
            @endcan
             @can('admin_dashboard')
                <li class="nav-item {{ request()->is('ActiveTender/*') ? 'active' : '' }}" data-item="ActiveTender">
                    <a class="nav-item-hold" href="#">
                        <i class="nav-icon i-Computer-Secure"></i>
                        <span class="nav-text">Payment History</span>
                    </a>
                    <div class="triangle"></div>
                </li>
            @endcan
             @can('admin_dashboard')
                <li class="nav-item {{ request()->is('ActiveTender/*') ? 'active' : '' }}" data-item="ActiveTender">
                    <a class="nav-item-hold" href="#">
                        <i class="nav-icon i-Computer-Secure"></i>
                        <span class="nav-text">Order History</span>
                    </a>
                    <div class="triangle"></div>
                </li>
            @endcan
         
              @can('admin')
            <li class="nav-item {{ request()->is('Master/*') ? 'active' : '' }}" data-item="Master">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-Computer-Secure"></i>
                    <span class="nav-text">Master</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
       
            
              
          
         
        
      
       
       
       
         
     
            @if(auth()->user()->type=="admin" || auth()->user()->type=="super admin")
            <li class="nav-item {{ request()->is('Administrations/*') ? 'active' : '' }}" data-item="Administrations">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-Computer-Secure"></i>
                    <span class="nav-text">Administrator</span>
                </a>
                <div class="triangle"></div>
            </li>

            @endif

        </ul>
    </div>

   <div class="sidebar-left-secondary rtl-ps-none" data-perfect-scrollbar data-suppress-scroll-x="true">
      
 
        <ul class="childNav" data-parent="Master">
              
  

 @can('admin')
     <li class="nav-item">
 <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('basicsitesettinges.index') }}">
     <i class="nav-icon i-Management"></i>
     <span class="item-name">Basicsitesetting</span>
 </a>
</li>
 @endcan

 @can('admin')
     <li class="nav-item">
 <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('tenderes.index') }}">
     <i class="nav-icon i-Management"></i>
     <span class="item-name">Tender</span>
 </a>
</li>
 @endcan
 @can('admin')
     <li class="nav-item">
 <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('departmentes.index') }}">
     <i class="nav-icon i-Management"></i>
     <span class="item-name">Department</span>
 </a>
</li>
 @endcan
 @can('admin')
     <li class="nav-item">
 <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('sliders.index') }}">
     <i class="nav-icon i-Management"></i>
     <span class="item-name">Slider</span>
 </a>
</li>
 @endcan
 @can('admin')
     <li class="nav-item">
 <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('vendors.index') }}">
     <i class="nav-icon i-Management"></i>
     <span class="item-name">Vendor</span>
 </a>
</li>
 @endcan
 @can('admin')
     <li class="nav-item">
 <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('tendercheckouts.index') }}">
     <i class="nav-icon i-Management"></i>
     <span class="item-name">Tendercheckout</span>
 </a>
</li>
 @endcan
<!-- Master Data Placeholder -->


@can('admin')
<li class="nav-item">
    <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('Crud') }}">
        <i class="nav-icon i-Management"></i>
        <span class="item-name">Master Crud</span>
    </a>
</li>
 @endcan
        </ul>
<!-- sell-->

      
        

      

        {{--Administrations--}}

<!--Administrations-->
            <ul class="childNav" data-parent="Administrations">
            <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('users') }}">
                    <i class="nav-icon i-Find-User"></i>
                    <span class="item-name">Users</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'inbox' ? 'open' : '' }}" href="{{route('roles.index')}}">
                    <i class="nav-icon i-Conference"></i>
                    <span class="item-name">Role</span>
                </a>
            </li>


        </ul>

        <!--Reports-->
       <ul class="childNav" data-parent="Report">
      
            <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'inbox' ? 'open' : '' }}" href="">
                    <i class="nav-icon i-Conference"></i>
                    <span class="item-name"> Report</span>
                </a>
            </li>
           

         
            </ul>
   </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Get the sidebar-left-secondary element
        var sidebarSecondary = document.querySelector('.sidebar-left-secondary');

        // Function to hide the sidebar
        function hideSidebar() {
            sidebarSecondary.style.display = 'none';
        }

        // Function to show the sidebar
        function showSidebar() {
            sidebarSecondary.style.display = 'block';
        }

        // Add event listeners to hide the sidebar when the cursor leaves it
        sidebarSecondary.addEventListener('mouseleave', function (event) {
            var relatedTarget = event.relatedTarget;
            if (!relatedTarget || !sidebarSecondary.contains(relatedTarget)) {
                hideSidebar();
            }
        });

        // Add event listeners to show the sidebar when the cursor enters the main sidebar
        document.querySelector('.sidebar-left').addEventListener('mouseenter', function (event) {
            showSidebar();
        });

        // Add event listeners to show the sidebar when the cursor enters the child navigation menu
        document.querySelector('.childNav').addEventListener('mouseenter', function (event) {
            showSidebar();
        });

        // Add event listeners to show the sidebar when the cursor enters the triangle element
        document.querySelector('.nav-item[data-item="Master"] .triangle').addEventListener('mouseenter', function (event) {
            showSidebar();
        });
    });
</script>