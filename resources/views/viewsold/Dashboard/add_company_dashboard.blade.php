@extends('layouts.master')

@section('title', 'Add Company')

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
        justify-content: space-between; /* Align items to opposite ends */
        align-items: center;
    }

    /* Adjust the margin between elements */
    .dataTables_filter,
    .dataTables_length {
        margin-left: 10px; /* Add some space between the search box and the "Show entries" dropdown */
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
    <h2 class="bg-gray-300 text-center" scope="col">Add Company</h2>
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
            <!-- Add Company Form -->
            <form id="addCompanyForm" method="POST" action="{{ route('add_company_dashboard_post') }}">
                @csrf
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Company Name -->
                                <div class="form-group">
                                    <label for="company_name">Company Name</label>
                                    <input type="text" class="form-control toUpperCase" id="company_name" name="company_name" required>
                                </div>
                            </div>
                            <!-- Other fields can be added similarly -->
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Add Company</button>
                        
                    </div>
                </div>
            </form>


            
            <div class="tab-content">
                    <div class="tab-pane active" id="tab5">
                        <div class="table-responsive">
                            <table id="data-table" class="table table-bordered text-nowrap mb-0">
                                <thead class="border-top">


                                    <tr style="background-color:#438fd6;">

                                        <th width="10" style="color: white;" class="bg-transparent border-bottom-0">
                                            Sl. No</th>

                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Company Name</th>

                                        {{-- <th style="color: white;" class="bg-transparent border-bottom-0">
                                            GST Number</th>

                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Phone </th>


                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Email</th>

                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            state</th>

                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            district</th>

                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Address</th>--}}


                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Status</th> 
                                        <th style="color: white;" class="bg-transparent border-bottom-0">
                                            Actions </th>


                                    </tr>


                                </thead>
                                <tbody>
                                    @if (count($company ?? []) > 0)
                                    @foreach ($company as $lead)
                                    <tr>


                                        </td>
                                        <td> {{ $loop->iteration}}</td>
                                        <td> {{ $lead->company_name ?? '' }}</td>
                                        {{-- <td> {{ $lead->gst_number  ?? '' }}</td>
                                        <td> {{ $lead->Phone ?? '' }}</td>
                                        <td> {{ $lead->Email ?? '' }}</td>
                                        <td> {{ $lead->state ?? '' }}</td>
                                        <td> {{ $lead->district ?? '' }}</td>
                                        <td>{{ $lead->Address ?? '' }}</td> --}}

                                        <td>{{ $lead->status ?? '' }}</td>
                                        <td>
                                            <div class="g-2">


                                              

                                           <a href="{{route('edit_Company', [$lead->id])}}" class="btn btn-sm btn-icon float-left btn-primary ml-2" data-bs-toggle="tooltip" data-bs-original-title="Edit"><span class="i-edit fs-14"></span>Edit</a>
                                                &nbsp; &nbsp;
                                                <a href="#" class="btn btn-sm btn-icon btn-danger deleteclick" onclick="deletedata('delete-form-{{$lead->id}}')" data-id="delete-form-{{$lead->id}}" data-toggle="tooltip" data-placement="top" title="Want To Delete !!!">

                                                    <span class="fe fe-trash-2 fs-14">Delete</span>
                                                    <form method="post" action="{{route('deleteCompany',$lead->id)}}" id="delete-form-{{$lead->id}}">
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
        $(document).ready(function() {
            // Apply the uppercase transformation to all inputs with class 'uppercase-input'
            $('.toUpperCase').on('input', function() {
                this.value = this.value.toUpperCase();
            });
        });
    </script>
@endsection
