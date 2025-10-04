<!DOCTYPE html>
<html lang="en">
<style>
    .password-input {
        position: relative;
    }

    .password-input input[type="password"] {
        padding-right: 40px;
        /* Space for the toggle icon */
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
</style>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- <title>Gull - laravel 9.x + Bootstrap 5 admin template</title> --}}
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/styles/css/themes/lite-purple.min.css') }}">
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
                            <form method="POST" action="{{ route('login') }}">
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

                                <script>
                                    document.addEventListener("DOMContentLoaded", function() {
                                        var togglePassword = document.querySelector('.toggle-password');
                                        var passwordField = document.getElementById('password');

                                        togglePassword.addEventListener('click', function() {
                                            var type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                                            passwordField.setAttribute('type', type);
                                            this.querySelector('i').classList.toggle('fa-eye');
                                            this.querySelector('i').classList.toggle('fa-eye-slash');
                                        });
                                    });
                                </script>



                                <div class="form-group ">
                                    <div class="">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                            <label class="form-check-label" for="remember">
                                                {{ __('Remember Me') }}
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <button class="btn btn-rounded btn-primary w-100 mt-2">Sign In</button>

                            </form>
                            @if (Route::has('password.request'))
                            <div class="mt-3 text-center">

                                <a href="{{ route('password.request') }}" class="text-muted"><u>Forgot
                                        Password?</u></a>
                            </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/common-bundle-script.js') }}"></script>

    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>

</html>