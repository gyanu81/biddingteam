<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    
    <!-- Relaxed CSP for local development -->
  
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
    <!-- Font Awesome for eye icon -->
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">
    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('assets/styles/css/themes/lite-purple.min.css') }}">
    
    <style>
        .password-input {
            position: relative;
        }
        .password-input input[type="password"] {
            padding-right: 40px;
        }
        .password-input .toggle-password {
            position: absolute;
            top: 50%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
        }
        .password-input .toggle-password i {
            color: #888;
        }
        .password-input .toggle-password i:hover {
            color: #333;
        }
        .captcha-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        .captcha-container img {
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .captcha-container button {
            background: #f8f9fa;
            border: 1px solid #ddd;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        .captcha-container button:hover {
            background: #e9ecef;
        }
    </style>
</head>

<body>
    <div class="auth-layout-wrap" style="background-image: url({{ asset('assets/images/photo-wide-4.jpg') }})">
        <div class="auth-content">
            <div class="card o-hidden">
                <div class="row">
                    <div class="col-md-12">
                        <div class="p-4">
                            <div class="auth-logo text-center mb-4">
                                <img src="{{ asset('assets/images/logonew.png') }}" alt="">
                            </div>
                            <h1 class="mb-3 text-18">Sign In</h1>
                            <form method="POST" action="{{ route('Vendor_login') }}" id="loginForm">
                                @csrf
                                <div class="form-group">
                                    <label for="email">Email address</label>
                                    <input id="email" class="form-control form-control-rounded @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <div class="password-input">
                                        <input type="password" id="password" class="form-control form-control-rounded @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                        <span class="toggle-password"><i class="fas fa-eye"></i></span>
                                    </div>
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                            
                            
                                <div class="form-group">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="remember">
                                            {{ __('Remember Me') }}
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-rounded btn-primary w-100 mt-2">Sign In</button>
                            </form>
                            
                            @if (Route::has('password.request'))
                            <div class="mt-3 text-center">
                                <a href="{{ route('password.request') }}" class="text-muted"><u>Forgot Password?</u></a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Load jQuery first -->

    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/crypto-js.min.js') }}"></script>
   
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Password toggle functionality
        const togglePassword = document.querySelector('.toggle-password');
        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const passwordField = document.getElementById('password');
                if (passwordField) {
                    const type = passwordField.type === 'password' ? 'text' : 'password';
                    passwordField.type = type;
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-eye');
                        icon.classList.toggle('fa-eye-slash');
                    }
                }
            });
        }

      

        // Form submission with password encryption
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const passwordField = document.getElementById('password');
                if (passwordField) {
                    const rawPassword = passwordField.value;
                    const secretKey = "myStrongSecretKey123!";
                    
                    try {
                        // Encrypt the password
                        const encryptedPassword = CryptoJS.AES.encrypt(rawPassword, secretKey).toString();
                        passwordField.value = encryptedPassword;
                        
                        // Submit the form
                        this.submit();
                    } catch (error) {
                        console.error("Encryption failed:", error);
                        alert("An error occurred during password encryption");
                    }
                }
            });
        }
    });
    </script>

    <!-- Other scripts -->
    <script src="{{ asset('assets/js/common-bundle-script.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>