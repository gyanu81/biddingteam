@extends('layouts.master')

@section('title', 'Add Party')

@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
<style>
    /* Add your custom styles here */
</style>
<style>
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
    <h2 class="bg-gray-300 text-center" scope="col">Add Party</h2>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <!-- Add Company Form -->
            <form id="addCompanyForm" method="POST" action="{{ route('add_customer_dashboard_post') }}" enctype="multipart/form-data">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col s12 m6">
                                <!-- Vendor Name -->
                                <div class="form-group">
                                    <label for="Company_name">Company Name:</label>
                                    <input type="text" class="form-control toUpperCase" id="Company_name" name="Company_name" required>
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <!-- Vendor Name -->
                                <div class="form-group">
                                    <label for="customer_name">Customer Name:</label>
                                    <input type="text" class="form-control toUpperCase" id="customer_name" name="customer_name" required>
                                </div>
                            </div>

                            <div class="col s12 m6">
                                <!-- Vendor ID -->
                                <div class="form-group">
                                    <label for="Email">Email</label>
                                    <input type="text" class="form-control toUpperCase" id="Email" name="Email">
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <!-- Vendor ID -->
                                <div class="form-group">
                                    <label for="gst_number ">GST</label>
                                    <input type="text" class="form-control toUpperCase" id="gst_number " name="gst_number ">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col s8">
                                <!-- Address -->
                                <div class="form-group">
                                    <label for="Address">Address</label>
                                    <textarea class="form-control toUpperCase" id="Address" name="Address" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="col s4">
                                <label for="User">Salesman Name</label> <span class="text-danger"></span>
                                <select id="User" name="User_ID" class="form-control custom-select" required>
                                    <option>Select your Salesman name</option>
                                    @foreach($roles as $list)
                                    <option value="{{$list->User_ID}}">{{$list->fname}}{{$list->lname}}</option>
                                    @endforeach
                                </select>
                                @if($errors->has('User_ID'))
                                <div class="text-danger">
                                    {{$errors->first('User_ID')}}
                                </div>
                                @endif
                            </div>
                        </div>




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
                                <select id="District_Name" name="district" class="form-control District_select" required>
                                    <option>Select your District</option>
                                    <option value="other">Other</option>
                                    <!-- Add more options as needed -->
                                </select>
                                <div class="custom_District" style="display: none;">
                                    <input type="text" name="custom_district" class="form-control toUpperCase" placeholder="Custom District">
                                </div>
                                @if($errors->has('District_Name'))
                                <div class="text-danger">
                                    {{$errors->first('District_Name')}}
                                </div>
                                @endif
                            </div>




                        </div>
                        <div class="row">
                            <div class="col s12 m6">
                                <!-- Vendor Name -->
                                <div class="form-group">
                                    <label for="Area">Area:</label>
                                    <input type="text" class="form-control toUpperCase" id="Area" name="Area" required>
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <!-- Vendor Name -->
                                <div class="form-group">
                                    <label for="Pin_Code">Pin Code:</label>
                                    <input type="text" class="form-control toUpperCase" id="Pin_Code" name="Pin_Code" required>
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <!-- Vendor ID -->
                                <div class="form-group">
                                    <label for="Land_Mark">Land Mark</label>
                                    <input type="text" class="form-control toUpperCase" id="Land_Mark" name="Land_Mark" required>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col s12 m6">
                                <!-- Phone -->
                                <div class="form-group">
                                    <label for="Phone">Phone</label>
                                    <input type="text" class="form-control" id="Phone" name="Phone" required>
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <!-- Phone -->
                                <div class="form-group">
                                    <label for="Whatsapp_No">Whatsapp No:</label>
                                    <input type="text" class="form-control" id="Whatsapp_No" name="Whatsapp_No" required>
                                </div>
                            </div>
                        </div>
                        @if(Auth::user()->type !== 'sale')
                        <table class="table table-bordered" id="shipment">
                            <tr>
                                <th class="text-center" colspan="2">



                                    ABOUT COMPANY:
                                </th>
                                <th><a class="btn btn-outline-success add-item-btn" id="stockitem" data-toggle="tooltip" data-placement="right" data-original-title="Add Item">+ Add Item</a>
                                </th>
                            </tr>
                            <tr>

                                <th width="150">Item Dealing:</th>

                                <th width="100">One time Lifting:</th>


                                <th width="10"></th>
                            </tr>
                            <tr>

                                <td>
                                    <select id="Categories_id_1" name="goods[Categories][]" class="form-control custom-select select6" >
                                    <option value="">Select</option>
                                    @foreach($categorie as $list)
                                        <option value="{{$list->id}}">{{$list->Categories_name}}</option>
                                        @endforeach
                                    </select>
                                </td>


                                <td>
                                    <select name="goods[qty][]" class="form-control qty"  onchange="updateAmount(this)">
                                    <option value="">Select</option>
                                        <option value="Less Than 5 Ton">Less Than 5 Ton</option>

                                        <option value="5-10 Ton">5-10 Ton</option>

                                        <option value="10 Ton and Above">10 Ton and Above</option>
                                    </select>
                                </td>

                                <td></td>
                            </tr>
                        </table>
                        <div class="form-group col">
                            <label>Is Dealing Direct with any factory:</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="dealingDirect" id="dealingDirectYes" value="yes">
                                <label class="form-check-label" for="dealingDirectYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="dealingDirect" id="dealingDirectNo" value="no">
                                <label class="form-check-label" for="dealingDirectNo">No</label>
                            </div>
                        </div>

                        <div class="form-group col" id="otherCompanyNameGroup" style="display: none;">
                            <label for="otherCompanyName">If Yes, Then other factory Name:</label>
                            <input type="text" class="form-control toUpperCase" id="otherCompanyName" name="otherCompanyName" placeholder="Enter other company name">
                        </div>

                        <div class="form-group col" id="ourCompanyNameGroup" style="display: none;">
                            <label for="ourCompanyName">If No, Then Dealers/Distributors Name/:</label>
                            <input type="text" class="form-control toUpperCase" id="ourCompanyName" name="ourCompanyName" placeholder="Enter our company name">
                        </div>
                        <div class="form-group col">
                            <label>Is KYC Required:</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kycRequired" id="kycRequiredYes" value="yes">
                                <label class="form-check-label" for="kycRequiredYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kycRequired" id="kycRequiredNo" value="no">
                                <label class="form-check-label" for="kycRequiredNo">No</label>
                            </div>
                        </div>

                        <div id="kycDocuments" style="display: none;">
                            <div class="row">
                                <div class="col s12 m4">
                                    <div class="row">
                                        <div class="col s12 m6">
                                            <label for="chequeUpload">Upload Cheque:</label>

                                            <input type="file" class="form-control-file" id="chequeUpload" name="chequeUpload">

                                            <div id="chequePreview" class="mt-1"></div>
                                        </div>
                                        <div class="col s12 m6">
                                            <label for="Cheque_Number">Cheque Number:</label>
                                            <input type="text" class="form-control" id="Cheque_Number" name="Cheque_Number" placeholder="Enter our Cheque Number" >
                                            <label for="Cheque_Date">Cheque Date:</label>
                                            <input type="text" class="form-control" id="Cheque_Date" name="Cheque_Date" placeholder="Enter our Cheque Date" >
                                            <label for="Cheque_Amount">Cheque Amount:</label>
                                            <input type="text" class="form-control" id="Cheque_Amount" name="Cheque_Amount" placeholder="Enter our Cheque Amount" >

                                        </div>
                                    </div>
                                </div>
                                <div class="col s12 m2">
                                    <label for="adharUpload">Upload Adhar Card:</label>
                                    <input type="file" class="form-control-file" id="adharUpload" name="adharUpload">
                                    <div id="adharPreview" class="mt-1"></div>
                                </div>
                                <div class="col s12 m2">
                                    <label for="gstUpload">Upload GST Certificate:</label>
                                    <input type="file" class="form-control-file" id="gstUpload" name="gstUpload">
                                    <div id="gstPreview" class="mt-1"></div>
                                </div>
                                <div class="col s12 m4">
                                    <label for="photoUpload">Upload Customer Photo:</label>
                                    <input type="file" class="form-control-file" id="photoUpload" name="photoUpload">
                                    <div id="photoPreview" class="mt-1"></div>
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Add Party</button>

                        </div>
                    </div>
            </form>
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

<script src="{{ asset('assets/js/vendor/datatables.min.js') }}"></script>
<!-- Other scripts can be added here if needed -->
<script>
    // Function to update dropdown options based on the selected vendor for all rows
    $(document).on('change', '#vendor_id', function() {
        updateDropdownOptions();
    });

    // JavaScript Function to Update Dropdown Options for all rows
    function updateDropdownOptions() {
        var selectedVendorId = $('#vendor_id').val(); // Get the selected vendor ID

        // Make an AJAX request to fetch data based on the selected vendor ID
        $.ajax({
            url: "{{ route('getCategories') }}",
            type: 'POST',
            data: {
                d_name: selectedVendorId,
                _token: '{{ csrf_token() }}'
            },
            success: function(result) {

                $('#Categories_id_1').html(result);
                // Loop through each row and update its dropdown with the fetched data
                $("#shipment tr").each(function() {
                    var dropdown = $(this).find('.category-dropdown');
                    dropdown.html(result);

                });
            },
            error: function(xhr, status, error) {
                console.error('Error fetching data:', error);
            }
        });
    }

    $(document).ready(function() {
        // Function to update the amount
        function updateAmount(row) {
            // Your implementation for updating the amount
        }

        // Bind the updateAmount function to both quantity and unit price inputs
        $(document).on('change', 'select[name="goods[qty][]"], input[name="goods[unit_price][]"]', function() {
            updateAmount($(this).closest('tr'));
        });

        // Add a new row to the shipment table
        $("#stockitem").click(function() {
            var rowCount = $("#shipment tr").length; // Get the number of rows in the table
            var newIndex = rowCount + 1; // Calculate the new index for the ID value
            var firstRowData = $('#Categories_id_1').html(); // Get the HTML content of the first row's dropdown

            $("#shipment").append(
                "<tr>" +
                "<td>" +
                "<select id=\"Categories_id_" + newIndex + "\" name=\"goods[Categories][]\" class=\"form-control custom-select select6 category-dropdown\" required>" +
                firstRowData + // Set the HTML content of the new row's dropdown
                "</select>" +
                "</td>" +
                "<td>" +
                "<select name=\"goods[qty][]\" class=\"form-control qty\" required onchange=\"updateAmount($(this).closest('tr'))\">" +
                "<option value=\"Less Than 5 Ton\">Less Than 5 Ton</option>" +
                "<option value=\"5-10 Ton\">5-10 Ton</option>" +
                "<option value=\"10 Ton and Above\">10 Ton and Above</option>" +
                "</select>" +
                "</td>" +
                "<td><button type=\"button\" onclick=\"removetltp(event)\" class=\"btn btn-danger big-icon\" data-toggle=\"tooltip\" data-placement=\"left\" title=\"Remove Item\"><i class=\"fa fa-trash\"></i> Delete</button></td>\n" +
                "</tr>"
            );
            // Initialize select6 and tooltips for the new elements
            $(".select6").select6();
            $(".stockbadge").tooltip();
        });
    });







    //Function to remove table row
    function removetltp(event) {
        $(event.target).closest('tr').remove();
        calcTotalAmountAndMT(); // Update both total amount and total metric tons after row removal
    }

    // Initialize Select2 dropdowns
    $(".select6").select6();

    // Bind change event to quantity inputs to recalculate total metric tons when quantity changes
    $('select[name="goods[qty][]"]').change(function() {
        calcTotalAmountAndMT(); // Recalculate and update total metric tons
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Get references to the elements
        var dealingDirectYes = document.getElementById("dealingDirectYes");
        var dealingDirectNo = document.getElementById("dealingDirectNo");
        var otherCompanyNameGroup = document.getElementById("otherCompanyNameGroup");
        var ourCompanyNameGroup = document.getElementById("ourCompanyNameGroup");

        // Function to handle the change event
        function handleDealingDirectChange() {
            if (dealingDirectYes.checked) {
                otherCompanyNameGroup.style.display = "block";
                ourCompanyNameGroup.style.display = "none";
            } else if (dealingDirectNo.checked) {
                otherCompanyNameGroup.style.display = "none";
                ourCompanyNameGroup.style.display = "block";
            }
        }

        // Attach event listeners to the radio buttons
        dealingDirectYes.addEventListener("change", handleDealingDirectChange);
        dealingDirectNo.addEventListener("change", handleDealingDirectChange);
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var kycRequiredYes = document.getElementById("kycRequiredYes");
        var kycRequiredNo = document.getElementById("kycRequiredNo");
        var kycDocuments = document.getElementById("kycDocuments");

        function handleKycRequiredChange() {
            if (kycRequiredYes.checked) {
                kycDocuments.style.display = "block";
            } else if (kycRequiredNo.checked) {
                kycDocuments.style.display = "none";
            }
        }

        function handleFileUpload(inputElement, previewElementId) {
            var file = inputElement.files[0];
            var previewElement = document.getElementById(previewElementId);

            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    previewElement.innerHTML = '<img src="' + e.target.result + '" class="img-fluid img-thumbnail" width="200" />';
                };
                reader.readAsDataURL(file);
            } else {
                previewElement.innerHTML = '';
            }
        }

        kycRequiredYes.addEventListener("change", handleKycRequiredChange);
        kycRequiredNo.addEventListener("change", handleKycRequiredChange);

        document.getElementById("chequeUpload").addEventListener("change", function() {
            handleFileUpload(this, "chequePreview");
        });

        document.getElementById("adharUpload").addEventListener("change", function() {
            handleFileUpload(this, "adharPreview");
        });

        document.getElementById("gstUpload").addEventListener("change", function() {
            handleFileUpload(this, "gstPreview");
        });

        document.getElementById("photoUpload").addEventListener("change", function() {
            handleFileUpload(this, "photoPreview");
        });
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

document.addEventListener("change", function(event) {
    if (event.target.classList.contains("District_select")) {
        var selectedOption = event.target.value;
        var customCategories = event.target.closest(".form-group").querySelector(".custom_District");

        if (selectedOption === "other") {
            customCategories.style.display = "block"; // Show the custom input box
        } else {
            customCategories.style.display = "none"; // Hide the custom input box
        }
    }
});
    $(document).ready(function() {
        // Apply the uppercase transformation to all inputs with class 'uppercase-input'
        $('.toUpperCase').on('input', function() {
            this.value = this.value.toUpperCase();
        });
    });
</script>
@endsection