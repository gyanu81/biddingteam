@extends('layouts.master')

@section('title', 'Add Product')

@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
<style>
    /* Add your custom styles here */
</style>
<style>
    /* Adjust the position of the search box to the right */
    .dataTables_filter {
        float: right;
    }

    /* Flexbox styles to align items horizontally */
    .dataTables_wrapper .top {
        display: flex;
        justify-content: space-between;
        /* Align items to opposite ends */
        align-items: center;
    }

    /* Adjust the margin between elements */
    .dataTables_filter,
    .dataTables_length {
        margin-left: 10px;
        /* Add some space between the search box and the "Show entries" dropdown */
    }
</style>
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
    <h2 class="bg-gray-300 text-center" scope="col">Add Product</h2>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <!-- Add Company Form -->
            <form id="addCompanyForm" method="POST" action="{{ route('add_product_dashboard_post') }}">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row">

                            <div class="form-group col">
                                <label for="vendor_id">Factory Name</label> <span class="text-danger"></span>
                                <select id="vendor_id" name="vendor_id" class="form-control  custom-select" required>
                                    <option>Select your Factory Name</option>
                                    @foreach($Vendor as $list)
                                    <option value="{{$list->id}}">{{$list->vendor_name}}</option>
                                    @endforeach
                                </select>
                                @if($errors->has('vendor_id'))
                                <div class="text-danger">
                                    {{$errors->first('vendor_id')}}
                                </div>
                                @endif
                            </div>
                            <div class="form-group col">
                                <label for="status">Categories Name</label> <span class="text-danger"></span>
                                <select id="Categories_id" name="Categories_id" class="form-control ">
                                    <option>Select your Categories Name</option>

                                </select>
                                @if($errors->has('Categories_id'))
                                <div class="text-danger">
                                    {{$errors->first('Categories_id')}}
                                </div>
                                @endif
                            </div>
                           


                        </div>
                        <div class="row">

                            <div class="col s12 m6">
                                <!-- Product Name -->
                                <div class="form-group">
                                    <label for="Product_name">Product Name</label>
                                    <input type="text" class="form-control toUpperCase" id="Product_name" name="Product_name" required>

                                </div>
                            </div>

                            <div class="col s12 m6">
                                <!-- Product Weight -->
                                <div class="form-group">
                                    <label for="Product_weight">THICKNESS</label>
                                    <input type="text" class="form-control toUpperCase" id="Product_Thickness" name="Product_Thickness">
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <!-- Product Length -->
                                <div class="form-group">
                                    <label for="Product_length">WEIGHT</label>
                                    <input type="text" class="form-control toUpperCase" id="Product_weight" name="Product_weight">
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <!-- Product Length -->
                                <div class="form-group">
                                    <label for="Diff_length">Diff.</label>
                                    <input type="text" class="form-control toUpperCase" id="Diffrence_id" name="Diffrence">
                                </div>
                            </div>



                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Add Product</button>

                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection

@section('bottom-js')
<script>
    $(document).ready(function() {
        // Initialize DataTables with custom search box position
        $('#data-table').DataTable({
            "dom": '<"top"lfr>t<"bottom"ip>'
        });
    });
</script>

<script src="{{ asset('assets/js/vendor/datatables.min.js') }}"></script>
<!-- Other scripts can be added here if needed -->

<script>
        jQuery(document).ready(function() {
            jQuery('#vendor_id').change(function() {
                let d_name = jQuery(this).val();
                jQuery('#Categories_id').html('<option>Select your Categories</option>')
                jQuery('#sub_category_id').html('<option>Select your sub_category</option>')
                jQuery.ajax({
                    url: "{{route('getCategories')}}",
                    type: 'POST',
                    data: 'd_name=' + d_name + '&_token={{csrf_token()}}',
                    success: function(result) {
                        jQuery('#Categories_id').html(result)
                    }
                });
            });
            jQuery('#Categories_id').change(function() {
                let b_name = jQuery(this).val();
                jQuery.ajax({
                    url: "{{route('getSub_Category')}}",
                    type: 'POST',
                    data: 'b_name=' + b_name + '&_token={{csrf_token()}}',
                    success: function(result) {
                        jQuery('#sub_category_id').html(result)
                    }
                });
            });


        });
    </script>
    <script>
        $(document).ready(function() {
            // Apply the uppercase transformation to all inputs with class 'uppercase-input'
            $('.toUpperCase').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
    </script>

@endsection