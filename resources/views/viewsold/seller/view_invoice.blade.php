@extends('layouts.master')
@section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/pickadate/classic.css')}}">
<link rel="stylesheet" href="{{asset('assets/styles/vendor/pickadate/classic.date.css')}}">
<style>
    .custom-dropdown {
        /* Your custom styles for the dropdown */
        width: 100%;
        border: 1px solid #ccc;
        border-radius: 4px;
        padding: 8px;
        font-size: 16px;
        background-color: #fff;
        /* Add more styles as needed */
    }

    select {
        padding: 8px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
        appearance: none;
        /* Remove default arrow icon */
        -webkit-appearance: none;
        /* For older versions of webkit browsers */
        -moz-appearance: none;
        /* For older versions of Firefox */
        background-color: white;
        background-image: url('data:image/svg+xml;utf8,<svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="%23000" d="M17.2 10.7L12 15.9 6.8 10.7a.75.75 0 00-1.06 1.06l6 6a.75.75 0 001.06 0l6-6a.75.75 0 00-1.06-1.06z"/></svg>');
        /* Add custom arrow icon */
        background-repeat: no-repeat;
        background-position: right 8px center;
    }

    /* Style the options within the select */
    select option {
        padding: 8px;
    }

    /* Style the hover effect */
    select:hover {
        border-color: #aaa;
    }

    /* Style the focus effect */
    select:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 0.1rem rgba(0, 123, 255, 0.25);
    }

    .stock-container {
        background-color: #e4bbbb;
        /* Background color */
        padding: 20px;
        /* Padding around the content */
        border-radius: 10px;
        /* Rounded corners */
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
        /* Shadow effect */
        height: 100px;
        /* Fixed height */
        color: azure;
    }

    .stock-container .text-end {
        height: 100%;
        /* Ensure container fills parent height */
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-end;
        color: azure;
    }

    .stock-container h5 {
        margin: 0;
        /* Remove default margin */
    }

    .stock-container h5:first-child {
        margin-bottom: 10px;
        /* Margin below the first heading */
    }

    .company-info-container {
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 5px;
        transition: box-shadow 0.3s;
    }

    .company-info-container:hover {
        box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.2);
    }

    .company-info-container .form-group {
        margin-bottom: 10px;
    }

    .company-info-container strong {
        color: #333;
    }

    .company-info-container span {
        color: #666;
    }
</style>
@endsection

@section('main-content')
<div class="row">
    <div class="col-md-12">

        <div class="card">

            <div class="tab-content" id="myTabContent">


                <div class="d-sm-flex mb-5" data-view="print">
                    <span class="m-auto"></span>
                    <button class="btn btn-primary mb-sm-0 mb-3 print-invoice">Print SS </button>
                </div>
                <!---===== Print Area =======-->
                <div id="print-area">
                    <div class="row mb-0">
                        <div class="row mb-0">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-hover mb-4">
                                        <thead class="bg-gray-300">
                                            <tr>
                                                <th scope="col">Sl No.</th>
                                                <th scope="col">SS Number.</th>
                                                <th scope="col">SS Date.</th>


                                                <th scope="col">Size  Number.</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr>
                                                <th scope="row">1</th>
                                                <td style="font-size: 18px; background-color: #f0f0f0; color: blue;">
                                                    {{ $orderNumbers->Order_number ?? '' }}
                                                </td>

                                                <td>{{ $orderNumbers->booking_Stock_date ?? '' }} </td>


                                                <td>
                                                    @if(isset($orderNumbers->invoice_number))
                                                    @php
                                                    $invoiceNumbers = explode(',', $orderNumbers->invoice_number);
                                                    $count = 0;
                                                    @endphp
                                                    @foreach($invoiceNumbers as $invoice)
                                                    <a href="{{ route('print_invoice', ['id' => $invoice]) }}" class="btn btn-primary">{{ $invoice }}</a>
                                                   
                                                    @php
                                                    $count++;
                                                    if ($count % 6 == 0 && $count != count($invoiceNumbers)) {
                                                    echo '<br><br>'; // Add line break after every 4 invoice numbers
                                                    }
                                                    @endphp
                                                    @endforeach
                                                    @elseif(isset($values))
                                                    {{ implode(', ', $values) }}
                                                    @else
                                                    No Size Order numbers available
                                                    @endif
                                                </td>


                                            </tr>

                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-12">
                                    <div class="invoice-summary">


                                    </div>
                                </div>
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
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>







                            <!-- Second container -->
                            <div class="col-md-6">
                                <div class="col">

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
    <script src="{{asset('assets/js/vendor/pickadate/picker.js')}}"></script>
    <script src="{{asset('assets/js/vendor/pickadate/picker.date.js')}}"></script>
    <script src="{{asset('assets/js/invoice.script.js')}}"></script>
    @endsection
    @section('bottom-js')
    <script>
        jQuery(document).ready(function() {
            // Add change event listener for category select
            jQuery(document).on('change', '#itemTable select[name="goods[category][]"]', function() {
                let b_name = jQuery(this).val();
                let subCategorySelect = jQuery(this).closest('tr').find('select[name="goods[subcategory][]"]');

                // Perform AJAX request to fetch subcategories based on the selected category
                jQuery.ajax({
                    url: "{{ route('getSub_Category') }}",
                    type: 'POST',
                    data: {
                        b_name: b_name,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(result) {
                        // Update the options of the subcategory select element
                        subCategorySelect.html(result);
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            });

            // Add change event listener for subcategory select
            jQuery(document).on('change', '#itemTable select[name="goods[subcategory][]"]', function() {
                let p_name = jQuery(this).val();
                let productSelect = jQuery(this).closest('tr').find('select[name="goods[product][]"]');

                // Perform AJAX request to fetch products based on the selected subcategory
                jQuery.ajax({
                    url: "{{ route('getproduct') }}",
                    type: 'POST',
                    data: {
                        p_name: p_name,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(result) {
                        // Update the options of the product select element
                        productSelect.html(result);
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            });
        });
    </script>


    @endsection