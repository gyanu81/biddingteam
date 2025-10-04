@extends('layouts.master')

@section('title')
    Add User
@endsection

@section('page-css')
    <style>
        .error-message {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }
        .container {
            max-width: 800px; /* Increased width for two columns */
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        input[type="password"], input[type="hidden"], input[type="submit"], input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
        input[type="password"].error, input[type="text"].error {
            border-color: red;
        }
        .error-message {
            color: red;
            font-size: 14px;
            margin-top: -8px;
            margin-bottom: 10px;
            display: none;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .generate-password-btn {
            margin-top: 10px;
            background-color: #28a745;
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
        }
        .generate-password-btn:hover {
            background-color: #218838;
        }
        .copy-password-btn {
            margin-top: 10px;
            background-color: #17a2b8;
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
        }
        .copy-password-btn:hover {
            background-color: #138496;
        }
        
        /* Two-column layout */
        .two-column-form {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .form-column {
            flex: 1;
            min-width: 300px;
        }
        .full-width {
            flex-basis: 100%;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .two-column-form {
                flex-direction: column;
            }
            .form-column {
                min-width: 100%;
            }
        }
    </style>
@endsection

@section('main-content')
<div class="main-container container-fluid">
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Add User</h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page"><a class="text-primary" href="{{ route('users') }}">Users</a></li>
            </ol>
        </div>
    </div>

    <!-- PAGE CONTENT -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body pt-4">
                    <div class="grid-margin">
                        <div class="panel panel-primary">
                            <div class="panel-body tabs-menu-body border-0 pt-0">
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab5">
                                        <div class="table-responsive">
                                            <form id="registration_form" action="{{ route('add_users_post') }}" method="POST" enctype="multipart/form-data">
                                                @csrf

                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="two-column-form">
                                                            <!-- Left Column -->
                                                            <div class="form-column">
                                                                <!-- First and Last Name -->
                                                                <div class="form-row">
                                                                    <div class="form-group">
                                                                        <label for="fname">First Name <span class="text-danger">*</span></label>
                                                                        <input type="text" id="fname" name="fname" class="form-control" value="{{ old('fname') }}" required>
                                                                        @error('fname')
                                                                            <div class="text-danger">{{ $message }}</div>
                                                                        @enderror
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="lname">Last Name <span class="text-danger">*</span></label>
                                                                        <input type="text" id="lname" name="lname" class="form-control" value="{{ old('lname') }}"
                                                                            pattern="[A-Za-z]{2,}" title="Only letters are allowed, minimum 2 characters" required>
                                                                        @error('lname')
                                                                            <div class="text-danger">{{ $message }}</div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <!-- Email and Phone -->
                                                                <div class="form-row">
                                                                    <div class="form-group">
                                                                        <label for="email">Email <span class="text-danger">*</span></label>
                                                                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                                                                            pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" title="Enter a valid email address" required>
                                                                        @error('email')
                                                                            <div class="text-danger">{{ $message }}</div>
                                                                        @enderror
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="phone">Phone <span class="text-danger">*</span></label>
                                                                        <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}"
                                                                            pattern="[0-9]{10}" title="Enter exactly 10 digits" required>
                                                                        @error('phone')
                                                                            <div class="text-danger">{{ $message }}</div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <!-- Department -->
                                                                <div class="form-row">
                                                                    <div class="form-group">
                                                                        <label for="department">Department <span class="text-danger">*</span></label>
                                                                        <select id="department" name="department" class="form-control" required>
                                                                            <option value="">Select your Department</option>
                                                                            @foreach($department as $list)
                                                                                <option value="{{ $list->name }}">
                                                                                    {{ $list->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                        @error('department')
                                                                            <div class="text-danger">{{ $message }}</div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <!-- State and District -->
                                                                <div class="form-row">
                                                                    <div class="form-group">
                                                                        <label for="State">State <span class="text-danger">*</span></label>
                                                                        <select id="State" name="state" class="form-control" required>
                                                                            <option value="">Select your State</option>
                                                                            @foreach($State_Name as $list)
                                                                                <option value="{{ $list->State_Name }}">
                                                                                    {{ $list->State_Name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                        @error('state')
                                                                            <div class="text-danger">{{ $message }}</div>
                                                                        @enderror
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="District_Name">District <span class="text-danger">*</span></label>
                                                                        <select id="District_Name" name="district" class="form-control" required>
                                                                            <option value="">Select your District</option>
                                                                        </select>
                                                                        @error('district')
                                                                            <div class="text-danger">{{ $message }}</div>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Right Column -->
                                                            <div class="form-column">
                                                                <!-- Username and Password -->
                                                                <div class="form-row">
                                                                    <div class="form-group">
                                                                        <label for="username">Username</label>
                                                                        <input type="text" id="username" name="username" class="form-control" value="{{ old('username') }}">
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="password">Password <span class="text-danger">*</span></label>
                                                                        <input type="password" id="password" name="password" class="form-control"
                                                                            minlength="8"
                                                                            pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[@#$%^&+=!]).{8,}"
                                                                            title="Password must be at least 8 characters and include uppercase, lowercase, number, and special character"
                                                                            required>
                                                                        <div class="error-message" id="password_error">
                                                                            Password must include letters, numbers, and one of these special characters: @, #, $, &.
                                                                        </div>
                                                                        @error('password')
                                                                            <div class="text-danger">{{ $message }}</div>
                                                                        @enderror
                                                                        <button type="button" class="generate-password-btn" onclick="generateStrongPassword()">Generate Strong Password</button>
                                                                        <input type="text" id="generated_password" class="form-control" readonly style="margin-top: 10px;">
                                                                        <button type="button" class="copy-password-btn" onclick="copyGeneratedPassword()">Copy Password</button>
                                                                    </div>
                                                                </div>

                                                                <!-- Confirm Password -->
                                                                <div class="form-row">
                                                                    <div class="form-group">
                                                                        <label for="confirm_password">Confirm Password <span class="text-danger">*</span></label>
                                                                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirm New Password" required>
                                                                        <div class="error-message" id="confirm_password_error">
                                                                            Passwords do not match.
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <!-- Role and Status -->
                                                                <div class="form-row">
                                                                    <div class="form-group">
                                                                        <label for="role_id">Role <span class="text-danger">*</span></label>
                                                                        <select id="role_id" name="role" class="form-control" required>
                                                                            <option value="">--Select Role--</option>
                                                                            @foreach($roles as $role)
                                                                                <option value="{{ $role->id }}" {{ old('role') == $role->id ? 'selected' : '' }}>
                                                                                    {{ $role->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                        @error('role')
                                                                            <div class="text-danger">{{ $message }}</div>
                                                                        @enderror
                                                                    </div>

                                                                    <div class="form-group">
                                                                        <label for="status">Status <span class="text-danger">*</span></label>
                                                                        <select id="status" name="status" class="form-control" required>
                                                                            <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                                                            <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                                                        </select>
                                                                        @error('status')
                                                                            <div class="text-danger">{{ $message }}</div>
                                                                        @enderror
                                                                    </div>
                                                                </div>

                                                                <!-- Image Upload -->
                                                                <div class="form-row">
                                                                    <div class="form-group">
                                                                        <label for="image">Upload your image <span class="text-danger">*</span></label>
                                                                        <input type="file" id="image" name="image" class="form-control-file" onchange="readURL(this);" accept="image/jpeg, image/jpg, image/png" required>
                                                                        @error('image')
                                                                            <div class="text-danger">{{ $message }}</div>
                                                                        @enderror
                                                                        <div class="mt-2">
                                                                            <img id="blah" src="http://placehold.it/180" alt="your image" width="180" />
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Submit Button -->
                                                    <div class="card-footer full-width">
                                                        <button class="btn btn-primary" type="submit">Submit</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- end grid-margin -->
                </div><!-- end card-body -->
            </div><!-- end card -->
        </div><!-- end col -->
    </div><!-- end row -->
</div><!-- end main-container -->
@endsection

@section('bottom-js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        // Restrict invalid input characters in real-time
        $("#fname").on("input", function () {
            this.value = this.value.replace(/[^A-Za-z\s]/g, ""); // Allow only letters and spaces
        });
        
        $("#lname").on("input", function () {
            this.value = this.value.replace(/[^A-Za-z\s]/g, ""); // Allow only letters and spaces
        });
        
        $("#phone").on("input", function () {
            this.value = this.value.replace(/\D/g, ""); // Allow only digits
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10); // Limit to 10 digits
            }
        });
        
        // Validate image file type on form submission
        $("#registration_form").on("submit", function (event) {
            const imageInput = $("#image")[0];
            if (imageInput.files.length > 0) {
                const allowedTypes = ["image/jpeg", "image/jpg", "image/png"];
                const fileType = imageInput.files[0].type;

                if (!allowedTypes.includes(fileType)) {
                    alert("Only JPEG and PNG images are allowed.");
                    event.preventDefault(); // Prevent form submission
                    return false;
                }
            }
        });

        // jQuery validation for the form
        $("#registration_form").validate({
            rules: {
                fname: {
                    required: true,
                    pattern: /^[A-Za-z\s]+$/, // Only alphabets and spaces
                    minlength: 3
                },
                lname: {
                    required: true,
                    pattern: /^[A-Za-z\s]+$/, // Only alphabets and spaces
                    minlength: 3
                },
                email: {
                    required: true,
                    email: true
                },
                phone: {
                    required: false,
                    digits: true,
                    minlength: 10,
                    maxlength: 10
                }
            },
            messages: {
                fname: {
                    required: "Please enter your name",
                    pattern: "Only alphabets and spaces are allowed",
                    minlength: "Name must be at least 3 characters long"
                },
                email: {
                    required: "Please enter your email address",
                    email: "Please enter a valid email address"
                },
                phone: {
                    digits: "Only numbers are allowed",
                    minlength: "Phone number must be 10 digits",
                    maxlength: "Phone number must be 10 digits"
                }
            },
            submitHandler: function (form) {
                form.submit();
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#State').change(function() {
            let d_name = $(this).val();

            $('#District_Name').html('<option>Loading...</option>');

            $.ajax({
                url: "{{ route('getAll_District') }}",
                type: 'POST',
                data: {
                    d_name: d_name,
                    _token: '{{ csrf_token() }}'
                },
                success: function(result) {
                    $('#District_Name').html(result);
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        });

        // Password Validation
        $('#password').on('input', function() {
            const password = $(this).val();
            const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@#$%^&+=!]).{8,}$/;

            if (!passwordRegex.test(password)) {
                $('#password_error').show();
            } else {
                $('#password_error').hide();
            }
        });

        // Confirm Password Validation
        $('#confirm_password').on('input', function() {
            const confirmPassword = $(this).val();
            const password = $('#password').val();

            if (confirmPassword !== password) {
                $('#confirm_password_error').show();
            } else {
                $('#confirm_password_error').hide();
            }
        });

        // Form Submission Validation
        $('#registration_form').on('submit', function(event) {
            const password = $('#password').val();
            const confirmPassword = $('#confirm_password').val();
            const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@#$%^&+=!]).{8,}$/;

            if (!passwordRegex.test(password)) {
                $('#password_error').show();
                event.preventDefault();
            }

            if (confirmPassword !== password) {
                $('#confirm_password_error').show();
                event.preventDefault();
            }
        });
    });

    // Function to generate a strong password
    function generateStrongPassword() {
        const length = 12; // Password length
        const uppercase = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        const lowercase = "abcdefghijklmnopqrstuvwxyz";
        const numbers = "0123456789";
        const specialChars = "@#$&";
        const allChars = uppercase + lowercase + numbers + specialChars;

        let password = "";
        password += uppercase[Math.floor(Math.random() * uppercase.length)];
        password += lowercase[Math.floor(Math.random() * lowercase.length)];
        password += numbers[Math.floor(Math.random() * numbers.length)];
        password += specialChars[Math.floor(Math.random() * specialChars.length)];

        for (let i = password.length; i < length; i++) {
            password += allChars[Math.floor(Math.random() * allChars.length)];
        }

        // Shuffle the password to ensure randomness
        password = password.split('').sort(() => Math.random() - 0.5).join('');

        // Display the generated password
        $('#generated_password').val(password);
    }

    // Function to copy the generated password to clipboard
    function copyGeneratedPassword() {
        const generatedPassword = $('#generated_password').val();
        if (generatedPassword) {
            navigator.clipboard.writeText(generatedPassword).then(() => {
                alert('Password copied to clipboard!');
            }).catch(() => {
                alert('Failed to copy password.');
            });
        } else {
            alert('No password generated yet.');
        }
    }

    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#blah').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection