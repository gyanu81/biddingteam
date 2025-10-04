@extends('layouts.master')
@section('title')
Booked Stock
@endsection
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
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
    color: white; /* Ensure the text color is readable */
    border: 1px solid #ccc; /* Optional: Add a border */
}

.btn-green:hover {
    background-color: darkgreen; /* Slightly darker green for hover effect */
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
</style>
@endsection

@section('main-content')

<div class="main-container container-fluid">
    <!-- PAGE-HEADER -->
    <div class="breadcrumb">
        <ul>
                <form method="get" action="{{route('dispature')}}">
                    <div class="col-md 6" style="display: flex;width: fit-content;align-items: center;">
                        <span style="white-space: nowrap;font-weight:bolder">Select Date</span> &nbsp;&nbsp;
    
                        <input type="text" id="reportrange" class="form-control" style="width: 235px !important;" name="reportrange">
                        &nbsp;&nbsp;
                        <button class="btn btn-sm btn-success w-30">Submit</button>
                    </div>
                </form>  
            </li>
        </ul>
        &nbsp;&nbsp;
        <form action="{{ route('dispature') }}" method="GET">
            @csrf
            <input type="hidden" name="before" value="before">
            <button type="submit" class="btn btn-sm btn-success" style="width: 100px;">Before</button>
        </form>
        
    </div>
    <div id="responseMessage" class="alert d-none" role="alert"></div>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1 class="card-title mb-2" style="margin-left: 0px;">Pending Dispatch List</h1>
                    {{-- <a href="{{route('delivery')}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Delivery</a> --}}
                    {{-- <a href="{{route('final_dispatchget')}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Final Dispatch</a> --}}
               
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
                                            SS No.</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Weight</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Loading Station</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Delivery Station</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Dispatch Date</th> 
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Truck Details</th> 
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Truck Status</th>
                                            <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Payment Term</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                           Account Approval Status</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Action</th>   
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $sortedBookStock = collect($Book_Stock ?? [])->sortByDesc('created_at');
                                    @endphp
                                    @if ($sortedBookStock->count() > 0)
                                    @foreach ($sortedBookStock as $lead)  
                                    @php
                                    $bookingStockDate = \Carbon\Carbon::parse($lead->despatched_date);
                                    $todayDate = \Carbon\Carbon::now();
                                    
                                    // Calculate the difference in days
                                    $dateDifference = $todayDate->diffInDays($bookingStockDate);
    
                                    // Determine if the date difference is more than 7 days and the GRV_status is 'pending'
                                    $isDateOldAndPending = $dateDifference > 1 ;
                                    @endphp
                                    <tr style="background-color: {{ $isDateOldAndPending ? '#ffcccc':'' }}">
                                        
                                        <td> {{ $loop->iteration}}</td>
                                        {{-- <td></td> --}}
                                        <td>{{ $lead->invoice_number ?? 'Pending' }}  </br>  
                                            <?php
                                            if (isset($lead->created_at)) {
                                                echo date('d-m-Y', strtotime($lead->created_at));
                                            } else {
                                                echo '';
                                            }
                                            ?>
                                                &nbsp; &nbsp;</td>
                                        <td>{{ $lead->total_ton_Input ?? 'Pending' }}  </br>  
                                                    &nbsp; &nbsp;</td>
                                                    <td id="vendor-info" onclick="showVendorDetails()">
                                                        @php
                                                         $bookstock = App\Models\Book_Stock::where('Order_number', $lead->Order_number ?? '')->first();
                                                         
                                                         if ($bookstock) {
                                                             $ref = App\Models\Vendor::where('id', $bookstock->vendor_id ?? '')->first();
                                                             
                                                             if (!empty($ref)) {
                                                                 echo '<span id="vendorName" style="display:none;">' . $ref->vendor_name . '</span>';
                                                                echo '<span id="vendorPhone" style="display:none;">' . $ref->Phone . '</span>';
                                                                echo '<span id="vendorGst" style="display:none;">' . $ref->gst_number . '</span>';
                                                                  echo '<span id="vendorAddress" style="display:none;">' . $ref->Address . '</span>';
                                                                 echo $ref->vendor_name ;
                                                             } else {
                                                                 echo 'No Fectory Found';
                                                             }
                                                         } else {
                                                             echo 'No Book Stock Found';
                                                         }
                                                     @endphp
                                                     </td>
                                                      {{-- delivery --}}
                                                        <td id="customer-info" style="color: {{ $lead->customer_name != 'Pending' ? 'red' : 'green' }}">
                                                            Firm Name: {{ $lead->customer_name ?? 'Pending' }}<br>
                                                            Phone: {{ $lead->Phone ?? 'Pending' }}<br>
                                                            Address: {{ $lead->Address ?? 'Pending' }}<br>
                                                        </td>
                                                     <td>{{ $lead->despatched_date ?? 'Pending' }}  </br>
                                                     </td>
                                                    <td>
                                                        {{ $lead->vehicle_no ?? 'Pending' }} <br>
                                                        {{ $lead->Driver_Phone ?? 'Pending' }}<br>
                                                         {{ $lead->driver_info ?? 'Pending' }}
                                                    </td>
                                                    <td>{{ $lead->truck_status ?? 'Pending' }}  </br>
                                                    </td>

                                                    <td>
                                            @php
                                            $bookstock = App\Models\Book_Stock::where('Order_number', $lead->Order_number ?? '')->first();





                                            echo $bookstock->payment_term ;


                                            @endphp


                                        </td>
                                        <td style="background-color: {{ $lead->Account_status === 'Approve' ? 'white' : 'transparent' }}; color: {{ $lead->Account_status === 'Approve' ? 'green' : 'black' }}">
    {{ $lead->Account_status ?? 'Pending' }}
</td>

                                                    <td>
                                            {{-- <div class="g-2"> --}}

                                                 <a href="{{route('edit_dispatchget', [$lead->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Edit</a>
                                                {{-- &nbsp; &nbsp; --}}
                                                {{-- <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick" onclick="deletedata('delete-form-{{$lead->id}}')" data-id="delete-form-{{$lead->id}}" data-toggle="tooltip" data-placement="top" title="Want To Delete !!!">

                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post" action="{{route('delete_company',$lead->id)}}" id="delete-form-{{$lead->id}}">
                                                        @csrf
                                                    </form>
                                                </a><br> --}}

                                            {{-- </div> --}}
                                        </td>
                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="8">No record found</td>
                                    </tr>
                                    @endif
                                     <!-- Modal for Vendor Details -->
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

                                    <!-- Modal for Customer Details -->
                                    <div class="modal fade" id="customerModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="customerModalLabel">Party Details</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p id="customerDetails">Loading...</p>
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

                                        function showCustomerDetails() {
                                            const customerName = document.getElementById('customerName')?.innerText || 'No Customer Found';
                                            const customerPhone = document.getElementById('customerPhone')?.innerText || 'No Phone Available';
                                            const customerGst = document.getElementById('customerGst')?.innerText || 'No GST Available';
                                            const customerAddress = document.getElementById('customerAddress')?.innerText || 'No Address Available';

                                            const details = `
                                                Name: ${customerName}<br>
                                                Phone: ${customerPhone}<br>
                                                GST: ${customerGst}<br>
                                                Address: ${customerAddress}
                                            `;
                                            document.getElementById('customerDetails').innerHTML = details;

                                            // Show the modal
                                            $('#customerModal').modal('show');
                                        }
                                    </script>

                                </tbody>






                            </table>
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

    <!-- ROW-4 -->
    <div class="row">
        <div class="col-12 col-sm-12">

        </div>
    </div>
</div>

@endsection

@section('bottom-js')
<script src="{{asset('assets/js/vendor/echarts.min.js')}}"></script>
<script src="{{asset('assets/js/es5/echart.options.min.js')}}"></script>
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/vendor/select2.min.js')}}"></script>

<script src="{{asset('assets/js/es5/dashboard.v2.script.js')}}"></script>

<script src="{{asset('js/moment.min.js')}}"></script>

<script src="{{asset('js/daterangepicker.min.js')}}"></script>
<script>
    $(document).ready(function() {
        // Initialize DataTables with custom search box position
        $('#data-table').DataTable({
            "dom": '<"top"lfr>t<"bottom"ip>'
        });
    });
</script>
<!-- page script -->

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


@endsection