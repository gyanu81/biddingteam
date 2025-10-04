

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
            <li class="nav-item {{ request()->is('rateupdate*') ? 'active' : '' }}" >
                <a class="nav-item-hold" href="{{ route('Rate') }}">
                    <i class="nav-icon i-Money-2"></i>
                    <span class="nav-text"> Rate View </span>
                </a>
                <div class="triangle"></div>
            </li>
                 @endcan
                  @can('admin_dashboard')
            <li class="nav-item {{ request()->is('Master/*') ? 'active' : '' }}" data-item="Master">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-Computer-Secure"></i>
                    <span class="nav-text">Master</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
         @can('view_purchase')
            <li class="nav-item {{ request()->is('purchase*') ? 'active' : '' }}" >
                <a class="nav-item-hold" href="{{ route('purchase_souda') }}">
                    <i class="nav-icon i-Shopping-Cart"></i>
                    <span class="nav-text">Purchase</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
            
                 @can('create_accountant')
            <li class="nav-item {{ request()->is('Account*') ? 'active' : '' }}" >
                <a class="nav-item-hold" href="{{ route('Account') }}">
                    <i class="nav-icon i-Billing"></i>
                    <span class="nav-text">Account</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
            @can('view_sale')
            <li class="nav-item {{ request()->is('saller*') ? 'active' : '' }}" >
                <a class="nav-item-hold" href="{{ route('souda_sell') }}">
                    <i class="nav-icon i-Billing"></i>
                    <span class="nav-text">Sale</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
            @can('view_sale')
            <li class="nav-item {{ request()->is('saller*') ? 'active' : '' }}" >
                <a class="nav-item-hold" href="{{ route('transport_rate') }}">
                    <i class="nav-icon i-Billing"></i>
                    <span class="nav-text">Send Freight Enquriy</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
            @can('view_dispatch')
            <li class="nav-item {{ request()->is('saller*') ? 'active' : '' }}" >
                <a class="nav-item-hold" href="{{ route('enquiry_transport_rate') }}">
                    <i class="nav-icon i-Billing"></i>
                    <span class="nav-text">Received Freight  Enquriy</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
         
            @can('view_sale')
              <li class="nav-item {{ request()->is('saller*') ? 'active' : '' }}" >
                <a class="nav-item-hold" href="{{ route('all_invoice') }}">
                    <i class="nav-icon i-File-Horizontal-Text"></i>
                    <span class="nav-text">Sale Invoice</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
            @can('view_dispatch')
            {{-- dispated --}}
            <li class="nav-item {{ request()->is('dispatcher*') ? 'active' : '' }}" >
                <a class="nav-item-hold" href="{{ route('dispature') }}">
                    <i class="nav-icon i-Truck"></i>
                    <span class="nav-text">Dispatch</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
            @can('view_delivery')
            {{-- truck entry --}}
            <li class="nav-item {{ request()->is('truck_entry*') ? 'active' : '' }}" >
                <a class="nav-item-hold" href="{{ route('truck_entry') }}">
                    <i class="nav-icon i-Truck"></i>
                    <span class="nav-text">Truck Entry</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
            @can('view_sale_invoice')
            {{-- delivery --}}
            <li class="nav-item {{ request()->is('invoicer*') ? 'active' : '' }}" >
                <a class="nav-item-hold" href="{{ route('invoicer') }}">
                    <i class="nav-icon i-Library"></i>
                    <span class="nav-text">Invoicer</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
            @can('view_grv')
            {{-- grv --}}
            <li class="nav-item {{ request()->is('grv*') ? 'active' : '' }}" >
                <a class="nav-item-hold" href="{{ route('grvno') }}">
                    <i class="nav-icon i-File-Clipboard-File--Text"></i>
                    <span class="nav-text">GRV</span>
                </a>
                <div class="triangle"></div>
            </li>
            @endcan
            @can('view_report')
            <li class="nav-item {{ request()->is('Report/*') ? 'active' : '' }}" data-item="Report">
                <a class="nav-item-hold" href="#">
                    <i class="nav-icon i-File-Horizontal-Text"></i>
                    <span class="nav-text">Reports</span>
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
        @can('create_company')
        <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('company') }}">
                    <i class="nav-icon i-Management"></i>
                    <span class="item-name">Company</span>
                </a>
            </li>
           
            @endcan
            @can('create_categories')
            <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('categories') }}">
                    <i class="nav-icon i-Suitcase"></i>
                    <span class="item-name">Categories</span>
                </a>
            </li>
            @endcan
            @can('create_product')
            <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('product') }}">
                    <i class="nav-icon i-Suitcase"></i>
                    <span class="item-name">Products</span>
                </a>
            </li>
            @endcan
            @can('create_factory')
            <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('vendors') }}">
                    <i class="nav-icon i-Bag-Items"></i>
                    <span class="item-name">Fectory</span>
                </a>
            </li>
            @endcan
            @can('create_customer')
            <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('customer') }}">
                    <i class="nav-icon i-Cart-Quantity"></i>
                    <span class="item-name">Party(Customer)</span>
                </a>
            </li>

            @endcan

            {{-- <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('Stock') }}">
                    <i class="nav-icon i-Cart-Quantity"></i>
                    <span class="item-name">Stock</span>
                </a>
            </li> --}}


        </ul>
<!-- sell-->

         <ul class="childNav" data-parent="saller">
        <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('souda_sell') }}">
                    <i class="nav-icon i-Add-File"></i>
                    <span class="item-name">Sauda Sall</span>
                </a>
            </li>
        </ul>
<!-- purchase-->
        <ul class="childNav" data-parent="purchase">
            <li class="nav-item">
                    <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('souda_sell') }}">
                        <i class="nav-icon i-Add-File"></i>
                        <span class="item-name">Sauda Purchase</span>
                    </a>
                </li>
            </ul>
         
<!--Dispature-->
<ul class="childNav" data-parent="dispatcher">
    <li class="nav-item">
            <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('dispature') }}">
                <i class="nav-icon i-Add-File"></i>
                <span class="item-name">Add Vehicle No.</span>
            </a>
        </li>
</ul>
<!--Invoice-->
<ul class="childNav" data-parent="invoicer">
    <li class="nav-item">
            <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('invoicer') }}">
                <i class="nav-icon i-Add-File"></i>
                <span class="item-name">Invoicer</span>
            </a>
        </li>
</ul>

        <!--drv-->
<ul class="childNav" data-parent="grv">
    <li class="nav-item">
            <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('grvno') }}">
                <i class="nav-icon i-Add-File"></i>
                <span class="item-name">Add GRV No.</span>
            </a>
        </li>
        {{-- <li class="nav-item">
            <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{ route('invoice') }}">
                <i class="nav-icon i-Add-File"></i>
                <span class="item-name">book Stock</span>
            </a>
        </li> --}}
    </ul>

      

        {{--Administrations--}}

<!--Administrations-->
        <ul class="childNav" data-parent="Administrations">
            <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{route('users')}}">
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
        {{--    <li class="nav-item">-->
            <a class="{{ Route::currentRouteName() == 'invoice' ? 'open' : '' }}" href="{{route('Delivery_reports')}}">
                <i class="nav-icon i-Find-User"></i>
                <span class="item-name">Delivery Report</span>
            </a>
        </li> --}}
            <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'inbox' ? 'open' : '' }}" href="{{route('factory_reports')}}">
                    <i class="nav-icon i-Conference"></i>
                    <span class="item-name">Factory Wise Report</span>
                </a>
            </li>
           

            <li class="nav-item">
                <a class="{{ Route::currentRouteName() == 'inbox' ? 'open' : '' }}" href="{{route('party_reports')}}">
                    <i class="nav-icon i-Conference"></i>
                    <span class="item-name">Party Wise Report</span>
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