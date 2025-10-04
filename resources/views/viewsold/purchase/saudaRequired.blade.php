@extends('layouts.master')

@section('page-css')


<link rel="stylesheet" href="{{asset('assets/styles/vendor/select2.min.css')}}">
<link href="{{asset('css/daterangepicker.css')}}" rel="stylesheet">
<style>


</style>
<style>
    /* Card hover effect */
    .card:hover .card-body {
        background-color: #e6e6e6;
        /* Change the background color on hover */
    }

    #excel {

        position: relative;

        right: 0;

    }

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

    .table-responsive::-webkit-scrollbar {
        width: 10px;
    }

    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .table-responsive::-webkit-scrollbar-thumb {
        background: #000000;
    }

    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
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
                <div class="container">
                    <div class="row custom-container">
                        <div class="col-md-3">
                            <form method="get" action="{{ route('saudaRequired') }}" id="vendorForm">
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
                <h3 class="card-title mb-0">Souda Required List</h3>
            </div>
            </br>
            <div class="tab-content">
                <div class="tab-pane active" id="tab5">
                    <div class="table-responsive">
                        <table id="data-table" class="table table-bordered text-nowrap mb-0">
                            <thead class="border-top">
                                <tr style="background-color:#438fd6;">
                                    <th width="10" style="color: white;" class="bg-transparent border-bottom-0">Sl. No</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">SS No.</br>SS Date</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">Factory Name</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">Categories Name</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">Sale Information</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">Quantity(Ton)</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">Basic Price /Ton</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">Actions </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($Stockss ?? []) > 0)
                                @foreach ($Stockss as $lead)
                                <tr>
                                    <td>{{ $loop->iteration}}</td>
                                    <td>{{ $lead->Order_number ?? 'Order No' }}</br>{{ $lead->booking_Stock_date ?? 'date' }}</td>
                                    <td id="vendor-info" onclick="showVendorDetails()">
                                        @php
                                        $ref = App\Models\Vendor::where('id', $lead->vendor_id ?? '')->first();
                                        if (!empty($ref)) {
                                        echo '<span id="vendorName" style="display:none;">' . $ref->vendor_name . '</span>';
                                        echo '<span id="vendorPhone" style="display:none;">' . $ref->Phone . '</span>';
                                        echo '<span id="vendorGst" style="display:none;">' . $ref->gst_number . '</span>';
                                        echo '<span id="vendorAddress" style="display:none;">' . $ref->Address . '</span>';
                                        echo '<button class="btn btn-yellow btn-large-bold">' . $ref->vendor_name . '</button>';
                                        } else {
                                        echo 'No Customer Found';
                                        }
                                        @endphp
                                    </td>
                                    <td> @php
                                        $vendor = App\Models\Categories::where('id', $lead->Categories_id ?? '')->first();
                                        if (!empty($vendor)) {
                                        echo '<span>' . $vendor->Categories_name . '</span><br>';

                                        } else {
                                        echo 'No Vendor Found';
                                        }
                                        @endphp</td>
                                    <td id="buyer-info-{{ $lead->id }}" onclick="showDetails({{ $lead->id }})">
                                        @php
                                        $company = App\Models\Company::where('id', $lead->company_id ?? '')->first();
                                        echo 'Seller Name: <span>' . ($company->company_name ?? 'No Company Found') . '</span><br>';
                                        $customer = App\Models\Customer::where('customer_id', $lead->customer_id ?? '')->first();

                                        if (!empty($customer)) {
                                        echo '<span id="customerName-' . $lead->id . '" style="display:none;">' . $customer->customer_name . '</span>';
                                        echo '<span id="customerPhone-' . $lead->id . '" style="display:none;">' . $customer->Phone . '</span>';
                                        echo '<span id="customerGst-' . $lead->id . '" style="display:none;">' . $customer->gst_number . '</span>';
                                        echo '<span id="customerAddress-' . $lead->id . '" style="display:none;">' . $customer->Address . '</span>';

                                        echo 'Buyer Name: <span class="btn btn-yellow btn-large-bold">' . ($customer->customer_name ?? 'No Customer Found') . '</span>';
                                        } else {
                                        echo '<button class="btn btn-yellow btn-large-bold">No Customer Found</button>';
                                        }
                                        @endphp
                                    </td>


                                    <td>{{ $lead->qty ?? '' }}</td>
                                    <td>
    {{ isset($lead->unit_price) ? $lead->unit_price - 500: '' }}
</td>
                                    <td>
                                        <div class="g-2">
                                            <a href="{{route('purchaseSauda', [$lead->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Sauda</br>Purchase</a>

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
                                <!-- Modal for additional details -->
                                <div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="detailsModalLabel">Buyer Details</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body" id="detailsContent">
                                                Loading...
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
                                <script>
                                    function showDetails(leadId) {
                                        const customerName = document.getElementById('customerName-' + leadId)?.innerText || 'No Customer Found';
                                        const customerPhone = document.getElementById('customerPhone-' + leadId)?.innerText || 'N/A';
                                        const customerGst = document.getElementById('customerGst-' + leadId)?.innerText || 'N/A';
                                        const customerAddress = document.getElementById('customerAddress-' + leadId)?.innerText || 'N/A';

                                        const details = `
            <p>Buyer Name: ${customerName}</p>
            <p>Phone: ${customerPhone}</p>
            <p>GST: ${customerGst}</p>
            <p>Address: ${customerAddress}</p>
        `;

                                        document.getElementById('detailsContent').innerHTML = details;

                                        // Show the modal
                                        $('#detailsModal').modal('show');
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
</div>
<!-- ROW-2 END -->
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
            buttons: [{
                extend: 'excel',
                text: '<i class="i-File-Excel"></i> Export Excel',
                className: 'btn text-white btn-success',
                exportOptions: {}
            }, ]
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
        // Initialize DataTables with custom search box position
        $('#data-table').DataTable({
            "dom": '<"top"lfr>t<"bottom"ip>'
        });
    });
</script>
@endsection