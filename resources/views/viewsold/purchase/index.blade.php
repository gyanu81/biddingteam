@extends('layouts.master')

@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">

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
</style>

<style>
    .custom-container {
        display: flex;
        align-items: center;
    }

    .custom-container>div {
        flex: 1;
        padding: 0px 0px;
        margin-left: 0px;

    }

    .form-container {
        display: flex;
        align-items: center;
    }

    .form-container span {
        white-space: nowrap;
        font-weight: bolder;
    }

    .form-container select {
        width: 100%;
    }

    .card-title {
        margin-bottom: 0;
        margin-left: 100px;
        margin-right: 50px;
    }

    .btn-yellow {
        background-color: yellow;
        color: black;
    }

    .btn-yellow:hover {
        background-color: gold;
        color: black;
    }
</style>


<style>
    .form {
        text-transform: uppercase;
        /* For display purposes */
    }
</style>
@endsection
@section('main-content')
<div class="row">
    <div class="breadcrumb">
        <ul>

            <li>

                <form method="get" action="{{route('purchase_soudabydate')}}" id="dateForm">

                    <div style="display: flex;width: fit-content;align-items: center;">

                        <span style="white-space: nowrap;font-weight:bolder">Select Date</span> &nbsp;&nbsp;

                        <input type="text" id="reportrange" class="form-control" style="width: 400px !important;" name="reportrange" onchange="submitdateForm()">
                        &nbsp;&nbsp;

                        <button class="btn btn-sm btn-success w-30">Submit</button>

                        &nbsp;&nbsp;
                </form>


    </div>

    </li>
    </ul>
</div>
<div class="breadcrumb">
    <ul>
        <li>
            <div class="container">
                <div class="row custom-container">
                    <div class="col-md-3">
                        <form method="get" action="{{ route('purchase_souda') }}" id="vendorForm">
                            <div class="form-container">
                                <span>Select Factory</span>&nbsp;&nbsp;
                                <select style="width: 150px" name="vendor_id" class="form-control" id="vendor_id" onchange="submitForm()">
                                    <option value="">Select Factory</option>
                                    @foreach($Vendor as $Vendors)
                                    <option value="{{ $Vendors->id }}">
                                        {{ $Vendors->id }} - {{ $Vendors->vendor_name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                    <!-- <div class="col-md-3">
                        <h3 class="card-title">Total Purchase : 0</h3>
                    </div>
                    <div class="col-md-3">
                        <h3 class="card-title">Total Dispatch : 0</h3>
                    </div>
                    <div class="col-md-3">
                        <h3  class="card-title">Total Remaining : 0</h3>
                    </div>-->
                </div>
            </div>

            <script>
                function submitForm() {
                    $('#vendorForm').submit();
                }
            </script>

        </li>
    </ul>
</div>
</div>


<div class="separator-breadcrumb border-top"></div>
<div class="row">
    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Souda Purchase List</h3>
                <a href="{{ route('purchase_souda_canceled') }}" class="btn btn-yellow" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                    <span class="i-edit fs-14"></span> Sauda Canceled
                </a>
                &nbsp;&nbsp;
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal2">SAUDA PURCHASE</button>
                &nbsp;&nbsp;

                <a href="{{ route('saudaRequired') }}" class="btn btn-danger" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                    <span class="i-edit fs-14"></span> Sauda करना है
                </a>

            </div>
            </br>

            <div class="tab-content">
                <div class="tab-pane active" id="tab5">
                    <div class="table-responsive">
                        <table id="data-table" class="table table-bordered text-nowrap mb-0">
                            <thead class="border-top">
                                <tr style="background-color:#438fd6;">
                                    <th width="10" style="color: white;" class="bg-transparent border-bottom-0">
                                        Sl. No</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        PO Date</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        PO No.</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Factory Name</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Quantity(Ton)</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Balance Lifting(Ton)</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Rate /Ton</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Actions </th>
                                </tr>


                            </thead>
                            <tbody>
                                @if (count($Stockss ?? []) > 0)
                                @foreach ($Stockss as $lead)
                                <tr>
                                    <td> {{ $loop->iteration}}</td>
                                    <td>{{ $lead->purchase_date ?? 'date' }}</td>
                                    <td>{{ $lead->Order_number ?? 'Order No' }}</td>
                                    <td id="vendor-info" onclick="showVendorDetails()">
                                        @php
                                        $ref = App\Models\Vendor::where('id', $lead->vendor_id ?? '')->first();
                                        if (!empty($ref)) {
                                        echo '<span id="vendorName" style="display:none;">' . $ref->vendor_name . '</span>';
                                        echo '<span id="vendorPhone" style="display:none;">' . $ref->Phone . '</span>';
                                        echo '<span id="vendorGst" style="display:none;">' . $ref->gst_number . '</span>';
                                        echo '<span id="vendorAddress" style="display:none;">' . $ref->Address . '</span>';
                                        echo $ref->vendor_name ;
                                        } else {
                                        echo 'No Customer Found';
                                        }
                                        @endphp
                                    </td>


                                    <td>@php
                                        $ref = App\Models\StockItem::where('stock_id', $lead->id)->sum('qty');
                                        if(!empty($ref)){
                                        echo $ref ;
                                        }
                                        else{
                                        echo ('No Stock Found');
                                        }
                                        @endphp</br></td>
                                    <td>{{ $lead->remaining_stock ?? '' }}</td>
                                    <td>@php
                                        $ref = App\Models\StockItem::where('stock_id', $lead->id)->first();
                                        if(!empty($ref)){
                                        echo $ref->unit_price ;
                                        }
                                        else{
                                        echo ('No Basic Price Found');
                                        }
                                        @endphp</td>



                                    <td>

                                        <div class="g-2">

                                            <a href="{{route('purchase_invoice', [$lead->Order_number])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Print</br> P.O</a>
                                            <!-- Your HTML form -->
                                            <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick" data-id="{{$lead->id}}" data-toggle="tooltip" data-placement="top" title="Want To Delete !!!">
                                                <span class="fe fe-trash-2 fs-14">Cancel</span>
                                            </a>
                                            <form method="post" action="{{route('delete_purchase',$lead->id)}}" id="delete-form-{{$lead->id}}">
                                                @csrf
                                                <input type="hidden" name="cancellation_reason" id="cancellation_reason_{{$lead->id}}">
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                                @else
                                <tr>
                                    <td colspan="8">No record found</td>
                                </tr>
                                @endif
                                <!-- Modal for entering the cancellation reason -->
                                <div class="modal fade" id="cancellationModal" tabindex="-1" role="dialog" aria-labelledby="cancellationModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="cancellationModalLabel">Cancellation Reason</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <textarea id="cancellationReason" class="form-control" placeholder="Enter reason for cancellation"></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="button" class="btn btn-primary" id="confirmCancellation">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal -->
                                <div class="modal fade" id="vendorModal" tabindex="-1" role="dialog" aria-labelledby="vendorModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="vendorModalLabel">Vendor Details</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p id="vendorDetails">Loading...</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>



                                <script>
                                    function showVendorDetails() {
                                        const vendorName = document.getElementById('vendorName')?.innerText || 'No Vendor Found';
                                        const vendorPhone = document.getElementById('vendorPhone')?.innerText || 'No Phone Available';
                                        const vendorGst = document.getElementById('vendorGst')?.innerText || 'No GST Available';
                                        const vendorAddress = document.getElementById('vendorAddress')?.innerText || 'No Address Available';

                                        const details = `
                                                Name: ${vendorName}<br>
                                                Phone: ${vendorPhone}<br>
                                                GST: ${vendorGst}<br>
                                                Address: ${vendorAddress}
                                            `;
                                        document.getElementById('vendorDetails').innerHTML = details;

                                        // Show the modal
                                        $('#vendorModal').modal('show');
                                    }
                                </script>
                            </tbody>






                        </table>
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
                                                <select id="vendor_id1" name="vendor_id" class="form-control" required>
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
    </div>
</div>
<!-- COL END -->

<!-- COL END -->
</div>
<!-- ROW-2 END -->


<!-- ROW-3 END -->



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

<script src="{{ asset('js/sweetalert2.min.js') }}"></script>
<!-- Your custom script -->
<script>
    $(document).ready(function() {
        let formId;

        $('.deleteclick').on('click', function(e) {
            e.preventDefault();
            formId = 'delete-form-' + $(this).data('id');
            $('#cancellationModal').modal('show');
        });

        $('#confirmCancellation').on('click', function() {
            const reason = $('#cancellationReason').val();
            if (!reason) {
                alert('You need to provide a reason for cancellation!');
                return;
            }
            $('#' + formId).find('input[name="cancellation_reason"]').val(reason);
            $('#' + formId).submit();
        });
    });
</script>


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
    $(document).ready(function() {
        // Initialize DataTable
        var table = $('#data-table').DataTable({
            "paging": true,
            "pageLength": 5 // Show 5 rows per page
        });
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
    $(document).on('change', '#vendor_id1', function() {
        updateDropdownOptions();
    });

    // JavaScript Function to Update Dropdown Options for all rows
    function updateDropdownOptions() {
        var selectedVendorId = $('#vendor_id1').val(); // Get the selected vendor ID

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
                "<input type=\"number\" step=\"0.01\" name=\"goods[qty][]\" class=\"form-control qty\" value=\"0\" required onchange=\"updateAmount($(this).closest('tr'))\">" +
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


    $(document).ready(function() {
            // Apply the uppercase transformation to all inputs with class 'uppercase-input'
            $('.toUpperCase').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
</script>

@endsection