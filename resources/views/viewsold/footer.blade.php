



    <main>
        <h1 style="text-align: center; margin: 30px 0; color: #2c3e50;">Bidding Team Tender Portal</h1>
        <p style="text-align: center; max-width: 800px; margin: 0 auto 40px; line-height: 1.6;">
            This is a sample page to demonstrate the footer design. The footer will stay at the bottom of the page.
        </p>
    </main>

    <footer class="footer-container1">
        <div class="footer-row1">
            <div class="footer-column1">
                <h4 class="footer-heading1">Quick Links</h4>
                <ul class="footer-links1">
                    <li><a href="{{ route('index') }}"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="#"><i class="fas fa-info-circle"></i> About Us</a></li>
                    <li><a href="#"><i class="fas fa-gavel"></i> Active Tenders</a></li>
                    <li><a href="#"><i class="fas fa-newspaper"></i> Latest Updates</a></li>
                    <li><a href="#"><i class="fas fa-envelope"></i> Contact Us</a></li>
                </ul>
                
                <div class="social-links-footer">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="footer-column1">
                <h4 class="footer-heading1">Policies</h4>
                <ul class="footer-links1">
                    <li><a href="#"><i class="fas fa-shield-alt"></i> Privacy Policy</a></li>
                    <li><a href="#"><i class="fas fa-file-contract"></i> Terms of Service</a></li>
                    <li><a href="#"><i class="fas fa-balance-scale"></i> Legal Disclaimer</a></li>
                    <li><a href="#"><i class="fas fa-cookie-bite"></i> Cookie Policy</a></li>
                    <li><a href="#"><i class="fas fa-user-shield"></i> Data Protection</a></li>
                </ul>
            </div>

            <div class="footer-column1">
                <h4 class="footer-heading1">Resources</h4>
                <ul class="footer-links1">
                    <li><a href="#"><i class="fas fa-question-circle"></i> FAQs</a></li>
                    <li><a href="#"><i class="fas fa-book"></i> User Guide</a></li>
                    <li><a href="#"><i class="fas fa-download"></i> Download Forms</a></li>
                    <li><a href="#"><i class="fas fa-video"></i> Tutorials</a></li>
                    <li><a href="#"><i class="fas fa-blog"></i> Blog & News</a></li>
                </ul>
                
                <div class="newsletter-form">
                    <h5 style="margin-bottom: 10px; color: #ecf0f1;">Subscribe to Updates</h5>
                    <input type="email" class="newsletter-input" placeholder="Your email address">
                    <button class="newsletter-btn">Subscribe</button>
                </div>
            </div>

            <div class="footer-column1">
                <h4 class="footer-heading1">Head Office</h4>

                <ul class="footer-links1">
                    <li><i class="fas fa-map-marker-alt"></i> 
                            Ranchi, Jharkhand 834001, India
                      </li>
                    <li><i class="fas fa-phone"></i> 
                            +91-XXX-XXXX-XXX<br>
                            <small>Mon-Fri, 9AM-6PM</small><li>
                    <li><i class="fas fa-envelope"></i>  
                            info@biddingteam.com<br>
                            support@biddingteam.com
                        </li>
                  
                </ul>
                 </div>
             
                
                <div class="app-download">
                    <h5 style="margin-bottom: 10px; color: #ecf0f1;">Download Our App</h5>
                    <div class="app-badges">
                        <a href="#" class="app-badge">
                            <i class="fab fa-google-play"></i> Google Play
                        </a>
                        <a href="#" class="app-badge">
                            <i class="fab fa-apple"></i> App Store
                        </a>
                    </div>
                </div>
                
                <a href="#">
                    <img src="https://via.placeholder.com/160x73/3498db/ffffff?text=Certified" alt="Certification" class="dicgc-logo">
                </a>
            </div>
        </div>

        <div class="footer-bottom1">
            <p class="footer-note1">Note: This is an official portal for tender management. All information is subject to verification.</p>
            <p class="footer-copyright1">© 2023 Copyright Bidding Team. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Simple newsletter form validation
        document.querySelector('.newsletter-btn').addEventListener('click', function() {
            const email = document.querySelector('.newsletter-input').value;
            if (email && email.includes('@')) {
                alert('Thank you for subscribing to our updates!');
                document.querySelector('.newsletter-input').value = '';
            } else {
                alert('Please enter a valid email address.');
            }
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
           <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
            <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
</body>
</html>