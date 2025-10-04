<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bidding Team - Tender Portal</title>
   <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/all.min.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/vendor/animate.min.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/vendor/magnific-popup.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/vendor/fontawesome-pro.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/vendor/flaticon_finwise.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/vendor/spacing.css') }}">
    
            <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
           
    <style>
      
    </style>
</head>
<body>
    <header>
        <div class="top-header">
            <div class="contact-info">
                <span>Email: info@biddingteam.com | Helpline: +1-800-BID-TEAM</span>
                <div class="social-links">
                    <a href="https://x.com/jrgbofficial">
    <img class="socialiconimg" src="{{ asset('assets/images/twitter3 (1).jpg') }}" alt="X" >
</a>
<a href="https://www.facebook.com/jrgbofficial">
    <img class="socialiconimg" src="{{ asset('assets/images/face.png') }}" alt="Facebook" >
</a>
<a href="https://in.pinterest.com/jrgbofficial/">
    <img class="socialiconimg" src="{{ asset('assets/images/pin.png') }}" alt="Pinterest" >
</a>
<a href="https://www.instagram.com/jrgbofficial/">
    <img class="socialiconimg" src="{{ asset('assets/images/Insta.jpg') }}" alt="Instagram" >
</a>
<a href="https://www.youtube.com/@jrgbofficial7589">
    <img class="socialiconimg" src="{{ asset('assets/images/youtube11.png') }}" alt="Youtube">
</a>
                </div>
            </div>
        </div>
        
        <div class="combined-header">
            <div class="header-container">
                <div class="logo-section">
                    <a href="{{ url('index') }}">
                        <img src="{{ asset('assets/images/logonew.png') }}" alt="Bidding Team Logo">
                    </a>
                    <p class="bank-title">
                        Bidding Team<br>
                        <span class="tender-tagline">Your Gateway to Tender Opportunities</span>
                    </p>
                </div>
                
                <div class="tender-statsheader">
                    <div class="stat-itemheader">
                        <div class="stat-numberheader">1,250+</div>
                        <div class="stat-labelheader">Active Tenders</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-numberheader">5,000+</div>
                        <div class="stat-labelheader">Registered Vendors</div>
                    </div>
                </div>
                
                <div class="menu-section">
                    <div class="menu-toggle" onclick="openMenu()">&#9776;</div>
                    <div class="navigation-menu" id="menu">
                        <a href="{{ url('index') }}">Home</a>
                        
                        <div class="dropdown-container">
                            <a href="#" class="dropdown-link">
                                Tenders <span class="dropdown-icon">&#9662;</span>
                            </a>
                            <div class="dropdown-menu">
                                <a href="#">All Active Tenders</a>
                                <a href="#">Government Tenders</a>
                                <a href="#">Private Tenders</a>
                                <a href="#">International Tenders</a>
                                <a href="#">Closed Tenders</a>
                            </div>
                        </div>
                        
                        <div class="dropdown-container">
                            <a href="#" class="dropdown-link">
                                Categories <span class="dropdown-icon">&#9662;</span>
                            </a>
                            <div class="dropdown-menu">
                                <a href="#">Construction</a>
                                <a href="#">IT & Software</a>
                                <a href="#">Services</a>
                                <a href="#">Goods & Supplies</a>
                                <a href="#">Consultancy</a>
                            </div>
                        </div>
                        
                        <div class="dropdown-container">
                            <a href="#" class="dropdown-link">
                                About Us <span class="dropdown-icon">&#9662;</span>
                            </a>
                            <div class="dropdown-menu">
                                <a href="#">Company Overview</a>
                                <a href="#">Our Team</a>
                                <a href="#">Why Choose Us</a>
                                <a href="#">Testimonials</a>
                            </div>
                        </div>
                        
                        <a href="#">Help Center</a>
                        
                        <div class="tender-search">
                            <input type="text" placeholder="Search tenders...">
                            <button><i class="fas fa-search"></i></button>
                        </div>
                        
                        <a href="{{ url('login') }}" class="btn btn-sm btn-outline-primary">Vendor Login</a>     
                        <a href="{{ url('register') }}" class="btn btn-sm btn-primary">Register Now</a>  
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bottom-header">
            <div class="header-menu" id="menu">
                <div class="menu-item">
                    <a href="#" class="deposit-products-link">
                        <i class="fas fa-bullhorn"></i> New Tenders <span class="tender-badge">25</span>
                    </a>
                </div>

                <div class="menu-item">
                    <a href="#" class="deposit-products-link">
                        <i class="fas fa-calendar-alt"></i> Closing Soon <span class="tender-badge">12</span>
                    </a>
                </div>

                <div class="menu-item">
                    <a href="#" class="deposit-products-link">
                        <i class="fas fa-award"></i> Awarded Tenders
                    </a>
                </div>

                <div class="menu-item">
                    <a href="#" class="deposit-products-link">
                        <i class="fas fa-file-contract"></i> Tender Documents
                    </a>
                </div>

                <div class="menu-item">
                    <a href="#" class="deposit-products-link">
                        <i class="fas fa-chart-line"></i> Tender Analytics
                    </a>
                </div>

                <div class="menu-item">
                    <a href="#" class="deposit-products-link">
                        <i class="fas fa-question-circle"></i> How to Bid
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu">
            <a href="{{ url('index') }}">Home</a>
            
            <div class="dropdown-container">
                <a href="#" class="dropdown-link">Tenders <span class="dropdown-icon">&#9662;</span></a>
                <div class="dropdown-menu">
                    <a href="#">All Active Tenders</a>
                    <a href="#">Government Tenders</a>
                    <a href="#">Private Tenders</a>
                </div>
            </div>
            
            <div class="dropdown-container">
                <a href="#" class="dropdown-link">Categories <span class="dropdown-icon">&#9662;</span></a>
                <div class="dropdown-menu">
                    <a href="#">Construction</a>
                    <a href="#">IT & Software</a>
                    <a href="#">Services</a>
                </div>
            </div>
            
            <div class="dropdown-container">
                <a href="#" class="dropdown-link">About Us <span class="dropdown-icon">&#9662;</span></a>
                <div class="dropdown-menu">
                    <a href="#">Company Overview</a>
                    <a href="#">Our Team</a>
                </div>
            </div>
            
            <a href="#">Help Center</a>
            
            <div class="mobile-auth-buttons">
                <a href="{{ url('login') }}" class="btn btn-outline-primary">Vendor Login</a>
                <a href="{{ url('register') }}" class="btn btn-primary">Register Now</a>
            </div>
        </div>
    </header>

    <script>
        function openMenu() {
            const mobileMenu = document.getElementById("mobile-menu");
            if (mobileMenu.style.display === "none" || mobileMenu.style.display === "") {
                mobileMenu.style.display = "flex";
            } else {
                mobileMenu.style.display = "none";
            }
        }

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById("mobile-menu");
            const menuToggle = document.querySelector('.menu-toggle');
            
            if (!mobileMenu.contains(event.target) && event.target !== menuToggle) {
                mobileMenu.style.display = "none";
            }
        });

        // Handle dropdown menus on mobile
        document.querySelectorAll('.dropdown-link').forEach(link => {
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    const menu = this.nextElementSibling;
                    if (menu.style.display === 'block') {
                        menu.style.display = 'none';
                    } else {
                        document.querySelectorAll('.dropdown-menu').forEach(m => {
                            m.style.display = 'none';
                        });
                        menu.style.display = 'block';
                    }
                }
            });
        });
    </script>
