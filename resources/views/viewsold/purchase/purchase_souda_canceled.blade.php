@extends('layouts.master')

@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/styles/vendor/select2.min.css')}}">
<link href="{{asset('css/daterangepicker.css')}}" rel="stylesheet">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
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
@endsection
@section('main-content')
<div class="row">
    <div class="breadcrumb">
        <ul>

            <li>

                <form method="get" action="{{route('purchase_souda_canceled')}}" id="dateForm">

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
                        <form method="get" action="{{route('purchase_souda_canceled')}}" id="vendorForm">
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
                <h3 class="card-title mb-0">Souda Purchase Canceled List</h3>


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
                                        Rate /Ton</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Cancellation Reason</th>
                                    <th style="color: white;" class="bg-transparent border-bottom-0">
                                        Status</th>
                             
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
                                        echo 'No Factory Found';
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
                                 
                                    <td>@php
                                        $ref = App\Models\StockItem::where('stock_id', $lead->id)->first();
                                        if(!empty($ref)){
                                        echo $ref->unit_price ;
                                        }
                                        else{
                                        echo ('No Basic Price Found');
                                        }
                                        @endphp</td>

                                        <td>{{ $lead->cancellation_reason ?? '' }}</td>
                                    <td>{{ $lead->purchase_status ?? '' }}</td>
                                 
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



@endsection