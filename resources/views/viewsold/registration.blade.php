<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Registration - Bidding Team</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-bg: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: #333;
        }
        
        .registration-container {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .registration-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .registration-header h1 {
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .registration-header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }
        
        .registration-body {
            padding: 30px;
        }
        
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 1px solid #eee;
        }
        
        .section-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--secondary-color);
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .required-field::after {
            content: " *";
            color: var(--accent-color);
        }
        
        .password-strength {
            height: 5px;
            border-radius: 5px;
            margin-top: 5px;
            background: #eee;
            overflow: hidden;
        }
        
        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: width 0.3s, background 0.3s;
        }
        
        .password-requirements {
            font-size: 0.85rem;
            color: #666;
            margin-top: 5px;
        }
        
        .password-requirements ul {
            padding-left: 20px;
            margin-bottom: 0;
        }
        
        .password-requirements li {
            margin-bottom: 3px;
        }
        
        .password-requirements .valid {
            color: #27ae60;
        }
        
        .password-requirements .invalid {
            color: #e74c3c;
        }
        
        .form-check-label {
            color: #555;
        }
        
        .btn-register {
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
            width: 100%;
            margin-top: 10px;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        
        .login-link a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .form-note {
            font-size: 0.9rem;
            color: #777;
            margin-top: 5px;
        }
        
        .file-upload {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload-btn {
            border: 1px dashed #ccc;
            border-radius: 8px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #fafafa;
            width: 100%;
        }
        
        .file-upload-btn:hover {
            border-color: var(--secondary-color);
            background: #f0f7ff;
        }
        
        .file-upload-input {
            position: absolute;
            top: 0;
            right: 0;
            margin: 0;
            padding: 0;
            font-size: 20px;
            cursor: pointer;
            opacity: 0;
            filter: alpha(opacity=0);
            height: 100%;
            width: 100%;
        }
        
        .upload-icon {
            font-size: 2rem;
            color: #ccc;
            margin-bottom: 10px;
        }
        
        .file-name {
            margin-top: 10px;
            font-size: 0.9rem;
            color: #666;
        }
        
        .progress-bar {
            background-color: var(--secondary-color);
        }
        
        .alert {
            border-radius: 8px;
            border: none;
            padding: 15px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .registration-container {
                margin: 15px;
                border-radius: 10px;
            }
            
            .registration-header {
                padding: 20px;
            }
            
            .registration-body {
                padding: 20px;
            }
        }
        
        @media (max-width: 576px) {
            .registration-header h1 {
                font-size: 1.8rem;
            }
            
            .registration-header p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    @include('header')

    <!-- Registration Form -->
    <div class="container my-5">
        <div class="registration-container">
            <div class="registration-header">
                <h1><i class="fas fa-user-plus me-2"></i>Vendor Registration</h1>
                <p>Create your account to access thousands of tender opportunities</p>
            </div>
            
            <div class="registration-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form id="registrationForm" action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Personal Information Section -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-user"></i> Personal Information</h3>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fname" class="form-label required-field">First Name</label>
                                <input type="text" class="form-control" id="fname" name="fname" value="{{ old('fname') }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="lname" class="form-label required-field">Last Name</label>
                                <input type="text" class="form-control" id="lname" name="lname" value="{{ old('lname') }}" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label required-field">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label required-field">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label required-field">Gender</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="male" value="Male" {{ old('gender') == 'Male' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="male">Male</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="female" value="Female" {{ old('gender') == 'Female' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="female">Female</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="other" value="Other" {{ old('gender') == 'Other' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="other">Other</label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="dob" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="dob" name="dob" value="{{ old('dob') }}">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Company Information Section -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-building"></i> Company Information</h3>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="company_name" class="form-label required-field">Company Name</label>
                                <input type="text" class="form-control" id="company_name" name="company_name" value="{{ old('company_name') }}" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="company_reg_no" class="form-label">Company Registration Number</label>
                                <input type="text" class="form-control" id="company_reg_no" name="company_reg_no" value="{{ old('company_reg_no') }}">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="company_type" class="form-label required-field">Company Type</label>
                                <select class="form-select" id="company_type" name="company_type" required>
                                    <option value="">Select Company Type</option>
                                    <option value="Proprietorship" {{ old('company_type') == 'Proprietorship' ? 'selected' : '' }}>Proprietorship</option>
                                    <option value="Partnership" {{ old('company_type') == 'Partnership' ? 'selected' : '' }}>Partnership</option>
                                    <option value="Private Limited" {{ old('company_type') == 'Private Limited' ? 'selected' : '' }}>Private Limited</option>
                                    <option value="Public Limited" {{ old('company_type') == 'Public Limited' ? 'selected' : '' }}>Public Limited</option>
                                    <option value="LLP" {{ old('company_type') == 'LLP' ? 'selected' : '' }}>Limited Liability Partnership (LLP)</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="industry" class="form-label required-field">Industry</label>
                                <select class="form-select" id="industry" name="industry" required>
                                    <option value="">Select Industry</option>
                                    <option value="Construction" {{ old('industry') == 'Construction' ? 'selected' : '' }}>Construction</option>
                                    <option value="IT Services" {{ old('industry') == 'IT Services' ? 'selected' : '' }}>IT Services</option>
                                    <option value="Manufacturing" {{ old('industry') == 'Manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                                    <option value="Healthcare" {{ old('industry') == 'Healthcare' ? 'selected' : '' }}>Healthcare</option>
                                    <option value="Education" {{ old('industry') == 'Education' ? 'selected' : '' }}>Education</option>
                                    <option value="Logistics" {{ old('industry') == 'Logistics' ? 'selected' : '' }}>Logistics</option>
                                    <option value="Other" {{ old('industry') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="company_address" class="form-label required-field">Company Address</label>
                            <textarea class="form-control" id="company_address" name="company_address" rows="3" required>{{ old('company_address') }}</textarea>
                        </div>
                    </div>
                    
                    <!-- Account Security Section -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-lock"></i> Account Security</h3>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label required-field">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                                <div class="password-strength">
                                    <div class="password-strength-bar" id="passwordStrengthBar"></div>
                                </div>
                                <div class="password-requirements">
                                    <ul>
                                        <li id="lengthReq" class="invalid">At least 8 characters</li>
                                        <li id="uppercaseReq" class="invalid">One uppercase letter</li>
                                        <li id="lowercaseReq" class="invalid">One lowercase letter</li>
                                        <li id="numberReq" class="invalid">One number</li>
                                        <li id="specialReq" class="invalid">One special character</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label required-field">Confirm Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                <div id="passwordMatch" class="form-note"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Document Upload Section -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-file-upload"></i> Document Upload</h3>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company Registration Certificate</label>
                                <div class="file-upload">
                                    <div class="file-upload-btn">
                                        <div class="upload-icon">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                        </div>
                                        <div>Click to upload file</div>
                                        <div class="file-name" id="regCertName">No file chosen</div>
                                        <input type="file" class="file-upload-input" id="reg_cert" name="reg_cert" accept=".pdf,.jpg,.jpeg,.png">
                                    </div>
                                </div>
                                <div class="form-note">Accepted formats: PDF, JPG, PNG (Max: 5MB)</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">PAN Card</label>
                                <div class="file-upload">
                                    <div class="file-upload-btn">
                                        <div class="upload-icon">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                        </div>
                                        <div>Click to upload file</div>
                                        <div class="file-name" id="panCardName">No file chosen</div>
                                        <input type="file" class="file-upload-input" id="pan_card" name="pan_card" accept=".pdf,.jpg,.jpeg,.png">
                                    </div>
                                </div>
                                <div class="form-note">Accepted formats: PDF, JPG, PNG (Max: 5MB)</div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Profile Picture</label>
                            <div class="file-upload">
                                <div class="file-upload-btn">
                                    <div class="upload-icon">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                    </div>
                                    <div>Click to upload profile picture</div>
                                    <div class="file-name" id="profilePicName">No file chosen</div>
                                    <input type="file" class="file-upload-input" id="profile_pic" name="profile_pic" accept=".jpg,.jpeg,.png">
                                </div>
                            </div>
                            <div class="form-note">Accepted formats: JPG, PNG (Max: 2MB)</div>
                        </div>
                    </div>
                    
                    <!-- Terms and Conditions -->
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="#" target="_blank">Terms and Conditions</a> and <a href="#" target="_blank">Privacy Policy</a>
                            </label>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-register">
                        <i class="fas fa-user-plus me-2"></i>Create Account
                    </button>
                    
                    <div class="login-link">
                        Already have an account? <a href="{{ route('login') }}">Sign In</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    @include('footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrengthBar');
            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /[0-9]/.test(password),
                special: /[^A-Za-z0-9]/.test(password)
            };
            
            // Update requirement indicators
            document.getElementById('lengthReq').className = requirements.length ? 'valid' : 'invalid';
            document.getElementById('uppercaseReq').className = requirements.uppercase ? 'valid' : 'invalid';
            document.getElementById('lowercaseReq').className = requirements.lowercase ? 'valid' : 'invalid';
            document.getElementById('numberReq').className = requirements.number ? 'valid' : 'invalid';
            document.getElementById('specialReq').className = requirements.special ? 'valid' : 'invalid';
            
            // Calculate strength score
            let score = 0;
            for (const req in requirements) {
                if (requirements[req]) score++;
            }
            
            // Update strength bar
            const width = (score / 5) * 100;
            strengthBar.style.width = width + '%';
            
            // Update bar color
            if (width < 40) {
                strengthBar.style.backgroundColor = '#e74c3c';
            } else if (width < 80) {
                strengthBar.style.backgroundColor = '#f39c12';
            } else {
                strengthBar.style.backgroundColor = '#27ae60';
            }
        });
        
        // Password confirmation check
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const matchIndicator = document.getElementById('passwordMatch');
            
            if (confirmPassword === '') {
                matchIndicator.textContent = '';
                matchIndicator.className = 'form-note';
            } else if (password === confirmPassword) {
                matchIndicator.textContent = 'Passwords match';
                matchIndicator.className = 'form-note text-success';
            } else {
                matchIndicator.textContent = 'Passwords do not match';
                matchIndicator.className = 'form-note text-danger';
            }
        });
        
        // File upload name display
        document.getElementById('reg_cert').addEventListener('change', function() {
            document.getElementById('regCertName').textContent = this.files[0] ? this.files[0].name : 'No file chosen';
        });
        
        document.getElementById('pan_card').addEventListener('change', function() {
            document.getElementById('panCardName').textContent = this.files[0] ? this.files[0].name : 'No file chosen';
        });
        
        document.getElementById('profile_pic').addEventListener('change', function() {
            document.getElementById('profilePicName').textContent = this.files[0] ? this.files[0].name : 'No file chosen';
        });
        
        // Form validation
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match. Please check and try again.');
                return false;
            }
            
            if (!document.getElementById('terms').checked) {
                e.preventDefault();
                alert('You must agree to the Terms and Conditions to register.');
                return false;
            }
            
            // Additional validation can be added here
            return true;
        });
    </script>
</body>
</html>