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
        <ul class="nav nav-tabs justify-content-end mb-4" id="myTab" role="tablist">

        </ul>
        <div class="card">

            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="edit" role="tabpanel" aria-labelledby="edit-tab">
                    <!--==== Edit Area =====-->
                    <div class="row mb-4">
                        <!-- First container -->
                        <div class="col-md-6">
                            <div class="col">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>



                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-hover mb-4">
                                    <thead class="bg-gray-300">
                                        <tr>
                                            <th scope="col">Sl No.</th>
                                            <th scope="col">SS Number.</th>
                                            <th scope="col">SS Date.</th>


                                            <th scope="col">Size Order Number.</th>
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
                                                No invoice numbers available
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



                    <div class="row">
                        <div class="col-md-6">
                        </div>
                        <div class="col-md-3 offset-md-3 text-end">
                            <label class="d-block text-12 text-muted"></label>


                        </div>
                    </div>
                    <div class="mt-3 mb-4 border-top"></div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="col-md-12">
                                <div class="company-info-container">
                                    <div class="form-group mb-3">
                                        <strong>Company Name:</strong> {{ $Company->company_name ?? 'N/A' }}
                                    </div>
                                    <div class="form-group mb-3">
                                        <strong>Contact Number:</strong> {{ $Company->Phone ?? 'N/A' }}
                                    </div>
                                    <div class="form-group mb-3">
                                        <strong>GST Number:</strong> {{ $Company->gst_number ?? 'N/A' }}
                                    </div>
                                    <div class="form-group mb-3">
                                        <strong>Address:</strong> {{ $Company->Address ?? 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="col-md-12">
                                <div class="company-info-container">
                                    <div class="col-md-12 form-group mb-3">
                                        <strong>Fectory Name:</strong> {{ $Vendor->vendor_name ?? 'N/A' }}
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <strong>Contact Number:</strong> {{ $Vendor->Phone  ?? 'N/A' }}
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <strong>GST Number:</strong> {{ $Vendor->gst_number  ?? 'N/A' }}
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <strong>Address:</strong> {{ $Vendor->Address ?? 'N/A' }}
                                    </div>
                                </div>


                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="col-md-12">
                                <div class="company-info-container">
                                    <div class="col-md-12 form-group mb-3">
                                        <strong>Party Name:</strong> {{ $Customber->customer_name ?? 'N/A' }}
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <strong>Contact Number:</strong> {{ $Customber->Phone  ?? 'N/A' }}
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <strong>GST Number:</strong> {{ $Customber->gst_number  ?? 'N/A' }}
                                    </div>
                                    <div class="col-md-12 form-group mb-3">
                                        <strong>Address:</strong> {{ $Customber->Address ?? 'N/A' }}
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="mt-3 mb-4 border-top"></div>


                    </div>

                    <form method="POST" action="{{ route('update_invoice_post') }}">
                        @csrf
                        <div class="row">
                            <div class="container">
                                <div class="col-md-12 table-responsive">
                                    <table id="itemTable" class="table table-hover mb-3">
                                        <thead class="bg-gray-300">
                                            <tr>
                                                <th scope="col">Sl No.</th>
                                                <th scope="col">Product Name</th>
                                                <th scope="col">Quantity In Ton</th>
                                                <th scope="col">Plant Kata</th>
                                                <th scope="col">Basic Price /Ton</th>
                                                <th scope="col">Diff</th>
                                                <th scope="col">Loading Charge</th>
                                                <th scope="col">Extra Charge</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach(json_decode($invoice_number->products_id) as $index => $product_id)
                                            <tr>
                                                <th scope="row">{{ $index + 1 }}</th>
                                                <td>
                                                    <select name="goods[product][]" class="form-control product_select">
                                                        <option>Select your Product</option>
                                                        <option value="other">Other</option>
                                                        @foreach($Product_info as $list)
                                                        <option value="{{ $list->id }}" data-diff="{{ $list->Diffrence }}" {{ $list->id == $product_id ? 'selected' : '' }}>{{ $list->Product_name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <div class="customProduct" style="display: none;">
                                                        <input type="text" name="goods[custom_product][]" class="form-control" placeholder="Custom Product">
                                                    </div>
                                                </td>
                                                <td><input value="{{ json_decode($invoice_number->qty ?? '[]')[$index] ?? '' }}" type="number" name="goods[qty][]" class="form-control unit" placeholder="qty" step="0.01"></td>
                                                <td><input value="{{ json_decode($invoice_number->kata_qty ?? '[]')[$index] ?? '' }}" type="number" name="goods[kata_qty][]" class="form-control kata_qty" placeholder="kata_qty" step="0.01"></td>
                                                <td><input value="{{ json_decode($invoice_number->unit_price ?? '[]')[$index] ?? '' }}" type="number" name="goods[unit_price][]" class="form-control unitPrice" placeholder="Basic price" step="0.01"></td>
                                                <td><input value="{{ json_decode($invoice_number->Diffrence ?? '[]')[$index] ?? '' }}" type="number" name="goods[Diffrence][]" class="form-control Diffrence" placeholder="Diff" step="0.01"></td>
                                                <td><input value="{{ json_decode($invoice_number->Loading_charge ?? '[]')[$index] ?? '' }}" type="number" name="goods[Loading_charge][]" class="form-control Loading_charge" placeholder="Loading charge" step="0.01"></td>
                                                <td><input value="{{ json_decode($invoice_number->Extra_charge ?? '[]')[$index] ?? '' }}" type="number" name="goods[Extra_charge][]" class="form-control Extra_charge" placeholder="Extra Charge" step="0.01"></td>

                                                <td><button class="btn btn-outline-secondary float-end deleteRowBtn">Delete</button></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <button id="addItemBtn" class="btn btn-primary float-end mb-4">Add Item</button>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="invoice-summary invoice-summary-input">
                                    <p>Total Ton: <span id="totalUnit">{{ $invoice_number->total_ton_Input }}</span></p>
                                    <p>Total kata Ton: <span id="totalkataqty">{{ $invoice_number->total_kataton_Input }}</span></p>
                                </div>
                            </div>

                            <!-- Add hidden input fields to store calculated values -->
                            <input type="hidden" id="categories_id" name="categories_id" value="{{ $invoice_number->Categories_id }}">
                            <input type="hidden" id="Order_number" name="Order_number" value="{{ $invoice_number->Order_number }}">
                            <input type="hidden" id="book__stocks_id" name="book__stocks_id" value="{{ $invoice_number->book__stocks_id }}">
                            <input type="hidden" id="subtotalInput" name="subtotal" value="{{ $invoice_number->subtotal }}">
                            <input type="hidden" id="total_ton_Input" name="total_ton_Input" value="{{ $invoice_number->total_ton_Input }}">
                            <input type="hidden" id="total_kataton_Input" name="total_kataton_Input" value="{{ $invoice_number->total_kataton_Input }}">
                            <input type="hidden" id="vatAmountInput" name="vat_amount" value="{{ $invoice_number->vat_amount }}">
                            <input type="hidden" id="grandTotalInput" name="grand_total" value="{{ $invoice_number->grand_total }}">
                            <input type="hidden" id="invoice_number" name="invoice_number" value="{{ $invoice_number->invoice_number }}">
                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    const bookedQuantity = {{ $bookedQuantity}};


                                    const submitButton = document.querySelector('button[type="submit"]');
                                    const totalTonInput = document.getElementById("total_ton_Input");
                                    const totalkataTonInput = document.getElementById("total_kataton_Input");

                                    // Attach initial event listeners
                                    attachEventListeners();

                                    submitButton.addEventListener('click', function(event) {
                                        const totalTonValue = parseFloat(totalTonInput.value);
                                        if (totalTonValue > bookedQuantity) {
                                            event.preventDefault(); // Prevent form submission
                                            alert('Total Ton Input cannot be greater than Booked Quantity');
                                        }
                                    });

                                    document.getElementById("addItemBtn").addEventListener("click", function(event) {
                                        event.preventDefault();
                                        addItem();
                                    });

                                    function addItem() {
                                        const table = document.getElementById("itemTable").getElementsByTagName('tbody')[0];
                                        const newRow = table.insertRow();
                                        const newCell0 = newRow.insertCell(0);
                                        const newCell1 = newRow.insertCell(1);
                                        const newCell2 = newRow.insertCell(2);
                                        const newCell3 = newRow.insertCell(3);
                                        const newCell4 = newRow.insertCell(4);
                                        const newCell5 = newRow.insertCell(5);
                                        const newCell6 = newRow.insertCell(6);
                                        const newCell7 = newRow.insertCell(7);
                                        const newCell8 = newRow.insertCell(8);
                                        newCell0.textContent = table.rows.length;
                                        newCell1.innerHTML = `<select name="goods[product][]" class="form-control product_select">
                        <option>Select your Product</option>
                        <option value="other">Other</option>
                        @foreach($Product_info as $list)
                        <option value="{{ $list->id }}" data-diff="{{ $list->Diffrence }}">{{ $list->Product_name }}</option>
                        @endforeach
                    </select>
                    <div class="customProduct" style="display: none;">
                        <input type="text" name="goods[custom_product][]" class="form-control" placeholder="Custom Product">
                    </div>`;
                                        newCell2.innerHTML = '<input type="number" name="goods[qty][]" class="form-control unit" placeholder="qty" step="0.01">';
                                        newCell3.innerHTML = '<input type="number" name="goods[kata_qty][]" class="form-control kata_qty" placeholder="kata qty" step="0.01">';
                                        newCell4.innerHTML = '<input value="{{ isset($productDetails['unit_price '][0]) ? $productDetails['unit_price '][0] : '0 ' }}" type="number" name="goods[unit_price][]" class="form-control unitPrice" placeholder="Unit Cost" step="0.01">';
                                        newCell5.innerHTML = '<input type="number" name="goods[Diffrence][]" class="form-control Diffrence" placeholder="Diff" step="0.01">';
                                        newCell6.innerHTML = '<input type="number" name="goods[Loading_charge][]" class="form-control Loading_charge" placeholder="Loading charge" step="0.01">';
                                        newCell7.innerHTML = '<input type="number" name="goods[Extra_charge][]" class="form-control Extra_charge" placeholder="Extra Charge" step="0.01">';
                                        newCell8.innerHTML = '<button class="btn btn-outline-secondary float-end deleteRowBtn">Delete</button>';

                                        // Attach event listeners to the new input fields for calculation
                                        newRow.querySelectorAll('.unit, .unitPrice, .Diffrence, .Loading_charge, .Extra_charge, .kata_qty').forEach(function(input) {
                                            input.addEventListener('input', calculateTotals);
                                        });

                                        // Attach the product change event listener to update the diff value
                                        newRow.querySelector('.product_select').addEventListener('change', updateDiff);

                                        // Attach the delete event listener to the new delete button
                                        newRow.querySelector('.deleteRowBtn').addEventListener('click', function(event) {
                                            event.preventDefault();
                                            deleteRow(event);
                                        });

                                        // Call calculateTotals to update totals after adding a new item
                                        calculateTotals();
                                    }

                                    // Attach event listeners to all existing rows
                                    function attachEventListeners() {
                                        document.querySelectorAll('.unit, .unitPrice, .Diffrence, .Loading_charge, .Extra.charge, .kata_qty').forEach(function(input) {
                                            input.addEventListener('input', calculateTotals);
                                        });

                                        document.querySelectorAll('.product_select').forEach(function(select) {
                                            select.addEventListener('change', updateDiff);
                                        });

                                        attachDeleteEventListeners();
                                    }

                                    // Attach delete event listener to all existing and new delete buttons
                                    function attachDeleteEventListeners() {
                                        document.querySelectorAll('.deleteRowBtn').forEach(function(button) {
                                            button.addEventListener('click', function(event) {
                                                event.preventDefault();
                                                deleteRow(event);
                                            });
                                        });
                                    }

                                    // Call attachDeleteEventListeners to attach delete event listeners to existing delete buttons
                                    attachDeleteEventListeners();

                                    // Function to delete a row
                                    function deleteRow(event) {
                                        const row = event.target.closest('tr');
                                        row.parentNode.removeChild(row);

                                        // Update row numbers
                                        updateRowNumbers();

                                        // Call calculateTotals to update totals after deleting a row
                                        calculateTotals();
                                    }

                                    // Function to update row numbers
                                    function updateRowNumbers() {
                                        const rows = document.getElementById("itemTable").getElementsByTagName('tbody')[0].rows;
                                        for (let i = 0; i < rows.length; i++) {
                                            rows[i].cells[0].textContent = i + 1;
                                        }
                                    }

                                    // Function to update diff value when product is changed
                                    function updateDiff(event) {
                                        const selectElement = event.target;
                                        const selectedOption = selectElement.options[selectElement.selectedIndex];
                                        const diffValue = selectedOption.getAttribute('data-diff');
                                        const diffInput = selectElement.closest('tr').querySelector('.Diffrence');
                                        diffInput.value = diffValue ? parseFloat(diffValue).toFixed(2) : '';
                                        calculateTotals();
                                    }

                                    function calculateTotals() {
                                        let totalTon = 0;
                                        let totalKataTon = 0;

                                        document.querySelectorAll('#itemTable tbody tr').forEach(function(row) {
                                            const qty = parseFloat(row.querySelector('.unit').value) || 0;
                                            const kataqty = parseFloat(row.querySelector('.kata_qty').value) || 0;

                                            totalTon += qty;
                                            totalKataTon += kataqty;
                                        });

                                        document.getElementById('totalUnit').textContent = totalTon.toFixed(2);
                                        document.getElementById('totalkataqty').textContent = totalKataTon.toFixed(2);

                                        document.getElementById('total_ton_Input').value = totalTon.toFixed(2);
                                        document.getElementById('total_kataton_Input').value = totalKataTon.toFixed(2);
                                    }

                                    calculateTotals();
                                });
                            </script>
                        </div>

                        <div class="d-flex mb-5">
                            <span class="m-auto"></span>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>





                    <!--==== / Edit Area =====-->
                </div>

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

@endsection