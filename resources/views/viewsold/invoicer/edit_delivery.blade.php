@extends('layouts.master')

@section('title')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<style>
    .modal-confirm {
        color: #636363;
        width: 325px;
    }
    .modal-confirm .modal-content {
        padding: 20px;
        border-radius: 5px;
        border: none;
    }
    .modal-confirm .modal-header {
        border-bottom: none;
        position: relative;
    }
    .modal-confirm h4 {
        text-align: center;
        font-size: 26px;
        margin: 30px 0 -15px;
    }
    .modal-confirm .close {
        position: absolute;
        top: -5px;
        right: -5px;
    }
    .modal-confirm .modal-footer {
        border: none;
        text-align: center;
        border-radius: 5px;
        font-size: 13px;
    }
    .modal-confirm .modal-footer a {
        color: #999;
    }
    .modal-confirm .icon-box {
        width: 80px;
        height: 80px;
        margin: 0 auto;
        border-radius: 50%;
        z-index: 9;
        text-align: center;
        border: 3px solid #f15e5e;
    }
    .modal-confirm .icon-box i {
        color: #f15e5e;
        font-size: 46px;
        display: inline-block;
        margin-top: 13px;
    }
    .modal-confirm .btn, .modal-confirm .btn:active {
        color: #fff;
        border-radius: 4px;
        background: #60c7c1;
        text-decoration: none;
        transition: all 0.4s;
        line-height: normal;
        border: none;
    }
    .modal-confirm .btn:hover, .modal-confirm .btn:focus {
        background: #45aba6;
        outline: none;
    }
</style>
@section('main-content')

    <div class="main-container container-fluid">

        <div id="responseMessage" class="alert d-none" role="alert"></div>

        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h2><strong>Edit invoicer</strong></h2>
                    </div>

                    <!-- Edit Company Form -->
                    <div class="card-body">
                        {{-- <form action="{{ route('edit_invoicerput', $Book_Stock->id) }}" method="POST" enctype="multipart/form-data"> --}}
                            <form action="{{ route('edit_invoicerput', $Book_Stock->id) }}" method="POST" enctype="multipart/form-data" id="dispatchForm">
                            @csrf
                            @method('PUT')
                            <div class="container mt-5">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Invoice Number</strong></h4>
                                                    <span class="form-control" id="sub_categoryName">{{ $Book_Stock->invoice_number }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Invoice Date</strong></h4>
                                                    <span class="form-control" id="sub_categoryName">{{ $Book_Stock->created_at }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Total Weight</strong></h4>
                                                    <span class="form-control" id="sub_categoryName">{{ $Book_Stock->total_ton_Input }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Source</strong></h4>
                                                    <span class="form-control" id="sub_categoryName">{{ $Vendor->vendor_name }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Destination</strong></h4>
                                                    <span class="form-control" id="sub_categoryName">{{ $Book_Stock->customer_name }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Vehicle No.</strong></h4>
                                                    <span class="form-control" id="sub_categoryName">{{ $Book_Stock->vehicle_no }}</span>
                                                    {{-- <input type="text" name="vehicle_no" value="" class="form-control" id="sub_categoryName" placeholder="Vehicle No."> --}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Despatched Date</strong></h4>
                                                    <span class="form-control" id="sub_categoryName">{{ $Book_Stock->despatched_date }}</span>
                                                    {{-- <input type="date" name="despatched_date" value="{{ $Book_Stock->despatched_date }}" class="form-control" id="sub_categoryName"> --}}
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">   
                                                    <h4><strong>Driver Information</strong></h4>
                                                    <span class="form-control" id="sub_categoryName">{{ $Book_Stock->driver_info }}</span>
                                                    {{-- <textarea name="driver_info" class="form-control" id="sub_categoryName" rows="2" placeholder="Enter any additional notes here..."></textarea> --}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <h4><strong>Bill Number</strong></h4>
                                                    <input type="text" name="bill_no" value="{{ $Book_Stock->bill_no }}" class="form-control" id="sub_categoryName" placeholder="Enter Company Bill No" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    
                                                    <h4><strong>Party Bill No.</strong></h4>
                                                    <input type="text" name="party_bill" value="{{ $Book_Stock->party_bill }}" class="form-control" id="sub_categoryName" placeholder="Enter Party Bill No" required>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 text-right">
                                                <button type="button" class="btn btn-primary" onclick="showConfirmModal()">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                
                                <!-- Modal HTML -->
                                <div id="confirmModal" class="modal fade">
                                    <div class="modal-dialog modal-confirm">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <div class="icon-box">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                </div>
                                                <h4 class="modal-title">Are you sure?</h4>
                                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <h3>This is your final submit this cant be change again</h3>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                <button type="button" class="btn btn-primary" onclick="submitForm()">Confirm</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
                                <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
                                <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
                                <script>
                                    function showConfirmModal() {
                                        $('#confirmModal').modal('show');
                                    }
                                
                                    function submitForm() {
                                        document.getElementById('dispatchForm').submit();
                                    }
                                </script>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('bottom-js')
@endsection
