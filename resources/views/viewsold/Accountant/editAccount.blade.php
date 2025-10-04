@extends('layouts.master')

@section('title')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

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
                    <form action="{{ route('edit_Account_post', $Book_Stock->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="container mt-5">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <h4><strong>SS Number</strong></h4>
                                        <span class="form-control" id="sub_categoryName">{{ $sauda_sale->Order_number }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <h4><strong>SS Date</strong></h4>
                                        <span class="form-control" id="sub_categoryName">{{ $sauda_sale->booking_Stock_date }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <h4><strong>Total SS Weight</strong></h4>
                                        <span class="form-control" id="sub_categoryName">{{ $sauda_sale->total_mt_sell}}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <h4> <strong for="payment_term1">Payment Term</strong> <span class="text-danger"></span></h4>
                                        <select id="payment_term1" name="payment_term" class="form-control custom-select" required>
                                            <option>Select Payment Term</option>
                                            <option value="Advance Before Trucking" {{ $sauda_sale->payment_term === "Advance Before Trucking" ? 'selected' : '' }}>Advance Before Trucking</option>
                                            <option value="Against Plant Kata" {{ $sauda_sale->payment_term === "Against Plant Kata" ? 'selected' : '' }}>Against Plant Kata</option>
                                            <option value="Within 7 To 10 Day's" {{ $sauda_sale->payment_term === "Within 7 To 10 Day's" ? 'selected' : '' }}>Within 7 To 10 Day's</option>
                                            <option value="Within 10 To 15 Day's" {{ $sauda_sale->payment_term === "Within 10 To 15 Day's" ? 'selected' : '' }}>Within 10 To 15 Day's</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <h4> <strong for="Account_status" style="color: red;">Account Approval</strong> <span class="text-danger"></span></h4>
                                        <select id="Account_status" name="Account_status" class="form-control custom-select" required>
                                            <option>Select Approval Type</option>
                                            <option value="Approve" {{ $sauda_sale->Account_status === "Approve" ? 'selected' : '' }}>Approve</option>
                                            <option value="Hold" {{ $sauda_sale->Account_status === "Hold" ? 'selected' : '' }}>Hold</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <h4><strong>Total SL Weight</strong></h4>
                                        <span class="form-control" id="sub_categoryName">
                                            @php
                                            $deliveredQuantity = App\Models\Book_StockItem::where('invoice_number', $Book_Stock->invoice_number)->sum('total_ton_Input');
                                            echo $deliveredQuantity;
                                            @endphp
                                        </span>
                                    </div>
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
@endsection