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
                        <h2><strong>Final Edit Dispatch</strong></h2>
                    </div>

                    <!-- Edit Company Form -->
                    <div class="card-body">
                        <form action="{{ route('grv_form', $Book_Stock->id) }}" method="POST" enctype="multipart/form-data" id="dispatchForm">
                            @csrf
                            @method('PUT')
                            <div class="container mt-5">
                                <!-- Form content -->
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
                                <!-- More form content -->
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
                                            <span class="form-control" id="sub_categoryName">{{ $Vendor->vendor_name . ", ".  $Vendor->state. ", ".  $Vendor->district }}</span>
                                        </div>
                                    </div>
                                </div>
                                <!-- More form content -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h4><strong>Destination</strong></h4>
                                            <span class="form-control" id="sub_categoryName">{{$Customber->customer_name . ", " . $Customber->state . ", " . $Customber->district}} </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h4><strong>Vehicle No.</strong></h4>
                                            <span class="form-control" id="vehicle_id">{{ $Book_Stock->vehicle_no }} </span>
                                        </div>
                                    </div>
                                </div>
                                <!-- More form content -->
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h4><strong>Despatched Date</strong></h4>
                                            <span class="form-control" id="dispatch_id">{{ $Book_Stock->despatched_date }} </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h4><strong>Driver Information</strong></h4>
                                            <span class="form-control" id="driver_id">{{ $Book_Stock->driver_info }} </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h4><strong>Enter GRV No.</strong></h4>
                                            <input type="text" name="grv_no" value="" class="form-control" id="sub_categoryName"  placeholder="Enter GRV No.">
                                        </div>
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
                                        <p>Do you really want to submit the form? This process cannot be Edit.</p>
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
{{-- <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script> --}}
@endsection
