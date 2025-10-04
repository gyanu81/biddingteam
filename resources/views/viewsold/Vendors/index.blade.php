@extends('layouts.master')
@section('title')
Vendor
@endsection
@section('page-css')

<link href="{{asset('css/daterangepicker.css')}}" rel="stylesheet">

<link rel="stylesheet" href="{{asset('css/datatables.min.css')}}">

<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">



<style>
    #excel {

        position: relative;

        right: 0;

    }
 

.custom-button-text {
    color: red;
    font-weight: bold;
}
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

    .highlight {
        background-color: yellow;
    }

    .green-text {
        background-color: green;
        color: white;
    }

    .red-text {
        color: red;
    }

 /* Ensure table rows have borders */
 table.dataTable tr {
        border-bottom: 1px solid #ddd;
    }

    table.dataTable th,
    table.dataTable td {
        border: 1px solid #ddd;
    }
    .table-responsive {
    overflow-x: auto;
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

<div class="main-container container-fluid">
    <div id="responseMessage" class="alert d-none" role="alert"></div>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Factory List</h3>
                    <a href="#" class="btn btn-info" id="addLeads" data-toggle="modal" data-target="#addLeadModal">
                        Add Factory <i class="side-menu__icon fe fe-plus"></i>
                    </a>




                </div>
                </br>
                <div id="excel"><i class="excel-icon"></i></div>



                <!-- Add Lead Modal -->
                <div class="modal fade" id="addLeadModal" tabindex="-1" role="dialog" aria-labelledby="addLeadModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="addLeadModalLabel">Add Factory</h5>
                                <button type="button" class="btn btn-danger" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="addLeadForm" method="POST" action="{{route('add_vendors_post')}}">
                                @csrf
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col s12 m6">





                                            <!-- Vendor Name -->
                                            <div class="row">
                                                <div class="col s12 m6">
                                                    <!-- GST Number -->
                                                    <div class="form-group">
                                                        <label for="vendor_name">Factory Name</label>
                                                        <input type="text" class="form-control toUpperCase" id="vendor_name" name="vendor_name" required>
                                                    </div>
                                                </div>

                                                <div class="col s12 m6">
                                                    <!-- Phone -->
                                                    <div class="form-group">
                                                        <label for="status">Category</label>
                                                        <span class="text-danger"></span>
                                                        <div class="checkbox-container">
                                                            @foreach($category as $categories)
                                                            <label class="checkbox-item" for="category{{$categories['category']}}">
                                                                <input type="checkbox" name="Categories_id[]" id="category{{$categories['category']}}" value="{{$categories['id']}}" onchange="printSelectedValue(this)">
                                                                {{$categories['Categories_name']}}
                                                            </label>
                                                            @endforeach
                                                        </div>

                                                        <p id="selectedValue"></p>

                                                        <script>
                                                            function printSelectedValue(checkbox) {
                                                                var selectedValue = checkbox.value;
                                                                var selectedOption = checkbox.checked ? "selected" : "deselected";
                                                                var categoryName = checkbox.nextSibling.nodeValue.trim(); // Get the category name
                                                                document.getElementById("selectedValue").innerText = "Selected category: " + categoryName + " (ID: " + selectedValue + ", " + selectedOption + ")";
                                                                // Pass selected category ID to the input field
                                                                // Since it's a checkbox, we need to handle multiple selections
                                                                var selectedIDs = document.querySelectorAll('input[name="Categories_id[]"]:checked');
                                                                var selectedIDsArray = Array.from(selectedIDs).map(function(checkbox) {
                                                                    return checkbox.value;
                                                                });
                                                                document.getElementById("Categories_id").value = selectedIDsArray.join(", ");
                                                            }
                                                        </script>
                                                    </div>
                                                </div>

                                            </div>



                                            <div class="col s12 m6">
                                                <!-- Vendor ID -->
                                                <div class="form-group">
                                                    <label for="Email">Email</label>
                                                    <input type="text" class="form-control toUpperCase" id="Email" name="Email">
                                                </div>
                                            </div>

                                        </div>
                                        <div class="row">
                                            <div class="col s12 m6">
                                                <!-- GST Number -->
                                                <div class="form-group">
                                                    <label for="gst_number">GST Number</label>
                                                    <input type="text" class="form-control toUpperCase" id="gst_number" name="gst_number" required>
                                                </div>
                                            </div>
                                            <div class="col s12 m6">
                                                <!-- Phone -->
                                                <div class="form-group">
                                                    <label for="Phone">Phone</label>
                                                    <input type="text" class="form-control toUpperCase" id="Phone" name="Phone">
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
                                                    <textarea class="form-control toUpperCase" id="Address" name="Address" rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Add Factory</button>
                                    </div>
                                </div>

                            </form>
                        </div>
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
                                            Factory ID</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Factory Name</th>
                                       
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            GST Number</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Phone</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Email</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            State</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            District</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Address</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Status</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Stock</th>
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Actions </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (count($vendors ?? []) > 0)
                                    @foreach ($vendors as $vendor)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $vendor->vendor_id ?? '' }}</td>
                                        <td>{{ $vendor->vendor_name ?? '' }}</td>
                                        <td>{{ $vendor->gst_number ?? '' }}</td>
                                        <td>{{ $vendor->Phone ?? '' }}</td>
                                        <td>{{ $vendor->Email ?? '' }}</td>
                                        <td>{{ $vendor->state ?? '' }}</td>
                                        <td>{{ $vendor->district ?? '' }}</td>
                                        <td>{{ $vendor->Address ?? '' }}</td>
                                        <td>{{ $vendor->Status ?? '' }}</td>
                                  <td>
    @php
        $stockData = json_decode($vendor->Stock_data, true);
    @endphp

    @if(is_array($stockData) && !empty($stockData))
        @foreach($stockData as $productId => $productData)
            @foreach($productData as $key => $value)
                @if ($key == 'Categories_id')
                    @php
                        $Categories = App\Models\Categories::find($value);
                        $CategoriesName = $Categories ? $Categories->Categories_name : 'N/A';
                    @endphp
                    <b>Categories Name:</b> <span class="highlight">{{ $CategoriesName }}</span><br>
                @elseif ($key == 'qty')
                    <b>Quantity:</b>
                    @if ($value < 0)
                        <span class="red-text">{{ $value }} Ton</span><br>
                    @else
                        <span class="green-text">{{ $value }} Ton</span><br>
                    @endif
                @endif
            @endforeach
        @endforeach
    @else
        No stock data available
    @endif
</td>

                                        <td>
                                            <div class="g-2">

                                                <a href="{{route('edit_factory', [$vendor->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Edit</a>
                                                &nbsp; &nbsp;
                                                <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick" onclick="deletedata('delete-form-{{$vendor->id}}')" data-id="delete-form-{{$vendor->id}}" data-toggle="tooltip" data-placement="top" title="Want To Delete !!!">

                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post" action="{{route('deleteVendor',$vendor->id)}}" id="delete-form-{{$vendor->id}}">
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






<script src="{{asset('js/moment.min.js')}}"></script>

<script src="{{asset('js/daterangepicker.min.js')}}"></script>

<script src="{{asset('js/datatables.min.js')}}"></script>
<script>
 $(document).ready(function() {
    var table = $('#data-table').DataTable({
        "paging": true,
        "ordering": true,
        "destroy": true,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                text: '<i class="i-File-Excel"></i> <span class="custom-button-text">Export Excel</span>',
                className: 'btn text-white btn-success green-button',
                exportOptions: {}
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
<script>
    $(document).ready(function() {
        // Apply the uppercase transformation to all inputs with class 'uppercase-input'
        $('.toUpperCase').on('input', function() {
            this.value = this.value.toUpperCase();
        });
    });
</script>

@endsection 