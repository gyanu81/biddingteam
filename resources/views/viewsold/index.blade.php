
   
    <!-- Header -->
    @include('header')

    <!-- Main Content -->
    <main>
        <!-- Hero Slider -->
        <div class="container-fluid px-0">
            <div id="tenderSlider" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80" class="d-block w-100" alt="Tender Management">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Welcome to Bidding Team</h5>
                            <p>Your gateway to government and private tender opportunities</p>
                            <a href="#tenders" class="btn btn-primary btn-lg mt-3">Explore Tenders</a>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80" class="d-block w-100" alt="Easy Access">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Easy Access to Documents</h5>
                            <p>Download tender documents and submit bids with ease</p>
                            <a href="{{ url('register') }}" class="btn btn-outline-light btn-lg mt-3">Register Now</a>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1563013541-3f7e679f3c6c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1200&q=80" class="d-block w-100" alt="Stay Updated">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Stay Updated</h5>
                            <p>Get notified about new tenders and deadline reminders</p>
                            <a href="#how-it-works" class="btn btn-primary btn-lg mt-3">Learn More</a>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#tenderSlider" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#tenderSlider" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="stats-section">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-3 col-6">
                        <div class="stat-box">
                            <div class="stat-number">1,250+</div>
                            <div class="stat-label">Active Tenders</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-box">
                            <div class="stat-number">5,000+</div>
                            <div class="stat-label">Registered Vendors</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-box">
                            <div class="stat-number">350+</div>
                            <div class="stat-label">Tenders Awarded</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-box">
                            <div class="stat-number">25+</div>
                            <div class="stat-label">Tender Categories</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tender List -->
        <div class="container py-5" id="tenders">
            <div class="section-header">
                <h2>Latest Tenders</h2>
            </div>

            <div class="tender-table">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Sl No.</th>
                                <th>Tender Title</th>
                                <th>Reference No.</th>
                                <th>Closing Date</th>
                                <th>Bid Opening Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tender as $tenderes)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $tenderes->tender_title }}</strong>
                                        @if(\Carbon\Carbon::parse($tenderes->closing_date)->diffInDays(now()) <= 3)
                                            <span class="badge-closing ms-2">Closing Soon</span>
                                        @endif
                                    </td>
                                    <td>{{ $tenderes->reference_no }}</td>
                                    <td>
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        {{ \Carbon\Carbon::parse($tenderes->closing_date)->format('d M Y') }}
                                    </td>
                                    <td>
                                        <i class="fas fa-calendar-check me-1"></i>
                                        {{ \Carbon\Carbon::parse($tenderes->bid_opening_date)->format('d M Y') }}
                                    </td>
                                    <td>
                                        @if($tenderes->pdf)
                                            <a href="{{ asset('storage/'.$tenderes->pdf) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-file-pdf me-1"></i> View PDF
                                            </a>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-inbox fa-2x mb-3 text-muted"></i>
                                        <p class="text-muted">No tenders available at the moment. Please check back later.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="#" class="btn btn-primary">View All Tenders</a>
            </div>
        </div>

        <!-- Tender Categories -->
        <div class="container py-5">
            <div class="section-header">
                <h2>Tender Categories</h2>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-hard-hat"></i>
                        </div>
                        <h4>Construction</h4>
                        <p>Building, infrastructure, and civil works tenders</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">View Tenders</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h4>IT & Software</h4>
                        <p>Technology solutions and software development</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">View Tenders</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-truck-loading"></i>
                        </div>
                        <h4>Goods & Supplies</h4>
                        <p>Procurement of materials and equipment</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">View Tenders</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <h4>Services</h4>
                        <p>Consultancy, maintenance, and support services</p>
                        <a href="#" class="btn btn-outline-primary btn-sm">View Tenders</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- How It Works -->
        <div class="how-it-works" id="how-it-works">
            <div class="container">
                <div class="section-header">
                    <h2>How It Works</h2>
                </div>
                
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="step-box">
                            <div class="step-number">1</div>
                            <h4>Register</h4>
                            <p>Create your vendor account with basic details</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="step-box">
                            <div class="step-number">2</div>
                            <h4>Find Tenders</h4>
                            <p>Browse and search for relevant tender opportunities</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="step-box">
                            <div class="step-number">3</div>
                            <h4>Download Docs</h4>
                            <p>Access tender documents and detailed requirements</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="step-box">
                            <div class="step-number">4</div>
                            <h4>Submit Bid</h4>
                            <p>Prepare and submit your bid before the deadline</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="container">
            <div class="cta-section">
                <h2>Ready to Start Bidding?</h2>
                <p>Join thousands of vendors who have successfully won tenders through our platform. Register today to access the latest opportunities.</p>
                <a href="{{ url('register') }}" class="btn btn-light btn-lg me-3">Create Account</a>
                <a href="{{ url('login') }}" class="btn btn-outline-light btn-lg">Vendor Login</a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    @include('footer')

    
    <script>
        // Initialize carousel with interval
        var myCarousel = document.querySelector('#tenderSlider')
        var carousel = new bootstrap.Carousel(myCarousel, {
            interval: 5000,
            wrap: true
        })
        
        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
