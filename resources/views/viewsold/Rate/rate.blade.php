@extends('layouts.master')
@section('title')
company
@endsection
@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
<style>


</style>
<style>
   
     /* Adjust the position of the search box to the right */
     .dataTables_filter {
        float: right;
    }

    /* Flexbox styles to align items horizontally */
    .dataTables_wrapper .top {
        display: flex;
        justify-content: space-between; /* Align items to opposite ends */
        align-items: center;
    }

    /* Adjust the margin between elements */
    .dataTables_filter,
    .dataTables_length {
        margin-left: 10px; /* Add some space between the search box and the "Show entries" dropdown */
    }
</style>
@endsection

@section('main-content')

<div class="main-container container-fluid">
    <div id="responseMessage" class="alert d-none" role="alert"></div>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Rate List</h3>
                    @if(Auth::user()->type == 'super admin')

                    <a href="{{route('Add_Rate')}}" class="btn btn-sm btn-icon float-left btn-info ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Add Rate</a>
                    @endif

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
                                            Date </th>

                                     
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Actions </th>


                                    </tr>


                                </thead>
                                <tbody>
                                    @if (count($Rate ?? []) > 0)
                                    @foreach ($Rate as $lead)
                                    <tr>


                                        </td>
                                        <td> {{ $loop->iteration}}</td>
                                        <td>{{ $lead->update_date ? \Carbon\Carbon::parse($lead->update_date)->format('d/m/y h:i A') : '' }}</td>

                                        
                                   
                                        <td>
                                            <div class="g-2">



                                            @if(Auth::user()->type == 'super admin')
                                           <a href="{{route('editRate', [$lead->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Update Rate</a>
                                                &nbsp; &nbsp;
                                                @endif 
                                           <a href="{{route('viewRates', [$lead->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>view</a>
                                           @if(Auth::user()->type == 'super admin')
                                           <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick" onclick="deletedata('delete-form-{{$lead->id}}')" data-id="delete-form-{{$lead->id}}" data-toggle="tooltip" data-placement="top" title="Want To Delete !!!">

                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post" action="{{route('Delete_rate',$lead->id)}}" id="delete-form-{{$lead->id}}">
                                                        @csrf
                                                    </form>
                                                </a><br>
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
@endsection