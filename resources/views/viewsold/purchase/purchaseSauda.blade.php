@extends('layouts.master')

@section('page-css')
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.css') }}">
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/classic.date.css') }}">
<style>
    select[disabled] {
        background-color: #f8f9fa;
        /* Light gray background color */
        color: #495057;
        /* Dark text color */
        cursor: not-allowed;
        /* Change cursor to not-allowed */
    }
</style>
@endsection

@section('main-content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="tab-content" id="myTabContent">
                <h3 class="card-title mb-0">Souda Purchase</h3>

                <form id="addLeadForm" method="POST" action="{{route('add_Stock_post')}}">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group col">
                                <label for="Company_id">Company Name</label>
                                <select id="Company_id" name="Company_id" class="form-control" disabled>
                                    <option>Select your Company name</option>
                                    @foreach($Company as $list)
                                    <option value="{{$list->id}}" {{ $list->id == $SaudaRequired->company_id ? 'selected' : '' }}>{{$list->company_name}}</option>
                                    @endforeach
                                </select>
                                @if($errors->has('Company_id'))
                                <div class="text-danger">
                                    {{$errors->first('Company_id')}}
                                </div>
                                @endif
                            </div>
                            <!-- Hidden input field to store the selected value -->
                            <input type="hidden" name="Company_id" value="{{ $SaudaRequired->company_id }}">
                            @if($errors->has('Company_id'))
                            <div class="text-danger">
                                {{$errors->first('Company_id')}}
                            </div>
                            @endif
                        </div>
                        <div class="col s12 m6">
                            <!-- Purchase Date -->
                            <div class="form-group">
                                <label for="Stock_date">Purchase date</label>
                                <input type="date" class="form-control" id="Purchase_date" name="purchase_date" value="">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col">
                            <label for="vendor_id">Factory Name</label>
                            <select id="vendor_id" name="vendor_id" class="form-control" disabled>
                                <option value="">Select your Factory name</option>
                                @foreach($Vendor as $list)
                                <option value="{{$list->id}}" {{ $list->id == $SaudaRequired->vendor_id ? 'selected' : '' }}>{{$list->vendor_name}}</option>
                                @endforeach
                            </select>
                            @if($errors->has('vendor_id'))
                            <div class="text-danger">
                                {{$errors->first('vendor_id')}}
                            </div>
                            @endif
                        </div>
                    </div>
                    <!-- Hidden input field to store the selected vendor ID -->
                    <input type="hidden" name="vendor_id" value="{{ $SaudaRequired->vendor_id }}">
                    @if($errors->has('vendor_id'))
                    <div class="text-danger">
                        {{$errors->first('vendor_id')}}
                    </div>
                    @endif
            </div>
        </div>
        <table class="table table-bordered" id="shipment">
            <thead>
                <tr>
                    <th class="text-center" colspan="3">Product Details</th>
                    <th><button type="button" class="btn btn-outline-success add-item-btn" id="stockitem">+ Add Item</button></th>
                </tr>
                <tr>
                    <th width="150">Item</th>
                    <th width="100">Quantity in Ton</th>
                    <th width="150">Rate</th>
    
                    <th width="10"></th>
                </tr>
            </thead>
            <tbody>
                @php
                $productDetails = json_decode($SaudaRequired->Product_Details);
                @endphp
                @foreach($productDetails->material as $index => $material)
                <tr>
                    <td>
                        <select id="Categories_id_{{ $index + 1 }}" name="goods[material][]" class="form-control select6 Categories_select" disabled>
                            <option value="">Select Categories Name</option>
                            @foreach($categorie as $list)
                            <option value="{{$list->id}}" {{ $list->id == $material ? 'selected' : '' }}>{{$list->Categories_name}}</option>
                            @endforeach
                        </select>
                        <div class="custom_Categories" style="display: none;">
                            <input type="text" name="goods[custom_Categories][]" class="form-control" placeholder="Custom Categories">
                        </div>
                        <!-- Hidden input field to store the selected category ID -->
                        <input type="hidden" name="goods[material][]" value="{{ $material }}">
                        <div class="custom_Categories" style="display: none;">
                            <input type="text" name="goods[custom_Categories][]" class="form-control" placeholder="Custom Categories">
                        </div>
                    </td>
                    <td>
                  
    <input type="text" name="goods[qty][]" class="form-control qty" required onchange="updateAmount(this)" value="{{ $SaudaRequired->qty }}">
</td>

                 
                    <td>
    <input type="number" step="0.01" name="goods[unit_price][]" class="form-control unit_price" placeholder="unit_price" value="{{ isset($productDetails->unit_price[$index]) ? $productDetails->unit_price[$index] - 500 : 0 }}">
</td>

                  <input type="hidden" step="0.01" name="goods[amt][]" class="form-control amount" placeholder="Amount" value="{{ $productDetails->amt[$index] }}">
                    <td></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="text-right">
           <!-- <strong class="font-weight-bolder">Total Amount: <span id="amount">{{ $SaudaRequired->amount }}</span> /-</strong><br>-->
            <strong class="font-weight-bolder">Total Ton: <span id="total_mt">{{ $SaudaRequired->total_mt_sell }}</span></strong>
        </div>
        <input type="hidden" name="amount" value="{{ $SaudaRequired->amount }}" id="totalamount">
        <input type="hidden" name="total_mt_purchase" value="{{ $SaudaRequired->total_mt_sell }}" id="total_mt_value_purchase">

        <div class="form-group">
            <label for="remark">Remark</label>
            <input type="text" class="form-control" id="remark" name="remark" value="{{ $SaudaRequired->remark }}" required>
        </div>

        <div class="form-group text-right">
            <button type="submit" class="btn btn-primary">Purchase</button>
        </div>
    </div>
    </form>
    <!--==== / Purchase Form =====-->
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
        var today = new Date();
        var dd = String(today.getDate()).padStart(2, '0');
        var mm = String(today.getMonth() + 1).padStart(2, '0'); // January is 0!
        var yyyy = today.getFullYear();
        today = yyyy + '-' + mm + '-' + dd;
        document.getElementById("Purchase_date").value = today;
    });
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

            $("#shipment tbody").append(
                "<tr>" +
                "<td>" +
                "<select id=\"Categories_id_" + newIndex + "\" name=\"goods[material][]\" class=\"form-control custom-select select6 Categories_select category-dropdown\" required >" +
                firstRowData + // Set the HTML content of the new row's dropdown
                "</select>" +
                "<div class=\"custom_Categories\" style=\"display: none;\">" +
                "<input type=\"text\" name=\"goods[custom_Categories][]\" class=\"form-control\" placeholder=\"Custom Categories\">" +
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
            $(".select6").select6();
            $(".stockbadge").tooltip();
        });
    });

    // Function to update amount and total amount
    function updateAmount(selectElement) {
        const row = $(selectElement).closest('tr');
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
            totalAmount += parseFloat($(this).val());
        });

        $('#amount').text(totalAmount.toFixed(2));
        $('#totalamount').val(totalAmount.toFixed(2));

        // Calculate total metric tons
        $('input[name="goods[qty][]"]').each(function() {
                const quantity = parseFloat($(this).val()) || 1;
                totalMT += quantity; // Each quantity is already in metric tons, no need to multiply by 1000
            });
        $('#total_mt').text(totalMT.toFixed(2));
        $('#total_mt_value_purchase').val(totalMT.toFixed(2));
    }

    //Function to remove table row
    function removetltp(event) {
        $(event.target).closest('tr').remove();
        calcTotalAmountAndMT();
    }

    // Initialize Select2 dropdowns
    $(".select6").select6();

    // Bind change event to quantity inputs to recalculate total metric tons when quantity changes
    $('input[name="goods[qty][]"]').change(function() {
            calcTotalAmountAndMT(); // Recalculate and update total metric tons
        });

   
</script>
@endsection