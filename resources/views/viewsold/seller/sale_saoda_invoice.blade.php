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
                    <button class="btn btn-primary mb-sm-0 mb-3 print-invoice">Print Saoda Sale</button>
                 
                </div>
              
                <!---===== Print Area =======-->
                <div id="print-area">
                <h2 class="bg-gray-300 text-center" scope="col"> Saoda Sale </h2>

                    <div class="row mb-0">
                        <div class="col-md-12">
                            <table class="table table-hover mb-4">
                                <thead class="bg-gray-300">
                                    <tr>
                                        <th scope="col">SS Number</th>
                                        <th scope="col">SS Date</th>
                                        <th scope="col">Company Details</th>
                                        <th scope="col">Factory Details</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ $orderNumbers->Order_number }}</td>
                                        <td>{{ $orderNumbers->booking_Stock_date }}</td>
                                        <td>
                                            @php
                                            $company = App\Models\Company::where('id', $orderNumbers->Company_id ?? '')->first();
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

                        <div class="row">
                                <div class="col-md-12">
                                <table class="table table-hover mb-4">
                                    <thead class="bg-gray-300">
                                        <tr>
                                            <th scope="col">Sauda Sale information</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>

                                            <td style="background-color: #f0f0f0; color: blue;">
                                                <table class="table table-hover mb-4">
                                                    <tr>
                                                        @foreach($productDetails as $key => $values)
                                                        @if ($key == 'material')
                                                        <td><b>Category Name:</b></td>
                                                        @elseif ($key == 'unit_price')
                                                        <td><b>Basic Price:</b></td>
                                                        @elseif ($key == 'qty')
                                                        <td><b>Quantity in Ton:</b></td>

                                                        @endif
                                                        @endforeach
                                                    </tr>
                                                    <tr>
                                                        @foreach($productDetails as $key => $values)
                                                        @if ($key == 'material')
                                                        @foreach($values as $materialId)
                                                        @php
                                                        $product = App\Models\Categories::find($materialId);
                                                        $categoryName = $product->Categories_name ?? 'N/A';
                                                        @endphp
                                                        <td>{{ $categoryName }}</td>
                                                        @endforeach
                                                        @endif
                                                        @endforeach



                                                        <td>
                                                            @foreach($productDetails['qty'] as $quantity)
                                                            {{ $quantity }}<br>
                                                            @endforeach
                                                        </td>
                                                        <td>
                                                            @foreach($productDetails['unit_price'] as $price)
                                                            {{ $price }}<br>
                                                            @endforeach
                                                        </td>
                                                    </tr>


                                                </table>
                                                    @php
                                                    $bookedQuantity = App\Models\Book_Stock::where('Order_number', $orderNumbers->Order_number)->sum('total_mt_sell');
                                                    $deliveredQuantity = App\Models\Book_StockItem::where('Order_number', $orderNumbers->Order_number)->sum('total_ton_Input');
                                                    $pendingQuantity = $bookedQuantity - $deliveredQuantity;
                                                    @endphp
                                                    <br>
                                                    <table class="table table-hover mb-4">
                                                    <tr>
                                                        <td>
                                                            <h5 class="font-weight-bold"><span style="color: purple;">Sauda Booked:</span>
                                                        </td>
                                                        <td>
                                                            <h5><span class="font-weight-bold" style="color: green;">Size Booked:</span>
                                                        </td>
                                                        <td>
                                                            <h4 class="font-weight-bold"><span style="color: red;">Size Pending:</span>
                                                        </td>
                                                    </tr>
                                                        <tr>
                                                            <td><span style="color: purple;">{{ $bookedQuantity }} Ton</span></h5>
                                                            </td>
                                                            <td><span style="color: green;">{{ $deliveredQuantity }} Ton</span></h5>
                                                            </td>
                                                            <td><span style="color: red;">{{ $pendingQuantity }} Ton</span></h4>
                                                            </td>
                                                        </tr>

                                                    </table>
                                                    <div class="row">
                                <div class="col s12 m6">
                                    <!-- Contact Name -->
                                    <div class="form-group">
                                        <label for="Categories_name">Remarks</label>
                                        <input type="text" class="form-control" id="Categories_name" value="{{ $orderNumbers->remark }}" readonly>
                                    </div>
                                </div>
                                <div class="col s12 m6">
                                    <!-- Contact Name -->
                                    <div class="form-group">
                                        <label for="Categories_name">Loading Charge</label>
                                        <input type="text" class="form-control" id="Loading_charge" value="{{ $orderNumbers->Loading_charge }}" readonly>
                                    </div>
                                </div>
                            </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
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