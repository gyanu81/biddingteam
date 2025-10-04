@extends('layouts.master')

@section('title')
@endsection

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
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
    <h2 class="bg-gray-300 text-center" scope="col">Edit Customer</h2>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <!-- Customer Details -->
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('customer.update', $party->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col s12 m6">
                                <div class="form-group">
                                    <label for="Company_name">Company Name:</label>
                                    <input type="text" class="form-control toUpperCase" id="Company_name" name="Company_name" value="{{ $party->Company_name }}">
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <div class="form-group">
                                    <label for="customer_name">Customer Name:</label>
                                    <input type="text" class="form-control toUpperCase" id="customer_name" name="customer_name" value="{{ $party->customer_name }}">
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <div class="form-group">
                                    <label for="Email">Email:</label>
                                    <input type="email" class="form-control toUpperCase" id="Email" name="Email" value="{{ $party->Email }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col s12">
                                <div class="form-group">
                                    <label for="Address">Address:</label>
                                    <textarea class="form-control toUpperCase" id="Address" name="Address" rows="3">{{ $party->Address }}</textarea>
                                </div>
                            </div>
                            <div class="form-group col">
                                <label for="User_ID">Salesman Name</label>
                                <select id="User_ID" name="User_ID" class="form-control">
                                    <option>Select Salesman</option>
                                    @foreach($roles as $user)
                                    <option value="{{ $user->id }}" {{ $party->User_ID == $user->id ? 'selected' : '' }}>{{$user->fname}} {{$user->lname}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col">
                                <label for="State">State</label>
                                <select id="State" name="state" class="form-control">
                                    <option>Select your State</option>
                                    @foreach($State_Name as $list)
                                    <option value="{{ $list->State_Name }}" {{ $party->state == $list->State_Name ? 'selected' : '' }}>{{ $list->State_Name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col">
                                <label for="District_Name">District</label>
                                <input type="text" class="form-control toUpperCase" id="District_Name" name="district" value="{{ $party->district }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col s12 m6">
                                <div class="form-group">
                                    <label for="Area">Area:</label>
                                    <input type="text" class="form-control toUpperCase" id="Area" name="Area" value="{{ $party->Area }}">
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <div class="form-group">
                                    <label for="Pin_Code">Pin Code:</label>
                                    <input type="text" class="form-control toUpperCase" id="Pin_Code" name="Pin_Code" value="{{ $party->Pin_Code }}">
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <div class="form-group">
                                    <label for="Land_Mark">Land Mark:</label>
                                    <input type="text" class="form-control toUpperCase" id="Land_Mark" name="Land_Mark" value="{{ $party->Land_Mark }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col s12 m6">
                                <div class="form-group">
                                    <label for="Phone">Phone:</label>
                                    <input type="text" class="form-control toUpperCase" id="Phone" name="Phone" value="{{ $party->Phone }}">
                                </div>
                            </div>
                            <div class="col s12 m6">
                                <div class="form-group">
                                    <label for="Whatsapp_No">Whatsapp No:</label>
                                    <input type="text" class="form-control toUpperCase" id="Whatsapp_No" name="Whatsapp_No" value="{{ $party->Whatsapp_No }}">
                                </div>
                            </div>
                        </div>
                        @if(isset($party->Item_info['Categories']) && isset($party->Item_info['qty']))
                        <table class="table table-bordered" id="shipment">
                            <tr>
                                <th class="text-center" colspan="2">ABOUT COMPANY:</th>
                            </tr>
                            <tr>
                                <th width="150">Item Dealing:</th>
                                <th width="100">One time Lifting:</th>
                            </tr>
                            @foreach($party->Item_info['Categories'] as $index => $category)
                            <tr>
                                <td>
                                    <input type="text" class="form-control" name="goods[Categories][]" value="{{ $category }}">
                                </td>
                                <td>
                                    <input type="text" class="form-control" name="goods[qty][]" value="{{ $party->Item_info['qty'][$index] }}">
                                </td>
                            </tr>
                            @endforeach
                        </table>
                        @endif
                        <div class="form-group col">
                            <label>Is Dealing Direct with any factory:</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="dealingDirect" value="yes" {{ $party->dealingDirect == 'yes' ? 'checked' : '' }}>
                                <label class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="dealingDirect" value="no" {{ $party->dealingDirect == 'no' ? 'checked' : '' }}>
                                <label class="form-check-label">No</label>
                            </div>
                        </div>
                        <div class="form-group col">
                            <label for="otherCompanyName">If Yes, Then other factory Name:</label>
                            <input type="text" class="form-control toUpperCase" id="otherCompanyName" name="otherCompanyName" value="{{ $party->otherCompanyName }}">
                        </div>
                        <div class="form-group col">
                            <label for="ourCompanyName">If No, Then Dealers/Distributors Name:</label>
                            <input type="text" class="form-control toUpperCase" id="ourCompanyName" name="ourCompanyName" value="{{ $party->ourCompanyName }}">
                        </div>
                        <div class="form-group col">
                            <label>Is KYC Required:</label><br>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kycRequired" value="yes" {{ $party->kycRequired == 'yes' ? 'checked' : '' }}>
                                <label class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="kycRequired" value="no" {{ $party->kycRequired == 'no' ? 'checked' : '' }}>
                                <label class="form-check-label">No</label>
                            </div>
                        </div>
                        <div id="kycDocuments">
                            <div class="row">
                                <div class="col s12 m4">
                                    <div class="row">
                                        <div class="col s12 m6">
                                            <label for="chequeUpload">Uploaded Cheque:</label>
                                            <div id="chequePreview" class="mt-1">
                                                @if($party->chequeUpload)
                                                <img src="{{ asset('upload/product/' . $party->chequeUpload) }}" class="img-fluid img-thumbnail" width="200" />
                                                @endif
                                                <input type="file" name="chequeUpload">
                                            </div>
                                        </div>
                                        <div class="col s12 m6">
                                            <label for="Cheque_Number">Cheque Number:</label>
                                            <input type="text" class="form-control toUpperCase" id="Cheque_Number" name="Cheque_Number" value="{{ $party->Cheque_Number }}">

                                            <label for="Cheque_Date">Cheque Date:</label>
                                            <input type="text" class="form-control toUpperCase" id="Cheque_Date" name="Cheque_Date" value="{{ $party->Cheque_Date }}">

                                            <label for="Cheque_Amount">Cheque Amount:</label>
                                            <input type="text" class="form-control toUpperCase" id="Cheque_Amount" name="Cheque_Amount" value="{{ $party->Cheque_Amount }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col s12 m2">
                                    <label for="adharUpload">Adhar Card:</label>
                                    <div id="adharPreview" class="mt-1">
                                        @if($party->adharUpload)
                                        <img src="{{ asset('upload/product/' . $party->adharUpload) }}" class="img-fluid img-thumbnail" width="200" />
                                        @endif
                                        <input type="file" name="adharUpload">
                                    </div>
                                </div>
                                <div class="col s12 m2">
                                    <label for="gstUpload">GST Certificate:</label>
                                    <div id="gstPreview" class="mt-1">
                                        @if($party->gstUpload)
                                        <img src="{{ asset('upload/product/' . $party->gstUpload) }}" class="img-fluid img-thumbnail" width="200" />
                                        @endif
                                        <input type="file" name="gstUpload">
                                    </div>
                                </div>
                                <div class="col s12 m4">
                                    <label for="photoUpload">Customer Photo:</label>
                                    <div id="photoPreview" class="mt-1">
                                        @if($party->photoUpload)
                                        <img src="{{ asset('upload/product/' . $party->photoUpload) }}" class="img-fluid img-thumbnail" width="200" />
                                        @endif
                                        <input type="file" name="photoUpload">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Customer</button>
                    </form>
                </div>
            </div>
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
$(document).ready(function() {
            // Apply the uppercase transformation to all inputs with class 'uppercase-input'
            $('.toUpperCase').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
        </script>
@endsection