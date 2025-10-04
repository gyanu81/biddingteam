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
    .form {
        text-transform: uppercase;
        /* For display purposes */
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


                                            <th scope="col">Size LS Number.</th>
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
                                        <strong>Buyer Name:</strong> {{ $Customber->customer_name ?? 'N/A' }}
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

                    <form method="POST" action="{{ route('add_invoice_post') }}">
                        @csrf

                        <!-- Input fields for new values, hidden by default -->

                        <div class="row">
                            <div class="col-md-3 form-group mb-3">
                                <label for="changeDeliveryAddress">Enter Dispatch Date</label>
                                <input type="date" class="form-control" id="remark" name="despatched_date" value="" placeholder="Enter Dispatch Date" required>
                            </div>
                            <div class="col-md-9 form-group mb-3">
                                <div id="newAddressFields">
                                    <div class="row">

                                        <div class="col-md-4 form-group mb-3">
                                            <label for="changeDeliveryAddress">Customer Name</label>
                                            <input type="text" class="form-control toUpperCase" id="remark" name="customer_name" value="{{ $Customber->customer_name ?? '' }}" placeholder="Enter Customer Name" required>
                                        </div>
                                        <div class="col-md-4 form-group mb-3">
                                            <label for="changeDeliveryAddress">Phone Number</label>
                                            <input type="text" class="form-control toUpperCase" id="remark" name="Phone" value="{{ $Customber->Phone ?? '' }}" placeholder="Enter Phone Number" required>
                                        </div>
                                        <div class="col-md-4 form-group mb-3">
                                            <label for="changeDeliveryAddress">Dispatch Address</label>
                                            <input type="text" class="form-control toUpperCase" id="remark" name="Address" value="" placeholder="Enter Address" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="container">
                                <div class="col-md-12 table-responsive">
                                    <table id="itemTable" class="table table-hover mb-3">
                                        <thead class="bg-gray-300">
                                            <tr>
                                                <th scope="col">Sl No.</th>
                                                <th scope="col">Product Name</th>
                                                <th scope="col">Quantity In Ton</th>
                                                <th scope="col">Basic Price /Ton</th>
                                                <th scope="col">Diff</th>
                                                <th scope="col">Loading Charge</th>
                                                <th scope="col">Exrta Charge</th>

                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Empty body for initial setup -->
                                        </tbody>
                                    </table>
                                    <button id="addItemBtn" class="btn btn-primary float-end mb-4">Add Item</button>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="invoice-summary invoice-summary-input">
                                    <p> Total Ton: <span id="totalUnit"> 0</span></p>



                                    <input type="hidden" id="vatInput" class="form-control small-input" value="18">



                                    </h5>
                                </div>
                            </div>

                            <!-- Add hidden input fields to store calculated values -->
                            <input type="hidden" id="categories_id" name="categories_id" value="{{ $Categories->id ?? '' }}">
                            <input type="hidden" id="Order_number" name="Order_number" value="{{ $orderNumbers->Order_number ?? '' }}">
                            <input type="hidden" id="book__stocks_id" name="book__stocks_id" value="">
                            <input type="hidden" id="subtotalInput" name="subtotal" value="">
                            <input type="hidden" id="total_ton_Input" name="total_ton_Input" value="">
                            <input type="hidden" id="vatAmountInput" name="vat_amount" value="">
                            <input type="hidden" id="grandTotalInput" name="grand_total" value="" >

                            <script>
                                document.addEventListener("DOMContentLoaded", function() {
                                    const bookedQuantity ={{$bookedQuantity}};


                                    const submitButton = document.querySelector('button[type="submit"]');
                                    const totalTonInput = document.getElementById("total_ton_Input");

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
                                        console.log('Add item button clicked!');
                                        var table = document.getElementById("itemTable").getElementsByTagName('tbody')[0];
                                        var newRow = table.insertRow();
                                        var newRowHTML = `
                <th scope="row">${table.rows.length }</th>
                <td>
                    <select name="goods[product][]" class="form-control product_select" required>
                        <option>Select your Product</option>
                        <option value="other">Other</option>
                        @foreach($Product_info as $list)
                        <option value="{{$list->id}}" data-diff="{{$list->Diffrence}}">{{$list->Product_name}}</option>
                        @endforeach
                    </select>
                    <div class="customProduct" style="display: none;">
                        <input type="text" name="goods[custom_product][]" class="form-control" placeholder="Custom Product" >
                    </div>
                </td>
                <td><input value="0" type="number" name="goods[qty][]" class="form-control unit" placeholder="Qty" step="0.01" required ></td>
                <td><input value="{{ isset($productDetails['unit_price'][0]) ? $productDetails['unit_price'][0] : '0' }}" type="number" name="goods[unit_price][]" class="form-control unitPrice" placeholder="Basic Price" step="0.01" required></td>
                <td><input value="0" id="diffInput" type="number" name="goods[Diffrence][]" class="form-control Diffrence" placeholder="Diff" step="0.01" required></td>
                <td>
    <input value="{{ isset($orderNumbers->Loading_charge) ? $orderNumbers->Loading_charge : '' }}" type="number" name="goods[Loading_charge][]" class="form-control Loading_charge" placeholder="Loading charge" step="0.01" required>
</td>

                <td><input value="0" type="number" name="goods[Extra_charge][]" class="form-control Extra_charge" placeholder="Extra charge" step="0.01" required>
                
                <input value="0" type="hidden" name="goods[amt][]" class="form-control unitCost" placeholder="Unit Cost" step="0.01" required></td>
                <td><button class="btn btn-outline-secondary float-end deleteRowBtn">Delete</button></td>
            `;
                                        newRow.innerHTML = newRowHTML;

                                        // Add event listeners for new row inputs
                                        var unitPriceInput = newRow.querySelector(".unitPrice");
                                        var unitInput = newRow.querySelector(".unit");
                                        var DiffrenceInput = newRow.querySelector(".Diffrence");
                                        var Loading_chargeInput = newRow.querySelector(".Loading_charge");
                                        var Extra_chargeInput = newRow.querySelector(".Extra_charge");
                                        unitPriceInput.addEventListener("input", updateCost);
                                        unitInput.addEventListener("input", updateCost);
                                        Loading_chargeInput.addEventListener("input", updateCost);
                                        DiffrenceInput.addEventListener("input", updateCost);
                                        Extra_chargeInput.addEventListener("input", updateCost);
                                        // Add event listener for product select change to update 'Difference' field
                                        var productSelect = newRow.querySelector('.product_select');
                                        productSelect.addEventListener('change', function() {
                                            var selectedOption = this.options[this.selectedIndex];
                                            var diffValue = selectedOption.getAttribute('data-diff') || 0;
                                            DiffrenceInput.value = diffValue;
                                            if (this.value === 'other') {
                                                newRow.querySelector('.customProduct').style.display = 'block';
                                            } else {
                                                newRow.querySelector('.customProduct').style.display = 'none';
                                            }
                                            updateCost();
                                        });

                                        // Add event listener for delete button
                                        newRow.querySelector(".deleteRowBtn").addEventListener("click", function() {
                                            deleteRow(this);
                                        });
                                    }

                                    function updateCost() {
                                        var rows = document.getElementById("itemTable").getElementsByTagName('tbody')[0].getElementsByTagName('tr');
                                        var subtotal = 0;
                                        var totalUnit = 0; // Initialize total unit variable
                                        for (var i = 0; i < rows.length; i++) {
                                            var row = rows[i];
                                            var unitPrice = parseFloat(row.querySelector(".unitPrice").value);
                                            var unit = parseFloat(row.querySelector(".unit").value);

                                            var Diffrence = parseFloat(row.querySelector(".Diffrence").value);
                                            var Loading_charge = parseFloat(row.querySelector(".Loading_charge").value);
                                            var Extra_charge = parseFloat(row.querySelector(".Extra_charge").value);

                                            // Check if unitPrice and unit are valid numbers
                                            if (isNaN(unitPrice) || isNaN(unit)) {
                                                // Handle the case where input is not a valid number
                                                row.querySelector(".unitCost").value = "Invalid input";
                                                continue; // Skip the rest of the loop iteration
                                            }

                                            // Calculate the cost correctly by adding first then multiplying by the unit
                                            var cost = (unitPrice + Diffrence + Loading_charge + Extra_charge) * unit;

                                            // Update the value of the input field for cost in the same row
                                            row.querySelector('.unitCost').value = cost.toFixed(2); // Set input value with 2 decimal places

                                            subtotal += cost;
                                            totalUnit += unit; // Increment total unit

                                        }
                                        document.getElementById("totalUnit").textContent = totalUnit;


                                        // Update hidden input field for subtotal
                                        document.getElementById("subtotalInput").value = subtotal.toFixed(2);
                                        // Display total unit wherever needed

                                        document.getElementById("total_ton_Input").value = totalUnit.toFixed(2);
                                        // Update grand total
                                        updateGrandTotal();
                                    }

                                    function updateGrandTotal() {
                                        var subtotal = parseFloat(document.getElementById("subtotalInput").value);
                                        var vatPercentage = parseFloat(document.getElementById("vatInput").value) || 0; // Get VAT percentage or default to 0 if input is empty


                                        var vatAmount = (subtotal * vatPercentage) / 100;
                                        var grandTotal = subtotal + vatAmount;

                                        document.getElementById("grandTotal").textContent = "₹" + grandTotal.toFixed(2); // Display grand total with 2 decimal places
                                        document.getElementById("grandTotalInput").value = grandTotal.toFixed(2);

                                        // Update hidden input field for VAT amount
                                        document.getElementById("vatAmountInput").value = vatAmount.toFixed(2);
                                    }

                                    // Add event listener to the VAT input
                                    document.getElementById("vatInput").addEventListener("input", function() {
                                        updateGrandTotal();
                                    });
                                    // Add event listener to the Extra charge input
                                    document.getElementById("Extra_charge").addEventListener("input", function() {
                                        updateGrandTotal();
                                    });

                                    function deleteRow(btn) {
                                        var row = btn.parentNode.parentNode;
                                        row.parentNode.removeChild(row);
                                        updateCost(); // Update cost after deletion
                                        updateRowNumbers(); // Update row numbers after deletion
                                    }

                                    function updateRowNumbers() {
                                        var rows = document.getElementById("itemTable").getElementsByTagName('tbody')[0].getElementsByTagName('tr');
                                        for (var i = 0; i < rows.length; i++) {
                                            rows[i].querySelector("th").textContent = i + 1;
                                        }
                                    }
                                });
                            </script>

                        </div>

                        <div class="d-flex mb-5">
                            <span class="m-auto"></span>
                            <button type="submit" class="btn btn-primary">Save</button>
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
<script>
    
    $(document).ready(function() {
            // Apply the uppercase transformation to all inputs with class 'uppercase-input'
            $('.toUpperCase').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
</script>
@endsection