@extends('layouts.master')
@section('title')
Add User
@endsection
@section('main-content')
<div class="main-container container-fluid">
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Add User</h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                <li class="breadcrumb-item" aria-current="page"><a class="text-primary" href="{{route('users')}}">Users</a></li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">

                <div class="card-body pt-4">
                    <div class="grid-margin">
                        <div class="">
                            <div class="panel panel-primary">
                                <div class="panel-body tabs-menu-body border-0 pt-0">
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="tab5">
                                            <div class="table-responsive">
                                                <form action="{{route('add_users_post')}}" method="post" enctype="multipart/form-data">
                                                    @csrf

                                                    <div class="card">
                                                        <div class="card-body">
                                                            <div class="form-row">
                                                                <div class="form-group col">
                                                                    <label>First Name</label> <span class="text-danger">*</span>
                                                                    <input type="text" name="fname" class="form-control " value="{{old('fname')}}">
                                                                    @if($errors->has('fname'))
                                                                    <div class="text-danger">
                                                                        {{$errors->first('fname')}}
                                                                    </div>
                                                                    @endif
                                                                </div>
                                                                <div class="form-group col">
                                                                    <label>Last Name</label> <span class="text-danger">*</span>
                                                                    <input type="text" name="lname" class="form-control " value="{{old('lname')}}">
                                                                    @if($errors->has('lname'))
                                                                    <div class="text-danger">
                                                                        {{$errors->first('lname')}}
                                                                    </div>
                                                                    @endif
                                                                </div>
                                                            </div>

                                                            <div class="form-row">
                                                                <div class="form-group col">
                                                                    <label>Email</label> <span class="text-danger">*</span>
                                                                    <input type="text" name="email" class="form-control " value="{{old('email')}}">
                                                                    @if($errors->has('email'))
                                                                    <div class="text-danger">
                                                                        {{$errors->first('email')}}
                                                                    </div>
                                                                    @endif
                                                                </div>
                                                                <div class="form-group col">
                                                                    <label>Phone</label> <span class="text-danger">*</span>
                                                                    <input type="text" name="phone" class="form-control " value="{{old('phone')}}">
                                                                    @if($errors->has('phone'))
                                                                    <div class="text-danger">
                                                                        {{$errors->first('phone')}}
                                                                    </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="row ">

                                                                <div class="form-group col">
                                                                    <label for="State">State</label> <span class="text-danger"></span>
                                                                    <select id="State" name="state" class="form-control " required>
                                                                        <option>Select your State</option>
                                                                        @foreach($State_Name as $list)
                                                                        <option value="{{$list->State_Name}}">{{$list->State_Name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @if($errors->has('State'))
                                                                    <div class="text-danger">
                                                                        {{$errors->first('State')}}
                                                                    </div>
                                                                    @endif
                                                                </div>

                                                                <div class="form-group col">
                                                                    <label for="District_Name">District</label> <span class="text-danger"></span>
                                                                    <select id="District_Name" name="district" class="form-control ">
                                                                        <option>Select your District</option>
                                                                    </select>
                                                                    @if($errors->has('District_Name'))
                                                                    <div class="text-danger">
                                                                        {{$errors->first('District_Name')}}
                                                                    </div>
                                                                    @endif
                                                                </div>



                                                            </div>
                                                            <div class="form-row">
                                                                <div class="form-group col">
                                                                    <label>Username</label>
                                                                    <input type="text" name="username" class="form-control " value="{{old('username')}}">
                                                                </div>
                                                                <div class="form-group col">
                                                                    <label>Password</label> <span class="text-danger">*</span>
                                                                    <input type="password" name="password" class="form-control " value="">
                                                                    @if($errors->has('password'))
                                                                    <div class="text-danger">
                                                                        {{$errors->first('password')}}
                                                                    </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="form-row">
                                                                <div class="form-group col">
                                                                    <label for="role_id">Role</label> <span class="text-danger">*</span>
                                                                    <select id="role_id" name="role" class="form-control custom-select" required>
                                                                        <option value="">--Select Role--</option>
                                                                        @foreach($roles as $role)
                                                                        <option value="{{$role->id}}" @if($role->id==old('role')) selected @endif>{{$role->name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @if($errors->has('role'))
                                                                    <div class="text-danger">
                                                                        {{$errors->first('role')}}
                                                                    </div>
                                                                    @endif
                                                                </div>
                                                                <div class="form-group col">
                                                                    <label for="status">Status</label> <span class="text-danger">*</span>
                                                                    <select name="status" class="form-control ">
                                                                        <option value="Active" @if(old('status')=="Active" ) selected @endif>Active</option>
                                                                        <option value="Inactive" @if(old('status')=="Inactive" ) selected @endif>Inactive</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="form-group col">
                                                                <label for="status">Upload your image</label> <span class="text-danger">*</span>

                                                                <input type='file' name="image" onchange="readURL(this);" />
                                                                <img id="blah" src="http://placehold.it/180" alt="your aadhar image" />
                                                            </div>
                                                            @if($errors->has('image'))
                                                            <div class="text-danger">
                                                                {{$errors->first('image')}}
                                                            </div>
                                                            @endif
                                                        </div>
                                                        <div class="card-footer">
                                                            <button class="btn btn-primary" type="submit">Submit</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                @endsection
                                @section('bottom-js')
                                <script>
                                    jQuery(document).ready(function() {
                                        jQuery('#State').change(function() {
                                            let d_name = jQuery(this).val();
                                            jQuery('#Panchayat_Name').html('<option>Select your Panchayat</option>')
                                            jQuery('#Village_Name').html('<option>Select your Village</option>')
                                            jQuery.ajax({
                                                url: "{{route('getAll_District')}}",
                                                type: 'POST',
                                                data: 'd_name=' + d_name + '&_token={{csrf_token()}}',
                                                success: function(result) {
                                                    jQuery('#District_Name').html(result)
                                                }
                                            });
                                        });

                                    });
                                </script>

                                <script>
                                    function readURL(input) {
                                        if (input.files && input.files[0]) {
                                            var reader = new FileReader();

                                            reader.onload = function(e) {
                                                $('#blah')
                                                    .attr('src', e.target.result);
                                            };

                                            reader.readAsDataURL(input.files[0]);
                                        }
                                    }
                                </script>
                                @endsection