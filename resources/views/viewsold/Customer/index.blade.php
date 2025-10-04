@extends('layouts.master')
@section('title')
Customer
@endsection
@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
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
</style>
@endsection

@section('main-content')

<div class="main-container container-fluid">
    <!-- PAGE-HEADER -->
    <!--<div class="page-header">-->
    <!--    <h1 class="page-title"></h1>-->
    <!--    <div>-->
    <!--        <ol class="breadcrumb">-->
    <!--            <li class="breadcrumb-item"><a href="">Home</a></li>-->
    <!--            <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="">Customer</a>-->
    <!--            </li>-->
    <!--        </ol>-->
    <!--    </div>-->
    <!--</div>-->
    <div id="responseMessage" class="alert d-none" role="alert"></div>
   
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Party List</h3>
                    <a href="{{ route('add_customer_dashboard') }}" class="btn btn-primary">Add Party(Customer)</a>




                </div>
                </br>



                <!-- Add Lead Modal -->
                <div class="modal fade" id="addLeadModal" tabindex="-1" role="dialog" aria-labelledby="addLeadModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addLeadModalLabel">Add Party</h5>
                                <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="addLeadForm" method="POST" action="{{route('add_customer_post')}}">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col s12 m6">
                                            <!-- Vendor Name -->
                                            <div class="form-group">
                                                <label for="customer_name">Party Name</label>
                                                <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                                            </div>
                                        </div>
                                        <div class="col s12 m6">
                                            <!-- Vendor ID -->
                                            <div class="form-group">
                                                <label for="Email">Email</label>
                                                <input type="email" class="form-control" id="Email" name="Email">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col s12 m6">
                                            <!-- GST Number -->
                                            <div class="form-group">
                                                <label for="gst_number">GST Number</label>
                                                <input type="text" class="form-control" id="gst_number" name="gst_number" required>
                                            </div>
                                        </div>
                                        <div class="col s12 m6">
                                            <!-- Phone -->
                                            <div class="form-group">
                                                <label for="Phone">Phone</label>
                                                <input type="text" class="form-control" id="Phone" name="Phone">
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group col">
                                        <div class="row">
                                            <div class="form-group col">
                                                <label for="State">State</label> <span class="text-danger"></span>
                                                <select id="State" name="state" class="form-control " required>
                                                    <option>Select your State</option>
                                                    @foreach($State_Name as $list)
                                                    <option value="{{$list->State_Name}}">{{$list->State_Name}}</option>
                                                    @endforeach
                                                </select>
                                                @if($errors->has('State'))
                                                <div class="text-danger">
                                                    {{$errors->first('State')}}
                                                </div>
                                                @endif
                                            </div>

                                            <div class="form-group col">
                                                <label for="District_Name">District</label> <span class="text-danger"></span>
                                                <select id="District_Name" name="district" class="form-control ">
                                                    <option>Select your District</option>
                                                </select>
                                                @if($errors->has('District_Name'))
                                                <div class="text-danger">
                                                    {{$errors->first('District_Name')}}
                                                </div>
                                                @endif
                                            </div>





                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col s12">
                                            <!-- Address -->
                                            <div class="form-group">
                                                <label for="Address">Address</label>
                                                <textarea class="form-control" id="Address" name="Address" rows="3"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="row">
                                        <div class="col s12 m6">
                                            <!-- Status -->
                                            <div class="form-group">
                                                <label for="Status">Status</label>
                                                <select id="Status" name="Status" class="form-control" required>
                                                    <option value="">Select Status</option>
                                                    <option value="Active">Active</option>
                                                    <option value="Deactive">Deactive</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div> --}}

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Add Party</button>
                                </div>
                        </div>

                        </form>
                    </div>
                </div>



                <div class="tab-content">
                    <div class="tab-pane active" id="tab5">
                        <div class="table-responsive">
                            <table id="data-table" class="table table-bordered text-nowrap mb-0">


                                <thead class="border-top">
                                    <tr style="background-color:#438fd6;">
                                        <th width="10" style="color: white;" class="bg-transparent border-bottom-0">
                                            Sl. No</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Party ID</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Party Name</th>

                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Phone</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                        whatsapp Number</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            State</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            District</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Address</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            KYC Status</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Actions </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($customer ?? []) > 0)
                                    @foreach ($customer as $vendor)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $vendor->customer_id ?? '' }}</td>
                                        <td>{{ $vendor->customer_name ?? '' }}</td>

                                        <td>{{ $vendor->Phone ?? '' }}</td>
                                        <td>{{ $vendor->Whatsapp_No ?? '' }}</td>
                                        <td>{{ $vendor->state ?? '' }}</td>
                                        <td>{{ $vendor->district ?? '' }}</td>
                                        <td>{{ $vendor->Address ?? '' }}</td>
                                        <td class="{{ $vendor->kycRequired == 'yes' ? 'bg-success text-white' : 'bg-danger text-white' }}">
                                            @if($vendor->kycRequired == 'yes')
                                            KYC Done
                                            @else
                                            Pending
                                            @endif
                                        </td>


                                        <td>
                                            <div class="g-2">
                                                @if($vendor->kycRequired == 'yes')
                                                <a href="{{ route('edit_customer', [$vendor->id]) }}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                    <span class="i-edit fs-14"></span>Edit
                                                </a>
                                                &nbsp; &nbsp;
                                                <a href="{{ route('view_Coustomer', [$vendor->id]) }}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="View">
                                                    <span class="i-edit fs-14"></span>View
                                                </a>
                                                @else
                                                <a href="{{ route('edit_customer', [$vendor->id]) }}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit">
                                                    <span class="i-edit fs-14"></span>Edit
                                                </a>
                                                @endif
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
<script>
    $(document).ready(function() {
        // Initialize DataTables with custom search box position
        $('#data-table').DataTable({
            "dom": '<"top"lfr>t<"bottom"ip>'
        });
    });
</script>
<script src="{{ asset('js/sweetalert2.min.js') }}"></script>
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


<script>
    jQuery(document).ready(function() {
        jQuery('#State').change(function() {
            let d_name = jQuery(this).val();
            jQuery('#Panchayat_Name').html('<option>Select your Panchayat</option>')
            jQuery('#Village_Name').html('<option>Select your Village</option>')
            jQuery.ajax({
                url: "{{route('getAll_District')}}",
                type: 'POST',
                data: 'd_name=' + d_name + '&_token={{csrf_token()}}',
                success: function(result) {
                    jQuery('#District_Name').html(result)
                }
            });
        });

    });
</script>
@endsection