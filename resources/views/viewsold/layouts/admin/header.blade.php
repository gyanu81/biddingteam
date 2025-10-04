<style>
        /* Your CSS styles here */
       .h2-like {
            color: blue;
            border-radius: 10px; /* Rounded corners */
          
    </style>
<div class="main-header">
    <div class="logo">
        <!--Shakshi Steel-->
        <img src="{{ asset('storage/app/public/' .$Logo) }}" alt="">
    </div>

    <div class="menu-toggle">
        <div></div>
        <div></div>
        <div></div>
    </div>

    <div class="d-flex align-items-center">
    <h2 class="h2-like" >SAAKSHI UDYOG PVT. LTD.</h2>



&nbsp;&nbsp;&nbsp;&nbsp;
<h3 style="background-color: gold; color: white; padding: 10px;">
    <i class="nav-icon i-Find-User" style="margin-right: 5px;"></i> <!-- User icon -->
    USER TYPE: {{ Auth::user()->type }}
</h3>


    </div>

    <div style="margin: auto"></div>

    <div class="header-part-right">
        <!-- Full screen toggle -->
        <i class="i-Full-Screen header-icon d-none d-sm-inline-block" data-fullscreen></i>

        
        <!-- Notificaiton End -->

        <!-- User avatar dropdown -->
        <div class="dropdown">
            <div class="user col align-self-end">
                <img src="{{ asset('assets/images/faces/1.jpg') }}" id="userDropdown" alt="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                    <div class="dropdown-header">
                        <i class="i-Lock-User me-1"></i> {{ Auth::user()->fname }} {{ Auth::user()->lname }} 
                    </div>

                   

                    <a class="dropdown-item" href="{{route('logout')}}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                        <i class="dropdown-icon fe fe-alert-circle"></i> Log out
                    </a>
                    <form id="logout-form" action="{{route('logout')}}" method="post" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
