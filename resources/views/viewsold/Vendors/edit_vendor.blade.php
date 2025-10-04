@extends('layouts.master')

@section('title', 'Edit Factory')

@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">


<style>
    .form {
        text-transform: uppercase;
        /* For display purposes */
    }
</style>
@endsection

@section('main-content')

<div class="main-container container-fluid">

    <div id="responseMessage" class="alert d-none" role="alert"></div>

    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Edit Factory</h3>
                </div>

                <!-- Edit Factory Form -->
                <div class="card-body">
                    <form action="{{ route('edit_factoryputnew', $factory->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">


                            <div class="form-group col-md-4">
                                <label for="vendor_name">Vendor Name</label>
                                <input type="text" name="vendor_name" value="{{ $factory->vendor_name }}" class="form-control toUpperCase" id="vendor_name" placeholder="Vendor Name" required>
                            </div>


                            <div class="form-group col-md-4">
                                <label for="Email">Email</label>
                                <input type="text" name="Email" value="{{ $factory->Email }}" class="form-control toUpperCase" id="Email" placeholder="Email">
                            </div>

                            <div class="form-group col-md-4">
                                <label for="Phone">Phone</label>
                                <input type="text" name="Phone" value="{{ $factory->Phone }}" class="form-control" id="Phone" placeholder="Phone">
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="gst_number">GST Number</label>
                                <input type="text" class="form-control toUpperCase" value="{{ $factory->gst_number }}" id="gst_number" name="gst_number" required>
                            </div>

                            <div class="form-group col">
                                                                    <label for="State">State</label> <span class="text-danger"></span>
                                                                    <select id="State" name="state" class="form-control " required>
                                                                        <option selected>{{$factory->state}}</option>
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
                                                                        <option selected>{{$factory->district}}</option>
                                                                    </select>
                                                                    @if($errors->has('District_Name'))
                                                                    <div class="text-danger">
                                                                        {{$errors->first('District_Name')}}
                                                                    </div>
                                                                    @endif
                                                                </div>


                        </div>

                        <div class="form-group">
                            <label for="Address">Address</label>
                            <textarea name="Address" class="form-control toUpperCase" id="Address" rows="3" placeholder="Address">{{ $factory->Address }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="Categories_id">Category</label>
                            <div class="checkbox-container">
                                @php
                                $selectedCategories = explode(',', $factory->Categories_id);
                                @endphp
                                @foreach($category as $categories)
                                <label class="checkbox-item" for="category{{ $categories['category'] }}">
                                    <input type="checkbox" name="Categories_id[]" id="category{{ $categories['category'] }}" value="{{ $categories['id'] }}" {{ in_array($categories['id'], $selectedCategories) ? 'checked' : '' }} onchange="printSelectedValue(this)">
                                    {{ $categories['Categories_name'] }}
                                </label>
                                @endforeach
                            </div>
                            <p id="selectedValue"></p>
                        </div>

                        <script>
                            function printSelectedValue(checkbox) {
                                var selectedValue = checkbox.value;
                                var selectedOption = checkbox.checked ? "selected" : "deselected";
                                var categoryName = checkbox.nextSibling.nodeValue.trim();
                                document.getElementById("selectedValue").innerText = "Selected category: " + categoryName + " (ID: " + selectedValue + ", " + selectedOption + ")";

                                var selectedIDs = document.querySelectorAll('input[name="Categories_id[]"]:checked');
                                var selectedIDsArray = Array.from(selectedIDs).map(function(checkbox) {
                                    return checkbox.value;
                                });
                                document.getElementById("Categories_id").value = selectedIDsArray.join(", ");
                            }
                        </script>

                        <button type="submit" class="btn btn-primary">Update Factory</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('bottom-js')
<script src="{{ asset('js/sweetalert2.min.js') }}"></script>
<!-- Additional JavaScript code here -->
<script>
    $(document).ready(function() {
        // Apply the uppercase transformation to all inputs with class 'uppercase-input'
        $('.toUpperCase').on('input', function() {
            this.value = this.value.toUpperCase();
        });
    });
</script>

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
@endsection