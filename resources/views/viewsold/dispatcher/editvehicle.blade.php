@extends('layouts.master')

@section('title')
@endsection
@section('page-css')

<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<style>
    .form {
        text-transform: uppercase;
        /* For display purposes */
    }
    h4 {
    font-size: 14px; /* Change the size as needed */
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
                        <h2><strong>Edit Dispatch</strong></h2>
                    </div>

                    <!-- Edit Company Form -->
                    <div class="card-body">
                        <form action="{{ route('edit_dispatch', $Book_Stock->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="container mt-5">
                                        <div class="row mb-3">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <h4><strong>Invoice Number</strong></h4>
                                                    <span class="form-control" id="sub_categoryName">{{ $Book_Stock->invoice_number }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <h4><strong>Invoice Date</strong></h4>
                                                    <span class="form-control" id="sub_categoryName">{{ $Book_Stock->created_at }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <h4><strong>Total Weight</strong></h4>
                                                    <span class="form-control" id="sub_categoryName">{{ $Book_Stock->total_ton_Input }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <h4><strong>Source</strong></h4>
                                                    <span class="form-control toUpperCase" id="sub_categoryName">{{ $Vendor->vendor_name }}</span>
                                                </div>
                                            </div>
                                        </div>
                                       
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Destination</strong></h4>
                                                    <span class="form-control toUpperCase" id="sub_categoryName">
                                                        {{ $Book_Stock->customer_name }}
                                                        {{ $Book_Stock->Phone }}
                                                        {{ $Book_Stock->Address }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Transpoter_name</strong></h4>
                                                    <input type="text" name="Transpoter_name" value="" class="form-control toUpperCase" id="Transpoter_name" placeholder="Transpoter Name" required>
                                                </div>
                                            </div>
                                            </div>
                                            <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Transpoter Phone Number</strong></h4>
                                                    <input type="text" name="Transpoter_Phone" value="" class="form-control uppercase" id="Transpoter_Phone" placeholder="Transpoter Phone Number" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Vehicle No.</strong></h4>
                                                    <input type="text" name="vehicle_no" value="" class="form-control toUpperCase" id="sub_categoryName" placeholder="Vehicle No." required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                        <div class="col-md-3">
                                                <div class="form-group">
                                                    <h4><strong>Driver Phone Number</strong></h4>
                                                    <input type="text" name="Driver_Phone" value="" class="form-control uppercase" id="Driver_Phone" placeholder="Driver Phone Number" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <h4><strong>Despatched Date</strong></h4>
                                                    <input type="date" name="despatched_date" value="{{ $Book_Stock->despatched_date }}" class="form-control" id="sub_categoryName" required> 
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Driver Information With Remarks</strong></h4>
                                                    <textarea name="driver_info" class="form-control toUpperCase" id="sub_categoryName" rows="2" placeholder="Enter any additional notes here..."></textarea required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>
                                        </div>
                                    </div>
                        
                            <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
                            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
                            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
                        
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
