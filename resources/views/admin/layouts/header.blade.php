
<div class="main-header">
    <div class="logo">
        <p style="font-size:45px;text-align:center;font-weight: 900">RR</p>
    </div>

    <div class="menu-toggle">
        <div></div>
        <div></div>
        <div></div>
    </div>

         <div class="d-flex align-items-center">
               <!-- Mega menu -->
              <div class=" mega-menu d-none d-md-block">
                    <a href="#" class="btn text-muted mr-3" id="dropdownMegaMenuButton" >
                  <h2>Control Panel</h2>
                     </a>
            </div>
         </div>

    <div style="margin: auto;font-size: 20px;" id="T">Time - <span id="time"></span></div>
    <div style="margin: auto;font-size: 20px;">Date - <span id="D">@php echo date('d M Y'); @endphp</span></div>

    <div class="header-part-right">
        <!-- Full screen toggle -->
        <i class="i-Full-Screen header-icon d-none d-sm-inline-block" data-fullscreen></i>
        <!-- Grid menu Dropdown -->

        <!-- Notificaiton -->

        <!-- User avatar dropdown -->
        <div class="dropdown">
            <div  class="align-self-end">
                <div id="userDropdown" class="pr-5" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{session()->get('AdminName')}}
                </div>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                    <a class="dropdown-item" href="{{route('profile')}}">Account settings</a>
                    <a class="dropdown-item" href="/adminlogout" id="logout">Sign out</a>
                      </div>
                 </div>
    </div>

</div>
<!-- header top menu end -->
</div>