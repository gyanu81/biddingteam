@extends('layouts.master')

@section('page-css')

<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/styles/vendor/select2.min.css')}}">
<link href="{{asset('css/daterangepicker.css')}}" rel="stylesheet">
<style>
    .container {
        max-width: 600px;
        margin: 0 auto;
    }

    .form-row {
        margin-bottom: 20px;
    }

    .form-row label {
        display: inline-block;
        width: 150px;
        font-weight: bold;
    }

    .form-row select,
    .form-row input[type="text"] {
        width: 300px;
        padding: 5px;
    }

    .submit-btn {
        margin-top: 20px;
    }

    /* Card hover effect */
    .card:hover .card-body {
        background-color: #e6e6e6;
        /* Change the background color on hover */
    }

    #excel {

        position: relative;

        right: 0;

    }

    .checkbox-container {
        display: flex;
        flex-wrap: wrap;
    }

    .checkbox-item {
        margin-right: 20px;
        margin-bottom: 10px;
        cursor: pointer;
    }
</style>
<style>
    .form {
        text-transform: uppercase;
        /* For display purposes */
    }
</style>
<style>
    .wider-input {
        width: 100%; /* Ensures the input takes the full width of the column */
    }
</style>
@endsection
@section('main-content')
@can('grv_dashboard')
@endcan
@can('dispatch_dashboard')
@endcan
@can('delivery_dashboard')
@endcan
@can('accountant_dashboard')
@endcan
@can('purchase_dashboard')
@endcan




   



<div class="row">
@can('admin_dashboard')
    <div class="col-md-3">
        <form method="get" action="{{ route('dashboard') }}">
            <span>Select Date</span><br>
            <input type="text" id="reportrange" class="form-control wider-input" name="reportrange"><br>
            <button class="btn btn-sm btn-success w-100">Submit</button>
        </form>
    </div>
    @endcan
    @can('create_purchase')
    <div class="col-md-3">
        <button type="button" class="btn btn-primary w-100" data-toggle="modal" data-target="#myModal2">
            SAUDA PURCHASE
        </button>
    </div>
    @endcan
    @can('create_sale')
    <div class="col-md-3">
        <button type="button" class="btn btn-primary w-100" data-toggle="modal" data-target="#myModal">
            SAUDA SALE
        </button>
    </div>
    @endcan
    @can('create_factory')
    <div class="col-md-3">
        <button type="button" class="btn btn-primary w-100" data-toggle="modal" data-target="#myModal3">
            ADD FACTORY
        </button>
    </div>
    @endcan
</div>



  


<div class="separator-breadcrumb border-top"></div>

<div class="row">
    <div class="col-lg-12 col-md-12">

        <div class="row">
            <div class="col-lg-12 col-md-12">
                <!-- CARD ICON -->


                </br>







                <div class="row">
                @can('create_company')
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <a href="{{ route('add_company_dashboard') }}" class="btn btn-primary w-100">Add Company</a>
                    </div>
                    @endcan
                    @can('create_categories')
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <a href="{{ route('add_categories_dashboard') }}" class="btn btn-primary w-100">Add Categories</a>
                    </div>
                    @endcan
                    @can('create_product')
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <a href="{{ route('add_product_dashboard') }}" class="btn btn-primary w-100">Add Products</a>
                    </div>
                    @endcan
                    @can('create_customer')
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <a href="{{ route('add_customer_dashboard') }}" class="btn btn-primary w-100">Add Party(Customer)</a>
                    </div>    @endcan
                </div>


                </br>







                @can('sale_dashboard')
                @if(Auth::user()->type !== 'super admin')
                <!-- CARD ICON -->
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <a href="">
                            <div class="card card-icon mb-2" style="background: linear-gradient(135deg, #FFDB58 0%, #FFD700 100%); box-shadow: 0px 0px 20px 5px rgba(99, 205, 218, 0.5);">
                                <div class="card-body text-center">
                                    <i class="i-Data-Upload card-text-white"></i>
                                    <p class="text-muted mt-2 mb-2 card-text-white">Total Sale Sauda </p>
                                    <p class="text-primary text-24 line-height-1 m-0 card-text-white">{{ number_format($stocksSale, 2) }}/{{$stocksSaleCount}}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <a href="{{ route('purchase_souda') }}">
                            <div class="card card-icon mb-2" style="background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%); box-shadow: 0px 0px 20px 5px rgba(99, 205, 218, 0.5);">
                                <div class="card-body text-center">
                                    <i class="i-Data-Upload card-text-white"></i>
                                    <p class="text-muted mt-2 mb-2 card-text-white">Total Size Pending</p>
                                    <p class="text-primary text-24 line-height-1 m-0 card-text-white">{{ number_format($totalMtSell, 2) }}/{{$stocksSalesizePendingCount}}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <a href="">
                            <div class="card card-icon mb-2" style="background: #39cbbc; box-shadow: 0px 0px 20px 5px rgba(0, 0, 255, 0.5);">
                                <div class="card-body text-center">
                                    <i class="i-Data-Upload"></i>
                                    <p class="text-muted mt-2 mb-2">Pending Account Approval</p>
                                    <p class="text-primary text-24 line-height-1 m-0">{{ number_format($totalMtSellAccountPending, 2)}}/{{$stocksSale_AccountPendingCount}}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                @endif
                @endcan
                









                
                @can('admin_count_dashboard')
                <!-- CARD ICON -->
                <div class="row">

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <a href="{{ route('categories') }}">
                            <div class="card card-icon mb-2" style="background: linear-gradient(135deg, #FFDB58 0%, #FFD700 100%); box-shadow: 0px 0px 20px 5px rgba(99, 205, 218, 0.5);">
                                <div class="card-body text-center">
                                    <i class="i-Data-Upload card-text-white"></i>
                                    <p class="text-muted mt-2 mb-2 card-text-white">Total Purchase Available Quantity </p>
                                    <p class="text-primary text-24 line-height-1 m-0 card-text-white">{{ number_format($stocksCount, 2) }}</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <a href="{{ route('purchase_souda') }}">
                            <div class="card card-icon mb-2" style="background: linear-gradient(135deg, #ffffff 0%, #ffffff 100%); box-shadow: 0px 0px 20px 5px rgba(99, 205, 218, 0.5);">
                                <div class="card-body text-center">
                                    <i class="i-Data-Upload card-text-white"></i>
                                    <p class="text-muted mt-2 mb-2 card-text-white">Total Order Purchase In Ton</p>
                                    <p class="text-primary text-24 line-height-1 m-0 card-text-white">{{ number_format($stocksPurchage, 2) }}</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <a href="{{ route('souda_sell') }}">
                            <div class="card card-icon mb-2" style="background: #39cbbc; box-shadow: 0px 0px 20px 5px rgba(0, 0, 255, 0.5);">
                                <div class="card-body text-center">
                                    <i class="i-Data-Upload"></i>
                                    <p class="text-muted mt-2 mb-2">Total Order Sale In Ton</p>
                                    <p class="text-primary text-24 line-height-1 m-0">{{ number_format($stocksSale, 2) }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>




                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <a href="{{ route('all_invoice') }}">
                            <div class="card card-icon mb-2" style="background: #ff6666; box-shadow: 0px 0px 20px 5px rgba(0, 0, 255, 0.5);">
                                <div class="card-body text-center">
                                    <i class="i-Data-Upload"></i>
                                    <p class="text-muted mt-2 mb-2">Total Deleviry Panding In Ton</p>
                                    <p class="text-primary text-24 line-height-1 m-0">{{ number_format($TotalDeleviry_pending, 2) }}</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <a href="{{ route('invoicer') }}">
                            <div class="card card-icon mb-2" style="background: linear-gradient(135deg, #63cdda 0%, #a2c7e5 100%); box-shadow: 0px 0px 20px 5px rgba(99, 205, 218, 0.5);">
                                <div class="card-body text-center">
                                    <i class="i-Data-Upload"></i>
                                    <p class="text-muted mt-2 mb-2">Total Disptch In Ton</p>
                                    <p class="text-primary text-24 line-height-1 m-0">{{ number_format($TotalDisptch, 2) }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <a href="{{ route('vendors') }}">
                            <div class="card card-icon mb-2" style="background: linear-gradient(135deg, #C1E1D3 0%, #BDE8CD 100%); box-shadow: 0px 0px 20px 5px rgba(99, 205, 218, 0.5);">
                                <div class="card-body text-center">
                                    <i class="i-Data-Upload card-text-white"></i>
                                    <p class="text-muted mt-2 mb-2 card-text-white">Total Purchase Factory Wise</p>
                                    <p class="text-primary text-24 line-height-1 m-0 card-text-white">{{ number_format($Total_Purchase_Factory_Wise, 2) }}</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    @endcan





                    
                    @can('purchase_table_dashboard')

                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="card card-icon mb-8" style="background: linear-gradient(135deg, #6a85b6 0%, #bac8e0 100%); box-shadow: 0px 0px 20px 5px rgba(106, 133, 182, 0.5);">

                            <div class="card-body text-center">
                                <h3 class="card-title mb-0">PURCHASE SAUDA</h3>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab5">
                                        <div class="table-responsive">
                                            <table id="data-table" class="table table-bordered text-nowrap mb-0">
                                                <thead class="border-top">


                                                    <tr style="background-color:#438fd6;">
                                                        <th width="10" style="color: white;" class="bg-transparent border-bottom-0">
                                                            Sl. No</th>
                                                        <th width="10" style="color: white;" class="bg-transparent border-bottom-0">
                                                            PO Date</th>

                                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                                            PO No.</th>

                                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                                            Factory Name</th>
                                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                                            Quantity In Ton</th>


                                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                                            Basic Rate /Ton</th>




                                                    </tr>


                                                </thead>
                                                <tbody>
                                                    @if (count($Stockss ?? []) > 0)
                                                    @foreach ($Stockss as $lead)
                                                    <tr>

                                                        <td>{{ $loop->iteration }}</td>

                                                        <td>{{ $lead->purchase_date ? date('d/m/y', strtotime($lead->purchase_date)) : 'Date' }}</td>
                                                        <td>{{ $lead->Order_number ?? 'Order No' }}</td>


                                                        <td id="vendor-info-{{ $lead->id }}" onclick="showVendorDetails({{ $lead->id }})">
                                                            @php
                                                            $ref = App\Models\Vendor::where('id', $lead->vendor_id ?? '')->first();
                                                            if (!empty($ref)) {
                                                            echo '<span id="vendorName-' . $lead->id . '" style="display:none;">' . $ref->vendor_name . '</span>';
                                                            echo '<span id="vendorPhone-' . $lead->id . '" style="display:none;">' . $ref->Phone . '</span>';
                                                            echo '<span id="vendorGst-' . $lead->id . '" style="display:none;">' . $ref->gst_number . '</span>';
                                                            echo '<span id="vendorAddress-' . $lead->id . '" style="display:none;">' . $ref->Address . '</span>';
                                                            echo $ref->vendor_name ;
                                                            } else {
                                                            echo 'No Vendor Found';
                                                            }
                                                            @endphp
                                                        </td>

                                                        <!-- Modal -->
                                                        <div class="modal fade" id="vendorModal-{{ $lead->id }}" tabindex="-1" role="dialog" aria-labelledby="vendorModalLabel-{{ $lead->id }}" aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="vendorModalLabel-{{ $lead->id }}">Vendor Details</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <p id="vendorDetails-{{ $lead->id }}">Loading...</p>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <td>@php

                                                            $ref = App\Models\StockItem::where('stock_id', $lead->id)->sum('qty');
                                                            if(!empty($ref)){

                                                            echo $ref .'Ton';

                                                            }
                                                            else{
                                                            echo ('No Stock Found');
                                                            }

                                                            @endphp</br></td>




                                                        <td>
                                                            @php
                                                            $stockItems = App\Models\StockItem::where('stock_id', $lead->id)->get();
                                                            if ($stockItems->isNotEmpty()) {
                                                            $unitPrices = $stockItems->pluck('unit_price')->toArray();
                                                            echo implode(', ', $unitPrices);
                                                            } else {
                                                            echo 'No Basic Price Found';
                                                            }
                                                            @endphp
                                                        </td>





                                                    </tr>
                                                    @endforeach
                                                    @else
                                                    <tr>
                                                        <td colspan="6">No record found</td>
                                                    </tr>
                                                    @endif

                                                </tbody>


                                                <script>
                                                    function showVendorDetails(id) {
                                                        const vendorName = document.getElementById('vendorName-' + id)?.innerText || 'No Vendor Found';
                                                        const vendorPhone = document.getElementById('vendorPhone-' + id)?.innerText || 'No Phone Available';
                                                        const vendorGst = document.getElementById('vendorGst-' + id)?.innerText || 'No GST Available';
                                                        const vendorAddress = document.getElementById('vendorAddress-' + id)?.innerText || 'No Address Available';

                                                        const details = ` Name: ${vendorName}<br>
                                                    Phone: ${vendorPhone}<br>
                                                    GST: ${vendorGst}<br>
                                                    Address: ${vendorAddress}
                                                
                                                `;
                                                                                                document.getElementById('vendorDetails-' + id).innerHTML = details;

                                                        // Show the modal
                                                        $('#vendorModal-' + id).modal('show');
                                                    }
                                                </script>



                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    @endcan

                    @can('sale_table_dashboard')
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="card card-icon mb-8" style="background: linear-gradient(135deg, #6a85b6 0%, #bac8e0 100%); box-shadow: 0px 0px 20px 5px rgba(106, 133, 182, 0.5);">

                            <div class="card-body text-center">
                                <h3 class="card-title mb-0">SALE SAUDA</h3>
                                <div class="tab-content">
                                    <div class="tab-pane active" id="tab5">
                                        <div class="table-responsive">

                                            <table id="data-table2" class="table table-bordered text-nowrap mb-0">
                                                <thead class="border-top">


                                                    <tr style="background-color:#438fd6;">
                                                        <th width="10" style="color: white;" class="bg-transparent border-bottom-0">
                                                            Sl. No</th>
                                                        <th width="10" style="color: white;" class="bg-transparent border-bottom-0">
                                                            SS Date</th>

                                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                                            SS No.</th>

                                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                                            Customer Name</th>
                                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                                            Quantity In Ton</th>


                                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                                            Basic Rate /Ton</th>

                                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                                            Actions </th>

                                                    </tr>


                                                </thead>
                                                <tbody>
                                                    @if (count($Book_Stock ?? []) > 0)
                                                    @foreach ($Book_Stock as $lead)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $lead->booking_Stock_date ? date('d/m/y', strtotime($lead->booking_Stock_date)) : 'Date' }}</td>

                                                        <td>{{ $lead->Order_number ?? 'Order No' }} </br><a href="{{route('add_invoice', [$lead->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Add Size</a></td>


                                                        <td id="customer-info-{{ $lead->id }}" onclick="showCustomerDetails({{ $lead->id }})">
                                                            @php
                                                            $ref = App\Models\Customer::where('customer_id', $lead->customer_id??'')->first();
                                                            if(!empty($ref)){
                                                            echo '<span id="customerName-' . $lead->id . '" style="display:none;">' . $ref->customer_name . '</span>';
                                                            echo '<span id="customerPhone-' . $lead->id . '" style="display:none;">' . $ref->Phone . '</span>';
                                                            echo '<span id="customerGst-' . $lead->id . '" style="display:none;">' . $ref->gst_number . '</span>';
                                                            echo '<span id="customerAddress-' . $lead->id . '" style="display:none;">' . $ref->Address . '</span>';
                                                            echo $ref->customer_name;
                                                            } else {
                                                            echo 'No Customer Found';
                                                            }
                                                            @endphp
                                                        </td>
                                                        <!-- Modal -->
                                                        <div class="modal fade" id="customerModal-{{ $lead->id }}" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel-{{ $lead->id }}" aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="customerModalLabel-{{ $lead->id }}">Customer Details</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <p id="customerDetails-{{ $lead->id }}">Loading...</p>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>



                                                        <td>{{ $lead->total_mt_sell ?? '' }}</td>
                                                        <td>
                                                            @php
                                                            $productDetails = json_decode($lead->Product_Details);
                                                            $unitPrice = $productDetails->unit_price[0] ?? '';
                                                            echo $unitPrice;
                                                            @endphp
                                                        </td>


                                                        <td>
                                                            <div class="g-2">
                                                                <a href="{{route('invoice_page', [$lead->id])}}" class="btn btn-sm btn-icon float-left ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit" style="background-color: yellow; color: black;">
                                                                    <span class="i-edit fs-14"></span>Print Size
                                                                </a>
                                                                <br>

                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                    @else
                                                    <tr>
                                                        <td colspan="7">No record found</td>
                                                    </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    @endcan
                    <script>
                        function showCustomerDetails(id) {
                            const customerName = document.getElementById('customerName-' + id)?.innerText || 'No Customer Found';
                            const customerPhone = document.getElementById('customerPhone-' + id)?.innerText || 'No Phone Available';
                            const customerGst = document.getElementById('customerGst-' + id)?.innerText || 'No GST Available';
                            const customerAddress = document.getElementById('customerAddress-' + id)?.innerText || 'No Address Available';

                            const details = `
            Name: ${customerName}<br>
            Phone: ${customerPhone}<br>
            GST: ${customerGst}<br>
            Address: ${customerAddress}
        `;
                            document.getElementById('customerDetails-' + id).innerHTML = details;

                            // Show the modal
                            $('#customerModal-' + id).modal('show');
                        }
                    </script>

                    <!--fectort add popup-->
                    <div class="modal" id="myModal3">
                        <div class="modal-dialog modal-lg"> <!-- Add the modal-xl class to make the modal extra-large -->

                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addLeadModalLabel">Add Factory</h5>
                                    <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="addLeadForm" method="POST" action="{{route('add_vendors_new_post')}}">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col s12 m6">





                                                <!-- Vendor Name -->
                                                <div class="row">
                                                    <div class="col s12 m6">
                                                        <!-- GST Number -->
                                                        <div class="form-group">
                                                            <label for="vendor_name">Factory Name</label>
                                                            <input type="text" class="form-control toUpperCase" id="vendor_name" name="vendor_name" required>
                                                        </div>
                                                    </div>

                                                    <div class="col s12 m6">
                                                        <!-- Phone -->
                                                        <div class="form-group">
                                                            <label for="status">Category</label>
                                                            <span class="text-danger"></span>
                                                            <div class="checkbox-container">
                                                                @foreach($category as $categories)
                                                                <label class="checkbox-item" for="category{{$categories['category']}}">
                                                                    <input type="checkbox" name="Categories_id[]" id="category{{$categories['category']}}" value="{{$categories['id']}}" onchange="printSelectedValue(this)">
                                                                    {{$categories['Categories_name']}}
                                                                </label>
                                                                @endforeach
                                                            </div>

                                                            <p id="selectedValue"></p>

                                                            <script>
                                                                function printSelectedValue(checkbox) {
                                                                    var selectedValue = checkbox.value;
                                                                    var selectedOption = checkbox.checked ? "selected" : "deselected";
                                                                    var categoryName = checkbox.nextSibling.nodeValue.trim(); // Get the category name
                                                                    document.getElementById("selectedValue").innerText = "Selected category: " + categoryName + " (ID: " + selectedValue + ", " + selectedOption + ")";
                                                                    // Pass selected category ID to the input field
                                                                    // Since it's a checkbox, we need to handle multiple selections
                                                                    var selectedIDs = document.querySelectorAll('input[name="Categories_id[]"]:checked');
                                                                    var selectedIDsArray = Array.from(selectedIDs).map(function(checkbox) {
                                                                        return checkbox.value;
                                                                    });
                                                                    document.getElementById("Categories_id").value = selectedIDsArray.join(", ");
                                                                }
                                                            </script>
                                                        </div>
                                                    </div>

                                                </div>



                                                <div class="col s12 m6">
                                                    <!-- Vendor ID -->
                                                    <div class="form-group">
                                                        <label for="Email">Email</label>
                                                        <input type="text" class="form-control toUpperCase" id="Email" name="Email">
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col s12 m6">
                                                    <!-- GST Number -->
                                                    <div class="form-group">
                                                        <label for="gst_number">GST Number</label>
                                                        <input type="text" class="form-control toUpperCase" id="gst_number" name="gst_number" required>
                                                    </div>
                                                </div>
                                                <div class="col s12 m6">
                                                    <!-- Phone -->
                                                    <div class="form-group">
                                                        <label for="Phone">Phone</label>
                                                        <input type="text" class="form-control" id="Phone" name="Phone">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group col">
                                                <div class="row">
                                                    <div class="form-group col">
                                                        <label for="State">State</label> <span class="text-danger"></span>
                                                        <select id="State" name="state" class="form-control " required>
                                                            <option>Select your State</option>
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
                                                        <select id="District_Name" name="district" class="form-control District_select">
                                                            <option>Select your District</option>
                                                            <option value="other">Other</option>
                                                            <!-- Add more options as needed -->
                                                        </select>
                                                        <div class="custom_District" style="display: none;">
                                                            <input type="text" name="custom_district" class="form-control toUpperCase" placeholder="Custom District">
                                                        </div>
                                                        @if($errors->has('District_Name'))
                                                        <div class="text-danger">
                                                            {{$errors->first('District_Name')}}
                                                        </div>
                                                        @endif
                                                    </div>




                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col s12">
                                                    <!-- Address -->
                                                    <div class="form-group">
                                                        <label for="Address">Address</label>
                                                        <textarea class="form-control toUpperCase" id="Address" name="Address" rows="3"></textarea>
                                                    </div>
                                                </div>
                                            </div>


                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Add Factory</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>





                    <div class="modal" id="myModal2">
                        <div class="modal-dialog modal-lg"> <!-- Add the modal-xl class to make the modal extra-large -->

                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="addLeadModalLabel">Sauda Purchase</h5>
                                    <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form id="addLeadForm" method="POST" action="{{route('add_Stock_post')}}">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="form-group col">
                                                <label for="Company_id">Company Name</label> <span class="text-danger"></span>
                                                <select id="Company_id" name="Company_id" class="form-control" required>
                                                    <option>Select your Company name</option>
                                                    @foreach($Company as $list)
                                                    <option value="{{$list->id}}">{{$list->company_name}}</option>
                                                    @endforeach
                                                </select>
                                                @if($errors->has('Company_id'))
                                                <div class="text-danger">
                                                    {{$errors->first('Company_id')}}
                                                </div>
                                                @endif
                                            </div>



                                            <div class="col s12 m6">
                                                <!-- Product Size -->
                                                <div class="form-group">
                                                    <label for="Stock_date">Purchase date</label>
                                                    <input type="date" class="form-control toUpperCase" id="Purchase_date" name="purchase_date" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">

                                            <div class="form-group col">
                                                <label for="vendor_id">Factory Name</label> <span class="text-danger"></span>
                                                <select id="vendor_id" name="vendor_id" class="form-control" required>
                                                    <option value="">Select your Factory name</option>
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

                                        </div>

                                        <table class="table table-bordered" id="shipment">
                                            <tr>
                                                <th class="text-center" colspan="3">



                                                    Product Details
                                                </th>
                                                <th><a class="btn btn-outline-success add-item-btn" id="stockitem" data-toggle="tooltip" data-placement="right" data-original-title="Add Item">+ Add Item</a>
                                                </th>
                                            </tr>
                                            <tr>

                                                <th width="150">Item</th>
                                                <th width="100">Quantity in Ton</th>
                                                <th width="150">Basic Rate</th>


                                                <th width="10"></th>
                                            </tr>
                                            <tr>

                                                <td>
                                                    <select id="Categories_id_1" name="goods[material][]" class="form-control select6 Categories_select" required>
                                                        <option value="">Select Categories Name</option>
                                                    </select>
                                                    <div class="custom_Categories" style="display: none;">
                                                        <input type="text" name="goods[custom_Categories][]" class="form-control toUpperCase" placeholder="Custom Categories">
                                                    </div>
                                                </td>

                                                <td>
                                                    <input type="number" name="goods[qty][]" class="form-control qty" value="0" required onchange="updateAmount(this)" step="0.01">
                                                </td>

                                                <td><input type="number" name="goods[unit_price][]" class="form-control unit_price" placeholder="unit_price" value="0" step="0.01"></td>


                                                <input type="hidden" step="0.01" name="goods[amt][]" class="form-control amount" placeholder="Amount" value="0">

                                                <td></td>
                                            </tr>
                                        </table>

                                        <strong class="text-right font-weight-bolder">Total Ton: <span id="total_mt">0.00</span> </strong>
                                        <div>
                                            <br>
                                            <input type="hidden" name="amount" value="0" id="totalamount">
                                            <input type="hidden" name="total_mt_purchase" value="0" id="total_mt_value_purchase">
                                        </div>
                                        <div class="form-group">
                                            <label for="remark">Remark</label>
                                            <input type="text" class="form-control toUpperCase" id="remark" name="remark" required>
                                        </div>


                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Purchase</button>
                                    </div>
                            </div>

                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>




        <!-- sell Sauda-->
        <div class="modal" id="myModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h5 class="modal-title" id="addLeadModalLabel">Sauda Sale</h5>


                        <button type="button" class="close" class="btn btn-danger" data-dismiss="modal">&times;</button>
                    </div>
                    <form id="addLeadForm" method="POST" action="{{ route('add_book_stock_post') }}">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="form-group col">
                                    <label for="Company_id">Seller Name</label> <span class="text-danger"></span>
                                    <select id="Company_id" name="Company_id" class="form-control custom-select" required>
                                        <option value="">Select your Seller Name</option>
                                        @foreach($Company as $list)
                                        <option value="{{ $list->id }}">{{ $list->company_name }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('Company_id'))
                                    <div class="text-danger">
                                        {{ $errors->first('Company_id') }}
                                    </div>
                                    @endif
                                </div>

                                <div class="form-group col">
                                    <label for="customer_id">Buyer Name</label> <span class="text-danger"></span>
                                    <select id="customer_id" name="customer_id" class="form-control custom-select" required>
                                        <option>Select your Buyer Name</option>
                                        @foreach($Customer as $list)
                                        <option value="{{ $list->customer_id }}">{{ $list->customer_name }} {{ $list->district }}</option>
                                        @endforeach
                                    </select>
                                    @if($errors->has('Product_id'))
                                    <div class="text-danger">
                                        {{ $errors->first('Product_id') }}
                                    </div>
                                    @endif
                                </div>


                                <div class="col s12 m6">
                                    <!-- Booking date -->
                                    <div class="form-group">
                                        <label for="booking_Stock_date">Booking date</label>
                                        <input type="date" class="form-control" id="booking_Stock_date" name="booking_Stock_date" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col">
                                        <label for="vendor_id">Factory Name</label> <span class="text-danger"></span>
                                        <select id="vendor_id2" name="vendor_id" class="form-control custom-select" required>
                                            <option>Select your Factory name</option>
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
                                        <label for="User_ID">Salesman Name</label> <span class="text-danger"></span>
                                        <select id="User_ID" name="User_ID" class="form-control custom-select" required>
                                            <option>Select your Salesman name</option>
                                            @foreach($roles as $list)
                                            <option value="{{$list->User_ID}}">{{$list->fname}} {{$list->lname}}</option>
                                            <!-- Concatenating first name and last name with a space -->
                                            @endforeach
                                        </select>
                                        @if($errors->has('User_ID'))
                                        <div class="text-danger">
                                            {{$errors->first('User_ID')}}
                                        </div>
                                        @endif
                                    </div>

                                    <div class="form-group col">
                                        <label for="payment_term1">Payment Term</label> <span class="text-danger"></span>
                                        <select id="payment_term1" name="payment_term" class="form-control custom-select" required>
                                            <option>Select Payment Term</option>
                                            <option>Advance Before Trucking</option>
                                            <option>Against Plant Kata</option>
                                            <option>Within 7 To 10 Day's</option>
                                            <option>Within 10 To 15 Day's</option>

                                        </select>
                                    </div>


                                </div>
                                <div id="stock-info">
                                    <!-- Stock and price information will be displayed here -->
                                </div>
                            </div>
                            <table class="table table-bordered" id="shipment2">
                                <tr>
                                    <th class="text-center" colspan="3">



                                        Product Details
                                    </th>
                                    <th><a class="btn btn-outline-success" id="stockitem2" data-toggle="tooltip" data-placement="right" data-original-title="Add Item">+ Add Item</a>
                                    </th>
                                </tr>
                                <tr>

                                    <th width="150">Item categories</th>

                                    <th width="100">Quantity in Ton</th>

                                    <th width="100">Basic Rate</th>



                                    <th width="10"></th>
                                </tr>
                                <tr>

                                    <td>
                                        <select id="Categories_id_2" name="cat[material][]" class="form-control custom-select select3 Categories_select1" required style="-webkit-appearance: auto" onchange="updateAmount2(this)">
                                            <option value="">Select categories Name.</option>

                                        </select>
                                        <div class="custom_Categories1" style="display: none;">
                                            <input type="text" name="cat[custom_Categories][]" class="form-control toUpperCase" placeholder="Custom Categories">
                                        </div>
                                    </td>

                                    <td>
                                        <input type="number" name="cat[qty][]" class="form-control qty" value="0" required onchange="updateAmount2(this)" step="0.01">
                                    </td>

                                    <td><input type="number" name="cat[unit_price][]" class="form-control unit_price" placeholder="unit_price" value="0" step="0.01">

                                        <input type="hidden" step="0.01" name="cat[amt][]" class="form-control amounts" placeholder="Amount" value="0">
                                    </td>

                                    <td></td>
                                </tr>
                            </table>
                            <!--    <strong class="text-right font-weight-bolder">Total Amount: <span id="amount2">0.00</span> /-</strong>-->
                            <strong class="text-right font-weight-bolder">Total Ton: <span id="total_mt2">0.00</span> </strong>
                            <div>
                                <br>
                                <input type="hidden" name="amount" value="0" id="totalamount2">
                                <input type="hidden" name="total_mt_sell" value="0" id="total_mt_value_sell">
                            </div>
                            <div class="form-group">
                                <label for="remark">Remark</label>
                                <input type="text" class="form-control toUpperCase" id="remark" name="remark" required>
                            </div>
                            <div class="form-group">
                                <label for="Loading_charge">Loading Charge Extra *</label>
                                <input type="text" class="form-control toUpperCase" id="Loading_charge" name="Loading_charge" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Sale</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>


    </div>

    <!-- end of row-->
    @endsection

    @section('page-js')
    <script src="{{asset('assets/js/vendor/echarts.min.js')}}"></script>
    <script src="{{asset('assets/js/es5/echart.options.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
    <script src="{{asset('assets/js/vendor/select2.min.js')}}"></script>

    <script src="{{asset('assets/js/es5/dashboard.v2.script.js')}}"></script>

    <script src="{{asset('js/moment.min.js')}}"></script>

    <script src="{{asset('js/daterangepicker.min.js')}}"></script>


    <script>
        $(document).ready(function() {

            var table = $('#datatable').DataTable({

                "paging": true,

                "ordering": true,

                "destroy": true,

                dom: 'Bfrtip',

                buttons: [

                    //'colvis',

                    {

                        extend: 'excel',

                        text: '<i class="i-File-Excel"></i> Export Excel',

                        className: 'btn text-white btn-success',

                        exportOptions: {



                        }
                    },

                ]

            });

            table.buttons().container().appendTo($('#excel'));

        });
    </script>



    <script type="text/javascript">
        $(function() {

            var start = moment().subtract(29, 'days');

            var end = moment();

            function cb(start, end) {

                $('#reportrange span').html(start.format('D MMMM, YYYY') + ' - ' + end.format('D MMMM, YYYY'));

            }

            $('#reportrange').daterangepicker({

                startDate: start,

                endDate: end,

                "minYear": 2021,

                ranges: {

                    'Today': [moment(), moment()],

                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],

                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],

                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],

                    'This Month': [moment().startOf('month'), moment().endOf('month')],

                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]

                }

            }, cb);

            cb(start, end);

        });
    </script>



    <script>
        document.addEventListener("change", function(event) {
            if (event.target.classList.contains("Categories_select")) {
                var selectedOption = event.target.value;
                var customCategories = event.target.closest("tr").querySelector(".custom_Categories");

                if (selectedOption === "other") {
                    customCategories.style.display = "block"; // Show the custom input box
                } else {
                    customCategories.style.display = "none"; // Hide the custom input box
                }
            }





        });
        // Function to update dropdown options based on the selected vendor for all rows
        $(document).on('change', '#vendor_id', function() {
            updateDropdownOptions();
        });

        // JavaScript Function to Update Dropdown Options for all rows
        function updateDropdownOptions() {
            var selectedVendorId = $('#vendor_id').val(); // Get the selected vendor ID

            // Make an AJAX request to fetch data based on the selected vendor ID
            $.ajax({
                url: "{{ route('getCategories') }}",
                type: 'POST',
                data: {
                    d_name: selectedVendorId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(result) {

                    $('#Categories_id_1').html(result);
                    // Loop through each row and update its dropdown with the fetched data
                    $("#shipment tr").each(function() {
                        var dropdown = $(this).find('.category-dropdown');
                        dropdown.html(result);

                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching data:', error);
                }
            });
        }

        $(document).ready(function() {
            // Bind the updateAmount function to both quantity and unit price inputs
            $(document).on('change', 'input[name="goods[qty][]"], input[name="goods[unit_price][]"]', function() {
                updateAmount($(this).closest('tr'));
            });

            $("#stockitem").click(function() {
                var rowCount = $("#shipment tr").length; // Get the number of rows in the table
                var newIndex = rowCount + 1; // Calculate the new index for the ID value
                var firstRowData = $('#Categories_id_1').html(); // Get the HTML content of the first row's dropdown

                $("#shipment").append(
                    "<tr>" +
                    "<td>" +
                    "<select id=\"Categories_id_" + newIndex + "\" name=\"goods[material][]\" class=\"form-control Categories_select custom-select select6 category-dropdown\" required >" +
                    firstRowData + // Set the HTML content of the new row's dropdown
                    "</select>" +
                    "<div class=\"custom_Categories\" style=\"display: none;\">" +
                    "<input type=\"text\" name=\"goods[custom_Categories][]\" class=\"form-control toUpperCase\" placeholder=\"Custom Categories\">" +
                    "</div>" +
                    "</td>" +
                    "<td>" +
                    "<input type=\"number\" name=\"goods[qty][]\" class=\"form-control qty\" value=\"0\" required onchange=\"updateAmount($(this).closest('tr'))\">" +
                    "</td>" +
                    "<td>" +
                    "<input type=\"number\" step=\"0.01\" name=\"goods[unit_price][]\" class=\"form-control unit_price\" placeholder=\"unit_price\" value=\"0\">" +
                    "</td>" +
                    "<input type=\"hidden\" step=\"0.01\" name=\"goods[amt][]\" class=\"form-control amount\" placeholder=\"Amount\" value=\"0\">" +
                    "<td><button type=\"button\" onclick=\"removetltp(event)\" class=\"btn btn-danger big-icon\" data-toggle=\"tooltip\" data-placement=\"left\" title=\"Remove Item\"><i class=\"fa fa-trash\"></i> Delete</button></td>\n" +
                    "</tr>"
                );
                $(".select6").select2();
                $(".stockbadge").tooltip();
            });
        });

        // Function to update amount and total amount
        function updateAmount(row) {
            const quantityInput = row.find('input[name="goods[qty][]"]');
            const unitPriceInput = row.find('input[name="goods[unit_price][]"]');
            const amountInput = row.find('input[name="goods[amt][]"]');
            const totalAmountElement = $('#amount');

            let quantity = 1; // Default quantity
            let unitPrice = 0; // Default unit price

            if (quantityInput) {
                quantity = parseFloat(quantityInput.val()) || 1; // Use selected quantity or default to 1 if not selected
            }
            if (unitPriceInput) {
                unitPrice = parseFloat(unitPriceInput.val()) || 0; // Use entered unit price or default to 0 if not entered
            }

            const amount = unitPrice * quantity;
            amountInput.val(amount.toFixed(2));
            calcTotalAmountAndMT();
        }

        // Function to calculate total amount and metric tons
        function calcTotalAmountAndMT() {
            let totalAmount = 0;
            let totalMT = 0;

            // Calculate total amount
            $('input[name="goods[amt][]"]').each(function() {
                totalAmount += parseFloat($(this).val()) || 0;
            });

            $('#amount').text(totalAmount.toFixed(2));

            // Set total amount to the #totalamount input
            $('#totalamount').val(totalAmount.toFixed(2));

            // Calculate total metric tons
            $('input[name="goods[qty][]"]').each(function() {
                const quantity = parseFloat($(this).val()) || 1;
                totalMT += quantity; // Each quantity is already in metric tons, no need to multiply by 1000
            });

            // Update total metric tons on the page
            $('#total_mt').text(totalMT.toFixed(2));
            // Set total amount to the #totalamount input
            $('#total_mt_value_purchase').val(totalMT.toFixed(2));
        }

        // Function to remove table row
        function removetltp(event) {
            $(event.target).closest('tr').remove();
            calcTotalAmountAndMT(); // Update both total amount and total metric tons after row removal
        }

        // Initialize Select2 dropdowns
        $(".select6").select2();

        // Bind change event to quantity inputs to recalculate total metric tons when quantity changes
        $('input[name="goods[qty][]"]').change(function() {
            calcTotalAmountAndMT(); // Recalculate and update total metric tons
        });
    </script>


    <script>
        // Get today's date
        var today = new Date();

        // Format today's date as yyyy-MM-dd
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0'); // January is 0!
        var yyyy = today.getFullYear();

        today = yyyy + '-' + mm + '-' + dd;
        //alert(today);
        // Set the input field value to today's date
        document.getElementById("Purchase_date").value = today;
    </script>
    <script>
        // Get today's date
        var today = new Date();

        // Format today's date as yyyy-MM-dd
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0'); // January is 0!
        var yyyy = today.getFullYear();

        today = yyyy + '-' + mm + '-' + dd;

        // Set the input field value to today's date
        document.getElementById("booking_Stock_date").value = today;
    </script>


    <script>
        document.addEventListener("change", function(event) {
            if (event.target.classList.contains("Categories_select1")) {
                var selectedOption = event.target.value;
                var customCategories = event.target.closest("tr").querySelector(".custom_Categories1");

                if (selectedOption === "other") {
                    customCategories.style.display = "block"; // Show the custom input box
                } else {
                    customCategories.style.display = "none"; // Hide the custom input box
                }
            }





        });
        // Function to update dropdown options based on the selected vendor for all rows
        $(document).on('change', '#vendor_id2', function() {
            updateDropdownOptions2();
        });

        // JavaScript Function to Update Dropdown Options for all rows
        function updateDropdownOptions2() {
            var selectedVendorId = $('#vendor_id2').val(); // Get the selected vendor ID
            var VendorId = $('#vendor_id2').val(); // Get the selected vendor ID
            // Make an AJAX request to fetch data based on the selected vendor ID
            $.ajax({
                url: "{{ route('getCategories_sale') }}",
                type: 'POST',
                data: {
                    d_name: selectedVendorId,
                    vendor_id: VendorId,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    // Update the dropdown options in the #Categories_id_2 div
                    $('#Categories_id_2').html(response.html);


                },
                error: function(xhr, status, error) {
                    console.error('Error fetching data:', error);
                }
            });
        }

        $(document).ready(function() {
            // Bind the updateAmount2 function to both quantity and unit price inputs
            $(document).on('change', 'input[name="cat[qty][]"], input[name="cat[unit_price][]"]', function() {
                updateAmount2($(this).closest('tr'));
            });

            $("#stockitem2").click(function() {
                var rowCount = $("#shipment2 tr").length; // Get the number of rows in the table
                var newIndex = rowCount + 1; // Calculate the new index for the ID value
                var firstRowData = $('#Categories_id_2').html(); // Get the HTML content of the first row's dropdown

                $("#shipment2").append(
                    "<tr>" +
                    "<td>" +
                    "<select id=\"Categories_id_" + newIndex + "\" name=\"cat[material][]\" class=\"form-control Categories_select1 custom-select select6 category-dropdown\" required >" +
                    firstRowData + // Set the HTML content of the new row's dropdown
                    "</select>" +
                    "<div class=\"custom_Categories1\" style=\"display: none;\">" +
                    "<input type=\"text\" name=\"cat[custom_Categories][]\" class=\"form-control toUpperCase\" placeholder=\"Custom Categories\">" +
                    "</div>" +
                    "</td>" +
                    "<td>" +
                    "<input type=\"number\" name=\"cat[qty][]\" class=\"form-control qty\" value=\"0\" required onchange=\"updateAmount2($(this).closest('tr'))\">" +
                    "</td>" +
                    "<td>" +
                    "<input type=\"number\" step=\"0.01\" name=\"cat[unit_price][]\" class=\"form-control unit_prices\" placeholder=\"unit_price\" value=\"0\">" +
                    "<input type=\"hidden\" step=\"0.01\" name=\"cat[amt][]\" class=\"form-control amounts\" placeholder=\"Amount\" value=\"0\">" +
                    "</td>" +
                    "<td><button type=\"button\" onclick=\"removetltp2(event)\" class=\"btn btn-danger big-icon\" data-toggle=\"tooltip\" data-placement=\"left\" title=\"Remove Item\"><i class=\"fa fa-trash\"></i> Delete</button></td>\n" +
                    "</tr>"
                );
                $(".select6").select2();
                $(".stockbadge2").tooltip();
            });
        });

        // Function to update amount and total amount
        function updateAmount2(row) {
            console.log("updateAmount2 function called");
            const quantityInput = row.find('input[name="cat[qty][]"]');
            const unitPriceInput = row.find('input[name="cat[unit_price][]"]');
            const amountInput2 = row.find('input[name="cat[amt][]"]');
            const totalAmountElement = $('#amount2');

            let quantity = 1; // Default quantity
            let unitPrice = 0; // Default unit price

            if (quantityInput) {
                quantity = parseFloat(quantityInput.val()) || 1; // Use selected quantity or default to 1 if not selected
            }
            if (unitPriceInput) {
                unitPrice = parseFloat(unitPriceInput.val()) || 0; // Use entered unit price or default to 0 if not entered
            }

            const amount = unitPrice * quantity; // Multiply unit price by quantity to get the amount

            amountInput2.val(amount.toFixed(2));
            calcTotalAmountAndMT2(); // Recalculate total amount and metric tons
        }

        // Function to calculate total amount and metric tons
        function calcTotalAmountAndMT2() {
            let totalAmount = 0;
            let totalMT = 0;

            // Calculate total amount
            $('input[name="cat[amt][]"]').each(function() {
                totalAmount += parseFloat($(this).val()) || 0;
            });

            $('#amount2').text(totalAmount.toFixed(2));

            // Set total amount to the #totalamount input
            $('#totalamount2').val(totalAmount.toFixed(2));

            // Calculate total metric tons
            $('input[name="cat[qty][]"]').each(function() {
                const quantity = parseFloat($(this).val()) || 1;
                totalMT += quantity; // Each quantity is already in metric tons, no need to multiply by 1000
            });

            // Update total metric tons on the page
            $('#total_mt2').text(totalMT.toFixed(2));
            // Set total amount to the #totalamount input
            $('#total_mt_value_sell').val(totalMT.toFixed(2));
        }

        //Function to remove table row
        function removetltp2(event) {
            $(event.target).closest('tr').remove();
            calcTotalAmountAndMT2(); // Update both total amount and total metric tons after row removal
        }

        // Initialize Select2 dropdowns
        $(".select6").select2();

        // Bind change event to quantity inputs to recalculate total metric tons when quantity changes
        $('input[name="cat[qty][]"]').change(function() {
            calcTotalAmountAndMT2(); // Recalculate and update total metric tons
        });
    </script>

    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#data-table').DataTable({
                "paging": true,
                "pageLength": 5 // Show 5 rows per page
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#data-table2').DataTable({
                "paging": true,
                "pageLength": 5 // Show 5 rows per page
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

    <script>
        document.addEventListener("change", function(event) {
            if (event.target.classList.contains("District_select")) {
                var selectedOption = event.target.value;
                var customCategories = event.target.closest(".form-group").querySelector(".custom_District");

                if (selectedOption === "other") {
                    customCategories.style.display = "block"; // Show the custom input box
                } else {
                    customCategories.style.display = "none"; // Hide the custom input box
                }
            }
        });

        $(document).ready(function() {
            // Apply the uppercase transformation to all inputs with class 'uppercase-input'
            $('.toUpperCase').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
    </script>


    @endsection