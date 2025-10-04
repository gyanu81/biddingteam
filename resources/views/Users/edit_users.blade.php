@extends('layouts.master')

@section('title')
Edit User
@endsection

@section('page-css')
<style>
    .error-message {
        color: red;
        font-size: 14px;
        margin-top: 5px;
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
    #blah {
        max-width: 180px;
        max-height: 180px;
        margin-top: 10px;
    }
</style>
@endsection

@section('main-content')
<div class="main-container container-fluid">
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Edit User</h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page"><a class="text-primary" href="{{route('users')}}">Users</a></li>
            </ol>
        </div>
    </div>
    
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
                                            <form id="edit_user_form" action="{{route('edit_users_post')}}" method="post" enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="id" value="{{$users->id}}">
                                                
                                                <div class="card">
                                                    <div class="card-body">
                                                        <!-- First and Last Name -->
                                                        <div class="form-row">
                                                            <div class="form-group col">
                                                                <label for="fname">First Name <span class="text-danger">*</span></label>
                                                                <input type="text" id="fname" name="fname" class="form-control" 
                                                                       value="{{ old('fname', $users->fname) }}" required>
                                                                @error('fname')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col">
                                                                <label for="lname">Last Name <span class="text-danger">*</span></label>
                                                                <input type="text" id="lname" name="lname" class="form-control" 
                                                                       value="{{ old('lname', $users->lname) }}" required>
                                                                @error('lname')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <!-- Email and Phone -->
                                                        <div class="form-row">
                                                            <div class="form-group col">
                                                                <label for="email">Email <span class="text-danger">*</span></label>
                                                                <input type="email" id="email" name="email" class="form-control" 
                                                                       value="{{ old('email', $users->email) }}" required>
                                                                @error('email')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col">
                                                                <label for="phone">Phone <span class="text-danger">*</span></label>
                                                                <input type="text" id="phone" name="phone" class="form-control" 
                                                                       value="{{ old('phone', $users->phone) }}" required>
                                                                @error('phone')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <!-- Department, State and District -->
                                                        <div class="form-row">
                                                            <div class="form-group col">
                                                                <label for="department">Department <span class="text-danger">*</span></label>
                                                                <select id="department" name="department" class="form-control" required>
                                                                    <option value="">Select Department</option>
                                                                    @foreach($department as $list)
                                                                        <option value="{{$list->name}}" {{ old('department', $users->department) == $list->name ? 'selected' : '' }}>
                                                                            {{$list->name}}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                @error('department')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="form-row">
                                                            <div class="form-group col">
                                                                <label for="State">State <span class="text-danger">*</span></label>
                                                                <select id="State" name="state" class="form-control" required>
                                                                    <option value="">Select State</option>
                                                                    @foreach($State_Name as $list)
                                                                        <option value="{{$list->State_Name}}" {{ old('state', $users->state) == $list->State_Name ? 'selected' : '' }}>
                                                                            {{$list->State_Name}}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                @error('state')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>

                                                            <div class="form-group col">
                                                                <label for="District_Name">District <span class="text-danger">*</span></label>
                                                                <select id="District_Name" name="district" class="form-control" required>
                                                                    <option value="{{ $users->district }}" selected>{{ $users->district }}</option>
                                                                </select>
                                                                @error('district')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <!-- Username and Password -->
                                                        <div class="form-row">
                                                            <div class="form-group col">
                                                                <label for="username">Username</label>
                                                                <input type="text" id="username" name="username" class="form-control" 
                                                                       value="{{ old('username', $users->username) }}">
                                                                @error('username')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col">
                                                                <label for="password">Password</label>
                                                                <a class="text-danger small" style="cursor: pointer" 
                                                                   onclick="$('#pass').remove(); $('#resetpass').removeClass('d-none');$('#resetpass').attr('required','true');$(this).remove();">
                                                                    Reset
                                                                </a>
                                                                <input type="password" disabled name="password" class="form-control" id="pass">
                                                                <input type="password" name="password" class="form-control d-none" id="resetpass"
                                                                       pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[@#$%^&+=!]).{8,}"
                                                                       title="Password must be at least 8 characters and include uppercase, lowercase, number, and special character">
                                                                <div class="error-message" id="password_error">
                                                                    Password must include letters, numbers, and one of these special characters: @, #, $, &.
                                                                </div>
                                                                @error('password')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <!-- Confirm Password -->
                                                        <div class="form-row">
                                                            <div class="form-group col">
                                                                <label for="confirm_password">Confirm Password</label>
                                                                <input type="password" id="confirm_password" name="confirm_password" class="form-control">
                                                                <div class="error-message" id="confirm_password_error">
                                                                    Passwords do not match.
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <button type="button" class="generate-password-btn" onclick="generateStrongPassword()">Generate Strong Password</button>
                                                        <input type="text" id="generated_password" class="form-control" readonly style="margin-top: 10px;">
                                                        <button type="button" class="copy-password-btn" onclick="copyGeneratedPassword()">Copy Password</button>

                                                        <!-- Role and Status -->
                                                        <div class="form-row">
                                                            <div class="form-group col">
                                                                <label for="role_id">Role <span class="text-danger">*</span></label>
                                                                <select id="role_id" name="role" class="form-control" required>
                                                                    @foreach($roles as $role)
                                                                        <option value="{{$role->id}}" {{ old('role', $users->role) == $role->id ? 'selected' : '' }}>
                                                                            {{$role->name}}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                @error('role')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group col">
                                                                <label for="status">Status <span class="text-danger">*</span></label>
                                                                <select id="status" name="status" class="form-control" required>
                                                                    <option value="Active" {{ old('status', $users->status) == 'Active' ? 'selected' : '' }}>Active</option>
                                                                    <option value="Inactive" {{ old('status', $users->status) == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                                                                </select>
                                                                @error('status')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <!-- Image Upload -->
                                                        <div class="form-row">
                                                            <div class="form-group col">
                                                                <label for="image">Profile Image</label>
                                                                <input type="file" id="image" name="image" class="form-control-file" onchange="readURL(this);" 
                                                                       accept="image/jpeg, image/jpg, image/png">
                                                                @error('image')
                                                                    <div class="text-danger">{{ $message }}</div>
                                                                @enderror
                                                                <div class="mt-2">
                                                                    <img id="blah" src="{{ asset('upload/product/'.$users->image) }}" alt="your image" 
                                                                         onerror="this.onerror=null;this.src='data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'180\' height=\'180\' viewBox=\'0 0 180 180\'%3E%3Crect fill=\'%23ddd\' width=\'180\' height=\'180\'%3E%3C/svg%3E'" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Address -->
                                                        <div class="form-group">
                                                            <label for="address">Address</label>
                                                            <textarea id="address" name="address" class="form-control">{{ old('address', $users->address) }}</textarea>
                                                            @error('address')
                                                                <div class="text-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <!-- Submit Button -->
                                                    <div class="card-footer">
                                                        <button class="btn btn-primary" type="submit">Update User</button>
                                                        <a href="{{ route('users') }}" class="btn btn-secondary">Cancel</a>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('bottom-js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/additional-methods.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize form validation
        $("#edit_user_form").validate({
            rules: {
                fname: {
                    required: true,
                    minlength: 2,
                    maxlength: 255
                },
                lname: {
                    required: true,
                    minlength: 2,
                    maxlength: 255
                },
                email: {
                    required: true,
                    email: true,
                    maxlength: 255
                },
                phone: {
                    required: true,
                    digits: true,
                    minlength: 10,
                    maxlength: 10
                },
                password: {
                    minlength: 8,
                    pattern: /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@#$%^&+=!]).{8,}$/,
                    equalTo: "#confirm_password"
                },
                confirm_password: {
                    minlength: 8,
                    equalTo: "#resetpass"
                },
                department: {
                    required: true
                },
                state: {
                    required: true
                },
                district: {
                    required: true
                },
                role: {
                    required: true
                },
                status: {
                    required: true
                },
                image: {
                    accept: "image/jpeg, image/jpg, image/png",
                    filesize: 2048 // 2MB
                }
            },
            messages: {
                fname: {
                    required: "Please enter first name",
                    minlength: "First name must be at least 2 characters long"
                },
                lname: {
                    required: "Please enter last name",
                    minlength: "Last name must be at least 2 characters long"
                },
                email: {
                    required: "Please enter email address",
                    email: "Please enter a valid email address"
                },
                phone: {
                    required: "Please enter phone number",
                    digits: "Please enter only digits",
                    minlength: "Phone number must be 10 digits",
                    maxlength: "Phone number must be 10 digits"
                },
                password: {
                    minlength: "Password must be at least 8 characters",
                    pattern: "Password must include letters, numbers and special characters (@#$%^&+=!)",
                    equalTo: "Passwords must match"
                },
                confirm_password: {
                    minlength: "Password must be at least 8 characters",
                    equalTo: "Passwords must match"
                },
                image: {
                    accept: "Only JPEG, JPG and PNG images are allowed",
                    filesize: "Maximum file size allowed is 2MB"
                }
            },
            errorElement: 'div',
            errorPlacement: function(error, element) {
                error.addClass('text-danger');
                error.insertAfter(element);
            }
        });

        // Restrict input to letters only for name fields
        $("#fname, #lname").on("input", function() {
            this.value = this.value.replace(/[^A-Za-z\s]/g, "");
        });

        // Restrict phone input to numbers only
        $("#phone").on("input", function() {
            this.value = this.value.replace(/\D/g, "");
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10);
            }
        });

        // Password validation
        $('#resetpass').on('input', function() {
            const password = $(this).val();
            const confirmPassword = $('#confirm_password').val();
            const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@#$%^&+=!]).{8,}$/;

            if (password && !passwordRegex.test(password)) {
                $('#password_error').show();
            } else {
                $('#password_error').hide();
            }

            if (confirmPassword && password !== confirmPassword) {
                $('#confirm_password_error').show();
            } else {
                $('#confirm_password_error').hide();
            }
        });

        // Confirm password validation
        $('#confirm_password').on('input', function() {
            const password = $('#resetpass').val();
            const confirmPassword = $(this).val();

            if (confirmPassword && password !== confirmPassword) {
                $('#confirm_password_error').show();
            } else {
                $('#confirm_password_error').hide();
            }
        });

        // Load districts when state changes
        $('#State').change(function() {
            let stateName = $(this).val();
            $('#District_Name').html('<option value="">Loading...</option>');

            $.ajax({
                url: "{{ route('getAll_District') }}",
                type: 'POST',
                data: {
                    d_name: stateName,
                    _token: '{{ csrf_token() }}'
                },
                success: function(result) {
                    $('#District_Name').html(result);
                    // Select the user's current district if it exists in the new list
                    @if($users->district)
                        $('#District_Name').val("{{ $users->district }}");
                    @endif
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    $('#District_Name').html('<option value="">Error loading districts</option>');
                }
            });
        });

        // Trigger state change on page load if state is set
        @if($users->state)
            $('#State').trigger('change');
        @endif
    });

    // Function to generate a strong password
    function generateStrongPassword() {
        const length = 12;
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

        password = password.split('').sort(() => Math.random() - 0.5).join('');

        // Set the generated password in both fields
        $('#generated_password').val(password);
        $('#resetpass').val(password).removeClass('d-none');
        $('#confirm_password').val(password);
        $('#password_error').hide();
        $('#confirm_password_error').hide();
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

    // Function to preview image before upload
    function readURL(input) {
        if (input.files && input.files[0]) {
            const fileSize = input.files[0].size / 1024 / 1024; // in MB
            if (fileSize > 2) {
                alert('File size exceeds 2MB');
                $(input).val('');
                return;
            }

            const fileType = input.files[0].type;
            if (!fileType.match('image.*')) {
                alert('Only image files are allowed');
                $(input).val('');
                return;
            }

            var reader = new FileReader();
            reader.onload = function(e) {
                $('#blah').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection