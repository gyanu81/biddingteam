<!-- ============ Large SIdebar Layout start ============= -->

<div class="app-admin-wrap layout-sidebar-large clearfix">
    @include('layouts.admin.header')
    <p>Start with 0 pending</p>

    <!-- ============ end of header menu ============= -->

    @include('layouts.admin.sidebar')

    <!-- ============ end of left sidebar ============= -->

    <!-- ============ Body content start ============= -->
    <div class="main-content-wrap sidenav-open d-flex flex-column flex-grow-1">

        <div class="main-content">
            @yield('main-content')
        </div>

        <div class="flex-grow-1"></div>
        @include('layouts.admin.footer')
    </div>
    <!-- ============ Body content End ============= -->
</div>
<!--=============== End app-admin-wrap ================-->

<!-- ============ Search UI Start ============= -->
@include('layouts.admin.search')
<!-- ============ Search UI End ============= -->
 @include('layouts.admin.customizer')


<!-- ============ Large Sidebar Layout End ============= -->