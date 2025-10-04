@extends('layouts.master')

@section('title')
@endsection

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
                        <h3 class="card-title mb-0">Edit Product</h3>
                    </div>

                    <!-- Edit Company Form -->
                    <div class="card-body">
                        <form action="{{ route('edit_productput', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                            <div class="form-group">
                                <label for="category_name">Factory Name</label>
                                <select name="vendor_id" class="form-control" id="vendor_id">
                                            <option value="">Select Factory</option>
                                            @foreach($factory as $factories)
                                                <option value="{{ $factories->id }}" {{ $factories->id == $product->vendor_id ? 'selected' : '' }}>
                                                    {{ $factories->id }} - {{ $factories->vendor_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="category_id">Category Name</label>
                                        <select name="Categories_id" class="form-control" id="category_id">
                                            <option value="">Select Category</option>
                                            @foreach($category as $categories)
                                                <option value="{{ $categories->id }}" {{ $categories->id == $product->Categories_id ? 'selected' : '' }}>
                                                    {{ $categories->id }} - {{ $categories->Categories_name }}
                                                </option>
                                            @endforeach
                                        </select>
                            </div>
                         
                        </div>
                            <div class="row">
                            <div class="form-group">
                              <label for="sub_categoryName">Product Name</label>
                              <input type="text" name="Product_name" value="{{ $product->Product_name }}" class="form-control toUpperCase" id="sub_categoryName" placeholder="Company Name">
                          </div>
                          <div class="form-group">
                            <label for="sub_categoryName">Thikness</label>
                            <input type="text" name="Product_Thickness" value="{{ $product->Product_Thickness }}" class="form-control toUpperCase" id="sub_categoryName" placeholder="Company Name">
                        </div>
                        <div class="form-group">
                            <label for="sub_categoryName">Weight</label>
                            <input type="text" name="Product_weight" value="{{ $product->Product_weight }}" class="form-control toUpperCase" id="sub_categoryName" placeholder="Company Name">
                        </div>
                        <div class="form-group">
                            <label for="sub_categoryName">Diffrence</label>
                            <input type="text" name="Diffrence" value="{{ $product->Diffrence }}" class="form-control toUpperCase" id="sub_categoryName" placeholder="Company Name">
                        </div>
                        </div>
                            <button type="submit" class="btn btn-primary">Update </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('bottom-js')
<script>
$(document).ready(function() {
            // Apply the uppercase transformation to all inputs with class 'uppercase-input'
            $('.toUpperCase').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
        </script>
@endsection
