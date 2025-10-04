@extends('layouts.master')
@section('page-css')
  <link rel="stylesheet" href="{{asset('assets/styles/vendor/pickadate/classic.css')}}">
  <link rel="stylesheet" href="{{asset('assets/styles/vendor/pickadate/classic.date.css')}}">
  <style>
    .custom-dropdown {
    /* Your custom styles for the dropdown */
    width: 100%;
    border: 1px solid #ccc;
    border-radius: 4px;
    padding: 8px;
    font-size: 16px;
    background-color: #fff;
    /* Add more styles as needed */
}
select {
        padding: 8px;
        font-size: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
        appearance: none; /* Remove default arrow icon */
        -webkit-appearance: none; /* For older versions of webkit browsers */
        -moz-appearance: none; /* For older versions of Firefox */
        background-color: white;
        background-image: url('data:image/svg+xml;utf8,<svg fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path fill="%23000" d="M17.2 10.7L12 15.9 6.8 10.7a.75.75 0 00-1.06 1.06l6 6a.75.75 0 001.06 0l6-6a.75.75 0 00-1.06-1.06z"/></svg>'); /* Add custom arrow icon */
        background-repeat: no-repeat;
        background-position: right 8px center;
    }

    /* Style the options within the select */
    select option {
        padding: 8px;
    }

    /* Style the hover effect */
    select:hover {
        border-color: #aaa;
    }

    /* Style the focus effect */
    select:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 0.1rem rgba(0, 123, 255, 0.25);
    }
    .stock-container {
    background-color: #e4bbbb; /* Background color */
    padding: 20px; /* Padding around the content */
    border-radius: 10px; /* Rounded corners */
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.1); /* Shadow effect */
    height: 100px; /* Fixed height */
    color: azure;
}

.stock-container .text-end {
    height: 100%; /* Ensure container fills parent height */
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-end;
   color: azure;
}

.stock-container h5 {
    margin: 0; /* Remove default margin */
}

.stock-container h5:first-child {
    margin-bottom: 10px; /* Margin below the first heading */
}

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: center;
    }

    th {
        background-color: #f2f2f2;
    }

    .d-flex {
        overflow-x: auto;
    }


</style>
@endsection

@section('main-content')
    <div class="row">
                <div class="col-md-12">
                    <ul class="nav nav-tabs justify-content-end mb-4" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="edit-tab" data-toggle="tab" href="#edit" role="tab" aria-controls="edit"
                                aria-selected="false">Edit</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="invoice-tab" data-toggle="tab" href="#invoice" role="tab"
                                aria-controls="invoice" aria-selected="true">Invoice</a>
                        </li>
                       

                    </ul>
                    <div class="card">

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="edit" role="tabpanel" aria-labelledby="edit-tab">
                                <!--==== Edit Area =====-->
                                {{-- <div class="row"> --}}

                                    <div class="row">
                                        <div>
                                            <label for="status"><h4> Order No.  {{ $book_souda->Order_number }}</h4></label>
                                        </div>
                                        <div class="col-md-12 offset-md-0 text-end">
                                            <label class="d-block text-30 text-muted"></label>
                                            <div class="form-group mb-12">
                                                <table>
                                                    <tr>
                                                        <td>
                                                            <label for="status"><h4>name   {{ $book_souda->Order_number }}</h4></label>
                                                        </td>
                                                        <td>
                                                            <label for="status"><h4>PO No.   {{ $book_souda->Order_number }}</h4></label>
                                                        </td>
                                                        <td>
                                                            <label for="status"><h4>Po Date.  {{ $book_souda->Order_number }}</h4></label>
                                                        </td>
                                                        <td>
                                                            <label for="status"><h4> GRV No.  {{ $book_souda->Order_number }}</h4></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            
                                                        </td>
                                                        <td>
                                                            <label for="status"><h4> Name Of Supplier.</h4></label>
                                                        </td>
                                                        <td>
                                                            {{-- <label for="status"><h4> Order No.  {{ $book_souda->Order_number }}</h4></label> --}}
                                                        </td>
                                                        <td>
                                                            <label for="status"><h4> Order No.  {{ $book_souda->Order_number }}</h4></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            
                                                        </td>
                                                        <td>
                                                            <label for="status"><h4> Order No.  {{ $book_souda->Order_number }}</h4></label>
                                                        </td>
                                                        <td>
                                                            <label for="status"><h4> Order No.  {{ $book_souda->Order_number }}</h4></label>
                                                        </td>
                                                        <td>
                                                            <label for="status"><h4> Order No.  {{ $book_souda->Order_number }}</h4></label>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            
                                                        </td>
                                                        <td>
                                                            <label for="status"><h4> Order No.  {{ $book_souda->Order_number }}</h4></label>
                                                        </td>
                                                        <td>
                                                            <label for="status"><h4> Order No.  {{ $book_souda->Order_number }}</h4></label>
                                                        </td>
                                                        <td>
                                                            <label for="status"><h4> Order No.  {{ $book_souda->Order_number }}</h4></label>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>


                                    
                                {{-- </div> --}}
                                <div class="row">
                                    <div class="col-md-10">
                                        {{-- <h4 class="font-weight-bold">Order Info</h4> --}}
                                        <div class="col-sm-4 form-group mb-3 pl-0">
                                            <label for="orderNo"><h4>Order Number : 22</h4></label>
                                            
                                        </div>
                                    </div>
                                </div>
                                

                                <form >
                                    {{-- <div class="row mb-2">
                                        <div class="col-md-6">
                                            <div class="stock-container">
                                                <div class="text-end">
                                                    <h5 class="font-weight-bold">Total Stock In MT</h5>
                                                    <h5 class="font-weight-bold">500</h5>
                                                </div>
                                            </div>
                                        </div>
                                    
                                        <div class="col-md-6">
                                            <div class="stock-container">
                                                <div class="text-end">
                                                    <h5 class="font-weight-bold">Average Price</h5>
                                                    <h5 class="font-weight-bold">40</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}
                                    
                              

                                    <div class="row">
                                        <div class="col-md-6">
                                            <h4 class="font-weight-bold">Order Info</h4>
                                            <div class="col-sm-4 form-group mb-3 pl-0">
                                                <label for="orderNo">Order Number</label>
                                                <input type="text" class="form-control"
                                                    id="orderNo" placeholder="Enter order number">
                                            </div>
                                        </div>
                                        <div class="col-md-3 offset-md-3 text-end">
                                            <label class="d-block text-12 text-muted"></label>
                                            <div class="form-group mb-2">
                                                <label for="order-datepicker"><h3>Order Date</h3></label>
                                                <input id="order-datepicker" class="form-control text-end" placeholder="yyyy-mm-dd" name="dp">
                                                     <script>
                                                            document.addEventListener('DOMContentLoaded', function() {
                                                                var today = new Date();
                                                                var dd = String(today.getDate()).padStart(2, '0');
                                                                var mm = String(today.getMonth() + 1).padStart(2, '0'); // January is 0!
                                                                var yyyy = today.getFullYear();
                                                                
                                                                today = yyyy + '-' + mm + '-' + dd;
                                                                document.getElementById('order-datepicker').value = today;
                                                            });
                                                        </script>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3 mb-4 border-top"></div>
                                    <div class="row mb-2">
                                        <div class="col-md-6 text-start" >
                                            <div class="col-md-10 form-group mb-3 pl-0">
                                                Comapany Name : Shakshi Pvt Ltd Ranchi
                                                {{-- <input type="text" class="form-control" id="billFrom"
                                                    placeholder="Bill From"> --}}
                                            </div>
                                            <div class="col-md-10 form-group mb-3 pl-0">
                                                Gst Numbar :Pvt6546
                                                {{-- <input type="text" class="form-control" id="billFrom"
                                                    placeholder="Bill From"> --}}
                                            </div>
                                            <div class="col-md-10 form-group mb-3 pl-0">
                                                Address : Ranchi
                                                {{-- <input type="text" class="form-control" id="billFrom"
                                                    placeholder="Bill From"> --}}
                                            </div>
                                        </div>

                                        <div class="col-md-6 text-end" >
                                            
                                            <div class="col-md-6 text-start" >
                                                <div class="col-md-10 form-group mb-3 pl-0">
                                                    Party Name : Mohat Pvt Ltd
                                                    {{-- <input type="text" class="form-control" id="billFrom"
                                                        placeholder="Bill From"> --}}
                                                </div>
                                                <div class="col-md-10 form-group mb-3 pl-0">
                                                    Gst Numbar : STR66
                                                    {{-- <input type="text" class="form-control" id="billFrom"
                                                        placeholder="Bill From"> --}}
                                                </div>
                                                <div class="col-md-10 form-group mb-3 pl-0">
                                                    Address : Ranchi
                                                    {{-- <input type="text" class="form-control" id="billFrom"
                                                        placeholder="Bill From"> --}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="d-flex mb-5">
                                            <span class="m-auto"></span>
                                            <table>
                                                <thead>
                                                    <tr>
                                                        <th rowspan="2">Sl No.</th>
                                                        <th rowspan="2">Description Of Item</th>
                                                        <th rowspan="2">Diff</th>
                                                        <th rowspan="2">Pcs.</th>
                                                        <th rowspan="2">Kg/Mtr.</th>
                                                        <th colspan="3">Store</th>
                                                        <th rowspan="2">Received (if any)</th>
                                                        <th rowspan="2">Avg Per</th>
                                                        <th rowspan="2">Remarks</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Received</th>
                                                        <th>Accepted</th>
                                                        <th>At Store</th>
                                                    </tr>
                                                    
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>1</td>
                                                        <td>1</td>
                                                        <td>1</td>
                                                        <td>1</td>
                                                        <td>1</td>
                                                        <td>1</td>
                                                        <td>1</td>
                                                        <td>1</td>
                                                        <td>1</td>
                                                        <td>1</td>
                                                    </tr>
                                                   

                                                    {{-- @foreach($book_souda as $bookStock)
                                                    <tr>
                                                        <td>{{ $bookStock->Order_number }}</td>
                                                        <!-- Add more table cells for other book attributes if needed -->
                                                    </tr>
                                                    @endforeach --}}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    
                                </form>
                                <div class="d-flex mb-5">
                                    <span class="m-auto"></span>
                                    <a href="{{route('add_dispature_form')}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Save</a>
                                    {{-- <button class="btn btn-primary">Save</button> --}}
                                </div>
                                <!--==== / Edit Area =====-->
                            </div>
                            <div class="tab-pane fade " id="invoice" role="tabpanel" aria-labelledby="invoice-tab">
                                <div class="d-sm-flex mb-5" data-view="print">
                                    <span class="m-auto"></span>
                                    <button class="btn btn-primary mb-sm-0 mb-3 print-invoice">Print Invoice</button>
                                </div>
                                <!---===== Print Area =======-->
                                <div id="print-area">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h4 class="font-weight-bold">Order Info</h4>
                                            <p>#106</p>
                                        </div>
                                        <div class="col-md-6 text-sm-end">
                                            <p><strong>Order status: </strong> Delivered</p>
                                            <p><strong>Order date: </strong> 10 Dec, 2018</p>
                                        </div>
                                    </div>
                                    <div class="mt-3 mb-4 border-top"></div>
                                    <div class="row mb-5">
                                        <div class="col-md-6 mb-3 mb-sm-0">
                                            <h5 class="font-weight-bold">Bill From</h5>
                                            <p>New Age Inc.</p>
                                            <span style="white-space: pre-line">
                                                rodriguez.trent@senger.com
                                                61 Johnson St. Shirley, NY 11967.

                                                +202-555-0170
                                            </span>
                                        </div>
                                        <div class="col-md-6 text-sm-end">
                                            <h5 class="font-weight-bold">Bill To</h5>
                                            <p>UI Lib</p>
                                            <span style="white-space: pre-line">
                                                sales@ui-lib.com
                                                8254 S. Garfield Street. Villa Rica, GA 30180.

                                                +1-202-555-0170
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table class="table table-hover mb-4">
                                                <thead class="bg-gray-300">
                                                    <tr>
                                                        <th scope="col">Sl No.</th>
                                                        <th scope="col">Item Name</th>
                                                        <th scope="col">Rate</th>
                                                        <th scope="col">Quantity In MT</th>
                                                        <th scope="col">Cost</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th scope="row">1</th>
                                                        <td>Product 1</td>
                                                        <td>300</td>
                                                        <td>2</td>
                                                        <td>600</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">1</th>
                                                        <td>Product 2</td>
                                                        <td>200</td>
                                                        <td>3</td>
                                                        <td>600</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="invoice-summary">
                                                <p>Sub total: <span>$1200</span></p>
                                                <p>Vat: <span>$120</span></p>
                                                <h5 class="font-weight-bold">Grand Total: <span> $1320</span></h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!--==== / Print Area =====-->
                            </div>
                            
                        </div>

                    </div>
                </div>
            </div>



@endsection

@section('page-js')


 <script src="{{asset('assets/js/vendor/pickadate/picker.js')}}"></script>
<script src="{{asset('assets/js/vendor/pickadate/picker.date.js')}}"></script>
<script src="{{asset('assets/js/invoice.script.js')}}"></script>
@endsection
