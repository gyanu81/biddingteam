@extends('layouts.master')

@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.css') }}">
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.date.css') }}">
@endsection

@section('main-content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="tab-content" id="myTabContent">
                <div class="d-sm-flex mb-5" data-view="print">
                    <span class="m-auto"></span>
                    <button class="btn btn-primary mb-sm-0 mb-3 print-invoice">Print Sauda Purchase</button>

                </div>

                <!---===== Print Area =======-->
                <div id="print-area">
                    <h2 class="bg-gray-300 text-center" scope="col"> Sauda Purchase </h2>

                    <div class="row mb-0">
                        <div class="col-md-12">
                            <table class="table table-hover mb-4">
                                <thead class="bg-gray-300">
                                    <tr>
                                        <th scope="col">PO Number</th>
                                        <th scope="col">PO Date</th>
                                        <th scope="col">Billing Details</th>
                                        <th scope="col">Factory Details</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $orderNumbers->Order_number }}</td>
                                        <td>{{ $orderNumbers->purchase_date }}</td>
                                        <td>
                                            @php
                                            $company = App\Models\Company::where('id', $orderNumbers->company_id ?? '')->first();
                                            if (!empty($company)) {
                                            echo '<span>' . $company->company_name . '</span><br>';
                                            echo '<span>' . $company->Phone . '</span><br>';
                                            echo '<span>' . $company->gst_number . '</span><br>';
                                            echo '<span>' . $company->Address . '</span><br>';
                                            } else {
                                            echo 'No Company Found';
                                            }
                                            @endphp
                                        </td>

                                        <td>
                                            @php
                                            $vendor = App\Models\Vendor::where('id', $orderNumbers->vendor_id ?? '')->first();
                                            if (!empty($vendor)) {
                                            echo '<span>' . $vendor->vendor_name . '</span><br>';
                                            echo '<span>' . $vendor->Phone . '</span><br>';
                                            echo '<span>' . $vendor->gst_number . '</span><br>';
                                            echo '<span>' . $vendor->Address . '</span><br>';
                                            } else {
                                            echo 'No Vendor Found';
                                            }
                                            @endphp
                                        </td>


                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-md-12">
                            <table class="table table-hover mb-4">
                                <thead class="bg-gray-300">
                                    <tr>
                                        <th scope="col">Category</th>


                                        <th scope="col">Basic rate</th>
                                        <th scope="col">Quantity</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($StockItems as $item)
                                    <tr>
                                        <td>
                                            @php
                                            $vendor = App\Models\Categories::where('id', $item->Categories_id ?? '')->first();
                                            if (!empty($vendor)) {
                                            echo '<span>' . $vendor->Categories_name . '</span><br>';

                                            } else {
                                            echo 'No Vendor Found';
                                            }
                                            @endphp
                                        </td>


                                        <td>{{ $item->unit_price }}</td>
                                        <td>{{ $item->qty }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="row">
                                <div class="col s12 m6">
                                    <!-- Contact Name -->
                                    <div class="form-group">
                                        <label for="Categories_name">Remarks</label>
                                        <input type="text" class="form-control" id="Categories_name" value="{{ $orderNumbers->remark }}" readonly>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <!--==== / Print Area =====-->
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-js')
<script src="{{ asset('assets/js/vendor/datatables.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/pickadate/picker.js') }}"></script>
<script src="{{ asset('assets/js/vendor/pickadate/picker.date.js') }}"></script>
<script src="{{ asset('assets/js/invoice.script.js') }}"></script>
@endsection

@section('bottom-js')
<script>
    jQuery(document).ready(function() {
        // Add event listeners for dynamic data fetching
    });
</script>
@endsection