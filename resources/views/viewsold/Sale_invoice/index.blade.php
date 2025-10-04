@extends('layouts.master')

@section('page-css')

<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/styles/vendor/select2.min.css')}}">
<link href="{{asset('css/daterangepicker.css')}}" rel="stylesheet">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.js"></script>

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
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<style>
    .custom-container {
        display: flex;
        align-items: center;
    }
    .custom-container > div {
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
</style>
<style>
    #excel {

        position: relative;

        right: 0;

    }
</style>
@endsection
@section('main-content')
<div class="row">
<div class="breadcrumb">
    <ul>

        <li>
            
            <form method="get" action="{{route('sale_soudabydate')}}" id="dateForm">

                <div style="display: flex;width: fit-content;align-items: center;">

                    <span style="white-space: nowrap;font-weight:bolder">Select Date</span> &nbsp;&nbsp;

                    <input type="text" id="reportrange" class="form-control" style="width: 235px !important;" name="reportrange">
                    &nbsp;&nbsp;

                    <button class="btn btn-sm btn-success w-30">Submit</button>

                    &nbsp;&nbsp;
            </form>
            <br />
            <div id="excel"></div>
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
{{-- <div class="breadcrumb">
    <ul>
        <li>
            <div class="container">
                <div class="row custom-container">
                    <div class="col-md-3">
                        <form method="get" action="{{ route('customer_id') }}" id="vendorForm">
                            <div class="form-container">
                                <span>Select Party</span>&nbsp;&nbsp;
                                <select style="width: 150px" name="customer_id" class="form-control" id="customer_id" onchange="submitForm()">
                                    <option value="">Select Party</option>
                                    @foreach($Customer as $Customers )
                                    <option value="{{ $Customers->id}}">
                                        {{ $Customers->id }} - {{ $Customers->customer_name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-3">
                        <h3 class="card-title">Total Sale : 0</h3>
                    </div>
                    <div class="col-md-3">
                        <h3 class="card-title">Total Dispatch : 0</h3>
                    </div>
                    <div class="col-md-3">
                        <h3 class="card-title">Total Remaining : 0</h3>
                    </div>
                </div>
            </div>
        
            <script>
                function submitForm() {
                    $('#vendorForm').submit();
                }
            </script>
           
        </li>
    </ul>
   
</div> --}}
</div>


<div class="separator-breadcrumb border-top"></div>
<div class="row">
    <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Sauda Sale List</h3>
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
                                        SS Date & No</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Size no & date</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Source</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Desination</th>   
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                         Dispatch Status</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Delivery Status</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        GRV Status </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($book_stockitem ?? []) > 0)
                                @foreach ($book_stockitem as $lead)
                                @php
                                $bookingStockDate = \Carbon\Carbon::parse($lead->booking_Stock_date);
                                $todayDate = \Carbon\Carbon::now();
                                
                                // Calculate the difference in days
                                $dateDifference = $todayDate->diffInDays($bookingStockDate);

                                // Determine if the date difference is more than 7 days and the GRV_status is 'pending'
                                $isDateOldAndPending = $dateDifference > 7 || $lead->GRV_status == 'pending';
                                $isGRVDone = $lead->GRV_status == 'done';
                                @endphp
                                <tr style="background-color: {{ $isDateOldAndPending ? '#ffcccc' : ($isGRVDone ? '#ccffcc' : 'transparent') }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                       @php
                                        // Fetch the book stock entry based on the order number
                                        $bookstock = App\Models\Book_Stock::where('Order_number', $lead->Order_number ?? '')->first();
                                        
                                        // Check if bookstock is found before proceeding
                                        // if ($bookstock) {
                                        //     // Fetch the customer based on the customer ID from bookstock
                                        //     $ref = App\Models\Customer::where('customer_id', $bookstock->customer_id ?? '')->first();
                                            
                                        //     // Check if the customer record is found
                                        if (!empty($bookstock)) {
                                            echo $bookstock->Order_number . '<br>';
                                            echo 'Date : ';
                                            echo $bookstock->booking_Stock_date ? date('d/m/y', strtotime($bookstock->booking_Stock_date)) : 'Date' . '<br>';
                                        } else {
                                            echo 'No Customer Found';
                                        }
                                    @endphp

                                    </td>

                                    <td>
                                        @php
                                            if (!empty($lead)) {
                                                echo $lead->invoice_number . '<br>';
                                                echo 'Date : ' . $lead->created_at->format('d-m-Y') . '<br>';
                                            } else {
                                                echo 'No Customer Found';
                                            }
                                        
                                    @endphp
                                    </td>
                                   
                                    <td>
                                        @php
                                        // Fetch the book stock entry based on the order number
                                        $bookstock = App\Models\Book_Stock::where('Order_number', $lead->Order_number ?? '')->first();
                                        
                                        // Check if bookstock is found before proceeding
                                        if ($bookstock) {
                                            // Fetch the customer based on the customer ID from bookstock
                                            $ref = App\Models\Vendor::where('id', $bookstock->vendor_id ?? '')->first();
                                            
                                            // Check if the customer record is found
                                            if (!empty($ref)) {
                                                echo $ref->vendor_name . '<br>';
                                                // Uncomment to display more details if needed
                                                echo $ref->Address ;
                                            } else {
                                                echo 'No Customer Found';
                                            }
                                        } else {
                                            echo 'No Book Stock Found';
                                        }
                                    @endphp
                                    </br>
                                    </td>
                                    <td>
                                        @php
                                        // Fetch the book stock entry based on the order number
                                        $bookstock = App\Models\Book_Stock::where('Order_number', $lead->Order_number ?? '')->first();
                                        
                                        // Check if bookstock is found before proceeding
                                        if ($bookstock) {
                                            // Fetch the customer based on the customer ID from bookstock
                                            $ref = App\Models\Customer::where('customer_id', $bookstock->customer_id ?? '')->first();
                                            
                                            // Check if the customer record is found
                                            if (!empty($ref)) {
                                                echo $ref->customer_name . '<br>';
                                                // Uncomment to display more details if needed
                                                echo $ref->Address;
                                            } else {
                                                echo 'No Customer Found';
                                            }
                                        } else {
                                            echo 'No Book Stock Found';
                                        }
                                    @endphp
                                    </br>
                                    </td>
                                    <td>
                                        <div style="color: {{ $lead->Dispatcher_status == 'pending' ? 'red' : ($lead->Dispatcher_status == 'done' ? 'green' : ($lead->Dispatcher_status == 'processing' ? 'blue' : 'black')) }}">
                                            <strong>{{ strtoupper($lead->Dispatcher_status ?? '') }}</strong>
                                        </div>
                                        <div>
                                             {{ isset($lead->despatched_date) ? date('d-m-Y', strtotime($lead->despatched_date)) : '' }}
                                        </div>
                                        
                                        
                                    </td>
                                    <td>
                                    <div style="color: {{ $lead->deliver_status == 'pending' ? 'red' : ($lead->deliver_status == 'done' ? 'green' : ($lead->deliver_status == 'processing' ? 'blue' : 'black')) }}">
                                           <strong>{{ strtoupper($lead->deliver_status ?? '') }}</strong>
                                        </div>
                                        <div>
                                             {{ isset($lead->deliver_date) ? date('d-m-Y', strtotime($lead->deliver_date)) : '' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div style="color: {{ $lead->GRV_status == 'pending' ? 'red' : ($lead->GRV_status == 'done' ? 'green' : ($lead->GRV_status == 'processing' ? 'blue' : 'black')) }}">
                                          <strong> {{ strtoupper($lead->GRV_status ?? '') }}</strong>
                                        </div>
                                        <div>
                                            {{ isset($lead->grv_date) ? date('d-m-Y', strtotime($lead->grv_date)) : '' }}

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
                    </div>
                </div>
            </div>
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

<script src="{{asset('js/datatables.min.js')}}"></script>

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

    

@endsection