@extends('layouts.master')

@section('page-css')

<link rel="stylesheet" href="{{asset('assets/styles/vendor/select2.min.css')}}">
<link href="{{asset('css/daterangepicker.css')}}" rel="stylesheet">


<style>
    .btn-yellow {
        background-color: yellow;
        color: black;
        /* Ensure the text color is readable */
    }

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

    .btn-green {
        background-color: green;
        color: white;
        /* Ensure the text color is readable */
        border: 1px solid #ccc;
        /* Optional: Add a border */
    }

    .btn-green:hover {
        background-color: darkgreen;
        /* Slightly darker green for hover effect */
        color: white;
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

    .g-2 {
        display: block;
        margin-bottom: 10px;
        /* Adjust the spacing between the divs as needed */
    }

    /* Handle on hover */
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }


    /* Adjust the position of the search box to the right */
    .dataTables_filter {
        float: right;
    }

    /* Flexbox styles to align items horizontally */
    .dataTables_wrapper .top {
        display: flex;
        justify-content: space-between;
        /* Align items to opposite ends */
        align-items: center;
    }

    /* Adjust the margin between elements */
    .dataTables_filter,
    .dataTables_length {
        margin-left: 10px;
        /* Add some space between the search box and the "Show entries" dropdown */
    }

    .btn-large-bold {
        font-size: 1rem;
        /* Adjust the size as needed */
        font-weight: bold;
    }
</style>
@endsection
@section('main-content')
<div class="row">
    <div class="breadcrumb">
        <ul>

            <li>

                <form method="get" action="{{route('souda_sell')}}" id="dateForm">

                    <div style="display: flex;width: fit-content;align-items: center;">

                        <span style="white-space: nowrap;font-weight:bolder">Select Date</span> &nbsp;&nbsp;

                        <input type="text" id="reportrange" class="form-control" style="width: 235px !important;" name="reportrange">
                        &nbsp;&nbsp;

                        <button class="btn btn-sm btn-success w-30">Submit</button>

                        &nbsp;&nbsp;
                </form>

               <form>
    <label for="User_ID">Salesman Name</label> <span class="text-danger"></span>
    <select id="vendor_name" name="User_ID" onchange="form.submit()" class="form-control custom-select" required>
        <option value="">Select your Salesman name</option>
        @foreach($roles as $list)
        <option value="{{ $list->User_ID }}" {{ $list->User_ID == $selectedUserID ? 'selected' : '' }}>
            {{ $list->fname }} {{ $list->lname }}
        </option>
        @endforeach
    </select>
</form>

               
               
               
                <script>
                    $(function() {
                        function submitForm() {
                            $('#dateForm').submit();
                        }

                        $('#reportrange').daterangepicker({
                            opens: 'left'
                        }, function(start, end, label) {
                            submitForm();
                        });
                    });
                </script>

    </div>
    </li>
    </ul>
</div>
<div class="breadcrumb">

</div>
</div>


<!--<div class="separator-breadcrumb border-top"></div>-->
<div class="row">
    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Sauda Sale List</h3>
                <a href="{{ route('sale_souda_canceled') }}" class="btn btn-yellow" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                    <span class="i-edit fs-14"></span> Sauda Canceled
                </a>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">SAUDA SELL</button>
                {{-- <a href="{{route('book_invoice')}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Add Invoice</a> --}}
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
                                        SS Date</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        SS No.</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Buyer Name</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Loading Station</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Delivery Station</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Category</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Rate /Ton</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Vehicle</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Driver Phone</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Truck Details</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Current Status</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Actions </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($Book_Stock ?? []) > 0)
                                @foreach ($Book_Stock as $lead)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $lead->booking_Stock_date ?? 'Date' }}</td>
                                    <td>{{ $lead->Order_number ?? 'Order No' }} </td>


                                    <td>
                                        @php
                                        $ref = App\Models\Customer::where('customer_id', $lead->customer_id??'')->first();
                                        if(!empty($ref)){
                                        echo $ref->customer_name . '<br>';
                                        echo $ref->state . $ref->district .'<br>';
                                        echo $ref->Phone . '<br>';
                                        // echo 'GST: ' . $ref->gst_number;

                                        }
                                        else{
                                        echo ('No Customer Found');
                                        }
                                        @endphp</br>
                                    </td>
                                    {{-- Loading --}}
                                    <td id="vendor-info" onclick="showVendorDetails()">
                                        @php
                                        // Fetch the book stock entry based on the order number
                                        $bookstock = App\Models\Book_Stock::where('Order_number', $lead->Order_number ?? '')->first();

                                        // Check if bookstock is found before proceeding
                                        if ($bookstock) {
                                        // Fetch the customer based on the customer ID from bookstock
                                        $ref = App\Models\Vendor::where('id', $bookstock->vendor_id ?? '')->first();

                                        // Check if the customer record is found
                                        if (!empty($ref)) {
                                        echo '<span id="vendorName" style="display:none;">' . $ref->vendor_name . '</span>';
                                        echo '<span id="vendorPhone" style="display:none;">' . $ref->Phone . '</span>';
                                        echo '<span id="vendorGst" style="display:none;">' . $ref->gst_number . '</span>';
                                        echo '<span id="vendorAddress" style="display:none;">' . $ref->Address . '</span>';
                                        echo $ref->vendor_name . '<br>' ;
                                        // echo $ref->vendor_name . '<br>';
                                        // // Uncomment to display more details if needed
                                        echo $ref->state . $ref->district .'<br>';
                                        echo $ref->Phone . '<br>';
                                        // echo 'GST: ' . $ref->gst_number;
                                        } else {
                                        echo 'No Found';
                                        }
                                        } else {
                                        echo 'No Book Stock Found';
                                        }
                                        @endphp
                                    </td>

                                    {{-- delivery --}}
                                    <td>
                                        @php
                                        $ref = App\Models\Book_StockItem::where('Order_number', $lead->Order_number??'') ->orderBy('updated_at', 'desc')->first();
                                        if(!empty($ref)){
                                        echo $ref->customer_name . '<br>';
                                        echo $ref->Phone . '<br>';
                                        echo $ref->Address;

                                        }
                                        else{
                                        echo ('Pending');
                                        }
                                        @endphp
                                    </td>


                                    {{-- category --}}
                                    <td>
                                        @php
                                        // Fetch the stock details for the given stock ID
                                        $stock = \App\Models\Book_Stock::find($lead->id);

                                        $productDetails = null;
                                        $error = null;

                                        if ($stock) {
                                        $productDetails = json_decode($lead->Product_Details, true);

                                        if (json_last_error() !== JSON_ERROR_NONE) {
                                        $productDetails = null;
                                        $error = 'JSON decode error';
                                        }
                                        } else {
                                        $error = 'Stock not found';
                                        }
                                        @endphp
                                        @if(isset($productDetails) && $productDetails)
                                        @for($i = 0; $i < count($productDetails['material']); $i++) @php $materialId=$productDetails['material'][$i] ?? null; $category=$materialId ? \App\Models\Categories::find((int) $materialId) : null; @endphp {{ $category ? $category->Categories_name : 'Unknown Category' }}<br>
                                            @endfor
                                            @else
                                            {{ $error ?? 'No product details found.' }}
                                            @endif
                                    </td>
                                    <td>
                                        @php
                                        $productDetails = json_decode($lead->Product_Details);
                                        $unitPrice = $productDetails->unit_price[0] ?? '';
                                        echo $unitPrice;
                                        @endphp
                                    </td>
                                    <td>@php
                                        // Fetch the book stock entry based on the order number
                                        $bookstock = App\Models\Book_StockItem::where('Order_number', $lead->Order_number ?? '') ->orderBy('updated_at', 'desc')->first();
                                        if(!empty($bookstock)){
                                        echo $bookstock->vehicle_no ?? 'Pending';
                                        }
                                        else{
                                        echo ('Pending');
                                        }
                                        @endphp
                                    </td>
                                    <td>@php
                                        // Fetch the latest book stock entry based on the order number
                                        $bookstock = App\Models\Book_StockItem::where('Order_number', $lead->Order_number ?? '')
                                        ->orderBy('updated_at', 'desc')
                                        ->first();
                                        if (!empty($bookstock)) {
                                        echo $bookstock->Driver_Phone ?? 'Pending';
                                        } else {
                                        echo 'Pending';
                                        }
                                        @endphp

                                    </td>
                                    <td>@php
                                        // Fetch the book stock entry based on the order number
                                        $bookstock = App\Models\Book_StockItem::where('Order_number', $lead->Order_number ?? '') ->orderBy('updated_at', 'desc')->first();
                                        if(!empty($bookstock)){
                                        echo $bookstock->driver_info ?? 'Pending';
                                        }
                                        else{
                                        echo ('Pending');
                                        }
                                        @endphp
                                    </td>
                                    {{-- <td>{{ $lead->total_mt_sell ?? '' }}</td> --}}
                                    <td>
                                    @php
    // Fetch the latest book stock entry based on the order number
    $bookstock = App\Models\Book_StockItem::where('Order_number', $lead->Order_number ?? '')
                ->orderBy('updated_at', 'desc')
                ->first();
    if (!empty($bookstock)) {
        if ($bookstock->status == 'Truck_In') {
            echo $bookstock->status ?? 'Pending';
            echo '<br>';
            echo $bookstock->truck_in_date ? date('Y-m-d h:i A', strtotime($bookstock->truck_in_date)) : 'Pending';
        } elseif ($bookstock->status == 'Truck_Out') {
            echo $bookstock->status ?? 'Pending';
            echo '<br>';
            echo $bookstock->truck_out_date ? date('Y-m-d h:i A', strtotime($bookstock->truck_out_date)) : 'Pending';
        } else {
            echo $bookstock->status ?? 'Pending';
        }
    } else {
        echo 'Pending';
    }
@endphp

                                    </td>
                                    <td>
                                        <div class="g-2">
                                            {{-- {{ $lead->Order_number ?? 'Order No' }} --}}
                                            <a href="{{route('add_invoice', [$lead->id])}}" class="btn btn-sm btn-icon float-left btn-info ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Add Size</a>
                                            {{-- {{ $lead->Order_number ?? 'Order No' }} --}}
                                            <a href="{{route('invoice_page', [$lead->id])}}" class="btn btn-sm btn-icon float-left ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit" style="background-color: yellow; color: black;">
                                                <span class="i-edit fs-14"></span>Print Size
                                            </a>

                                        </div>
                                        &nbsp; &nbsp;
                                        <div class="g-2">
                                            <a href="{{route('sale_saoda_invoice',['id' =>$lead->Order_number]) }}" class="btn btn-sm btn-icon float-left btn-green ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                <span class="i-edit fs-14"></span> Sale Saoda Order Print
                                            </a>
                                            &nbsp; &nbsp;

                                            </a>

                                            <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick" data-id="{{$lead->id}}" data-toggle="tooltip" data-placement="top" title="Want To Delete !!!">
                                                <span class="fe fe-trash-2 fs-14">Cancel</span>
                                            </a>
                                            <form method="post" action="{{route('delete_sale',$lead->id)}}" id="delete-form-{{$lead->id}}">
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
                            </tbody>
                        </table>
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

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- COL END -->

    <!-- COL END -->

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
                                <select id="Categories_id_2" name="cat[material][]" class="form-control custom-select select3" required style="-webkit-appearance: auto" onchange="updateAmount2(this)">
                                    <option value="">Select categories Name.</option>

                                </select>
                            </td>

                            <td>
                                <input type="text" name="cat[qty][]" class="form-control qty" value="0" required onchange="updateAmount2(this)">
                            </td>

                            <td><input type="text" name="cat[unit_price][]" class="form-control unit_price" placeholder="unit_price" value="0">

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
    $(document).ready(function() {
        // Initialize DataTable
        var table = $('#data-table').DataTable({
            "paging": true,
            "pageLength": 5 // Show 5 rows per page
        });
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

    // Set the input field value to today's date
    document.getElementById("booking_Stock_date").value = today;
</script>



<script>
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
                "<select id=\"Categories_id_" + newIndex + "\" name=\"cat[material][]\" class=\"form-control custom-select select6 category-dropdown\" required >" +
                firstRowData + // Set the HTML content of the new row's dropdown
                "</select>" +
                "</td>" +
                "<td>" +
                "<input type=\"text\" name=\"cat[qty][]\" class=\"form-control qty\" value=\"0\" required onchange=\"updateAmount2($(this).closest('tr'))\">" +
                "</td>" +
                "<td>" +
                "<input type=\"text\" step=\"0.01\" name=\"cat[unit_price][]\" class=\"form-control unit_prices\" placeholder=\"unit_price\" value=\"0\">" +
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
        // Apply the uppercase transformation to all inputs with class 'uppercase-input'
        $('.toUpperCase').on('input', function() {
            this.value = this.value.toUpperCase();
        });
    });
</script>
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
@endsection