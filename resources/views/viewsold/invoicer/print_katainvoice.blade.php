@extends('layouts.master')

@section('page-css')
<link src="{{ asset('storage/app/public/' .$Logo) }}" rel="icon">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/custom_invoice.css') }}">
<link rel="stylesheet" href="{{ asset('assets/styles/vendor/pickadate/media_query.css') }}">

<style>
    .invoice-container {
    border: 1px solid #000;
}

    @media print {

        /* Ensure the <h2> starts at the very top */
        .h2-like {
            margin: 5px !important;
            padding: 5px !important;
            font-size: 30px;
        }

        .row {
            margin: 0 !important;
            padding: 0 !important;
        }

        .d-flex {
            margin: 0 !important;
            padding: 0 !important;
        }

        body,
        html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }

        @page {
            margin: 0;
        }

        /* Adjust font sizes for print */
        #plantItemTable th,
        #plantItemTable td,
        #godownItemTable th,
        #godownItemTable td {
            font-size: 14px;
            /* Adjust font size as needed */
        }

        /* Remove padding and margin for all elements */
        body,
        h2,
        table,
        th,
        td {
            margin: 0;
            padding: 0;
        }

        /* Ensure borders are shown for table cells */
        table {
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        .invoice-container {
        border: 1px solid #000 !important;
    }

    }


    /* Remove padding and margin for all elements */
    body,
    h2,
    table,
    th,
    td {
        margin: 0;
        padding: 0;
    }

    /* Ensure borders are shown for table cells */
    table {
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 8px;
    }

    .logo-row {
        display: flex;
        align-items: center;
    }

    .logo {
        margin-right: 10px;
        /* Adjust as needed */
    }
</style>
@endsection

@section('main-content')
<!--Invoice wrap start here -->
<div class="row no-padding">
    <div class="col-md-12 no-padding">

        <div class="card no-padding">

            <div class="tab-content no-padding" id="myTabContent">

                <div class="d-sm-flex mb-5 no-padding" data-view="print">
                    <span class="m-auto"></span>
                    <button class="btn btn-primary mb-sm-0 mb-3 print-invoice">Print Size Order</button>
                </div>
                <div class="invoice_wrap bus-invoice">
                    <div class="invoice-container">
                        <div id="print-area" class="no-padding">
                            <div class="invoice-content-wrap" id="download_section">
                                <!--Header start Here -->
                                <header class="bus-header" id="invo_header">
                                    <div class="bus-header-img">
                                        <img src="{{ asset('assets/images/black-img1.png') }}" alt="background-img" class="wid-100">
                                        <img src="{{ asset('assets/images/pink-img.png') }}" alt="background-img" class="pink-img">
                                        <img src="{{ asset('assets/images/black-img2.png') }}" alt="background-img">
                                    </div>
                                    <div class="container">
                                        <div class="bus-header-logo res-contact">
                                            <div class="wid-50">
                                                <a href="bus_booking.html" class="logo">
                                                    <img src="{{ asset('assets/images/logonew.png') }}" alt="this is an invoice logo" style="height: 50px; width: 50px;">
                                                    <h2 class="h2-like no-padding">SAAKSHI UDYOG PVT. LTD.</h2>
                                                </a>

                                                <div class="pt-20">
                                                    <div class="invo-cont-wrap invo-contact-wrap">
                                                        <div class="invo-social-icon">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_6_94)">
                                                                    <path d="M5 4H9L11 9L8.5 10.5C9.57096 12.6715 11.3285 14.429 13.5 15.5L15 13L20 15V19C20 19.5304 19.7893 20.0391 19.4142 20.4142C19.0391 20.7893 18.5304 21 18 21C14.0993 20.763 10.4202 19.1065 7.65683 16.3432C4.8935 13.5798 3.23705 9.90074 3 6C3 5.46957 3.21071 4.96086 3.58579 4.58579C3.96086 4.21071 4.46957 4 5 4" stroke="#E11D48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                    <path d="M15 7C15.5304 7 16.0391 7.21071 16.4142 7.58579C16.7893 7.96086 17 8.46957 17 9" stroke="#E11D48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                    <path d="M15 3C16.5913 3 18.1174 3.63214 19.2426 4.75736C20.3679 5.88258 21 7.4087 21 9" stroke="#E11D48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_6_94">
                                                                        <rect width="24" height="24" fill="#E11D48"></rect>
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                        </div>
                                                        <div class="invo-social-name">
                                                            <a href="tel:+12345678899" class="font-18 color-light-black">+919430357888</a>
                                                        </div>
                                                    </div>
                                                    <div class="invo-cont-wrap pt-10">
                                                        <div class="invo-social-icon">
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <g clip-path="url(#clip0_6_108)">
                                                                    <path d="M19 5H5C3.89543 5 3 5.89543 3 7V17C3 18.1046 3.89543 19 5 19H19C20.1046 19 21 18.1046 21 17V7C21 5.89543 20.1046 5 19 5Z" stroke="#E11D48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                    <path d="M3 7L12 13L21 7" stroke="#E11D48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                </g>
                                                                <defs>
                                                                    <clipPath id="clip0_6_108">
                                                                        <rect width="24" height="24" fill="#E11D48"></rect>
                                                                    </clipPath>
                                                                </defs>
                                                            </svg>
                                                        </div>
                                                        <div class="invo-social-name">
                                                            <a href="mailto:contact@invoice.com" class="font-18 color-light-black">info@dhatuudyog.com</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @if ($orderNumbers->Account_status == 'Approve')


                                            <a href="bus_booking.html" class="">
                                                <img class="" src="{{ asset('assets/images/approve.png') }}" alt="this is an invoice logo" style="height: 80px; width: 80px;">
                                            </a>


                                            @endif
                                            <div class="wid-50">

                                                <h1 class="bus-txt">Size</h1>
                                                <div class="invoice-agency-details">
                                                    <div class="invo-head-wrap invoi-date-wrap invoi-date-wrap-agency">
                                                        <div class="color-light-black font-md wid-40">SS Number:</div>
                                                        <div class="font-md-grey color-grey wid-20"> {{ $orderNumbers->Order_number ?? '' }}</div>
                                                    </div>
                                                    <div class="invo-head-wrap">
                                                        <div class="color-light-black font-md wid-40">SS Date:</div>
                                                        <div class="font-md-grey color-grey wid-20">{{ $orderNumbers->booking_Stock_date ?? '' }}</div>
                                                    </div>
                                                    <div class="invo-head-wrap invoi-date-wrap invoi-date-wrap-agency">
                                                        <div class="color-light-black font-md wid-40">LS Number:</div>
                                                        <div class="font-md-grey color-grey wid-20">{{ $invoice_number->invoice_number ?? '' }}</div>
                                                    </div>
                                                    <div class="invo-head-wrap invoi-date-wrap invoi-date-wrap-agency">
                                                        <div class="color-light-black font-md wid-40">LS Date:</div>
                                                        <div class="font-md-grey color-grey wid-20">{{ $invoice_number->created_at ?? '' }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </header>
                                <!--Header end Here -->
                                <!--Invoice content start here -->
                                <section class="bus-booking-content" id="bus_booking">
                                    <div class="container">
                                        <!--Invoice owner name content start here -->
                                        <div class="invoice-owner-conte-wrap pt-40">
                                            <div class="invo-to-wrap">
                                                <div class="invoice-to-content">
                                                    <p class="font-md color-light-black">Factory information:</p>
                                                    <h2 class="font-lg color-pink pt-10">{{ $Vendor->vendor_name ?? 'N/A' }}</h2>
                                                    <p class="font-md-grey color-grey pt-10">Phone: {{ $Vendor->Phone  ?? 'N/A' }} <br> GST Number: {{ $Vendor->gst_number  ?? 'N/A' }}<br> Address: {{ $Vendor->Address ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                            <div class="invo-to-wrap">
                                                <div class="invoice-to-content">
                                                    <p class="font-md color-light-black">Company information:</p>
                                                    <h2 class="font-lg color-pink pt-10">{{ $Company->company_name ?? 'N/A' }}</h2>
                                                    <p class="font-md-grey color-grey pt-10">Phone: {{ $Company->Phone ?? 'N/A' }} <br> GST Number: {{ $Company->gst_number ?? 'N/A' }}<br> Address: {{ $Company->Address ?? 'N/A' }}</p>
                                                </div>
                                            </div>
                                            <div class="invo-pay-to-wrap">
                                                <div class="invoice-pay-content">
                                                    <p class="font-md color-light-black">Truck Details.</p>
                                                    <h2 class="font-lg color-pink pt-10">{{ $invoice_number->Transpoter_name ?? '' }}</h2>
                                                    <p class="font-md-grey color-grey pt-10">Transpoter Number: {{ $invoice_number->Transpoter_Phone ?? '' }}<br> Truck Number: {{ $invoice_number->vehicle_no ?? '' }}<br> Driver Number: {{ $invoice_number->Driver_Phone ?? '' }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <table id="godownItemTable" class="table table-hover mb-4">
                                                <thead class="bg-gray-300">
                                                    <tr>
                                                        <th scope="col">Sl No.</th>

                                                        <th scope="col">Category Name</th>

                                                        <th scope="col">Product Name</th>
                                                        <th scope="col">Quantity In MT</th>
                                                        <th scope="col">Plant kata Quantity In MT</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if ($invoice_number)
                                                    @php
                                                    $productIds = json_decode($invoice_number->products_id, true);
                                                    $quantities = json_decode($invoice_number->qty, true);
                                                    $kata_quantities = json_decode($invoice_number->kata_qty, true);
                                                    @endphp

                                                    @foreach($productIds as $index => $productId)
                                                    @php
                                                    $product = App\Models\Product::find($productId);
                                                    $productName = $product ? $product->Product_name : 'N/A';
                                                    @endphp

                                                    <tr>
                                                        <th scope="row">{{ $loop->iteration }}</th>

                                                        <td>
                                                            @php
                                                            $category = App\Models\Categories::find($invoice_number->Categories_id);
                                                            $categoryName = $category->Categories_name ?? 'N/A';
                                                            @endphp
                                                            {{ $categoryName }}
                                                        </td>
                                                        <td>{{ $productName }}</td>
                                                        <td>{{ $quantities[$index] ?? 'N/A' }}</td>
                                                        <td>{{ $kata_quantities[$index] ?? 'N/A' }}</td>


                                                    </tr>

                                                    @endforeach
                                                    <tr>
                                                        <td colspan="5" style="text-align: right;">
                                                            <p>Total Ton: <span>{{ $invoice_number->total_ton_Input ?? '' }} </span></p></br>
                                                            <p>Total Plant kata Ton: <span>{{ $invoice_number->total_kataton_Input ?? '' }} </span></p>
                                                        </td>
                                                    </tr>

                                                    @else
                                                    <tr>
                                                        <td colspan="4">No record found</td>
                                                    </tr>
                                                    @endif
                                                </tbody>

                                            </table>

                                        </div>




                                        <!--Payment details content end here -->
                                    </div>
                            </div>
                        </div>
                    </div>
                    <!--Payment details content end here -->
                </div>
            </div>
            </section>
            <!--Invoice content end here -->
        </div>
        <section class="agency-bottom-content d-print-none" id="agency_bottom">
            <!--Print-download content start here -->
            <div class="invo-buttons-wrap">
                <div class="invo-print-btn invo-btns">
                    <a href="javascript:void(0)" id="print_button" class="print-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <g clip-path="url(#clip0_6_34)">
                                <path d="M18 19H6V13H18V19Z" stroke="#E11D48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M6 15H4C3.46957 15 2.96086 14.7893 2.58579 14.4142C2.21071 14.0391 2 13.5304 2 13V7C2 5.89543 2.89543 5 4 5H20C21.1046 5 22 5.89543 22 7V13C22 13.5304 21.7893 14.0391 21.4142 14.4142C21.0391 14.7893 20.5304 15 20 15H18" stroke="#E11D48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M18 10H6V5H18V10Z" stroke="#E11D48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                                <clipPath id="clip0_6_34">
                                    <rect width="24" height="24" fill="white"></rect>
                                </clipPath>
                            </defs>
                        </svg>
                        <span class="inter-700 medium-font">Print</span>
                    </a>
                </div>
                <div class="invo-down-btn invo-btns">
                    <a href="javascript:void(0)" id="download_button" class="download-btn">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_6_58)">
                                <path d="M4 15V19C4 19.5304 4.21071 20.0391 4.58579 20.4142C4.96086 20.7893 5.46957 21 6 21H18C18.5304 21 19.0391 20.7893 19.4142 20.4142C19.7893 20.0391 20 19.5304 20 19V15" stroke="#E11D48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M12 3V17" stroke="#E11D48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M8 13L12 17L16 13" stroke="#E11D48" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                                <clipPath id="clip0_6_58">
                                    <rect width="24" height="24" fill="white"></rect>
                                </clipPath>
                            </defs>
                        </svg>
                        <span class="inter-700 medium-font">Download</span>
                    </a>
                </div>
            </div>
            <!--Print-download content end here -->
            <!--Note content start-->
            <div class="invo-note-wrap">
                <p class="font-md color-light-black">Thank you</p>
            </div>
            <!--Note content End-->
        </section>
    </div>
</div>
@endsection

@section('page-js')
<script src="{{ asset('assets/js/vendor/invoice/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/invoice/jspdf.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/invoice/html2canvas.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/invoice/custom.js') }}"></script>
<script>
    $(document).ready(function() {
        // Print functionality
        $('#print_button').on('click', function() {
            window.print();
        });

        // Download functionality
        $('#download_button').on('click', function() {
            var doc = new jsPDF('p', 'mm', 'a4');
            var pdfHeight = doc.internal.pageSize.height;
            var canvas = document.createElement("canvas");
            canvas.width = $('#download_section').width();
            canvas.height = $('#download_section').height();
            var context = canvas.getContext('2d');

            html2canvas($('#download_section')[0]).then(function(canvas) {
                var imgData = canvas.toDataURL('image/png');
                doc.addImage(imgData, 'PNG', 0, 0, 210, 297); // A4 size: 210 x 297 mm
                doc.save('invoice.pdf');
            });
        });
    });
</script>
<script>
    $('.print-invoice').on('click', function() {
        window.print();
    });
</script>
@endsection