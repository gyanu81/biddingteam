@extends('layouts.master')

@section('title')
    Edit Company
@endsection

@section('page-css')
    <link rel="stylesheet" href="{{ asset('css/sweetalert2.min.css') }}">
@endsection

@section('main-content')

    <div class="main-container container-fluid">
        <!-- PAGE-HEADER -->
        <div class="page-header">
            <h1 class="page-title">Edit Company</h1>
            <div>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    {{-- <li class="breadcrumb-item active" aria-current="page"><a class="text-primary" href="{{ route('company.index') }}">Company</a></li> --}}
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </div>
        </div>

        <div id="responseMessage" class="alert d-none" role="alert"></div>

        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Company List</h3>
                    </div>

                    <!-- Edit Company Form -->
                    <div class="card-body">
                        <form action="{{ route('editcompany', $company->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="company_name">Company Name</label>
                                <input type="text" name="company_name" value="{{ $company->company_name }}" class="form-control" id="company_name" placeholder="Company Name">
                            </div>

                            <button type="submit" class="btn btn-primary">Update Company</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('bottom-js')
    <!-- Your additional JavaScript code here -->
@endsection
