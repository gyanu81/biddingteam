@extends('layouts.master')

@section('title')
@endsection

@section('page-css')
<link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
@endsection

@section('main-content')


<div class="main-container container-fluid">
    <div id="responseMessage" class="alert d-none" role="alert"></div>
    <h2 class="bg-gray-300 text-center" scope="col">View Customer</h2>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <!-- Customer Details -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col s12 m6">
                            <div class="form-group">
                                <label for="Company_name">Company Name:</label>
                                <input type="text" class="form-control" id="Company_name" name="Company_name" value="{{ $party->Company_name }}" readonly>
                            </div>
                        </div>
                        <div class="col s12 m6">
                            <div class="form-group">
                                <label for="customer_name">Customer Name:</label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" value="{{ $party->customer_name }}" readonly>
                            </div>
                        </div>
                        <div class="col s12 m6">
                            <div class="form-group">
                                <label for="Email">Email:</label>
                                <input type="email" class="form-control" id="Email" name="Email" value="{{ $party->Email }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col s12">
                            <div class="form-group">
                                <label for="Address">Address:</label>
                                <textarea class="form-control" id="Address" name="Address" rows="3" readonly>{{ $party->Address }}</textarea>
                            </div>
                        </div>
                        <div class="form-group col">
                        <label for="User_ID">Salesman Name</label>
                        <select id="User_ID" name="User_ID" class="form-control" disabled>
                            <option>Select Salesman</option>
                            @foreach($roles as $user)
                            <option value="{{ $user->User_ID }}" {{ $party->User_ID == $user->User_ID ? 'selected' : '' }}>{{$user->fname}}{{$user->lname}}</option>
                            @endforeach
                        </select>
                    </div>
                    </div>
                    <div class="row">
                        <div class="form-group col">
                            <label for="State">State</label>
                            <select id="State" name="state" class="form-control" disabled>
                                <option>Select your State</option>
                                @foreach($State_Name as $list)
                                <option value="{{ $list->State_Name }}" {{ $party->state == $list->State_Name ? 'selected' : '' }}>{{ $list->State_Name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col">
                            <label for="District_Name">District</label>
                            <input type="text" class="form-control" id="District_Name" name="district" value="{{ $party->district }}" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col s12 m6">
                            <div class="form-group">
                                <label for="Area">Area:</label>
                                <input type="text" class="form-control" id="Area" name="Area" value="{{ $party->Area }}" readonly>
                            </div>
                        </div>
                        <div class="col s12 m6">
                            <div class="form-group">
                                <label for="Pin_Code">Pin Code:</label>
                                <input type="text" class="form-control" id="Pin_Code" name="Pin_Code" value="{{ $party->Pin_Code }}" readonly>
                            </div>
                        </div>
                        <div class="col s12 m6">
                            <div class="form-group">
                                <label for="Land_Mark">Land Mark:</label>
                                <input type="text" class="form-control" id="Land_Mark" name="Land_Mark" value="{{ $party->Land_Mark }}" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col s12 m6">
                            <div class="form-group">
                                <label for="Phone">Phone:</label>
                                <input type="text" class="form-control" id="Phone" name="Phone" value="{{ $party->Phone }}" readonly>
                            </div>
                        </div>
                        <div class="col s12 m6">
                            <div class="form-group">
                                <label for="Whatsapp_No">Whatsapp No:</label>
                                <input type="text" class="form-control" id="Whatsapp_No" name="Whatsapp_No" value="{{ $party->Whatsapp_No }}" readonly>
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
                                {{ $category }}
                            </td>
                            <td>
                                {{ $party->Item_info['qty'][$index] }}
                            </td>
                        </tr>
                        @endforeach
                    </table>
                    @endif
                    <div class="form-group col">
                        <label>Is Dealing Direct with any factory:</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="dealingDirect" value="yes" {{ $party->dealingDirect == 'yes' ? 'checked' : '' }} disabled>
                            <label class="form-check-label">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="dealingDirect" value="no" {{ $party->dealingDirect == 'no' ? 'checked' : '' }} disabled>
                            <label class="form-check-label">No</label>
                        </div>
                    </div>
                    @if($party->dealingDirect == 'yes')
                    <div class="form-group col">
                        <label for="otherCompanyName">If Yes, Then other factory Name:</label>
                        <input type="text" class="form-control" id="otherCompanyName" name="otherCompanyName" value="{{ $party->otherCompanyName }}" readonly>
                    </div>
                    @else
                    <div class="form-group col">
                        <label for="ourCompanyName">If No, Then Dealers/Distributors Name:</label>
                        <input type="text" class="form-control" id="ourCompanyName" name="ourCompanyName" value="{{ $party->ourCompanyName }}" readonly>
                    </div>
                    @endif
                    <div class="form-group col">
                        <label>Is KYC Required:</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="kycRequired" value="yes" {{ $party->kycRequired == 'yes' ? 'checked' : '' }} disabled>
                            <label class="form-check-label">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="kycRequired" value="no" {{ $party->kycRequired == 'no' ? 'checked' : '' }} disabled>
                            <label class="form-check-label">No</label>
                        </div>
                    </div>
                    @if($party->kycRequired == 'yes')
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
                                        </div>
                                    </div>
                                     <div class="row">
                                    <div class="col s12 m6">
                                        <label for="Cheque_Number">Cheque Number:</label>
                                        <input type="text" class="form-control" id="Cheque_Number" name="Cheque_Number" value="{{ $party->Cheque_Number }}" readonly>

                                        <label for="Cheque_Date">Cheque Date:</label>
                                        <input type="date" class="form-control" id="Cheque_Date" name="Cheque_Date" value="{{ $party->Cheque_Date }}" readonly>

                                        <label for="Cheque_Amount">Cheque Amount:</label>
                                        <input type="text" class="form-control" id="Cheque_Amount" name="Cheque_Amount" value="{{ $party->Cheque_Amount }}" readonly>
                                    </div>
                                </div>
                            </div>
                            </div>
                            <div class="col s12 m2">
                                <label for="adharUpload">Adhar Card:</label>
                                <div id="adharPreview" class="mt-1">
                                    @if($party->adharUpload)
                                    <img src="{{ asset('upload/product/' . $party->adharUpload) }}" class="img-fluid img-thumbnail" width="200" />
                                    @endif
                                </div>
                            </div>

                            <div class="col s12 m2">
                                <label for="gstUpload">GST Certificate:</label>
                                <div id="gstPreview" class="mt-1">
                                    @if($party->gstUpload)
                                    <img src="{{ asset('upload/product/' . $party->gstUpload) }}" class="img-fluid img-thumbnail" width="200" />
                                    @endif
                                </div>
                            </div>
                            <div class="col s12 m4">
                                <label for="photoUpload">Customer Photo:</label>
                                <div id="photoPreview" class="mt-1">
                                    @if($party->photoUpload)
                                    <img src="{{ asset('upload/product/' . $party->photoUpload) }}" class="img-fluid img-thumbnail" width="200" />
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('bottom-js')
<!-- Your additional JavaScript code here -->
@endsection