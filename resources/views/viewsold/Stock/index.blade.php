@extends('layouts.master')
@section('title')
Stock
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
    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title"></h1>
        <div>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="">Stock</a>
                </li>
            </ol>
        </div>
    </div>
    <div id="responseMessage" class="alert d-none" role="alert"></div>
    <!-- <a href="{{ route('add_leads') }}" class="btn btn-info"> Add Member<i class="side-menu__icon fe fe-plus"></i></a> -->
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Stock List</h3>
                    <a href="#" class="btn btn-info" id="addLeads" data-toggle="modal" data-target="#addLeadModal">
                        Add Stock <i class="side-menu__icon fe fe-plus"></i>
                    </a>




                </div>
                </br>



                <!-- Add Lead Modal -->
                <div class="modal fade" id="addLeadModal" tabindex="-1" role="dialog" aria-labelledby="addLeadModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addLeadModalLabel">Add Stock</h5>
                                <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="addLeadForm" method="POST" action="{{route('add_Stock_post')}}">
                                @csrf
                                <div class="modal-body">

                                    <div class="row">
                                        <div class="col s12 m4">
                                            <div class="form-group">

                                                <label for="Stock_date">PO No</label>
                                                <input type="text" class="form-control" id="Stock_date" name="Stock_date" required>
                                            </div>
                                        </div>
                                        <div class="col s12 m6">
                                            <!-- Product Size -->
                                            <div class="form-group">
                                                <label for="Stock_date">PO date</label>
                                                <input type="date" class="form-control" id="Stock_date" name="Stock_date" required>
                                            </div>
                                        </div>
                                        <div class="col s12 m4">
                                            <div class="form-group">

                                                <label for="Stock_date">GRV No</label>
                                                <input type="text" class="form-control" id="Stock_date" name="Stock_date" required>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">

                                        <div class="form-group col">
                                            <label for="vendor_id"> Name of Supplier</label> <span class="text-danger"></span>
                                            <select id="vendor_id" name="vendor_id" class="form-control " required>
                                                <option>Select your vendor_name</option>
                                                @foreach($Vendor as $list)
                                                <option value="{{$list->id}}">{{$list->vendor_name}}</option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('Product_id'))
                                            <div class="text-danger">
                                                {{$errors->first('Product_id')}}
                                            </div>
                                            @endif
                                        </div>

                                        <div class="col s12 m6">
                                            <!-- Product Size -->
                                            <div class="form-group">
                                                <label for="Stock_date">Date of Receipt of Material at site</label>
                                                <input type="date" class="form-control" id="Stock_date" name="Stock_date" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col s12 m4">
                                            <div class="form-group">

                                                <label for="Stock_date">Invoice No</label>
                                                <input type="text" class="form-control" id="Stock_date" name="Stock_date" required>
                                            </div>
                                        </div>
                                        <div class="col s12 m6">
                                            <!-- Product Size -->
                                            <div class="form-group">
                                                <label for="Stock_date">Invoice date</label>
                                                <input type="date" class="form-control" id="Stock_date" name="Stock_date" required>
                                            </div>
                                        </div>
                                        <div class="col s12 m4">
                                            <div class="form-group">

                                                <label for="Stock_date">Custome Duty</label>
                                                <input type="text" class="form-control" id="Stock_date" name="Stock_date" required>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col s12 m6">
                                            <div class="form-group">

                                                <label for="Stock_date">E Way Bill No</label>
                                                <input type="text" class="form-control" id="Stock_date" name="Stock_date" required>
                                            </div>
                                        </div>

                                        <div class="col s12 m6">
                                            <div class="form-group">

                                                <label for="Stock_date">Truck No</label>
                                                <input type="text" class="form-control" id="Stock_date" name="Stock_date" required>
                                            </div>
                                        </div>

                                    </div>
                                    <table class="table table-bordered" id="shipment">
                                        <tr>
                                            <th class="text-center" colspan="4">



                                                Product Details
                                            </th>
                                            <th><a class="btn btn-outline-success" id="stockitem" data-toggle="tooltip" data-placement="right" data-original-title="Add Item">+ Add Item</a>
                                            </th>
                                        </tr>
                                        <tr>

                                            <th>Description of items.</th>

                                            <th>Unit Price</th>
                                            <th>Quantity</th>
                                            <th width="150">Amount</th>
                                            <th width="10"></th>
                                        </tr>
                                        <tr>

                                            <td>
                                                <select name="goods[material][]" class="form-control select2" required style="-webkit-appearance: auto" onchange="updateAmount(this)">
                                                    <option value="">Select Product Name.</option>
                                                    @foreach($product as $medi)
                                                    <option value="{{ $medi->id }}" data-price="{{ $medi->Product_name }}">{{ $medi->Product_name }}--MRP{{ $medi->Product_price }}</option>
                                                    @endforeach
                                                </select>
                                            </td>


                                            <td><input type="number" step="0.01" name="goods[unit_price][]" class="form-control unit_price" placeholder="unit_price" value="0"></td>
                                            <td>
                                                <select name="goods[qty][]" class="form-control qty" required onchange="updateAmount(this)">
                                                    @for ($i = 1; $i <= 20; $i++) <option value="{{ $i }}">{{ $i }}</option>
                                                        @endfor
                                                </select>
                                            </td>
                                            <td><input type="number" step="0.01" name="goods[amt][]" class="form-control amount" placeholder="Amount" value="0"></td>
                                            <td></td>
                                        </tr>
                                    </table>
                                    <strong class="text-right font-weight-bolder">Total: <span id="amount">0.00</span> /-</strong>
                                    <div>
                                        <br>
                                        <input type="hidden" name="amount" value="0" id="totalamount">

                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Add Stock</button>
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
                                            Product Name</th>





                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Company</th>




                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            vendor_id</th>


                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            amount</th>

                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Product Average Price</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            purchase_date</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Actions </th>


                                    </tr>


                                </thead>
                                <tbody>
                                    @if (count($Stock ?? []) > 0)
                                    @foreach ($Stock as $lead)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <!-- Remove the dump() function from here -->
                                            @foreach($lead->items as $item)
                                            {{ $item->Product_id }} <!-- Display the Product ID for debugging -->
                                            @php
                                            try {
                                            $pro = App\Models\Categories::findOrFail($item->Categories_id);
                                            } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
                                            $product = null;
                                            }
                                            @endphp
                                            <!-- Display the product details if $product exists -->
                                            @if($pro && isset($pro->id))
                                            {{ $pro->Categories_name }} <br>
                                        
                                            @else
                                            No Product Found
                                            @endif
                                            @endforeach
                                        </td>






                                        <td> @php
                                            try {
                                            $com = App\Models\Company::findOrFail($lead->company_id);
                                            } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
                                            $com = null;
                                            }
                                            @endphp

                                            @if($com && isset($com->id))
                                            {{ $com->company_name }}
                                            @else
                                            No Company Found
                                            @endif
                                            
                                        </td>

                                        <td> @php
                                            try {
                                            $ven = App\Models\Vendor::findOrFail($lead->vendor_id);
                                            } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
                                            $ven = null;
                                            }
                                            @endphp

                                            @if($ven && isset($ven->id))
                                            {{ $ven->vendor_name }}
                                            @else
                                            No Vendor Found
                                            @endif</td>


                                        <td>{{ $lead->amount ?? '' }}</td>

                                        <td> {{ $lead->Product_qty ?? '' }}</td>

                                        <td>{{ $lead->purchase_date ?? '' }}</td>


                                        <td>
                                            <div class="g-2">

                                                <a href="{{route('edit_company', [$lead->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Edit</a>
                                                &nbsp; &nbsp;
                                                <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick" onclick="deletedata('delete-form-{{$lead->id}}')" data-id="delete-form-{{$lead->id}}" data-toggle="tooltip" data-placement="top" title="Want To Delete !!!">

                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post" action="{{route('delete_company',$lead->id)}}" id="delete-form-{{$lead->id}}">
                                                        @csrf
                                                    </form>
                                                </a><br>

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


@endsection