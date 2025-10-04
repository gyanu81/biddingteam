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
                        <h3 class="card-title mb-0">Edit Category</h3>
                    </div>

                    <!-- Edit Company Form -->
                    <div class="card-body">
                        <form action="{{ route('edit_categoryput', $category->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label for="Categories_name">Category Name</label>
                                <input type="text" name="Categories_name" value="{{ $category->Categories_name }}" class="form-control toUpperCase" id="sub_categoryName" placeholder="Category Name">
                            </div>

                        
                            
                           
                            <button type="submit" class="btn btn-primary">Update Sub Category</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('bottom-js')
    <!-- Your additional JavaScript code here -->
    <script>
$(document).ready(function() {
            // Apply the uppercase transformation to all inputs with class 'uppercase-input'
            $('.toUpperCase').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
        </script>
@endsection
