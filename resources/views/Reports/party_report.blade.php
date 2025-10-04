@extends('layouts.master')

@section('page-css')
 <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">


@section('page-css')

<link href="{{asset('css/daterangepicker.css')}}" rel="stylesheet">

<link rel="stylesheet" href="{{asset('css/datatables.min.css')}}">

<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">


@section('main-content')

<div class="main-container container-fluid">

    <div class="page-header">

        <h1 class="page-title">Party Report</h1>

    </div>

    <div class="row">

        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">

            <div class="card">

                <div class="card-header" style="display: -webkit-inline-box;">

                    <form method="get" action="{{route('party_reports')}}">

                        <div style="display: flex;width: fit-content;align-items: center;">

                            <span style="white-space: nowrap;font-weight:bolder">Select Date</span> &nbsp;&nbsp;

                            <input type="text" id="reportrange" class="form-control" style="width: 235px !important;" name="reportrange">

                            <button class="btn btn-sm btn-success w-30">Submit</button>

                            &nbsp;&nbsp;

                        </div>

                    </form>
                    <label for="vendor_name" class="form-label">Filter by Party:</label>
                     <form>
                        <select id="vendor_name" class="form-select" name="id" onchange="form.submit()">
                            <option value="">All Party</option>
                            @foreach ($party as $group)
                            <option value="{{ $group->id }}">{{ $group->customer_name }}</option>
                            @endforeach
                        </select>
                    </form> 
                    {{-- <br /> --}}
                    <div id="excel"></div>
                </div>
                <div class="card-body pt-4">
                    <div class="grid-margin">
                        <div class="">
                            <div class="panel panel-primary">
                                <div class="panel-body tabs-menu-body border-0 pt-0">
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="tab5">
                                            <div class="table-responsive">
                                                <table id="datatable" class="table table-bordered text-nowrap mb-0">
                                                    <thead class="border-top">
                                                        <tr style="background-color:#438fd6;">
                                                            <th style="color: white;" class="bg-transparent border-bottom-0">Sl No.</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0"> Order</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0"> Factory</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0"> Party</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0"> Item</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0"> Quantity</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0">Rate /Ton</th>
                                                            <th style="color: white;" class="bg-transparent border-bottom-0">Amount</th>
                                                        </tr>
                                                    </thead>
                                                     <tbody id="tbody">
                                                        @if (count($book ?? []) > 0)
                                                        @foreach($book as $stocks)
                                                        <tr>
                                                            <td>{{$loop->iteration??''}}</td>
                                                            <td>{{$stocks->Order_number??''}} <br>
                                                                {{$stocks->booking_Stock_date??''}}</td>
                                                            <td>
                                                                @php
                                                                    $ref = App\Models\Vendor::where('id', $stocks->vendor_id ?? '')->first();
                                                                    if (!empty($ref)) {
                                                                        echo $ref->vendor_name . '<br>';
                                                                        echo $ref->state . ', ' . $ref->district;
                                                                    } else {
                                                                        echo 'No Factory Found';
                                                                    }
                                                            @endphp
                                                            </br>
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $ref = App\Models\Customer::where('customer_id', $stocks->customer_id ?? '')->first();
                                                                    if (!empty($ref)) {
                                                                        echo $ref->customer_name . '<br>';
                                                                        echo $ref->state . ', ' . $ref->district;
                                                                    } else {
                                                                        echo 'No Customer Found';
                                                                    }
                                                            @endphp
                                                            </br>
                                                            </td>
                                                            {{-- category --}}
                                                            <td>
                                                                @php
                                                                    // Fetch the stock details for the given stock ID
                                                                    $stock = \App\Models\Book_Stock::find($stocks->id);
                                                            
                                                                    $productDetails = null;
                                                                    $error = null;
                                                            
                                                                    if ($stock) {
                                                                        $productDetails = json_decode($stock->Product_Details, true);
                                                            
                                                                        if (json_last_error() !== JSON_ERROR_NONE) {
                                                                            $productDetails = null;
                                                                            $error = 'JSON decode error';
                                                                        }
                                                                    } else {
                                                                        $error = 'Stock not found';
                                                                    }
                                                                @endphp
                                                                @if(isset($productDetails) && $productDetails)
                                                                    @for($i = 0; $i < count($productDetails['material']); $i++)
                                                                        @php
                                                                            $materialId = $productDetails['material'][$i] ?? null;
                                                                            $category = $materialId ? \App\Models\Categories::find((int) $materialId) : null;
                                                                        @endphp
                                                            
                                                                        {{ $category ? $category->Categories_name : 'Unknown Material' }}<br>
                                                                    @endfor
                                                                @else
                                                                    {{ $error ?? 'No product details found.' }}
                                                                @endif
                                                            </td>
                                                            {{-- quantity --}}
                                                            <td>
                                                                @php
                                                                    // Fetch the stock details for the given stock ID
                                                                    $stock = \App\Models\Book_Stock::find($stocks->id);
                                                            
                                                                    $productDetails = null;
                                                                    $error = null;
                                                            
                                                                    if ($stock) {
                                                                        $productDetails = json_decode($stock->Product_Details, true);
                                                            
                                                                        if (json_last_error() !== JSON_ERROR_NONE) {
                                                                            $productDetails = null;
                                                                            $error = 'JSON decode error';
                                                                        }
                                                                    } else {
                                                                        $error = 'Stock not found';
                                                                    }
                                                                @endphp
                                                            
                                                            @if(isset($productDetails) && $productDetails)
                                                            @for($i = 0; $i < count($productDetails['qty']); $i++)
                                                                {{ $productDetails['qty'][$i] ?? '' }}<br>
                                                            @endfor
                                                                @else
                                                                    <div class="alert alert-danger">
                                                                        {{ $error ?? 'No product details found.' }}
                                                                    </div>
                                                                @endif
                                                            </td>
                                                            {{-- rate --}}
                                                            <td>
                                                                @php
                                                                    // Fetch the stock details for the given stock ID
                                                                    $stock = \App\Models\Book_Stock::find($stocks->id);
                                                            
                                                                    $productDetails = null;
                                                                    $error = null;
                                                            
                                                                    if ($stock) {
                                                                        $productDetails = json_decode($stock->Product_Details, true);
                                                            
                                                                        if (json_last_error() !== JSON_ERROR_NONE) {
                                                                            $productDetails = null;
                                                                            $error = 'JSON decode error';
                                                                        }
                                                                    } else {
                                                                        $error = 'Stock not found';
                                                                    }
                                                                @endphp
                                                            
                                                            @if(isset($productDetails) && $productDetails)
                                                            @for($i = 0; $i < count($productDetails['unit_price']); $i++)
                                                                {{ $productDetails['unit_price'][$i] ?? '' }}<br>
                                                            @endfor
                                                                @else
                                                                    <div class="alert alert-danger">
                                                                        {{ $error ?? 'No product details found.' }}
                                                                    </div>
                                                                @endif
                                                            </td>
                                                            {{-- Amount --}}
                                                            <td>
                                                                @php
                                                                    // Fetch the stock details for the given stock ID
                                                                    $stock = \App\Models\Book_Stock::find($stocks->id);
                                                            
                                                                    $productDetails = null;
                                                                    $error = null;
                                                            
                                                                    if ($stock) {
                                                                        $productDetails = json_decode($stock->Product_Details, true);
                                                            
                                                                        if (json_last_error() !== JSON_ERROR_NONE) {
                                                                            $productDetails = null;
                                                                            $error = 'JSON decode error';
                                                                        }
                                                                    } else {
                                                                        $error = 'Stock not found';
                                                                    }
                                                                @endphp
                                                            
                                                            @if(isset($productDetails) && $productDetails)
                                                            @for($i = 0; $i < count($productDetails['amt']); $i++)
                                                                {{ $productDetails['amt'][$i] ?? '' }}<br>
                                                            @endfor
                                                                @else
                                                                    <div class="alert alert-danger">
                                                                        {{ $error ?? 'No product details found.' }}
                                                                    </div>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                        @else
                                                        <tr>
                                                            <td colspan="8">No Records found </td>
                                                        </tr>
                                                        @endif
                                                    </tbody> 
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endsection

    @section('bottom-js')

    <script src="{{asset('js/moment.min.js')}}"></script>

    <script src="{{asset('js/daterangepicker.min.js')}}"></script>

    <script src="{{asset('js/datatables.min.js')}}"></script>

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
@endsection