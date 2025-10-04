@extends('app')

@section('title', 'Vendor Registration - Bidding Team')
@section('description', 'Create your vendor account to access thousands of tender opportunities. Register now to start bidding on projects.')
@section('keywords', 'vendor registration, tender registration, bidding account, supplier registration')

@section('styles')
<style>
    /* Page-specific styles can be added here */
    .registration-header {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    }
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
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.main-content {
    flex: 1;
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
}     :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-bg: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
        }

        .registration-container {
            width: 90%;
            max-width: 1400px;
            margin: 20px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .registration-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 20px;
            text-align: center;
        }

        .registration-header h1 {
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        .registration-header p {
            opacity: 0.9;
            font-size: 1rem;
            margin-bottom: 0;
        }

        .registration-body {
            padding: 20px;
        }

        .form-section {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .section-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--secondary-color);
            display: flex;
            align-items: center;
            font-size: 1.2rem;
        }

        .section-title i {
            margin-right: 10px;
            font-size: 1.1rem;
        }

        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            transition: all 0.3s;
            font-size: 0.9rem;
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
            height: 4px;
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
            font-size: 0.8rem;
            color: #666;
            margin-top: 5px;
        }

        .password-requirements ul {
            padding-left: 15px;
            margin-bottom: 0;
        }

        .password-requirements li {
            margin-bottom: 2px;
        }

        .password-requirements .valid {
            color: #27ae60;
        }

        .password-requirements .invalid {
            color: #e74c3c;
        }

        .form-check-label {
            color: #555;
            font-size: 0.9rem;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--secondary-color), #2980b9);
            color: white;
            border: none;
            padding: 10px 25px;
            font-size: 1rem;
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
            margin-top: 15px;
            color: #666;
            font-size: 0.9rem;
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
            font-size: 0.8rem;
            color: #777;
            margin-top: 3px;
        }

        .file-upload {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-upload-btn {
            border: 1px dashed #ccc;
            border-radius: 6px;
            padding: 15px;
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
            font-size: 1.5rem;
            color: #ccc;
            margin-bottom: 5px;
        }

        .file-name {
            margin-top: 5px;
            font-size: 0.8rem;
            color: #666;
        }

        .progress-bar {
            background-color: var(--secondary-color);
        }

        .alert {
            border-radius: 8px;
            border: none;
            padding: 12px;
            font-size: 0.9rem;
        }


        /* Image Preview Styles */
.image-preview {
    width: 100%;
    max-height: 120px;
    object-fit: contain;
    margin-top: 10px;
    border-radius: 4px;
    display: none;
}

.pdf-preview {
    width: 100%;
    height: 120px;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    margin-top: 10px;
    display: none;
}

.pdf-preview i {
    font-size: 2rem;
    color: #e74c3c;
    margin-bottom: 5px;
}

.pdf-preview span {
    font-size: 0.8rem;
    color: #666;
}

.remove-preview {
    position: absolute;
    top: 5px;
    right: 5px;
    background: rgba(0,0,0,0.5);
    color: white;
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    display: none;
}

.file-upload-container {
    position: relative;
}
        /* Three-column layout for larger screens */
        @media (min-width: 992px) {
            .three-column-layout {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 15px;
            }
            
            .three-column-layout .form-group {
                margin-bottom: 10px;
            }
            
            .full-width-section {
                grid-column: 1 / -1;
            }
        }

        /* Two-column layout for medium screens */
        @media (min-width: 768px) and (max-width: 991px) {
            .three-column-layout {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .three-column-layout .form-group {
                margin-bottom: 10px;
            }
            
            .full-width-section {
                grid-column: 1 / -1;
            }
        }

        /* Responsive adjustments */
        @media (max-width: 767px) {
            .registration-container {
                margin: 10px auto;
                border-radius: 10px;
            }
            
            .registration-header {
                padding: 15px;
            }
            
            .registration-header h1 {
                font-size: 1.5rem;
            }
            
            .registration-body {
                padding: 15px;
            }
            
            .section-title {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 576px) {
            .registration-header h1 {
                font-size: 1.3rem;
            }
            
            .registration-header p {
                font-size: 0.9rem;
            }
        }
</style>
@endsection

@section('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "Vendor Registration - Bidding Team",
    "description": "Create your vendor account to access thousands of tender opportunities",
    "publisher": {
        "@type": "Organization",
        "name": "Bidding Team"
    }
}
</script>
@endsection

@section('content')
  <div class="container my-4">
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
                        
                        <div class="three-column-layout">
                            <div class="form-group">
                                <label for="fname" class="form-label required-field">First Name</label>
                                <input type="text" class="form-control" id="fname" name="fname" value="{{ old('fname') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="lname" class="form-label required-field">Last Name</label>
                                <input type="text" class="form-control" id="lname" name="lname" value="{{ old('lname') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email" class="form-label required-field">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone" class="form-label required-field">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" required>
                            </div>
                            
                            <div class="form-group">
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
                            
                            <div class="form-group">
                                <label for="dob" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="dob" name="dob" value="{{ old('dob') }}">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Company Information Section -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-building"></i> Company Information</h3>
                        
                        <div class="three-column-layout">
                            <div class="form-group">
                                <label for="company_name" class="form-label required-field">Company Name</label>
                                <input type="text" class="form-control" id="company_name" name="company_name" value="{{ old('company_name') }}" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="company_reg_no" class="form-label">Company Registration Number</label>
                                <input type="text" class="form-control" id="company_reg_no" name="company_reg_no" value="{{ old('company_reg_no') }}">
                            </div>
                            
                            <div class="form-group">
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
                            
                            <div class="form-group">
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
                            
                            <div class="form-group full-width-section">
                                <label for="company_address" class="form-label required-field">Company Address</label>
                                <textarea class="form-control" id="company_address" name="company_address" rows="2" required>{{ old('company_address') }}</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Business Information Section -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-briefcase"></i> Business Information</h3>
                        
                        <div class="three-column-layout">
                            <div class="form-group">
                                <label for="gst" class="form-label">GST Number (Optional)</label>
                                <input type="text" class="form-control" id="gst" name="gst">
                            </div>
                            
                            <div class="form-group">
                                <label for="department" class="form-label">Department</label>
                                <input type="text" class="form-control" id="department" name="department">
                            </div>
                            
                            <div class="form-group">
                                <label for="state" class="form-label required-field">State</label>
                                <select class="form-select" id="state" name="state" required>
                                    <option value="">Select State</option>
                                    <option value="Jharkhand">Jharkhand</option>
                                    <option value="Bihar">Bihar</option>
                                    <option value="West Bengal">West Bengal</option>
                                    <option value="Delhi">Delhi</option>
                                    <option value="Maharashtra">Maharashtra</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="district" class="form-label required-field">District</label>
                                <select class="form-select" id="district" name="district" required>
                                    <option value="">Select District</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="work_segment" class="form-label required-field">Work Segment</label>
                                <select class="form-select" id="work_segment" name="work_segment[]" multiple required>
                                    <option value="IT Infrastructure">IT Infrastructure</option>
                                    <option value="Civil Works">Civil Works</option>
                                    <option value="Electrical">Electrical</option>
                                    <option value="Mechanical">Mechanical</option>
                                    <option value="Consultancy">Consultancy</option>
                                </select>
                                <div class="form-note">Hold Ctrl (Windows) or Cmd (Mac) to select multiple</div>
                            </div>
                            
                            <div class="form-group">
                                <label for="nature_of_work" class="form-label">Nature of Work</label>
                                <input type="text" class="form-control" id="nature_of_work" name="nature_of_work">
                            </div>
                            
                            <div class="form-group">
                                <label for="service" class="form-label">Services</label>
                                <select class="form-select" id="service" name="service[]" multiple>
                                    <option value="Software Development">Software Development</option>
                                    <option value="Networking">Networking</option>
                                    <option value="Cloud Services">Cloud Services</option>
                                    <option value="AMC">AMC</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="product" class="form-label">Products</label>
                                <select class="form-select" id="product" name="product[]" multiple>
                                    <option value="Laptops">Laptops</option>
                                    <option value="Servers">Servers</option>
                                    <option value="Networking Devices">Networking Devices</option>
                                    <option value="Security Solutions">Security Solutions</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="sale_type" class="form-label">Sale Type</label>
                                <select class="form-select" id="sale_type" name="sale_type">
                                    <option value="">Select</option>
                                    <option value="Retail">Retail</option>
                                    <option value="Wholesale">Wholesale</option>
                                    <option value="Online">Online</option>
                                    <option value="Government Tenders">Government Tenders</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Account Security Section -->
                    <div class="form-section">
                        <h3 class="section-title"><i class="fas fa-lock"></i> Account Security</h3>
                        
                        <div class="three-column-layout">
                            <div class="form-group">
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
                            
                            <div class="form-group">
                                <label for="password_confirmation" class="form-label required-field">Confirm Password</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                <div id="passwordMatch" class="form-note"></div>
                            </div>
                        </div>
                    </div>
                    
                       
                 <!-- Document Upload Section -->
<div class="form-section">
    <h3 class="section-title"><i class="fas fa-file-upload"></i> Document Upload</h3>
    
    <div class="three-column-layout">
        <div class="form-group">
            <label class="form-label">Company Registration Certificate</label>
            <div class="file-upload-container">
                <div class="file-upload">
                    <div class="file-upload-btn">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div>Click to upload file</div>
                        <div class="file-name" id="regCertName">No file chosen</div>
                        <input type="file" class="file-upload-input" id="reg_cert" name="reg_cert" accept=".pdf,.jpg,.jpeg,.png" onchange="readURL(this, 'regCertPreview', 'regCertPdfPreview', 'regCertName');">
                    </div>
                </div>
                <img class="image-preview" id="regCertPreview" alt="Registration Certificate Preview">
                <div class="pdf-preview" id="regCertPdfPreview">
                    <i class="fas fa-file-pdf"></i>
                    <span>PDF Document</span>
                </div>
                <button type="button" class="remove-preview" onclick="removeFile('reg_cert', 'regCertPreview', 'regCertPdfPreview', 'regCertName')">×</button>
            </div>
            <div class="form-note">Accepted formats: PDF, JPG, PNG (Max: 5MB)</div>
        </div>
        
        <div class="form-group">
            <label class="form-label">PAN Card</label>
            <div class="file-upload-container">
                <div class="file-upload">
                    <div class="file-upload-btn">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div>Click to upload file</div>
                        <div class="file-name" id="panCardName">No file chosen</div>
                        <input type="file" class="file-upload-input" id="pan_card" name="pan_card" accept=".pdf,.jpg,.jpeg,.png" onchange="readURL(this, 'panCardPreview', 'panCardPdfPreview', 'panCardName');">
                    </div>
                </div>
                <img class="image-preview" id="panCardPreview" alt="PAN Card Preview">
                <div class="pdf-preview" id="panCardPdfPreview">
                    <i class="fas fa-file-pdf"></i>
                    <span>PDF Document</span>
                </div>
                <button type="button" class="remove-preview" onclick="removeFile('pan_card', 'panCardPreview', 'panCardPdfPreview', 'panCardName')">×</button>
            </div>
            <div class="form-note">Accepted formats: PDF, JPG, PNG (Max: 5MB)</div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Profile Picture</label>
            <div class="file-upload-container">
                <div class="file-upload">
                    <div class="file-upload-btn">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div>Click to upload profile picture</div>
                        <div class="file-name" id="profilePicName">No file chosen</div>
                        <input type="file" class="file-upload-input" id="profile_pic" name="profile_pic" accept=".jpg,.jpeg,.png" onchange="readURL(this, 'profilePicPreview', null, 'profilePicName');">
                    </div>
                </div>
                <img class="image-preview" id="profilePicPreview" alt="Profile Picture Preview">
                <button type="button" class="remove-preview" onclick="removeFile('profile_pic', 'profilePicPreview', null, 'profilePicName')">×</button>
            </div>
            <div class="form-note">Accepted formats: JPG, PNG (Max: 2MB)</div>
        </div>
    </div>
</div>
                    
                    <!-- Terms and Conditions -->
                    <div class="mb-3">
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
@endsection
@section('scripts')
<script>
    // Page-specific JavaScript for registration form
    document.addEventListener('DOMContentLoaded', function() {
        // Registration form specific functionality
        console.log('Registration page loaded');
        
        // Additional page-specific JS can be added here
    });

    // Global JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Password strength indicator (if exists on page)
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('passwordStrengthBar');
            if (!strengthBar) return;
            
            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /[0-9]/.test(password),
                special: /[^A-Za-z0-9]/.test(password)
            };
            
            // Update requirement indicators
            const lengthReq = document.getElementById('lengthReq');
            const uppercaseReq = document.getElementById('uppercaseReq');
            const lowercaseReq = document.getElementById('lowercaseReq');
            const numberReq = document.getElementById('numberReq');
            const specialReq = document.getElementById('specialReq');
            
            if (lengthReq) lengthReq.className = requirements.length ? 'valid' : 'invalid';
            if (uppercaseReq) uppercaseReq.className = requirements.uppercase ? 'valid' : 'invalid';
            if (lowercaseReq) lowercaseReq.className = requirements.lowercase ? 'valid' : 'invalid';
            if (numberReq) numberReq.className = requirements.number ? 'valid' : 'invalid';
            if (specialReq) specialReq.className = requirements.special ? 'valid' : 'invalid';
            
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
    }
    
    // Password confirmation check (if exists on page)
    const passwordConfirmationInput = document.getElementById('password_confirmation');
    if (passwordConfirmationInput) {
        passwordConfirmationInput.addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            const matchIndicator = document.getElementById('passwordMatch');
            if (!matchIndicator) return;
            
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
    }

    // Form validation for registration form
    const registrationForm = document.getElementById('registrationForm');
    if (registrationForm) {
        registrationForm.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match. Please check and try again.');
                return false;
            }
            
            const termsCheckbox = document.getElementById('terms');
            if (termsCheckbox && !termsCheckbox.checked) {
                e.preventDefault();
                alert('You must agree to the Terms and Conditions to register.');
                return false;
            }
            
            return true;
        });
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add loading state to buttons
    document.querySelectorAll('button[type="submit"]').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            if (form && form.checkValidity()) {
                this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
                this.disabled = true;
            }
        });
    });
}); // This closes the DOMContentLoaded event listener

// Simple image preview function
function readURL(input, previewId, pdfPreviewId, fileNameId) {
    const fileNameElement = document.getElementById(fileNameId);
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        fileNameElement.textContent = file.name;
        
        // Show the remove button
        const removeBtn = input.closest('.file-upload-container').querySelector('.remove-preview');
        if (removeBtn) removeBtn.style.display = 'flex';
        
        // Check if file is an image
        if (file.type.match('image.*')) {
            const reader = new FileReader();
            const previewElement = document.getElementById(previewId);
            
            reader.onload = function(e) {
                previewElement.src = e.target.result;
                previewElement.style.display = 'block';
                
                // Hide PDF preview if it exists
                if (pdfPreviewId) {
                    document.getElementById(pdfPreviewId).style.display = 'none';
                }
            };
            reader.readAsDataURL(input.files[0]);
        } 
        // Check if file is a PDF
        else if (file.type === 'application/pdf' && pdfPreviewId) {
            // Show PDF preview and hide image preview
            document.getElementById(pdfPreviewId).style.display = 'flex';
            document.getElementById(previewId).style.display = 'none';
        }
    } else {
        fileNameElement.textContent = 'No file chosen';
        document.getElementById(previewId).style.display = 'none';
        
        if (pdfPreviewId) {
            document.getElementById(pdfPreviewId).style.display = 'none';
        }
    }
}

// Remove file function
function removeFile(inputId, previewId, pdfPreviewId, fileNameId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    const fileName = document.getElementById(fileNameId);
    const removeBtn = input.closest('.file-upload-container').querySelector('.remove-preview');
    
    input.value = '';
    fileName.textContent = 'No file chosen';
    preview.style.display = 'none';
    
    if (pdfPreviewId) {
        document.getElementById(pdfPreviewId).style.display = 'none';
    }
    
    // Hide the remove button
    if (removeBtn) removeBtn.style.display = 'none';
}

// Performance optimization: Lazy load images
document.addEventListener('DOMContentLoaded', function() {
    const lazyImages = [].slice.call(document.querySelectorAll('img.lazy'));
    
    if ('IntersectionObserver' in window) {
        // IntersectionObserver code would go here
    }
}); // This closes the DOMContentLoaded event listener for lazy loading
</script>
@endsection