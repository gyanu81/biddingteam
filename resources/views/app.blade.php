<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bidding Team - Vendor Portal')</title>
    <meta name="description" content="@yield('description', 'Connect with tender opportunities worldwide. Streamline your bidding process with our vendor portal.')">
    <meta name="keywords" content="@yield('keywords', 'tender, bidding, vendor, opportunities, business')">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Bidding Team - Vendor Portal')">
    <meta property="og:description" content="@yield('description', 'Connect with tender opportunities worldwide.')">
    <meta property="og:image" content="@yield('og-image', asset('images/og-image.jpg'))">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="@yield('title', 'Bidding Team - Vendor Portal')">
    <meta property="twitter:description" content="@yield('description', 'Connect with tender opportunities worldwide.')">
    <meta property="twitter:image" content="@yield('og-image', asset('images/og-image.jpg'))">
    
    <!-- Preload critical resources -->
 
    <!-- DNS prefetch for CDNs -->
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    
    <!-- CSS Files -->
 <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/all.min.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/vendor/fontawesome-pro.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/flaticon_finwise.css') }}">
      <link rel="stylesheet" href="{{ asset('assets/css/spacing.css') }}">
    
            <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    
    <!-- Page-specific CSS -->
    @yield('styles')
    
    <!-- Schema markup -->
    @yield('schema')
</head>
<body>
    <!-- Header -->
    @include('header')
    
    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('footer')
    
    <!-- JavaScript Files -->
   
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
            <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>

    <!-- Lazy load non-critical JS -->
    <script>
        // Function to load JS files dynamically
        function loadJS(url, callback) {
            var script = document.createElement('script');
            script.src = url;
            script.async = true;
            script.onload = callback;
            document.body.appendChild(script);
        }
        
        // Load main script after page load
        window.addEventListener('load', function() {
            loadJS("{{ asset('assets/js/script.js') }}");
        });
    </script>
    
    <!-- Page-specific JavaScript -->
    @yield('scripts')
</body>
</html>