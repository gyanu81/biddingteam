@extends('layouts.master')
@section('title')
Booked Stock
@endsection
@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/styles/vendor/select2.min.css')}}">
<link href="{{asset('css/daterangepicker.css')}}" rel="stylesheet">
<style>


</style>
<style>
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

    .big-icon {
        font-size: 14px;
        /* Adjust the font size as needed */
        background-color: purple;
        /* Set the background color to yellow */
    }
</style>
@endsection

@section('main-content')

<div class="main-container container-fluid">
         {{-- PAGE-HEADER  --}}
   <div class="page-header">
       <h1 class="page-title"></h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="dispature">Back</a>
               </li>
            </ol>
        </div>
   </div>
    <!-- PAGE-HEADER -->
    <div class="breadcrumb">
        <ul>
            <li>
                <form method="get" action="{{route('dispature')}}">
                    <div style="display: flex;width: fit-content;align-items: center;">
                        <span style="white-space: nowrap;font-weight:bolder">Select Date</span> &nbsp;&nbsp;
    
                        <input type="text" id="reportrange" class="form-control" style="width: 235px !important;" name="reportrange">
                        &nbsp;&nbsp;
                        <button class="btn btn-sm btn-success w-30">Submit</button>
                    </div>
    
                </form>
            </li>
        </ul>
    </div>
    <div id="responseMessage" class="alert d-none" role="alert"></div>
    <!-- <a href="{{ route('add_leads') }}" class="btn btn-info"> Add Member<i class="side-menu__icon fe fe-plus"></i></a> -->
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1 class="card-title mb-0">Final Pending Dispatch List</h1>
                    {{-- <a href="{{route('delivery')}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Delivery</a> --}}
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
                                            Invoice</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Weight</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Source</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Destination</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Dispatch Date</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Vehicle No.</th> 
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Driver info</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Action</th>   
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($Book_Stock ?? []) > 0)
                                    @foreach ($Book_Stock as $lead)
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
                                        <td>{{ $lead->invoice_number ?? 'Empty' }}  </br> 
                                            <?php
                                            if (isset($lead->created_at)) {
                                                echo date('d-m-Y', strtotime($lead->created_at));
                                            } else {
                                                echo '';
                                            }
                                            ?> 
                                                &nbsp; &nbsp;</td>
                                        <td>{{ $lead->total_ton_Input ?? 'Empty' }}  </br>  
                                                    &nbsp; &nbsp;</td>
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
                                                    echo  $ref->state . ', ';
                                                    echo  $ref->district ;
                                                    // echo 'GST: ' . $ref->gst_number;
                                                } else {
                                                    echo 'No Customer Found';
                                                }
                                            } else {
                                                echo 'No Book Stock Found';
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
                                            $ref = App\Models\Customer::where('customer_id', $bookstock->customer_id ?? '')->first();
                                            // Check if the customer record is found
                                            if (!empty($ref)) {
                                                echo $ref->customer_name . '<br>';
                                                echo  $ref->state . ', ';
                                                    echo  $ref->district ;
                                                // echo 'GST: ' . $ref->gst_number;
                                            } else {
                                                echo 'No Customer Found';
                                            }
                                        } else {
                                            echo 'No Book Stock Found';
                                        }
                                        @endphp
                                        </td>
                                        <td>{{ $lead->despatched_date ?? 'Empty' }}  </br>
                                        <td>
                                            {{ $lead->vehicle_no ?? 'Empty' }}  
                                        </td>
                                        <td>
                                            {{ $lead->driver_info ?? 'Empty' }}  
                                        </td>
                                        </td>
                                        <td>
                                            <div class="g-2">

                                                 <a href="{{route('edit_dispatchgetfinal', [$lead->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Edit</a>
                                                {{-- &nbsp; &nbsp;
                                                    <a href="{{route('dispature_final', [$lead->id])}}"  class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="submit"><span class="i-edit fs-14"></span>Submit</a>
                                                </a><br>  --}}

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
<script>
    function deletedata(A) {
        $id = '#' + A;
        $('body').removeClass('timer-alert');
        swal({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0CC27E',
            cancelButtonColor: '#FF586B',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            confirmButtonClass: 'btn btn-success mr-5',
            cancelButtonClass: 'btn btn-danger',
            buttonsStyling: false
        }).then(function() {
            $($id).submit();
        }, function(dismiss) {
            if (dismiss === 'cancel') {

            }
        })
    }
</script>






<script src="{{ asset('assets/js/vendor/datatables.min.js') }}"></script>
<!-- page script -->

<script>
    var table = $('#ul-contact-list').DataTable({
        "sDom": 'Rfrtlip'
    });
    var buttons = new $.fn.dataTable.Buttons(table, {
        buttons: [
            'excelHtml5',
        ]
    }).container().appendTo($('#buttons'));


    // Open Edit Medication Modal
    $('body').on('click', '.edit-btn', function() {
        var medicationId = $(this).data('medication-id');
        var item_code = $(this).data('item_code');
        var product_name = $(this).data('product_name');
        var size = $(this).data('size');
        var unit = $(this).data('unit');
        var description = $(this).data('description');
        var barcode = $(this).data('barcode');
        var stockQuantity = $(this).data('stock-quantity');
        var mrp = $(this).data('mrp');
        var msp = $(this).data('msp');
        var mfg = $(this).data('mfg');
        var discount = $(this).data('discount');
        var expiryDate = $(this).data('expiry-date');
        var status = $(this).data('status');
        var route = $(this).data('route');

        $('#medication_id').val(medicationId);
        $('#edit_item_code').val(item_code);
        $('#edit_name').val(product_name);
        $('#edit_size').val(size);
        $('#edit_unit').val(unit);
        $('#edit_description').val(description);
        $('#edit_barcode').val(barcode);
        $('#edit_stock_quantity').val(stockQuantity);
        $('#edit_mrp').val(mrp);
        $('#edit_msp').val(msp);
        $('#edit_mfg').val(mgp);
        $('#edit_discount').val(discount);
        $('#edit_expiry_date').val(expiryDate);
        $('#edit_status').val(status);

        $('#editMedicationModal').modal('show');
        $('#editMedicationModal form').attr('action', route);
    });
</script>

<script src="{{ asset('js/select2.js') }}"></script>
<script type="text/javascript">
    $("#patient_name").select2({
        "placeholder": "Select Patient"
    });
    $("#doctor").select2({
        "placeholder": "Select Doctor"
    });
</script>
<script>
    $(document).ready(function() {
        // Bind the updateAmount function to both quantity and unit price inputs
        $(document).on('change', 'select[name="goods[qty][]"], input[name="goods[unit_price][]"]', function() {
            updateAmount($(this).closest('tr'));
        });

        // Add item button click handler
        $("#stockitem").click(function() {
            $("#shipment").append(
                "<tr>\n" +
                "<td>" +
                "<select name=\"goods[material][]\" class=\"form-control select2\" required onchange=\"updateAmount($(this).closest('tr'))\" style=\"-webkit-appearance: auto\">\n" +
                "<option value=\"\">Select Product Name.</option>\n" +
                "@foreach($product as $medi)\n" +
                "<option value=\"{{ $medi->id }}\" data-price=\"{{ $medi->Product_price }}\">{{ $medi->Product_name }}--MRP{{ $medi->Product_price }}</option>\n" +
                "@endforeach\n" +
                "</select>" +
                "</td>" +
                "<td>" +
                "<input type=\"number\" step=\"0.01\" name=\"goods[unit_price][]\" class=\"form-control unit_price\" placeholder=\"unit_price\" value=\"0\">" +
                "</td>" +
                "<td>" +
                "<select name=\"goods[qty][]\" class=\"form-control qty\" required onchange=\"updateAmount($(this).closest('tr'))\">\n" +
                "@for ($i = 1; $i <= 20; $i++)\n" +
                "<option value=\"{{ $i }}\">{{ $i }}</option>\n" +
                "@endfor\n" +
                "</select>" +
                "</td>" +
                "<td>" +
                "<input type=\"number\" step=\"0.01\" name=\"goods[amt][]\" class=\"form-control amount\" placeholder=\"Amount\" value=\"0\">" +
                "</td>" +
                "<td><button type=\"button\" onclick=\"removetltp(event)\" class=\"btn btn-danger big-icon\" data-toggle=\"tooltip\" data-placement=\"left\" title=\"Remove Item\"><i class=\"fa fa-trash\"></i> Delete</button></td>\n" +

                "</tr>"
            );
            $(".select2").select2();
            $(".stockbadge").tooltip();
        });

    });


    // Function to update amount and total amount
    function updateAmount(row) {
        const quantityInput = row.find('select[name="goods[qty][]"]');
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
        calcTotalAmount();
    }

    // Function to calculate total amount
    function calcTotalAmount() {
        let totalAmount = 0;
        $('input[name="goods[amt][]"]').each(function() {
            totalAmount += parseFloat($(this).val());
        });
        $('#amount').text(totalAmount.toFixed(2));
        $('#totalamount').val(totalAmount.toFixed(2));
    }

    //

    //Function to remove table row
    function removetltp(event) {
        $(event.target).closest('tr').remove();
        calcTotalAmount();
    }


    function calc() {
        let value = 0;
        $('.amount').each(function() {
            value += parseFloat($(this).val());
        })
        $("#amount").html(value.toFixed(2));
        $("#totalamount").val(value.toFixed(2));
    }

    $(".select2").select2();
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


@endsection